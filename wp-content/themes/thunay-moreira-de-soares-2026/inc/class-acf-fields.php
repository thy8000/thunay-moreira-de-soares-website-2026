<?php
/**
 * Campos do ACF.
 *
 * Os grupos são registrados em código para ficarem versionados no Git.
 * Nenhum export/import é necessário: ao ativar o ACF, os campos já aparecem
 * na página definida como inicial em "Configurações > Leitura".
 *
 * @package Thunay_Portfolio
 */

namespace Thunay\Portfolio;

defined( 'ABSPATH' ) || exit;

final class AcfFields implements Module {
	private const GROUP_KEY = 'group_tmds_home';

	/**
	 * Registra os hooks do módulo.
	 */
	public function register(): void {
		add_action( 'acf/init', array( $this, 'register_group' ) );
	}

	/**
	 * Registra o grupo de campos da página inicial.
	 */
	public function register_group(): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'                   => self::GROUP_KEY,
				'title'                 => __( 'Conteúdo — Página Inicial', 'thunay-moreira-de-soares-2026' ),
				'description'           => __( 'Todos os textos do site. Deixe um campo vazio para usar o conteúdo padrão do tema.', 'thunay-moreira-de-soares-2026' ),
				'fields'                => array_merge(
					$this->general_fields(),
					$this->language_fields(),
					$this->hero_fields(),
					$this->about_fields(),
					$this->projects_fields(),
					$this->stack_fields(),
					$this->contact_fields(),
					$this->footer_fields()
				),
				'location'              => array(
					array(
						array(
							'param'    => 'page_template',
							'operator' => '==',
							'value'    => 'page-templates/home.php',
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen'        => '',
				'active'                => true,
				'show_in_rest'          => 0,
			)
		);
	}

	/**
	 * Aba "Geral".
	 *
	 * @return array
	 */
	private function general_fields(): array {
		return array(
			self::tab( 'general', __( 'Geral', 'thunay-moreira-de-soares-2026' ) ),
			self::field(
				'text',
				'brand_name',
				__( 'Nome no logo', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'SEU NOME',
					'instructions'  => __( 'Aparece no cabeçalho e no rodapé, seguido do ponto verde.', 'thunay-moreira-de-soares-2026' ),
				)
			),
			self::field(
				'email',
				'contact_email',
				__( 'E-mail de contato', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'contato@seunome.dev',
					'instructions'  => __( 'Usado no botão "Vamos conversar" e no botão da seção de contato.', 'thunay-moreira-de-soares-2026' ),
				)
			),
			self::field(
				'text',
				'header_cta_label',
				__( 'Rótulo do botão do cabeçalho', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Vamos conversar' )
			),
			self::field(
				'text',
				'nav_about_label',
				__( 'Menu: Sobre', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Sobre' )
			),
			self::field(
				'text',
				'nav_projects_label',
				__( 'Menu: Projetos', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Projetos' )
			),
			self::field(
				'text',
				'nav_stack_label',
				__( 'Menu: Stack', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Stack' )
			),
			self::field(
				'text',
				'nav_contact_label',
				__( 'Menu: Contato', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Contato' )
			),
		);
	}

	/**
	 * Aba "Idioma".
	 *
	 * @return array
	 */
	private function language_fields(): array {
		return array(
			self::tab( 'language', __( 'Idioma', 'thunay-moreira-de-soares-2026' ) ),
			self::field(
				'select',
				'page_language',
				__( 'Idioma da página', 'thunay-moreira-de-soares-2026' ),
				array(
					'choices'       => array(
						'pt-BR' => __( 'Português (Brasil)', 'thunay-moreira-de-soares-2026' ),
						'en-US' => __( 'English (US)', 'thunay-moreira-de-soares-2026' ),
					),
					'allow_null'    => 1,
					'return_format' => 'value',
					'instructions'  => __( 'Se ficar vazio, o idioma é inferido pelo slug da página (pt-br ou en-us).', 'thunay-moreira-de-soares-2026' ),
				)
			),
			self::field(
				'post_object',
				'translation_page',
				__( 'Página na outra língua', 'thunay-moreira-de-soares-2026' ),
				array(
					'post_type'     => array( 'page' ),
					'allow_null'    => 1,
					'return_format' => 'object',
					'ui'            => 1,
					'instructions'  => __( 'Usada no seletor PT/EN e nas tags hreflang.', 'thunay-moreira-de-soares-2026' ),
				)
			),
		);
	}

	/**
	 * Aba "Hero".
	 *
	 * @return array
	 */
	private function hero_fields(): array {
		return array(
			self::tab( 'hero', __( 'Hero', 'thunay-moreira-de-soares-2026' ) ),
			self::field(
				'text',
				'hero_badge',
				__( 'Selo de disponibilidade', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Disponível para novos projetos' )
			),
			self::field(
				'text',
				'hero_title_1',
				__( 'Título — linha 1', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Desenvolvo ideias' )
			),
			self::field(
				'text',
				'hero_title_2',
				__( 'Título — linha 2 (contorno)', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'em experiências',
					'instructions'  => __( 'Esta linha é exibida apenas com contorno.', 'thunay-moreira-de-soares-2026' ),
				)
			),
			self::field(
				'text',
				'hero_title_3',
				__( 'Título — linha 3 (verde)', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'digitais.' )
			),
			self::field(
				'textarea',
				'hero_text',
				__( 'Parágrafo do hero', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'Sou Desenvolvedor Web focado em criar produtos digitais que unem código limpo, interfaces marcantes e resultados reais.',
					'rows'          => 3,
					'new_lines'     => 'br',
				)
			),
			self::field(
				'text',
				'hero_cta_label',
				__( 'Rótulo do botão redondo', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'Ver projetos',
					'instructions'  => __( 'Com duas palavras, cada uma aparece em uma linha, como no layout original.', 'thunay-moreira-de-soares-2026' ),
				)
			),
			self::field(
				'text',
				'hero_scroll_label',
				__( 'Texto "role para explorar"', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Role para explorar' )
			),
			self::field(
				'text',
				'hero_counter',
				__( 'Contador do hero', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => '01 — 04',
					'instructions'  => __( 'Texto livre no canto inferior do hero. Ex.: 01 — 04.', 'thunay-moreira-de-soares-2026' ),
				)
			),
		);
	}

	/**
	 * Aba "Sobre".
	 *
	 * @return array
	 */
	private function about_fields(): array {
		return array(
			self::tab( 'about', __( 'Sobre', 'thunay-moreira-de-soares-2026' ) ),
			self::field(
				'text',
				'about_label',
				__( 'Rótulo da seção', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => '01 / Sobre mim' )
			),
			self::field(
				'text',
				'about_heading',
				__( 'Título — parte 1', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Transformo problemas complexos em soluções' )
			),
			self::field(
				'text',
				'about_heading_accent',
				__( 'Título — parte destacada', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'simples, bonitas e eficientes.' )
			),
			self::field(
				'textarea',
				'about_paragraph_1',
				__( 'Parágrafo 1', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'Minha abordagem combina pensamento estratégico, atenção aos detalhes e domínio técnico para construir experiências que as pessoas gostam de usar.',
					'rows'          => 3,
				)
			),
			self::field(
				'textarea',
				'about_paragraph_2',
				__( 'Parágrafo 2', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'Do conceito ao deploy, trabalho próximo de pessoas e negócios para entregar produtos digitais sólidos, acessíveis e preparados para crescer.',
					'rows'          => 3,
				)
			),
			self::field(
				'repeater',
				'about_stats',
				__( 'Números de destaque', 'thunay-moreira-de-soares-2026' ),
				array(
					'instructions' => __( 'Ex.: "4+" e "Anos de experiência".', 'thunay-moreira-de-soares-2026' ),
					'layout'       => 'table',
					'button_label' => __( 'Adicionar número', 'thunay-moreira-de-soares-2026' ),
					'sub_fields'   => array(
						self::field(
							'text',
							'about_stats_value',
							__( 'Valor', 'thunay-moreira-de-soares-2026' ),
							array( 'wrapper' => array( 'width' => '30' ) ),
							'value'
						),
						self::field(
							'text',
							'about_stats_label',
							__( 'Legenda', 'thunay-moreira-de-soares-2026' ),
							array( 'wrapper' => array( 'width' => '70' ) ),
							'label'
						),
					),
				)
			),
		);
	}

	/**
	 * Aba "Projetos".
	 *
	 * @return array
	 */
	private function projects_fields(): array {
		return array(
			self::tab( 'projects', __( 'Projetos', 'thunay-moreira-de-soares-2026' ) ),
			self::field(
				'text',
				'projects_label',
				__( 'Rótulo da seção', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => '02 / Projetos selecionados' )
			),
			self::field(
				'text',
				'projects_heading',
				__( 'Título — parte 1', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Trabalhos em' )
			),
			self::field(
				'text',
				'projects_heading_accent',
				__( 'Título — parte destacada', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'destaque.' )
			),
			self::field(
				'textarea',
				'projects_description',
				__( 'Descrição da seção', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'Uma seleção de produtos onde estratégia, design e tecnologia trabalham juntos.',
					'rows'          => 2,
				)
			),
			self::field(
				'text',
				'projects_detail_label',
				__( 'Rótulo do link de cada projeto', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'Ver detalhes',
					'instructions'  => __( 'Pode ser sobrescrito em cada projeto.', 'thunay-moreira-de-soares-2026' ),
				)
			),
			self::field(
				'repeater',
				'projects',
				__( 'Slides de projetos', 'thunay-moreira-de-soares-2026' ),
				array(
					'instructions' => __( 'Cada linha vira um slide do carrossel. A ordem aqui é a ordem exibida no site.', 'thunay-moreira-de-soares-2026' ),
					'layout'       => 'block',
					'button_label' => __( 'Adicionar projeto', 'thunay-moreira-de-soares-2026' ),
					'sub_fields'   => array(
						self::field(
							'text',
							'projects_number',
							__( 'Número', 'thunay-moreira-de-soares-2026' ),
							array(
								'wrapper'       => array( 'width' => '15' ),
								'default_value' => '01',
							),
							'number'
						),
						self::field(
							'text',
							'projects_title',
							__( 'Título', 'thunay-moreira-de-soares-2026' ),
							array( 'wrapper' => array( 'width' => '45' ) ),
							'title'
						),
						self::field(
							'select',
							'projects_visual',
							__( 'Mockup exibido', 'thunay-moreira-de-soares-2026' ),
							array(
								'wrapper'       => array( 'width' => '40' ),
								'choices'       => array(
									'dashboard' => __( 'Dashboard verde (Finflow)', 'thunay-moreira-de-soares-2026' ),
									'store'     => __( 'Loja clara (Mori)', 'thunay-moreira-de-soares-2026' ),
									'analytics' => __( 'Analytics escuro (Pulse)', 'thunay-moreira-de-soares-2026' ),
								),
								'default_value' => 'dashboard',
								'return_format' => 'value',
								'ui'            => 1,
							),
							'visual'
						),
						self::field(
							'textarea',
							'project_description',
							__( 'Descrição', 'thunay-moreira-de-soares-2026' ),
							array(
								'rows'      => 3,
								'new_lines' => 'br',
							),
							'description'
						),
						self::field(
							'image',
							'projects_image',
							__( 'Imagem do projeto (opcional)', 'thunay-moreira-de-soares-2026' ),
							array(
								'instructions'  => __( 'Se preenchida, substitui o mockup ilustrado.', 'thunay-moreira-de-soares-2026' ),
								'return_format' => 'array',
								'preview_size'  => 'medium',
								'library'       => 'all',
								'mime_types'    => 'jpg,jpeg,png,webp,avif',
							),
							'image'
						),
						self::field(
							'repeater',
							'projects_tags',
							__( 'Tags', 'thunay-moreira-de-soares-2026' ),
							array(
								'layout'       => 'table',
								'button_label' => __( 'Adicionar tag', 'thunay-moreira-de-soares-2026' ),
								'sub_fields'   => array(
									self::field(
										'text',
										'projects_tags_name',
										__( 'Tag', 'thunay-moreira-de-soares-2026' ),
										array(),
										'name'
									),
								),
							),
							'tags'
						),
						self::field(
							'text',
							'projects_link_url',
							__( 'Link do projeto', 'thunay-moreira-de-soares-2026' ),
							array(
								'wrapper'      => array( 'width' => '50' ),
								'instructions' => __( 'Aceita URL completa ou âncora, como #contato.', 'thunay-moreira-de-soares-2026' ),
							),
							'link_url'
						),
						self::field(
							'text',
							'projects_link_label',
							__( 'Rótulo do link (opcional)', 'thunay-moreira-de-soares-2026' ),
							array( 'wrapper' => array( 'width' => '50' ) ),
							'link_label'
						),
					),
				)
			),
		);
	}

	/**
	 * Aba "Stack".
	 *
	 * @return array
	 */
	private function stack_fields(): array {
		return array(
			self::tab( 'stack', __( 'Stack', 'thunay-moreira-de-soares-2026' ) ),
			self::field(
				'text',
				'stack_label',
				__( 'Rótulo da seção', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => '03 / O que eu faço' )
			),
			self::field(
				'text',
				'stack_heading',
				__( 'Título — parte 1', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Stack &' )
			),
			self::field(
				'text',
				'stack_heading_accent',
				__( 'Título — parte destacada', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'expertise.' )
			),
			self::field(
				'repeater',
				'stack_items',
				__( 'Itens da stack', 'thunay-moreira-de-soares-2026' ),
				array(
					'layout'       => 'table',
					'button_label' => __( 'Adicionar item', 'thunay-moreira-de-soares-2026' ),
					'sub_fields'   => array(
						self::field(
							'text',
							'stack_items_title',
							__( 'Nome', 'thunay-moreira-de-soares-2026' ),
							array( 'wrapper' => array( 'width' => '35' ) ),
							'title'
						),
						self::field(
							'text',
							'stack_items_description',
							__( 'Descrição', 'thunay-moreira-de-soares-2026' ),
							array( 'wrapper' => array( 'width' => '65' ) ),
							'description'
						),
					),
				)
			),
		);
	}

	/**
	 * Aba "Contato".
	 *
	 * @return array
	 */
	private function contact_fields(): array {
		return array(
			self::tab( 'contact', __( 'Contato', 'thunay-moreira-de-soares-2026' ) ),
			self::field(
				'text',
				'contact_label',
				__( 'Rótulo da seção', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => '04 / Contato' )
			),
			self::field(
				'text',
				'contact_heading',
				__( 'Título — parte 1', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Tem uma ideia?' )
			),
			self::field(
				'text',
				'contact_heading_accent',
				__( 'Título — parte destacada', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Vamos criar juntos.' )
			),
			self::field(
				'textarea',
				'contact_text',
				__( 'Parágrafo', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'Estou sempre aberto a novos projetos, colaborações e boas conversas sobre tecnologia e produto.',
					'rows'          => 3,
				)
			),
			self::field(
				'text',
				'contact_cta_label',
				__( 'Rótulo do botão', 'thunay-moreira-de-soares-2026' ),
				array( 'default_value' => 'Enviar uma mensagem' )
			),
		);
	}

	/**
	 * Aba "Rodapé".
	 *
	 * @return array
	 */
	private function footer_fields(): array {
		return array(
			self::tab( 'footer', __( 'Rodapé', 'thunay-moreira-de-soares-2026' ) ),
			self::field(
				'textarea',
				'footer_text',
				__( 'Texto do rodapé', 'thunay-moreira-de-soares-2026' ),
				array(
					'default_value' => 'Desenvolvido com cuidado e código — {ano}',
					'instructions'  => __( 'Use {ano} para inserir o ano atual automaticamente.', 'thunay-moreira-de-soares-2026' ),
					'rows'          => 2,
				)
			),
			self::field(
				'repeater',
				'social_links',
				__( 'Redes sociais', 'thunay-moreira-de-soares-2026' ),
				array(
					'layout'       => 'table',
					'button_label' => __( 'Adicionar rede social', 'thunay-moreira-de-soares-2026' ),
					'sub_fields'   => array(
						self::field(
							'select',
							'social_links_network',
							__( 'Rede', 'thunay-moreira-de-soares-2026' ),
							array(
								'wrapper'       => array( 'width' => '35' ),
								'choices'       => Content::social_networks(),
								'default_value' => 'github',
								'return_format' => 'value',
							),
							'network'
						),
						self::field(
							'text',
							'social_links_url',
							__( 'URL', 'thunay-moreira-de-soares-2026' ),
							array(
								'wrapper'      => array( 'width' => '65' ),
								'instructions' => __( 'Para e-mail, informe apenas o endereço.', 'thunay-moreira-de-soares-2026' ),
							),
							'url'
						),
					),
				)
			),
		);
	}

	/**
	 * Atalho para montar um campo do ACF.
	 *
	 * @param string      $type  Tipo do campo.
	 * @param string      $key   Chave/nome do campo.
	 * @param string      $label Rótulo.
	 * @param array       $args  Argumentos extras.
	 * @param string|null $name  Nome diferente da chave (para subcampos).
	 * @return array
	 */
	private static function field( string $type, string $key, string $label, array $args = array(), ?string $name = null ): array {
		return array_merge(
			array(
				'key'   => 'field_tmds_' . $key,
				'name'  => null === $name ? $key : $name,
				'label' => $label,
				'type'  => $type,
			),
			$args
		);
	}

	/**
	 * Aba do ACF.
	 *
	 * @param string $key   Chave.
	 * @param string $label Rótulo.
	 * @return array
	 */
	private static function tab( string $key, string $label ): array {
		return array(
			'key'       => 'field_tmds_tab_' . $key,
			'label'     => $label,
			'type'      => 'tab',
			'placement' => 'top',
		);
	}
}
