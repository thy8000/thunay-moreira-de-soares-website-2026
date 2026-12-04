<?php
/**
 * Seção: stack.
 *
 * @package Thunay_Portfolio
 */

use Thunay\Portfolio\Content;

defined( 'ABSPATH' ) || exit;

$tmds_stack = Content::stack();
?>
<section id="stack" class="border-y border-white/[0.07] py-28 md:py-36">
	<div class="mx-auto grid max-w-[1240px] gap-16 px-5 md:grid-cols-[.7fr_1.3fr] md:px-8">
		<div>
			<p class="section-label mb-6"><?php echo esc_html( Content::text( 'stack_label', '03 / O que eu faço' ) ); ?></p>
			<h2 class="text-5xl font-medium tracking-[-.05em] md:text-6xl">
				<?php echo esc_html( Content::text( 'stack_heading', 'Stack &' ) ); ?><br>
				<span class="text-[#657169]"><?php echo esc_html( Content::text( 'stack_heading_accent', 'expertise.' ) ); ?></span>
			</h2>
		</div>

		<div class="border-t border-white/10">
			<?php foreach ( $tmds_stack as $tmds_index => $tmds_item ) : ?>
				<div class="group grid grid-cols-[2rem_1fr] gap-4 border-b border-white/10 py-7 transition hover:border-[#4c8a6c] sm:grid-cols-[3rem_1fr_1fr]">
					<span class="font-mono text-[9px] text-[#607068]"><?php echo esc_html( Content::pad( $tmds_index + 1 ) ); ?></span>
					<h3 class="text-xl font-medium transition group-hover:text-[#65f5ad]"><?php echo esc_html( $tmds_item['title'] ); ?></h3>
					<p class="col-start-2 text-sm text-[#78857e] sm:col-start-auto"><?php echo esc_html( $tmds_item['description'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
