<?php
if (!defined('ABSPATH')) {
    exit;
}

function wc_checkout_customizer_render_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    // Save settings when form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wc_checkout_customizer_save'])) {
        // Verify Nonce for Security
        check_admin_referer('wc_checkout_customizer_save'); 

        // Secure Input
        update_option('wc_checkout_note_label', sanitize_text_field($_POST['wc_checkout_note_label'] ?? ''));
        update_option('wc_checkout_note_placeholder', sanitize_text_field($_POST['wc_checkout_note_placeholder'] ?? ''));
        
        echo '<div class="updated"><p>' . esc_html__('Settings saved successfully.', 'wc-checkout-customizer') . '</p></div>';
    }

    // Get saved values with translation support
    $note_label = get_option('wc_checkout_note_label', __('Add a note to your order', 'wc-checkout-customizer'));
    $note_placeholder = get_option('wc_checkout_note_placeholder', __('Notes about your order.', 'wc-checkout-customizer'));
    ?>

    <div class="wrap">
        <h1><?php esc_html_e('WooCommerce Checkout Settings', 'wc-checkout-customizer'); ?></h1>
        <form method="post">
            <?php wp_nonce_field('wc_checkout_customizer_save'); ?>
            
            <table class="form-table">
                <tr>
                    <th><label for="wc_checkout_note_label"><?php esc_html_e('"注" Label', 'wc-checkout-customizer'); ?></label></th>
                    <td><input type="text" id="wc_checkout_note_label" name="wc_checkout_note_label" value="<?php echo esc_attr($note_label); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="wc_checkout_note_placeholder"><?php esc_html_e('"注" Placeholder', 'wc-checkout-customizer'); ?></label></th>
                    <td><input type="text" id="wc_checkout_note_placeholder" name="wc_checkout_note_placeholder" value="<?php echo esc_attr($note_placeholder); ?>" class="regular-text"></td>
                </tr>
            </table>
            <?php submit_button(__('Save Settings', 'wc-checkout-customizer'), 'primary', 'wc_checkout_customizer_save'); ?>
        </form>
    </div>

    <?php
}
?>
