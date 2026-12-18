<?php
/**
 * Бизнис правило за достава и попуст (табела на одлуки во ДЗ2, процеси 3 и 6.3).
 *
 *              П1  П2  П3  П4
 * У1 ≥1.500     Д   Д   Н   Н
 * У2 ≥5 нарачки Д   Н   Д   Н
 * А1 бесплатна  ✕   ✕
 * А2 150 ден.           ✕   ✕
 * А3 „уште X“           ✕   ✕
 * А4 10 %       ✕       ✕
 *
 * А1/А2: зоната за достава „Македонија“ (Flat rate 150 + Free shipping од 1.500),
 *        прагот се проверува на износот ПРЕД попустот.
 * А3:    Lavanda_Storefront::threshold_bar() и стратегијата за прагот.
 * А4:    овде, како негативна такса во кошничката.
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Cart_Rules {

	public static function init() {
		add_action( 'woocommerce_cart_calculate_fees', array( __CLASS__, 'loyalty_discount' ) );
		add_filter( 'woocommerce_package_rates', array( __CLASS__, 'hide_paid_shipping_when_free' ), 100 );
	}

	/** Број на завршени нарачки на купувачот (вклучително мигрираните). */
	public static function completed_orders( $user_id ) {
		if ( ! $user_id ) {
			return 0;
		}
		$ids = wc_get_orders( array(
			'customer_id' => $user_id,
			'status'      => array( 'wc-completed' ),
			'limit'       => -1,
			'return'      => 'ids',
		) );
		return count( $ids );
	}

	public static function is_loyal( $user_id ) {
		return self::completed_orders( $user_id ) >= LAVANDA_LOYALTY_MIN_ORDERS;
	}

	public static function loyalty_discount( $cart ) {
		if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
			return;
		}
		$user_id = get_current_user_id();
		if ( ! self::is_loyal( $user_id ) ) {
			return;
		}
		$discount = round( $cart->get_subtotal() * LAVANDA_LOYALTY_PERCENT / 100 );
		if ( $discount > 0 ) {
			$cart->add_fee( sprintf( 'Попуст за лојалност (%d%%)', LAVANDA_LOYALTY_PERCENT ), -$discount, false );
		}
	}

	/** Кога важи бесплатна достава (П1/П2), не се нуди платената. */
	public static function hide_paid_shipping_when_free( $rates ) {
		$free = array_filter( $rates, function ( $rate ) {
			return 'free_shipping' === $rate->method_id;
		} );
		if ( ! $free ) {
			return $rates;
		}
		return array_filter( $rates, function ( $rate ) {
			return 'flat_rate' !== $rate->method_id;
		} );
	}
}
