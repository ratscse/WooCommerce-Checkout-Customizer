<?php 

if (!defined('ABSPATH')) {
    exit;
}

class WC_Checkout_Customizer_Admin_Menu {
    public function __construct() {
        add_action('init', [$this, 'init']);
		add_action('init', [$this, 'create_woocommerce_email_folder']);
        add_action( 'init', [ $this, 'override_woocommerce_email_addresses' ] );
    }

	// Init all the hooks and filters
    public function init() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('wp_enqueue_scripts', [$this, 'custom_checkout_scripts']);
        add_filter('woocommerce_get_order_item_totals', [$this, 'remove_order_total_row'], 10, 3);
        add_action( 'woocommerce_order_details_after_customer_details', [$this, 'custom_show_invoice_address_on_thank_you_page'], 10 );
    }

    /**
     * Show Invoice Address on Thank You Page
     */
    function custom_show_invoice_address_on_thank_you_page( $order ) {
        $note = $order->get_customer_note();

        if ( ! empty( $note ) ) {
            ?>
            <h2 class="woocommerce-column__title"><?php esc_html_e( '請求書宛名', 'woocommerce' ); ?></h2>
            <address>
                <?php echo wp_kses_post( nl2br( esc_html( $note ) ) ); ?>
            </address>
            <?php
        }
    }

    /**
     * Override WooCommerce email addresses
     */
    public function override_woocommerce_email_addresses() {

		if ( class_exists( 'WC_Emails' ) ) {
			remove_action(
				'woocommerce_email_customer_details',
				[ WC()->mailer(), 'email_addresses' ],
				20
			);
		}

		add_action(
			'woocommerce_email_customer_details',
			[ $this, 'reorder_and_customize_email_addresses' ],
			20,
			4
		);
	}

    /**
     * Change Billing Address to Delivery Address 
     * Include Invoice Address
     */
    public function reorder_and_customize_email_addresses( $order, $sent_to_admin, $plain_text, $email ) {
        if ( $plain_text ) {
            return;
        }

        // Get addresses safely
        $billing_address  = $order->get_formatted_billing_address();
        $shipping_address = $order->get_formatted_shipping_address();
        $customer_note    = $order->get_customer_note();

        echo '<table id="addresses" cellspacing="0" cellpadding="0" style="width: 100%; vertical-align: top; margin-bottom: 40px; padding:0;" border="0"><tr>';

        // Delivery Address (Billing Address renamed)
        echo '<td class="font-family text-align-left" style="border:0; padding:0;" valign="top" width="50%">';
        echo '<h2>' . esc_html__( '届先住所', 'wc-checkout-customizer' ) . '</h2>';
        echo '<address class="address">';
        echo wp_kses_post( $billing_address ? $billing_address : esc_html__( 'N/A', 'woocommerce' ) );

        $billing_phone = $order->get_billing_phone();
        if ( $billing_phone ) {
            echo '<br>' . wc_make_phone_clickable( esc_html( $billing_phone ) );
        }

        $billing_email = $order->get_billing_email();
        if ( $billing_email ) {
            echo '<br>' . esc_html( $billing_email );
        }
        echo '</address>';

        // Invoice Address (Customer Note)
        if ( $customer_note ) {
            echo '<h2 style="margin-top:30px;">' . esc_html__( '請求書宛名', 'wc-checkout-customizer' ) . '</h2>';
            echo '<address class="address">';
            // Customer note is plain text, escape it properly
            echo nl2br( esc_html( $customer_note ) );
            echo '</address>';
        }

        echo '</td></tr></table>';
    }
	
	/**
     * Create Emails Folder - WooCommerce On Hold Order.
     */
	function create_woocommerce_email_folder() {
        // --- Email Templates ---
        $email_theme_path = get_stylesheet_directory() . '/woocommerce/emails/';
    
        // Check if email folder exists, if not, create it
        if (!file_exists($email_theme_path)) {
            wp_mkdir_p($email_theme_path);
        }
    
        // Copy customer-on-hold-order.php
        $source_file_on_hold = WP_PLUGIN_DIR . '/woocommerce/templates/emails/customer-on-hold-order.php';
        $dest_file_on_hold = $email_theme_path . 'customer-on-hold-order.php';
        if (!file_exists($dest_file_on_hold) && file_exists($source_file_on_hold)) {
            copy($source_file_on_hold, $dest_file_on_hold);
        }

        // Copy email-order-details.php
        $source_file_order_details_email = WP_PLUGIN_DIR . '/woocommerce/templates/emails/email-order-details.php';
        $dest_file_order_details_email = $email_theme_path . 'email-order-details.php';
        if (!file_exists($dest_file_order_details_email) && file_exists($source_file_order_details_email)) {
            copy($source_file_order_details_email, $dest_file_order_details_email);
        }
		
		// Copy customer-processing-order.php
        $source_file_order_details_email3 = WP_PLUGIN_DIR . '/woocommerce/templates/emails/customer-processing-order.php';
        $dest_file_order_details_email3 = $email_theme_path . 'customer-processing-order.php';
        if (!file_exists($dest_file_order_details_email3) && file_exists($source_file_order_details_email3)) {
            copy($source_file_order_details_email3, $dest_file_order_details_email3);
        }

        // Copy customer-completed-order.php
        $source_file_order_details_email4 = WP_PLUGIN_DIR . '/woocommerce/templates/emails/customer-completed-order.php';
        $dest_file_order_details_email4 = $email_theme_path . 'customer-completed-order.php';
        if (!file_exists($dest_file_order_details_email4) && file_exists($source_file_order_details_email4)) {
            copy($source_file_order_details_email4, $dest_file_order_details_email4);
        }

        // --- Order Templates ---
        $order_theme_path = get_stylesheet_directory() . '/woocommerce/order/'; 
        
        // Check if order folder exists, if not, create it
        if (!file_exists($order_theme_path)) {
            wp_mkdir_p($order_theme_path);
        }

        // Copy order-details-customer.php
        $source_file_customer_details_order = WP_PLUGIN_DIR . '/woocommerce/templates/order/order-details-customer.php';
        $dest_file_customer_details_order = $order_theme_path . 'order-details-customer.php'; // Correct path
        if (!file_exists($dest_file_customer_details_order) && file_exists($source_file_customer_details_order)) {
            copy($source_file_customer_details_order, $dest_file_customer_details_order);
        }
        
    }

    /**
     * Remove the order total row from the WooCommerce order summary.
     */
    public function remove_order_total_row($total_rows, $order, $tax_display) {
        if (isset($total_rows['order_total'])) {
            unset($total_rows['order_total']); // Remove the total row
        }

        if ( isset( $total_rows['customer_note'] ) ) {
            unset( $total_rows['customer_note'] );
        }

        return $total_rows;
    }
	

    /**
     * Enqueue checkout scripts and localize settings.
     */
    public function custom_checkout_scripts() {
        if (is_checkout() || is_wc_endpoint_url('order-received')) {
            wp_enqueue_script(
                'custom-checkout',
                plugin_dir_url(__DIR__) . 'js/custom-checkout.js',
                ['jquery'],
                null,
                true
            );

            // Get saved options securely
            $note_label = get_option('wc_checkout_note_label', __('Add a note to your order', 'wc-checkout-customizer'));
            $note_placeholder = get_option('wc_checkout_note_placeholder', __('Notes about your order.', 'wc-checkout-customizer'));

            // Localize script safely
            wp_localize_script('custom-checkout', 'checkoutSettings', [
                'noteLabel'       => esc_js($note_label), 
                'notePlaceholder' => esc_js($note_placeholder),
            ]);

        }
    }

    /**
     * Add admin menu for checkout settings.
     */
    public function add_admin_menu() {
        if (!class_exists('WooCommerce')) {
            return;
        }

        add_menu_page(
            __('WooCommerce Checkout Customizer', 'wc-checkout-customizer'),
            __('Checkout Customizer', 'wc-checkout-customizer'),
            'manage_options',
            'wc-checkout-settings',
            'wc_checkout_customizer_render_admin_page',
            'dashicons-admin-generic',
            100
        );
    }
}
