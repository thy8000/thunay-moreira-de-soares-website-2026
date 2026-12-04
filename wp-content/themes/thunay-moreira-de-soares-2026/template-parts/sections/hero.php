<?php
/**
 * Seção: hero.
 *
 * @package Thunay_Portfolio
 */

use Thunay\Portfolio\Content;
use Thunay\Portfolio\Icons;

defined( 'ABSPATH' ) || exit;
?>
<section id="inicio" class="hero-grid relative flex min-h-[850px] items-center pt-[76px]">
	<div class="glow-orb absolute right-[-18rem] top-28 h-[40rem] w-[40rem] rounded-full"></div>

	<div class="mx-auto w-full max-w-[1240px] px-5 py-24 md:px-8 md:py-32">
		<div class="max-w-[980px]">
			<div class="mb-9 flex items-center gap-3 font-mono text-[10px] uppercase tracking-[.22em] text-[#6fe9aa]">
				<span class="relative flex h-2 w-2">
					<span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#64f5aa] opacity-60"></span>
					<span class="relative inline-flex h-2 w-2 rounded-full bg-[#64f5aa]"></span>
				</span>
				<?php echo esc_html( Content::text( 'hero_badge', 'Disponível para novos projetos' ) ); ?>
			</div>

			<h1 class="text-[clamp(3.5rem,9.5vw,8.25rem)] font-semibold leading-[.88] tracking-[-.075em]">
				<?php echo esc_html( Content::text( 'hero_title_1', 'Desenvolvo ideias' ) ); ?><br>
				<span class="text-outline"><?php echo esc_html( Content::text( 'hero_title_2', 'em experiências' ) ); ?></span><br>
				<span class="text-[#65f5ad]"><?php echo esc_html( Content::text( 'hero_title_3', 'digitais.' ) ); ?></span>
			</h1>
		</div>

		<div class="mt-12 flex flex-col justify-between gap-10 md:mt-16 md:flex-row md:items-end">
			<p class="max-w-md text-base leading-7 text-[#98a59e] md:ml-[34%]">
				<?php echo Content::paragraph( 'hero_text', 'Sou Desenvolvedor Web focado em criar produtos digitais que unem código limpo, interfaces marcantes e resultados reais.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</p>

			<a href="#projetos" class="group flex h-24 w-24 shrink-0 items-center justify-center rounded-full border border-[#345c49] font-mono text-[10px] uppercase tracking-wider transition hover:scale-105 hover:border-[#65f5ad] hover:bg-[#65f5ad] hover:text-[#06100a] md:h-28 md:w-28">
				<span class="text-center"><?php echo Content::two_lines( Content::text( 'hero_cta_label', 'Ver projetos' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php echo Icons::get( 'arrow-up-right', 'ml-1 h-4 w-4 transition-transform group-hover:translate-x-1 group-hover:-translate-y-1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>

	<div class="absolute bottom-0 left-1/2 flex w-full max-w-[1240px] -translate-x-1/2 items-center gap-4 px-5 pb-7 font-mono text-[9px] uppercase tracking-[.18em] text-[#67736c] md:px-8">
		<span><?php echo esc_html( Content::text( 'hero_scroll_label', 'Role para explorar' ) ); ?></span>
		<span class="h-px flex-1 bg-white/8"></span>
		<span><?php echo esc_html( Content::text( 'hero_counter', '01 — 04' ) ); ?></span>
	</div>
</section>
