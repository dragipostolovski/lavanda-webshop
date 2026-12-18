<?php
/**
 * Шаблон Strategy од класниот дијаграм (ДЗ2): RecommendationStrategy и две стратегии.
 * Нова стратегија (на пр. сезонски сет) се додава без промена на кошничката.
 */
defined( 'ABSPATH' ) || exit;

interface Lavanda_Recommendation_Strategy {
	/** Кратко име што се зачувува во ставката на нарачката (rec_strategy). */
	public function key();

	/**
	 * @param array $context ['product_ids' => int[], 'subtotal' => float]
	 * @param int   $limit
	 * @return array[] [ ['product_id' => int, 'reason' => string, 'score' => float], ... ]
	 */
	public function recommend( array $context, $limit );
}

/**
 * 6.2 Предложи често купувани заедно – правила A → B од D6 (Apriori, парови).
 */
class Lavanda_Strategy_Frequently_Bought_Together implements Lavanda_Recommendation_Strategy {

	public function key() {
		return 'fbt';
	}

	public function recommend( array $context, $limit ) {
		$in_cart = array_map( 'absint', $context['product_ids'] );
		$out     = array();
		foreach ( Lavanda_Rules_Store::for_products( $in_cart, 50 ) as $rule ) {
			$b = (int) $rule->product_b_id;
			if ( in_array( $b, $in_cart, true ) || isset( $out[ $b ] ) ) {
				continue;
			}
			$product = wc_get_product( $b );
			if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
				continue;
			}
			$a        = wc_get_product( (int) $rule->product_a_id );
			$out[ $b ] = array(
				'product_id' => $b,
				'score'      => (float) $rule->confidence,
				'reason'     => sprintf(
					'%d%% од купувачите на „%s“ го купиле и ова',
					round( $rule->confidence * 100 ),
					$a ? $a->get_name() : ''
				),
			);
			if ( count( $out ) >= $limit ) {
				break;
			}
		}
		return array_values( $out );
	}
}

/**
 * 6.3 Пресметај износ до бесплатна достава – ако износот е под прагот,
 * предлага најевтини производи што сами го надминуваат недостигот.
 */
class Lavanda_Strategy_Free_Shipping_Threshold implements Lavanda_Recommendation_Strategy {

	public function key() {
		return 'threshold';
	}

	public static function missing( $subtotal ) {
		return max( 0, LAVANDA_FREE_SHIPPING_THRESHOLD - (float) $subtotal );
	}

	public function recommend( array $context, $limit ) {
		$missing = self::missing( $context['subtotal'] );
		if ( $missing <= 0 ) {
			return array();
		}
		$ids = wc_get_products( array(
			'status'       => 'publish',
			'limit'        => -1,
			'return'       => 'ids',
			'stock_status' => 'instock',
			'exclude'      => array_map( 'absint', $context['product_ids'] ),
		) );
		$candidates = array();
		foreach ( $ids as $id ) {
			$product = wc_get_product( $id );
			$price   = (float) $product->get_price();
			if ( $price >= $missing ) {
				$candidates[] = array(
					'product_id' => $id,
					'score'      => 1 / ( 1 + $price - $missing ), // поблиску до недостигот = подобро
					'reason'     => 'Со овој производ добивате бесплатна достава',
				);
			}
		}
		usort( $candidates, function ( $x, $y ) {
			return $y['score'] <=> $x['score'];
		} );
		return array_slice( $candidates, 0, $limit );
	}
}
