<?php
/**
 * Демо податоци за продавницата „Лаванда“ (се повикува еднаш од blueprint.json).
 *
 * Временска линија на демото:
 *  - месеци −5 до −3: историја мигрирана од Instagram DM / Excel (откуп, без препораки, ПВН ≈ 900 ден.)
 *  - месеци −2 до 0: нарачки преку веб продавницата со „Често купувано заедно“ и прагот 1.500 ден.
 */
defined( 'ABSPATH' ) || exit;

function lavanda_demo_products() {
	// slug => [име, категорија, цена, слика, краток опис]
	return array(
		'sapun-lavanda'   => array( 'Сапун со лаванда', 'Сапуни', 250, 'sapun-lavanda', 'Рачно изработен сапун со масло од лаванда и маслиново масло, 100 g.' ),
		'sapun-neven'     => array( 'Сапун со невен', 'Сапуни', 250, 'sapun-neven', 'Нежен сапун со екстракт од невен за чувствителна кожа, 100 g.' ),
		'sapun-jaglen'    => array( 'Сапун со активен јаглен', 'Сапуни', 280, 'sapun-jaglen', 'Длабинско чистење за мешана и масна кожа, 100 g.' ),
		'krema-race'      => array( 'Крема за раце со лаванда', 'Креми', 390, 'krema-race', 'Хранлива крема со шеа путер и лаванда, 75 ml.' ),
		'krema-lice'      => array( 'Крема за лице со шипка', 'Креми', 790, 'krema-lice', 'Лесна дневна крема со масло од шипка, 50 ml.' ),
		'balsam-usni'     => array( 'Балсам за усни', 'Балсами', 180, 'balsam-usni', 'Пчелин восок, какао путер и ванила.' ),
		'sampon-ruzmarin' => array( 'Тврд шампон со рузмарин', 'Коса', 450, 'sampon-ruzmarin', 'Шампон без пластика, за 60–80 миења.' ),
		'balsam-kosa'     => array( 'Балсам за коса', 'Коса', 520, 'balsam-kosa', 'Природен балсам со арганово масло, 200 ml.' ),
		'maslo-telo'      => array( 'Масло за тело со лаванда', 'Креми', 650, 'maslo-telo', 'Суво масло за тело и масажа, 100 ml.' ),
		'svekja-lavanda'  => array( 'Мирисна свеќа „Лаванда“', 'Свеќи', 690, 'svekja-lavanda', 'Свеќа од сојин восок, 40 часа горење.' ),
		'stapcinja'       => array( 'Мирисни стапчиња', 'Свеќи', 590, 'stapcinja', 'Дифузер со етерично масло од лаванда, 100 ml.' ),
		'podarocen-set'   => array( 'Подарочен сет „Лаванда“', 'Подароци', 1390, 'podarocen-set', 'Сапун, крема за раце, балсам за усни и свеќа во подарочна кутија.' ),
	);
}

/** Шеми на заедничко купување (од „историјата“) – од нив Apriori ги учи правилата. */
function lavanda_demo_patterns() {
	return array(
		array( array( 'sapun-lavanda', 'krema-race' ), 26 ),
		array( array( 'krema-lice', 'balsam-usni' ), 16 ),
		array( array( 'sampon-ruzmarin', 'balsam-kosa' ), 18 ),
		array( array( 'svekja-lavanda', 'stapcinja' ), 12 ),
		array( array( 'sapun-neven', 'krema-race' ), 10 ),
		array( array( 'maslo-telo', 'sapun-lavanda' ), 10 ),
		array( array( 'sapun-jaglen', 'krema-lice' ), 8 ),
		array( array( 'sapun-lavanda', 'krema-race', 'balsam-usni' ), 8 ),
		array( array( 'sapun-lavanda', 'svekja-lavanda' ), 6 ),
		array( array( 'podarocen-set' ), 6 ),
		array( array( 'sapun-lavanda' ), 8 ),
		array( array( 'balsam-usni' ), 6 ),
		array( array( 'krema-race' ), 6 ),
		array( array( 'svekja-lavanda' ), 5 ),
	);
}

function lavanda_demo_people() {
	return array(
		array( 'Марија', 'Стојановска', 'Скопје', 'Партизанска 12', 'instagram' ),
		array( 'Елена', 'Николовска', 'Битола', 'Широк Сокак 45', 'instagram' ),
		array( 'Ивана', 'Трајковска', 'Охрид', 'Македонски просветители 8', 'instagram' ),
		array( 'Сара', 'Петрова', 'Скопје', 'Илинденска 101', 'instagram' ),
		array( 'Јована', 'Ристовска', 'Куманово', 'Октомвриска револуција 3', 'instagram' ),
		array( 'Ана', 'Димитрова', 'Тетово', 'Илинденска 22', 'instagram' ),
		array( 'Катерина', 'Јованова', 'Прилеп', 'Гоце Делчев 17', 'instagram' ),
		array( 'Симона', 'Ангеловска', 'Штип', 'Ванчо Прке 9', 'instagram' ),
		array( 'Теодора', 'Митревска', 'Велес', 'Благој Ѓорев 31', 'instagram' ),
		array( 'Николина', 'Костова', 'Струмица', 'Маршал Тито 55', 'instagram' ),
		array( 'Билјана', 'Илиевска', 'Гостивар', 'Браќа Гиновски 4', 'instagram' ),
		array( 'Мила', 'Блажевска', 'Скопје', 'Кузман Јосифовски Питу 18', 'instagram' ),
		array( 'Александра', 'Георгиевска', 'Кавадарци', 'Илинденска 6', 'instagram' ),
		array( 'Душица', 'Спасовска', 'Кочани', 'Раде Кратовче 14', 'instagram' ),
		array( 'Христина', 'Велковска', 'Скопје', 'Васил Ѓоргов 27', 'instagram' ),
		array( 'Виктор', 'Здравковски', 'Скопје', 'Даме Груев 2', 'instagram' ),
		array( 'Горан', 'Ташевски', 'Битола', 'Пеце Матичевски 11', 'instagram' ),
		array( 'Ема', 'Тодоровска', 'Охрид', 'Кеј Македонија 5', 'instagram' ),
		array( 'Лина', 'Арсовска', 'Скопје', 'Борис Трајковски 77', 'instagram' ),
		array( 'Петра', 'Наумовска', 'Струга', 'Маршал Тито 40', 'instagram' ),
		array( 'Даниела', 'Цветковска', 'Скопје', 'Јане Сандански 90', 'web' ),
		array( 'Марко', 'Стефановски', 'Скопје', 'Мито Хаџивасилев 20', 'web' ),
		array( 'Нина', 'Јанева', 'Велес', 'Панко Брашнар 8', 'web' ),
		array( 'Тамара', 'Ѓорѓиевска', 'Скопје', 'Козле 64', 'web' ),
		array( 'Ирена', 'Маркова', 'Битола', 'Иван Милутиновиќ 15', 'web' ),
	);
}

/**
 * @param string $stage all | base | history | web | finish
 *   (во Playground секој чекор се извршува посебно за да не истече времето на барањето)
 */
function lavanda_seed_demo( $stage = 'all' ) {
	if ( get_option( 'lavanda_demo_seeded' ) ) {
		return 'already';
	}
	add_filter( 'pre_wp_mail', '__return_false' ); // без е-пошта при генерирање
	wp_set_current_user( 1 );
	$stages = 'all' === $stage ? array( 'base', 'history', 'web', 'finish' ) : array( $stage );
	foreach ( $stages as $st ) {
		mt_srand( 269066 + crc32( $st ) % 1000 );
		if ( 'base' === $st ) {
			Lavanda_Rules_Store::install();
			lavanda_demo_settings();
			lavanda_demo_create_products();
			lavanda_demo_shipping_zone();
			lavanda_demo_create_customers();
		} elseif ( 'finish' === $st ) {
			lavanda_demo_create_orders( lavanda_demo_product_ids(), lavanda_demo_customer_list(), 'shipments' );
			Lavanda_Recommendation_Engine::compute_rules();
			update_option( 'lavanda_demo_seeded', current_time( 'mysql' ) );
		} else {
			lavanda_demo_create_orders( lavanda_demo_product_ids(), lavanda_demo_customer_list(), $st );
		}
	}
	return 'ok: ' . implode( ', ', $stages );
}

function lavanda_demo_product_ids() {
	$ids = array();
	foreach ( array_keys( lavanda_demo_products() ) as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( $post ) {
			$ids[ $slug ] = $post->ID;
		}
	}
	return $ids;
}

function lavanda_demo_customer_list() {
	$out = array();
	foreach ( get_users( array( 'role' => 'customer', 'orderby' => 'ID', 'order' => 'ASC' ) ) as $u ) {
		$out[] = array( 'id' => $u->ID, 'source' => get_user_meta( $u->ID, 'lavanda_source', true ) );
	}
	return $out;
}

function lavanda_demo_settings() {
	update_option( 'blogname', 'Лаванда' );
	update_option( 'blogdescription', 'Рачно изработена природна козметика' );
	update_option( 'woocommerce_currency', 'MKD' );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_price_thousand_sep', '.' );
	update_option( 'woocommerce_price_decimal_sep', ',' );
	update_option( 'woocommerce_price_num_decimals', 0 );
	update_option( 'woocommerce_default_country', 'MK' );
	update_option( 'woocommerce_store_city', 'Скопје' );
	update_option( 'woocommerce_store_address', 'ул. Македонија 1' );
	update_option( 'woocommerce_store_postcode', '1000' );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'MK' ) );
	update_option( 'woocommerce_ship_to_countries', '' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_checkout_privacy_policy_text', 'Личните податоци се користат за обработка на нарачката и достава, согласно нашата [privacy_policy] (ЗЗЛП).' );
	update_option( 'woocommerce_registration_privacy_policy_text', 'Личните податоци се користат согласно нашата [privacy_policy].' );
	update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
	update_option( 'woocommerce_task_list_hidden', 'yes' );
	update_option( 'woocommerce_show_marketplace_suggestions', 'no' );
	update_option( 'woocommerce_cod_settings', array(
		'enabled'            => 'yes',
		'title'              => 'Плаќање при достава (откуп)',
		'description'        => 'Плаќате во готово на курирот при преземање на пратката.',
		'instructions'       => 'Подгответе го износот за курирот.',
		'enable_for_methods' => array(),
		'enable_for_virtual' => 'yes',
	) );

	// Класична кошничка и наплата (шорткодови), за да работат куките на plugin-от.
	foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]' ) as $page => $shortcode ) {
		$id = wc_get_page_id( $page );
		if ( $id > 0 ) {
			wp_update_post( array( 'ID' => $id, 'post_content' => '<!-- wp:shortcode -->' . $shortcode . '<!-- /wp:shortcode -->' ) );
		}
	}
	// Македонски наслови на страниците на WooCommerce.
	$slugs = array( 'shop' => 'shop', 'cart' => 'cart', 'checkout' => 'checkout', 'myaccount' => 'my-account' );
	foreach ( array( 'shop' => 'Продавница', 'cart' => 'Кошничка', 'checkout' => 'Наплата', 'myaccount' => 'Моја сметка' ) as $page => $title ) {
		$id = wc_get_page_id( $page );
		if ( $id > 0 ) {
			wp_update_post( array( 'ID' => $id, 'post_title' => $title, 'post_name' => $slugs[ $page ] ) );
		}
	}
	// Без примерите од WordPress и без виџети во страничната лента.
	foreach ( array( 'sample-page' => 'page', 'hello-world' => 'post', 'privacy-policy' => 'page' ) as $slug => $type ) {
		$p = get_page_by_path( $slug, OBJECT, $type );
		if ( $p && 'privacy-policy' !== $slug ) {
			wp_delete_post( $p->ID, true );
		}
	}
	update_option( 'sidebars_widgets', array( 'wp_inactive_widgets' => array(), 'array_version' => 3 ) );
	update_user_meta( 1, 'show_admin_bar_front', 'false' );

	// Мени: Продавница, Кошничка, Моја сметка.
	$menu_id = wp_create_nav_menu( 'Главно мени' );
	if ( ! is_wp_error( $menu_id ) ) {
		foreach ( array( 'shop', 'cart', 'myaccount' ) as $page ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-object-id' => wc_get_page_id( $page ),
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}
		set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu_id, 'handheld' => $menu_id ) );
	}
	update_option( 'page_on_front', wc_get_page_id( 'shop' ) );
	update_option( 'show_on_front', 'page' );

	// Админот е и купувачка „Ана Петровска“ (за демото на попустот за лојалност).
	wp_update_user( array( 'ID' => 1, 'first_name' => 'Ана', 'last_name' => 'Петровска', 'display_name' => 'Ана Петровска' ) );
	foreach ( array(
		'billing_first_name' => 'Ана', 'billing_last_name' => 'Петровска', 'billing_address_1' => 'Партизанска 33',
		'billing_city' => 'Скопје', 'billing_postcode' => '1000', 'billing_country' => 'MK', 'billing_phone' => '070 123 456',
		'billing_email' => 'ana@lavanda.test', 'shipping_first_name' => 'Ана', 'shipping_last_name' => 'Петровска',
		'shipping_address_1' => 'Партизанска 33', 'shipping_city' => 'Скопје', 'shipping_postcode' => '1000', 'shipping_country' => 'MK',
	) as $k => $v ) {
		update_user_meta( 1, $k, $v );
	}
	update_user_meta( 1, 'lavanda_source', 'instagram' );
}

function lavanda_demo_create_products() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$ids  = array();
	$cats = array();
	foreach ( lavanda_demo_products() as $slug => $p ) {
		list( $name, $cat, $price, $img, $desc ) = $p;
		if ( ! isset( $cats[ $cat ] ) ) {
			$term         = term_exists( $cat, 'product_cat' ) ?: wp_insert_term( $cat, 'product_cat' );
			$cats[ $cat ] = (int) $term['term_id'];
		}
		$product = new WC_Product_Simple();
		$product->set_name( $name );
		$product->set_slug( $slug );
		$product->set_regular_price( $price );
		$product->set_short_description( $desc );
		$product->set_description( $desc . ' Произведено во Македонија од „Лаванда“.' );
		$product->set_category_ids( array( $cats[ $cat ] ) );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( 300 + mt_rand( 0, 100 ) );
		$product->set_weight( '0.2' );
		$id = $product->save();

		$tmp = wp_tempnam( $img . '.png' );
		copy( LAVANDA_DIR . 'assets/img/' . $img . '.png', $tmp );
		$att = media_handle_sideload( array( 'name' => $img . '.png', 'tmp_name' => $tmp ), $id, $name );
		if ( ! is_wp_error( $att ) ) {
			set_post_thumbnail( $id, $att );
		}
		$ids[ $slug ] = $id;
	}
	return $ids;
}

/** А1/А2: Македонија – достава 150 ден., бесплатна од 1.500 ден. (износ пред попуст). */
function lavanda_demo_shipping_zone() {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'Македонија' );
	$zone->add_location( 'MK', 'country' );
	$zone->save();

	$flat_id = $zone->add_shipping_method( 'flat_rate' );
	update_option( 'woocommerce_flat_rate_' . $flat_id . '_settings', array(
		'title' => 'Достава со курир', 'tax_status' => 'none', 'cost' => (string) LAVANDA_SHIPPING_COST,
	) );
	$free_id = $zone->add_shipping_method( 'free_shipping' );
	update_option( 'woocommerce_free_shipping_' . $free_id . '_settings', array(
		'title' => 'Бесплатна достава', 'requires' => 'min_amount', 'min_amount' => (string) LAVANDA_FREE_SHIPPING_THRESHOLD, 'ignore_discounts' => 'yes',
	) );
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

function lavanda_demo_create_customers() {
	$ids = array();
	foreach ( lavanda_demo_people() as $i => $person ) {
		list( $first, $last, $city, $address, $source ) = $person;
		$login   = 'kupuvac' . ( $i + 1 );
		$user_id = wp_insert_user( array(
			'user_login'   => $login,
			'user_pass'    => wp_generate_password( 16 ),
			'user_email'   => $login . '@lavanda.test',
			'first_name'   => $first,
			'last_name'    => $last,
			'display_name' => $first . ' ' . $last,
			'role'         => 'customer',
		) );
		if ( is_wp_error( $user_id ) ) {
			continue;
		}
		update_user_meta( $user_id, 'lavanda_source', $source );
		foreach ( array( 'billing', 'shipping' ) as $t ) {
			update_user_meta( $user_id, $t . '_first_name', $first );
			update_user_meta( $user_id, $t . '_last_name', $last );
			update_user_meta( $user_id, $t . '_address_1', $address );
			update_user_meta( $user_id, $t . '_city', $city );
			update_user_meta( $user_id, $t . '_country', 'MK' );
		}
		update_user_meta( $user_id, 'billing_phone', '07' . mt_rand( 0, 9 ) . ' ' . mt_rand( 100, 999 ) . ' ' . mt_rand( 100, 999 ) );
		update_user_meta( $user_id, 'billing_email', $login . '@lavanda.test' );
		$ids[] = array( 'id' => $user_id, 'source' => $source );
	}
	return $ids;
}

function lavanda_demo_pick_basket( $ids, $extra_pct = 25 ) {
	static $bag = null;
	if ( null === $bag ) {
		$bag = array();
		foreach ( lavanda_demo_patterns() as $pattern ) {
			for ( $i = 0; $i < $pattern[1]; $i++ ) {
				$bag[] = $pattern[0];
			}
		}
	}
	$basket = $bag[ mt_rand( 0, count( $bag ) - 1 ) ];
	if ( mt_rand( 1, 100 ) <= $extra_pct ) { // понекогаш уште еден случаен производ
		$basket[] = array_rand( $ids );
	}
	return array_values( array_unique( $basket ) );
}

function lavanda_demo_order( $user, $basket, $ids, $date, $args = array() ) {
	$args  = wp_parse_args( $args, array( 'migrated' => false, 'upsell' => array(), 'payment' => 'cod', 'status' => 'completed', 'qty2' => 12 ) );
	$order = wc_create_order( array( 'customer_id' => $user['id'], 'created_via' => $args['migrated'] ? 'lavanda-migration' : 'checkout' ) );
	foreach ( $basket as $slug ) {
		$order->add_product( wc_get_product( $ids[ $slug ] ), mt_rand( 1, 100 ) <= $args['qty2'] ? 2 : 1 );
	}
	foreach ( $args['upsell'] as $slug => $strategy ) {
		$item_id = $order->add_product( wc_get_product( $ids[ $slug ] ), 1 );
		wc_add_order_item_meta( $item_id, '_lavanda_is_upsell', 'yes' );
		wc_add_order_item_meta( $item_id, '_lavanda_rec_strategy', $strategy );
	}
	$customer = new WC_Customer( $user['id'] );
	$order->set_address( $customer->get_billing(), 'billing' );
	$order->set_address( $customer->get_shipping(), 'shipping' );

	$order->calculate_totals( false );
	$subtotal = (float) $order->get_subtotal();
	$ship     = new WC_Order_Item_Shipping();
	if ( $subtotal >= LAVANDA_FREE_SHIPPING_THRESHOLD && ! $args['migrated'] ) {
		$ship->set_props( array( 'method_title' => 'Бесплатна достава', 'method_id' => 'free_shipping', 'total' => 0 ) );
	} else {
		$ship->set_props( array( 'method_title' => 'Достава со курир', 'method_id' => 'flat_rate', 'total' => LAVANDA_SHIPPING_COST ) );
	}
	$order->add_item( $ship );
	$order->set_payment_method( $args['payment'] );
	$order->set_payment_method_title( 'cod' === $args['payment'] ? 'Плаќање при достава (откуп)' : 'Платежна картичка (cPay)' );
	if ( $args['migrated'] ) {
		$order->update_meta_data( '_lavanda_migrated', 1 );
		$order->update_meta_data( '_lavanda_source', 'instagram_dm' );
	}
	$order->calculate_totals( false );
	$order->set_date_created( $date );
	$order->set_status( $args['status'] );
	$order->save();
	return $order;
}

function lavanda_demo_create_orders( $ids, $customers, $phase = 'history' ) {
	$now      = current_time( 'timestamp' );
	$migrated = array_values( array_filter( $customers, function ( $c ) { return 'instagram' === $c['source']; } ) );
	$admin    = array( 'id' => 1, 'source' => 'instagram' );

	$web_users = array_merge( array_slice( $migrated, 0, 14 ), array_filter( $customers, function ( $c ) { return 'web' === $c['source']; } ) );
	$web_users = array_values( $web_users );

	if ( 'history' === $phase ) :
	// Мигрирана историја (Excel/DM): месеци −5..−3, ~30 нарачки месечно во демото.
	for ( $m = 5; $m >= 3; $m-- ) {
		for ( $k = 0; $k < 30; $k++ ) {
			$date = strtotime( "-{$m} months", $now ) + mt_rand( -12, 12 ) * DAY_IN_SECONDS;
			lavanda_demo_order( $migrated[ array_rand( $migrated ) ], lavanda_demo_pick_basket( $ids, 10 ), $ids, $date, array( 'migrated' => true, 'qty2' => 8 ) );
		}
	}
	// Ана: 6 завршени нарачки → има попуст за лојалност.
	for ( $k = 0; $k < 6; $k++ ) {
		lavanda_demo_order( $admin, lavanda_demo_pick_basket( $ids ), $ids, strtotime( '-' . ( 5 - $k % 3 ) . ' months', $now ) - $k * DAY_IN_SECONDS, array( 'migrated' => $k < 4 ) );
	}

	endif;

	if ( 'web' === $phase ) :
	// Веб продавница: месеци −2..0 со растечки удел на дополнителна продажба.
	$upsell_pct = array( 2 => 30, 1 => 45, 0 => 55 );
	foreach ( $upsell_pct as $m => $pct ) {
		$count = 0 === $m ? 20 : 30;
		for ( $k = 0; $k < $count; $k++ ) {
			$date   = 0 === $m ? $now - mt_rand( 2, 15 ) * DAY_IN_SECONDS : strtotime( "-{$m} months", $now ) + mt_rand( -12, 12 ) * DAY_IN_SECONDS;
			$basket = lavanda_demo_pick_basket( $ids );
			$upsell = array();
			if ( mt_rand( 1, 100 ) <= $pct ) {
				$rec = array( 'sapun-lavanda' => 'krema-race', 'krema-race' => 'sapun-lavanda', 'krema-lice' => 'balsam-usni', 'sampon-ruzmarin' => 'balsam-kosa', 'svekja-lavanda' => 'stapcinja', 'sapun-neven' => 'krema-race' );
				$b   = $rec[ $basket[0] ] ?? 'balsam-usni';
				if ( ! in_array( $b, $basket, true ) ) {
					$upsell[ $b ] = 'fbt';
				} else {
					$upsell['balsam-usni'] = 'threshold';
				}
			}
			$payment = mt_rand( 1, 100 ) <= 45 ? 'lavanda_card_demo' : 'cod';
			lavanda_demo_order( $web_users[ array_rand( $web_users ) ], $basket, $ids, $date, array( 'upsell' => $upsell, 'payment' => $payment ) );
		}
	}

	endif;

	if ( 'shipments' !== $phase ) {
		return;
	}
	// Пратки во тек (за оперативниот извештај и следењето).
	$flows = array(
		array(),
		array( 'mark_picked_up' ),
		array( 'mark_picked_up', 'to_in_transit' ),
		array( 'mark_picked_up', 'to_in_transit', 'to_out_for_delivery' ),
		array( 'mark_picked_up', 'to_in_transit', 'to_out_for_delivery', 'register_failed_attempt' ),
		array( 'mark_picked_up', 'to_in_transit', 'to_out_for_delivery', 'register_failed_attempt', 'to_out_for_delivery', 'register_failed_attempt', 'return_to_sender' ),
		array( 'mark_picked_up', 'to_in_transit', 'to_out_for_delivery', 'confirm_delivery' ),
		array( 'mark_picked_up', 'to_in_transit' ),
	);
	foreach ( $flows as $i => $flow ) {
		$user  = 0 === $i ? $admin : $web_users[ $i % count( $web_users ) ];
		$order = lavanda_demo_order( $user, lavanda_demo_pick_basket( $ids ), $ids, $now - ( 3 - $i % 3 ) * DAY_IN_SECONDS, array( 'status' => 'pending', 'payment' => $i % 2 ? 'cod' : 'lavanda_card_demo' ) );
		$order->update_status( 'processing' ); // → 5.1 Креирај налог
		$order = wc_get_order( $order->get_id() );
		foreach ( $flow as $event ) {
			Lavanda_Shipment::apply( $order, $event );
			$order = wc_get_order( $order->get_id() );
		}
	}
}
