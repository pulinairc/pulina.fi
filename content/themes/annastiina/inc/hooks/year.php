<?php
/**
 * Year in review: every slide has its own address (/vuosi-2026/14/), title and description
 *
 * The addresses are WordPress page numbers: the page content holds one nextpage tag between slides.
 *
 * @package annastiina
 */

namespace Air_Light;

/**
 * Text of the slide in the address, read from the template
 *
 * @param string $pattern Pattern for the wanted element.
 */
function get_year_slide_text( $pattern ) {
  $page = (int) get_query_var( 'page' );
  if ( $page < 2 || ! is_page_template( 'template-year.php' ) ) {
    return '';
  }

  $slides = explode( '<section class="v-slide"', file_get_contents( get_theme_file_path( 'template-year.php' ) ) );
  preg_match( $pattern, $slides[ $page ] ?? '', $match );

  return wp_strip_all_tags( $match[1] ?? '' );
}

function year_slide_title( $title ) {
  $heading = get_year_slide_text( '~<h2[^>]*>(.*?)</h2>~s' );
  return $heading ? $heading . ' - Pulinan vuosi 2026' : $title;
}

function year_slide_description( $description ) {
  $text = get_year_slide_text( '~<p class="t [^>]*>(.*?)</p>~s' );
  return $text ? $text : $description;
}

function year_slide_url( $url ) {
  return get_year_slide_text( '~<h2[^>]*>(.*?)</h2>~s' ) ? get_permalink() . (int) get_query_var( 'page' ) . '/' : $url;
}
