<?php
/**
 * Seção: sobre.
 *
 * @package Thunay_Portfolio
 */

use Thunay\Portfolio\Content;

defined( 'ABSPATH' ) || exit;

$tmds_stats = Content::stats();
?>
<section id="sobre" class="border-t border-white/[0.07] py-28 md:py-40">
	<div class="mx-auto grid max-w-[1240px] gap-16 px-5 md:grid-cols-[.65fr_1.35fr] md:px-8">
		<div>
			<p class="section-label"><?php echo esc_html( Content::text( 'about_label', '01 / Sobre mim' ) ); ?></p>
		</div>

		<div>
			<h2 class="max-w-3xl text-4xl font-medium leading-[1.15] tracking-[-.045em] text-[#dfe9e3] md:text-6xl">
				<?php echo esc_html( Content::text( 'about_heading', 'Transformo problemas complexos em soluções' ) ); ?>
				<span class="text-[#657169]"><?php echo esc_html( Content::text( 'about_heading_accent', 'simples, bonitas e eficientes.' ) ); ?></span>
			</h2>

			<div class="mt-12 grid gap-8 border-t border-white/10 pt-9 sm:grid-cols-2">
				<p class="text-sm leading-7 text-[#8f9c94]">
					<?php echo Content::paragraph( 'about_paragraph_1', 'Minha abordagem combina pensamento estratégico, atenção aos detalhes e domínio técnico para construir experiências que as pessoas gostam de usar.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
				<p class="text-sm leading-7 text-[#8f9c94]">
					<?php echo Content::paragraph( 'about_paragraph_2', 'Do conceito ao deploy, trabalho próximo de pessoas e negócios para entregar produtos digitais sólidos, acessíveis e preparados para crescer.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			</div>

			<?php if ( ! empty( $tmds_stats ) ) : ?>
				<div class="mt-12 flex gap-10">
					<?php foreach ( $tmds_stats as $tmds_stat ) : ?>
						<div>
							<strong class="block text-4xl font-medium text-[#66f4aa]"><?php echo esc_html( $tmds_stat['value'] ); ?></strong>
							<span class="font-mono text-[9px] uppercase tracking-widest text-[#748078]"><?php echo esc_html( $tmds_stat['label'] ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
