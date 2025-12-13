<?php
/**
 * Pro Plugin Class
 *
 * Extends the free version with pro features.
 *
 * @package WWA_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class WWA_Plugin_Pro
 */
class WWA_Plugin_Pro {

    /**
     * Single instance.
     *
     * @var WWA_Plugin_Pro|null
     */
    private static ?WWA_Plugin_Pro $instance = null;

    /**
     * Initialize the pro plugin.
     *
     * @return WWA_Plugin_Pro
     */
    public static function init(): WWA_Plugin_Pro {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {
        $this->remove_free_limitations();
        $this->load_pro_features();
        $this->init_hooks();
    }

    /**
     * Remove free version limitations.
     */
    private function remove_free_limitations(): void {
        // Remove webhook limit (free: 3, pro: unlimited)
        add_filter( 'wwa_max_webhooks', function() {
            return PHP_INT_MAX;
        });

        // Extend log retention (free: 7 days, pro: 90 days)
        add_filter( 'wwa_log_retention_days', function() {
            return 90;
        });

        // Enable all triggers
        add_filter( 'wwa_enabled_triggers', function( $triggers ) {
            return array_merge( $triggers, array(
                'woocommerce_order_created',
                'woocommerce_order_status_changed',
                'woocommerce_product_created',
                'woocommerce_low_stock',
                'scheduled_trigger',
            ) );
        });
    }

    /**
     * Load pro feature classes.
     */
    private function load_pro_features(): void {
        // Advanced conditions
        // require_once WWA_PRO_PLUGIN_DIR . 'src/Pro/AdvancedConditions.php';

        // Incoming webhooks
        // require_once WWA_PRO_PLUGIN_DIR . 'src/Pro/IncomingWebhooks.php';

        // Scheduled triggers
        // require_once WWA_PRO_PLUGIN_DIR . 'src/Pro/Scheduler.php';

        // WooCommerce triggers
        // require_once WWA_PRO_PLUGIN_DIR . 'src/Pro/WooCommerceTriggers.php';
    }

    /**
     * Initialize hooks.
     */
    private function init_hooks(): void {
        // Add pro badge to admin menu
        add_action( 'admin_menu', array( $this, 'add_pro_badge' ), 100 );

        // Add pro settings section
        add_filter( 'wwa_settings_sections', array( $this, 'add_pro_settings' ) );

        // Add pro features to webhook form
        add_action( 'wwa_webhook_form_after_payload', array( $this, 'render_advanced_conditions' ) );

        // Register pro REST endpoints
        add_action( 'rest_api_init', array( $this, 'register_pro_endpoints' ) );
    }

    /**
     * Add PRO badge to admin menu.
     */
    public function add_pro_badge(): void {
        global $menu;

        foreach ( $menu as $key => $item ) {
            if ( isset( $item[2] ) && 'wwa-webhooks' === $item[2] ) {
                $menu[ $key ][0] .= ' <span class="wwa-pro-badge" style="background:#4CAF50;color:#fff;padding:2px 6px;border-radius:3px;font-size:10px;margin-left:5px;">PRO</span>';
                break;
            }
        }
    }

    /**
     * Add pro settings section.
     *
     * @param array $sections Existing sections.
     * @return array
     */
    public function add_pro_settings( array $sections ): array {
        $sections['pro'] = array(
            'title'  => __( 'Pro Features', 'wp-webhook-automator-pro' ),
            'fields' => array(
                'scheduled_webhooks' => array(
                    'title'       => __( 'Scheduled Webhooks', 'wp-webhook-automator-pro' ),
                    'type'        => 'checkbox',
                    'description' => __( 'Enable scheduled/cron-based webhook triggers.', 'wp-webhook-automator-pro' ),
                    'default'     => true,
                ),
                'incoming_webhooks' => array(
                    'title'       => __( 'Incoming Webhooks', 'wp-webhook-automator-pro' ),
                    'type'        => 'checkbox',
                    'description' => __( 'Receive webhooks from external services.', 'wp-webhook-automator-pro' ),
                    'default'     => true,
                ),
                'advanced_conditions' => array(
                    'title'       => __( 'Advanced Conditions', 'wp-webhook-automator-pro' ),
                    'type'        => 'checkbox',
                    'description' => __( 'Enable complex conditional logic for webhook triggers.', 'wp-webhook-automator-pro' ),
                    'default'     => true,
                ),
            ),
        );

        return $sections;
    }

    /**
     * Render advanced conditions UI in webhook form.
     *
     * @param \WWA\Core\Webhook|null $webhook Current webhook.
     */
    public function render_advanced_conditions( $webhook ): void {
        ?>
        <div class="wwa-form-section wwa-pro-section">
            <h3><?php esc_html_e( 'Advanced Conditions', 'wp-webhook-automator-pro' ); ?> <span class="wwa-pro-badge">PRO</span></h3>
            <p class="description"><?php esc_html_e( 'Add complex conditions to control when this webhook fires.', 'wp-webhook-automator-pro' ); ?></p>
            <!-- Advanced conditions UI will be rendered here -->
            <div id="wwa-advanced-conditions">
                <p><em><?php esc_html_e( 'Coming soon: Build complex AND/OR condition groups.', 'wp-webhook-automator-pro' ); ?></em></p>
            </div>
        </div>
        <?php
    }

    /**
     * Register pro REST API endpoints.
     */
    public function register_pro_endpoints(): void {
        // Incoming webhooks endpoint
        register_rest_route( 'wwa/v1', '/incoming/(?P<key>[a-zA-Z0-9]+)', array(
            'methods'             => 'POST',
            'callback'            => array( $this, 'handle_incoming_webhook' ),
            'permission_callback' => '__return_true',
        ) );

        // Scheduled triggers endpoint
        register_rest_route( 'wwa/v1', '/scheduled', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_scheduled_triggers' ),
            'permission_callback' => function() {
                return current_user_can( 'manage_options' );
            },
        ) );
    }

    /**
     * Handle incoming webhook.
     *
     * @param \WP_REST_Request $request Request object.
     * @return \WP_REST_Response
     */
    public function handle_incoming_webhook( $request ): \WP_REST_Response {
        // Placeholder for incoming webhook handling
        return new \WP_REST_Response( array(
            'success' => true,
            'message' => 'Webhook received',
        ), 200 );
    }

    /**
     * Get scheduled triggers.
     *
     * @param \WP_REST_Request $request Request object.
     * @return \WP_REST_Response
     */
    public function get_scheduled_triggers( $request ): \WP_REST_Response {
        // Placeholder for scheduled triggers
        return new \WP_REST_Response( array(
            'success' => true,
            'data'    => array(),
        ), 200 );
    }
}
