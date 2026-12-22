<?php
/**
 * Enqueue and localize theme scripts and styles
 *
 * @package annastiina
 * @Author: Niku Hietanen
 * @Date: 2020-02-20 13:46:50
 * @Last Modified by:   Your name
 * @Last Modified time: 2021-02-20 19:36:01
 */

namespace Air_Light;

const YEAR_NOTICE_ENDS = '2027-01-07T00:00:00+02:00';

/**
 * Is the year in review notice bar still shown
 */
function is_year_notice_on() {
  return time() < strtotime( YEAR_NOTICE_ENDS );
}

/**
 * Move jQuery to footer
 */
function move_jquery_into_footer( $wp_scripts ) {
  if ( ! is_admin() ) {
    $wp_scripts->add_data( 'jquery',         'group', 1 );
    $wp_scripts->add_data( 'jquery-core',    'group', 1 );
    $wp_scripts->add_data( 'jquery-migrate', 'group', 1 );
  }
} // end annastiina_move_jquery_into_footer

/**
 * Enqueue scripts and styles.
 */
function enqueue_theme_scripts() {
  // Year in review, a full-screen page of its own without the theme styles
  if ( is_page_template( 'template-year.php' ) ) {
    wp_enqueue_style( 'vuosi', get_theme_file_uri( 'css/vuosi.css' ), array(), filemtime( get_theme_file_path( 'css/vuosi.css' ) ) );
    wp_enqueue_script( 'vuosi', get_theme_file_uri( 'js/vuosi.js' ), array(), filemtime( get_theme_file_path( 'js/vuosi.js' ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
    return;
  }

  if ( 'development' === getenv( 'WP_ENV' ) ) {
    $annastiina_template = 'global';
  } else {
    $annastiina_template = 'global.min';
  }

  // Styles.
  wp_enqueue_style( 'styles', get_theme_file_uri( "css/{$annastiina_template}.css" ), array(), filemtime( get_theme_file_path( "css/{$annastiina_template}.css" ) ) );

  if ( is_year_notice_on() ) {
    wp_enqueue_style( 'notice', get_theme_file_uri( 'css/notice.css' ), array( 'styles' ), filemtime( get_theme_file_path( 'css/notice.css' ) ) );
  }

  // Scripts.
  wp_enqueue_script( 'jquery-core' );
  wp_enqueue_script( 'scripts', get_theme_file_uri( 'js/dist/front-end.js' ), array(), filemtime( get_theme_file_path( 'js/dist/front-end.js' ) ), true );

  // IRC scroller in every hero, plain files outside the gulp build
  wp_enqueue_style( 'irc-scroller', get_theme_file_uri( 'css/irc-scroller.css' ), array( 'styles' ), filemtime( get_theme_file_path( 'css/irc-scroller.css' ) ) );
  wp_enqueue_script( 'irc-scroller', get_theme_file_uri( 'js/irc-scroller.js' ), array(), filemtime( get_theme_file_path( 'js/irc-scroller.js' ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

  // Front page app downloads and showcase, plain files outside the gulp build
  $guide = is_singular() && has_shortcode( (string) get_post_field( 'post_content' ), 'pulina_app' );
  $history = is_page_template( 'template-history.php' );
  if ( is_front_page() || $guide || $history ) {
    wp_enqueue_style( 'pulina-app', get_theme_file_uri( 'css/pulina-app.css' ), array( 'styles' ), filemtime( get_theme_file_path( 'css/pulina-app.css' ) ) );
    wp_enqueue_script( 'pulina-app', get_theme_file_uri( 'js/pulina-app.js' ), array(), filemtime( get_theme_file_path( 'js/pulina-app.js' ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
  }

  // Channel history page, plain files outside the gulp build
  if ( $history ) {
    wp_enqueue_style( 'history', get_theme_file_uri( 'css/history.css' ), array( 'styles', 'irc-scroller', 'pulina-app' ), filemtime( get_theme_file_path( 'css/history.css' ) ) );
    wp_enqueue_script( 'history', get_theme_file_uri( 'js/history.js' ), array(), filemtime( get_theme_file_path( 'js/history.js' ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
  }

  // Required comment-reply script
  if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
    wp_enqueue_script( 'comment-reply' );
  }

  wp_localize_script( 'scripts', 'annastiina_screenReaderText', array(
    'expand'          => get_default_localization( 'Open child menu' ),
    'collapse'        => get_default_localization( 'Close child menu' ),
    'expand_for'      => get_default_localization( 'Open child menu for' ),
    'collapse_for'    => get_default_localization( 'Close child menu for' ),
    'expand_toggle'   => get_default_localization( 'Open main menu' ),
    'collapse_toggle' => get_default_localization( 'Close main menu' ),
    'external_link'   => get_default_localization( 'External site:' ),
    'target_blank'    => get_default_localization( 'opens in a new window' ),
  ) );

  // Add domains/hosts to disable external link indicators
  wp_localize_script(
    'scripts',
    'annastiina_externalLinkDomains',
    [
      'localhost:3000',
      'pulina.test',
      'pulina.fi',
      'www.pulina.fi',
    ]
  );
} // end annastiina_scripts

/**
 * Load polyfills for legacy browsers
 */
function enqueue_polyfills() {
  $legacy_scripts = 'js/dist/legacy.js';
  // Include polyfills
  $script = '
  var supportsES6 = (function () {
  try {
    new Function("(a = 0) => a");
    return true;
  } catch (err) {
    return false;
  }
  }());
  var legacyScript ="' . esc_url( get_theme_file_uri( $legacy_scripts ) ) . '";
  if (!supportsES6) {
    var script = document.createElement("script");
    script.src = legacyScript;
    document.head.appendChild(script);
  }';

  if ( file_exists( get_theme_file_path( $legacy_scripts ) ) ) {
    wp_register_script( 'annastiina_legacy', '', [], filemtime( get_theme_file_path( $legacy_scripts ) ), false );
    wp_enqueue_script( 'annastiina_legacy' );
    wp_add_inline_script( 'annastiina_legacy', $script, true );
  }
}
