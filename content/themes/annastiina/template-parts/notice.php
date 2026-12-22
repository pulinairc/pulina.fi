<?php
/**
 * Notice bar for the year in review. Pages stay in the cache for years,
 * so the browser checks the end date as well.
 *
 * @package annastiina
 */

namespace Air_Light;

if ( ! is_year_notice_on() ) {
  return;
}
?>
<aside class="notice" aria-label="Ilmoitus">
  <a href="<?php echo esc_url( home_url( '/vuosi-2026/' ) ); ?>"><svg class="ring" viewBox="0 0 34 34" aria-hidden="true"><circle cx="17" cy="17" r="15.4" fill="none" stroke="currentColor" stroke-width="2.4" pathLength="130" stroke-dasharray="7.5 2.5"/><path fill="currentColor" d="M17 17l8.2-5.2a9.7 9.7 0 1 0 0 10.4z"/></svg><span><b>Pulinan vuosi 2026</b><span class="wide"> on julkaistu.</span> <span class="go">Katso tarina<svg viewBox="0 0 16 12" aria-hidden="true"><path d="M0 6h14M9 1l5 5-5 5" stroke="currentColor" stroke-width="2" fill="none"/></svg></span></span></a>
  <button type="button" aria-label="Sulje ilmoitus"><svg viewBox="3.3 3.3 13.4 13.4" aria-hidden="true"><path d="M4 4l12 12M16 4L4 16" stroke="currentColor" stroke-width="2" fill="none"/></svg></button>
</aside>
<script data-noptimize="1">
(function () {
  var bar = document.querySelector('.notice'), key = 'notice-vuosi-2026', closed = false;
  try { closed = localStorage.getItem(key); } catch (e) {}
  bar.hidden = closed || Date.now() >= Date.parse('<?php echo esc_js( YEAR_NOTICE_ENDS ); ?>');
  bar.querySelector('button').addEventListener('click', function () {
    bar.hidden = true;
    try { localStorage.setItem(key, '1'); } catch (e) {}
  });
})();
</script>
