<?php
/**
 * Plugin Name: RichText Extension
 * Description: Adds useful decoration features to the Gutenberg RichText editor toolbar.
 * Requires at least: 7.1
 * Requires PHP: 8.2
 * Version: 3.2.0
 * Author: Aki Hamano
 * Author URI: https://github.com/t-hamano
 * License: GPL2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: richtext-extension
 * @package richtext-extension
 * @author Aki Hamano
 * @license GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$richtext_extension_data = get_file_data(
	__FILE__,
	array(
		'Version' => 'Version',
	)
);

define( 'RICHTEXT_EXTENSION_VERSION', $richtext_extension_data['Version'] );
define( 'RICHTEXT_EXTENSION_NAMESPACE', 'richtext-extension' );
define( 'RICHTEXT_EXTENSION_PATH', untrailingslashit( plugin_dir_path( __FILE__ ) ) );
define( 'RICHTEXT_EXTENSION_URL', untrailingslashit( plugin_dir_url( __FILE__ ) ) );
define( 'RICHTEXT_EXTENSION_BASENAME', plugin_basename( __FILE__ ) );

require_once RICHTEXT_EXTENSION_PATH . '/inc/class-main.php';

new richtext_extension\Main();
