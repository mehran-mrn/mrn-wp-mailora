=== MRN Email Delivery Hub ===
Contributors: mrnwp
Tags: smtp, email, mail, gmail, sendgrid
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Professional WordPress email delivery with SMTP, API, OAuth, secure logging, and a bilingual English/Persian admin experience.

== Description ==

MRN Email Delivery Hub helps site administrators configure and troubleshoot WordPress email. It includes a Persian right-to-left interface alongside English, with setup, test email, delivery logs and diagnostics in one place.

= Delivery methods =

* Native WordPress delivery
* SMTP with TLS/SSL
* SendGrid
* Brevo
* Mailgun
* Postmark
* Resend
* MailerSend
* SMTP2GO
* Gmail API with OAuth 2.0
* Microsoft Graph with OAuth 2.0
* Amazon SES API v2

= Features =

* Authenticated encryption for sensitive credentials
* Privacy-first delivery logs
* Delivery metrics dashboard
* Test email and MX/SPF diagnostics
* CC, BCC, Reply-To, and attachment support
* English/LTR and Persian/RTL interfaces
* WP-CLI tools
* No telemetry or runtime dependency

= External services =

No plugin-operated service or telemetry is used. If you select SMTP or an API delivery method, email data is sent to the server or provider you configure when WordPress sends mail (including a test email). A provider account, verified sender and/or paid plan may be required.

For each provider below, sending a message shares the sender, To/CC/BCC recipients, any Reply-To fields, subject, message body and attachments supported by that transport. Requests authenticate with the provider-specific credential. Amazon SES uses a signed request and never transmits the AWS secret access key. API requests also include the site's URL in the User-Agent. Gmail and Microsoft connections send OAuth client credentials, authorization codes and refresh tokens to the corresponding identity service during connection and token refresh. DNS diagnostics query your system resolver for the sender domain's MX and TXT records only when you run the check.

* SendGrid: api.sendgrid.com. [Terms](https://www.twilio.com/en-us/legal/tos) / [Privacy](https://www.twilio.com/en-us/legal/privacy).
* Brevo: api.brevo.com. [Terms](https://www.brevo.com/legal/termsofuse/) / [Privacy](https://www.brevo.com/legal/privacypolicy/).
* Mailgun: api.mailgun.net or api.eu.mailgun.net. [Terms](https://www.mailgun.com/legal/terms/) / [Privacy](https://www.mailgun.com/legal/privacy-policy/).
* Postmark: api.postmarkapp.com. [Terms](https://postmarkapp.com/terms-of-service) / [Privacy](https://postmarkapp.com/privacy-policy).
* Resend: api.resend.com. [Terms](https://resend.com/legal/terms-of-service) / [Privacy](https://resend.com/legal/privacy-policy).
* MailerSend: api.mailersend.com. [Terms](https://www.mailersend.com/legal/terms-of-service) / [Privacy](https://www.mailersend.com/legal/privacy-policy).
* SMTP2GO: api.smtp2go.com. [Terms](https://www.smtp2go.com/terms/) / [Privacy](https://www.smtp2go.com/privacy/).
* Google / Gmail: accounts.google.com, oauth2.googleapis.com and gmail.googleapis.com. [Terms](https://developers.google.com/terms) / [Privacy](https://policies.google.com/privacy). Uses the gmail.send scope; does not read your inbox.
* Microsoft 365: login.microsoftonline.com and graph.microsoft.com. [Terms](https://learn.microsoft.com/en-us/legal/microsoft-apis/terms-of-use) / [Privacy](https://privacy.microsoft.com/en-us/privacystatement). Uses Mail.Send and offline_access; sent messages are saved to Sent Items.
* Amazon SES: the regional SES API endpoint receives signed outbound email requests. It does not host or load any plugin assets. [Terms](https://aws.amazon.com/service-terms/) / [Privacy](https://aws.amazon.com/privacy/).
* Custom SMTP: the hostname you enter, governed by your chosen mail provider's terms and privacy policy.

= Local data and privacy =

Delivery logging is enabled by default and stores To addresses, subjects, transport, result, error details, timestamps and the initiating WordPress user ID in this site's database. Message-body previews are off by default. Logs expire after 30 days by default (configurable from 1 to 365 days); cleanup runs through WP-Cron. Restrict access to administrators and consider whether subjects contain sensitive data. Disable logging or clear existing logs under Email Delivery Hub when needed. Deactivation retains data. Uninstall retains settings and logs unless MRN_MAILORA_REMOVE_DATA is explicitly set to true in wp-config.php before deletion.

== Installation ==

1. Upload the ZIP from the WordPress Plugins screen.
2. Activate MRN Email Delivery Hub.
3. Open Email Delivery Hub and choose Delivery Settings.
4. Configure a delivery method and send a test email.

== Frequently Asked Questions ==

= Is email content stored? =

Delivery logging is enabled by default. It records subjects, primary recipient addresses and delivery metadata. Message-body previews are off by default. When you enable previews, a short plain-text excerpt is stored locally. You can turn logging off or clear the logs in Email Delivery Hub. Retention defaults to 30 days.

= How are API credentials stored? =

Credentials are encrypted with Sodium or AES-256-GCM using a key derived from WordPress salts.

= Does it work with WooCommerce and form plugins? =

Yes. The plugin manages the standard wp_mail pipeline and works with plugins that use the WordPress mail API.

= Are WordPress inline images supported? =

The wp_mail embeds parameter (introduced in WordPress 6.9) is supported through native and SMTP delivery. API delivery currently rejects messages with embeds with an explicit error. Use native or SMTP for messages with inline images. Regular file attachments are supported by all delivery methods.

== Optional MRNWP support service ==

Administrators can request a private ticket at [MRNWP](https://mrnwp.ir/support/). Requesting a sign-in code sends email and product to MRNWP. Guest submission needs no code. Submitting sends the displayed account email, name, site URL, messages and software versions for troubleshooting. Verified inboxes reconnect within the same tab for up to one hour. Confirming the email link connects the ticket to the existing MRNWP account or creates a subscriber account. Checking public notices sends the product identifier. Automatic notice checks occur only when opted in on the support screen in this browser. The service receives the browser IP for these requests. No connection is needed for normal operation. [Privacy](https://mrnwp.ir/privacy/)

== Changelog ==

= 1.2.0 =
* Redesigned support inbox with search, filters and unread replies.

= 1.1.0 =
* Added optional private tickets and product notices.

= 1.0.2 =

* Rename the plugin to MRN Email Delivery Hub.
* Clarify default logging and optional previews.
* Make translation strings discoverable while retaining the Persian fallback.

= 1.0.0 =

* Initial release.
* 12 native, SMTP, API, and OAuth delivery methods.
* Bilingual admin, logs, tests, diagnostics, and WP-CLI.
