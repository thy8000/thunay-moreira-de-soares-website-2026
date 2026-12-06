<?php
/**
 * Orquestrador do tema.
 *
 * @package Thunay_Portfolio
 */

namespace Thunay\Portfolio;

defined( 'ABSPATH' ) || exit;

final class Theme {
	private const VERSION = '1.0.0';

	/**
	 * Registra todos os módulos do tema.
	 */
	public static function boot(): void {
		foreach ( self::modules() as $module ) {
			$module->register();
		}
	}

	/**
	 * Módulos que registram hooks.
	 *
	 * @return Module[]
	 */
	private static function modules(): array {
		return array(
			new Setup(),
			new Assets(),
			new AcfFields(),
			new Language(),
		);
	}

	public static function version(): string {
		return self::VERSION;
	}

	/**
	 * Caminho absoluto dentro do tema.
	 *
	 * @param string $path Caminho relativo.
	 */
	public static function dir( string $path = '' ): string {
		return get_template_directory() . ( $path ? '/' . ltrim( $path, '/' ) : '' );
	}

	/**
	 * URL dentro do tema.
	 *
	 * @param string $path Caminho relativo.
	 */
	public static function uri( string $path = '' ): string {
		return get_template_directory_uri() . ( $path ? '/' . ltrim( $path, '/' ) : '' );
	}
}
