// Etap 3: notatki, nawigacja (nagłówek, menu, stopka, okruszki, wstecz), klawiatura, 360 px, kontrolki P1–P11,
// ciemny motyw systemu, kontrast nowych elementów. Uruchom: node test3.js [części, np. 1234567]
const { chromium } = require('playwright-core');
const FILE = require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href;
const results = [];
const ok = (name, cond, info) => { results.push([cond ? 'PASS' : 'FAIL', name, info || '']); console.log((cond ? 'PASS' : 'FAIL') + ' | ' + name + (cond ? '' : ' | ' + (info || ''))); };
const PARTS = process.argv[2] || '1234567';
const SCREENS = ['s01', 's02', 's04', 's05', 's06', 's07', 's08', 's09', 's10', 's11', 's12', 's13', 's14', 's15', 's16', 's18'];

(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM || process.env.HOME + '/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome' });
  const errors = [];
  async function newPage(w, opts) {
    const ctx = await browser.newContext(Object.assign({ viewport: { width: w, height: w > 1000 ? 900 : 844 }, reducedMotion: 'reduce' }, opts || {}));
    const page = await ctx.newPage();
    page.on('console', (m) => { if (m.type() === 'error') errors.push(w + ': ' + m.text()); });
    page.on('pageerror', (e) => errors.push(w + ' pageerror: ' + e.message));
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
    if (k < 0) throw new Error('brak skrótu ' + id);
    await scIdx(page, k, wait);
  }
  const hash = async (page, h) => { await online(page); await page.evaluate((x) => { location.hash = x; }, h); await page.waitForTimeout(150); };
  // Otwórz ekran tak, by miał własny wpis w historii (s05 i s14 wymagają stanu, więc przez skrót)
  async function openScreen(page, s) {
    if (s === 's05') return sc(page, 's05.1');
    if (s === 's14') return sc(page, 's14.2');
    return hash(page, s);
  }
  const mainText = (page) => page.locator('main').innerText();
  const url = (page) => page.locator('[data-url]').innerText();
  const pid = (page) => page.locator('[data-pid]').innerText();
  const active = (page) => page.evaluate(() => { const a = document.activeElement; return a ? (a.id || a.getAttribute('data-sim-toggle') !== null && 'sim-toggle' || (a.textContent || '').trim().slice(0, 30) || a.tagName) : null; });

  // 1. Notatki do ekranów: przy każdym ekranie w panelu, nie w treści strony
  if (PARTS.includes('1')) {
    const page = await newPage(390);
    const bad = [];
    for (const s of SCREENS) {
      await openScreen(page, s);
      const r = await page.evaluate(() => ({
        id: document.querySelector('[data-note-id]').textContent,
        h3: [...document.querySelectorAll('[data-note-body] h3')].map((h) => h.textContent),
        ps: [...document.querySelectorAll('[data-note-body] p')].map((p) => p.textContent),
        inMain: !!document.querySelector('main [data-note-body], main .notes')
      }));
      const expect = s === 's02' || s === 's07' ? [s, 's03'] : [s];
      const good = r.id === s && r.h3.length === expect.length && r.h3.every((h, i) => h.startsWith(expect[i])) && r.ps.length === 3 * expect.length &&
        r.ps.every((p) => /^(Kryteria i decyzje|Symulacja|Nie rozstrzyga): \S/.test(p)) && !r.inMain;
      if (!good) bad.push(s + ': ' + JSON.stringify(r).slice(0, 200));
    }
    ok('notatka przy każdym ekranie s01–s16 (s02/s07 z s03), 3 wiersze, poza treścią strony', bad.length === 0, bad.join(' | '));
    const all = await page.evaluate(() => [...document.querySelectorAll('[data-notes-all-body] h3')].map((h) => h.textContent.slice(0, 3)));
    ok('lista wszystkich notatek s01–s18 (18)', all.length === 18 && all.join(',') === Array.from({ length: 18 }, (_, i) => 's' + String(i + 1).padStart(2, '0')).join(','), all.join(','));
    const kRefs = await page.evaluate(() => (document.querySelector('[data-notes-all-body]').textContent.match(/K\d\d/g) || []).filter((k) => +k.slice(1) > 30));
    ok('notatki odwołują się tylko do K01–K30', kRefs.length === 0, kRefs.join(','));
    // nic z notatek w tokenach i treści strony: main i stopka nie zawierają „Nie rozstrzyga”
    ok('notatki niewidoczne w treści strony', !(await page.locator('main, header, footer').allInnerTexts()).join(' ').includes('Nie rozstrzyga'));
    // przy zamkniętym panelu notatka niewidoczna; po otwarciu widoczna
    ok('notatka widoczna po otwarciu panelu', (await page.locator('[data-note-body]').isHidden()) && (await openPanel(page), await page.locator('[data-note-body] p').first().isVisible()));
    await page.context().close();
  }

  // 2. Nawigacja: z każdego ekranu każdy link nagłówka, menu mobilnego, stopki i okruszków → właściwy ekran; „wstecz” wraca
  if (PARTS.includes('2')) {
    for (const [w, zone] of [[1440, 'header'], [390, 'menu'], [1440, 'footer'], [390, 'crumbs']]) {
      const page = await newPage(w);
      let n = 0; const bad = [];
      for (const s of SCREENS) {
        await openScreen(page, s);
        const startPid = await pid(page);
        const sel = zone === 'header' ? 'header > div:first-child a[href^="#s"]' : zone === 'menu' ? '#menu-mobile a[href^="#s"]' : zone === 'footer' ? 'footer a[href^="#s"]' : 'main nav[aria-label="Okruszki"] a[href^="#s"]';
        const cnt = await page.locator(sel).count();
        if (zone === 'crumbs' && !['s01', 's02', 's05', 's07', 's15', 's16'].includes(s) && cnt === 0) bad.push(s + ': brak okruszków'); // s05, s15, s16 bez okruszków (mapa ich nie wymaga)
        for (let i = 0; i < cnt; i++) {
          await openScreen(page, s);
          const from = await pid(page);
          if (zone === 'menu') { await page.click('[data-menu-toggle]'); await page.waitForTimeout(50); }
          const a = page.locator(sel).nth(i);
          const href = await a.getAttribute('href');
          const label = (await a.innerText()).trim().replace(/\s+/g, ' ').slice(0, 24);
          const target = href.slice(1);
          await a.click(); await page.waitForTimeout(220);
          n++;
          const got = await pid(page);
          const h1 = await page.locator('main h1').count();
          if (!got.startsWith(target) || h1 !== 1) { bad.push(`${s} ${zone} „${label}” → ${got} (oczekiwano ${target})`); continue; }
          if (zone === 'menu' && !(await page.locator('#menu-mobile').isHidden())) bad.push(`${s} menu zostało otwarte po „${label}”`);
          // „wstecz” przeglądarki wraca na ekran, z którego kliknięto (gdy adres się zmienił)
          const hashNow = await page.evaluate(() => location.hash);
          const sameScreen = got === from;
          if (!sameScreen) {
            await page.goBack(); await page.waitForTimeout(250);
            const back = await pid(page);
            if (!back.startsWith(from.slice(0, 3)) || (await page.locator('main h1').count()) !== 1) bad.push(`${s} ${zone} „${label}”: wstecz → ${back} (oczekiwano ${from}; było ${hashNow})`);
          }
        }
        if (startPid === 'x') break;
      }
      ok(`nawigacja ${zone} ${w}px: ${n} kliknięć z ${SCREENS.length} ekranów trafia w cel, „wstecz” wraca`, bad.length === 0 && n > 0, bad.slice(0, 10).join(' | '));
      await page.context().close();
    }
    // „wstecz” po skrócie z wysyłką nie wysyła drugi raz (brak pułapki), „dalej” wraca na s05
    const page = await newPage(390);
    // stopka przy zatwierdzonych dokumentach (P9): 5 linków → s14 z adresem dokumentu, „wstecz” wraca
    {
      await setSel(page, '[data-p9]', 'zatwierdzony');
      const urls = { own: '/ogolne-warunki-najmu/', wzor: '/ogolne-warunki-najmu/#wzor-umowy', regulamin: '/regulamin/', prywatnosc: '/polityka-prywatnosci/', cookies: '/polityka-cookies/' };
      const bad = [];
      for (const [k, u] of Object.entries(urls)) {
        await hash(page, 's08');
        await page.click(`footer a[data-doc="${k}"]`); await page.waitForTimeout(300);
        if ((await pid(page)) !== 's14' || (await url(page)) !== u || (await mainText(page)).includes('PROJEKT')) bad.push(k + '→' + (await pid(page)) + ' ' + (await url(page)));
        await page.goBack(); await page.waitForTimeout(250);
        if ((await pid(page)) !== 's08') bad.push(k + ' wstecz→' + (await pid(page)));
      }
      ok('stopka „Warunki” przy P9 zatwierdzone: 5 dokumentów → s14 z właściwym adresem, „wstecz” wraca', bad.length === 0, bad.join(' | '));
      await setSel(page, '[data-p9]', 'projekt');
    }
    await hash(page, 's09');
    await sc(page, 's03.9', 0, 1600);
    ok('skrót s03.9 → s05', (await pid(page)) === 's05');
    await page.goBack(); await page.waitForTimeout(1600);
    ok('wstecz z s05 po skrócie s03.9: karta s02, pusty formularz, bez ponownej wysyłki', (await pid(page)) === 's02' && (await page.inputValue('#f-name')) === '' && (await page.evaluate(() => location.hash)) === '#s03-9');
    await page.goBack(); await page.waitForTimeout(300);
    ok('drugie wstecz → s09 (bez pułapki)', (await pid(page)) === 's09');
    await page.goForward(); await page.goForward(); await page.waitForTimeout(400);
    ok('dalej ×2 → s05 z podsumowaniem z sesji', (await pid(page)) === 's05');
    // podgląd polityki z linku przy zgodzie → inny ekran → wstecz: znów podgląd, nie 404
    await hash(page, 's04');
    await page.click('main a[data-doc="prywatnosc"]'); await page.waitForTimeout(250);
    await page.click('[data-menu-toggle]'); await page.click('#menu-mobile a[href="#s10"]'); await page.waitForTimeout(250);
    await page.goBack(); await page.waitForTimeout(300);
    ok('wstecz do podglądu polityki prywatności: podgląd z paskiem PROJEKT, nie 404', (await pid(page)) === 's14' && (await mainText(page)).includes('PROJEKT – nie publikować') && (await url(page)) === '/polityka-prywatnosci/');
    await page.goBack(); await page.waitForTimeout(300);
    ok('wstecz → /zapytanie/', (await pid(page)) === 's04' && (await url(page)) === '/zapytanie/');
    // adres z parametrem po powrocie: /zapytanie/?kamper= z karty floty na s06
    await hash(page, 's06'); await page.locator('main a[href="#s04"][data-kamper]').first().click(); await page.waitForTimeout(250);
    if ((await pid(page)) === 's04') {
      await page.click('[data-menu-toggle]'); await page.click('#menu-mobile a[href="#s08"]'); await page.waitForTimeout(250);
      await page.goBack(); await page.waitForTimeout(300);
      ok('wstecz do /zapytanie/?kamper=: kryterium i adres wracają', (await url(page)).includes('?kamper=') && (await page.inputValue('#f-crit')) !== 'any', await url(page));
    }
    await page.context().close();
  }

  // 3. Klawiatura
  if (PARTS.includes('3')) {
    // 3a. link „Przejdź do treści”, kolejność w nagłówku (1440)
    {
      const page = await newPage(1440);
      await page.keyboard.press('Tab');
      const skip = await page.evaluate(() => { const a = document.activeElement; const b = a.getBoundingClientRect(); const cs = getComputedStyle(a); return { cls: a.className, top: b.top, vis: b.top >= 0 && b.bottom <= innerHeight, fv: a.matches(':focus-visible'), off: parseFloat(cs.outlineOffset), oc: cs.outlineColor, bg: cs.backgroundColor }; });
      ok('Tab 1: „Przejdź do treści” widoczny, obrys fokusu wewnątrz białego pola (ciemny na białym)', skip.cls === 'skip' && skip.vis && skip.fv && skip.off < 0 && skip.oc === 'rgb(43, 31, 23)' && skip.bg === 'rgb(255, 255, 255)', JSON.stringify(skip));
      await page.keyboard.press('Enter'); await page.waitForTimeout(100);
      ok('„Przejdź do treści” przenosi fokus do main', await page.evaluate(() => document.activeElement.id === 'tresc'));
      await page.reload(); await page.waitForSelector('html[data-proto-ready]');
      const seq = [];
      for (let i = 0; i < 12; i++) { await page.keyboard.press('Tab'); seq.push(await page.evaluate(() => { const a = document.activeElement; return a.hasAttribute('data-sim-toggle') ? 'Symulacja' : (a.innerText || a.getAttribute('aria-label') || '').trim().replace(/\s+/g, ' '); })); }
      const want = ['Przejdź do treści', 'Symulacja', 'Era Campera', 'Kampery', 'Cennik', 'Jak to działa', 'FAQ', 'O nas', 'Kontakt', '__FIRMA_TELEFON__', 'Sprawdź wolny termin'];
      ok('kolejność Tab w nagłówku 1440 px', want.every((x, i) => seq[i] === x), seq.join(' › '));
      await page.context().close();
    }
    // 3b. menu mobilne (390): otwarcie Enter, Tab do pozycji, Escape zamyka i wraca fokus
    {
      const page = await newPage(390);
      const seq = [];
      for (let i = 0; i < 5; i++) { await page.keyboard.press('Tab'); seq.push(await page.evaluate(() => { const a = document.activeElement; return a.hasAttribute('data-sim-toggle') ? 'Symulacja' : (a.innerText || a.getAttribute('aria-label') || '').trim().replace(/\s+/g, ' '); })); }
      ok('kolejność Tab w nagłówku 390 px', seq.join('|') === 'Przejdź do treści|Symulacja|Era Campera|Sprawdź wolny termin|Menu', seq.join(' › '));
      await page.keyboard.press('Enter'); await page.waitForTimeout(50);
      ok('menu: Enter otwiera (aria-expanded=true)', (await page.getAttribute('[data-menu-toggle]', 'aria-expanded')) === 'true' && await page.locator('#menu-mobile').isVisible());
      await page.keyboard.press('Tab');
      ok('menu: Tab → pierwsza pozycja „Kampery”', await page.evaluate(() => document.activeElement.textContent.trim() === 'Kampery'));
      for (let i = 0; i < 7; i++) await page.keyboard.press('Tab');
      ok('menu: 8 pozycji po kolei (ostatnia: telefon)', await page.evaluate(() => document.activeElement.getAttribute('href').startsWith('tel:')));
      await page.keyboard.press('Escape'); await page.waitForTimeout(50);
      ok('menu: Escape zamyka i wraca fokus na przycisk', await page.locator('#menu-mobile').isHidden() && await page.evaluate(() => document.activeElement.hasAttribute('data-menu-toggle')));
      // Enter na pozycji menu otwiera ekran i zamyka menu
      await page.keyboard.press('Enter'); await page.keyboard.press('Tab'); await page.keyboard.press('Tab'); await page.keyboard.press('Enter'); await page.waitForTimeout(250);
      ok('menu: Enter na „Cennik” → s09, menu zamknięte, fokus na H1', (await pid(page)) === 's09' && await page.locator('#menu-mobile').isHidden() && await page.evaluate(() => document.activeElement.tagName === 'H1'));
      await page.context().close();
    }
    // 3c. formularze s01, s03, s04: kolejność fokusu zgodna z układem; podsumowanie błędów → link → pole
    for (const w of [390, 1440]) {
      const page = await newPage(w);
      const order = async (formSel) => page.evaluate((fs) => {
        const f = document.querySelector(fs);
        const els = [...f.querySelectorAll('a[href], button, input, select, textarea')].filter((e) => !e.disabled && e.getClientRects().length && e.tabIndex >= 0);
        return els.map((e) => { const b = e.getBoundingClientRect(); return { id: e.id || e.textContent.trim().slice(0, 15), top: Math.round(b.top + scrollY), left: Math.round(b.left) }; });
      }, formSel);
      const tabWalk = async (firstSel, steps) => { await page.focus(firstSel); const out = [await page.evaluate(() => document.activeElement.id || document.activeElement.textContent.trim().slice(0, 15))]; for (let i = 1; i < steps * 4 && new Set(out).size < steps; i++) { await page.keyboard.press('Tab'); out.push(await page.evaluate(() => document.activeElement.id || document.activeElement.textContent.trim().slice(0, 15))); } return out.filter((x, i) => x !== out[i - 1]); }; // pole daty ma kilka przystanków (dzień, miesiąc, rok)
      const visualOk = (els) => els.every((e, i) => i === 0 || e.top > els[i - 1].top + 4 || (Math.abs(e.top - els[i - 1].top) <= 4 && e.left > els[i - 1].left) || e.top >= els[i - 1].top - 4 && e.left > els[i - 1].left);
      for (const [s, fsel, first] of [['s01', 'form[data-quick="1"]', '#q1-od'], ['s03', 'form[data-form]', null], ['s04', 'form[data-form]', '#f-crit']]) {
        await hash(page, s === 's03' ? 's03' : s); await page.waitForTimeout(200);
        const els = await order(fsel);
        const walk = await tabWalk(first || (fsel + ' a[data-change]'), els.length);
        const same = walk.join('|') === els.map((e) => e.id).join('|');
        ok(`${s} ${w}px: kolejność Tab = kolejność pól (${els.length})`, same, 'tab: ' + walk.join(',') + ' / dom: ' + els.map((e) => e.id).join(','));
        ok(`${s} ${w}px: kolejność fokusu zgodna z układem (góra→dół, lewo→prawo)`, visualOk(els), els.map((e) => e.id + '@' + e.top + ',' + e.left).join(' '));
      }
      // podsumowanie błędów: wysłanie pustego formularza (Enter na przycisku) → fokus na podsumowaniu; link → pole
      for (const s of ['s03', 's04']) {
        await hash(page, s); await page.waitForTimeout(200);
        await page.focus('form[data-form] [data-submit]'); await page.keyboard.press('Enter'); await page.waitForTimeout(150);
        ok(`${s} ${w}px: po błędnym wysłaniu fokus na podsumowaniu`, await page.evaluate(() => document.activeElement.hasAttribute('data-summary')));
        const links = await page.locator('[data-summary] a').count();
        const bad = [];
        for (let i = 0; i < links; i++) {
          await page.focus('[data-summary]');
          for (let k = 0; k <= i; k++) await page.keyboard.press('Tab');
          const target = await page.evaluate(() => document.activeElement.getAttribute('data-focus'));
          await page.keyboard.press('Enter'); await page.waitForTimeout(80);
          const got = await page.evaluate(() => { const a = document.activeElement; const b = a.getBoundingClientRect(); const hb = document.querySelector('header').getBoundingClientRect().bottom; return { id: a.id, vis: b.top >= hb - 2 && b.bottom <= innerHeight }; });
          if (got.id !== target || !got.vis) bad.push(target + '→' + JSON.stringify(got));
        }
        ok(`${s} ${w}px: każdy link podsumowania (${links}) przenosi fokus do pola, pole widoczne pod nagłówkiem`, links >= 3 && bad.length === 0, bad.join(' '));
      }
      // szybki formularz: błąd → fokus na pierwszym złym polu
      await hash(page, 's01');
      await page.focus('#q1-os'); await page.keyboard.press('Tab'); await page.keyboard.press('Enter'); await page.waitForTimeout(150);
      ok(`s01 ${w}px: szybki formularz bez dat → fokus na polu „Odbiór”, błąd przy polu`, await page.evaluate(() => document.activeElement.id === 'q1-od' && !document.getElementById('q1-eod').hidden));
      await page.context().close();
    }
    // 3d. panel Symulacja: otwarcie z klawiatury, fokus nie wychodzi pod panel, Escape zamyka i wraca fokus
    for (const w of [390, 1440, 1700]) {
      const page = await newPage(w);
      await page.evaluate(() => { try { localStorage.removeItem('eracampera-prototyp-panel'); } catch (e) {} });
      await page.focus('[data-sim-toggle]'); await page.keyboard.press('Enter'); await page.waitForTimeout(80);
      ok(`panel ${w}px: Enter otwiera, fokus na tytule panelu`, await page.locator('#sim').isVisible() && await page.evaluate(() => document.activeElement.id === 'sim-h'));
      if (w < 1600) {
        const out = []; const seen = new Set();
        for (let i = 0; i < 160; i++) {
          await page.keyboard.press(i < 120 ? 'Tab' : 'Shift+Tab');
          const r = await page.evaluate(() => { const a = document.activeElement; return { inside: !!a.closest('#sim') || a.hasAttribute('data-sim-toggle'), t: (a.textContent || '').trim().slice(0, 20) }; });
          seen.add(r.t);
          if (!r.inside) out.push(i + ':' + r.t);
        }
        ok(`panel ${w}px: Tab i Shift+Tab (160×) zostają w panelu i na przycisku „Symulacja”`, out.length === 0 && seen.size > 20, out.slice(0, 5).join(' | ') + ' seen=' + seen.size);
      } else {
        await page.keyboard.press('Shift+Tab'); await page.keyboard.press('Shift+Tab');
        ok(`panel ${w}px: panel obok strony (nie przykrywa), Shift+Tab wraca do strony`, await page.evaluate(() => document.body.classList.contains('sim-open') && !document.activeElement.closest('#sim')));
      }
      // Escape z wnętrza panelu (np. z przycisku skrótu)
      await page.locator('#sim .sc button').first().focus();
      await page.keyboard.press('Escape'); await page.waitForTimeout(50);
      ok(`panel ${w}px: Escape zamyka i wraca fokus na „Symulacja”`, await page.locator('#sim').isHidden() && await page.evaluate(() => document.activeElement.hasAttribute('data-sim-toggle')));
      // Enter na skrócie z klawiatury działa i (poniżej 1600 px) zamyka panel
      await page.keyboard.press('Enter'); await page.waitForTimeout(50);
      await page.locator('#sim .sc button', { hasText: 's09.2' }).focus(); await page.keyboard.press('Enter'); await page.waitForTimeout(300);
      ok(`panel ${w}px: skrót z klawiatury (s09.2) działa`, (await url(page)) === '/cennik/#dodatki' && (w >= 1600 || await page.locator('#sim').isHidden()));
      await page.context().close();
    }
    // 3e. akordeon FAQ i karuzele (skrót; pełny test w test2 część 4)
    {
      const page = await newPage(390);
      await hash(page, 's10');
      const q = page.locator('main [data-acc]').first();
      await q.focus(); await page.keyboard.press('Enter');
      ok('FAQ: Enter rozwija, aria-expanded', (await q.getAttribute('aria-expanded')) === 'true');
      await hash(page, 's01');
      await page.focus('main [data-track="fleet"]'); await page.keyboard.press('ArrowRight'); await page.waitForTimeout(400);
      ok('s01 flota: strzałka w prawo → „2 z 2”', (await page.locator('main [data-count="fleet"]').innerText()) === '2 z 2');
      await hash(page, 's02');
      await page.focus('main [data-track="gal"]'); await page.keyboard.press('ArrowRight'); await page.waitForTimeout(400);
      ok('s02 galeria: strzałka w prawo przewija', await page.evaluate(() => document.querySelector('[data-track="gal"]').scrollLeft > 0));
      await page.context().close();
    }
  }

  // 4. Widoczny fokus na każdym elemencie osiąganym Tabem, na każdym ekranie (390 i 1440): outline ≠ none, kontrast ≥ 3:1
  if (PARTS.includes('4')) {
    for (const w of [390, 1440]) {
      const page = await newPage(w);
      const bad = []; let total = 0; const per = [];
      for (const s of SCREENS) {
        const t0 = total;
        await openScreen(page, s);
        if (s === 's10') await page.evaluate(() => document.querySelector('[data-acc]').click());
        await page.evaluate(() => { document.activeElement.blur(); window.scrollTo(0, 0); });
        await page.focus('.skip');
        const seen = new Set(); let prevKey = null;
        for (let i = 0; i < 900; i++) {
          await page.keyboard.press('Tab');
          const r = await page.evaluate(() => {
            const a = document.activeElement;
            if (!a || a === document.body || a.closest('#sim')) return { end: true };
            const lum = (c) => { const m = c.match(/[\d.]+/g).map(Number); const f = (v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); }; return 0.2126 * f(m[0]) + 0.7152 * f(m[1]) + 0.0722 * f(m[2]); };
            const ratio = (x, y) => { const [l1, l2] = [lum(x), lum(y)].sort((p, q) => q - p); return (l1 + 0.05) / (l2 + 0.05); };
            const bgOf = (el) => { for (let e = el; e; e = e.parentElement) { const c = getComputedStyle(e).backgroundColor; const m = c.match(/[\d.]+/g); if (m && (m.length < 4 || +m[3] > 0.5)) return c; } return 'rgb(255,255,255)'; };
            const cs = getComputedStyle(a);
            const off = parseFloat(cs.outlineOffset);
            const bg = off >= 0 ? bgOf(a.parentElement) : bgOf(a);
            const key = [...document.querySelectorAll('*')].indexOf(a) + ':' + (a.id || a.tagName);
            const b = a.getBoundingClientRect();
            return { key, fv: a.matches(':focus-visible'), style: cs.outlineStyle, width: parseFloat(cs.outlineWidth), color: cs.outlineColor, bg, ratio: cs.outlineStyle === 'none' ? 0 : Math.round(ratio(cs.outlineColor, bg) * 100) / 100, txt: (a.innerText || a.getAttribute('aria-label') || a.id || a.tagName).trim().slice(0, 25), w: b.width, h: b.height };
          });
          if (r.end) break;
          if (r.key === prevKey) continue; // pole daty: kilka przystanków w jednym elemencie
          prevKey = r.key;
          if (seen.has(r.key)) break;
          seen.add(r.key); total++;
          if (!r.fv || r.style === 'none' || r.width < 2 || r.ratio < 3) bad.push(`${s} „${r.txt}” ${r.style} ${r.width}px ${r.color} na ${r.bg} = ${r.ratio}`);
          if (r.w < 1 || r.h < 1) bad.push(`${s} „${r.txt}” niewidoczny element z fokusem ${r.w}×${r.h}`);
        }
        per.push(s + ':' + (total - t0));
      }
      const uniq = [...new Set(bad)];
      ok(`widoczny fokus ${w}px: ${total} przystanków Tab na ${SCREENS.length} ekranach (outline ≥ 2 px, kontrast ≥ 3:1) [${per.join(' ')}]`, uniq.length === 0, uniq.slice(0, 12).join(' | '));
      await page.context().close();
    }
    // pasek prototypu i panel: fokus też widoczny
    const page = await newPage(390);
    await page.focus('[data-sim-toggle]'); await page.keyboard.press('Enter'); await page.keyboard.press('Tab');
    const r = await page.evaluate(() => { const a = document.activeElement; const cs = getComputedStyle(a); return a.matches(':focus-visible') && cs.outlineStyle !== 'none' && cs.outlineColor === 'rgb(255, 255, 255)'; });
    ok('panel: fokus widoczny (biały obrys na ciemnym tle)', r);
    await page.context().close();
  }

  // 5. 320/360/390/1440: każdy ekran i każdy skrót bez przewijania w bok (360 nowe w etapie 3; 320/390/1440 w test2 cz. 1)
  if (PARTS.includes('5')) {
    for (const w of [360]) {
      const page = await newPage(w);
      const bad = [];
      for (const s of SCREENS.concat(['s03', 's17'])) { await openScreen(page, s); const ov = await overflow(page); if (ov > 0) bad.push(s + ':' + ov); }
      await page.click('[data-menu-toggle]'); if ((await overflow(page)) > 0) bad.push('menu');
      await page.click('[data-menu-toggle]');
      await openPanel(page); if ((await overflow(page)) > 0) bad.push('panel');
      const ids = await allShortcuts(page);
      for (let i = 0; i < ids.length; i++) { await scIdx(page, i, 200); const ov = await overflow(page); if (ov > 0) bad.push(ids[i] + '#' + i + ':' + ov); }
      ok(`${w}px: ${SCREENS.length + 2} ekranów, menu, panel i ${ids.length} skrótów bez przewijania w bok`, bad.length === 0, bad.join(' '));
      await page.context().close();
    }
    // pola dat mieszczą najszerszą datę (28.08.2028) – w etapie 3 ucinały dzień przy 320/360/375 px
    for (const w of [320, 360, 375, 390, 1440]) {
      const page = await newPage(w);
      const bad = [];
      for (const s of ['s01', 's03', 's04', 's07']) {
        await hash(page, s === 's07' ? 's07' : s); await page.waitForTimeout(150);
        const r = await page.evaluate(() => [...document.querySelectorAll('main input[type="date"]')].filter((e) => e.getClientRects().length).map((e) => { const cs = getComputedStyle(e); const c = document.createElement('canvas').getContext('2d'); c.font = cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily; return { id: e.id, free: Math.round(e.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight) - 24 - c.measureText('28.08.2028').width) }; }));
        r.forEach((x) => { if (x.free < 0) bad.push(s + ' ' + x.id + ' ' + x.free + 'px'); });
      }
      ok(`${w}px: pola dat mieszczą „28.08.2028” (s01, s03, s04, s07)`, bad.length === 0, bad.join(' '));
      await page.context().close();
    }
    // 320 i 1440 z otwartym panelem i notatką (nowy element etapu 3)
    for (const w of [320, 390, 1440]) {
      const page = await newPage(w);
      await openPanel(page);
      const r = await page.evaluate(() => { const b = document.querySelector('#sim'); return { ov: document.documentElement.scrollWidth - document.documentElement.clientWidth, inner: b.querySelector('.sim-body').scrollWidth - b.querySelector('.sim-body').clientWidth }; });
      ok(`${w}px: panel z notatką bez przewijania w bok`, r.ov <= 0 && r.inner <= 0, JSON.stringify(r));
      await page.context().close();
    }
  }

  // 6. Kontrolki panelu: każda wartość P1, P3–P11 i reset zmienia to, co powinna
  if (PARTS.includes('6')) {
    const page = await newPage(390);
    ok('P11: stały „teraz” 3.02.2027 11:15 w panelu i min daty odbioru', (await page.locator('#sim').innerText()).includes('śr 3.02.2027, 11:15') && (await hash(page, 's04'), (await page.getAttribute('#f-start', 'min')) === '2027-02-03'));
    for (const [v, u] of [['s01', '/?utm_source=google&utm_medium=cpc&utm_campaign=lato-2027'], ['s02', '/kampery/baron-573/?utm_source=google&utm_medium=cpc&utm_campaign=lato-2027'], ['s04', '/zapytanie/?utm_source=google&utm_medium=cpc&utm_campaign=lato-2027']]) {
      await openPanel(page); await page.click(`#sim [data-p1="${v}"]`); await page.waitForTimeout(1300);
      ok(`P1 ${v}: ekran, adres z UTM, stoper ruszył`, (await pid(page)) === v && (await url(page)) === u && /^0:0[1-9]/.test(await page.locator('[data-timer]').innerText()));
    }
    // P3: każdy wynik
    const sendAnna = async (p3, p4, p5) => {
      await hash(page, 's04'); await setSel(page, '[data-p3]', p3); await setSel(page, '[data-p4]', p4 || 'online'); await setSel(page, '[data-p5]', p5 || '1000');
      await openPanel(page); await page.locator('#sim [data-p6-list] button', { hasText: 'poprawnie (Anna)' }).click(); await page.waitForTimeout(100);
      await page.click('form[data-form] [data-submit]');
    };
    for (const v of ['201', '200', '503', '429', '4xx']) {
      await sendAnna(v); await page.waitForTimeout(1400);
      ok(`P3 ${v}: zwykłe potwierdzenie s05`, (await pid(page)).startsWith('s05') && (await mainText(page)).includes('Dziękujemy'));
    }
    await sendAnna('server'); await page.waitForTimeout(1400);
    ok('P3 awaria serwera: komunikat „zadzwoń”, dane zostają', (await pid(page)) === 's04' && (await page.locator('[data-result]').innerText()).includes('Nie udało się wysłać') && (await page.inputValue('#f-name')) === 'Anna Wiśniewska');
    await sendAnna('201', 'nosend'); await page.waitForTimeout(1400);
    ok('P4 brak sieci przy wysyłce: komunikat „Brak sieci”, dane zostają', (await page.locator('[data-result]').innerText()).includes('Brak sieci') && (await page.inputValue('#f-email')) === 'anna@example.com');
    await hash(page, 's01'); await setSel(page, '[data-p4]', 'offline'); await page.evaluate(() => { location.hash = 's04'; }); await page.waitForTimeout(200);
    ok('P4 offline: /zapytanie/ → strona offline s16', (await pid(page)) === 's16');
    await page.evaluate(() => { location.hash = 's13'; }); await page.waitForTimeout(200);
    ok('P4 offline: Księga z pamięci', (await pid(page)) === 's13' && (await mainText(page)).includes('zawsze w pamięci'));
    await online(page);
    // P5
    await sendAnna('201', 'online', '5000'); await page.waitForTimeout(2500);
    const busy5 = await page.evaluate(() => document.querySelector('[data-submit]').disabled && document.querySelector('form[data-form]').getAttribute('aria-busy') === 'true');
    await page.waitForTimeout(3200);
    ok('P5 5 s: po 2,5 s nadal „Wysyłamy…”, po 5,7 s potwierdzenie', busy5 && (await pid(page)).startsWith('s05'));
    await sendAnna('201', 'online', 'inf'); await page.waitForTimeout(1500);
    ok('P5 bez końca: przycisk zablokowany „Wysyłamy…”', await page.evaluate(() => document.querySelector('[data-submit]').disabled && document.querySelector('[data-submit]').textContent.includes('Wysyłamy')));
    await setSel(page, '[data-p5]', '1000');
    // P6: każdy preset wypełnia formularz
    const P6 = { 'poprawnie (Anna)': ['#f-name', 'Anna Wiśniewska'], 'z błędami': ['#f-email', 'anna@example'], 'odbiór w przeszłości': ['#f-start', '2027-02-01'], 'zwrot przed odbiorem': ['#f-end', '2027-07-09'], '5 osób w Baron 573': ['#f-people', '5'], 'weekend krótszy niż minimum': ['#f-start', '2027-03-12'] };
    for (const [label, [sel, val]] of Object.entries(P6)) {
      await hash(page, 's04'); await openPanel(page); await page.locator('#sim [data-p6-list] button', { hasText: label }).click(); await page.waitForTimeout(150);
      ok(`P6 „${label}”: ${sel} = ${val}`, (await page.inputValue(sel)) === val);
    }
    ok('P6 „5 osób”: podpowiedź o miejscach', await page.evaluate(() => true) && (await (async () => { await hash(page, 's04'); await openPanel(page); await page.locator('#sim [data-p6-list] button', { hasText: '5 osób' }).click(); await page.waitForTimeout(150); return page.locator('#h-seats').isVisible(); })()));
    // P7: każda data → sezon
    const P7 = { '15.02': 'Sezon niski', '01.05': 'Sezon wysoki', '20.05': 'Sezon średni', '10.07': 'Sezon wysoki', '15.09': 'Sezon średni' };
    for (const [d, sezon] of Object.entries(P7)) {
      await openPanel(page); await page.locator('#sim [data-p7-list] button', { hasText: d }).click(); await page.waitForTimeout(250);
      const r = await page.evaluate(() => { const el = [...document.querySelectorAll('main [data-active]')].map((e) => e.textContent); return el.join(' '); });
      ok(`P7 ${d}: podświetlony ${sezon} „Twój termin”`, r.includes(sezon) && r.includes('Twój termin'), r.slice(0, 80));
    }
    // P8
    await openPanel(page); await page.click('#sim [data-p8="none"]'); await page.waitForTimeout(250);
    ok('P8 bez wysłanego zapytania → /zapytanie/', (await pid(page)) === 's04');
    await openPanel(page); await page.click('#sim [data-p8="sent"]'); await page.waitForTimeout(250);
    ok('P8 po wysłaniu → s05 z podsumowaniem', (await pid(page)) === 's05' && (await mainText(page)).includes('Anna Wiśniewska'));
    await openPanel(page); await page.click('#sim [data-p8="refresh"]'); await page.waitForTimeout(250);
    ok('P8 odświeżenie → s05.5 bez drugiej wysyłki', (await mainText(page)).includes('nic nie zostało wysłane drugi raz'));
    // P9 i podgląd dokumentu
    await setSel(page, '[data-p9]', 'zatwierdzony'); await page.waitForTimeout(100);
    ok('P9 zatwierdzone: 5 linków w stopce', (await page.locator('footer [data-footer-docs] a').count()) === 5);
    await openPanel(page); await page.click('#sim [data-p9-open]'); await page.waitForTimeout(250);
    ok('P9 „otwórz dokument” przy zatwierdzonych → s14.1 bez paska PROJEKT', (await pid(page)) === 's14' && !(await mainText(page)).includes('PROJEKT – nie publikować'));
    await setSel(page, '[data-p9]', 'projekt'); await page.waitForTimeout(250);
    ok('P9 projekt na s14: pasek PROJEKT, stopka bez linków', (await mainText(page)).includes('PROJEKT – nie publikować') && (await page.locator('footer [data-footer-docs] a').count()) === 0);
    // P10
    await setSel(page, '[data-p10]', 'test'); await page.waitForTimeout(150);
    ok('P10 wartości testowe w stopce', (await page.locator('footer').innerText()).includes('+48 000 000 000'));
    await setSel(page, '[data-p10]', 'ph'); await page.waitForTimeout(150);
    ok('P10 placeholdery w stopce', (await page.locator('footer').innerText()).includes('__FIRMA_TELEFON__'));
    // Reset
    await setSel(page, '[data-p3]', '503'); await setSel(page, '[data-p4]', 'offline');
    await openPanel(page); await page.click('#sim [data-reset]'); await page.waitForTimeout(1200);
    ok('Reset: P3=201, P4=online, s01, stoper wyzerowany', (await page.inputValue('[data-p3]')) === '201' && (await page.inputValue('[data-p4]')) === 'online' && (await pid(page)) === 's01' && (await page.locator('[data-timer]').innerText()) === '–');
    // przyciski na stronie: „Spróbuj ponownie” (s16.2), „Zapytaj o ten kamper”, „zmień”
    await sc(page, 's16.2'); await page.click('main [data-retry]'); await page.waitForTimeout(250);
    ok('s16.2 „Spróbuj ponownie” po powrocie sieci → /zapytanie/', (await pid(page)) === 's04');
    await hash(page, 's02'); await page.click('main [data-ask]'); await page.waitForTimeout(500);
    ok('s02 „Zapytaj o ten kamper” przewija do formularza', await page.evaluate(() => { const b = document.querySelector('form[data-form]').getBoundingClientRect(); return b.top < innerHeight && b.bottom > 0; }));
    await page.context().close();
  }

  // 7. Ciemny motyw systemu nic nie zmienia; kontrast nowych elementów z etapu 2
  if (PARTS.includes('7')) {
    const styles = async (page) => page.evaluate(() => [...document.querySelectorAll('body *')].filter((e) => e.getClientRects().length).map((e) => { const c = getComputedStyle(e); return [c.color, c.backgroundColor, c.borderTopColor, c.outlineColor, c.colorScheme, c.fill, c.stroke].join(';'); }).join('\n'));
    // Porównanie zrzutów w przeglądarce (canvas): różnica = piksel z kanałem różnym o > 32; wygładzanie glifów różni się nawet między dwoma jasnymi kontekstami
    const cmp = await (await browser.newContext()).newPage();
    const imgDiff = (a, b) => cmp.evaluate(async ([a, b]) => {
      const load = (s) => new Promise((r) => { const i = new Image(); i.onload = () => r(i); i.src = 'data:image/png;base64,' + s; });
      const [A, B] = [await load(a), await load(b)];
      const c = document.createElement('canvas'); c.width = A.width; c.height = A.height; const x = c.getContext('2d');
      x.drawImage(A, 0, 0); const da = x.getImageData(0, 0, c.width, c.height).data; x.drawImage(B, 0, 0); const db = x.getImageData(0, 0, c.width, c.height).data;
      let n = 0; for (let i = 0; i < da.length; i += 4) if (Math.max(Math.abs(da[i] - db[i]), Math.abs(da[i + 1] - db[i + 1]), Math.abs(da[i + 2] - db[i + 2])) > 32) n++;
      return { n, share: n / (c.width * c.height) };
    }, [a.toString('base64'), b.toString('base64')]);
    const soft = [];
    for (const w of [390, 1440]) {
      const L = await newPage(w, { colorScheme: 'light' });
      const D = await newPage(w, { colorScheme: 'dark' });
      ok(`${w}px: prefers-color-scheme dark aktywne w kontekście`, await D.evaluate(() => matchMedia('(prefers-color-scheme: dark)').matches));
      const bad = [];
      for (const s of SCREENS.concat(['s03.3', 's04.15', 's13.5'])) {
        for (const p of [L, D]) { if (s.includes('.')) await sc(p, s); else await openScreen(p, s); await p.evaluate(() => window.scrollTo(0, 0)); }
        if ((await styles(L)) !== (await styles(D))) bad.push(s + ' style');
        const [a, b] = [await L.screenshot({ fullPage: false }), await D.screenshot({ fullPage: false })];
        if (!a.equals(b)) { const d = await imgDiff(a, b); if (d.share > 0.01) bad.push(s + ' zrzut ' + JSON.stringify(d)); else soft.push(s + ':' + d.n + 'px'); }
      }
      ok(`${w}px: ciemny motyw systemu = jasny (style i zrzuty ${SCREENS.length + 3} widoków; drobne różnice wygładzania: ${soft.splice(0).join(' ') || 'brak'})`, bad.length === 0, bad.join(' '));
      ok(`${w}px: color-scheme: light na html`, await D.evaluate(() => getComputedStyle(document.documentElement).colorScheme === 'light'));
      // pola formularza (natywne kontrolki) w ciemnym motywie systemu: jasne tło
      await D.evaluate(() => { location.hash = 's04'; }); await D.waitForTimeout(200);
      ok(`${w}px: pola formularza jasne przy ciemnym motywie systemu`, await D.evaluate(() => [...document.querySelectorAll('main input, main select, main textarea')].every((e) => getComputedStyle(e).colorScheme === 'light' && getComputedStyle(e).backgroundColor === 'rgb(251, 248, 244)' || e.type === 'checkbox')));
      await L.context().close(); await D.context().close();
    }
    // Kontrast z wyrenderowanych kolorów
    const page = await newPage(1440);
    const measure = (sel, uiSel) => page.evaluate(([sel, uiSel]) => {
      const lum = (c) => { const m = c.match(/[\d.]+/g).map(Number); const f = (v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); }; return 0.2126 * f(m[0]) + 0.7152 * f(m[1]) + 0.0722 * f(m[2]); };
      const ratio = (x, y) => { const [l1, l2] = [lum(x), lum(y)].sort((p, q) => q - p); return (l1 + 0.05) / (l2 + 0.05); };
      const bgOf = (el) => { for (let e = el; e; e = e.parentElement) { const c = getComputedStyle(e).backgroundColor; const m = c.match(/[\d.]+/g); if (m && (m.length < 4 || +m[3] > 0.5)) return c; } return 'rgb(255,255,255)'; };
      const out = { min: 99, n: 0, worst: '', ui: [] };
      document.querySelectorAll(sel).forEach((root) => {
        const tw = document.createTreeWalker(root, NodeFilter.SHOW_TEXT); let t;
        while ((t = tw.nextNode())) {
          const el = t.parentElement; if (!t.textContent.trim() || el.closest('.sid,.simnote,.sr-only') || !el.getClientRects().length) continue;
          const cs = getComputedStyle(el); const r = ratio(cs.color, bgOf(el)); const big = parseFloat(cs.fontSize) >= 24 || (parseFloat(cs.fontSize) >= 18.66 && +cs.fontWeight >= 700);
          out.n++; const need = big ? 3 : 4.5;
          if (r / need < out.min) { out.min = Math.round(r / need * 100) / 100; out.worst = t.textContent.trim().slice(0, 30) + ' ' + cs.color + ' na ' + bgOf(el) + ' = ' + r.toFixed(2) + ':1 (próg ' + need + ')'; }
        }
      });
      if (uiSel) document.querySelectorAll(uiSel[0]).forEach((el) => { const cs = getComputedStyle(el); const c = cs[uiSel[1]]; out.ui.push(Math.round(ratio(c, bgOf(el.parentElement)) * 100) / 100); });
      return out;
    }, [sel, uiSel || null]);
    const report = async (label, view, sel, ui, uiMin) => {
      if (view.includes('.')) await sc(page, view); else await openScreen(page, view);
      const m = await measure(sel, ui);
      const uiOk = !ui || (m.ui.length > 0 && Math.min(...m.ui) >= (uiMin || 3));
      ok(`kontrast ${label} (${view}): ${m.n} tekstów, najsłabszy ${m.worst}; UI ${ui ? Math.min(...m.ui) + ':1' : '–'}`, m.n > 0 && m.min >= 1 && uiOk, m.worst + ' ui=' + m.ui.join(','));
    };
    await report('tagi „do potwierdzenia”', 's07', 'main .tag', ['main .tag', 'borderTopColor']);
    await report('tagi „do decyzji”/„do prawnika”', 's09', 'main .tag', ['main .tag', 'borderTopColor']);
    await report('tabela porównania', 's18.1', 'main table', ['main table', 'borderTopColor']);
    await report('spis Księgi', 's13', 'main nav[aria-labelledby]');
    await report('podpowiedź PWA', 's13', '#pwa-hint', ['#pwa-hint svg', 'color']);
    await report('ostrzeżenia Księgi', 's13', 'main [data-warn]', ['main [data-warn]', 'borderLeftColor']);
    await report('pasek PROJEKT', 's14.2', 'main .msg-warning', ['main .msg-warning', 'borderLeftColor']);
    await report('spis § dokumentu', 's14.2', 'main nav[aria-labelledby]');
    await report('pusty kadr (DS-21)', 's11', 'main .border-dashed[role="img"]');
    await report('wszystko na s06–s16', 's12', 'main, footer');
    // tekst całych ekranów (poza zdjęciami z tytułem)
    const allBad = [];
    for (const s of SCREENS) {
      await openScreen(page, s);
      const m = await measure('main, header, footer');
      if (m.min < 1) allBad.push(s + ': ' + m.worst);
    }
    ok('kontrast tekstu na wszystkich ekranach ≥ 4,5:1 (duży ≥ 3:1)', allBad.length === 0, allBad.join(' | '));
    await page.context().close();
  }

  ok('brak błędów JS w konsoli', errors.length === 0, errors.slice(0, 5).join(' | '));
  const fails = results.filter((r) => r[0] === 'FAIL');
  console.log(`\nczęść ${PARTS}: ${results.length - fails.length}/${results.length} PASS`);
  await browser.close();
})();
