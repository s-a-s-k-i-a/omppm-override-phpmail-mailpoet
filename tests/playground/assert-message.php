<?php
/** Real MailPoet configuration, intercepted before transport. No message content is recorded. */
use MailPoet\Mailer\Methods\Common\ExtraRecipients;

$method = new OMPPM\MyPHPMailOverride(
    [ 'from_email' => 'sender@example.test', 'from_name' => 'Test' ],
    [ 'reply_to_email' => 'reply@example.test', 'reply_to_name' => 'Test' ],
    'bounce@example.test',
    new MailPoet\Mailer\Methods\ErrorMappers\PHPMailMapper(),
    new MailPoet\Util\Url( new MailPoet\WP\Functions() )
);
$notice = [ 'subject' => 'Fixture', 'body' => [ 'text' => 'Test' ] ];
$captured = [];
$intercept = static function ( $skip, $atts ) use ( &$captured ) {
    $captured[] = [ $atts['to'], $atts['headers'] ];
    return true;
};
add_filter( 'pre_wp_mail', $intercept, PHP_INT_MAX, 2 );
try {
    $method->send( $notice, 'one@example.test', [
        'unsubscribe_url' => 'https://example.test/leave',
        'one_click_unsubscribe' => 'https://example.test/once',
    ] );
    $method->send( $notice, 'next@example.test' );
    if ( count( $captured ) !== 2
        || ! in_array( 'List-Unsubscribe: <https://example.test/once>', $captured[0][1], true )
        || ! in_array( 'List-Unsubscribe-Post: List-Unsubscribe=One-Click', $captured[0][1], true )
        || preg_grep( '/^List-Unsubscribe/i', $captured[1][1] ) ) {
        throw new RuntimeException( 'MailPoet unsubscribe headers lost or carried into the next message.' );
    }
    if ( class_exists( ExtraRecipients::class ) ) {
        $extra = [ 'recipients' => [
            'to' => [ [ 'address' => 'two@example.test' ] ],
            'cc' => [ [ 'address' => 'copy@example.test' ] ],
            'bcc' => [ [ 'address' => 'blind@example.test' ] ],
        ] ];
        $method->send( $notice, 'one@example.test', $extra );
        $method->send( $notice, 'next@example.test' );
        if ( count( $captured ) !== 4
            || [ 'one@example.test', 'two@example.test' ] !== $captured[2][0]
            || ! in_array( 'Cc: copy@example.test', $captured[2][1], true )
            || ! in_array( 'Bcc: blind@example.test', $captured[2][1], true )
            || $captured[1] !== $captured[3] ) {
            throw new RuntimeException( 'Recipient groups lost, exposed or reused.' );
        }
        ( new ReflectionProperty( $method, 'blacklist' ) )->setValue( $method, new MailPoet\Mailer\Methods\Common\BlacklistCheck(
            new MailPoet\Subscription\Blacklist( [ 'blind@example.test' ] )
        ) );
        $blocked = $method->send( $notice, 'one@example.test', $extra );
        if ( false !== $blocked['response'] || count( $captured ) !== 4 ) {
            throw new RuntimeException( 'Blocked extra recipient reached wp_mail.' );
        }
    }
} finally {
    remove_filter( 'pre_wp_mail', $intercept, PHP_INT_MAX );
}
echo "PASS MailPoet headers, supported recipient groups and clean subsequent send\n";
