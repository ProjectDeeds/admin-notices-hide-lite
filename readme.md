# Admin Notices Hide Lite

Lightweight WordPress plugin to hide admin notices with a settings page and temporary toolbar toggle.

## Requirements

* WordPress 6.0 or later, tested through WordPress 7.2.
* PHP 7.0 or later.

## Installation

Upload the plugin folder, activate it, and open Settings > Hide Admin Notices.

## Notice visibility

To hide standard notice banners across the admin area, clear **Show admin notices**, select **Hide all notices (including WooCommerce screens)** and save. The toolbar can show notices site-wide for one minute.

Normal Mode and Show WooCommerce Notices Only both preserve all notices on WooCommerce settings, status, reports, orders, products and WC Admin screens. They do not filter individual notices by source.

The plugin clears WordPress notice hooks and adds inline CSS on screens where hiding is active. The CSS covers standard banners printed directly or added later. Custom plugin panels and editor notifications may still appear.

Hiding notices can also hide security and update warnings. Use **Show admin notices** to restore them permanently.

## Uninstall

By default, deleting the plugin keeps your settings for reinstallation. To remove them, go to Settings > Hide Admin Notices, clear **Keep settings when I delete the plugin**, and save before deleting the plugin through WordPress. Deactivation always keeps settings. Uninstall always clears the one-minute toolbar override. On Multisite, each site's saved preference applies separately.

WordPress runs `uninstall.php` on deletion. Cleanup removes only `hanl_enabled`, `hanl_mode` and `hanl_keep_settings` when requested. The temporary override uses the separate `hanl_temp_show` transient.

## Styling

Edit admin.css to customize the settings page. The small stylesheet loads only on this page and uses WordPress native controls and buttons.

## Version History

### 1.1.1

* Hide late registered notices and standard banners printed outside the notice hooks.
* Add a mode that also hides notices on WooCommerce screens.

### 1.1.0

* Add a per-site choice to keep or remove settings on uninstall and clear the temporary override on deletion.
* Test notice visibility, toolbar actions, settings and uninstall behavior on WordPress 7.2.

### 1.0.2

* Add lightweight, scoped settings-page styles.

### 1.0.1

* Add nonce and capability checks, sanitize settings, and use safe redirects.
* Translate and escape interface text.
* Check notice visibility after the current screen is initialized.
* Align plugin and readme metadata for WordPress 7.1 compatibility, including 7.1.3.

### 1.0.0

* Initial release.

## Author

Ben Dishler

## License

GPL version 2 or later. See license.txt.
