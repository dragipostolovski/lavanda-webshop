<?php
/**
 * Улога „Лаванда – преглед“: демо сметка само за читање на извештаите
 * (за проверка на домашната). Нема пристап до нарачки, производи и поставки.
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Viewer_Role {

	const ROLE = 'lavanda_viewer';
	const CAP  = 'lavanda_view_reports';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'maybe_add_role' ) );
		// Администратор и управител на продавница автоматски ги гледаат извештаите.
		add_filter( 'user_has_cap', array( __CLASS__, 'grant_to_managers' ), 10, 1 );
		add_filter( 'login_redirect', array( __CLASS__, 'login_redirect' ), 10, 3 );
		add_action( 'admin_init', array( __CLASS__, 'lock_profile' ) );
		add_filter( 'show_password_fields', array( __CLASS__, 'hide_password' ), 10, 2 );
		add_action( 'admin_menu', array( __CLASS__, 'trim_menu' ), 999 );
	}

	public static function maybe_add_role() {
		if ( ! get_role( self::ROLE ) ) {
			add_role( self::ROLE, 'Лаванда – преглед', array(
				'read'                 => true,
				'view_admin_dashboard' => true, // WooCommerce дозволува пристап до wp-admin
				self::CAP              => true,
			) );
		}
	}

	public static function is_viewer( $user = null ) {
		$user = $user ? $user : wp_get_current_user();
		return $user && in_array( self::ROLE, (array) $user->roles, true );
	}

	public static function grant_to_managers( $allcaps ) {
		if ( ! empty( $allcaps['manage_woocommerce'] ) ) {
			$allcaps[ self::CAP ] = true;
		}
		return $allcaps;
	}

	public static function login_redirect( $redirect, $requested, $user ) {
		if ( $user instanceof WP_User && self::is_viewer( $user ) ) {
			return admin_url( 'admin.php?page=lavanda-reports' );
		}
		return $redirect;
	}

	// Демо сметката не може да го менува профилот и лозинката.
	public static function lock_profile() {
		global $pagenow;
		if ( self::is_viewer() && in_array( $pagenow, array( 'profile.php', 'index.php' ), true ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=lavanda-reports' ) );
			exit;
		}
	}

	public static function hide_password( $show, $user ) {
		return self::is_viewer( $user ) ? false : $show;
	}

	public static function trim_menu() {
		if ( self::is_viewer() ) {
			remove_menu_page( 'index.php' );
			remove_menu_page( 'profile.php' );
		}
	}
}
