<?php
/**
 * CabeÃ§alho do site.
 *
 * @package Thunay_Portfolio
 */

use Thunay\Portfolio\Content;
use Thunay\Portfolio\Icons;
use Thunay\Portfolio\Labels;

defined( 'ABSPATH' ) || exit;

$tmds_brand = Content::text( 'brand_name', 'SEU NOME' );
$tmds_email = Content::email();
$tmds_nav   = array(
	array(
		'id'    => 'sobre',
		'label' => Content::text( 'nav_about_label', 'Sobre' ),
	),
	array(
		'id'    => 'projetos',
		'label' => Content::text( 'nav_projects_label', 'Projetos' ),
	),
	array(
		'id'    => 'stack',
		'label' => Content::text( 'nav_stack_label', 'Stack' ),
	),
	array(
		'id'    => 'contato',
		'label' => Content::text( 'nav_contact_label', 'Contato' ),
	),
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="min-h-screen overflow-hidden bg-[#060907] text-[#edf7f1] selection:bg-[#60f5a9] selection:text-[#07100b]">
	<header class="site-header fixed inset-x-0 top-0 z-50 border-b border-white/[0.07] bg-[#060907]/85 backdrop-blur-xl">
		<div class="mx-auto flex h-[76px] max-w-[1240px] items-center justify-between px-5 lg:px-8">
			<a href="#inicio" class="flex items-center gap-3 font-mono text-sm font-semibold tracking-tight" aria-label="<?php echo esc_attr( Labels::get( 'home' ) ); ?>">
				<?php echo Icons::logo_mark(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="whitespace-nowrap"><?php echo esc_html( $tmds_brand ); ?><span class="text-[#61f4a8]">.</span></span>
			</a>

			<nav class="hidden items-center gap-9 font-mono text-[11px] uppercase tracking-[.15em] text-[#a0ada6] lg:flex" aria-label="<?php echo esc_attr( Labels::get( 'main_nav' ) ); ?>">
				<?php foreach ( $tmds_nav as $tmds_item ) : ?>
					<a class="nav-link" href="#<?php echo esc_attr( $tmds_item['id'] ); ?>"><?php echo esc_html( $tmds_item['label'] ); ?></a>
				<?php endforeach; ?>
			</nav>

			<div class="hidden items-center gap-6 lg:flex">
				<?php get_template_part( 'template-parts/language-switcher', null, array( 'variant' => 'desktop' ) ); ?>

				<a href="mailto:<?php echo esc_attr( $tmds_email ); ?>" class="flex items-center gap-2 rounded-full border border-[#315a47] px-5 py-2.5 font-mono text-[10px] uppercase tracking-[.14em] transition hover:border-[#61f4a8] hover:bg-[#61f4a8] hover:text-[#06100a]">
					<?php echo esc_html( Content::text( 'header_cta_label', 'Vamos conversar' ) ); ?>
					<?php echo Icons::get( 'arrow-up-right', 'h-3.5 w-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>

			<button
				type="button"
				class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 lg:hidden"
				data-menu-toggle
				data-label-open="<?php echo esc_attr( Labels::get( 'open_menu' ) ); ?>"
				data-label-close="<?php echo esc_attr( Labels::get( 'close_menu' ) ); ?>"
				aria-controls="mobile-menu"
				aria-expanded="false"
				aria-label="<?php echo esc_attr( Labels::get( 'open_menu' ) ); ?>"
			>
				<span class="space-y-1.5">
					<i class="block h-px w-4 bg-white"></i>
					<i class="block h-px w-4 bg-white"></i>
				</span>
			</button>
		</div>

		<nav id="mobile-menu" class="border-t border-white/10 bg-[#060907] px-5 py-6 font-mono text-sm uppercase tracking-widest lg:hidden" data-mobile-menu hidden aria-label="<?php echo esc_attr( Labels::get( 'mobile_nav' ) ); ?>">
			<div class="border-b border-white/8 py-4">
				<?php get_template_part( 'template-parts/language-switcher', null, array( 'variant' => 'mobile' ) ); ?>
			</div>

			<?php foreach ( $tmds_nav as $tmds_item ) : ?>
				<a class="block border-b border-white/8 py-4" href="#<?php echo esc_attr( $tmds_item['id'] ); ?>">
					<?php echo esc_html( $tmds_item['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>
	</header>
