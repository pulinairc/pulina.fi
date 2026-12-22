<?php
/**
 * Template Name: Pulinan vuosi
 *
 * The year in review as a story of full-screen slides, without the site header and footer.
 * js/vuosi.js plays the slides and draws the charts, css/vuosi.css styles them.
 *
 * @package annastiina
 */

namespace Air_Light;

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#060d21">
  <?php wp_head(); ?>
  <?php get_template_part( 'template-parts/analytics' ); ?>
</head>

<body <?php body_class(); ?>>
<main class="vuosi" data-images="<?php echo esc_url( get_theme_file_uri( 'images/vuosi-2026/' ) ); ?>" data-version="<?php echo esc_attr( filemtime( get_theme_file_path( 'images/vuosi-2026/vuosi-2026-01.jpg' ) ) ); ?>">
  <button class="v-arrow" type="button" aria-label="Edellinen"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M13 3l-7 7 7 7" stroke="currentColor" stroke-width="2" fill="none"/></svg></button>
  <div class="v-card"><div class="v-in">
    <div class="v-prog" aria-hidden="true"></div>
    <div class="v-head">
      <a class="v-logo" href="https://www.pulina.fi/" aria-label="Pulina.fi"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 777 100" aria-hidden="true"><path fill="currentColor" d="M103.73.91c28.89-.2 57.82-.09 86.7-.05.86 3.89.92 7.03 0 10.92-28.91.17-57.85.15-86.77.01-.78-3.66-.95-7.24.07-10.88zM221.73.91C228.48.67 235.25.9 242 .79c2.51.03 5.23-.18 7.67.46.96 3.29 1.07 7.08-.11 10.33-9.21.66-18.65.2-27.9.21-.78-3.66-.95-7.24.07-10.88zM294.95.9c9.31-.01 18.75-.39 28.03.16 1.37 3.5.85 7.1.22 10.69-9.38.17-18.87.29-28.25-.07-.59-3.76-.59-7.02 0-10.78zM338.75 1.11c6.41-.26 12.84-.03 19.25-.12 2.83.05 5.82-.22 8.6.34 1.07 3.26 1.12 7.1 0 10.35-2.12.49-4.44.38-6.6.41-7.1-.06-14.19.01-21.29-.06-.83-3.67-1.04-7.26.04-10.92zM461 .98c26.72.13 53.47-.16 80.18.15.79 3.8.79 6.92.02 10.73-5.08.31-10.11.18-15.2.2-21 .01-42-.02-63 .02-2.82-.04-5.81.19-8.58-.39-1.06-3.26-1.05-7.12-.01-10.39 2.13-.42 4.42-.31 6.59-.32zM556.73.91C563.48.67 570.25.9 577 .79c2.51.03 5.23-.18 7.67.46.96 3.29 1.07 7.08-.11 10.33-9.21.66-18.65.2-27.9.21-.78-3.66-.95-7.24.07-10.88zM629.94.9c9.32-.01 18.75-.39 28.04.16 1.37 3.5.85 7.1.22 10.69-9.38.17-18.87.29-28.25-.07-.59-3.76-.59-7.02-.01-10.78zM704.12 1.13c1.63-.32 3.23-.33 4.88-.34 11 .04 22.01.03 33.01 0 1.6.02 3.14.03 4.7.42 1.04 3.28 1.12 7.14-.1 10.39-3.8.57-7.77.19-11.61.28-10.36-.1-20.75.2-31.1-.17-.48-3.56-.99-7.1.22-10.58zM16.14 16.26c4.34-.54 8.82-.22 13.19-.17.95 3.98.95 6.97-.02 10.94-4.48.05-8.94.12-13.41-.2-.49-3.6-1-7.05.24-10.57zM46.09 16.23c3.4-.43 9.16-.43 12.54.07 1.11 3.25 1.16 7.15.01 10.39-3.68.61-9.52.63-13.19-.03-1.01-3.24-1-6.99-.04-10.25l.68-.18zM103.69 15.63c9.31-.25 18.68-.17 27.99-.02.65 3.49 1.32 7.38-.24 10.74-9.21.49-18.56.15-27.8.14-.74-3.66-.91-7.22.05-10.86zM177.23 15.62c9.3-.22 18.69-.18 28 0 .73 3.82.75 7.01-.01 10.83-9.35.18-18.81.21-28.15-.02-.72-3.63-.95-7.22.16-10.81zM221.69 15.63c9.31-.25 18.68-.17 27.99-.02.65 3.49 1.32 7.38-.24 10.73-9.21.5-18.56.16-27.8.15-.74-3.66-.91-7.22.05-10.86zM295.23 15.62c9.3-.22 18.69-.18 28 0 .73 3.82.75 7.01-.01 10.83-9.35.18-18.81.21-28.15-.02-.72-3.63-.95-7.22.16-10.81zM338.75 16.11c6.41-.26 12.84-.03 19.25-.12 2.83.04 5.82-.22 8.6.34 1.07 3.26 1.12 7.1 0 10.35-2.12.49-4.44.38-6.6.41-7.1-.06-14.19.01-21.29-.06-.83-3.67-1.04-7.26.04-10.92zM483.94 16.18c5.33-.43 10.72-.07 16.06-.18 3.84.09 7.83-.31 11.63.3 1.12 3.25 1.16 7.15.01 10.4-9.18.83-18.65.16-27.89.33-.7-3.52-1.3-7.44.19-10.85zM556.69 15.63c14.23-.25 28.5-.17 42.73-.03.47 3.19 1.48 8.02-.52 10.81-14.04.33-28.2.14-42.26.08-.74-3.66-.91-7.22.05-10.86zM630.23 15.62c9.3-.22 18.69-.18 28 0 .73 3.82.75 7.01-.01 10.83-9.35.18-18.81.21-28.15-.02-.72-3.63-.95-7.22.16-10.81zM689.42 15.63c9.31-.25 18.68-.17 28-.03.47 3.19 1.48 8.02-.52 10.81-4.94.38-9.94.06-14.9.15-4.13-.09-8.35.27-12.45-.22-1.35-3.37-.97-7.26-.13-10.71zM733.48 15.63c9.32-.25 18.68-.16 28-.04.62 3.63 1.21 7.16-.17 10.71-4.37.58-8.9.15-13.31.26-4.78-.12-9.66.31-14.41-.23-1.31-3.39-.96-7.24-.11-10.7zM103.94 30.36c5.33-.42 10.72-.07 16.06-.18 3.82.09 7.76-.29 11.54.28.96 2.5 1.65 9-.62 10.63-9.02.5-18.23.16-27.28.13-.57-3.41-1.26-7.63.3-10.86zM205.2 30.31c.63 3.66 1.15 7.17-.23 10.75-4.94.56-10 .13-14.97.25-4.23-.11-8.61.34-12.8-.32-1.15-3.51-.88-7.05-.08-10.6 9.32-.4 18.74-.23 28.08-.08zM221.94 30.36c5.33-.42 10.72-.07 16.06-.18 3.81.09 7.76-.28 11.54.28.96 2.5 1.65 9-.62 10.63-9.02.5-18.23.16-27.28.13-.57-3.41-1.26-7.63.3-10.86zM323.2 30.31c.63 3.66 1.15 7.17-.23 10.75-4.94.56-10 .13-14.97.25-4.23-.11-8.61.34-12.8-.32-1.15-3.51-.88-7.05-.08-10.6 9.32-.4 18.74-.23 28.08-.08zM556.94 30.36c5.33-.42 10.72-.07 16.06-.17 13.71.08 27.45-.19 41.15.14.59 3.66 1.1 7.13-.23 10.71-2.26.37-4.64.29-6.92.3-16.79-.11-33.58.11-50.36-.12-.57-3.41-1.26-7.63.3-10.86zM658.2 30.31c.63 3.66 1.15 7.17-.23 10.75-4.94.56-10 .13-14.97.25-4.23-.11-8.62.34-12.8-.32-1.15-3.51-.88-7.05-.08-10.6 9.32-.4 18.74-.23 28.08-.08zM674.94 30.36c5.33-.42 10.72-.07 16.06-.18 3.82.09 7.76-.29 11.54.28.96 2.5 1.65 9.01-.62 10.63-9.02.5-18.23.16-27.28.13-.57-3.41-1.26-7.63.3-10.86zM776.21 30.31c.62 3.68 1.1 7.14-.21 10.75-4.95.56-10.02.13-15 .25-4.23-.11-8.62.34-12.8-.32-1.15-3.51-.88-7.05-.08-10.6 9.33-.4 18.75-.23 28.09-.08zM10 30.99c21.13.02 42.27 0 63.4.01.58 2.97 1.49 7.22-.36 9.87-1.33.15-2.67.22-4.02.21-21.01-.03-42.02-.03-63.03 0-1.57-.03-3.07-.04-4.6-.38-.98-3.01-.97-6.39-.01-9.4 2.81-.51 5.78-.27 8.62-.31zM338.71 31.12c6.42-.27 12.86-.04 19.29-.13 2.85.04 5.83-.2 8.63.32 1.02 2.98 1.07 6.4 0 9.38-2.13.47-4.46.38-6.63.4-7.11-.06-14.22.01-21.33-.06-.76-3.35-.95-6.58.04-9.91zM483.91 31.18c5.33-.43 10.74-.07 16.09-.18 3.86.09 7.85-.3 11.67.29 1.05 2.99 1.1 6.43 0 9.41-9.2.82-18.69.16-27.96.33-.62-3.29-1.23-6.67.2-9.85zM16.14 45.26c4.34-.54 8.82-.22 13.19-.17.95 3.98.95 6.97-.02 10.94-4.48.05-8.94.12-13.41-.2-.49-3.6-1-7.05.24-10.57zM46.09 45.23c3.34-.43 9.22-.43 12.54.07 1.11 3.25 1.16 7.15.01 10.39-3.68.61-9.52.63-13.19-.03-1-3.24-1-6.99-.04-10.24l.68-.19zM103.76 44.97c6.74-.23 13.5-.02 20.24-.12 2.5.04 5.2-.15 7.64.43 1.03 3.29 1.06 7.08-.06 10.35-2.11.5-4.42.37-6.58.4-7.11-.1-14.22.09-21.32-.14-.81-3.68-.99-7.27.08-10.92zM177.18 45.21c9.23-.76 18.7-.18 27.98-.28.84 3.89.83 7.02.02 10.91-6.38.31-12.79.09-19.18.17-2.88-.03-5.89.18-8.74-.3-1.15-3.32-1.1-7.15-.08-10.5zM221.76 44.97c6.74-.23 13.5-.02 20.24-.12 2.5.04 5.2-.15 7.64.43 1.03 3.29 1.05 7.08-.06 10.35-2.11.5-4.42.37-6.58.4-7.11-.1-14.22.09-21.32-.14-.81-3.68-.99-7.27.08-10.92zM295.19 45.22c9.23-.77 18.69-.18 27.97-.29.84 3.89.83 7.02.02 10.91-6.38.31-12.79.09-19.18.17-2.88-.03-5.88.19-8.73-.3-1.17-3.3-1.12-7.17-.08-10.49zM338.91 45.17c5.67-.42 11.4-.05 17.09-.17 3.49.08 7.16-.3 10.6.33 1.07 3.26 1.12 7.1 0 10.35-2.12.49-4.44.38-6.6.41-7.1-.06-14.19.01-21.29-.06-.69-3.51-1.31-7.47.2-10.86zM483.94 45.18c5.33-.43 10.72-.07 16.06-.18 3.84.09 7.83-.31 11.63.3 1.12 3.25 1.16 7.15.01 10.4-9.18.83-18.65.16-27.89.33-.7-3.52-1.3-7.44.19-10.85zM556.76 44.97c33.78-.18 67.62-.1 101.4-.04.84 3.89.83 7.02.02 10.91-7.38.33-14.79.09-22.18.16-26.43-.07-52.89.15-79.32-.11-.81-3.68-.99-7.27.08-10.92zM674.76 44.97c6.74-.23 13.5-.02 20.24-.12 2.5.04 5.2-.15 7.64.43 1.03 3.29 1.05 7.08-.06 10.35-2.11.5-4.42.37-6.58.4-7.11-.1-14.22.09-21.32-.14-.81-3.68-.99-7.27.08-10.92zM748.19 45.22c9.23-.77 18.7-.18 27.98-.29.82 3.92.82 6.98.02 10.91-6.38.32-12.8.09-19.19.17-2.88-.03-5.88.19-8.73-.3-1.17-3.3-1.12-7.17-.08-10.49zM10 59.99c21.13.02 42.27 0 63.4.01.58 2.97 1.49 7.22-.36 9.87-1.33.15-2.67.22-4.02.21-21.01-.03-42.02-.03-63.03 0-1.57-.03-3.07-.04-4.6-.38-.98-3.01-.97-6.39-.01-9.4 2.81-.51 5.78-.27 8.62-.31zM103.7 59.69c6.42-.29 12.87-.06 19.3-.13 22.49.06 44.99-.12 67.48.09.47 3.1 1.57 8.3-.63 10.88-2.92.32-5.91.14-8.85.17-22.33-.02-44.67-.01-67-.01-3.29-.03-6.64.18-9.91-.17-1.8-2.98-1.09-7.58-.39-10.83zM221.7 59.69c9.31-.25 18.67-.16 27.98-.03.67 3.63 1.28 7.23-.21 10.76-4.09.57-8.34.17-12.47.27-4.96-.1-9.97.25-14.91-.17-1.8-2.98-1.09-7.58-.39-10.83zM295.23 59.68c9.3-.22 18.68-.18 27.98 0 .53 3.35 1.29 7.69-.42 10.8-4.55.48-9.21.11-13.79.21-4.52-.11-9.13.29-13.62-.24-1.45-3.26-1.08-7.4-.15-10.77zM338.71 60.12c6.42-.27 12.86-.04 19.29-.13 2.85.04 5.83-.2 8.63.32 1.02 2.98 1.06 6.4 0 9.38-2.13.47-4.46.38-6.63.4-7.11-.06-14.22.01-21.33-.06-.76-3.35-.95-6.58.04-9.91zM483.91 60.18c6-.44 12.07-.05 18.09-.19 3.19.05 6.52-.23 9.67.3 1.05 2.99 1.1 6.43 0 9.41-7.79.83-15.84.14-23.69.38-1.38-.3-4.36.64-4.48-1.36-.75-2.69-.71-5.95.41-8.54zM556.7 59.69c9.31-.25 18.67-.16 27.98-.03.67 3.63 1.28 7.23-.21 10.76-4.09.57-8.34.17-12.47.27-4.96-.1-9.97.25-14.91-.17-1.8-2.99-1.09-7.58-.39-10.83zM600.89 59.76c4-.42 8.09-.14 12.11-.2 15.07.07 30.15-.15 45.21.12.53 3.35 1.29 7.69-.42 10.8-2.55.35-5.21.21-7.79.22-16.43-.1-32.87.15-49.3-.13-.64-3.66-1.15-7.22.19-10.81zM674.7 59.69c6.75-.29 13.54-.06 20.3-.13 27.07.08 54.16-.15 81.23.12.49 3.36 1.3 7.69-.46 10.81-1.23.15-2.48.23-3.73.22-29.01-.04-58.03-.01-87.04-.02-3.29-.03-6.64.18-9.91-.17-1.8-2.99-1.09-7.58-.39-10.83zM16.14 74.26c4.34-.54 8.82-.22 13.19-.17.95 3.98.95 6.97-.02 10.94-4.48.05-8.94.12-13.41-.2-.49-3.6-1-7.05.24-10.57zM46.09 74.23c3.32-.43 9.23-.43 12.54.07 1.11 3.25 1.16 7.15.01 10.39-3.68.61-9.52.63-13.19-.03-1-3.22-1-7-.04-10.24l.68-.19zM103.96 74.42c5.32-.42 10.71-.07 16.04-.17 3.81.08 7.74-.28 11.52.26 1 2.68 1.66 8.67-.55 10.67-9.06.43-18.26.16-27.34.1-.55-3.38-1.27-7.69.33-10.86zM221.96 74.42c5.32-.42 10.71-.07 16.04-.17 3.81.08 7.74-.28 11.52.26 1 2.68 1.66 8.67-.55 10.67-9.06.43-18.26.16-27.34.1-.55-3.38-1.27-7.69.33-10.86zM323.2 74.37c.79 3.86.77 7.01 0 10.88-7.06.27-14.14.05-21.2.15-2.23-.02-4.66.14-6.83-.43-1.11-3.42-.86-7.08-.03-10.53 9.32-.38 18.73-.22 28.06-.07zM338.75 74.12c6.41-.27 12.84-.04 19.25-.13 2.83.04 5.8-.21 8.58.33 1.28 3.68.83 7.23.07 10.95-9.31.17-18.7.17-28.01.01-.73-3.76-.97-7.45.11-11.16zM483.95 74.18c5.32-.43 10.71-.07 16.05-.18 3.84.09 7.82-.3 11.62.29.9 2.62 1.68 9.11-.64 10.88-9.03.46-18.23.16-27.29.11-.61-3.61-1.23-7.62.26-11.1zM556.96 74.42c5.32-.42 10.71-.07 16.04-.17 3.81.08 7.74-.28 11.52.26 1 2.68 1.66 8.66-.55 10.67-9.06.43-18.26.17-27.34.1-.55-3.38-1.27-7.69.33-10.86zM624 74.24c11.4.1 22.81-.15 34.2.13.79 3.86.77 7.01 0 10.88-14.24.23-28.54.17-42.78.03-.66-3.67-1.15-7.11.09-10.73 2.75-.51 5.69-.27 8.49-.31zM674.96 74.42c5.32-.42 10.71-.07 16.04-.17 3.81.08 7.74-.28 11.52.26 1 2.67 1.66 8.67-.55 10.67-9.06.43-18.26.16-27.34.1-.55-3.38-1.27-7.69.33-10.86zM776.22 74.37c.76 3.9.75 6.98-.01 10.88-7.06.27-14.14.05-21.21.15-2.23-.02-4.66.14-6.83-.43-1.11-3.42-.86-7.08-.03-10.53 9.33-.38 18.74-.22 28.08-.07zM338.78 88.12c6.73-.27 13.48-.05 20.22-.12 27.04.08 54.11-.16 81.15.12.82 3.98 1.02 7.94-.15 11.88H338.74c-.89-3.96-1.09-7.94.04-11.88zM103.78 89.04c6.4-.25 12.82-.02 19.22-.12 2.83.04 5.82-.18 8.61.38 1.16 3.49 1.01 7.23-.15 10.7h-27.75c-.84-3.68-1.04-7.31.07-10.96zM236.4 89.29c1.52-.32 3.04-.35 4.59-.37 22.46.05 44.93-.02 67.39.04.95 3.97 1 7.08 0 11.04h-71.85c-1.04-3.51-1.23-7.19-.13-10.71zM461 88.98c26.72.13 53.46-.16 80.17.15.76 3.65.94 7.25-.12 10.87h-86.62c-.81-3.6-1.22-7.11-.02-10.7 2.13-.42 4.42-.31 6.59-.32zM556.78 89.04c6.4-.25 12.82-.02 19.22-.12 2.83.04 5.82-.18 8.61.38 1.16 3.49 1.01 7.23-.15 10.7h-27.75c-.85-3.67-1.03-7.31.07-10.96zM630.05 89.21c9.33-.53 18.8-.3 28.14-.11.76 3.67.94 7.27-.13 10.9h-27.85c-.93-3.76-1.01-7.01-.16-10.79zM674.78 89.04c6.4-.25 12.82-.02 19.22-.12 2.83.04 5.82-.18 8.61.38 1.16 3.49 1.01 7.23-.15 10.7h-27.75c-.85-3.67-1.03-7.31.07-10.96zM748.05 89.21c9.33-.52 18.81-.3 28.15-.11.75 3.71.91 7.22-.12 10.9h-27.87c-.93-3.76-1.01-7.01-.16-10.79z"/></svg></a>
      <button class="v-save" type="button" aria-label="Jaa" aria-expanded="false"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 13V2.5M6 6.2l4-4 4 4M4 10v7h12v-7" stroke="currentColor" stroke-width="2" fill="none"/></svg></button>
      <div class="v-menu" hidden><button class="v-link" type="button">Jaa linkki tähän sivuun</button><button class="v-pic" type="button">Jaa kuvana</button></div>
      <button class="v-pause" type="button" aria-label="Tauko"><svg viewBox="0 0 20 20" aria-hidden="true"><path fill="currentColor" d=""/></svg></button>
      <a class="v-x" href="/" aria-label="Sulje"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 4l12 12M16 4L4 16" stroke="currentColor" stroke-width="2" fill="none"/></svg></a>
    </div>
    <button class="v-tap v-prev" type="button" aria-label="Edellinen"></button>
    <button class="v-tap v-next" type="button" aria-label="Seuraava"></button>
    <section class="v-slide" data-c="#20ffa7" data-s="5" aria-label="1/38">
      <div class="v-art"><span class="fig" style="--s:66">20&#10;26</span></div>
      <h1 class="up">Pulinan vuosi</h1><p class="t up" style="--i:2">Näin kanavalla pulistiin <b>1.1.–22.12.2026</b>.</p>
    </section>
    <section class="v-slide" data-c="#8fd9ff" data-s="8" aria-label="2/38">
      <div class="v-art"><span class="fig" style="--s:29.5">00:00</span><ul class="chat"><li class="up" style="--i:2"><b>&lt;Nillidan&gt;</b>kauhee pauke</li><li class="up" style="--i:3"><b>&lt;Wotac&gt;</b>hyvää uutta vuotta</li><li class="up" style="--i:4"><b>&lt;Doffi&gt;</b>olispa tämä vuos parempi kun viimevuosi. :)</li></ul></div>
      <h2 class="up">Vuosi 2026 aloitettiin paukkeella</h2><p class="t up" style="--i:2">Nillidan kirjoitti vuoden ensimmäisen rivin heti puoliltaöin.</p>
    </section>
    <section class="v-slide" data-c="#20ffa7" data-s="8" aria-label="3/38">
      <div class="v-art"><span class="fig" style="--s:45">319&#10;188</span><ul class="years"></ul></div>
      <h2 class="up">Kanavalla innostuttiin taas kirjoittamaan</h2><p class="t up" style="--i:2">Tänä vuonna kirjoitettiin <b>319188</b> riviä, <b>68 %</b> enemmän kuin viime vuonna. Edellisen kerran rivimäärä kasvoi vuonna <b>2020</b>.</p>
    </section>
    <section class="v-slide" data-c="#ffc857" data-s="8" aria-label="4/38">
      <div class="v-art"><div class="weeks"></div><p class="months"><span>tammikuu</span><span>kesäkuu</span><span>joulukuu</span></p></div>
      <h2 class="up">Maaliskuussa pulistiin eniten</h2><p class="t up" style="--i:2">Rivejä kertyi <b>53150</b>. Vuoden vilkkain päivä oli lauantai <b>21.3.</b>, jolloin niitä tuli <b>3075</b>.</p>
    </section>
    <section class="v-slide" data-c="#a78bfa" data-s="8" aria-label="5/38">
      <div class="v-art"><div class="clock"><svg viewBox="0 0 100 100" aria-hidden="true"></svg><span class="fig" style="--s:25">21</span></div></div>
      <h2 class="up">Kello 21 pulistiin vilkkaimmin</h2><p class="t up" style="--i:2">Klo <b>21–22</b> kirjoitettiin <b>36019</b> riviä, keskimäärin <b>101</b> illassa. Hiljaisin tunti alkaa viideltä aamulla.</p>
    </section>
    <section class="v-slide" data-c="#3bf0e4" data-s="8" aria-label="6/38">
      <div class="v-art"><ul class="top"><li><p><b>mustikkasoppa</b><span>52631</span></p><i style="width:100.0%;--i:0"></i></li><li><p><b>samiy</b><span>34911</span></p><i style="width:66.3%;--i:1"></i></li><li><p><b>snowfake</b><span>28606</span></p><i style="width:54.4%;--i:2"></i></li><li><p><b>kuolematon</b><span>21236</span></p><i style="width:40.3%;--i:3"></i></li><li><p><b>Scaha</b><span>19341</span></p><i style="width:36.7%;--i:4"></i></li></ul></div>
      <h2 class="up">Rivejä kirjoitettiin ahkerasti</h2><p class="t up" style="--i:2">Nämä <b>5</b> kirjoittivat eniten. kummitus kirjoitti <b>32511</b> riviä, mutta botteja ei lasketa mukaan.</p>
    </section>
    <section class="v-slide" data-c="#5cc8ff" data-s="8" aria-label="7/38">
      <div class="v-art"><div class="days" aria-hidden="true"></div></div>
      <h2 class="up">Paikalla oltiin joka päivä</h2><p class="t up" style="--i:2">Vuodesta on kulunut <b>356</b> päivää, ja mustikkasoppa on kirjoittanut kanavalle niistä jokaisena.</p>
    </section>
    <section class="v-slide" data-c="#ff8fc7" data-s="9" aria-label="8/38">
      <div class="v-art"><span class="fig" style="--s:70">18</span><ul class="chat"><li class="up" style="--i:2"><b>&lt;mustikkasoppa&gt;</b>pikainen puskahuutelu: Pulina täytti tänään 18 vuotta, eli täysi-ikä on saavutettu</li><li class="up" style="--i:3"><b>&lt;t0iska&gt;</b>onnea pulina!</li><li class="up" style="--i:4"><b>&lt;Nillidan&gt;</b>äkkiä kummitus känniin</li></ul></div>
      <h2 class="up">Täysi-ikäisyyttä juhlittiin</h2><p class="t up" style="--i:2">Kanava perustettiin <b>8.4.2008</b>.</p>
    </section>
    <section class="v-slide" data-c="#20ffa7" data-s="11" aria-label="9/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;golffi&gt;</b>mustikkasoppa: onko vieraita tulossa?</li><li class="up" style="--i:3"><b>&lt;rolle&gt;</b>Vieraita? meille? lol</li><li class="up" style="--i:4"><b>&lt;golffi&gt;</b>no tuttuja sitten?</li><li class="up" style="--i:5"><b>&lt;rolle&gt;</b>Tuttuja? meille? lol</li></ul><ul class="chat"><li class="up" style="--i:2"><b>&lt;golffi&gt;</b>Samiy: onneaa, täytätkö vuosia?</li><li class="up" style="--i:3"><b>&lt;samiy&gt;</b>kyllä, sitä synttärit meinaa</li><li class="up" style="--i:4"><b>&lt;golffi&gt;</b>ARVASIN!</li></ul></div>
      <h2 class="up">Näille naurettiin</h2>
    </section>
    <section class="v-slide" data-c="#3bf0e4" data-s="8" aria-label="10/38">
      <div class="v-art"><ul class="top"><li><p><b>mustikkasoppa ja samiy</b><span>2245</span></p><i style="width:100.0%;--i:0"></i></li><li><p><b>kuolematon ja t0iska</b><span>1884</span></p><i style="width:83.9%;--i:1"></i></li><li><p><b>Scaha ja snowfake</b><span>1732</span></p><i style="width:77.1%;--i:2"></i></li><li><p><b>kuolematon ja snowfake</b><span>1318</span></p><i style="width:58.7%;--i:3"></i></li><li><p><b>golffi ja milla</b><span>1122</span></p><i style="width:50.0%;--i:4"></i></li></ul></div>
      <h2 class="up">Kavereita puhuteltiin nimeltä</h2><p class="t up" style="--i:2">Näin monta kertaa nämä parit puhuttelivat toisiaan.</p>
    </section>
    <section class="v-slide" data-c="#5cc8ff" data-s="11" aria-label="11/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;Nillidan&gt;</b>kummitus: hei mun talo on tulessa mitä mä teen!!!</li><li class="up" style="--i:3"><b style="color:#fc0367">&lt;kummitus&gt;</b>Nillidan: Pistä se hammasharja lataukseen ja juokse ulos!</li><li class="up" style="--i:4"><b>&lt;Wotac&gt;</b>joo voit soittaa 112 mutta pistät silti harjan ensin lataukseen</li><li class="up" style="--i:5"><b>&lt;Nillidan&gt;</b>talo voi palaa mutta hampaathan prkl pestään</li></ul></div>
      <h2 class="up">Kanavalla annettiin paloturvallisuusohjeita</h2><p class="t up" style="--i:2">Keskustelu käytiin <b>30.9.</b>, kun Nillidan pakkasi matkalle.</p>
    </section>
    <section class="v-slide" data-c="#5cc8ff" data-s="8" aria-label="12/38">
      <div class="v-art"><ul class="top"><li><p><b>Kietu</b><span>1421</span></p><i style="width:100.0%;--i:0"></i></li><li><p><b>snowfake</b><span>1209</span></p><i style="width:85.1%;--i:1"></i></li><li><p><b>Scaha</b><span>560</span></p><i style="width:39.4%;--i:2"></i></li><li><p><b>AnReal</b><span>450</span></p><i style="width:31.7%;--i:3"></i></li><li><p><b>rolle</b><span>436</span></p><i style="width:30.7%;--i:4"></i></li></ul></div>
      <h2 class="up">Linkkejä jaettiin</h2><p class="t up" style="--i:2">Niitä tuli <b>6671</b>, joista <b>1352</b> vei YouTubeen. Nämä <b>5</b> jakoivat eniten.</p>
    </section>
    <section class="v-slide" data-c="#ff8fc7" data-s="8" aria-label="13/38">
      <div class="v-art"><ul class="top"><li><p><b>snowfake</b><span>405</span></p><i style="width:100.0%;--i:0"></i></li><li><p><b>Kietu</b><span>228</span></p><i style="width:56.3%;--i:1"></i></li><li><p><b>Scaha</b><span>220</span></p><i style="width:54.3%;--i:2"></i></li><li><p><b>rolle</b><span>152</span></p><i style="width:37.5%;--i:3"></i></li><li><p><b>Wotac</b><span>99</span></p><i style="width:24.4%;--i:4"></i></li></ul></div>
      <h2 class="up">Kuvia jaettiin</h2><p class="t up" style="--i:2">Niitä tuli <b>1592</b>. Nämä <b>5</b> jakoivat eniten.</p>
    </section>
    <section class="v-slide" data-c="#8fd9ff" data-s="12" aria-label="14/38">
      <div class="v-art"><span class="fig" style="--s:40">25 m</span><ul class="chat"><li class="up" style="--i:2"><b>&lt;snowfake&gt;</b>unohdin liiteriin sähköjohdon kii ja lähin kauppaan</li><li class="up" style="--i:3"><b>&lt;snowfake&gt;</b>ihmettelin et mitä piruu tossa vähän matkan päässä oleva kuituasentaja ny huitoo nii saakelisti, et juu moroo morooo vaa sulleki</li><li class="up" style="--i:4"><b>&lt;snowfake&gt;</b>sit kuitenki pysähdyin ni jaa 25m sähköjohto laahaa auton perästä :D</li><li class="up" style="--i:5"><b>&lt;mustikkasoppa&gt;</b>Autosta tuli iso hiiri</li></ul></div>
      <h2 class="up">Kauppaan lähdettiin johto perässä</h2>
    </section>
    <section class="v-slide" data-c="#ffc857" data-s="10" aria-label="15/38">
      <div class="v-art"><span class="fig" style="--s:29.5">02:17</span><ul class="chat"><li class="up" style="--i:2"><b>&lt;Bro&gt;</b>mikset syö niitä valmiit patonkeja heti sit</li><li class="up" style="--i:3"><b>&lt;snowfake&gt;</b>oikee haluu vängätä ni näyttää saavan taistelua aikaiseksi patongeistakin</li><li class="up" style="--i:4"><b>&lt;Scaha&gt;</b>hyvä lapset tapelkaa.. saatte tikkarit</li><li class="up" style="--i:5"><b>&lt;Portsari&gt;</b>Patongeista saa väitellä, mutta pidetään se leivissä eikä toisissa.</li></ul></div>
      <h2 class="up">Vuoden riita käytiin patongeista</h2><p class="t up" style="--i:2">Bro lensi kanavalta <b>15.12</b>. minuuttia myöhemmin.</p>
    </section>
    <section class="v-slide" data-c="#a78bfa" data-s="10" aria-label="16/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;tarkkko&gt;</b>idlaa tai ole hiljaa saatana</li><li class="up" style="--i:3"><b>&lt;kuolematon&gt;</b>eiks oo vähä kanavan idea et tääl jutellaan</li><li class="up" style="--i:4"><b>&lt;Scaha&gt;</b>ei ole</li><li class="up" style="--i:5"><b>&lt;Scaha&gt;</b>mieti nyt vähän kanavan nimeäkin</li><li class="up" style="--i:6"><b>&lt;kuolematon&gt;</b>totta</li><li class="up" style="--i:7"><b>&lt;kuolematon&gt;</b>miten erehdyin</li><li class="up" style="--i:8"><b>&lt;Scaha&gt;</b>ei pulista turhia</li></ul></div>
      <h2 class="up">Pulinaa käskettiin olemaan hiljaa</h2><p class="t up" style="--i:2">Keskustelu käytiin <b>2.4</b>. klo <b>00.01</b>. Kello <b>00.08</b> t0iska potkaisi hiljaisuuden ystävän ulos.</p>
    </section>
    <section class="v-slide" data-c="#fc0367" data-s="13" aria-label="17/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;Halkomahooli&gt;</b>kummitus: käyppäs herättämässä rolle ja lapset</li><li class="up" style="--i:3"><b style="color:#fc0367">&lt;kummitus&gt;</b>muista että lupasin olla kiltisti näin äitienpäivänä</li><li class="up" style="--i:4"><b>&lt;Halkomahooli&gt;</b>kummitus: se kiltteyslupaus koski vain äitejä. Rolle ei ole äiti</li><li class="up" style="--i:5"><b style="color:#fc0367">&lt;kummitus&gt;</b>Aivan totta, porsaanreikä löytyi! Taidanpa siis käydä rymistelemässä vähän kattiloita ja vetämässä Rollen varpaista</li></ul></div>
      <h2 class="up">kummitusta yllytettiin äitienpäivänä</h2>
    </section>
    <section class="v-slide" data-c="#20ffa7" data-s="9" aria-label="18/38">
      <div class="v-art"><span class="fig" style="--s:36">94</span><ul class="top"><li><p><b>Portsari</b><span>51</span></p><i style="width:100.0%;--i:0"></i></li><li><p><b>t0iska</b><span>19</span></p><i style="width:37.3%;--i:1"></i></li><li><p><b>mustikkasoppa</b><span>12</span></p><i style="width:23.5%;--i:2"></i></li><li><p><b>rolle</b><span>10</span></p><i style="width:19.6%;--i:3"></i></li><li><p><b>mann</b><span>2</span></p><i style="width:3.9%;--i:4"></i></li></ul></div>
      <h2 class="up">Näin monta kickiä jaettiin</h2><p class="t up" style="--i:2">Niistä <b>28</b> osui roskapostibotteihin. Kanavan vakioista useimmin lensi snowfake, <b>6</b> kertaa.</p>
    </section>
    <section class="v-slide" data-c="#8fd9ff" data-s="9" aria-label="19/38">
      <div class="v-art"><ul class="quotes"><li class="up" style="--i:1">tuu takas viiden minuutin päästä jos haluat<span>mann 9.4.</span></li><li class="up" style="--i:2">mene pois, ei tarvita pöpöjä<span>mann 11.2.</span></li><li class="up" style="--i:3">tässä sulle artikkelia<span>t0iska 10.4.</span></li><li class="up" style="--i:4">eiköhän se riitä sitte<span>t0iska 9.3.</span></li><li class="up" style="--i:5">Heippa<span>rolle 23.2.</span></li></ul></div>
      <h2 class="up">Ulos saateltiin näillä sanoilla</h2>
    </section>
    <section class="v-slide" data-c="#ff8fc7" data-s="10" aria-label="20/38">
      <div class="v-art"><span class="fig" style="--s:40">8</span><ul class="chat"><li class="up" style="--i:2"><b>&lt;mustikkasoppa&gt;</b>jessus sentään</li><li class="up" style="--i:3"><b>-!-</b>pulisija22 was kicked from #pulina by rolle [Painu sinäkin vittuun]</li><li class="up" style="--i:4"><b>&lt;mustikkasoppa&gt;</b>!rj</li><li class="up" style="--i:5"><b style="color:#fc0367">&lt;kummitus&gt;</b>eilen soittivat</li><li class="up" style="--i:6"><b>&lt;mustikkasoppa&gt;</b>oisko Smallville ja päivällinen :3</li></ul></div>
      <h2 class="up">Häiriköt potkittiin ulos 8 minuutissa</h2><p class="t up" style="--i:2">He vyöryivät kanavalle <b>3.5</b>. klo <b>16.16</b>, ja kickejä tarvittiin <b>8</b>. Minuutti viimeisen jälkeen elämä jatkui.</p>
    </section>
    <section class="v-slide" data-c="#ffc857" data-s="11" aria-label="21/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;snowfake&gt;</b>sit koitin vähä eri paikkaa et oisko täällä, hei joku murisee</li><li class="up" style="--i:3"><b>&lt;snowfake&gt;</b>ni perskeles kävi kurkkuun kii ja tappo mut :D</li><li class="up" style="--i:4"><b>&lt;snowfake&gt;</b>reilu peli, olin toki tulossa ampuu sen</li><li class="up" style="--i:5"><b>&lt;snowfake&gt;</b>2-0 pantterille</li></ul><ul class="chat"><li class="up" style="--i:2"><b>&lt;snowfake&gt;</b>ei perse, jorma jäi junan alle</li><li class="up" style="--i:3"><b>&lt;Scaha&gt;</b>hyvä ettei perse</li></ul></div>
      <h2 class="up">Red Dead Redemptionissa kuoltiin</h2><p class="t up" style="--i:2">Jorma oli snowfaken hevonen.</p>
    </section>
    <section class="v-slide" data-c="#a78bfa" data-s="10" aria-label="22/38">
      <div class="v-art"><span class="fig" style="--s:49">155</span><ul class="chat"><li class="up" style="--i:2"><b>&lt;Variable_Parrot&gt;</b>Hi Guys! It's Madeleine […]! Just thought I'd leave my number here in case you're lonely ;) .</li><li class="up" style="--i:3"><b>&lt;ThatLurker&gt;</b>mutta koskaan se ei sitä numeroa jätä :-(</li></ul></div>
      <h2 class="up">Madeleine nähtiin 155 kertaa</h2><p class="t up" style="--i:2">Roskapostibotti palasi <b>16.4.–20.11</b>. aina uudella nimimerkillä.</p>
    </section>
    <section class="v-slide" data-c="#5cc8ff" data-s="8" aria-label="23/38">
      <div class="v-art"><span class="fig" style="--s:36">1982</span><ul class="chat"><li class="up" style="--i:2"><b>&lt;Unkka&gt;</b>:)</li><li class="up" style="--i:3"><b>&lt;Unkka&gt;</b>nams</li><li class="up" style="--i:4"><b>&lt;Unkka&gt;</b>:(</li><li class="up" style="--i:5"><b>&lt;Unkka&gt;</b>kamla</li><li class="up" style="--i:6"><b>&lt;Unkka&gt;</b>huhu</li></ul></div>
      <h2 class="up">Ovesta kuljettiin ahkerasti</h2><p class="t up" style="--i:2">Unkka tuli kanavalle <b>1982</b> kertaa. Rivejä Unkalta tuli <b>1099</b>, eli vähemmän kuin saapumisia.</p>
    </section>
    <section class="v-slide" data-c="#ff8fc7" data-s="12" aria-label="24/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;milla&gt;</b>löysin sopivan miehen siskon majatalosta. se oli vaa siin eteisessä ni kysyin et saanks mä tän takan edustalle makkaranpaistojakkaraksi</li><li class="up" style="--i:3"><b>&lt;Scaha&gt;</b>mies makkaranpaistojakkaraksi ja nyt pöydän alla?</li><li class="up" style="--i:4"><b>&lt;Scaha&gt;</b>onko helppohoitoinen?</li><li class="up" style="--i:5"><b>&lt;Wotac&gt;</b>ainakin tosi matala</li></ul><ul class="chat"><li class="up" style="--i:2"><b>&lt;Setsu&gt;</b>ratikassa oli nainen jonka naama oli ihan veressä</li><li class="up" style="--i:3"><b>&lt;la_mettrie&gt;</b>ehkä se oli tullut hammaslääkäristä</li></ul></div>
      <h2 class="up">Nämä myös nauratti</h2>
    </section>
    <section class="v-slide" data-c="#3bf0e4" data-s="9" aria-label="25/38">
      <div class="v-art"><ul class="quotes"><li class="up" style="--i:1">Ah, nyt vihdoin on pulinassa pulinaa<span>Trumppo 12.7.</span></li><li class="up" style="--i:2">vieläks tääl on aktiivisuutta ollu joskus 2014 viimeks<span>bryean 9.2.</span></li><li class="up" style="--i:3">niin surkea tuo webchatin käyttis<span>john1 1.2.</span></li><li class="up" style="--i:4">part #pulina<span>lechal 14.5.</span></li><li class="up" style="--i:5">voi juku<span>pilkku|2 25.9.</span></li></ul></div>
      <h2 class="up">Yhden rivin jälkeen hiljennyttiin</h2><p class="t up" style="--i:2"><b>74</b> nimimerkkiä kirjoitti koko vuonna vain yhden rivin. Tässä <b>5</b> niistä.</p>
    </section>
    <section class="v-slide" data-c="#ff8fc7" data-s="7" aria-label="26/38">
      <div class="v-art"><span class="fig" style="--s:35">vai&#10;niin</span></div>
      <h2 class="up">Näin vastattiin kaikkeen</h2><p class="t up" style="--i:2">samiy kirjoitti sen vuoden aikana <b>522</b> kertaa.</p>
    </section>
    <section class="v-slide" data-c="#8fd9ff" data-s="12" aria-label="27/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;Marienbad&gt;</b>god tier kaupunki</li><li class="up" style="--i:3"><b>&lt;Marienbad&gt;</b>mut en oo ikinä asunu siellä</li><li class="up" style="--i:4"><b>&lt;Wotac&gt;</b>"turku on mahtava kaupunki, en siis oo ikinä käyny tai nähny ees kuvaa mutta tosi mukavia ihmisiä, en tosin tunne ainuttakaan, myöskin jyväskylä on mahtava paikka, muutin kiireesti pois sieltä"</li><li class="up" style="--i:5"><b>&lt;Marienbad&gt;</b>aiheellinen kuitti</li></ul></div>
      <h2 class="up">Turkua kehuttiin</h2>
    </section>
    <section class="v-slide" data-c="#ffc857" data-s="10" aria-label="28/38">
      <div class="v-art"><span class="fig" style="--s:36">AAAA</span><ul class="chat"><li class="up" style="--i:2"><b>&lt;kuolematon&gt;</b>MÄ OLEN TÄÄLLÄ 3 PÄIVÄÄ SINUA HUUDELLUT</li><li class="up" style="--i:3"><b>&lt;kuolematon&gt;</b>MIKSEI T0ISKA OLE VIELÄKÄÄN TÄÄLLÄ</li><li class="up" style="--i:4"><b>&lt;kuolematon&gt;</b>OMG UUSIMMAT TEMPARIJAKSOT ON TULLU</li></ul></div>
      <h2 class="up">Välillä huudettiin</h2><p class="t up" style="--i:2">Eniten huusi kuolematon: <b>91</b> riviä kokonaan isoilla kirjaimilla.</p>
    </section>
    <section class="v-slide" data-c="#20ffa7" data-s="8" aria-label="29/38">
      <div class="v-art"><ul class="top"><li><p><b>snowfake</b><span>545</span></p><i style="width:100.0%;--i:0"></i></li><li><p><b>kuolematon</b><span>539</span></p><i style="width:98.9%;--i:1"></i></li><li><p><b>Kietu</b><span>437</span></p><i style="width:80.2%;--i:2"></i></li><li><p><b>mustikkasoppa</b><span>364</span></p><i style="width:66.8%;--i:3"></i></li><li><p><b>Scaha</b><span>335</span></p><i style="width:61.5%;--i:4"></i></li></ul></div>
      <h2 class="up">Kanavalla kiroiltiin</h2><p class="t up" style="--i:2">Kirosana löytyy <b>3978</b> riviltä. Perkele kuului useimmin Nillidanilta, <b>55</b> kertaa.</p>
    </section>
    <section class="v-slide" data-c="#fc0367" data-s="13" aria-label="30/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;golffi&gt;</b>Kummitus: saadaanko yxsi jääkiekkoaiheinen vitsi? Kiitos</li><li class="up" style="--i:3"><b style="color:#fc0367">&lt;kummitus&gt;</b>golffi: Miksi jääkiekkoilijat eivät käytä laseja? Koska heillä on jo kaksi syöttöä alla!</li><li class="up" style="--i:4"><b>&lt;golffi&gt;</b>Kummitus: voin olla tymä, kun en ymmärtänyt vitsiä. Selitätkö?</li><li class="up" style="--i:5"><b>&lt;rolle&gt;</b>Tuo kummituksen vitsi oli kyllä ihan paska :D</li><li class="up" style="--i:6"><b>&lt;rolle&gt;</b>kummitus: Paska jenkkibotti</li></ul></div>
      <h2 class="up">kummitukselta pyydettiin vitsi</h2>
    </section>
    <section class="v-slide" data-c="#8fd9ff" data-s="10" aria-label="31/38">
      <div class="v-art"><ul class="awards"><li><p><span>Yökyöpeli</span><b>snowfake</b><span>riviä klo 1–5</span></p><span class="fig" style="--s:13">2029</span></li><li><p><span>Aamuvirkku</span><b>mustikkasoppa</b><span>riviä klo 5–8</span></p><span class="fig" style="--s:13">1165</span></li><li><p><span>Päivän avaaja</span><b>AnReal</b><span>aamuna ensimmäisenä</span></p><span class="fig" style="--s:13">115</span></li><li><p><span>Viimeinen sana</span><b>samiy</b><span>iltana viimeisenä</span></p><span class="fig" style="--s:13">53</span></li><li><p><span>Kahvinkeittäjä</span><b>BuddhaD</b><span>kertaa !kahvi</span></p><span class="fig" style="--s:13">204</span></li></ul></div>
      <h2 class="up">Valvomisesta palkittiin</h2>
    </section>
    <section class="v-slide" data-c="#3bf0e4" data-s="10" aria-label="32/38">
      <div class="v-art"><ul class="awards"><li><p><span>Hymyilijä</span><b>t0iska</b><span>riveistä sisälsi :D</span></p><span class="fig" style="--s:13">33 %</span></li><li><p><span>Kyselijä</span><b>golffi</b><span>riveistä kysymyksiä</span></p><span class="fig" style="--s:13">16 %</span></li><li><p><span>Kolme pistettä</span><b>Nashua</b><span>riveistä</span></p><span class="fig" style="--s:13">33 %</span></li><li><p><span>Logien arpoja</span><b>samiy</b><span>kertaa !rj</span></p><span class="fig" style="--s:13">2290</span></li><li><p><span>Sydämet</span><b>kuolematon</b><span>riviä &lt;3</span></p><span class="fig" style="--s:13">381</span></li></ul></div>
      <h2 class="up">Kirjoitustyylistä palkittiin</h2>
    </section>
    <section class="v-slide" data-c="#a78bfa" data-s="12" aria-label="33/38">
      <div class="v-art"><ul class="chat"><li class="up" style="--i:2"><b>&lt;snowfake&gt;</b>ku kysyt että moi missä on vessa, ni vastaus "no, onko vessaa olemassa, hah, oletko miettinyt oletko sinäkin vain eeppisen tyhjyyden vessan ilmentymä"</li><li class="up" style="--i:3"><b>&lt;snowfake&gt;</b>"eiku oikeesti kusihätä missä se vessa on?" "ei vaan kusihätä on mielen tila"</li><li class="up" style="--i:4"><b>&lt;samiy&gt;</b>joo-o</li></ul></div>
      <h2 class="up">Zeniin tutustuttiin</h2><p class="t up" style="--i:2">snowfake kuunteli helmikuussa äänikirjaa zen-meditaatiosta.</p>
    </section>
    <section class="v-slide" data-c="#ffc857" data-s="10" aria-label="34/38">
      <div class="v-art"><span class="fig" style="--s:29.5">oispa</span><ul class="oispa"><li class="up" style="--i:2">pizza<span>samiy</span></li><li class="up" style="--i:3">marsuja<span>milla</span></li><li class="up" style="--i:4">joku uus legopaketti :D<span>mustikkasoppa</span></li><li class="up" style="--i:5">joku hieno tekoäly oka kertois mite pitää elää :D<span>snowfake</span></li></ul></div>
      <h2 class="up">Kaikenlaista toivottiin</h2><p class="t up" style="--i:2">Vuoden sana oispa esiintyi <b>1112</b> rivillä.</p>
    </section>
    <section class="v-slide" data-c="#20ffa7" data-s="8" aria-label="35/38">
      <div class="v-art"><ul class="counts"><li><b>:D</b><span class="fig" style="--s:14.5">22008</span></li><li><b>kahvi</b><span class="fig" style="--s:14.5">2433</span></li><li><b>huomenta</b><span class="fig" style="--s:14.5">1866</span></li><li><b>marsu</b><span class="fig" style="--s:14.5">1430</span></li></ul></div>
      <h2 class="up">Näitä sanoja toisteltiin</h2><p class="t up" style="--i:2">Ihmisten kirjoittamista riveistä noin joka kolmastoista sisälsi hymiön :D.</p>
    </section>
    <section class="v-slide" data-c="#fc0367" data-s="13" aria-label="36/38">
      <div class="v-art"><svg class="ghost up" viewBox="0 0 56 60" aria-hidden="true"><defs><pattern id="v-bars" width="56" height="5" patternUnits="userSpaceOnUse"><path d="M0 0h56v3.75H0z" fill="#fc0367"/></pattern></defs><path fill="url(#v-bars)" d="M0 60V28a28 28 0 0 1 56 0v32l-9.3-8-9.4 8-9.3-8-9.3 8-9.4-8z"/><path fill="#fff" d="M12 20h11v15H12zM33 20h11v15H33z"/><path fill="#015adc" d="M17 25h6v7h-6zM38 25h6v7h-6z"/></svg><p class="tale up" style="--i:3">”Veikkaan, että se on joku robotti, joka huutaa tyhjille seinille jotain geneeristä sääpäivitystä. Tai sit mustikkasoppa toteaa viimeisenä: ’oho, kauramaito loppui’ ja sammuttaa valot mennessään. XD”</p></div>
      <h2 class="up">Pulinan viimeinen viesti ennustettiin</h2><p class="t up" style="--i:2">BuddhaD kysyi sitä kummitukselta <b>21.1</b>. Botille puhuttiin vuoden aikana <b>10634</b> kertaa.</p>
    </section>
    <section class="v-slide" data-c="#3bf0e4" data-s="11" aria-label="37/38">
      <div class="v-art"><ul class="news"><li><span class="fig" style="--s:17">12.11.</span><p class="up" style="--i:2">Pulina-appin testaus alkoi</p></li><li><span class="fig" style="--s:17">13.11.</span><p class="up" style="--i:3">Järjestyksenvalvojabotti Portsari luotiin ja se liittyi kanavalle</p></li><li><span class="fig" style="--s:17">15.11.</span><p class="up" style="--i:4">Kanavan historiikki julkaistiin</p></li></ul><ul class="chat"><li class="up" style="--i:2"><b style="color:#fc0367">&lt;kummitus&gt;</b>Portsarilla on niin huono huumorintaju, ettei se edes huomaisi jos alkaisin sille aukomaan päätäni.</li></ul></div>
      <h2 class="up">Marraskuussa rakennettiin uutta</h2>
    </section>
    <section class="v-slide" data-c="#20ffa7" data-s="8" aria-label="38/38">
      <div class="v-art"><div class="feast" aria-hidden="true"><span class="v-pac"><b></b><b></b></span><u></u></div></div>
      <h2 class="up">Kiitos vuodesta</h2><p class="t up" style="--i:2">Kanavalla kirjoitti tänä vuonna noin <b>350</b> nimimerkkiä. Nähdään ensi vuonna!</p><div class="v-acts up" style="--i:3"><button class="v-share" type="button">Jaa somessa tai IRCissä</button><a class="v-more" href="https://www.pulina.fi/kanavan-historiikki/">Katso myös koko historiikki</a></div>
    </section>
  </div></div>
  <button class="v-arrow" type="button" aria-label="Seuraava"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M7 3l7 7-7 7" stroke="currentColor" stroke-width="2" fill="none"/></svg></button>
</main>
<?php wp_footer(); ?>
</body>

</html>
