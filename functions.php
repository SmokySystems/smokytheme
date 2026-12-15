<?php
/**
 * SmokyTheme functions and definitions.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SMOKYTHEME_VERSION', '0.3.2' );
define( 'SMOKYTHEME_DIR', get_template_directory() );

require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-options.php';
require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-setup.php';
require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-assets.php';
require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-block-styles.php';
require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-lcp.php';
require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-layout.php';
require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-global-styles.php';
require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-customizer.php';
require_once SMOKYTHEME_DIR . '/inc/class-smokytheme-features.php';
require_once SMOKYTHEME_DIR . '/inc/template-tags.php';

new SmokyTheme_Setup();
new SmokyTheme_Assets();
new SmokyTheme_Block_Styles();
new SmokyTheme_LCP();
new SmokyTheme_Layout();
new SmokyTheme_Features();
new SmokyTheme_Global_Styles();
new SmokyTheme_Customizer();
