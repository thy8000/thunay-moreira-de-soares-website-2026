<?php
/**
 * Carregamento de estilos e scripts.
 *
 * @package Thunay_Portfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enfileira as fontes, o CSS compilado e o JS do tema.
 */
function tmds_enqueue_assets() {
	$css_path = TMDS_THEME_DIR . '/assets/dist/theme.css';
	$js_path  = TMDS_THEME_DIR . '/assets/js/theme.js';

	wp_enqueue_style(
		'tmds-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Mono:wght@300;400;500&family=Manrope:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'tmds-theme',
		TMDS_THEME_URI . '/assets/dist/theme.css',
		array( 'tmds-fonts' ),
		file_exists( $css_path ) ? (string) filemtime( $css_path ) : TMDS_THEME_VERSION
	);

	wp_enqueue_script(
		'tmds-theme',
		TMDS_THEME_URI . '/assets/js/theme.js',
		array(),
		file_exists( $js_path ) ? (string) filemtime( $js_path ) : TMDS_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'tmds_enqueue_assets' );

/**
 * Adiciona preconnect para as fontes do Google.
 *
 * @param array  $urls          URLs de recursos.
 * @param string $relation_type Tipo de relação.
 * @return array
 */
function tmds_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'tmds_resource_hints', 10, 2 );

/**
 * Usa o favicon do tema quando o site ainda não tem um ícone definido.
 */
function tmds_favicon() {
	if ( has_site_icon() ) {
		return;
	}

	printf(
		'<link rel="icon" type="image/png" href="%s">' . "\n",
		esc_url( TMDS_THEME_URI . '/assets/img/favicon.png' )
	);
}
add_action( 'wp_head', 'tmds_favicon' );
