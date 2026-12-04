<?php
/**
 * Seção: contato.
 *
 * @package Thunay_Portfolio
 */

use Thunay\Portfolio\Content;
use Thunay\Portfolio\Icons;

defined( 'ABSPATH' ) || exit;

$tmds_email = Content::email();
?>
<section id="contato" class="contact-glow relative py-32 md:py-44">
	<div class="relative mx-auto max-w-[1240px] px-5 text-center md:px-8">
		<p class="section-label mb-8 justify-center"><?php echo esc_html( Content::text( 'contact_label', '04 / Contato' ) ); ?></p>

		<h2 class="mx-auto max-w-4xl text-5xl font-medium leading-[.98] tracking-[-.06em] md:text-8xl">
			<?php echo esc_html( Content::text( 'contact_heading', 'Tem uma ideia?' ) ); ?><br>
			<span class="text-[#62f2a7]"><?php echo esc_html( Content::text( 'contact_heading_accent', 'Vamos criar juntos.' ) ); ?></span>
		</h2>

		<p class="mx-auto mt-8 max-w-md text-sm leading-6 text-[#8d9a92]">
			<?php echo Content::paragraph( 'contact_text', 'Estou sempre aberto a novos projetos, colaborações e boas conversas sobre tecnologia e produto.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</p>

		<a href="mailto:<?php echo esc_attr( $tmds_email ); ?>" class="group mx-auto mt-12 inline-flex items-center gap-4 rounded-full bg-[#63f2a7] px-7 py-4 font-mono text-[10px] font-semibold uppercase tracking-[.14em] text-[#06100a] transition hover:scale-105 hover:bg-white">
			<?php echo esc_html( Content::text( 'contact_cta_label', 'Enviar uma mensagem' ) ); ?>
			<?php echo Icons::get( 'arrow-up-right', 'h-4 w-4 transition-transform group-hover:translate-x-1 group-hover:-translate-y-1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</section>
