# SMTP Mail Control for MailPoet

Route MailPoet newsletters and post notifications through `wp_mail()` and your WordPress SMTP plugin.

[Install from WordPress.org](https://wordpress.org/plugins/omppm-override-phpmail-mailpoet/) · [Release ZIPs](https://github.com/s-a-s-k-i-a/omppm-override-phpmail-mailpoet/releases)

**Stable tag:** 1.2.6

**Requires at least:** 6.5

**Tested up to:** 7.2

**Requires PHP:** 8.1

**License:** [GPLv2 or later](LICENSE)

## When to use it

Already sending WordPress mail through an SMTP plugin? Use the same setup for MailPoet without entering your provider credentials twice. SMTP Mail Control connects MailPoet’s **Your web host / web server** method to WordPress mail.

Use this for newsletters, post notifications and other supported MailPoet messages. If you want MailPoet Sending Service, MailPoet’s own SMTP connection or another direct integration, keep that method selected. This plugin leaves those routes alone.

You need WordPress 6.5 or later, PHP 8.1 or later, MailPoet and a working WordPress mail configuration. Check the requirements of your MailPoet version too. For example, MailPoet 5.48.0 requires WordPress 7.1 or later. Use a PHP version that still receives security updates.

## Installation

1. Install and activate MailPoet. Configure your WordPress SMTP plugin and check that it can send a test message.
2. Go to **Plugins → Add New Plugin**, search for **SMTP Mail Control for MailPoet**, install it and activate it.
3. Go to **MailPoet → Settings → Send With…**. Under **Other**, choose **Configure** and select **Your web host / web server**. Use **Send a test email** with a test address you control, then click **Activate** to save the method.
4. Open **Tools → SMTP Mail Control**. Look for **Yes** next to **Class alias active** and **Your web host / web server** next to **Saved sending method**.
5. Send a newsletter to a private test list. Check the provider’s activity or your test mail catcher and the test inbox before sending to subscribers. Respect your provider’s sending limits.

![Tools showing the MailPoet sending method and both test paths](.wordpress-org/screenshot-1.png)

## Frequently Asked Questions

### Why did the test work while the newsletter did not?

**Send WordPress test email** checks the site’s mail function using the administrator address. **Open MailPoet settings** takes you to MailPoet’s own test. MailPoet can test a method before it is saved. Reopen Tools after activating the method, then check whether newsletter sending is paused. A successful handoff to WordPress does not confirm inbox delivery.

### Why is the alias active but the method says Other method?

The override is loaded, but MailPoet is using a different route. Choose the web host option only if you want to use your WordPress mail setup. If you see **Check settings**, the plugin could not verify the selection.

### Does a hard bounce stop the queue?

When the SMTP server rejects one identifiable recipient with a permanent address error, MailPoet can record that send as failed and continue. The subscriber’s global status does not change. Temporary errors, sign-in or connection failures, policy blocks and unclear responses can still pause the queue. A bounce received after the server accepts mail is outside this plugin’s scope.

### What should I check after updating MailPoet?

This plugin replaces an internal MailPoet class. If the class alias is inactive, pause your campaign and check compatibility on a test site. Repeat the WordPress test, MailPoet test and private newsletter test after updates. Unknown message types can use MailPoet’s original transport.

### What does debug mode store?

Enable debug under **Tools → SMTP Mail Control**, repeat the test and refresh the status. The plugin keeps up to 100 event codes and UTC timestamps in WordPress. It does not record recipients, message content or SMTP error text. Turn debug off when done. **Clear Logs** removes only these events. Older debug.log files and other plugins’ logs are separate.

### Where can I get help?

Use the [support forum](https://wordpress.org/support/plugin/omppm-override-phpmail-mailpoet/). Include your WordPress, PHP, MailPoet and SMTP plugin versions, the two status values and which test failed. Remove addresses, credentials and message content before posting.

[Support development](https://isla-stud.io/donate/)

## Development

GitHub is the development source. Use the packaged plugin ZIP for a manual installation. See [development](docs/DEVELOPMENT.md), [testing](docs/TESTING.md), [release checks](docs/RELEASING.md) and [private security reporting](SECURITY.md).

## Changelog

### Unreleased

- Show MailPoet’s saved sending method alongside the class alias. Separate the WordPress test from the link to MailPoet settings.
- Preserve MailPoet’s unsubscribe headers when passing messages to WordPress.
- Keep additional To, Cc and Bcc recipients in their original groups when MailPoet supplies them for a WordPress system email.
- Test on WordPress 7.2 with MailPoet 5.48.0 and WP Mail SMTP 4.11.0 using a local SMTP catcher.

### 1.2.6 — 2026-09-12

- Updated donation links.

### 1.2.5 — 2026-09-12

- Fixed failed-recipient formatting and queue handling for confirmed permanent SMTP address rejections.
- Limited diagnostic storage to 100 private events and clarified alias status. Corrected the minimum PHP version to 8.1.

See the [full release history](readme.txt) and [engineering changelog](CHANGELOG.md).
