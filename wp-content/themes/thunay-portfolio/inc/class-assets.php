<?php
/**
 * Carregamento de estilos e scripts.
 *
 * @package Thunay_Portfolio
 */

namespace Thunay\Portfolio;

defined( 'ABSPATH' ) || exit;

final class Assets implements Module {
	/**
	 * Registra os hooks do módulo.
	 */
	public function register(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
		add_filter( 'wp_resource_hints', array( $this, 'resource_hints' ), 10, 2 );
		add_action( 'wp_head', array( $this, 'favicon' ) );
	}

	/**
	 * Enfileira as fontes, o CSS compilado e o JS do tema.
	 */
	public function enqueue(): void {
		wp_enqueue_style(
			'tmds-fonts',
			'https://fonts.googleapis.com/css2?family=DM+Mono:wght@300;400;500&family=Manrope:wght@400;500;600;700&display=swap',
			array(),
			null
		);

		wp_enqueue_style(
			'tmds-theme',
			Theme::uri( 'assets/dist/theme.css' ),
			array( 'tmds-fonts' ),
			$this->version( 'assets/dist/theme.css' )
		);

		wp_enqueue_script(
			'tmds-theme',
			Theme::uri( 'assets/js/theme.js' ),
			array(),
			$this->version( 'assets/js/theme.js' ),
			true
		);
	}

	/**
	 * Adiciona preconnect para as fontes do Google.
	 *
	 * @param array  $urls          URLs de recursos.
	 * @param string $relation_type Tipo de relação.
	 * @return array
	 */
	public function resource_hints( array $urls, string $relation_type ): array {
		if ( 'preconnect' === $relation_type ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array(
				'href'        => 'https://fonts.gstatic.com',
				'crossorigin' => 'anonymous',
			);
		}

		return $urls;
	}

	/**
	 * Usa o favicon do tema quando o site ainda não tem um ícone definido.
	 */
	public function favicon(): void {
		if ( has_site_icon() ) {
			return;
		}

		printf(
			'<link rel="icon" type="image/png" href="%s">' . "\n",
			esc_url( Theme::uri( 'assets/img/favicon.png' ) )
		);
	}

	/**
	 * Versão baseada no mtime do arquivo, com fallback para a versão do tema.
	 *
	 * @param string $relative Caminho relativo ao tema.
	 */
	private function version( string $relative ): string {
		$path = Theme::dir( $relative );

		return file_exists( $path ) ? (string) filemtime( $path ) : Theme::version();
	}
}
