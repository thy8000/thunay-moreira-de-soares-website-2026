<?php
/**
 * Fallback para listagens e páginas internas.
 *
 * @package Thunay_Portfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
	<main class="pt-[76px]">
		<div class="mx-auto max-w-[1240px] px-5 py-24 md:px-8 md:py-32">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<article <?php post_class( 'mb-16 border-b border-white/10 pb-16 last:mb-0 last:border-0 last:pb-0' ); ?>>
						<?php if ( is_singular() ) : ?>
							<h1 class="mb-8 max-w-4xl text-4xl font-medium leading-[1.1] tracking-[-.045em] text-[#dfe9e3] md:text-6xl">
								<?php the_title(); ?>
							</h1>
						<?php else : ?>
							<h2 class="mb-4 text-3xl font-medium tracking-[-.035em] text-[#dfe9e3] md:text-4xl">
								<a class="transition hover:text-[#65f5ad]" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
						<?php endif; ?>

						<div class="entry-content max-w-2xl text-base leading-7 text-[#98a59e]">
							<?php the_content(); ?>
						</div>
					</article>
				<?php endwhile; ?>

				<div class="mt-12 font-mono text-[10px] uppercase tracking-[.15em] text-[#a0ada6]">
					<?php the_posts_pagination(); ?>
				</div>
			<?php else : ?>
				<h1 class="mb-6 text-4xl font-medium tracking-[-.045em] text-[#dfe9e3] md:text-6xl">
					<?php esc_html_e( 'Nada encontrado', 'thunay-moreira-de-soares-2026' ); ?>
				</h1>
				<p class="max-w-md text-base leading-7 text-[#98a59e]">
					<?php esc_html_e( 'O conteúdo que você procura não existe ou foi movido.', 'thunay-moreira-de-soares-2026' ); ?>
				</p>
			<?php endif; ?>
		</div>
	</main>
<?php
get_footer();
