<?php

$c = MailPoet\DI\ContainerWrapper::getInstance();
$s = $c->get(MailPoet\Settings\SettingsController::class);
$s->set('send_transactional_emails', true);
// Let MailPoet install its own mailer through the real login hook.
do_action('login_init');
// WP Mail SMTP 4.11 restores its own mailer on pre_wp_mail. Exercise both
// the installed stack and a separate forced re-entry with the local sink.
$force = in_array( 'force-reentry', $args, true );
if ( $force ) {
    add_filter( 'wp_mail_from', static fn() => 'sender@example.test' );
    add_action( 'phpmailer_init', static function ( $mailer ) {
        $mailer->isSMTP();
        $mailer->Host = '127.0.0.1';
        $mailer->Port = 25281;
        $mailer->SMTPAutoTLS = false;
    }, 999 );
}
global $phpmailer;
if (!$phpmailer instanceof MailPoet\Mailer\WordPress\WordPressMailer) {
    throw new RuntimeException('Real MailPoet transactional mailer absent');
}
$calls = 0;
add_action('phpmailer_init', function () use (&$calls) {
    $calls++;
    if ($calls > 4) {
        throw new RuntimeException('Unbounded transactional recursion');
    }
}, PHP_INT_MAX);
function captureCount(): int
{
    $count = 0;
    foreach (file(getenv('OMPPM_E2E_SMTP_LOG')) as $line) {
        $event = json_decode($line, true);
        $count += count($event['accepted'] ?? []);
    }return $count;
}
$before = captureCount();
$result = retrieve_password('smoke');
if (captureCount() !== $before + 1) {
    throw new RuntimeException('Transactional reset lost or duplicated SMTP acceptance');
}
$restores_mailer = ! $force && method_exists( \WPMailSMTP\Processor::class, 'restore_mail_catcher' );
if ($result !== true || ($restores_mailer ? $calls !== 1 : $calls !== 2)) {
    throw new RuntimeException('Unexpected transactional password reset call count');
}
echo "PASS transactional password reset: $calls mailer calls, one local acceptance\n";

if ( $force && class_exists( MailPoet\Mailer\Methods\Common\ExtraRecipients::class ) ) {
    $expected = [ 'one@example.test', 'two@example.test', 'copy@example.test', 'blind@example.test' ];
    $calls = 0;
    $before = captureCount();
    $sent = wp_mail( array_slice( $expected, 0, 2 ), 'Fixture', 'Test', [ 'Cc: ' . $expected[2], 'Bcc: ' . $expected[3] ] );
    $log = file( getenv( 'OMPPM_E2E_SMTP_LOG' ) );
    $event = json_decode( end( $log ), true );
    $received = $event['accepted'] ?? [];
    sort( $received );
    sort( $expected );
    if ( ! $sent || 2 !== $calls || $received !== $expected || captureCount() !== $before + 4 || ! empty( $event['bcc_visible'] ) ) {
        throw new RuntimeException( 'Lost, duplicated or visible blind recipient on re-entry.' );
    }
    echo "PASS two To, Cc and Bcc once each on re-entry, no Bcc header on SMTP wire\n";
}
$s->set('send_transactional_emails', false);
