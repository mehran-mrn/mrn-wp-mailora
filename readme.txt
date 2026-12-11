=== MRN Email Delivery Hub ===
Contributors: mrnwp
Tags: smtp, email, mail, gmail, sendgrid
Requires at least: 6.4
Tested up to: 7.0
Requires PHP: 8.0
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Professional WordPress email delivery with SMTP, API, OAuth, secure logging, and a bilingual English/Persian admin experience.

== Description ==

MRN Email Delivery Hub helps site administrators configure and troubleshoot WordPress email in English or Persian. The Persian right-to-left interface is included, with setup, test email, delivery logs, and diagnostics in one place. Choose one delivery method and switch providers without changing how your site calls wp_mail().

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
* Configurable delivery logs with body previews off by default
* Delivery metrics dashboard
* Test email and MX/SPF diagnostics
* CC, BCC, Reply-To, and attachments (transport support varies)
* English/LTR and Persian/RTL interfaces
* WP-CLI tools
* No telemetry or runtime dependency

== Installation ==

1. Upload the ZIP from the WordPress Plugins screen.
2. Activate MRN Email Delivery Hub.
3. Open Email Delivery Hub and choose Delivery Settings.
4. Configure a delivery method and send a test email.

== Frequently Asked Questions ==

= Is email content stored? =

Delivery logging is on by default. The log stores the message subject, primary recipient addresses, delivery status, timestamps, timing, attachment count, the initiating WordPress user ID (when available), and available provider IDs and error details. Body previews are off by default. If enabled, a preview stores a short plain-text excerpt. You can disable logging or clear existing entries in the admin. Default retention is 30 days.

= How are API credentials stored? =

Credentials are encrypted with Sodium or AES-256-GCM using a key derived from WordPress salts.

= Does it work with WooCommerce and form plugins? =

Yes. The plugin manages the standard wp_mail pipeline and works with plugins that use the WordPress mail API.

== External services ==

There is no telemetry. Saving settings alone does not send an email. The plugin uses the delivery transport chosen by an administrator. Normal site emails and administrator-initiated test emails use that transport. The mail data listed below is used to deliver those messages. Any credentials or tokens described below are used to authenticate requests to the configured provider.

= WordPress default and custom SMTP =

The WordPress default delegates delivery to the site's existing mail setup, without selecting an external endpoint in the plugin. Custom SMTP connects to the hostname and port configured by the administrator when a message is sent. It sends envelope addresses and the email (headers, subject, body and attachments) and, when authentication is enabled, the configured SMTP credentials. Use the terms and privacy policy of the SMTP provider you choose; the plugin does not prescribe one.

= SendGrid (Twilio) =

The SendGrid API receives sender and recipient information, relevant headers, subject, message body and attachments on send. The request uses the configured API key. [Terms](https://www.twilio.com/en-us/legal/tos) | [Privacy](https://www.twilio.com/en-us/legal/privacy)

= Brevo =

The Brevo transactional email API receives sender and recipient information, subject, message body and attachments on send. The request uses the configured API key. [Terms](https://www.brevo.com/legal/termsofuse/) | [Privacy](https://www.brevo.com/legal/privacypolicy/)

= Mailgun =

The Mailgun US or EU API receives the configured sending domain, sender and recipient information, reply-to, subject and message body on send. The request uses the configured API key. This transport does not send attachments. [Terms](https://www.mailgun.com/legal/terms/) | [Privacy](https://www.mailgun.com/legal/privacy-policy/)

= Postmark =

The Postmark API receives sender and recipient information, reply-to, subject, message body and attachments on send. The request uses the configured server token. [Terms](https://postmarkapp.com/terms-of-service) | [Privacy](https://www.activecampaign.com/legal/privacy-policy)

= Resend =

The Resend API receives sender and recipient information, reply-to, subject, message body and attachments on send. The request uses the configured API key. [Terms](https://resend.com/legal/terms-of-service) | [Privacy](https://resend.com/legal/privacy-policy)

= MailerSend =

The MailerSend API receives sender and recipient information, reply-to, subject, message body and attachments on send. The request uses the configured API key. [Terms](https://www.mailersend.com/legal/terms-of-use) | [Privacy](https://www.mailersend.com/legal/privacy-policy)

= SMTP2GO =

The SMTP2GO API receives sender and recipient information, subject, message body and attachments on send. The request uses the configured API key. [Terms](https://www.smtp2go.com/terms/) | [Privacy](https://www.smtp2go.com/privacy/)

= Google Gmail =

When you choose Connect Account, Google receives the OAuth client ID, callback URL, state and send scope. On authorization or refresh, the token endpoint receives client credentials and the authorization code or refresh token. On send, the Gmail API receives an OAuth access token and the encoded email, including sender and recipient information, headers, subject, body and attachments. [Terms](https://developers.google.com/terms) | [Privacy](https://policies.google.com/privacy)

= Microsoft Graph =

When you choose Connect Account, Microsoft receives the configured tenant, OAuth client ID, callback URL, state and send scope. On authorization or refresh, the token endpoint receives client credentials and the authorization code or refresh token. On send, Graph receives an OAuth access token plus recipient and reply-to information, subject, body and attachments; the sending identity comes from the authenticated account. The request saves the message in Sent Items. [Terms](https://learn.microsoft.com/en-us/legal/microsoft-apis/terms-of-use) | [Privacy](https://www.microsoft.com/en-us/privacy/privacystatement)

= Amazon SES =

The selected regional Amazon SES API endpoint receives the encoded email, including sender and recipient information, headers, subject, body and attachments, on send. Requests are signed with the configured AWS credentials; the secret access key itself is not transmitted. The request includes the access key ID, signature and session token if configured. [Terms](https://aws.amazon.com/service-terms/) | [Privacy](https://aws.amazon.com/privacy/)

= DNS diagnostics =

When an administrator runs the health check, the server's configured DNS resolver is queried for the sender domain's MX and TXT (SPF) records if the host supports those lookups. The lookup does not send email addresses, message contents, or delivery credentials. Consult your hosting or DNS resolver provider for its terms and privacy policy.

== Changelog ==

= 1.0.1 =

* Rename the plugin to MRN Email Delivery Hub.
* Clarify delivery logging and disclose external delivery and diagnostics services.
* Make strings discoverable by WordPress translation tools while preserving the Persian RTL interface.

= 1.0.0 =

* Initial release.
* 12 native, SMTP, API, and OAuth delivery methods.
* Bilingual admin, logs, tests, diagnostics, and WP-CLI.
