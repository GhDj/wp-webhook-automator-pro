<?php
/**
 * Freemius SDK Integration
 *
 * @package WWA_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'wwa_pro_fs' ) ) {
    /**
     * Initialize Freemius SDK.
     *
     * @return Freemius
     */
    function wwa_pro_fs() {
        global $wwa_pro_fs;

        if ( ! isset( $wwa_pro_fs ) ) {
            // Include Freemius SDK
            require_once WWA_PRO_PLUGIN_DIR . 'vendor/freemius/wordpress-sdk/start.php';

            $wwa_pro_fs = fs_dynamic_init( array(
                'id'                  => 'YOUR_FREEMIUS_PLUGIN_ID',
                'slug'                => 'wp-webhook-automator-pro',
                'type'                => 'plugin',
                'public_key'          => 'YOUR_PUBLIC_KEY',
                'is_premium'          => true,
                'is_premium_only'     => true,
                'has_addons'          => false,
                'has_paid_plans'      => true,
                'is_org_compliant'    => false,
                'menu'                => array(
                    'slug'    => 'wwa-webhooks',
                    'support' => false,
                ),
            ) );
        }

        return $wwa_pro_fs;
    }
}

/**
 * Check if the current user has a valid license.
 *
 * @return bool
 */
function wwa_pro_is_licensed(): bool {
    return wwa_pro_fs()->can_use_premium_code();
}

/**
 * Check if the license is in trial period.
 *
 * @return bool
 */
function wwa_pro_is_trial(): bool {
    return wwa_pro_fs()->is_trial();
}

/**
 * Get the current plan name.
 *
 * @return string|null
 */
function wwa_pro_get_plan(): ?string {
    $plan = wwa_pro_fs()->get_plan();
    return $plan ? $plan->name : null;
}
