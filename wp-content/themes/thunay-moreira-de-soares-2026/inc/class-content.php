<?php
/**
 * Leitura de conteúdo com fallback seguro.
 *
 * @package Thunay_Portfolio
 */

namespace Thunay\Portfolio;

defined( 'ABSPATH' ) || exit;

final class Content {
	/**
	 * Lê um campo do ACF com fallback quando o plugin está inativo.
	 *
	 * @param string     $selector Nome do campo.
	 * @param mixed      $default  Valor padrão.
	 * @param int|string $post_id  ID do post (opcional).
	 * @return mixed
	 */
	public static function field( string $selector, $default = '', $post_id = null ) {
		if ( ! function_exists( 'get_field' ) ) {
			return $default;
		}

		$value = get_field( $selector, $post_id );

		if ( null === $value || false === $value || '' === $value || array() === $value ) {
			return $default;
		}

		return $value;
	}

	/**
	 * Retorna um campo de texto com o token {ano} convertido para o ano atual.
	 */
	public static function text( string $selector, string $default = '' ): string {
		$value = self::field( $selector, $default );

		if ( ! is_scalar( $value ) ) {
			return '';
		}

		return str_replace(
			array( '{ano}', '{year}' ),
			wp_date( 'Y' ),
			(string) $value
		);
	}

	/**
	 * Retorna um parágrafo já escapado, preservando quebras de linha.
	 */
	public static function paragraph( string $selector, string $default = '' ): string {
		return nl2br( esc_html( self::text( $selector, $default ) ) );
	}

	/**
	 * E-mail de contato validado.
	 */
	public static function email( string $default = 'contato@seunome.dev' ): string {
		$email = self::field( 'contact_email', $default );
		$email = is_string( $email ) ? sanitize_email( $email ) : '';

		return is_email( $email ) ? $email : $default;
	}

	/**
	 * Quebra um rótulo de duas palavras em duas linhas, como no protótipo.
	 */
	public static function two_lines( string $text ): string {
		$words = preg_split( '/\s+/', trim( $text ) );

		if ( is_array( $words ) && 2 === count( $words ) ) {
			return esc_html( $words[0] ) . '<br>' . esc_html( $words[1] );
		}

		return esc_html( $text );
	}

	/**
	 * Formata um número com dois dígitos (1 -> "01").
	 */
	public static function pad( int $number ): string {
		return str_pad( (string) absint( $number ), 2, '0', STR_PAD_LEFT );
	}

	/**
	 * Extrai a URL de um campo de imagem do ACF (array, ID ou string).
	 *
	 * @param mixed  $image Imagem.
	 * @param string $size  Tamanho.
	 */
	public static function image_url( $image, string $size = 'large' ): string {
		if ( empty( $image ) ) {
			return '';
		}

		if ( is_array( $image ) ) {
			if ( ! empty( $image['url'] ) ) {
				return (string) $image['url'];
			}

			if ( ! empty( $image['ID'] ) ) {
				return (string) wp_get_attachment_image_url( (int) $image['ID'], $size );
			}
		}

		if ( is_numeric( $image ) ) {
			return (string) wp_get_attachment_image_url( (int) $image, $size );
		}

		if ( is_string( $image ) ) {
			return $image;
		}

		return '';
	}

	/**
	 * Extrai o texto alternativo de um campo de imagem do ACF.
	 *
	 * @param mixed  $image    Imagem.
	 * @param string $fallback Texto padrão.
	 */
	public static function image_alt( $image, string $fallback = '' ): string {
		if ( is_array( $image ) && ! empty( $image['alt'] ) ) {
			return (string) $image['alt'];
		}

		return $fallback;
	}

	/**
	 * Lista de projetos do carrossel.
	 *
	 * @return array
	 */
	public static function projects(): array {
		$rows = self::field( 'projects', array() );

		if ( ! is_array( $rows ) || empty( $rows ) ) {
			$rows = Defaults::projects();
		}

		$projects = array();
		$visuals  = array( 'dashboard', 'store', 'analytics' );

		foreach ( array_values( $rows ) as $index => $row ) {
			$tags = array();

			if ( ! empty( $row['tags'] ) && is_array( $row['tags'] ) ) {
				foreach ( $row['tags'] as $tag ) {
					$label = is_array( $tag ) ? ( $tag['name'] ?? '' ) : $tag;

					if ( '' !== trim( (string) $label ) ) {
						$tags[] = (string) $label;
					}
				}
			}

			$visual = isset( $row['visual'] ) ? (string) $row['visual'] : 'dashboard';

			$projects[] = array(
				'number'      => ! empty( $row['number'] ) ? (string) $row['number'] : self::pad( $index + 1 ),
				'title'       => isset( $row['title'] ) ? (string) $row['title'] : '',
				'description' => isset( $row['description'] ) ? (string) $row['description'] : '',
				'tags'        => $tags,
				'link_url'    => isset( $row['link_url'] ) ? (string) $row['link_url'] : '',
				'link_label'  => isset( $row['link_label'] ) ? (string) $row['link_label'] : '',
				'visual'      => in_array( $visual, $visuals, true ) ? $visual : 'dashboard',
				'image'       => $row['image'] ?? null,
			);
		}

		return $projects;
	}

	/**
	 * Lista de itens da stack.
	 *
	 * @return array
	 */
	public static function stack(): array {
		$rows = self::field( 'stack_items', array() );

		if ( ! is_array( $rows ) || empty( $rows ) ) {
			$rows = Defaults::stack();
		}

		$items = array();

		foreach ( $rows as $row ) {
			$items[] = array(
				'title'       => isset( $row['title'] ) ? (string) $row['title'] : '',
				'description' => isset( $row['description'] ) ? (string) $row['description'] : '',
			);
		}

		return $items;
	}

	/**
	 * Números de destaque da seção "Sobre".
	 *
	 * @return array
	 */
	public static function stats(): array {
		$rows = self::field( 'about_stats', array() );

		if ( ! is_array( $rows ) || empty( $rows ) ) {
			$rows = Defaults::stats();
		}

		$stats = array();

		foreach ( $rows as $row ) {
			$stats[] = array(
				'value' => isset( $row['value'] ) ? (string) $row['value'] : '',
				'label' => isset( $row['label'] ) ? (string) $row['label'] : '',
			);
		}

		return $stats;
	}

	/**
	 * Redes sociais do rodapé.
	 *
	 * @return array
	 */
	public static function socials(): array {
		$rows = self::field( 'social_links', array() );

		if ( ! is_array( $rows ) || empty( $rows ) ) {
			$rows = Defaults::socials();
		}

		$socials = array();

		foreach ( $rows as $row ) {
			$network = isset( $row['network'] ) ? (string) $row['network'] : '';
			$url     = isset( $row['url'] ) ? trim( (string) $row['url'] ) : '';

			if ( '' === $network || '' === $url ) {
				continue;
			}

			$socials[] = array(
				'network' => $network,
				'url'     => $url,
			);
		}

		return $socials;
	}

	/**
	 * Redes sociais disponíveis.
	 *
	 * @return array
	 */
	public static function social_networks(): array {
		return array(
			'github'    => 'GitHub',
			'linkedin'  => 'LinkedIn',
			'instagram' => 'Instagram',
			'x'         => 'X (Twitter)',
			'youtube'   => 'YouTube',
			'dribbble'  => 'Dribbble',
			'whatsapp'  => 'WhatsApp',
			'email'     => 'E-mail',
			'cv'        => 'CV',
			'site'      => 'Site',
		);
	}

	/**
	 * Rótulo acessível de uma rede social.
	 */
	public static function social_label( string $network ): string {
		$networks = self::social_networks();

		return isset( $networks[ $network ] ) ? $networks[ $network ] : ucfirst( $network );
	}

	/**
	 * Monta o href de uma rede social.
	 */
	public static function social_href( string $network, string $url ): string {
		$url = trim( $url );

		if ( '' === $url ) {
			return '';
		}

		if ( 'email' === $network && 0 !== strpos( $url, 'mailto:' ) ) {
			$url = is_email( $url ) ? 'mailto:' . $url : $url;
		}

		return $url;
	}
}
