<?php
/**
 * WooCommerce и Storefront немаат комплетен македонски превод на translate.wordpress.org,
 * па најважните текстови на купувачкиот тек (каталог, кошничка, наплата, сметка) се преведуваат тука.
 * Плус прилагодувања на темата Storefront за продавницата.
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_MK_Strings {

	public static function map() {
		return array(
			'Cart'                      => 'Кошничка',
			'Checkout'                  => 'Наплата',
			'My account'                => 'Моја сметка',
			'Shop'                      => 'Продавница',
			'Home'                      => 'Почетна',
			'Product'                   => 'Производ',
			'Price'                     => 'Цена',
			'Quantity'                  => 'Количина',
			'Subtotal'                  => 'Меѓузбир',
			'Subtotal:'                 => 'Меѓузбир:',
			'Total'                     => 'Вкупно',
			'Total:'                    => 'Вкупно:',
			'Cart totals'               => 'Вкупно во кошничката',
			'Proceed to checkout'       => 'Продолжи кон наплата',
			'Coupon code'               => 'Код за купон',
			'Coupon:'                   => 'Купон:',
			'Apply coupon'              => 'Примени купон',
			'Update cart'               => 'Ажурирај кошничка',
			'Shipping'                  => 'Достава',
			'Shipment'                  => 'Достава',
			'Shipment %d'               => 'Достава %d',
			'Shipping:'                 => 'Достава:',
			'Shipping to %s.'           => 'Достава до %s.',
			'Change address'            => 'Промени адреса',
			'Calculate shipping'        => 'Пресметај достава',
			'Billing details'           => 'Податоци за нарачка',
			'Billing &amp; Shipping'    => 'Податоци за нарачка и достава',
			'First name'                => 'Име',
			'Last name'                 => 'Презиме',
			'Company name'              => 'Име на фирма',
			'Country / Region'          => 'Држава',
			'Street address'            => 'Адреса',
			'House number and street name' => 'Улица и број',
			'Apartment, suite, unit, etc.' => 'Стан, влез, кат (по избор)',
			'Apartment, suite, unit, etc. (optional)' => 'Стан, влез, кат (по избор)',
			'Town / City'               => 'Град',
			'State / County'            => 'Општина',
			'Postcode / ZIP'            => 'Поштенски број',
			'Phone'                     => 'Телефон',
			'Email address'             => 'Е-пошта',
			'Ship to a different address?' => 'Достава на друга адреса?',
			'Additional information'    => 'Дополнителни информации',
			'Order notes'               => 'Забелешка за нарачката',
			'Notes about your order, e.g. special notes for delivery.' => 'На пр. време кога сте дома или упатство за курирот.',
			'Your order'                => 'Вашата нарачка',
			'Place order'               => 'Нарачај',
			'Have a coupon?'            => 'Имате купон?',
			'Click here to enter your code' => 'Внесете го кодот тука',
			'Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our %s.' => 'Личните податоци се користат за обработка на нарачката и достава, согласно нашата %s (ЗЗЛП).',
			'privacy policy'            => 'политика за приватност',
			'Add to cart'               => 'Додај во кошничка',
			'View cart'                 => 'Види кошничка',
			'Search products&hellip;'   => 'Пребарај производи…',
			'Search for:'               => 'Барај:',
			'Description'               => 'Опис',
			'Related products'          => 'Слични производи',
			'Category:'                 => 'Категорија:',
			'SKU:'                      => 'Шифра:',
			'In stock'                  => 'На залиха',
			'%s in stock'               => 'На залиха: %s',
			'Default sorting'           => 'Основно подредување',
			'Sort by popularity'        => 'Најпродавани',
			'Sort by average rating'    => 'Според оцена',
			'Sort by latest'            => 'Најнови',
			'Sort by price: low to high' => 'Цена: од најниска',
			'Sort by price: high to low' => 'Цена: од највисока',
			'Showing all %d results'    => 'Сите %d производи',
			'Showing the single result' => 'Еден производ',
			'Order received'            => 'Нарачката е примена',
			'Thank you. Your order has been received.' => 'Ви благодариме! Нарачката е примена.',
			'Order number:'             => 'Број на нарачка:',
			'Date:'                     => 'Датум:',
			'Email:'                    => 'Е-пошта:',
			'Payment method:'           => 'Начин на плаќање:',
			'Order details'             => 'Детали за нарачката',
			'Billing address'           => 'Адреса за нарачка',
			'Shipping address'          => 'Адреса за достава',
			'Orders'                    => 'Нарачки',
			'Order'                     => 'Нарачка',
			'Order #%s'                 => 'Нарачка #%s',
			'Order #%1$s'               => 'Нарачка #%1$s',
			'Date'                      => 'Датум',
			'Status'                    => 'Статус',
			'Actions'                   => 'Акции',
			'View'                      => 'Види',
			'Dashboard'                 => 'Почетна',
			'Downloads'                 => 'Преземања',
			'Addresses'                 => 'Адреси',
			'Account details'           => 'Профил',
			'Log out'                   => 'Одјава',
			'Processing'                => 'Се обработува',
			'Completed'                 => 'Завршена',
			'On hold'                   => 'На чекање',
			'Pending payment'           => 'Чека плаќање',
			'Cancelled'                 => 'Откажана',
			'Order #%1$s was placed on %2$s and is currently %3$s.' => 'Нарачката #%1$s е направена на %2$s и моментално е: %3$s.',
			'Remove this item'          => 'Отстрани',
			'Update'                    => 'Ажурирај',
			'(optional)'                => '(по избор)',
			'optional'                  => 'по избор',
			'Return to shop'            => 'Назад кон продавницата',
			'Your cart is currently empty.' => 'Кошничката е празна.',
			'%s has been added to your cart.' => '„%s“ е додаден во кошничката.',
			'%s have been added to your cart.' => '%s се додадени во кошничката.',
			'Continue shopping'         => 'Продолжи со купување',
			'Undo?'                     => 'Врати?',
			'%s removed.'               => '„%s“ е отстранет.',
			'Reviews (%d)'              => 'Рецензии (%d)',
			'Reviews'                   => 'Рецензии',
			'Weight'                    => 'Тежина',
			'Free shipping'             => 'Бесплатна достава',
			'Built with WooCommerce'    => '',
			'North Macedonia'           => 'Северна Македонија',
			'%d item'                   => '%d производ',
			'%d items'                  => '%d производи',
		);
	}

	public static function init() {
		add_filter( 'gettext', array( __CLASS__, 'translate' ), 20, 3 );
		add_filter( 'gettext_with_context', array( __CLASS__, 'translate_context' ), 20, 4 );
		add_filter( 'ngettext', array( __CLASS__, 'translate_plural' ), 20, 5 );
		add_filter( 'ngettext_with_context', array( __CLASS__, 'translate_plural_context' ), 20, 6 );

		// Македонија: општината и поштенскиот број не се задолжителни.
		add_filter( 'woocommerce_get_country_locale', function ( $locale ) {
			$locale['MK'] = array(
				'state'    => array( 'required' => false, 'hidden' => true ),
				'postcode' => array( 'required' => false ),
			);
			return $locale;
		} );

		// Storefront: без странична лента и без рекламен линк во подножјето.
		add_action( 'wp', function () {
			if ( function_exists( 'storefront_get_sidebar' ) ) {
				remove_action( 'storefront_sidebar', 'storefront_get_sidebar', 10 );
			}
		} );
		add_filter( 'body_class', function ( $classes ) {
			if ( 'storefront' === get_template() ) {
				$classes[] = 'storefront-full-width-content';
			}
			return $classes;
		} );
		add_filter( 'storefront_credit_link', '__return_false' );
		add_filter( 'edit_post_link', '__return_empty_string' );
		add_filter( 'storefront_privacy_policy_link', '__return_false' );
	}

	private static function lookup( $translation, $text, $domain ) {
		if ( ! in_array( $domain, array( 'woocommerce', 'storefront' ), true ) ) {
			return $translation;
		}
		$map = self::map();
		return array_key_exists( $text, $map ) ? $map[ $text ] : $translation;
	}

	public static function translate( $translation, $text, $domain ) {
		return self::lookup( $translation, $text, $domain );
	}

	public static function translate_context( $translation, $text, $context, $domain ) {
		return self::lookup( $translation, $text, $domain );
	}

	public static function translate_plural_context( $translation, $single, $plural, $number, $context, $domain ) {
		return self::translate_plural( $translation, $single, $plural, $number, $domain );
	}

	public static function translate_plural( $translation, $single, $plural, $number, $domain ) {
		return self::lookup( $translation, 1 === (int) $number ? $single : $plural, $domain );
	}
}
