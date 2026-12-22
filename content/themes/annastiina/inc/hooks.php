<?php
/**
 * All hooks that are run in the theme are listed here
 *
 * @package annastiina
 */

namespace Air_Light;

/**
 * Enable search view
 */
// add_filter( 'air_helper_disable_views_search', '__return_false' );

/**
 * Breadcrumb
 */
// require get_theme_file_path( 'inc/hooks/breadcrumb.php' );

/**
 * General hooks
 */
require get_theme_file_path( 'inc/hooks/general.php' );
add_action( 'widgets_init', __NAMESPACE__ . '\widgets_init' );

/**
 * Scripts and styles associated hooks
 */
require get_theme_file_path( 'inc/hooks/scripts-styles.php' );
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_polyfills' );
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_theme_scripts' );
add_action( 'wp_default_scripts', __NAMESPACE__ . '\move_jquery_into_footer' );

/**
 * Gutenberg associated hooks
 */
require get_theme_file_path( 'inc/hooks/gutenberg.php' );
add_filter( 'allowed_block_types', __NAMESPACE__ . '\allowed_block_types', 10, 2 );
add_filter( 'use_block_editor_for_post_type', __NAMESPACE__ . '\use_block_editor_for_post_type', 10, 2 );
add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\register_block_editor_assets' );
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup_editor_styles' );

/**
 * Year in review hooks
 */
require get_theme_file_path( 'inc/hooks/year.php' );
foreach ( [ 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title' ] as $annastiina_hook ) {
  add_filter( $annastiina_hook, __NAMESPACE__ . '\year_slide_title' );
}
foreach ( [ 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ] as $annastiina_hook ) {
  add_filter( $annastiina_hook, __NAMESPACE__ . '\year_slide_description' );
}
add_filter( 'wpseo_opengraph_url', __NAMESPACE__ . '\year_slide_url' );
add_filter( 'wpseo_canonical', __NAMESPACE__ . '\year_slide_url' );

/**
 * Form related hooks
 */
require get_theme_file_path( 'inc/hooks/forms.php' );
add_action( 'gform_enqueue_scripts', __NAMESPACE__ . '\dequeue_gf_stylesheets', 999 );
