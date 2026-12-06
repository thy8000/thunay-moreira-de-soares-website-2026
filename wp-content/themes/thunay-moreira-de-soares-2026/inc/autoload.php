<?php
/**
 * Autoloader simples (sem Composer).
 *
 * @package Thunay_Portfolio
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	static function ( string $class ): void {
		$prefix = 'Thunay\\Portfolio\\';

		if ( 0 !== strncmp( $class, $prefix, strlen( $prefix ) ) ) {
			return;
		}

		$files = array(
			'Module'    => 'interface-module.php',
			'Theme'     => 'class-theme.php',
			'Setup'     => 'class-setup.php',
			'Assets'    => 'class-assets.php',
			'AcfFields' => 'class-acf-fields.php',
			'Content'   => 'class-content.php',
			'Defaults'  => 'class-defaults.php',
			'Icons'     => 'class-icons.php',
			'Language'  => 'class-language.php',
			'Labels'    => 'class-labels.php',
		);

		$relative = substr( $class, strlen( $prefix ) );

		if ( isset( $files[ $relative ] ) ) {
			require_once __DIR__ . '/' . $files[ $relative ];
		}
	}
);
