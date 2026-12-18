<?php
/**
 * Демо платен метод „Картичка (cPay)“ – CardPayment од класниот дијаграм.
 * Во демото нема вистинско плаќање ниту полиња за картичка: нарачката се означува
 * како платена, како што би направил платежниот процесор (E4) по успешна 3-D Secure проверка.
 */
defined( 'ABSPATH' ) || exit;

class Lavanda_Gateway_Card_Demo extends WC_Payment_Gateway {

	public function __construct() {
		$this->id                 = 'lavanda_card_demo';
		$this->method_title       = 'Картичка (cPay) – демо';
		$this->method_description = 'Симулира плаќање со картичка преку домашен платежен процесор. Не се внесуваат податоци за картичка.';
		$this->has_fields         = false;
		$this->init_form_fields();
		$this->init_settings();
		$this->title       = $this->get_option( 'title', 'Платежна картичка (cPay)' );
		$this->description = $this->get_option( 'description', 'Демо: плаќањето е симулирано, не се внесуваат податоци за картичка.' );
		$this->enabled     = $this->get_option( 'enabled', 'yes' );
		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	public function init_form_fields() {
		$this->form_fields = array(
			'enabled'     => array( 'title' => 'Вклучено', 'type' => 'checkbox', 'default' => 'yes' ),
			'title'       => array( 'title' => 'Наслов', 'type' => 'text', 'default' => 'Платежна картичка (cPay)' ),
			'description' => array( 'title' => 'Опис', 'type' => 'textarea', 'default' => 'Демо: плаќањето е симулирано, не се внесуваат податоци за картичка.' ),
		);
	}

	public function process_payment( $order_id ) {
		$order = wc_get_order( $order_id );
		$order->payment_complete( 'DEMO-' . wp_generate_password( 8, false ) ); // → „Се обработува“ → 5.1 Креирај налог
		$order->add_order_note( 'Демо плаќање со картичка е успешно.' );
		WC()->cart->empty_cart();
		return array(
			'result'   => 'success',
			'redirect' => $this->get_return_url( $order ),
		);
	}
}
