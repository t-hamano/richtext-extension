<?php
/**
 * PHPUnit bootstrap file
 *
 * @package richtext-extension
 */

$richtext_extension_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $richtext_extension_tests_dir ) {
	$richtext_extension_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( "{$richtext_extension_tests_dir}/includes/functions.php" ) ) {
	echo "Could not find {$richtext_extension_tests_dir}/includes/functions.php" . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit( 1 );
}

define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', dirname( __DIR__, 2 ) . '/vendor/yoast/phpunit-polyfills' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Constant name required by the WordPress test library.

require_once "{$richtext_extension_tests_dir}/includes/functions.php";

tests_add_filter(
	'muplugins_loaded',
	static function () {
		require dirname( __DIR__, 2 ) . '/richtext-extension.php';
	}
);

require "{$richtext_extension_tests_dir}/includes/bootstrap.php";

/**
 * Reset the settings that `Options::get_settings()` reuses within a request.
 */
function richtext_extension_reset_settings_cache() {
	$property = new ReflectionProperty( richtext_extension\Options::class, 'settings' );

	$property->setValue( null, null );
}
