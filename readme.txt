=== Document Download Manager ===
Contributors: gunjanjaswal
Donate link: https://ko-fi.com/gunjanjaswal
Tags: document, download, pdf, form, lead-generation
Requires at least: 5.0
Tested up to: 7.2
Stable tag: 1.4.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage Excel and PDF document downloads with user information collection via popup form.

== Description ==

Document Download Manager is a powerful yet simple plugin that helps you manage your downloadable documents (Excel and PDF files) while collecting user information before allowing downloads.

### Key Features

* **Multiple Document Types** - Support for Excel (.xlsx, .xls, .csv) and PDF (.pdf) files
* **Lead Generation** - Collect user information before allowing downloads
* **Shortcode Support** - Easy integration with shortcodes
* **Responsive Design** - Works on all devices
* **Download Alerts** - Get an email each time someone downloads a document
* **Download Counts** - The documents list shows how many times each document has been downloaded
* **Hidden File Links** - The real file URL is not in the page source. It is only sent after the form is filled in.


### Pro Version Features

* **Mailchimp Integration** - Add everyone who downloads to your Mailchimp audience
* **Document Tags** - Each subscriber is tagged with the document they downloaded
* **One-Click Sync** - Send your existing download records to Mailchimp in one go
* **Verified Email Delivery** - Email visitors a one-time download link that expires after 24 hours (you can change the hours), so you only collect working addresses
* **Custom Form Fields** - Add up to 3 extra fields (text, email or phone), make them required if you like, see them in the CSV export and send them to Mailchimp merge fields
* **Webhook on New Lead** - Send each new lead to Zapier, Make or your own app as JSON, with an optional HMAC-SHA256 signature
* **Button Colors and Text** - Match the download and submit buttons to your brand
* **Popup Title** - Set your own title for the download form
* **Marketing Consent Checkbox** - An optional "I agree to receive updates" checkbox on the form, with each visitor's answer saved to their download record
* **Delete Records** - Remove individual download records, for example when someone asks to be forgotten
* **Export CSV** - Download all records as a CSV file
* **Priority Support** - Your questions go to the front of the queue

[Upgrade to Pro](https://checkout.freemius.com/plugin/19168/plan/31773/) | [Support on Ko-fi](https://ko-fi.com/gunjanjaswal)


### How It Works

1. Upload your Excel or PDF documents
2. Add the shortcode to any page or post
3. When users click the download button, they'll see a popup form
4. After submitting their information, they'll get access to the document
5. All download information is stored in your WordPress database

### Shortcode Usage

Use the shortcode `[docdownman_document_download]` to display a download button for your documents.

**Basic Usage:**
`[docdownman_document_download id="document-1"]`

**Custom Button Text:**
`[docdownman_document_download id="your-document-id" text="Get Your Free Copy"]`

== Installation ==

1. Upload the `document-download-manager` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to 'Document Downloads' in your admin menu to add documents
4. Use the shortcodes to display download buttons on your site

== Frequently Asked Questions ==

= What file types are supported? =

The plugin supports Excel files (.xlsx, .xls, .csv) and PDF files (.pdf).

= How do I add a new document? =

Go to Document Downloads in your WordPress admin menu, enter the document title and URL, then save.

= Can I customize the form fields? =

The free form asks for name and email. Extra fields are part of the Pro version.

= Is this plugin GDPR compliant? =

That depends on how you use the data. The plugin stores the name, email, document and time of each download in your own database. It only emails those details to the alert address, if you set one. The free form has no consent checkbox, so explain on the page or in your site's privacy policy how you will use the details people enter.

= Can I get an email when someone downloads a document? =

Yes. Enter an address in "Notify this address on each download" under Document Downloads. Leave it empty to turn alerts off. If the email fails to send, the visitor still gets the file.

== Screenshots ==

1. Admin interface for managing documents
2. Download button on the front-end
3. User information popup form
4. Download records page


== Changelog ==

= 1.4.2 =
* Fix: deleting the plugin now removes its downloads table. The old query failed, so the table was left behind.

= 1.4.1 =
* Moved the "Tested up to" value out of the main plugin file. It now lives only in readme.txt, as WordPress.org requires. No feature changes.

= 1.4.0 =
* New: download alerts. Enter an address under "Notify this address on each download" and you get an email with the visitor's name, email, the document and a link to Download Records. Leave it empty to keep alerts off. A failed email never stops the download.
* New: the documents list now shows how many times each document has been downloaded. Existing records are matched to their document by file URL where that's unambiguous.
* Security fix: the real file URL is no longer printed in the page source. The server now looks up the document by its ID, records its own title and URL, and only sends the download link after a valid form submission. Existing shortcodes and saved documents keep working.
* Removed leftover CSV export code from the admin script. No screen in the free plugin ever showed an export button, so nothing you use goes away. CSV export is part of the Pro version, and your records are still kept and shown under Download Records.
* Fixed: the readme and privacy section promised a consent checkbox the free form did not have. Both now describe exactly what the plugin does.

= 1.3.2 =
* Tested and confirmed compatible with WordPress 7.1.4.

= 1.3.1 =
* New: honeypot spam protection on the download form. It quietly blocks automated bot submissions so your lead list stays clean, with nothing for real visitors to fill in.

= 1.2.4 =
* Fixed a stray closing div in the shortcode markup that closed the surrounding page wrapper too early and broke the layout of everything after the download button. This was most visible on pages built with Elementor and other page builders.
* Removed an unclosed output buffer in the shortcode render that could interfere with page builders' own output buffering.

= 1.2.3 =
* WordPress 7.0 iframed-editor hygiene: scoped admin CSS/JS enqueues (`enqueue_styles`, `enqueue_scripts`) to the plugin's own admin pages so nothing leaks into the editor iframe or unrelated screens.
* Plugin is shortcode-driven with no editor-canvas integration, so the WP 7.0 iframed editor has no functional impact.

= 1.2.2 =
* Updated "Tested up to" to WordPress 7.0
* Added direct file access protection (ABSPATH guard) to all include files
* Replaced Buy Me a Coffee links with Ko-fi (https://ko-fi.com/gunjanjaswal)

= 1.2.1 =
* Fixed WordPress coding standards: Added proper prefixes to all global variables in uninstall.php
* Variable names now use 'docdownman_' prefix for compliance
* Improved code quality and WordPress.org plugin check compatibility

= 1.2.0 =
* Updated for WordPress 6.9 compatibility
* Updated minimum PHP requirement to 7.4
* Added proper plugin headers (Requires at least, Requires PHP, Tested up to)
* Enhanced WordPress coding standards compliance
* Verified compatibility with WordPress 6.9 features

= 1.1.0 =
* Added Upgrade to Premium and donation links in plugin admin page
* Added plugin action links on wp-admin/plugins.php page
* Updated author URL to gunjanjaswal.me
* Updated plugin URL to GitHub repository (https://github.com/gunjanjaswal/Document-Download-Manager-Free)
* Updated upgrade links to use Freemius checkout URL
* Removed external services section for WordPress.org compliance
* Cleaned up documentation and removed legacy shortcode references
* Removed unused premium files for WordPress.org compliance
* Fixed WordPress coding standards warnings and nonce verification issues
* Enhanced plugin home page with prominent support and upgrade links

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.4.2 =
Deleting the plugin now removes its downloads table.

= 1.4.1 =
Housekeeping release with no feature changes.

= 1.4.0 =
Security fix: file URLs are no longer exposed in the page source. Also adds download counts on the documents list and optional download alerts (off by default).

= 1.3.1 =
Adds honeypot spam protection to the download form to block automated bot submissions.

= 1.2.3 =
WordPress 7.0 iframed-editor hygiene: admin assets now scoped only to the plugin's own admin pages.

= 1.2.2 =
Compatibility with WordPress 7.0, security hardening, and donation link updated to Ko-fi.

= 1.2.1 =
Coding standards fix for WordPress.org plugin check compliance.

= 1.2.0 =
Compatibility update for WordPress 6.9. Requires PHP 7.4 or higher.

= 1.1.0 =
Added support links and updated URLs. Enhanced admin interface with upgrade and donate options.

= 1.0.0 =
Initial release of Document Download Manager.

== Privacy Policy ==

When a visitor requests a document, the plugin stores their name, email address, the document title and URL, and the time of the request in your WordPress database. If you set a download alert address, those same details are emailed to that address. Nothing is sent to the plugin author or any other outside service.
