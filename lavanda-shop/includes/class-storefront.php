<?php
/**
 * Приказ на препораките кај купувачот и ознаката is_upsell / rec_strategy на ставките.
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Storefront {

	public static function init() {
		// Страница за производ: „Често купувано заедно“ (6.2).
		add_action( 'woocommerce_after_single_product_summary', array( __CLASS__, 'product_block' ), 12 );
		// Кошничка: лента за прагот (6.3) и препораки.
		add_action( 'woocommerce_before_cart', array( __CLASS__, 'threshold_bar' ) );
		add_action( 'woocommerce_after_cart_table', array( __CLASS__, 'cart_block' ) );
		// Наплата: лента за прагот.
		add_action( 'woocommerce_before_checkout_form', array( __CLASS__, 'threshold_bar' ), 5 );

		// Ознака дека ставката е додадена од препорака.
		add_filter( 'woocommerce_add_cart_item_data', array( __CLASS__, 'mark_cart_item' ), 10, 2 );
		add_filter( 'woocommerce_get_item_data', array( __CLASS__, 'show_cart_item_badge' ), 10, 2 );
		add_action( 'woocommerce_checkout_create_order_line_item', array( __CLASS__, 'copy_to_order_item' ), 10, 3 );
		add_filter( 'woocommerce_order_item_display_meta_key', array( __CLASS__, 'meta_label' ), 10, 2 );
		add_filter( 'woocommerce_order_item_display_meta_value', array( __CLASS__, 'meta_value' ), 10, 2 );
		add_filter( 'woocommerce_hidden_order_itemmeta', function ( $hidden ) {
			$hidden[] = '_lavanda_rec_reason';
			return $hidden;
		} );
	}

	/** Линк „Додај“ што ја означува ставката како дополнителна продажба. */
	public static function add_url( $product_id, $strategy ) {
		return add_query_arg( array(
			'add-to-cart' => $product_id,
			'lavanda_rec' => $strategy,
		), wc_get_cart_url() );
	}

	private static function cards( array $recs, $title, $subtitle = '' ) {
		if ( ! $recs ) {
			return;
		}
		echo '<section class="lavanda-recs">';
		echo '<h2 class="lavanda-recs__title">' . esc_html( $title ) . '</h2>';
		if ( $subtitle ) {
			echo '<p class="lavanda-recs__subtitle">' . esc_html( $subtitle ) . '</p>';
		}
		echo '<ul class="lavanda-recs__list">';
		foreach ( $recs as $rec ) {
			$p = wc_get_product( $rec['product_id'] );
			if ( ! $p ) {
				continue;
			}
			printf(
				'<li class="lavanda-rec lavanda-rec--%5$s"><a class="lavanda-rec__img" href="%1$s">%2$s</a>
				<div class="lavanda-rec__body"><a class="lavanda-rec__name" href="%1$s">%3$s</a>
				<span class="lavanda-rec__price">%4$s</span>
				<span class="lavanda-rec__reason">%6$s</span>
				<a class="button lavanda-rec__add" href="%7$s">+ Додај</a></div></li>',
				esc_url( $p->get_permalink() ),
				$p->get_image( 'woocommerce_thumbnail' ),
				esc_html( $p->get_name() ),
				wp_kses_post( $p->get_price_html() ),
				esc_attr( $rec['strategy'] ),
				esc_html( $rec['reason'] ),
				esc_url( self::add_url( $p->get_id(), $rec['strategy'] ) )
			);
		}
		echo '</ul></section>';
	}

	public static function product_block() {
		global $product;
		if ( ! $product ) {
			return;
		}
		$recs = Lavanda_Recommendation_Engine::recommend(
			array( 'product_ids' => array( $product->get_id() ), 'subtotal' => 0 ),
			3,
			'fbt'
		);
		self::cards( $recs, 'Често купувано заедно', 'Препорака според нарачките на другите купувачи' );
	}

	private static function cart_context() {
		$ids = array();
		foreach ( WC()->cart->get_cart() as $item ) {
			$ids[] = (int) $item['product_id'];
		}
		return array(
			'product_ids' => $ids,
			'subtotal'    => (float) WC()->cart->get_subtotal(),
		);
	}

	public static function cart_block() {
		if ( WC()->cart->is_empty() ) {
			return;
		}
		$ctx  = self::cart_context();
		$fbt  = Lavanda_Recommendation_Engine::recommend( $ctx, 3, 'fbt' );
		self::cards( $fbt, 'Често купувано заедно', 'Купувачите што ги купиле овие производи често земаат и:' );

		$missing = Lavanda_Strategy_Free_Shipping_Threshold::missing( $ctx['subtotal'] );
		if ( $missing > 0 ) {
			$exclude = array_merge( $ctx['product_ids'], wp_list_pluck( $fbt, 'product_id' ) );
			$thr     = Lavanda_Recommendation_Engine::recommend(
				array( 'product_ids' => $exclude, 'subtotal' => $ctx['subtotal'] ), 3, 'threshold'
			);
			self::cards( $thr, 'До бесплатна достава', 'Ви недостасуваат уште ' . lavanda_money( $missing ) . ' – доволен е еден од овие производи:' );
		}
	}

	/** А1/А3 од табелата на одлуки: „уште X ден. до бесплатна достава“. */
	public static function threshold_bar() {
		if ( ! WC()->cart || WC()->cart->is_empty() ) {
			return;
		}
		$subtotal = (float) WC()->cart->get_subtotal();
		$missing  = Lavanda_Strategy_Free_Shipping_Threshold::missing( $subtotal );
		$pct      = min( 100, round( $subtotal / LAVANDA_FREE_SHIPPING_THRESHOLD * 100 ) );
		echo '<div class="lavanda-threshold' . ( $missing <= 0 ? ' is-free' : '' ) . '">';
		if ( $missing > 0 ) {
			echo '<p>Уште <strong>' . esc_html( lavanda_money( $missing ) ) . '</strong> до <strong>бесплатна достава</strong> (над ' . esc_html( lavanda_money( LAVANDA_FREE_SHIPPING_THRESHOLD ) ) . ').</p>';
		} else {
			echo '<p>✓ Остваривте <strong>бесплатна достава</strong>.</p>';
		}
		echo '<div class="lavanda-threshold__bar"><span style="width:' . esc_attr( $pct ) . '%"></span></div></div>';
	}

	public static function mark_cart_item( $data, $product_id ) {
		if ( empty( $_REQUEST['lavanda_rec'] ) ) {
			return $data;
		}
		$key = sanitize_key( wp_unslash( $_REQUEST['lavanda_rec'] ) );
		if ( Lavanda_Recommendation_Engine::strategy( $key ) ) {
			$data['lavanda_is_upsell']    = true;
			$data['lavanda_rec_strategy'] = $key;
		}
		return $data;
	}

	public static function show_cart_item_badge( $data, $cart_item ) {
		if ( ! empty( $cart_item['lavanda_is_upsell'] ) ) {
			$data[] = array( 'key' => 'Препорака', 'value' => self::strategy_label( $cart_item['lavanda_rec_strategy'] ) );
		}
		return $data;
	}

	public static function strategy_label( $key ) {
		$labels = array(
			'fbt'       => 'Често купувано заедно',
			'threshold' => 'До бесплатна достава',
		);
		return $labels[ $key ] ?? $key;
	}

	/** OrderItem.isUpsell и rec_strategy (D3) – за мерење на Ц1. */
	public static function copy_to_order_item( $item, $cart_item_key, $values ) {
		if ( ! empty( $values['lavanda_is_upsell'] ) ) {
			$item->add_meta_data( '_lavanda_is_upsell', 'yes', true );
			$item->add_meta_data( '_lavanda_rec_strategy', $values['lavanda_rec_strategy'], true );
		}
	}

	public static function meta_label( $key, $meta ) {
		if ( '_lavanda_is_upsell' === $meta->key ) {
			return 'Дополнителна продажба';
		}
		if ( '_lavanda_rec_strategy' === $meta->key ) {
			return 'Стратегија';
		}
		return $key;
	}

	public static function meta_value( $value, $meta ) {
		if ( '_lavanda_is_upsell' === $meta->key ) {
			return 'да';
		}
		if ( '_lavanda_rec_strategy' === $meta->key ) {
			return self::strategy_label( $meta->value );
		}
		return $value;
	}
}
