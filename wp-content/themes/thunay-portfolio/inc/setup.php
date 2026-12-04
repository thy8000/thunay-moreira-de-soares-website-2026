<?php
/**
 * Configuração básica do tema.
 *
 * @package Thunay_Portfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registra os recursos suportados pelo tema.
 */
function tmds_setup() {
	load_theme_textdomain( 'thunay-portfolio', TMDS_THEME_DIR . '/languages' );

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
add_action( 'after_setup_theme', 'tmds_setup' );

/**
 * Avisa no admin quando o ACF PRO não está ativo.
 */
function tmds_acf_missing_notice() {
	if ( function_exists( 'get_field' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__(
			'O tema Thunay Portfolio usa o Advanced Custom Fields PRO para editar os textos. Ative o plugin em wp-content/plugins/advanced-custom-fields-pro para liberar os campos.',
			'thunay-portfolio'
		)
	);
}
add_action( 'admin_notices', 'tmds_acf_missing_notice' );
