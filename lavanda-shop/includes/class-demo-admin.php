<?php
/**
 * Демо податоци на вистински хостинг (не во Playground):
 * админ страница „Лаванда → Демо податоци“ што ги извршува истите чекори како blueprint.json.
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Demo_Admin {

	const STAGES = array( 'lang', 'base', 'theme', 'history', 'web', 'finish', 'site' );

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 20 );
		add_action( 'admin_post_lavanda_seed', array( __CLASS__, 'run' ) );
	}

	public static function menu() {
		add_submenu_page( 'lavanda-reports', 'Демо податоци', 'Демо податоци', 'manage_options', 'lavanda-demo', array( __CLASS__, 'render' ) );
	}

	public static function render() {
		$nonce  = wp_create_nonce( 'lavanda_seed' );
		$seeded = get_option( 'lavanda_demo_seeded' );
		echo '<div class="wrap"><h1>Демо податоци</h1>';
		echo '<p>' . ( $seeded ? 'Податоците се генерирани: ' . esc_html( $seeded ) : 'Податоците сè уште не се генерирани.' ) . '</p>';
		echo '<p>Чекорите се извршуваат по ред (секој во посебно барање, за да не истече времето):</p><ol id="lavanda-demo" data-nonce="' . esc_attr( $nonce ) . '">';
		foreach ( self::STAGES as $st ) {
			$url = admin_url( 'admin-post.php?action=lavanda_seed&stage=' . $st . '&_wpnonce=' . $nonce );
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $st ) . '</a></li>';
		}
		echo '</ol></div>';
	}

	public static function run() {
		if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( isset( $_GET['_wpnonce'] ) ? sanitize_key( $_GET['_wpnonce'] ) : '', 'lavanda_seed' ) ) {
			wp_die( 'Немате дозвола.', 403 );
		}
		@set_time_limit( 300 );
		add_filter( 'pre_wp_mail', '__return_false' );
		$stage = isset( $_GET['stage'] ) ? sanitize_key( $_GET['stage'] ) : '';
		header( 'Content-Type: text/plain; charset=utf-8' );
		switch ( $stage ) {
			case 'lang':
				require_once ABSPATH . 'wp-admin/includes/translation-install.php';
				$res = wp_download_language_pack( 'mk_MK' );
				if ( $res ) {
					update_option( 'WPLANG', 'mk_MK' );
				}
				echo $res ? 'ok: ' . esc_html( $res ) : 'error: language pack';
				break;
			case 'theme':
				$mods = array(
					'storefront_header_background_color'     => '#ffffff',
					'storefront_header_link_color'           => '#2d2440',
					'storefront_header_text_color'           => '#6b6280',
					'storefront_accent_color'                => '#6a4b99',
					'storefront_button_background_color'     => '#6a4b99',
					'storefront_button_text_color'           => '#ffffff',
					'storefront_button_alt_background_color' => '#6a4b99',
					'storefront_button_alt_text_color'       => '#ffffff',
					'storefront_heading_color'               => '#2d2440',
					'storefront_footer_background_color'     => '#f3eefa',
				);
				foreach ( $mods as $k => $v ) {
					set_theme_mod( $k, $v );
				}
				remove_theme_mod( 'storefront_styles' );
				remove_theme_mod( 'storefront_woocommerce_styles' );
				update_option( 'storefront_nux_dismissed', true );
				echo 'ok: theme';
				break;
			case 'site':
				update_option( 'blog_public', '0' ); // без индексирање од пребарувачи
				update_option( 'permalink_structure', '/%postname%/' );
				flush_rewrite_rules();
				echo 'ok: site';
				break;
			default:
				if ( in_array( $stage, array( 'base', 'history', 'web', 'finish' ), true ) && function_exists( 'lavanda_seed_demo' ) ) {
					echo esc_html( lavanda_seed_demo( $stage ) );
				} else {
					echo 'error: unknown stage';
				}
		}
		exit;
	}
}
