<?php
/**
 * Plugin Name:       Webhook Automator Pro
 * Plugin URI:        https://dev-tools.online/webhook-automator-pro
 * Description:       Pro features for Webhook Automator - unlimited webhooks, advanced conditions, scheduled triggers, and more.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Ghabri Jalel
 * Author URI:        https://dev-tools.online
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       webhook-automator-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check if free version is active
if ( ! defined( 'WWA_VERSION' ) ) {
    add_action( 'admin_notices', function() {
        ?>
        <div class="notice notice-error">
            <p><?php esc_html_e( 'Webhook Automator Pro requires the free version of Webhook Automator to be installed and activated.', 'webhook-automator-pro' ); ?></p>
            <p>
                <a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=webhook-automator&tab=search&type=term' ) ); ?>" class="button button-primary">
                    <?php esc_html_e( 'Install Webhook Automator', 'webhook-automator-pro' ); ?>
                </a>
            </p>
        </div>
        <?php
    });
    return;
}

// Pro version constants
define( 'WWA_PRO_VERSION', '1.0.0' );
define( 'WWA_PRO_PLUGIN_FILE', __FILE__ );
define( 'WWA_PRO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WWA_PRO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WWA_PRO_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Initialize Freemius
require_once WWA_PRO_PLUGIN_DIR . 'includes/class-freemius.php';
wwa_pro_fs();

// Load pro features after free plugin is loaded
add_action( 'wwa_loaded', function() {
    require_once WWA_PRO_PLUGIN_DIR . 'includes/class-plugin-pro.php';
    WWA_Plugin_Pro::init();
});
