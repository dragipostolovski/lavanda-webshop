<?php
/**
 * Извештаи за бизнис случајот (ДЗ3, т. 2) – админ мени „Лаванда“.
 *  1. Месечен извештај за ПВН и дополнителна продажба (Ц1)       – сумарен, периодичен
 *  2. Ефект на препораките по стратегија и правило (6.1–6.3)    – детален, периодичен
 *  3. Оперативен извештај за пратки и откуп (процес 5)          – детален, дневен
 *  4. Извештај за миграција и задржани купувачи (Ц3)             – сумарен
 *  5. Исклучоци: пратки со 2 неуспешни обиди, ненаплатен откуп    – по потреба (exception)
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Reports {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_lavanda_compute_rules', array( __CLASS__, 'handle_compute' ) );
		add_action( 'admin_post_lavanda_export_csv', array( __CLASS__, 'export_csv' ) );
	}

	public static function menu() {
		add_menu_page( 'Лаванда – извештаи', 'Лаванда', 'lavanda_view_reports', 'lavanda-reports', array( __CLASS__, 'render' ), 'dashicons-chart-bar', 56 );
		add_submenu_page( 'lavanda-reports', 'Извештаи', 'Извештаи', 'lavanda_view_reports', 'lavanda-reports', array( __CLASS__, 'render' ) );
		add_submenu_page( 'lavanda-reports', 'Правила за препорака', 'Правила за препорака', 'lavanda_view_reports', 'lavanda-rules', array( __CLASS__, 'render_rules' ) );
	}

	/** Сите нарачки од последните N месеци (без откажани/неуспешни). */
	private static function orders_since( $months ) {
		$from = gmdate( 'Y-m-01', strtotime( '-' . ( $months - 1 ) . ' months', current_time( 'timestamp' ) ) );
		return wc_get_orders( array(
			'limit'        => -1,
			'type'         => 'shop_order',
			'status'       => array( 'wc-completed', 'wc-processing', 'wc-on-hold' ),
			'date_created' => '>=' . $from,
		) );
	}

	/** Ред по месец: нарачки, приход, ПВН, % нарачки со доп. продажба, приход од доп. продажба. */
	public static function monthly( $months = 6 ) {
		$rows = array();
		for ( $i = $months - 1; $i >= 0; $i-- ) {
			$key          = gmdate( 'Y-m', strtotime( "-{$i} months", current_time( 'timestamp' ) ) );
			$rows[ $key ] = array( 'month' => $key, 'orders' => 0, 'revenue' => 0, 'upsell_orders' => 0, 'upsell_revenue' => 0, 'web' => 0 );
		}
		foreach ( self::orders_since( $months ) as $order ) {
			$key = $order->get_date_created()->date( 'Y-m' );
			if ( ! isset( $rows[ $key ] ) ) {
				continue;
			}
			$goods = (float) $order->get_subtotal();
			$rows[ $key ]['orders']++;
			$rows[ $key ]['revenue'] += $goods;
			if ( ! $order->get_meta( '_lavanda_migrated' ) ) {
				$rows[ $key ]['web']++;
			}
			$has_upsell = false;
			foreach ( $order->get_items() as $item ) {
				if ( 'yes' === $item->get_meta( '_lavanda_is_upsell' ) ) {
					$has_upsell                       = true;
					$rows[ $key ]['upsell_revenue'] += (float) $item->get_subtotal();
				}
			}
			if ( $has_upsell ) {
				$rows[ $key ]['upsell_orders']++;
			}
		}
		foreach ( $rows as &$r ) {
			$r['aov']        = $r['orders'] ? $r['revenue'] / $r['orders'] : 0;
			$r['upsell_pct'] = $r['orders'] ? 100 * $r['upsell_orders'] / $r['orders'] : 0;
		}
		return array_values( $rows );
	}

	public static function by_strategy( $months = 3 ) {
		$out = array();
		foreach ( self::orders_since( $months ) as $order ) {
			foreach ( $order->get_items() as $item ) {
				$s = $item->get_meta( '_lavanda_rec_strategy' );
				if ( ! $s ) {
					continue;
				}
				$out[ $s ]           = $out[ $s ] ?? array( 'items' => 0, 'revenue' => 0 );
				$out[ $s ]['items'] += $item->get_quantity();
				$out[ $s ]['revenue'] += (float) $item->get_subtotal();
			}
		}
		return $out;
	}

	public static function shipments() {
		$counts     = array_fill_keys( array_keys( Lavanda_Shipment::states() ), 0 );
		$exceptions = array();
		$cod_open   = 0;
		$orders     = wc_get_orders( array(
			'limit'    => -1,
			'type'     => 'shop_order',
			'meta_key' => '_lavanda_shipment_status',
		) );
		foreach ( $orders as $order ) {
			$s = Lavanda_Shipment::get_status( $order );
			if ( isset( $counts[ $s ] ) ) {
				$counts[ $s ]++;
			}
			$open = ! in_array( $s, array( 'delivered', 'returned', 'cancelled' ), true );
			if ( $open && 'cod' === $order->get_payment_method() ) {
				$cod_open += (float) $order->get_total();
			}
			if ( 'failed_attempt' === $s || 'returned' === $s ) {
				$exceptions[] = $order;
			}
		}
		return compact( 'counts', 'exceptions', 'cod_open' );
	}

	public static function migration() {
		$migrated = get_users( array( 'meta_key' => 'lavanda_source', 'meta_value' => 'instagram', 'fields' => 'ID' ) );
		$active   = 0;
		foreach ( $migrated as $user_id ) {
			$web = wc_get_orders( array(
				'customer_id'  => $user_id,
				'limit'        => 1,
				'return'       => 'ids',
				'meta_key'     => '_lavanda_migrated',
				'meta_compare' => 'NOT EXISTS',
			) );
			if ( $web ) {
				$active++;
			}
		}
		$total = count( $migrated );
		return array( 'total' => $total, 'active' => $active, 'pct' => $total ? 100 * $active / $total : 0 );
	}

	/* ---------------- Приказ ---------------- */

	public static function render() {
		$months   = self::monthly( 6 );
		$last     = end( $months );
		$max_aov  = max( LAVANDA_AOV_TARGET * 1.2, max( wp_list_pluck( $months, 'aov' ) ) );
		$strat    = self::by_strategy( 3 );
		$ship     = self::shipments();
		$mig      = self::migration();
		$states   = Lavanda_Shipment::states();
		?>
		<div class="wrap lavanda-admin">
			<h1>Лаванда – извештаи</h1>
			<p class="description">Податоците се од WooCommerce нарачките (D3), правилата (D6) и пратките (D5). Демо продавницата содржи генерирана историја.</p>

			<div class="lavanda-kpis">
				<div class="lavanda-kpi"><span>ПВН овој месец</span><strong><?php echo esc_html( lavanda_money( $last['aov'] ) ); ?></strong><em>цел ≥ <?php echo esc_html( lavanda_money( LAVANDA_AOV_TARGET ) ); ?> (Ц1)</em></div>
				<div class="lavanda-kpi"><span>Нарачки со доп. продажба</span><strong><?php echo esc_html( round( $last['upsell_pct'] ) ); ?> %</strong><em>овој месец</em></div>
				<div class="lavanda-kpi"><span>Мигрирани купувачи што нарачале онлајн</span><strong><?php echo esc_html( round( $mig['pct'] ) ); ?> %</strong><em><?php echo (int) $mig['active']; ?> од <?php echo (int) $mig['total']; ?> · цел ≥ 60 % (Ц3)</em></div>
				<div class="lavanda-kpi"><span>Откуп за наплата</span><strong><?php echo esc_html( lavanda_money( $ship['cod_open'] ) ); ?></strong><em>пратки во тек</em></div>
			</div>

			<h2>1. Месечен извештај: ПВН и дополнителна продажба (Ц1)</h2>
			<table class="widefat striped lavanda-table">
				<thead><tr><th>Месец</th><th>Нарачки</th><th>од нив преку веб</th><th>Приход (стоки)</th><th>ПВН</th><th></th><th>% со доп. продажба</th><th>Приход од доп. продажба</th></tr></thead>
				<tbody>
				<?php foreach ( $months as $m ) : ?>
					<tr>
						<td><?php echo esc_html( date_i18n( 'm.Y', strtotime( $m['month'] . '-01' ) ) ); ?></td>
						<td><?php echo (int) $m['orders']; ?></td>
						<td><?php echo (int) $m['web']; ?></td>
						<td><?php echo esc_html( lavanda_money( $m['revenue'] ) ); ?></td>
						<td><strong><?php echo esc_html( lavanda_money( $m['aov'] ) ); ?></strong></td>
						<td class="lavanda-bar-cell"><div class="lavanda-bar <?php echo $m['aov'] >= LAVANDA_AOV_TARGET ? 'ok' : ''; ?>" style="width:<?php echo esc_attr( round( 100 * $m['aov'] / $max_aov ) ); ?>%"></div><i style="left:<?php echo esc_attr( round( 100 * LAVANDA_AOV_TARGET / $max_aov ) ); ?>%"></i></td>
						<td><?php echo esc_html( round( $m['upsell_pct'] ) ); ?> %</td>
						<td><?php echo esc_html( lavanda_money( $m['upsell_revenue'] ) ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=lavanda_export_csv' ), 'lavanda_csv' ) ); ?>">Извези CSV</a></p>

			<h2>2. Ефект на препораките (последни 3 месеци)</h2>
			<table class="widefat striped lavanda-table lavanda-table--narrow">
				<thead><tr><th>Стратегија</th><th>Прифатени ставки</th><th>Приход</th></tr></thead>
				<tbody>
				<?php foreach ( array( 'fbt', 'threshold' ) as $key ) : ?>
					<tr><td><?php echo esc_html( Lavanda_Storefront::strategy_label( $key ) ); ?></td>
						<td><?php echo (int) ( $strat[ $key ]['items'] ?? 0 ); ?></td>
						<td><?php echo esc_html( lavanda_money( $strat[ $key ]['revenue'] ?? 0 ) ); ?></td></tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<p>Деталите по правило (поддршка, доверба, lift): <a href="<?php echo esc_url( admin_url( 'admin.php?page=lavanda-rules' ) ); ?>">Правила за препорака</a>.</p>

			<h2>3. Пратки по статус</h2>
			<table class="widefat striped lavanda-table lavanda-table--narrow">
				<thead><tr><th>Статус</th><th>Пратки</th></tr></thead>
				<tbody>
				<?php foreach ( $ship['counts'] as $s => $c ) : ?>
					<tr><td><?php echo esc_html( $states[ $s ] ); ?></td><td><?php echo (int) $c; ?></td></tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<h2>4. Исклучоци: неуспешни и вратени пратки</h2>
			<?php if ( ! $ship['exceptions'] ) : ?>
				<p>Нема пратки со проблем.</p>
			<?php else : ?>
				<table class="widefat striped lavanda-table lavanda-table--narrow">
					<thead><tr><th>Нарачка</th><th>Купувач</th><th>Статус</th><th>Обиди</th><th>Износ</th></tr></thead>
					<tbody>
					<?php foreach ( $ship['exceptions'] as $o ) : ?>
						<tr><td><a href="<?php echo esc_url( $o->get_edit_order_url() ); ?>">#<?php echo (int) $o->get_id(); ?></a></td>
							<td><?php echo esc_html( $o->get_formatted_billing_full_name() ); ?></td>
							<td><?php echo esc_html( $states[ Lavanda_Shipment::get_status( $o ) ] ); ?></td>
							<td><?php echo (int) $o->get_meta( '_lavanda_attempts' ); ?></td>
							<td><?php echo esc_html( lavanda_money( $o->get_total() ) ); ?></td></tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
		<?php
	}

	public static function render_rules() {
		$rules = Lavanda_Rules_Store::all( 40 );
		?>
		<div class="wrap lavanda-admin">
			<h1>Правила за препорака (D6)</h1>
			<p>Пресметани од <?php echo (int) get_option( 'lavanda_rules_basket_count', 0 ); ?> нарачки ·
				последно: <?php echo esc_html( get_option( 'lavanda_rules_computed_at', '—' ) ); ?> ·
				прагови: поддршка ≥ <?php echo esc_html( Lavanda_Recommendation_Engine::MIN_SUPPORT * 100 ); ?> %, доверба ≥ <?php echo esc_html( Lavanda_Recommendation_Engine::MIN_CONFIDENCE * 100 ); ?> %.</p>
			<?php if ( current_user_can( 'manage_woocommerce' ) ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="lavanda_compute_rules">
				<?php wp_nonce_field( 'lavanda_compute' ); ?>
				<button class="button button-primary">Пресметај повторно (6.1)</button>
			</form>
			<?php endif; ?>
			<table class="widefat striped lavanda-table" style="margin-top:12px">
				<thead><tr><th>Ако купи (A)</th><th>Препорачај (B)</th><th>Нарачки со двата</th><th>Поддршка</th><th>Доверба</th><th>Lift</th></tr></thead>
				<tbody>
				<?php foreach ( $rules as $r ) : $a = wc_get_product( $r->product_a_id ); $b = wc_get_product( $r->product_b_id ); ?>
					<tr><td><?php echo esc_html( $a ? $a->get_name() : '#' . $r->product_a_id ); ?></td>
						<td><?php echo esc_html( $b ? $b->get_name() : '#' . $r->product_b_id ); ?></td>
						<td><?php echo (int) $r->pair_count; ?></td>
						<td><?php echo esc_html( round( $r->support * 100, 1 ) ); ?> %</td>
						<td><?php echo esc_html( round( $r->confidence * 100 ) ); ?> %</td>
						<td><?php echo esc_html( round( $r->lift, 2 ) ); ?></td></tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	public static function handle_compute() {
		check_admin_referer( 'lavanda_compute' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Немате дозвола.' );
		}
		Lavanda_Recommendation_Engine::compute_rules();
		wp_safe_redirect( admin_url( 'admin.php?page=lavanda-rules' ) );
		exit;
	}

	public static function export_csv() {
		check_admin_referer( 'lavanda_csv' );
		if ( ! current_user_can( 'lavanda_view_reports' ) ) {
			wp_die( 'Немате дозвола.' );
		}
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=lavanda-pvn.csv' );
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'mesec', 'naracki', 'preku_veb', 'prihod', 'pvn', 'procent_dop_prodazba', 'prihod_dop_prodazba' ) );
		foreach ( self::monthly( 12 ) as $m ) {
			fputcsv( $out, array( $m['month'], $m['orders'], $m['web'], round( $m['revenue'] ), round( $m['aov'] ), round( $m['upsell_pct'], 1 ), round( $m['upsell_revenue'] ) ) );
		}
		fclose( $out );
		exit;
	}
}
