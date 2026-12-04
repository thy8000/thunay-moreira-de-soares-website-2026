<?php
/**
 * Rodapé do site.
 *
 * @package Thunay_Portfolio
 */

defined( 'ABSPATH' ) || exit;

$tmds_brand       = tmds_text( 'brand_name', 'SEU NOME' );
$tmds_footer_text = tmds_text( 'footer_text', 'Desenvolvido com cuidado e código — {ano}' );
$tmds_socials     = tmds_socials();
?>
	<footer class="border-t border-white/[0.08]">
		<div class="mx-auto flex max-w-[1240px] flex-col items-center justify-between gap-7 px-5 py-9 md:flex-row md:px-8">
			<a href="#inicio" class="flex items-center gap-3 font-mono text-xs font-semibold">
				<?php echo tmds_logo_mark(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="whitespace-nowrap"><?php echo esc_html( $tmds_brand ); ?><span class="-ml-2 text-[#61f4a8]">.</span></span>
			</a>

			<p class="font-mono text-[9px] uppercase tracking-[.14em] text-[#68746d]">
				<?php echo esc_html( $tmds_footer_text ); ?>
			</p>

			<div class="flex gap-3">
				<?php foreach ( $tmds_socials as $tmds_social ) : ?>
					<?php
					$tmds_href = tmds_social_href( $tmds_social['network'], $tmds_social['url'] );

					if ( '' === $tmds_href ) {
						continue;
					}

					$tmds_is_email = 0 === strpos( $tmds_href, 'mailto:' );
					?>
					<a
						class="social-link"
						href="<?php echo esc_url( $tmds_href ); ?>"
						<?php if ( ! $tmds_is_email ) : ?>
							target="_blank" rel="noreferrer noopener"
						<?php endif; ?>
						aria-label="<?php echo esc_attr( tmds_social_label( $tmds_social['network'] ) ); ?>"
					>
						<?php echo tmds_social_icon( $tmds_social['network'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
