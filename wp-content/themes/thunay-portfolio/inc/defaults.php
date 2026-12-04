<?php
/**
 * Conteúdo padrão do tema.
 *
 * Usado quando o ACF está inativo ou quando o campo correspondente está vazio,
 * garantindo que o site fique igual ao protótipo logo após a ativação.
 *
 * @package Thunay_Portfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Projetos padrão.
 *
 * @return array
 */
function tmds_default_projects() {
	return array(
		array(
			'number'      => '01',
			'title'       => 'Finflow',
			'description' => 'Uma plataforma financeira intuitiva para transformar dados complexos em decisões simples.',
			'tags'        => array( 'React', 'TypeScript', 'Node.js' ),
			'link_url'    => '#contato',
			'link_label'  => '',
			'visual'      => 'dashboard',
			'image'       => null,
		),
		array(
			'number'      => '02',
			'title'       => 'Mori',
			'description' => 'E-commerce de mobiliário contemporâneo com foco em uma experiência de compra fluida.',
			'tags'        => array( 'Next.js', 'Prisma', 'Stripe' ),
			'link_url'    => '#contato',
			'link_label'  => '',
			'visual'      => 'store',
			'image'       => null,
		),
		array(
			'number'      => '03',
			'title'       => 'Pulse',
			'description' => 'Painel colaborativo para equipes acompanharem métricas, metas e resultados em tempo real.',
			'tags'        => array( 'React', 'WebSockets', 'PostgreSQL' ),
			'link_url'    => '#contato',
			'link_label'  => '',
			'visual'      => 'analytics',
			'image'       => null,
		),
	);
}

/**
 * Stack padrão.
 *
 * @return array
 */
function tmds_default_stack() {
	return array(
		array(
			'title'       => 'React / Next.js',
			'description' => 'Interfaces rápidas e escaláveis',
		),
		array(
			'title'       => 'TypeScript',
			'description' => 'Código seguro e sustentável',
		),
		array(
			'title'       => 'Node.js',
			'description' => 'APIs e serviços robustos',
		),
		array(
			'title'       => 'UI & UX',
			'description' => 'Experiências claras e intuitivas',
		),
	);
}

/**
 * Números de destaque padrão.
 *
 * @return array
 */
function tmds_default_stats() {
	return array(
		array(
			'value' => '4+',
			'label' => 'Anos de experiência',
		),
		array(
			'value' => '30+',
			'label' => 'Projetos entregues',
		),
	);
}

/**
 * Redes sociais padrão.
 *
 * @return array
 */
function tmds_default_socials() {
	return array(
		array(
			'network' => 'github',
			'url'     => 'https://github.com',
		),
		array(
			'network' => 'linkedin',
			'url'     => 'https://linkedin.com',
		),
	);
}
