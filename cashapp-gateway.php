<?php
/**
 * Plugin Name: Cash App Payment Gateway for WooCommerce
 * Plugin URI:  https://github.com/jakecannon/woo-cashapp-gateway
 * Description: Adds Cash App as a manual payment option at WooCommerce checkout. Supports both classic and block-based checkout. No Square or Stripe account required.
 * Version:     1.0.0
 * Author:      Jake Cannon Studios
 * Author URI:  https://jakecannon.site
 * License:     GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: woo-cashapp-gateway
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 9.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Initialize the classic (shortcode-based) checkout gateway.
 */
add_action( 'plugins_loaded', 'cashapp_gateway_init', 0 );

function cashapp_gateway_init() {

    if ( ! class_exists( 'WC_Payment_Gateway' ) ) return;

    class WC_CashApp_Gateway extends WC_Payment_Gateway {

        public function __construct() {
            $this->id                 = 'cashapp_manual';
            $this->has_fields         = false;
            $this->method_title       = 'Cash App';
            $this->method_description = 'Accept manual Cash App payments. Customers are shown your $Cashtag and QR code at checkout. Orders are placed on-hold until you confirm payment.';

            $this->init_form_fields();
            $this->init_settings();

            $this->title       = $this->get_option( 'title' );
            $this->description = $this->build_description();
            $this->icon        = $this->get_option( 'qr_code_url' );

            add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
        }

        /**
         * Build the checkout description dynamically from settings.
         */
        private function build_description() {
            $cashtag      = $this->get_option( 'cashtag' );
            $qr_code_url  = $this->get_option( 'qr_code_url' );
            $instructions = $this->get_option( 'instructions' );

            $description = '';

            if ( $cashtag ) {
                $description .= 'Send payment to <strong>' . esc_html( $cashtag ) . '</strong> on Cash App.';
            }

            if ( $instructions ) {
                $description .= '<br>' . esc_html( $instructions );
            }

            if ( $qr_code_url ) {
                $description .= '<br><br><img src="' . esc_url( $qr_code_url ) . '" alt="Cash App QR Code" style="max-width:150px;display:block;margin-top:8px;" />';
            }

            return $description;
        }

        /**
         * Admin settings fields.
         */
        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Enable/Disable',
                    'type'    => 'checkbox',
                    'label'   => 'Enable Cash App Payment',
                    'default' => 'yes',
                ),
                'title' => array(
                    'title'       => 'Payment Method Title',
                    'type'        => 'text',
                    'description' => 'The title customers see at checkout.',
                    'default'     => 'Cash App',
                    'desc_tip'    => true,
                ),
                'cashtag' => array(
                    'title'       => 'Your $Cashtag',
                    'type'        => 'text',
                    'description' => 'Enter your Cash App $Cashtag (e.g. $YourName).',
                    'default'     => '',
                    'desc_tip'    => true,
                    'placeholder' => '$YourCashTag',
                ),
                'qr_code_url' => array(
                    'title'       => 'QR Code Image URL',
                    'type'        => 'text',
                    'description' => 'Upload your Cash App QR code to the WordPress media library and paste the URL here.',
                    'default'     => '',
                    'desc_tip'    => true,
                    'placeholder' => 'https://yoursite.com/wp-content/uploads/cashapp-qr.png',
                ),
                'instructions' => array(
                    'title'       => 'Additional Instructions',
                    'type'        => 'text',
                    'description' => 'Optional extra instructions shown to the customer at checkout (e.g. "Include your order number in the note.").',
                    'default'     => 'Include your order number in the Cash App payment note.',
                    'desc_tip'    => true,
                ),
                'on_hold_message' => array(
                    'title'       => 'Order On-Hold Message',
                    'type'        => 'text',
                    'description' => 'Internal order note added when a customer places an order.',
                    'default'     => 'Awaiting Cash App payment confirmation.',
                    'desc_tip'    => true,
                ),
            );
        }

        /**
         * Process the payment and place the order on-hold.
         */
        public function process_payment( $order_id ) {
            $order   = wc_get_order( $order_id );
            $message = $this->get_option( 'on_hold_message', 'Awaiting Cash App payment confirmation.' );

            $order->update_status( 'on-hold', $message );
            WC()->cart->empty_cart();

            return array(
                'result'   => 'success',
                'redirect' => $this->get_return_url( $order ),
            );
        }
    }

    add_filter( 'woocommerce_payment_gateways', function( $gateways ) {
        $gateways[] = 'WC_CashApp_Gateway';
        return $gateways;
    });
}

/**
 * Initialize the block-based checkout integration.
 */
add_action( 'woocommerce_blocks_loaded', function() {
    if ( ! class_exists( 'Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType' ) ) return;

    class WC_CashApp_Blocks extends Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType {

        protected $name = 'cashapp_manual';

        public function initialize() {
            $this->settings = get_option( 'woocommerce_cashapp_manual_settings', [] );
        }

        public function is_active() {
            return ! empty( $this->settings['enabled'] ) && $this->settings['enabled'] === 'yes';
        }

        public function get_payment_method_script_handles() {
            wp_register_script(
                'cashapp-blocks',
                plugins_url( 'cashapp-block.js', __FILE__ ),
                [ 'wc-blocks-registry', 'wc-settings', 'wp-element' ],
                null,
                true
            );
            return [ 'cashapp-blocks' ];
        }

        public function get_payment_method_data() {
            $cashtag     = ! empty( $this->settings['cashtag'] ) ? $this->settings['cashtag'] : '';
            $qr_code_url = ! empty( $this->settings['qr_code_url'] ) ? $this->settings['qr_code_url'] : '';
            $instructions = ! empty( $this->settings['instructions'] ) ? $this->settings['instructions'] : 'Include your order number in the Cash App payment note.';

            return [
                'title'        => ! empty( $this->settings['title'] ) ? $this->settings['title'] : 'Cash App',
                'cashtag'      => $cashtag,
                'qr_code_url'  => $qr_code_url,
                'instructions' => $instructions,
            ];
        }
    }

    add_action( 'woocommerce_blocks_payment_method_type_registration', function( $payment_method_registry ) {
        $payment_method_registry->register( new WC_CashApp_Blocks() );
    });
});
