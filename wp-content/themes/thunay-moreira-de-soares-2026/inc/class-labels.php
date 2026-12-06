<?php
/**
 * Strings fixas da interface (aria-labels e textos de sistema).
 *
 * @package Thunay_Portfolio
 */

namespace Thunay\Portfolio;

defined( 'ABSPATH' ) || exit;

final class Labels {
	private const STRINGS = array(
		'pt-BR' => array(
			'home'              => 'Ir para o início',
			'main_nav'          => 'Navegação principal',
			'mobile_nav'        => 'Navegação mobile',
			'open_menu'         => 'Abrir menu',
			'close_menu'        => 'Fechar menu',
			'carousel'          => 'carrossel',
			'projects'          => 'Projetos selecionados',
			'select_project'    => 'Selecionar projeto',
			'show_project'      => 'Mostrar projeto %s',
			'project_of'        => 'Projeto %1$d de %2$d: %3$s',
			'prev_project'      => 'Projeto anterior',
			'next_project'      => 'Próximo projeto',
			'language_switcher' => 'Selecionar idioma',
			'not_found'         => 'Nada encontrado',
			'not_found_text'    => 'O conteúdo que você procura não existe ou foi movido.',
		),
		'en-US' => array(
			'home'              => 'Go to home',
			'main_nav'          => 'Main navigation',
			'mobile_nav'        => 'Mobile navigation',
			'open_menu'         => 'Open menu',
			'close_menu'        => 'Close menu',
			'carousel'          => 'carousel',
			'projects'          => 'Selected projects',
			'select_project'    => 'Select project',
			'show_project'      => 'Show project %s',
			'project_of'        => 'Project %1$d of %2$d: %3$s',
			'prev_project'      => 'Previous project',
			'next_project'      => 'Next project',
			'language_switcher' => 'Select language',
			'not_found'         => 'Nothing found',
			'not_found_text'    => 'The content you are looking for does not exist or has been moved.',
		),
	);

	/**
	 * Retorna uma string no idioma da página atual.
	 *
	 * @param string $key  Chave da string.
	 * @param mixed  ...$args Argumentos para sprintf.
	 */
	public static function get( string $key, ...$args ): string {
		$language = Language::current();
		$strings  = self::STRINGS[ $language ] ?? self::STRINGS[ Language::DEFAULT_LANGUAGE ];
		$text     = $strings[ $key ] ?? self::STRINGS[ Language::DEFAULT_LANGUAGE ][ $key ] ?? $key;

		return $args ? vsprintf( $text, $args ) : $text;
	}
}
