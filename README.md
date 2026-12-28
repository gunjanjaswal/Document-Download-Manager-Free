<div align="center">

# 📄 Document Download Manager

### Manage Excel and PDF downloads with a lead-capture popup form. Free and open source.

[![Version](https://img.shields.io/badge/version-1.4.2-2ea44f?style=for-the-badge)](https://wordpress.org/plugins/document-download-manager/)
[![WordPress](https://img.shields.io/badge/WordPress-5.0%20–%207.2-21759b?style=for-the-badge&logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-%E2%89%A5%207.4-8892BF?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-GPLv2-orange?style=for-the-badge)](https://www.gnu.org/licenses/gpl-2.0.html)

**[🌐 WordPress.org](https://wordpress.org/plugins/document-download-manager/)** • **[⭐ Upgrade to Pro](https://checkout.freemius.com/plugin/19168/plan/31773/)** • **[☕ Support on Ko-fi](https://ko-fi.com/gunjanjaswal)**

</div>

---

## ✨ What it does

A visitor clicks a download button and a popup asks for their name and email. When they submit it, the file downloads and the lead is saved in your WordPress database. The real file URL never appears in the page source, so people can't skip the form.

## 🚀 Features

- 📁 **Multiple Document Types**: Excel (.xlsx, .xls, .csv) and PDF (.pdf)
- 📝 **Lead Generation**: collect a name and email before each download
- 🔗 **Shortcode Support**: add a download button to any page or post
- 📱 **Responsive Design**: works on all devices
- 📧 **Download Alerts**: get an email each time someone downloads a document (off until you enter an address)
- 📊 **Download Counts**: the documents list shows how many times each document has been downloaded
- 🙈 **Hidden File Links**: the file URL is only sent after a valid form submission
- 🛡️ **Spam Protection**: a honeypot field quietly blocks bot submissions

## ⭐ Pro Version Features

> Want Mailchimp sync, verified email delivery, custom fields, a webhook or CSV export? **[Upgrade to Pro →](https://checkout.freemius.com/plugin/19168/plan/31773/)**

- **Mailchimp Integration**: add everyone who downloads to your Mailchimp audience
- **Document Tags**: each subscriber is tagged with the document they downloaded
- **One-Click Sync**: send your existing download records to Mailchimp in one go
- **Verified Email Delivery**: email visitors a one-time download link that expires after 24 hours (you can change the hours), so you only collect working addresses
- **Custom Form Fields**: up to 3 extra fields (text, email or phone), optional or required, included in the CSV export and sent to Mailchimp merge fields
- **Webhook on New Lead**: send each new lead to Zapier, Make or your own app as JSON, with an optional HMAC-SHA256 signature
- **Button Colors and Text**: match the download and submit buttons to your brand
- **Popup Title**: set your own title for the download form
- **Marketing Consent Checkbox**: an optional "I agree to receive updates" checkbox, with each visitor's answer saved to their record
- **Delete Records**: remove individual download records, for example when someone asks to be forgotten
- **Export CSV**: download all records as a CSV file
- **Priority Support**: your questions go to the front of the queue

[Upgrade to Pro](https://checkout.freemius.com/plugin/19168/plan/31773/) | [Support on Ko-fi](https://ko-fi.com/gunjanjaswal)

## Installation

1. Upload the `document-download-manager` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to 'Document Downloads' in your admin menu to add documents
4. Use the shortcodes to display download buttons on your site

## Usage

Use the shortcode `[docdownman_document_download]` to display a download button for your documents.

**Basic Usage:**
```
[docdownman_document_download id="document-1"]
```

**Custom Button Text:**
```
[docdownman_document_download id="your-document-id" text="Get Your Free Copy"]
```

**Download alerts:** on the Document Downloads page, enter an address under "Notify this address on each download". Each new download sends an email with the visitor's name and email, the document, and a link to Download Records. Leave the field empty to keep alerts off. A failed email never blocks the download.

## How It Works

1. Upload your Excel or PDF documents
2. Add the shortcode to any page or post
3. When users click the download button, they'll see a popup form
4. After submitting their information, they'll get access to the document
5. All download information is stored in your WordPress database

## Privacy

The plugin stores each visitor's name, email, the document and the time of the download in your own WordPress database. Nothing is sent anywhere else. If you turn on download alerts, those details are also emailed to the address you set. The free form has no consent checkbox, so add any notice your privacy policy needs to the page around the button.

## Supported File Types

- **Excel Files:** .xlsx, .xls, .xlsm, .xlsb, .csv
- **PDF Files:** .pdf

## Author

**Gunjan Jaswal**
- Website: [gunjanjaswal.me](https://www.gunjanjaswal.me)
- Email: hello@gunjanjaswal.me
- GitHub: [@gunjanjaswal](https://github.com/gunjanjaswal)

## Support

- [Support on Ko-fi](https://ko-fi.com/gunjanjaswal)
- [Upgrade to Premium](https://checkout.freemius.com/plugin/19168/plan/31773/)

## Changelog

The full changelog lives in [`readme.txt`](readme.txt). Recent releases:

### Version 1.4.2

- Fix: deleting the plugin now removes its downloads table. The old query failed, so the table was left behind.

### Version 1.4.1
- Moved the "Tested up to" value out of the main plugin file. It now lives only in readme.txt, as WordPress.org requires. No feature changes.

### Version 1.4.0
- New: download alerts. Enter an address under "Notify this address on each download" and you get an email with the visitor's name, email, the document and a link to Download Records. Leave it empty to keep alerts off. A failed email never stops the download.
- New: the documents list now shows how many times each document has been downloaded. Existing records are matched to their document by file URL where that's unambiguous.
- Security fix: the real file URL is no longer printed in the page source. The server now looks up the document by its ID, records its own title and URL, and only sends the download link after a valid form submission. Existing shortcodes and saved documents keep working.
- Removed leftover CSV export code from the admin script. No screen in the free plugin ever showed an export button, so nothing you use goes away. CSV export is part of the Pro version, and your records are still kept and shown under Download Records.
- Fixed: the readme and privacy section promised a consent checkbox the free form did not have. Both now describe exactly what the plugin does.

### Version 1.3.2
- Tested and confirmed compatible with WordPress 7.1.4.

### Version 1.3.1
- New: honeypot spam protection on the download form. It quietly blocks automated bot submissions so your lead list stays clean, with nothing for real visitors to fill in.

### Version 1.2.4
- Fixed a stray closing div in the shortcode markup that closed the surrounding page wrapper too early and broke the layout of everything after the download button. This was most visible on pages built with Elementor and other page builders.
- Removed an unclosed output buffer in the shortcode render that could interfere with page builders' own output buffering.

### Version 1.2.3
- WordPress 7.0 iframed-editor hygiene: scoped admin CSS/JS enqueues (`enqueue_styles`, `enqueue_scripts`) to the plugin's own admin pages so nothing leaks into the editor iframe or unrelated screens.
- Plugin is shortcode-driven with no editor-canvas integration, so the WP 7.0 iframed editor has no functional impact.

## License

This plugin is licensed under the GPL v2 or later.
