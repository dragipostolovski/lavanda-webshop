<?php
/**
 * D6 „Правила за препорака“ – табелата association_rule од логичкиот модел (ДЗ2).
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Rules_Store {

	const DB_VERSION = '1';

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'lavanda_association_rule';
	}

	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$charset = $wpdb->get_charset_collate();
		dbDelta( "CREATE TABLE {$table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			product_a_id BIGINT UNSIGNED NOT NULL,
			product_b_id BIGINT UNSIGNED NOT NULL,
			pair_count INT UNSIGNED NOT NULL DEFAULT 0,
			support DECIMAL(6,4) NOT NULL DEFAULT 0,
			confidence DECIMAL(6,4) NOT NULL DEFAULT 0,
			lift DECIMAL(8,4) NOT NULL DEFAULT 0,
			computed_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY product_a (product_a_id)
		) {$charset};" );
		update_option( 'lavanda_db_version', self::DB_VERSION );
	}

	public static function maybe_install() {
		global $wpdb;
		$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', self::table() ) );
		if ( get_option( 'lavanda_db_version' ) !== self::DB_VERSION || ! $exists ) {
			self::install();
		}
	}

	/** Ги заменува сите правила со нови (по секое пресметување). */
	public static function replace_all( array $rules ) {
		global $wpdb;
		self::maybe_install();
		$table = self::table();
		$wpdb->query( "DELETE FROM {$table}" );
		$now = current_time( 'mysql' );
		foreach ( $rules as $r ) {
			$wpdb->insert( $table, array(
				'product_a_id' => $r['a'],
				'product_b_id' => $r['b'],
				'pair_count'   => $r['count'],
				'support'      => $r['support'],
				'confidence'   => $r['confidence'],
				'lift'         => $r['lift'],
				'computed_at'  => $now,
			) );
		}
		update_option( 'lavanda_rules_computed_at', $now );
	}

	/** Правила A → B за дадени производи, подредени по доверба. */
	public static function for_products( array $product_ids, $limit = 20 ) {
		global $wpdb;
		$product_ids = array_values( array_filter( array_map( 'absint', $product_ids ) ) );
		if ( ! $product_ids ) {
			return array();
		}
		$table = self::table();
		$in    = implode( ',', $product_ids );
		return $wpdb->get_results( $wpdb->prepare(
			"SELECT product_a_id, product_b_id, pair_count, support, confidence, lift
			 FROM {$table} WHERE product_a_id IN ({$in})
			 ORDER BY confidence DESC, support DESC LIMIT %d",
			$limit
		) );
	}

	public static function all( $limit = 50 ) {
		global $wpdb;
		$table = self::table();
		return $wpdb->get_results( $wpdb->prepare(
			"SELECT * FROM {$table} ORDER BY confidence DESC, support DESC LIMIT %d",
			$limit
		) );
	}

	public static function count() {
		global $wpdb;
		$table = self::table();
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
	}
}
