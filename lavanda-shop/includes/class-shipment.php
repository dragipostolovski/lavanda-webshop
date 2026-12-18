<?php
/**
 * Процес 5 „Достава“ (5.1–5.4) и UML дијаграмот на состојби на Shipment.status.
 *
 * Created --markPickedUp()--> PickedUp --updateStatus(IN_TRANSIT)--> InTransit
 *   --updateStatus(OUT_FOR_DELIVERY)--> OutForDelivery --confirmDelivery()--> Delivered
 * OutForDelivery --registerFailedAttempt()--> FailedAttempt
 * FailedAttempt --[attempts < 2] updateStatus(OUT_FOR_DELIVERY)--> OutForDelivery
 * FailedAttempt --[attempts >= 2] returnToSender()--> Returned (залихата се враќа)
 * Created --cancel()--> Cancelled (само пред курирот да ја преземе)
 *
 * Пратката се чува во мета-податоците на нарачката (D5 Пратки).
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Shipment {

	const MAX_ATTEMPTS = 2;

	public static function states() {
		return array(
			'created'          => 'Креирана',
			'picked_up'        => 'Преземена од курир',
			'in_transit'       => 'Во транспорт',
			'out_for_delivery' => 'За достава',
			'delivered'        => 'Доставена',
			'failed_attempt'   => 'Неуспешен обид',
			'returned'         => 'Вратена',
			'cancelled'        => 'Откажана',
		);
	}

	/** Дозволени премини: состојба => [настан => нова состојба]. */
	public static function transitions() {
		return array(
			'created'          => array( 'mark_picked_up' => 'picked_up', 'cancel' => 'cancelled' ),
			'picked_up'        => array( 'to_in_transit' => 'in_transit' ),
			'in_transit'       => array( 'to_out_for_delivery' => 'out_for_delivery' ),
			'out_for_delivery' => array( 'confirm_delivery' => 'delivered', 'register_failed_attempt' => 'failed_attempt' ),
			'failed_attempt'   => array( 'to_out_for_delivery' => 'out_for_delivery', 'return_to_sender' => 'returned' ),
			'delivered'        => array(),
			'returned'         => array(),
			'cancelled'        => array(),
		);
	}

	public static function event_labels() {
		return array(
			'mark_picked_up'          => 'markPickedUp()',
			'to_in_transit'           => 'updateStatus(IN_TRANSIT)',
			'to_out_for_delivery'     => 'updateStatus(OUT_FOR_DELIVERY)',
			'confirm_delivery'        => 'confirmDelivery()',
			'register_failed_attempt' => 'registerFailedAttempt()',
			'return_to_sender'        => 'returnToSender()',
			'cancel'                  => 'cancel()',
		);
	}

	public static function init() {
		// 5.1 Креирај налог – кога нарачката е потврдена (платена или со откуп).
		add_action( 'woocommerce_order_status_processing', array( __CLASS__, 'create' ) );
		add_action( 'woocommerce_order_status_on-hold', array( __CLASS__, 'create' ) );

		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_box' ) );
		add_action( 'admin_post_lavanda_shipment', array( __CLASS__, 'handle_admin_action' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'register_webhook' ) );

		// Купувачот: „Следи пратка“.
		add_action( 'woocommerce_order_details_before_order_table', array( __CLASS__, 'customer_timeline' ) );
		add_filter( 'woocommerce_my_account_my_orders_columns', array( __CLASS__, 'orders_column' ) );
		add_action( 'woocommerce_my_account_my_orders_column_lavanda-shipment', array( __CLASS__, 'orders_column_value' ) );
	}

	public static function get_events( $order ) {
		$events = $order->get_meta( '_lavanda_shipment_events' );
		return is_array( $events ) ? array_values( array_filter( $events, 'is_array' ) ) : array();
	}

	public static function get_status( $order ) {
		return $order->get_meta( '_lavanda_shipment_status' );
	}

	/** 5.1 Креирај налог до курирот (E5) и број за следење. */
	public static function create( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order || self::get_status( $order ) || $order->get_meta( '_lavanda_migrated' ) ) {
			return;
		}
		$tracking = 'LAV' . str_pad( (string) $order->get_id(), 6, '0', STR_PAD_LEFT );
		$order->update_meta_data( '_lavanda_tracking_no', $tracking );
		$order->update_meta_data( '_lavanda_courier', 'Демо курир (API)' );
		$order->update_meta_data( '_lavanda_attempts', 0 );
		$order->update_meta_data( '_lavanda_cod_amount', 'cod' === $order->get_payment_method() ? $order->get_total() : 0 );
		self::set_status( $order, 'created', 'create(): налог до курирот, број ' . $tracking );
	}

	private static function set_status( WC_Order $order, $status, $note ) {
		$events   = self::get_events( $order );
		$events[] = array(
			'status' => $status,
			'time'   => current_time( 'mysql' ),
			'note'   => $note,
		);
		$order->update_meta_data( '_lavanda_shipment_status', $status );
		$order->update_meta_data( '_lavanda_shipment_events', $events );
		$order->save();
		$order->add_order_note( 'Пратка: ' . self::states()[ $status ] . ' – ' . $note );
	}

	/**
	 * Применува настан ако е дозволен од дијаграмот на состојби.
	 *
	 * @return true|WP_Error
	 */
	public static function apply( WC_Order $order, $event ) {
		$current = self::get_status( $order );
		$allowed = self::transitions()[ $current ] ?? array();
		if ( ! isset( $allowed[ $event ] ) ) {
			return new WP_Error( 'lavanda_bad_transition', 'Преминот не е дозволен од состојбата „' . ( self::states()[ $current ] ?? $current ) . '“.' );
		}
		$attempts = (int) $order->get_meta( '_lavanda_attempts' );

		// Услови (guards) од дијаграмот.
		if ( 'failed_attempt' === $current && 'to_out_for_delivery' === $event && $attempts >= self::MAX_ATTEMPTS ) {
			return new WP_Error( 'lavanda_guard', 'Направени се ' . self::MAX_ATTEMPTS . ' обиди – пратката се враќа (returnToSender).' );
		}
		if ( 'failed_attempt' === $current && 'return_to_sender' === $event && $attempts < self::MAX_ATTEMPTS ) {
			return new WP_Error( 'lavanda_guard', 'Враќање е можно по ' . self::MAX_ATTEMPTS . ' неуспешни обиди.' );
		}

		$new  = $allowed[ $event ];
		$note = self::event_labels()[ $event ];

		if ( 'register_failed_attempt' === $event ) {
			$attempts++;
			$order->update_meta_data( '_lavanda_attempts', $attempts );
			$note .= ' – обид ' . $attempts . ' од ' . self::MAX_ATTEMPTS;
		}
		self::set_status( $order, $new, $note );

		// Акции при влез во крајните состојби.
		if ( 'delivered' === $new ) {
			// 5.4 Потврди достава и откуп.
			if ( 'cod' === $order->get_payment_method() ) {
				$order->update_meta_data( '_lavanda_cod_collected', 'yes' );
				$order->save();
			}
			$order->update_status( 'completed', 'Пратката е доставена.' );
		} elseif ( in_array( $new, array( 'returned', 'cancelled' ), true ) ) {
			// Откажана нарачка во WooCommerce ја враќа залихата (Product.stock).
			$order->update_status( 'cancelled', 'returned' === $new ? 'Пратката е вратена кај продавачот.' : 'Пратката е откажана.' );
		}
		return true;
	}

	/* ---------- Админ: управителот / симулација на курирот ---------- */

	public static function add_meta_box() {
		$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
		add_meta_box( 'lavanda-shipment', 'Пратка (Лаванда)', array( __CLASS__, 'render_meta_box' ), $screen, 'side', 'high' );
	}

	public static function render_meta_box( $post_or_order ) {
		$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
		if ( ! $order ) {
			return;
		}
		$status = self::get_status( $order );
		if ( ! $status ) {
			echo '<p>Пратката се креира кога нарачката ќе стане „Се обработува“.</p>';
			return;
		}
		$states = self::states();
		printf( '<p><strong>%s</strong><br>Број: %s<br>Обиди: %d / %d</p>',
			esc_html( $states[ $status ] ),
			esc_html( $order->get_meta( '_lavanda_tracking_no' ) ),
			(int) $order->get_meta( '_lavanda_attempts' ),
			self::MAX_ATTEMPTS
		);
		foreach ( self::transitions()[ $status ] as $event => $to ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=lavanda_shipment&order_id=' . $order->get_id() . '&event=' . $event ), 'lavanda_shipment_' . $order->get_id() );
			printf( '<a class="button lavanda-ship-btn" href="%s">%s → %s</a> ', esc_url( $url ), esc_html( self::event_labels()[ $event ] ), esc_html( $states[ $to ] ) );
		}
		self::render_events( $order );
	}

	public static function handle_admin_action() {
		$order_id = absint( $_GET['order_id'] ?? 0 );
		check_admin_referer( 'lavanda_shipment_' . $order_id );
		if ( ! current_user_can( 'edit_shop_orders' ) ) {
			wp_die( 'Немате дозвола.' );
		}
		$order  = wc_get_order( $order_id );
		$result = $order ? self::apply( $order, sanitize_key( $_GET['event'] ?? '' ) ) : new WP_Error( 'x', 'Нема нарачка.' );
		if ( is_wp_error( $result ) ) {
			wp_die( esc_html( $result->get_error_message() ), '', array( 'back_link' => true ) );
		}
		wp_safe_redirect( $order->get_edit_order_url() );
		exit;
	}

	/** CourierService адаптер: курирот праќа webhook со настан (5.2). */
	public static function register_webhook() {
		register_rest_route( 'lavanda/v1', '/courier-webhook', array(
			'methods'             => 'POST',
			'permission_callback' => function ( WP_REST_Request $req ) {
				$secret = get_option( 'lavanda_courier_secret', 'demo-secret' );
				return hash_equals( $secret, (string) $req->get_header( 'x-courier-secret' ) );
			},
			'callback'            => function ( WP_REST_Request $req ) {
				$orders = wc_get_orders( array(
					'limit'      => 1,
					'meta_key'   => '_lavanda_tracking_no',
					'meta_value' => sanitize_text_field( $req['tracking_no'] ),
				) );
				if ( ! $orders ) {
					return new WP_Error( 'not_found', 'Непознат број за следење.', array( 'status' => 404 ) );
				}
				$result = self::apply( $orders[0], sanitize_key( $req['event'] ) );
				return is_wp_error( $result ) ? $result : array( 'status' => self::get_status( $orders[0] ) );
			},
		) );
	}

	/* ---------- Купувач: следење ---------- */

	private static function render_events( WC_Order $order ) {
		$events = array_reverse( self::get_events( $order ) );
		echo '<ol class="lavanda-timeline">';
		foreach ( $events as $e ) {
			printf( '<li class="is-%s"><span>%s</span><time>%s</time></li>',
				esc_attr( $e['status'] ),
				esc_html( self::states()[ $e['status'] ] ?? $e['status'] ),
				esc_html( mysql2date( 'd.m.Y H:i', $e['time'] ) )
			);
		}
		echo '</ol>';
	}

	public static function customer_timeline( $order ) {
		$status = self::get_status( $order );
		if ( ! $status ) {
			return;
		}
		echo '<section class="lavanda-tracking"><h2>Следи пратка</h2>';
		printf( '<p>Број за следење: <strong>%s</strong> · %s · Статус: <strong>%s</strong></p>',
			esc_html( $order->get_meta( '_lavanda_tracking_no' ) ),
			esc_html( $order->get_meta( '_lavanda_courier' ) ),
			esc_html( self::states()[ $status ] )
		);
		$steps   = array( 'created', 'picked_up', 'in_transit', 'out_for_delivery', 'delivered' );
		$reached = array_column( self::get_events( $order ), 'status' );
		echo '<ul class="lavanda-steps">';
		foreach ( $steps as $s ) {
			printf( '<li class="%s">%s</li>', in_array( $s, $reached, true ) ? 'done' : '', esc_html( self::states()[ $s ] ) );
		}
		echo '</ul>';
		self::render_events( $order );
		echo '</section>';
	}

	public static function orders_column( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'order-status' === $key ) {
				$new['lavanda-shipment'] = 'Пратка';
			}
		}
		return $new;
	}

	public static function orders_column_value( $order ) {
		$status = self::get_status( $order );
		echo esc_html( $status ? self::states()[ $status ] : '—' );
	}
}
