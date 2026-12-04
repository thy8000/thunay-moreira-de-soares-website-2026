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

defined( 'ABSPATH' ) || exit;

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
function tmds_acf_field( $type, $key, $label, $args = array(), $name = null ) {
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
function tmds_acf_tab( $key, $label ) {
	return array(
		'key'       => 'field_tmds_tab_' . $key,
		'label'     => $label,
		'type'      => 'tab',
		'placement' => 'top',
	);
}

/**
 * Registra o grupo de campos da página inicial.
 */
function tmds_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_tmds_home',
			'title'                 => __( 'Conteúdo — Página Inicial', 'thunay-portfolio' ),
			'description'           => __( 'Todos os textos do site. Deixe um campo vazio para usar o conteúdo padrão do tema.', 'thunay-portfolio' ),
			'fields'                => array(

				/* ------------------------------------------------------------
				 * Geral
				 * ---------------------------------------------------------- */
				tmds_acf_tab( 'general', __( 'Geral', 'thunay-portfolio' ) ),
				tmds_acf_field(
					'text',
					'brand_name',
					__( 'Nome no logo', 'thunay-portfolio' ),
					array(
						'default_value' => 'SEU NOME',
						'instructions'  => __( 'Aparece no cabeçalho e no rodapé, seguido do ponto verde.', 'thunay-portfolio' ),
					)
				),
				tmds_acf_field(
					'email',
					'contact_email',
					__( 'E-mail de contato', 'thunay-portfolio' ),
					array(
						'default_value' => 'contato@seunome.dev',
						'instructions'  => __( 'Usado no botão "Vamos conversar" e no botão da seção de contato.', 'thunay-portfolio' ),
					)
				),
				tmds_acf_field(
					'text',
					'header_cta_label',
					__( 'Rótulo do botão do cabeçalho', 'thunay-portfolio' ),
					array( 'default_value' => 'Vamos conversar' )
				),
				tmds_acf_field(
					'text',
					'nav_about_label',
					__( 'Menu: Sobre', 'thunay-portfolio' ),
					array( 'default_value' => 'Sobre' )
				),
				tmds_acf_field(
					'text',
					'nav_projects_label',
					__( 'Menu: Projetos', 'thunay-portfolio' ),
					array( 'default_value' => 'Projetos' )
				),
				tmds_acf_field(
					'text',
					'nav_stack_label',
					__( 'Menu: Stack', 'thunay-portfolio' ),
					array( 'default_value' => 'Stack' )
				),
				tmds_acf_field(
					'text',
					'nav_contact_label',
					__( 'Menu: Contato', 'thunay-portfolio' ),
					array( 'default_value' => 'Contato' )
				),

				/* ------------------------------------------------------------
				 * Hero
				 * ---------------------------------------------------------- */
				tmds_acf_tab( 'hero', __( 'Hero', 'thunay-portfolio' ) ),
				tmds_acf_field(
					'text',
					'hero_badge',
					__( 'Selo de disponibilidade', 'thunay-portfolio' ),
					array( 'default_value' => 'Disponível para novos projetos' )
				),
				tmds_acf_field(
					'text',
					'hero_title_1',
					__( 'Título — linha 1', 'thunay-portfolio' ),
					array( 'default_value' => 'Desenvolvo ideias' )
				),
				tmds_acf_field(
					'text',
					'hero_title_2',
					__( 'Título — linha 2 (contorno)', 'thunay-portfolio' ),
					array(
						'default_value' => 'em experiências',
						'instructions'  => __( 'Esta linha é exibida apenas com contorno.', 'thunay-portfolio' ),
					)
				),
				tmds_acf_field(
					'text',
					'hero_title_3',
					__( 'Título — linha 3 (verde)', 'thunay-portfolio' ),
					array( 'default_value' => 'digitais.' )
				),
				tmds_acf_field(
					'textarea',
					'hero_text',
					__( 'Parágrafo do hero', 'thunay-portfolio' ),
					array(
						'default_value' => 'Sou Desenvolvedor Web focado em criar produtos digitais que unem código limpo, interfaces marcantes e resultados reais.',
						'rows'          => 3,
						'new_lines'     => 'br',
					)
				),
				tmds_acf_field(
					'text',
					'hero_cta_label',
					__( 'Rótulo do botão redondo', 'thunay-portfolio' ),
					array(
						'default_value' => 'Ver projetos',
						'instructions'  => __( 'Com duas palavras, cada uma aparece em uma linha, como no layout original.', 'thunay-portfolio' ),
					)
				),
				tmds_acf_field(
					'text',
					'hero_scroll_label',
					__( 'Texto "role para explorar"', 'thunay-portfolio' ),
					array( 'default_value' => 'Role para explorar' )
				),
				tmds_acf_field(
					'text',
					'hero_counter',
					__( 'Contador do hero', 'thunay-portfolio' ),
					array(
						'default_value' => '01 — 04',
						'instructions'  => __( 'Texto livre no canto inferior do hero. Ex.: 01 — 04.', 'thunay-portfolio' ),
					)
				),

				/* ------------------------------------------------------------
				 * Sobre
				 * ---------------------------------------------------------- */
				tmds_acf_tab( 'about', __( 'Sobre', 'thunay-portfolio' ) ),
				tmds_acf_field(
					'text',
					'about_label',
					__( 'Rótulo da seção', 'thunay-portfolio' ),
					array( 'default_value' => '01 / Sobre mim' )
				),
				tmds_acf_field(
					'text',
					'about_heading',
					__( 'Título — parte 1', 'thunay-portfolio' ),
					array( 'default_value' => 'Transformo problemas complexos em soluções' )
				),
				tmds_acf_field(
					'text',
					'about_heading_accent',
					__( 'Título — parte destacada', 'thunay-portfolio' ),
					array( 'default_value' => 'simples, bonitas e eficientes.' )
				),
				tmds_acf_field(
					'textarea',
					'about_paragraph_1',
					__( 'Parágrafo 1', 'thunay-portfolio' ),
					array(
						'default_value' => 'Minha abordagem combina pensamento estratégico, atenção aos detalhes e domínio técnico para construir experiências que as pessoas gostam de usar.',
						'rows'          => 3,
					)
				),
				tmds_acf_field(
					'textarea',
					'about_paragraph_2',
					__( 'Parágrafo 2', 'thunay-portfolio' ),
					array(
						'default_value' => 'Do conceito ao deploy, trabalho próximo de pessoas e negócios para entregar produtos digitais sólidos, acessíveis e preparados para crescer.',
						'rows'          => 3,
					)
				),
				tmds_acf_field(
					'repeater',
					'about_stats',
					__( 'Números de destaque', 'thunay-portfolio' ),
					array(
						'instructions'  => __( 'Ex.: "4+" e "Anos de experiência".', 'thunay-portfolio' ),
						'layout'        => 'table',
						'button_label'  => __( 'Adicionar número', 'thunay-portfolio' ),
						'sub_fields'    => array(
							tmds_acf_field(
								'text',
								'about_stats_value',
								__( 'Valor', 'thunay-portfolio' ),
								array( 'wrapper' => array( 'width' => '30' ) ),
								'value'
							),
							tmds_acf_field(
								'text',
								'about_stats_label',
								__( 'Legenda', 'thunay-portfolio' ),
								array( 'wrapper' => array( 'width' => '70' ) ),
								'label'
							),
						),
					)
				),

				/* ------------------------------------------------------------
				 * Projetos
				 * ---------------------------------------------------------- */
				tmds_acf_tab( 'projects', __( 'Projetos', 'thunay-portfolio' ) ),
				tmds_acf_field(
					'text',
					'projects_label',
					__( 'Rótulo da seção', 'thunay-portfolio' ),
					array( 'default_value' => '02 / Projetos selecionados' )
				),
				tmds_acf_field(
					'text',
					'projects_heading',
					__( 'Título — parte 1', 'thunay-portfolio' ),
					array( 'default_value' => 'Trabalhos em' )
				),
				tmds_acf_field(
					'text',
					'projects_heading_accent',
					__( 'Título — parte destacada', 'thunay-portfolio' ),
					array( 'default_value' => 'destaque.' )
				),
				tmds_acf_field(
					'textarea',
					'projects_description',
					__( 'Descrição da seção', 'thunay-portfolio' ),
					array(
						'default_value' => 'Uma seleção de produtos onde estratégia, design e tecnologia trabalham juntos.',
						'rows'          => 2,
					)
				),
				tmds_acf_field(
					'text',
					'projects_detail_label',
					__( 'Rótulo do link de cada projeto', 'thunay-portfolio' ),
					array(
						'default_value' => 'Ver detalhes',
						'instructions'  => __( 'Pode ser sobrescrito em cada projeto.', 'thunay-portfolio' ),
					)
				),
				tmds_acf_field(
					'repeater',
					'projects',
					__( 'Slides de projetos', 'thunay-portfolio' ),
					array(
						'instructions' => __( 'Cada linha vira um slide do carrossel. A ordem aqui é a ordem exibida no site.', 'thunay-portfolio' ),
						'layout'       => 'block',
						'button_label' => __( 'Adicionar projeto', 'thunay-portfolio' ),
						'sub_fields'   => array(
							tmds_acf_field(
								'text',
								'projects_number',
								__( 'Número', 'thunay-portfolio' ),
								array(
									'wrapper'       => array( 'width' => '15' ),
									'default_value' => '01',
								),
								'number'
							),
							tmds_acf_field(
								'text',
								'projects_title',
								__( 'Título', 'thunay-portfolio' ),
								array( 'wrapper' => array( 'width' => '45' ) ),
								'title'
							),
							tmds_acf_field(
								'select',
								'projects_visual',
								__( 'Mockup exibido', 'thunay-portfolio' ),
								array(
									'wrapper'       => array( 'width' => '40' ),
									'choices'       => array(
										'dashboard' => __( 'Dashboard verde (Finflow)', 'thunay-portfolio' ),
										'store'     => __( 'Loja clara (Mori)', 'thunay-portfolio' ),
										'analytics' => __( 'Analytics escuro (Pulse)', 'thunay-portfolio' ),
									),
									'default_value' => 'dashboard',
									'return_format' => 'value',
									'ui'            => 1,
								),
								'visual'
							),
							tmds_acf_field(
								'textarea',
								'project_description',
								__( 'Descrição', 'thunay-portfolio' ),
								array(
									'rows'      => 3,
									'new_lines' => 'br',
								),
								'description'
							),
							tmds_acf_field(
								'image',
								'projects_image',
								__( 'Imagem do projeto (opcional)', 'thunay-portfolio' ),
								array(
									'instructions'  => __( 'Se preenchida, substitui o mockup ilustrado.', 'thunay-portfolio' ),
									'return_format' => 'array',
									'preview_size'  => 'medium',
									'library'       => 'all',
									'mime_types'    => 'jpg,jpeg,png,webp,avif',
								),
								'image'
							),
							tmds_acf_field(
								'repeater',
								'projects_tags',
								__( 'Tags', 'thunay-portfolio' ),
								array(
									'layout'       => 'table',
									'button_label' => __( 'Adicionar tag', 'thunay-portfolio' ),
									'sub_fields'   => array(
										tmds_acf_field(
											'text',
											'projects_tags_name',
											__( 'Tag', 'thunay-portfolio' ),
											array(),
											'name'
										),
									),
								),
								'tags'
							),
							tmds_acf_field(
								'text',
								'projects_link_url',
								__( 'Link do projeto', 'thunay-portfolio' ),
								array(
									'wrapper'      => array( 'width' => '50' ),
									'instructions' => __( 'Aceita URL completa ou âncora, como #contato.', 'thunay-portfolio' ),
								),
								'link_url'
							),
							tmds_acf_field(
								'text',
								'projects_link_label',
								__( 'Rótulo do link (opcional)', 'thunay-portfolio' ),
								array( 'wrapper' => array( 'width' => '50' ) ),
								'link_label'
							),
						),
					)
				),

				/* ------------------------------------------------------------
				 * Stack
				 * ---------------------------------------------------------- */
				tmds_acf_tab( 'stack', __( 'Stack', 'thunay-portfolio' ) ),
				tmds_acf_field(
					'text',
					'stack_label',
					__( 'Rótulo da seção', 'thunay-portfolio' ),
					array( 'default_value' => '03 / O que eu faço' )
				),
				tmds_acf_field(
					'text',
					'stack_heading',
					__( 'Título — parte 1', 'thunay-portfolio' ),
					array( 'default_value' => 'Stack &' )
				),
				tmds_acf_field(
					'text',
					'stack_heading_accent',
					__( 'Título — parte destacada', 'thunay-portfolio' ),
					array( 'default_value' => 'expertise.' )
				),
				tmds_acf_field(
					'repeater',
					'stack_items',
					__( 'Itens da stack', 'thunay-portfolio' ),
					array(
						'layout'       => 'table',
						'button_label' => __( 'Adicionar item', 'thunay-portfolio' ),
						'sub_fields'   => array(
							tmds_acf_field(
								'text',
								'stack_items_title',
								__( 'Nome', 'thunay-portfolio' ),
								array( 'wrapper' => array( 'width' => '35' ) ),
								'title'
							),
							tmds_acf_field(
								'text',
								'stack_items_description',
								__( 'Descrição', 'thunay-portfolio' ),
								array( 'wrapper' => array( 'width' => '65' ) ),
								'description'
							),
						),
					)
				),

				/* ------------------------------------------------------------
				 * Contato
				 * ---------------------------------------------------------- */
				tmds_acf_tab( 'contact', __( 'Contato', 'thunay-portfolio' ) ),
				tmds_acf_field(
					'text',
					'contact_label',
					__( 'Rótulo da seção', 'thunay-portfolio' ),
					array( 'default_value' => '04 / Contato' )
				),
				tmds_acf_field(
					'text',
					'contact_heading',
					__( 'Título — parte 1', 'thunay-portfolio' ),
					array( 'default_value' => 'Tem uma ideia?' )
				),
				tmds_acf_field(
					'text',
					'contact_heading_accent',
					__( 'Título — parte destacada', 'thunay-portfolio' ),
					array( 'default_value' => 'Vamos criar juntos.' )
				),
				tmds_acf_field(
					'textarea',
					'contact_text',
					__( 'Parágrafo', 'thunay-portfolio' ),
					array(
						'default_value' => 'Estou sempre aberto a novos projetos, colaborações e boas conversas sobre tecnologia e produto.',
						'rows'          => 3,
					)
				),
				tmds_acf_field(
					'text',
					'contact_cta_label',
					__( 'Rótulo do botão', 'thunay-portfolio' ),
					array( 'default_value' => 'Enviar uma mensagem' )
				),

				/* ------------------------------------------------------------
				 * Rodapé
				 * ---------------------------------------------------------- */
				tmds_acf_tab( 'footer', __( 'Rodapé', 'thunay-portfolio' ) ),
				tmds_acf_field(
					'textarea',
					'footer_text',
					__( 'Texto do rodapé', 'thunay-portfolio' ),
					array(
						'default_value' => 'Desenvolvido com cuidado e código — {ano}',
						'instructions'  => __( 'Use {ano} para inserir o ano atual automaticamente.', 'thunay-portfolio' ),
						'rows'          => 2,
					)
				),
				tmds_acf_field(
					'repeater',
					'social_links',
					__( 'Redes sociais', 'thunay-portfolio' ),
					array(
						'layout'       => 'table',
						'button_label' => __( 'Adicionar rede social', 'thunay-portfolio' ),
						'sub_fields'   => array(
							tmds_acf_field(
								'select',
								'social_links_network',
								__( 'Rede', 'thunay-portfolio' ),
								array(
									'wrapper'       => array( 'width' => '35' ),
									'choices'       => tmds_social_networks(),
									'default_value' => 'github',
									'return_format' => 'value',
								),
								'network'
							),
							tmds_acf_field(
								'text',
								'social_links_url',
								__( 'URL', 'thunay-portfolio' ),
								array(
									'wrapper'      => array( 'width' => '65' ),
									'instructions' => __( 'Para e-mail, informe apenas o endereço.', 'thunay-portfolio' ),
								),
								'url'
							),
						),
					)
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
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
			'description'           => '',
			'show_in_rest'          => 0,
		)
	);
}
add_action( 'acf/init', 'tmds_register_acf_fields' );
