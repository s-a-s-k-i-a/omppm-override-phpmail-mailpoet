<?php
/** Check the Tools page on the disposable site before the queue fixtures run. */
use MailPoet\Settings\SettingsController;
use OMPPM\Admin\OMPPM_Admin;

if ( ! defined( 'WP_CLI' ) || ! defined( 'DISABLE_WP_CRON' ) || ! DISABLE_WP_CRON || 'admin@example.test' !== get_option( 'admin_email' ) ) {
    throw new RuntimeException( 'Only run on the isolated E2E site.' );
}
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once WP_PLUGIN_DIR . '/omppm-override-phpmail-mailpoet/includes/class-omppm-admin.php';
$admin = new OMPPM_Admin();
$settings = SettingsController::getInstance();
$before = $settings->get( 'mta', [] );
try {
    foreach ( [ 'SMTP' => 'Other method', '' => 'Check settings', 'PHPMail' => 'Your web host / web server' ] as $method => $label ) {
        $settings->set( 'mta', [ 'method' => $method ] );
        ob_start();
        $admin->render_admin_page();
        $html = ob_get_clean();
        if ( ! $admin->is_alias_active() || ! preg_match( '/id="omppm-method"[^>]*>\s*' . preg_quote( $label, '/' ) . '\s*<\//', $html ) ) {
            throw new RuntimeException( 'Wrong saved method on Tools page: ' . $method );
        }
        if ( ! str_contains( $html, 'Send WordPress test email' ) || ! str_contains( $html, 'Open MailPoet settings' )
            || ! str_contains( $html, esc_url( admin_url( 'admin.php?page=mailpoet-settings#mta' ) ) )
            || str_contains( $html, 'Send MailPoet Test Email' ) || $settings->get( 'mta.method' ) !== $method ) {
            throw new RuntimeException( 'The two tests must be distinct and the page read-only.' );
        }
    }
} finally {
    $settings->set( 'mta', $before );
}
echo "PASS Tools page, saved sending method and separate test actions\n";
