const { chromium } = require('playwright-core');
const FILE = require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href;
const results = [];
const ok = (name, cond, info) => { results.push([cond ? 'PASS' : 'FAIL', name, info || '']); if (!cond) console.log('FAIL | ' + name + ' | ' + (info || '')); };
const PARTS = process.argv[2] || '123456';
const SCREENS = ['s01', 's02', 's04', 's05', 's06', 's07', 's08', 's09', 's10', 's11', 's12', 's13', 's14', 's15', 's16', 's18'];

(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM || process.env.HOME + '/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome' });
  const errors = [];
  const requests = [];
  async function newPage(w, h) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h || (w > 1000 ? 900 : 844) }, reducedMotion: 'reduce' });
    const page = await ctx.newPage();
    page.on('console', (m) => { if (m.type() === 'error') errors.push(w + ': ' + m.text()); });
    page.on('pageerror', (e) => errors.push(w + ' pageerror: ' + e.message));
    page.on('request', (r) => { const u = r.url(); if (!u.startsWith('file:') && !u.startsWith('data:') && !/cdn\.jsdelivr|fonts\.(googleapis|gstatic)/.test(u)) requests.push(u); });
    await page.goto(FILE);
    await page.waitForSelector('html[data-proto-ready]', { timeout: 8000 });
    return page;
  }
  const overflow = (page) => page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
  const closePlan = (page) => page.evaluate(() => { const d = document.querySelector('[data-plan-dlg]'); if (d && d.open) d.close(); });
  const openPanel = async (page) => { await closePlan(page); if ((await page.getAttribute('[data-sim-toggle]', 'aria-expanded')) !== 'true') await page.click('[data-sim-toggle]'); };
  const setSel = (page, sel, v) => page.evaluate(([s, v]) => { const e = document.querySelector(s); e.value = v; e.dispatchEvent(new Event('change')); }, [sel, v]);
  const online = (page) => setSel(page, '[data-p4]', 'online');
  const allShortcuts = (page) => page.evaluate(() => [...document.querySelectorAll('#sim .sc button')].map((b) => b.querySelector('b').textContent));
  async function scIdx(page, i, wait) {
    await online(page);
    await setSel(page, '[data-p3]', '201'); await setSel(page, '[data-p5]', '1000');
    await openPanel(page);
    await page.locator('#sim .sc button').nth(i).click();
    await page.waitForTimeout(wait || 250);
  }
  async function sc(page, id, nth, wait) {
    const ids = await allShortcuts(page);
    let k = -1, c = -1;
    ids.forEach((x, j) => { if (x === id && ++c === (nth || 0) && k < 0) k = j; });
    if (k < 0) throw new Error('brak skrótu ' + id + ' #' + nth);
    await scIdx(page, k, wait);
  }
  const mainText = (page) => page.locator('main').innerText();
  const url = (page) => page.locator('[data-url]').innerText();
  const pid = (page) => page.locator('[data-pid]').innerText();

  // 1. Każdy ekran s01–s17 przy 320/390/1440: bez przewijania w bok; każdy stan z panelu też
  if (PARTS.includes('1'))
  for (const w of [320, 390, 1440]) {
    const page = await newPage(w);
    for (const h of SCREENS.concat(['s03', 's17'])) {
      if (h === 's14') { await sc(page, 's14.2'); } else { await online(page); await page.evaluate((x) => { location.hash = x; }, h); await page.waitForTimeout(150); }
      ok(`ekran ${h} ${w}px: bez przewijania w bok`, (await overflow(page)) <= 0, 'ov=' + (await overflow(page)));
      ok(`ekran ${h} ${w}px: jest H1`, (await page.locator('main h1').count()) === 1);
    }
    const ids = await allShortcuts(page);
    let bad = [];
    for (let i = 0; i < ids.length; i++) {
      await scIdx(page, i, 200);
      const ov = await overflow(page);
      if (ov > 0) bad.push(ids[i] + '#' + i + ':' + ov);
    }
    ok(`wszystkie skróty (${ids.length}) ${w}px: bez przewijania w bok`, bad.length === 0, bad.join(' '));
    await page.context().close();
  }

  // 2. Skróty stanów etapu 2: otwierają się i pokazują oczekiwaną treść
  if (PARTS.includes('2'))
  {
    const page = await newPage(390);
    const T = async (id, nth, fn, wait) => { await sc(page, id, nth, wait); let r = false, info = ''; try { r = await fn(); } catch (e) { info = e.message; } ok(`stan ${id}${nth ? ' #' + nth : ''}`, r, info || (await pid(page)) + ' ' + (await url(page))); };
    const has = (t) => async () => (await mainText(page)).includes(t);
    const vis = (sel) => () => page.evaluate((s) => { const e = document.querySelector(s); if (!e) return false; const b = e.getBoundingClientRect(); const hb = document.querySelector('header').getBoundingClientRect().bottom; return b.top >= hb - 2 && b.top < innerHeight; }, sel);
    await T('s06.1', 0, async () => (await has('Dodaj do porównania')()) && (await has('Pomożemy Ci wybrać')()) && (await page.locator('main [data-track="fleet"] > *').count()) === 2);
    await T('s06.2', 0, async () => (await url(page)) === '/kampery/?typ=polintegra' && await page.evaluate(() => document.activeElement.textContent.includes('Baron 573')));
    await T('s06.2', 1, async () => (await url(page)) === '/kampery/?typ=alkowa' && await page.evaluate(() => document.activeElement.textContent.includes('Baron 65')) && await page.evaluate(() => document.querySelector('[data-track="fleet"]').scrollLeft > 0));
    await T('s06.3', 0, has('nie ma pustego wyniku'));
    await T('s06.4', 0, has('strona z pamięci'));
    await T('s06.4', 1, has('Jesteś offline'));
    await T('s07.1', 0, async () => (await page.locator('main h1').innerText()) === 'Elnagh Baron 65' && (await has('do potwierdzenia')()) && (await page.locator('main [data-track="gal"] img').count()) === 5);
    await T('s07.1', 1, has('strona z pamięci'));
    await T('s07.2', 0, async () => (await has('Kamper: Elnagh Baron 65')()) && (await page.getAttribute('form[data-form]', 'data-model')) === 'baron-65');
    await T('s07.2', 1, async () => (await page.inputValue('#f-people')) === '5' && (await page.locator('#h-seats').isHidden()));
    await T('s07.2', 2, async () => { await page.waitForTimeout(1500); return (await page.locator('main h1').innerText()).length > 0 && (await has('Elnagh Baron 65')()) && (await pid(page)).startsWith('s0'); }, 300);
    await T('s07.2', 3, has('Popraw'), 600);
    await T('s07.2', 4, async () => (await page.inputValue('#f-crit')) === 'baron-65' && (await url(page)) === '/zapytanie/?kamper=baron-65' && (await page.inputValue('#f-name')) !== '');
    await T('s08.1', 0, async () => (await has('Od zapytania do zwrotu kaucji')()) && (await page.locator('main ol > li').count()) >= 7);
    await T('s08.2', 0, has('strona z pamięci'));
    await T('s09.1', 0, async () => (await has('W cenie najmu')()) && (await has('Zadatek i rezygnacja')()) && (await has('Opłaty dodatkowe')()));
    await T('s09.2', 0, async () => (await url(page)) === '/cennik/#dodatki' && await vis('#dodatki')());
    await T('s09.3', 0, async () => (await has('przykład, bez limitu km')()) && await vis('#przyklad')());
    await T('s09.4', 0, async () => (await has('Wiesz, na jakich zasadach podróżujesz.')()) && await vis('#warunki')());
    await T('s09.5', 0, has('strona z pamięci'));
    await T('s10.1', 0, async () => (await page.locator('main [data-acc]').count()) === 31 && (await page.locator('main [data-acc][aria-expanded="true"]').count()) === 0 && (await page.locator('main h2').count()) >= 6);
    await T('s10.2', 0, async () => (await url(page)) === '/faq/#kaucja' && await vis('#kaucja')());
    await T('s10.3', 0, async () => (await page.locator('main [data-acc][aria-expanded="true"]').count()) === 1 && (await page.locator('#a-rezerwacja-1').isVisible()));
    await T('s10.4', 0, async () => (await page.locator('#zwierzeta [role="region"]').isVisible()) && (await page.locator('#zwierzeta').innerText()).includes('do decyzji'));
    await T('s10.5', 0, has('strona z pamięci'));
    await T('s11.1', 0, async () => (await has('__HISTORIA__')()) && (await has('__ZALOZYCIELE__')()) && (await has('trzy własne kampery w dwóch modelach')()) && !(await has('pięć')()) && !(await has('Pięć')()));
    await T('s11.2', 0, has('strona z pamięci'));
    await T('s12.1', 0, async () => (await has('Dane firmy')()) && (await page.locator('main form').count()) === 0 && (await page.locator('main a[href="#s04"]').count()) >= 1 && (await has('Wyznacz trasę')()));
    await T('s12.2', 0, async () => (await url(page)) === '/kontakt/#dojazd' && await vis('#dojazd')());
    await T('s12.3', 0, has('zawsze w pamięci'));
    await T('s13.1', 0, async () => (await page.locator('main nav[aria-labelledby] ol li').count()) === 10 && (await page.locator('main [data-warn]').count()) >= 5);
    await T('s13.2', 0, async () => (await url(page)) === '/ksiega-pokladowa/#awaria' && await vis('#awaria')() && (await page.locator('#awaria a[href^="tel:"]').count()) === 1);
    await T('s13.3', 0, async () => page.evaluate(() => { const b = document.querySelector('[data-warn]').getBoundingClientRect(); return b.top > 0 && b.bottom < innerHeight; }));
    await T('s13.4', 0, has('zawsze w pamięci'));
    await T('s13.5', 0, has('PWA'));
    await T('s14.1', 0, async () => (await page.locator('main h1').innerText()) === 'Ogólne Warunki Najmu kampera' && !(await has('PROJEKT – nie publikować')()) && (await page.locator('footer [data-footer-docs] a').count()) === 5 && (await has('Obowiązuje od')()));
    await T('s14.2', 0, async () => (await has('PROJEKT – nie publikować')()) && (await page.locator('main nav[aria-labelledby] ol li').count()) === 14 && (await page.locator('footer [data-footer-docs] a').count()) === 0);
    await T('s14.3', 0, async () => (await has('Nie ma takiej strony')()) && (await has('s14.3')()) && (await url(page)) === '/ogolne-warunki-najmu/');
    await T('s17.6', 0, async () => (await page.locator('footer #stopka-warunki').innerText()).includes('Dokumenty pojawią się po zatwierdzeniu'));
    await T('s17.6', 1, async () => (await page.locator('footer #stopka-warunki a').count()) === 5);
    // stopka po zatwierdzeniu: link do polityki prywatności → „ekran powstanie”
    await page.locator('footer a[data-doc="prywatnosc"]').click(); await page.waitForTimeout(200);
    ok('stopka zatwierdzona: polityka prywatności → „ekran powstanie” (L18)', (await mainText(page)).includes('ekran powstanie'));
    await page.locator('footer a[data-doc="wzor"]').click(); await page.waitForTimeout(300);
    ok('stopka: wzór umowy → OWN, kotwica #wzor-umowy', (await url(page)).endsWith('#wzor-umowy') && await page.evaluate(() => { const b = document.getElementById('wzor-umowy').getBoundingClientRect(); return b.top >= document.querySelector('header').getBoundingClientRect().bottom - 2; }));
    await sc(page, 's17.6', 0);
    // link zgody w formularzu otwiera podgląd polityki (L14)
    await sc(page, 's04.1');
    await page.locator('main a[data-doc="prywatnosc"]').click(); await page.waitForTimeout(200);
    ok('zgoda w formularzu → podgląd polityki prywatności z paskiem PROJEKT', (await mainText(page)).includes('PROJEKT – nie publikować') && (await url(page)) === '/polityka-prywatnosci/');
    // P9 z panelu przełącza stopkę i #warunki w cenniku
    await page.evaluate(() => { location.hash = 's09'; }); await page.waitForTimeout(150);
    await setSel(page, '[data-p9]', 'zatwierdzony'); await page.waitForTimeout(200);
    ok('P9 zatwierdzony: cennik #warunki ma linki do OWN i wzoru umowy', (await page.locator('#warunki a[data-doc]').count()) === 2 && (await page.locator('footer [data-footer-docs] a').count()) === 5);
    await setSel(page, '[data-p9]', 'projekt'); await page.waitForTimeout(200);
    ok('P9 projekt: brak linków do dokumentów', (await page.locator('#warunki a[data-doc]').count()) === 0 && (await page.locator('footer [data-footer-docs] a').count()) === 0);
    // P10 wartości testowe
    await page.evaluate(() => { location.hash = 's12'; }); await page.waitForTimeout(150);
    await setSel(page, '[data-p10]', 'test'); await page.waitForTimeout(150);
    const t = await mainText(page);
    ok('P10 test: telefon i adres testowe, href tel: podmieniony', t.includes('+48 000 000 000') && t.includes('ul. Przykładowa 1') && !t.includes('__FIRMA_TELEFON__') && (await page.locator('main a[href="tel:+48000000000"]').count()) >= 1);
    await page.evaluate(() => { location.hash = 's13'; }); await page.waitForTimeout(200);
    ok('P10 test działa po zmianie ekranu', (await mainText(page)).includes('+48 000 000 999') && !(await mainText(page)).includes('__'));
    await openPanel(page); await page.locator('#sim [data-p1="s01"]').click(); await page.waitForTimeout(200);
    ok('P1 nie wyłącza P10', (await page.locator('footer').innerText()).includes('kontakt@example.com'));
    await setSel(page, '[data-p10]', 'ph'); await page.waitForTimeout(150);
    ok('P10 powrót do __X__', (await page.locator('footer').innerText()).includes('__FIRMA_EMAIL__') && (await page.locator('footer a[href="mailto:__FIRMA_EMAIL__"]').count()) === 1);
    await page.context().close();
  }

  // 3. Linki i przyciski: każdy prowadzi do ekranu/stanu/kotwicy, tel/mailto z tekstem albo ma notkę
  if (PARTS.includes('3'))
  {
    const page = await newPage(1440);
    const views = [...SCREENS.filter((s) => s !== 's14').map((s) => ['#', s]), ['sc', 's14.1'], ['sc', 's14.2'], ['sc', 's07.2'], ['sc', 's03.1']];
    let bad = [], n = 0, noops = 0;
    for (const [kind, v] of views) {
      if (kind === '#') { await online(page); await page.evaluate((x) => { location.hash = x; }, v); await page.waitForTimeout(150); } else await sc(page, v);
      const r = await page.evaluate((SC) => {
        const out = []; let n = 0;
        document.querySelectorAll('body a, body button').forEach((el) => {
          if (el.closest('#sim')) return;
          n++;
          const txt = (el.innerText || el.getAttribute('aria-label') || '').trim();
          if (el.tagName === 'A') {
            const h = el.getAttribute('href') || '';
            if (/^#s\d\d$/.test(h)) { if (!SC.includes(h.slice(1))) out.push('ekran? ' + h); }
            else if (h === '#') { if (!el.hasAttribute('data-noop')) out.push('martwy # ' + txt); }
            else if (h.startsWith('#')) { if (!document.getElementById(h.slice(1))) out.push('kotwica? ' + h + ' ' + txt); }
            else if (/^(tel|mailto):/.test(h)) { if (!txt) out.push('tel/mailto bez tekstu'); }
            else out.push('obcy href ' + h);
          } else {
            const known = ['data-acc', 'data-prev', 'data-next', 'data-retry', 'data-submit', 'data-menu-toggle', 'data-sim-toggle', 'data-plan', 'data-plan-in', 'data-plan-out', 'data-plan-close', 'data-cmp-remove', 'data-cmp-add', 'data-cmp-clear'].some((a) => el.hasAttribute(a)) || el.type === 'submit';
            if (!known) out.push('przycisk bez akcji: ' + txt);
          }
        });
        return { out, n, noops: document.querySelectorAll('main [data-noop]').length };
      }, SCREENS);
      n += r.n; noops += r.noops; bad = bad.concat(r.out.map((x) => v + ': ' + x));
    }
    ok(`linki i przyciski (${n} na ${views.length} widokach) prowadzą do celu`, bad.length === 0, bad.slice(0, 12).join(' | '));
    // linki-noop: klik pokazuje notkę „symulacja”, adres się nie zmienia
    for (const [s, sel] of [['s12', null], ['s14.2', null]]) {
      if (s.includes('.')) await sc(page, s); else { await page.evaluate((x) => { location.hash = x; }, s); await page.waitForTimeout(150); }
      const before = await page.evaluate(() => location.hash);
      const a = page.locator('main a[data-noop]').first();
      await a.click(); await page.waitForTimeout(100);
      ok(`noop ${s}: klik pokazuje notkę i nie zmienia adresu`, (await page.locator('main [data-noop-note] .simnote').count()) === 1 && (await page.evaluate(() => location.hash)) === before && (await page.locator('main a[data-noop]').first().locator('xpath=..').innerText()).includes('w prototypie nie działa'));
    }
    // klik każdego linku do ekranu w main na nowych ekranach → otwiera ekran (H1 jest)
    let clickBad = [];
    for (const s of ['s06', 's07', 's08', 's09', 's10', 's11', 's12', 's13']) {
      await page.evaluate((x) => { location.hash = x; }, s); await page.waitForTimeout(150);
      const cnt = await page.locator('main a[href^="#s"]').count();
      for (let i = 0; i < cnt; i++) {
        await page.evaluate((x) => { location.hash = x; }, s); await page.waitForTimeout(120);
        const a = page.locator('main a[href^="#s"]').nth(i);
        const href = await a.getAttribute('href');
        if (!(await a.isVisible())) continue;
        await a.click(); await page.waitForTimeout(150);
        const h1 = await page.locator('main h1').count();
        const shown = await pid(page);
        if (h1 !== 1 || (!shown.startsWith(href.slice(1)) && href !== '#s14')) clickBad.push(s + ' ' + href + '→' + shown);
      }
    }
    ok('klik w linki do ekranów na s06–s13 otwiera ekran', clickBad.length === 0, clickBad.join(' | '));
    await page.context().close();
  }

  // 4. Klawiatura: akordeon FAQ i karuzele
  if (PARTS.includes('4'))
  {
    const page = await newPage(390);
    await page.evaluate(() => { location.hash = 's10'; }); await page.waitForTimeout(150);
    const first = page.locator('main [data-acc]').first();
    await first.focus(); await page.keyboard.press('Enter'); await page.waitForTimeout(50);
    ok('FAQ: Enter rozwija', (await first.getAttribute('aria-expanded')) === 'true' && await page.locator('#a-rezerwacja-1').isVisible());
    await page.keyboard.press('Space'); await page.waitForTimeout(50);
    ok('FAQ: Spacja zwija', (await first.getAttribute('aria-expanded')) === 'false' && await page.locator('#a-rezerwacja-1').isHidden());
    await page.keyboard.press('ArrowDown');
    ok('FAQ: strzałka w dół → następne pytanie', await page.evaluate(() => document.activeElement.id === 'q-rezerwacja-2'));
    await page.keyboard.press('End');
    ok('FAQ: End → ostatnie pytanie', await page.evaluate(() => document.activeElement.id === 'q-zwrot-3'));
    await page.keyboard.press('Home');
    ok('FAQ: Home → pierwsze pytanie', await page.evaluate(() => document.activeElement.id === 'q-rezerwacja-1'));
    await page.keyboard.press('ArrowUp');
    ok('FAQ: strzałka w górę z pierwszego → ostatnie', await page.evaluate(() => document.activeElement.id === 'q-zwrot-3'));
    await page.keyboard.press('Tab');
    ok('FAQ: Tab wychodzi z pytania do kolejnego elementu', await page.evaluate(() => document.activeElement.id !== 'q-zwrot-3'));
    // aria
    ok('FAQ: aria-controls wskazuje region', await page.evaluate(() => [...document.querySelectorAll('[data-acc]')].every((b) => { const r = document.getElementById(b.getAttribute('aria-controls')); return r && r.getAttribute('role') === 'region' && r.getAttribute('aria-labelledby') === b.id; })));
    // karuzela floty na s06 (telefon)
    await page.evaluate(() => { location.hash = 's06'; }); await page.waitForTimeout(150);
    const track = page.locator('main [data-track="fleet"]');
    await track.focus(); await page.keyboard.press('ArrowRight'); await page.waitForTimeout(400);
    ok('s06 flota: strzałka w prawo przewija', await track.evaluate((t) => t.scrollLeft > 0));
    ok('s06 flota: licznik „2 z 2”', (await page.locator('main [data-count="fleet"]').innerText()) === '2 z 2');
    await page.locator('main [data-prev="fleet"]').focus(); await page.keyboard.press('Enter'); await page.waitForTimeout(400);
    ok('s06 flota: przycisk „poprzedni” z klawiatury', await track.evaluate((t) => t.scrollLeft < 5));
    // galeria s07
    await page.evaluate(() => { location.hash = 's07'; }); await page.waitForTimeout(150);
    const gal = page.locator('main [data-track="gal"]');
    await gal.focus(); await page.keyboard.press('ArrowRight'); await page.waitForTimeout(400);
    ok('s07 galeria: strzałka w prawo przewija', await gal.evaluate((t) => t.scrollLeft > 0));
    await page.locator('main [data-next="gal"]').focus(); await page.keyboard.press('Space'); await page.waitForTimeout(400);
    const sl = await gal.evaluate((t) => t.scrollLeft);
    ok('s07 galeria: przycisk „następne” Spacją', sl > 200, 'scrollLeft=' + sl);
    await page.context().close();
  }

  // 5. Kotwice: przewijają do celu, nagłówek go nie zasłania
  if (PARTS.includes('5'))
  for (const w of [390, 1440]) {
    const page = await newPage(w);
    const check = async (label) => page.evaluate(() => {
      const id = (document.querySelector('[data-url]').textContent.match(/#(.+)$/) || [])[1];
      const el = id && document.getElementById(id); if (!el) return 'brak ' + id;
      const hb = document.querySelector('header').getBoundingClientRect().bottom, t = el.getBoundingClientRect().top;
      return t >= hb - 2 && t <= innerHeight - 40 ? '' : id + ' top=' + Math.round(t) + ' header=' + Math.round(hb);
    });
    const bad = [];
    for (const s of ['s09', 's10', 's12', 's13', 's14']) {
      if (s === 's14') await sc(page, 's14.2'); else { await page.evaluate((x) => { location.hash = x; }, s); await page.waitForTimeout(150); }
      const links = await page.locator('main a[href^="#"]:not([href^="#s"]):not([href="#"]):not([href="#zapytanie"])').count();
      for (let i = 0; i < links; i++) {
        const a = page.locator('main a[href^="#"]:not([href^="#s"]):not([href="#"]):not([href="#zapytanie"])').nth(i);
        if (!(await a.isVisible())) continue;
        await a.click(); await page.waitForTimeout(80);
        const r = await check(); if (r) bad.push(s + ' ' + r);
      }
    }
    // stopka „Wyposażenie” → /cennik/#dodatki
    await page.evaluate(() => { location.hash = 's01'; }); await page.waitForTimeout(150);
    await page.locator('footer a[data-anchor="dodatki"]').click(); await page.waitForTimeout(250);
    const r = await check(); if (r) bad.push('stopka Wyposażenie ' + r);
    ok(`kotwice ${w}px: cel pod nagłówkiem (spisy Księgi, §, FAQ, stopka)`, bad.length === 0, bad.join(' | '));
    await page.context().close();
  }

  // 6. 3 rozmiary czcionki i odstępy 48/72 na nowych ekranach
  if (PARTS.includes('6'))
  for (const w of [390, 1440]) {
    const page = await newPage(w);
    const views = [['#', 's06'], ['#', 's07'], ['#', 's08'], ['#', 's09'], ['#', 's10'], ['#', 's11'], ['#', 's12'], ['#', 's13'], ['sc', 's14.2'], ['sc', 's14.1'], ['#', 's15'], ['#', 's16']];
    for (const [kind, v] of views) {
      if (kind === '#') { await online(page); await page.evaluate((x) => { location.hash = x; }, v); await page.waitForTimeout(200); } else await sc(page, v);
      if (v === 's10') await page.evaluate(() => document.querySelectorAll('[data-acc]').forEach((b) => b.click()));
      const m = await page.evaluate(() => {
        const fs = (c) => { const s = document.createElement('span'); s.className = c; s.textContent = 'x'; document.querySelector('main').append(s); const v = Math.round(parseFloat(getComputedStyle(s).fontSize) * 10) / 10; s.remove(); return v; };
        const allowed = [fs('text-h2'), fs('text-body'), fs('text-small')];
        const map = {};
        const tw = document.createTreeWalker(document.querySelector('main'), NodeFilter.SHOW_TEXT); let n;
        while ((n = tw.nextNode())) { const el = n.parentElement; if (!n.textContent.trim() || el.closest('.sid,.simnote,.simwrap,#kamper-h1,.sr-only,[hidden]')) continue; const r = el.getBoundingClientRect(); if (!r.width) continue; const k = Math.round(parseFloat(getComputedStyle(el).fontSize) * 10) / 10; (map[k] ||= new Set()).add(n.textContent.trim().slice(0, 22)); }
        document.querySelectorAll('main input, main select, main textarea').forEach((el) => { const k = Math.round(parseFloat(getComputedStyle(el).fontSize) * 10) / 10; (map[k] ||= new Set()).add('[pole]'); });
        const extra = Object.keys(map).map(Number).filter((k) => !allowed.includes(k)).map((k) => k + 'px: ' + [...map[k]].slice(0, 3).join(' | '));
        // odstępy: od dołu treści sekcji do góry treści następnej; ostatnia → górna krawędź stopki
        const vis = (e) => { const b = e.getBoundingClientRect(); return b.height > 0 && b.width > 0 && getComputedStyle(e).position !== 'absolute' && !e.closest('.sid,.simnote,.simwrap'); };
        const secs = [...document.querySelectorAll('main > section, main > div.wrap:not(.simwrap)')];
        const leaf = (el) => [...el.querySelectorAll('[data-frame], img:not([data-frame] img), p, h1, h2, h3, li, dd, dt, form, a, button, label, dl, table, .border-b, .rounded-lg, .msg')].filter(vis);
        const y = window.scrollY;
        const out = secs.map((s) => { const R = leaf(s).map((e) => e.getBoundingClientRect()); return { n: s.id || s.getAttribute('aria-labelledby') || 'div', top: Math.min(...R.map((b) => b.top)) + y, bot: Math.max(...R.map((b) => b.bottom)) + y }; });
        const gaps = out.slice(1).map((s, i) => [out[i].n + '→' + s.n, Math.round(s.top - out[i].bot)]);
        gaps.push([out[out.length - 1].n + '→stopka', Math.round(document.querySelector('footer').getBoundingClientRect().top + y - out[out.length - 1].bot)]);
        return { allowed, extra, gaps };
      });
      ok(`${v} ${w}px: tylko 3 rozmiary tekstu (${m.allowed.join('/')})`, m.extra.length === 0, m.extra.join(' || '));
      const want = w > 1000 ? 72 : 48;
      const badGaps = m.gaps.filter(([, g]) => Math.abs(g - want) > 2);
      ok(`${v} ${w}px: odstępy sekcji ${want} px (${m.gaps.length})`, badGaps.length === 0, badGaps.map((g) => g.join('=')).join('  '));
    }
    await page.context().close();
  }

  ok('brak błędów JS w konsoli', errors.length === 0, errors.slice(0, 5).join(' | '));
  ok('brak żądań sieciowych poza CDN Tailwind i fontami', requests.length === 0, requests.slice(0, 5).join(' | '));
  const fails = results.filter((r) => r[0] === 'FAIL');
  console.log(`\nczęść ${PARTS}: ${results.length - fails.length}/${results.length} PASS`);
  await browser.close();
})();
