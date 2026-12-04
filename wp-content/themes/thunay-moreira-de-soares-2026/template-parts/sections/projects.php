<?php
/**
 * Seção: projetos (carrossel).
 *
 * @package Thunay_Portfolio
 */

use Thunay\Portfolio\Content;
use Thunay\Portfolio\Icons;

defined( 'ABSPATH' ) || exit;

$tmds_projects     = Content::projects();
$tmds_total        = count( $tmds_projects );
$tmds_detail_label = Content::text( 'projects_detail_label', 'Ver detalhes' );

if ( $tmds_total < 1 ) {
	return;
}
?>
<section id="projetos" class="bg-[#08100c] py-28 md:py-36">
	<div class="mx-auto max-w-[1240px] px-5 md:px-8">
		<div class="mb-16 flex flex-col justify-between gap-8 md:mb-24 md:flex-row md:items-end">
			<div>
				<p class="section-label mb-5"><?php echo esc_html( Content::text( 'projects_label', '02 / Projetos selecionados' ) ); ?></p>
				<h2 class="text-5xl font-medium tracking-[-.05em] md:text-7xl">
					<?php echo esc_html( Content::text( 'projects_heading', 'Trabalhos em' ) ); ?><br>
					<span class="text-[#68756d]"><?php echo esc_html( Content::text( 'projects_heading_accent', 'destaque.' ) ); ?></span>
				</h2>
			</div>
			<p class="max-w-xs text-sm leading-6 text-[#89968e]">
				<?php echo Content::paragraph( 'projects_description', 'Uma seleção de produtos onde estratégia, design e tecnologia trabalham juntos.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</p>
		</div>

		<div
			class="outline-none"
			data-carousel
			role="region"
			aria-roledescription="<?php esc_attr_e( 'carrossel', 'thunay-moreira-de-soares-2026' ); ?>"
			aria-label="<?php esc_attr_e( 'Projetos selecionados', 'thunay-moreira-de-soares-2026' ); ?>"
			tabindex="0"
		>
			<div class="overflow-hidden">
				<?php foreach ( $tmds_projects as $tmds_index => $tmds_project ) : ?>
					<article
						class="project-slide grid items-center gap-10 md:grid-cols-2 md:gap-20"
						data-slide
						<?php echo 0 === $tmds_index ? '' : 'hidden'; ?>
						aria-label="<?php echo esc_attr( sprintf( __( 'Projeto %1$d de %2$d: %3$s', 'thunay-moreira-de-soares-2026' ), $tmds_index + 1, $tmds_total, $tmds_project['title'] ) ); ?>"
					>
						<div>
							<?php
							get_template_part(
								'template-parts/project-visual',
								null,
								array(
									'visual' => $tmds_project['visual'],
									'image'  => $tmds_project['image'],
									'title'  => $tmds_project['title'],
								)
							);
							?>
						</div>

						<div>
							<p class="mb-8 font-mono text-xs text-[#5ff0a4]"><?php echo esc_html( $tmds_project['number'] ); ?> /</p>

							<h3 class="text-5xl font-medium tracking-[-.05em] md:text-6xl">
								<?php echo esc_html( $tmds_project['title'] ); ?><span class="text-[#5ff0a4]">.</span>
							</h3>

							<?php if ( '' !== $tmds_project['description'] ) : ?>
								<p class="mt-6 max-w-md text-base leading-7 text-[#909d95]">
									<?php echo nl2br( esc_html( $tmds_project['description'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $tmds_project['tags'] ) ) : ?>
								<div class="mt-7 flex flex-wrap gap-2">
									<?php foreach ( $tmds_project['tags'] as $tmds_tag ) : ?>
										<span class="rounded-full border border-white/10 px-3 py-1.5 font-mono text-[9px] uppercase tracking-wider text-[#9ba79f]">
											<?php echo esc_html( $tmds_tag ); ?>
										</span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( '' !== $tmds_project['link_url'] ) : ?>
								<a href="<?php echo esc_url( $tmds_project['link_url'] ); ?>" class="group mt-9 inline-flex items-center gap-3 border-b border-[#4d6a5a] pb-2 font-mono text-[10px] uppercase tracking-[.15em] transition hover:border-[#5ff0a4] hover:text-[#5ff0a4]">
									<?php echo esc_html( '' !== $tmds_project['link_label'] ? $tmds_project['link_label'] : $tmds_detail_label ); ?>
									<?php echo Icons::get( 'arrow-up-right', 'h-4 w-4 transition-transform group-hover:translate-x-1 group-hover:-translate-y-1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="mt-14 flex flex-col gap-7 border-t border-white/10 pt-7 sm:flex-row sm:items-center sm:justify-between">
				<?php if ( $tmds_total > 1 ) : ?>
					<div class="flex items-center gap-3" aria-label="<?php esc_attr_e( 'Selecionar projeto', 'thunay-moreira-de-soares-2026' ); ?>">
						<?php foreach ( $tmds_projects as $tmds_index => $tmds_project ) : ?>
							<button
								type="button"
								class="carousel-dot<?php echo 0 === $tmds_index ? ' is-active' : ''; ?>"
								data-goto="<?php echo esc_attr( $tmds_index ); ?>"
								aria-label="<?php echo esc_attr( sprintf( __( 'Mostrar projeto %s', 'thunay-moreira-de-soares-2026' ), $tmds_project['title'] ) ); ?>"
								<?php echo 0 === $tmds_index ? 'aria-current="true"' : ''; ?>
							></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="flex items-center justify-between gap-6 sm:justify-end">
					<span class="font-mono text-[10px] tracking-[.15em] text-[#718078]">
						<strong class="font-normal text-[#dce8e1]" data-counter-current><?php echo esc_html( Content::pad( 1 ) ); ?></strong>
						<span class="mx-2 text-white/20">/</span>
						<span data-counter-total><?php echo esc_html( Content::pad( $tmds_total ) ); ?></span>
					</span>

					<?php if ( $tmds_total > 1 ) : ?>
						<div class="flex gap-2">
							<button type="button" class="carousel-button" data-prev aria-label="<?php esc_attr_e( 'Projeto anterior', 'thunay-moreira-de-soares-2026' ); ?>">
								<?php echo Icons::get( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
							<button type="button" class="carousel-button" data-next aria-label="<?php esc_attr_e( 'Próximo projeto', 'thunay-moreira-de-soares-2026' ); ?>">
								<?php echo Icons::get( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
