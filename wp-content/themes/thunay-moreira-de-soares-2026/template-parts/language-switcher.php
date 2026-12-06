<?php
/**
 * Seletor de idioma.
 *
 * @package Thunay_Portfolio
 *
 * @var array $args {
 *     @type string $variant desktop|mobile
 * }
 */

use Thunay\Portfolio\Labels;
use Thunay\Portfolio\Language;

defined( 'ABSPATH' ) || exit;

$tmds_variant = isset( $args['variant'] ) ? $args['variant'] : 'desktop';
$tmds_items   = Language::switcher();
$tmds_classes = 'desktop' === $tmds_variant
	? 'flex items-center gap-2 font-mono text-[10px] uppercase tracking-[.14em] text-[#718078]'
	: 'flex items-center gap-3 font-mono text-sm uppercase tracking-widest text-[#a0ada6]';
?>
<div class="<?php echo esc_attr( $tmds_classes ); ?>" role="group" aria-label="<?php echo esc_attr( Labels::get( 'language_switcher' ) ); ?>">
	<?php foreach ( $tmds_items as $tmds_index => $tmds_item ) : ?>
		<?php if ( $tmds_index > 0 ) : ?>
			<span class="text-white/20" aria-hidden="true">/</span>
		<?php endif; ?>

		<?php if ( '' !== $tmds_item['url'] ) : ?>
			<a
				href="<?php echo esc_url( $tmds_item['url'] ); ?>"
				class="<?php echo $tmds_item['active'] ? 'text-[#65f5ad]' : 'transition hover:text-[#dfe9e3]'; ?>"
				aria-label="<?php echo esc_attr( $tmds_item['name'] ); ?>"
				<?php echo $tmds_item['active'] ? 'aria-current="page"' : ''; ?>
			><?php echo esc_html( $tmds_item['label'] ); ?></a>
		<?php else : ?>
			<span class="text-white/25" aria-label="<?php echo esc_attr( $tmds_item['name'] ); ?>"><?php echo esc_html( $tmds_item['label'] ); ?></span>
		<?php endif; ?>
	<?php endforeach; ?>
</div>
