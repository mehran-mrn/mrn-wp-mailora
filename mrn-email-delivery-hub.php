<?php
/**
 * Plugin Name:       MRN Email Delivery Hub
 * Plugin URI:        https://github.com/mehran-mrn/mrn-wp-mailora
 * Description:       Secure WordPress email delivery with SMTP, API, OAuth, reporting, and diagnostics.
 * Version:           1.3.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            mehran marandi
 * Author URI:        https://mehranmarandi.ir
 * Text Domain:       mrn-email-delivery-hub
 * License:           GPL-2.0-or-later
 *
 * @package MRN\Mailora
 */

defined( 'ABSPATH' ) || exit;

define( 'MRN_MAILORA_VERSION', '1.3.0' );
define( 'MRN_MAILORA_DB_VERSION', '1.0.0' );
define( 'MRN_MAILORA_FILE', __FILE__ );
define( 'MRN_MAILORA_DIR', plugin_dir_path( __FILE__ ) );
define( 'MRN_MAILORA_URL', plugin_dir_url( __FILE__ ) );

require_once MRN_MAILORA_DIR . 'src/Core/Autoloader.php';

\MRN\Mailora\Core\Autoloader::register();

register_activation_hook( __FILE__, array( \MRN\Mailora\Core\Installer::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( \MRN\Mailora\Core\Installer::class, 'deactivate' ) );

add_action(
	'plugins_loaded',
	static function (): void {
		\MRN\Mailora\Core\Plugin::instance()->boot();
	}
);

if ( is_admin() ) {
	( require __DIR__ . '/src/mrn-support/boot.php' )( __FILE__, 'mrn-mailora', 'mailora', 'ایمیل', 'https://mrnwp.ir/support/' );
}
