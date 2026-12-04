<?php
/**
 * Página inicial (one-page).
 *
 * @package Thunay_Portfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
	<main>
		<?php
		get_template_part( 'template-parts/sections/hero' );
		get_template_part( 'template-parts/sections/about' );
		get_template_part( 'template-parts/sections/projects' );
		get_template_part( 'template-parts/sections/stack' );
		get_template_part( 'template-parts/sections/contact' );
		?>
	</main>
<?php
get_footer();
