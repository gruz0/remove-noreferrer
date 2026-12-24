<?php
/**
 * Autoloader for PHP classes
 *
 * @package Remove_Noreferrer
 * @since 1.1.0
 */

if ( ! defined( 'WPINC' ) ) {
	die();
}

spl_autoload_register( 'remove_noreferrer_autoload' );

/**
 * Loads `Remove_Noreferrer\Admin\Options_Page` from `admin/class-options-page.php`
 *
 * @since 1.1.0
 *
 * @param string $class_name Class name with its namespace.
 */
function remove_noreferrer_autoload( $class_name ) {
	$prefix = 'Remove_Noreferrer\\';

	if ( 0 !== strpos( $class_name, $prefix ) ) {
		return;
	}

	$path   = strtolower( str_replace( '_', '-', substr( $class_name, strlen( $prefix ) ) ) );
	$parts  = explode( '\\', $path );
	$file   = 'class-' . array_pop( $parts ) . '.php';
	$parts  = array_merge( array( dirname( __DIR__ ) ), $parts, array( $file ) );
	$target = implode( '/', $parts );

	if ( file_exists( $target ) ) {
		require_once $target;
	}
}
