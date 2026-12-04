<?php
/**
 * Mockup visual de um projeto.
 *
 * @package Thunay_Portfolio
 *
 * @var array $args {
 *     @type string $visual Tipo de mockup: dashboard, store ou analytics.
 *     @type mixed  $image  Imagem opcional do ACF.
 *     @type string $title  Título do projeto (fallback de alt).
 * }
 */

use Thunay\Portfolio\Content;

defined( 'ABSPATH' ) || exit;

$tmds_visual    = isset( $args['visual'] ) ? $args['visual'] : 'dashboard';
$tmds_image     = isset( $args['image'] ) ? $args['image'] : null;
$tmds_title     = isset( $args['title'] ) ? $args['title'] : '';
$tmds_image_url = Content::image_url( $tmds_image, 'large' );
$tmds_image_alt = Content::image_alt( $tmds_image, $tmds_title );
?>
<?php if ( '' !== $tmds_image_url ) : ?>
	<div class="project-window">
		<div class="window-top"><i></i><i></i><i></i></div>
		<img class="h-[calc(100%-1.9rem)] w-full object-cover" src="<?php echo esc_url( $tmds_image_url ); ?>" alt="<?php echo esc_attr( $tmds_image_alt ); ?>" loading="lazy" decoding="async">
	</div>
<?php elseif ( 'store' === $tmds_visual ) : ?>
	<div class="project-window">
		<div class="window-top"><i></i><i></i><i></i></div>
		<div class="h-full bg-[#d9d3c4] p-4 text-[#18221e] md:p-6">
			<div class="flex items-center justify-between border-b border-black/15 pb-3 text-[8px] uppercase tracking-[.2em]">
				<strong class="font-serif text-base tracking-normal">mori.</strong>
				<span>Collections &nbsp; Journal &nbsp; Cart (0)</span>
			</div>
			<div class="grid h-[75%] grid-cols-[1fr_1.25fr] items-center gap-4">
				<div>
					<p class="mb-3 text-[7px] uppercase tracking-[.3em]">New collection</p>
					<p class="font-serif text-xl leading-none sm:text-3xl md:text-4xl">Objects for<br>quiet living.</p>
					<div class="mt-4 h-px w-12 bg-black/50"></div>
				</div>
				<div class="relative h-[80%] overflow-hidden bg-[#39463c]">
					<div class="absolute bottom-[15%] left-[15%] h-[28%] w-[70%] rounded-sm bg-[#af8b62] shadow-2xl"></div>
					<div class="absolute bottom-[43%] left-[23%] h-[9%] w-[3%] bg-[#725336]"></div>
					<div class="absolute bottom-[43%] right-[23%] h-[9%] w-[3%] bg-[#725336]"></div>
					<div class="absolute -right-3 -top-8 h-32 w-20 rotate-12 rounded-[50%] border border-[#8fa08d]/40"></div>
				</div>
			</div>
		</div>
	</div>
<?php elseif ( 'analytics' === $tmds_visual ) : ?>
	<div class="project-window">
		<div class="window-top"><i></i><i></i><i></i></div>
		<div class="flex h-full gap-3 p-3 md:p-5">
			<div class="hidden w-[22%] rounded-lg bg-[#0a120f] px-3 pt-4 sm:block">
				<div class="mb-7 flex gap-2">
					<span class="h-5 w-5 rounded bg-[#59f4a4]"></span>
					<span class="h-2 w-10 self-center rounded bg-white/20"></span>
				</div>
				<?php foreach ( array( 1, 2, 3, 4 ) as $tmds_item ) : ?>
					<div class="mb-3 h-5 rounded<?php echo 2 === $tmds_item ? ' bg-[#53e99a]/15' : ''; ?>">
						<div class="ml-2 h-full w-1/2 border-b border-white/8"></div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="flex flex-1 flex-col">
				<div class="mb-4 flex justify-between">
					<div>
						<div class="mb-2 h-2 w-24 rounded bg-white/20"></div>
						<div class="h-1.5 w-16 rounded bg-white/8"></div>
					</div>
					<div class="h-6 w-6 rounded-full bg-[#53e99a]/60"></div>
				</div>
				<div class="grid flex-1 grid-cols-2 gap-3">
					<div class="rounded-lg border border-white/6 bg-[#0a120f] p-3">
						<p class="font-mono text-[8px] text-white/30">PERFORMANCE</p>
						<p class="mt-2 text-xl text-white">84.2%</p>
						<div class="mt-4 flex h-14 items-end gap-1">
							<?php foreach ( array( 30, 55, 40, 70, 62, 85, 72, 92 ) as $tmds_height ) : ?>
								<span class="flex-1 rounded-t bg-[#5cf2a3]/60" style="height: <?php echo esc_attr( $tmds_height ); ?>%"></span>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="rounded-lg border border-white/6 bg-[#0a120f] p-3">
						<p class="font-mono text-[8px] text-white/30">GOAL</p>
						<div class="mx-auto mt-3 flex aspect-square max-h-20 items-center justify-center rounded-full border-[7px] border-[#55ee9e] border-r-white/10 text-xs text-white">72%</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php else : ?>
	<?php $tmds_gradient_id = wp_unique_id( 'tmds-area-' ); ?>
	<div class="project-window">
		<div class="window-top"><i></i><i></i><i></i></div>
		<div class="flex h-full gap-3 p-3 md:p-5">
			<div class="hidden w-1/5 rounded-lg bg-[#0a120f] p-3 sm:block">
				<div class="mb-8 h-2 w-10 rounded bg-[#52ee9b]/60"></div>
				<?php foreach ( array( 60, 75, 48, 67 ) as $tmds_width ) : ?>
					<div class="mb-4 h-1.5 rounded bg-white/10" style="width: <?php echo esc_attr( $tmds_width ); ?>%"></div>
				<?php endforeach; ?>
			</div>
			<div class="flex flex-1 flex-col gap-3">
				<div class="flex items-center justify-between">
					<div>
						<div class="mb-2 h-2 w-20 rounded bg-white/20"></div>
						<div class="h-1.5 w-12 rounded bg-white/8"></div>
					</div>
					<div class="h-7 w-16 rounded bg-[#52ee9b] opacity-80"></div>
				</div>
				<div class="grid grid-cols-3 gap-2">
					<?php foreach ( array( 42, 65, 28 ) as $tmds_value ) : ?>
						<div class="rounded-lg border border-white/6 bg-[#0a120f] p-3">
							<div class="mb-3 h-1.5 w-8 bg-white/10"></div>
							<div class="font-mono text-sm text-[#65f5aa]"><?php echo esc_html( $tmds_value ); ?>K</div>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="relative flex-1 overflow-hidden rounded-lg border border-white/6 bg-[#0a120f]">
					<svg class="absolute inset-0 h-full w-full" viewBox="0 0 400 120" preserveAspectRatio="none" aria-hidden="true" focusable="false">
						<defs>
							<linearGradient id="<?php echo esc_attr( $tmds_gradient_id ); ?>" x1="0" y1="0" x2="0" y2="1">
								<stop stop-color="#5cffaa" stop-opacity=".25"/>
								<stop offset="1" stop-color="#5cffaa" stop-opacity="0"/>
							</linearGradient>
						</defs>
						<path d="M0 96 C45 85 55 94 96 70S155 86 196 48s58 10 94-17 71 13 110-22v111H0Z" fill="url(#<?php echo esc_attr( $tmds_gradient_id ); ?>)"/>
						<path d="M0 96 C45 85 55 94 96 70S155 86 196 48s58 10 94-17 71 13 110-22" fill="none" stroke="#66ffb0" stroke-width="2"/>
					</svg>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>
