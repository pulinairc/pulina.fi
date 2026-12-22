/* Pulinan vuosi: story player, charts and share button. Numbers come from the channel logs 1.1.-22.12.2026 */
(() => {
  const STORY = 'Pulinan vuosi 2026';
  const URL_BASE = 'https://www.pulina.fi/vuosi-2026/';
  const HOLD_MS = 250;
  const SWIPE_PX = 45;
  const YEARS = [[2020, 621630], [2021, 568580], [2022, 399882], [2023, 371790], [2024, 255775], [2025, 189595], [2026, 319188]];
  const WEEKS = [5803, 5321, 6622, 6778, 7113, 5368, 6394, 7286, 8243, 9727, 12791, 14753, 12691, 13884, 7964, 7603, 6197, 4352, 4317, 5235, 4969, 3777, 3311, 3701, 4226, 5306, 5720, 6121, 5983, 5241, 5110, 3771, 4482, 4956, 4010, 3570, 4524, 5029, 5499, 4153, 6113, 6245, 5518, 5994, 5981, 10629, 6921, 4419, 4054, 6018, 5395];
  const HOURS = [11552, 6721, 3418, 2197, 1642, 1622, 2462, 3415, 7359, 11186, 14371, 11957, 12608, 12561, 14095, 15814, 15425, 15951, 18095, 24503, 34074, 36019, 25814, 16327];
  const DAYS = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 22];
  const file = i => `vuosi-2026-${String(i + 1).padStart(2, '0')}.jpg`;
  const $ = (s, el = document) => el.querySelector(s);
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Focus rings stay hidden after a tap or click until Tab, Space or Enter is used. Arrow keys never bring them up
  const rings = on => document.documentElement.classList.toggle('no-rings', !on);
  window.addEventListener('pointerdown', () => rings(false), true);
  window.addEventListener('keydown', e => ['Tab', ' ', 'Enter'].includes(e.key) && rings(true), true);

  const story = $('.vuosi');
  const image = i => `${story.dataset.images}${file(i)}?v=${story.dataset.version}`;

  // Charts
  const most = list => Math.max(...list);
  $('.years').innerHTML = YEARS.map(([y, n], i) => `<li class="${y === 2026 ? 'hot' : ''}"><i class="stripes grow" style="height:${n / 621630 * 74}%;--i:${i * 6}"></i>${y}</li>`).join('');
  $('.weeks').innerHTML = WEEKS.map((n, i) => `<i class="stripes grow${i > 7 && i < 13 ? ' hot' : ''}" style="height:${n / most(WEEKS) * 100}%;--i:${i}"></i>`).join('');
  $('.clock svg').innerHTML = HOURS.map((n, h) => `<line class="${h === 21 ? 'hot' : ''}" x1="50" x2="50" y1="26" y2="${26 - 24 * n / most(HOURS)}" transform="rotate(${h * 15} 50 50)"/>`).join('');
  let day = 0;
  $('.days').innerHTML = DAYS.map(n => `<div>${Array.from({ length: n }, () => `<i style="--i:${day++}"></i>`).join('')}</div>`).join('');
  for (const fig of story.querySelectorAll('.fig')) {
    fig.dataset.t = fig.textContent;
  }

  // Player
  const slides = [...story.querySelectorAll('.v-slide')];
  const prog = $('.v-prog');
  prog.innerHTML = `${slides.map(() => '<i></i>').join('')}<span class="v-pac"><b></b><b></b></span>`;
  const segs = [...prog.querySelectorAll('i')];
  const pac = $('.v-pac', prog);
  const pauseBtn = $('.v-pause');
  const [back, forth] = story.querySelectorAll('.v-arrow');
  let at = 0; let done = 0; let last = 0; let paused = still; let held = false;

  function paint() {
    segs.forEach((seg, i) => seg.style.setProperty('--p', i < at ? 1 : i > at ? 0 : done));
    const seg = segs[at];
    pac.style.translate = `${seg.offsetLeft + seg.offsetWidth * done}px`;
  }
  // Each slide has its own address and title, the same ones inc/hooks/year.php gives to link previews
  const urlOf = i => (i ? `${URL_BASE}${i + 1}/` : URL_BASE);
  const titleOf = i => (i ? `${$('h2', slides[i]).textContent} - ${STORY}` : `${STORY} - Pulina`);
  function show(i) {
    if (!menu.hidden) {
      setMenu(false);
    }
    at = Math.max(0, Math.min(slides.length - 1, i));
    done = 0;
    slides.forEach((s, n) => { s.classList.toggle('on', n === at); s.inert = n !== at; });
    story.style.setProperty('--c', slides[at].dataset.c);
    back.disabled = at === 0;
    forth.disabled = at === slides.length - 1;
    paint();
    new Image().src = image(at);
    document.title = titleOf(at);
    document.querySelector('link[rel="canonical"]')?.setAttribute('href', urlOf(at));
    // Safari throws after 100 address changes in 30 seconds
    try { history.replaceState(null, '', urlOf(at)); } catch { /* the old address stays */ }
  }
  function setPaused(on) {
    paused = on;
    story.classList.toggle('is-paused', on);
    pauseBtn.setAttribute('aria-label', on ? 'Jatka' : 'Tauko');
    $('path', pauseBtn).setAttribute('d', on ? 'M6 3.5v13l11-6.5z' : 'M5 3.5h3.4v13H5zM11.6 3.5H15v13h-3.4z');
  }
  function tick(now) {
    const step = Math.max(0, Math.min(now - last, 1000));
    last = now;
    if (!paused && !held && done < 1) {
      done = Math.min(1, done + step / (Number(slides[at].dataset.s) * 1000));
      paint();
      if (done === 1 && at < slides.length - 1) {
        show(at + 1);
      }
    }
    requestAnimationFrame(tick);
  }

  // Tap, hold and swipe
  let down = null; let swallow = false;
  const card = $('.v-card');
  card.addEventListener('pointerdown', (e) => {
    const closes = !menu.hidden && !e.target.closest('.v-menu, .v-save');
    down = { x: e.clientX, y: e.clientY, t: performance.now(), closes }; held = true; swallow = false;
    if (closes) {
      setMenu(false);
    }
  });
  window.addEventListener('pointerup', (e) => {
    held = false;
    if (!down) {
      return;
    }
    const dx = e.clientX - down.x;
    const long = performance.now() - down.t > HOLD_MS;
    const swipe = Math.abs(dx) > SWIPE_PX && Math.abs(dx) > Math.abs(e.clientY - down.y);
    swallow = long || swipe || down.closes;
    down = null;
    if (swipe) {
      show(at + (dx < 0 ? 1 : -1));
    }
  });
  window.addEventListener('pointercancel', () => { held = false; down = null; });
  card.addEventListener('contextmenu', e => e.preventDefault());
  const go = by => () => { if (!swallow) { show(at + by); } swallow = false; };
  $('.v-prev').addEventListener('click', go(-1));
  $('.v-next').addEventListener('click', go(1));
  back.addEventListener('click', () => show(at - 1));
  forth.addEventListener('click', () => show(at + 1));
  pauseBtn.addEventListener('click', () => setPaused(!paused));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') { show(at + 1); }
    if (e.key === 'ArrowLeft') { show(at - 1); }
    if (e.key === 'Escape' && !menu.hidden) { setMenu(false); menuBtn.focus(); } else if (e.key === 'Escape') { $('.v-x').click(); }
    if (e.key === ' ' && !e.target.closest('button, a')) { e.preventDefault(); setPaused(!paused); }
  });
  window.addEventListener('resize', paint);

  // Share menu: the link of this slide or the slide as an image. The story waits while the menu is open
  const menu = $('.v-menu');
  const menuBtn = $('.v-save');
  const picBtn = $('.v-pic');
  const onPhone = matchMedia('(pointer: coarse)').matches;
  let resume = false;
  function setMenu(on) {
    menu.hidden = !on;
    menuBtn.setAttribute('aria-expanded', on);
    if (on) {
      resume = !paused;
      setPaused(true);
    } else if (resume) {
      resume = false;
      setPaused(false);
    }
  }
  menuBtn.addEventListener('click', () => setMenu(menu.hidden));

  async function copyLink(btn, url, text = url) {
    btn.dataset.label ??= btn.textContent;
    try {
      await navigator.clipboard.writeText(text);
      btn.textContent = 'Linkki kopioitu';
    } catch {
      btn.textContent = url.replace('https://www.', '');
    }
    setTimeout(() => { btn.textContent = btn.dataset.label; setMenu(false); }, 1500);
  }
  async function shareImage() {
    if (navigator.canShare && onPhone) {
      try {
        const blob = await (await fetch(image(at))).blob();
        await navigator.share({ files: [new File([blob], file(at), { type: 'image/jpeg' })] });
        return;
      } catch (err) { if (err.name === 'AbortError') { return; } }
    }
    Object.assign(document.createElement('a'), { href: image(at), download: file(at) }).click();
  }
  picBtn.textContent = onPhone ? 'Jaa kuvana' : 'Lataa kuvana';
  picBtn.addEventListener('click', async () => { await shareImage(); setMenu(false); });
  $('.v-link').addEventListener('click', e => copyLink(e.currentTarget, urlOf(at)));
  // The last slide's button: the phone's own share sheet, elsewhere a line ready to paste on a channel
  $('.v-share').addEventListener('click', async ({ currentTarget }) => {
    if (navigator.share && onPhone) {
      try { await navigator.share({ title: STORY, url: URL_BASE }); return; } catch (err) { if (err.name === 'AbortError') { return; } }
    }
    copyLink(currentTarget, URL_BASE, `${STORY}: ${URL_BASE}`);
  });

  const [, start = 1] = location.pathname.match(/\/(\d+)\/?$/) || [];
  show(start - 1);
  setPaused(still);
  last = performance.now();
  requestAnimationFrame(tick);
})();
