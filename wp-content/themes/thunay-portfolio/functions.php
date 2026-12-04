<?php
/**
 * Bootstrap do tema.
 *
 * @package Thunay_Portfolio
 */

defined( 'ABSPATH' ) || exit;

define( 'TMDS_THEME_VERSION', '1.0.0' );
define( 'TMDS_THEME_DIR', get_template_directory() );
define( 'TMDS_THEME_URI', get_template_directory_uri() );

require_once TMDS_THEME_DIR . '/inc/setup.php';
require_once TMDS_THEME_DIR . '/inc/enqueue.php';
require_once TMDS_THEME_DIR . '/inc/helpers.php';
require_once TMDS_THEME_DIR . '/inc/icons.php';
require_once TMDS_THEME_DIR . '/inc/defaults.php';
require_once TMDS_THEME_DIR . '/inc/acf-fields.php';
