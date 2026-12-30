=== SMTP Mail Control for MailPoet ===
Contributors: Jyria
Donate link: https://isla-stud.io/donate/
Tags: mailpoet, smtp, wp_mail, newsletter, post notifications
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Route MailPoet newsletters and post notifications through wp_mail() and your WordPress SMTP plugin.

== Description ==

Already sending WordPress mail through an SMTP plugin? Use the same setup for MailPoet without entering your provider credentials twice. SMTP Mail Control connects MailPoet’s **Your web host / web server** method to WordPress mail.

Use this for newsletters, post notifications and other supported MailPoet messages. If you want MailPoet Sending Service, MailPoet’s own SMTP connection or another direct integration, keep that method selected. This plugin leaves those routes alone.

You need WordPress 6.5 or later, PHP 8.1 or later, MailPoet and a working WordPress mail configuration. Check the requirements of your MailPoet version too. For example, MailPoet 5.48.0 requires WordPress 7.1 or later. Use a PHP version that still receives security updates.

== Installation ==

1. Install and activate MailPoet. Configure your WordPress SMTP plugin and check that it can send a test message.
2. Go to **Plugins → Add New Plugin**, search for **SMTP Mail Control for MailPoet**, install it and activate it.
3. Go to **MailPoet → Settings → Send With…**. Under **Other**, choose **Configure** and select **Your web host / web server**. Use **Send a test email** with a test address you control, then click **Activate** to save the method.
4. Open **Tools → SMTP Mail Control**. Look for **Yes** next to **Class alias active** and **Your web host / web server** next to **Saved sending method**.
5. Send a newsletter to a private test list. Check the provider’s activity or your test mail catcher and the test inbox before sending to subscribers. Respect your provider’s sending limits.

**Upgrading from 1.2.6?** Keep your existing SMTP settings. After updating, check the two status values in Tools. If you also updated MailPoet, repeat the tests before your next campaign.

== Frequently Asked Questions ==

= Why did the test work while the newsletter did not? =

**Send WordPress test email** checks the site’s mail function using the administrator address. **Open MailPoet settings** takes you to MailPoet’s own test. MailPoet can test a method before it is saved. Reopen Tools after activating the method, then check whether newsletter sending is paused. A successful handoff to WordPress does not confirm inbox delivery.

= Why is the alias active but the method says Other method? =

The override is loaded, but MailPoet is using a different route. Choose the web host option only if you want to use your WordPress mail setup. If you see **Check settings**, the plugin could not verify the selection.

= Does a hard bounce stop the queue? =

When the SMTP server rejects one identifiable recipient with a permanent address error, MailPoet can record that send as failed and continue. The subscriber’s global status does not change. Temporary errors, sign-in or connection failures, policy blocks and unclear responses can still pause the queue. A bounce received after the server accepts mail is outside this plugin’s scope.

= What should I check after updating MailPoet? =

This plugin replaces an internal MailPoet class. If the class alias is inactive, pause your campaign and check compatibility on a test site. Repeat the WordPress test, MailPoet test and private newsletter test after updates. Unknown message types can use MailPoet’s original transport.

= What does debug mode store? =

Enable debug under **Tools → SMTP Mail Control**, repeat the test and refresh the status. The plugin keeps up to 100 event codes and UTC timestamps in WordPress. It does not record recipients, message content or SMTP error text. Turn debug off when done. **Clear Logs** removes only these events. Older debug.log files and other plugins’ logs are separate.

= Where can I get help? =

Use the [support forum](https://wordpress.org/support/plugin/omppm-override-phpmail-mailpoet/). Include your WordPress, PHP, MailPoet and SMTP plugin versions, the two status values and which test failed. Remove addresses, credentials and message content before posting.

== Screenshots ==

1. Tools → SMTP Mail Control shows the saved sending method, alias status and separate WordPress and MailPoet test steps.

== Changelog ==

= 1.3.0 =

Release date: December 30th 2026

- See the saved MailPoet sending method and class alias under **Tools → SMTP Mail Control**. The WordPress test sends a test email. The MailPoet link opens settings.
- Keep additional To, Cc and Bcc recipients in their original groups when MailPoet handles a WordPress system email.
- Pass MailPoet’s unsubscribe and one-click unsubscribe headers through to WordPress when present.
- Checked with WordPress 7.2, MailPoet 5.48.0 and WP Mail SMTP 4.11.0 using a local SMTP catcher.

= 1.2.6 =

Release date: September 12th 2026
- Update the donation links to the current Isla Studio donation page.

= 1.2.5 =

Release date: September 12th 2026
- Fix MailPoet error formatting after a failed send and reliably restore the recursion guard.
- Continue the newsletter queue after verified permanent SMTP recipient rejections; retain retries for temporary, authentication, connection and policy failures.
- Replace message-content debug logs with at most 100 private diagnostic events; clearing them preserves the shared WordPress log.
- Escape admin output, report the actual class alias, and clarify the system-mail test.
- Verify WordPress 7.1 with MailPoet 5.38.0 and WP Mail SMTP 4.9.0 in an isolated SMTP environment.
- Require the complete PHP, Playground, Plugin Check and native queue E2E checks before release.
- Minimum PHP requirement corrected to 8.1: the enum-based email type support introduced in 1.2.0 is PHP 8.1+ syntax, so PHP 8.0 sites could never load versions 1.2.0-1.2.4 (parse error at load time)
- Removed the resulting dead PHP 8.0 fallback code paths
- The GPL license file now ships with the plugin
- Development now happens in the public GitHub repository (issues and contributions welcome): https://github.com/s-a-s-k-i-a/omppm-override-phpmail-mailpoet

= 1.2.4 =

Release date: January 21st 2026

- Tested up to WP 6.9

= 1.2.3 =

Release date: January 21st 2026

- Prevented infinite loops and timeouts when MailPoet intercepted WordPress mail, including password resets.

= 1.2.2 =

Release date: August 21st 2025

- Added cached discovery of MailPoet newsletter types for automations, notifications, re-engagement, confirmations and WooCommerce messages. Updated the type count and diagnostics.

= 1.2.1 =

Release date: August 20th 2025

- Recognized previews, statistics, new-subscriber notices and automatic messages, including WooCommerce patterns. Added a supported type count.

= 1.2.0 =

Release date: August 19th 2025

- Updated the code for PHP 8.3 and MailPoet 5.x. This release introduced syntax that requires PHP 8.1. The declared minimum was corrected in 1.2.5.

= 1.1.0 =

Release date: August 11th 2025

- Set the default interface language to US English for translation.

= 1.0.15 =

Release date: August 8th 2025

- Redesigned the responsive Tools page, debug controls, mail tests and error feedback.

= 1.0.14 =

Release date: August 8th 2025

- Fixed the test button and improved feedback when the AJAX request failed.

= 1.0.13 =

Release date: August 8th 2025

- Added project, support and contributor links.

= 1.0.12 =

Release date: August 8th 2025

- Added setup instructions, a MailPoet settings shortcut, SMTP examples and troubleshooting guidance.

= 1.0.11 =

Release date: August 8th 2025

- Added the Tools page with independent debug settings, log controls, status checks and mail settings shortcuts.

= 1.0.10 =

Release date: August 8th 2025

- Fixed a startup error by extending PHPMailerMethod instead of the MailerMethod interface.

= 1.0.9 =

Release date: August 8th 2025

- Restored the direct class alias and removed dynamic class creation.

= 1.0.8 =

Release date: August 8th 2025

- Fixed initialization during AJAX requests and iframe previews.

= 1.0.7 =

Release date: August 8th 2025

- Improved plugin load order handling, class checks and diagnostics for MailPoet 5.12.13.

= 1.0.7-beta =

Release date: August 8th 2025

- Adjusted routing for missing mail type metadata and compatibility with other WordPress mailers.

= 1.0.6 =

Release date: August 6th 2025

- Fixed a memory exhaustion loop during class setup and improved checks for MailPoet dependencies.

= 1.0.6-beta2 =

Release date: August 1st 2025

- Fixed the initialization loop that exhausted PHP memory.

= 1.0.6-beta =

Release date: July 31st 2025

- Reworked activation and class loading during AJAX requests and previews.

= 1.0.5 =

Release date: July 31st 2025

- Fixed startup errors in AJAX requests and iframes. Extended the list of message types.

= 1.0.4 =

Release date: April 3rd 2025

- Added post notifications, welcome messages and automatic mail. Thanks to Cody for reporting the post notification issue.

= 1.0.3 =

Release date: February 19th 2025

- Updated the WordPress.org readme.

= 1.0.2 =

Release date: February 4th 2025

- Checked the email type before routing MailPoet messages.

= 1.0.1 =

Release date: January 23rd 2025

- Updated the readme and plugin header.

= 1.0.0 =

Release date: January 15th 2025

- First release.
