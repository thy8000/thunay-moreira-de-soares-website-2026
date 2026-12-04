<?php
/**
 * Configuração básica do tema.
 *
 * @package Thunay_Portfolio
 */

namespace Thunay\Portfolio;

defined( 'ABSPATH' ) || exit;

final class Setup implements Module {
	/**
	 * Registra os hooks do módulo.
	 */
	public function register(): void {
		add_action( 'after_setup_theme', array( $this, 'theme_supports' ) );
		add_action( 'admin_notices', array( $this, 'acf_notice' ) );
	}

	/**
	 * Registra os recursos suportados pelo tema.
	 */
	public function theme_supports(): void {
		load_theme_textdomain( 'thunay-moreira-de-soares-2026', Theme::dir( 'languages' ) );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
	}

	/**
	 * Avisa no admin quando o ACF PRO não está ativo.
	 */
	public function acf_notice(): void {
		if ( function_exists( 'get_field' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__(
				'O tema Thunay Portfolio usa o Advanced Custom Fields PRO para editar os textos. Ative o plugin em wp-content/plugins/advanced-custom-fields-pro para liberar os campos.',
				'thunay-moreira-de-soares-2026'
			)
		);
	}
}
