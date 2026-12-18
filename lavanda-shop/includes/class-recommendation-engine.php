<?php
/**
 * RecommendationEngine – процес 6 „Препорака“ од ДФД (6.1, 6.2, 6.3).
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Recommendation_Engine {

	/** Праговите за Apriori (мали бидејќи продавницата има ~250 нарачки месечно). */
	const MIN_SUPPORT    = 0.02; // парот е во барем 2 % од нарачките
	const MIN_CONFIDENCE = 0.15; // барем 15 % од купувачите на A купиле и B
	const MAX_ORDERS     = 5000; // последните N нарачки (мигрирани + нови)

	/** @return Lavanda_Recommendation_Strategy[] */
	public static function strategies() {
		return apply_filters( 'lavanda_recommendation_strategies', array(
			new Lavanda_Strategy_Frequently_Bought_Together(),
			new Lavanda_Strategy_Free_Shipping_Threshold(),
		) );
	}

	public static function strategy( $key ) {
		foreach ( self::strategies() as $s ) {
			if ( $s->key() === $key ) {
				return $s;
			}
		}
		return null;
	}

	/**
	 * 6.1 Пресметај асоцијативни правила од историјата на нарачки (D3 → D6).
	 * Apriori за парови: прво чести поединечни производи, потоа парови од нив.
	 *
	 * @return int број на правила
	 */
	public static function compute_rules() {
		$order_ids = wc_get_orders( array(
			'limit'   => self::MAX_ORDERS,
			'status'  => array( 'wc-completed', 'wc-processing' ),
			'orderby' => 'date',
			'order'   => 'DESC',
			'return'  => 'ids',
			'type'    => 'shop_order',
		) );

		$baskets = array();
		foreach ( $order_ids as $order_id ) {
			$order = wc_get_order( $order_id );
			if ( ! $order ) {
				continue;
			}
			$items = array();
			foreach ( $order->get_items() as $item ) {
				$items[ (int) $item->get_product_id() ] = true;
			}
			if ( $items ) {
				$baskets[] = array_keys( $items );
			}
		}
		$n = count( $baskets );
		if ( 0 === $n ) {
			Lavanda_Rules_Store::replace_all( array() );
			return 0;
		}

		$min_count = max( 2, (int) ceil( self::MIN_SUPPORT * $n ) );

		// Чекор 1: чести поединечни производи.
		$single = array();
		foreach ( $baskets as $basket ) {
			foreach ( $basket as $p ) {
				$single[ $p ] = ( $single[ $p ] ?? 0 ) + 1;
			}
		}
		$frequent = array_filter( $single, function ( $c ) use ( $min_count ) {
			return $c >= $min_count;
		} );

		// Чекор 2: парови само од чести производи (Apriori својство).
		$pairs = array();
		foreach ( $baskets as $basket ) {
			$basket = array_values( array_filter( $basket, function ( $p ) use ( $frequent ) {
				return isset( $frequent[ $p ] );
			} ) );
			sort( $basket );
			$k = count( $basket );
			for ( $i = 0; $i < $k; $i++ ) {
				for ( $j = $i + 1; $j < $k; $j++ ) {
					$key           = $basket[ $i ] . ':' . $basket[ $j ];
					$pairs[ $key ] = ( $pairs[ $key ] ?? 0 ) + 1;
				}
			}
		}

		// Чекор 3: правила A → B и B → A со поддршка, доверба и lift.
		$rules = array();
		foreach ( $pairs as $key => $count ) {
			if ( $count < $min_count ) {
				continue;
			}
			list( $x, $y ) = array_map( 'intval', explode( ':', $key ) );
			foreach ( array( array( $x, $y ), array( $y, $x ) ) as $dir ) {
				list( $a, $b ) = $dir;
				$confidence    = $count / $single[ $a ];
				if ( $confidence < self::MIN_CONFIDENCE ) {
					continue;
				}
				$rules[] = array(
					'a'          => $a,
					'b'          => $b,
					'count'      => $count,
					'support'    => round( $count / $n, 4 ),
					'confidence' => round( $confidence, 4 ),
					'lift'       => round( $confidence / ( $single[ $b ] / $n ), 4 ),
				);
			}
		}

		Lavanda_Rules_Store::replace_all( $rules );
		update_option( 'lavanda_rules_basket_count', $n );
		return count( $rules );
	}

	/**
	 * Препораки за контекст (страница за производ или кошничка).
	 *
	 * @return array[] со product_id, reason, strategy
	 */
	public static function recommend( array $context, $limit = 3, $only = null ) {
		$context = wp_parse_args( $context, array( 'product_ids' => array(), 'subtotal' => 0 ) );
		$result  = array();
		foreach ( self::strategies() as $strategy ) {
			if ( $only && $strategy->key() !== $only ) {
				continue;
			}
			foreach ( $strategy->recommend( $context, $limit ) as $rec ) {
				if ( isset( $result[ $rec['product_id'] ] ) ) {
					continue;
				}
				$rec['strategy']                = $strategy->key();
				$result[ $rec['product_id'] ] = $rec;
			}
		}
		return array_slice( array_values( $result ), 0, $limit );
	}
}
