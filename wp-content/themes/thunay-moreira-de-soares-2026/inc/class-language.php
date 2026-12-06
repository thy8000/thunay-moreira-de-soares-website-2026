<?php
/**
 * Idiomas, URLs alternativas e seletor.
 *
 * @package Thunay_Portfolio
 */

namespace Thunay\Portfolio;

defined( 'ABSPATH' ) || exit;

final class Language implements Module {
	public const DEFAULT_LANGUAGE = 'pt-BR';

	public const SUPPORTED = array( 'pt-BR', 'en-US' );

	public const SLUGS = array(
		'pt-BR' => 'pt-br',
		'en-US' => 'en-us',
	);

	/**
	 * Registra os hooks do módulo.
	 */
	public function register(): void {
		add_action( 'template_redirect', array( $this, 'redirect_root' ) );
		add_filter( 'language_attributes', array( $this, 'language_attributes' ), 10, 1 );
		add_action( 'wp_head', array( $this, 'hreflang' ) );
	}

	/**
	 * Idioma da página atual.
	 */
	public static function current(): string {
		if ( is_admin() ) {
			return self::DEFAULT_LANGUAGE;
		}

		$post_id = (int) get_queried_object_id();

		if ( $post_id ) {
			return self::of_page( $post_id );
		}

		return self::DEFAULT_LANGUAGE;
	}

	/**
	 * Idioma de uma página específica.
	 *
	 * @param int $post_id ID da página.
	 */
	public static function of_page( int $post_id ): string {
		$value = Content::field( 'page_language', '', $post_id );

		if ( is_string( $value ) && in_array( $value, self::SUPPORTED, true ) ) {
			return $value;
		}

		$slug = (string) get_post_field( 'post_name', $post_id );

		if ( 'en-us' === $slug || 'en' === $slug ) {
			return 'en-US';
		}

		return self::DEFAULT_LANGUAGE;
	}

	/**
	 * URL da página traduzida configurada no ACF.
	 */
	public static function translation_url(): string {
		$post_id = (int) get_queried_object_id();

		if ( ! $post_id ) {
			return '';
		}

		$translation    = Content::field( 'translation_page', null, $post_id );
		$translation_id = 0;

		if ( is_object( $translation ) && isset( $translation->ID ) ) {
			$translation_id = (int) $translation->ID;
		} elseif ( is_numeric( $translation ) ) {
			$translation_id = (int) $translation;
		}

		return $translation_id ? (string) get_permalink( $translation_id ) : '';
	}

	/**
	 * URL de uma página pelo idioma (fallback pelo slug).
	 */
	public static function page_url( string $language ): string {
		if ( ! isset( self::SLUGS[ $language ] ) ) {
			return '';
		}

		$page = get_page_by_path( self::SLUGS[ $language ] );

		return $page ? (string) get_permalink( $page ) : '';
	}

	/**
	 * Itens do seletor de idioma.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function switcher(): array {
		$current = self::current();
		$items   = array();

		foreach ( self::SUPPORTED as $language ) {
			if ( $language === $current ) {
				$url = (string) get_permalink();

				if ( '' === $url ) {
					$url = self::page_url( $language );
				}
			} else {
				$url = self::translation_url();

				if ( '' === $url ) {
					$url = self::page_url( $language );
				}
			}

			$items[] = array(
				'language' => $language,
				'label'    => 'pt-BR' === $language ? 'PT' : 'EN',
				'name'     => 'pt-BR' === $language ? 'Português' : 'English',
				'url'      => $url,
				'active'   => $language === $current,
			);
		}

		return $items;
	}

	/**
	 * URLs para as tags hreflang.
	 *
	 * @return array<string, string>
	 */
	public static function alternates(): array {
		$current = self::current();
		$urls    = array();

		foreach ( self::SUPPORTED as $language ) {
			$urls[ $language ] = $language === $current ? (string) get_permalink() : self::translation_url();
		}

		foreach ( self::SUPPORTED as $language ) {
			if ( empty( $urls[ $language ] ) ) {
				$urls[ $language ] = self::page_url( $language );
			}
		}

		return array_filter( $urls );
	}

	/**
	 * Redireciona a raiz para a home no idioma padrão.
	 */
	public function redirect_root(): void {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
			return;
		}

		if ( is_search() || is_404() || is_feed() || is_embed() ) {
			return;
		}

		if ( is_singular() && ! is_front_page() ) {
			return;
		}

		$request_uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
		$request_path = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
		$home_path    = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );

		if ( untrailingslashit( $request_path ) !== untrailingslashit( $home_path ) ) {
			return;
		}

		$url = self::page_url( self::DEFAULT_LANGUAGE );

		// Evita loop quando a página padrão é a própria front page.
		if ( '' === $url || untrailingslashit( $url ) === untrailingslashit( home_url( '/' ) ) ) {
			return;
		}

		wp_safe_redirect( $url, 302 );
		exit;
	}

	/**
	 * Ajusta o atributo lang do HTML nas páginas do portfólio.
	 *
	 * @param string $output Atributos atuais.
	 */
	public function language_attributes( string $output ): string {
		if ( ! is_page() || ! is_page_template( 'page-templates/home.php' ) ) {
			return $output;
		}

		return 'lang="' . esc_attr( self::current() ) . '"';
	}

	/**
	 * Imprime as tags hreflang nas páginas do portfólio.
	 */
	public function hreflang(): void {
		if ( ! is_page() || ! is_page_template( 'page-templates/home.php' ) ) {
			return;
		}

		$urls = self::alternates();

		if ( empty( $urls['pt-BR'] ) || empty( $urls['en-US'] ) ) {
			return;
		}

		foreach ( $urls as $language => $url ) {
			printf(
				'<link rel="alternate" hreflang="%s" href="%s">' . "\n",
				esc_attr( $language ),
				esc_url( $url )
			);
		}

		printf(
			'<link rel="alternate" hreflang="x-default" href="%s">' . "\n",
			esc_url( $urls['pt-BR'] )
		);
	}
}
