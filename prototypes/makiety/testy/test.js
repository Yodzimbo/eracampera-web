const { chromium } = require('playwright-core');
const path = require('path');
const FILE = require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href;
const OUT = require('fs').mkdtempSync(require('path').join(require('os').tmpdir(), 'makiety-')) + '/';
const results = [];
const ok = (name, cond, info) => { results.push([cond ? 'PASS' : 'FAIL', name, info || '']); };

(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM || process.env.HOME + '/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome' });
  const errors = [];
  async function newPage(w, h) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h || 900 }, reducedMotion: 'reduce' });
    const page = await ctx.newPage();
    page.on('console', (m) => { if (m.type() === 'error') errors.push(w + ': ' + m.text()); });
    page.on('pageerror', (e) => errors.push(w + ' pageerror: ' + e.message));
    await page.goto(FILE);
    await page.waitForSelector('html[data-proto-ready]', { timeout: 8000 });
    return page;
  }
  const overflow = (page) => page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
  const openPanel = async (page) => { if ((await page.getAttribute('[data-sim-toggle]', 'aria-expanded')) !== 'true') await page.click('[data-sim-toggle]'); };
  const sc = async (page, id, nth) => { await openPanel(page); await page.locator('#sim .sc button', { hasText: new RegExp('^' + id.replace('.', '\\.') + ' ') }).nth(nth || 0).click(); await page.waitForTimeout(150); };
  const mainText = (page) => page.locator('main').innerText();

  // 1. Overflow i błędy na ekranach przy 360/390/1440
  for (const w of [320, 360, 390, 1440]) {
    const page = await newPage(w, w > 1000 ? 900 : 844);
    for (const h of ['s01', 's02', 's04', 's05', 's15', 's16', 's06', 's07', 's03.3', 's04.6', 's03.6', 's03.7', 's03.11', 's04.2', 's05.1']) {
      await page.evaluate((x) => { location.hash = x; }, h);
      await page.waitForTimeout(120);
      const ov = await overflow(page);
      ok(`overflow ${w}px #${h}`, ov <= 0, 'scrollWidth-clientWidth=' + ov);
    }
    // menu mobilne i panel
    if (w < 1024) {
      await page.evaluate(() => { location.hash = 's01'; });
      await page.waitForTimeout(100);
      await page.click('[data-menu-toggle]');
      ok(`menu mobilne otwiera się ${w}`, await page.isVisible('#menu-mobile'));
      ok(`overflow ${w} menu`, (await overflow(page)) <= 0);
      await page.click('[data-menu-toggle]');
    }
    await openPanel(page);
    ok(`overflow ${w} panel otwarty`, (await overflow(page)) <= 0);
    await page.click('[data-sim-close]');
    await page.context().close();
  }

  // 2. Ścieżka główna A (telefon 390): s01 → karta → P6 Anna → wyślij → s05
  {
    const page = await newPage(390, 844);
    const t0 = Date.now();
    await page.locator('main a.tlink', { hasText: 'Zobacz kampera' }).first().click();
    await page.waitForTimeout(100);
    ok('A: karta kampera po kliknięciu', (await page.locator('main h1').innerText()) === 'Elnagh Baron 573');
    ok('A: hash #s02', (await page.evaluate(() => location.hash)) === '#s02');
    ok('A: fokus na H1', await page.evaluate(() => document.activeElement && document.activeElement.tagName === 'H1'));
    await page.click('[data-ask]');
    await page.waitForTimeout(400);
    const formTop = await page.evaluate(() => document.getElementById('zapytanie').getBoundingClientRect().top);
    ok('A: „Zapytaj o ten kamper” przewija do formularza', formTop >= 0 && formTop < 300, 'top=' + Math.round(formTop));
    await openPanel(page);
    await page.locator('[data-p6-list] button', { hasText: 'poprawnie (Anna)' }).click();
    ok('A: panel zamyka się na telefonie po akcji', !(await page.isVisible('#sim')));
    ok('A: preset Anna wpisany', (await page.inputValue('#f-name')) === 'Anna Wiśniewska');
    ok('A: sezon wysoki podświetlony', await page.evaluate(() => document.querySelector('[data-season="wysoki"]').hasAttribute('data-active')));
    await page.click('[data-submit]');
    ok('A: przycisk „Wysyłamy…” i aria-busy', (await page.textContent('[data-submit]')) === 'Wysyłamy…' && (await page.getAttribute('[data-submit]', 'aria-busy')) === 'true');
    await page.waitForFunction(() => location.hash === '#s05', null, { timeout: 4000 });
    await page.waitForTimeout(100);
    const t = await mainText(page);
    ok('A: s05 H1', t.includes('Dziękujemy, zapytanie dotarło.'));
    ok('A: s05 co dalej 24 h', t.includes('Odpowiedź w ciągu 24 godzin'));
    ok('A: s05 zadatek', t.includes('Zadatek 30% w ciągu 3 dni od potwierdzenia'));
    ok('A: s05 odbiór', t.includes('Odbiór w Kamieńcu Wrocławskim'));
    ok('A: s05 zdanie o zajętym terminie', t.includes('Jeśli termin będzie zajęty, zaproponujemy inny albo drugi kamper.'));
    ok('A: s05 mail', t.includes('wysłaliśmy też na adres anna@example.com'));
    ok('A: s05 podsumowanie', t.includes('Elnagh Baron 573') && t.includes('10.07.2027 – 17.07.2027') && t.includes('7 dób') && t.includes('+48 600 100 200'));
    ok('A: s05 bez numeru zgłoszenia', !t.includes('www-2027'));
    ok('A: adres /zapytanie/wyslano/', (await page.textContent('[data-url]')) === '/zapytanie/wyslano/');
    await page.screenshot({ path: OUT + 'a-390-s05.png', fullPage: true });
    // powrót: pusty formularz (L20)
    await page.goBack();
    await page.waitForTimeout(200);
    ok('A: powrót pokazuje pusty formularz', (await page.evaluate(() => location.hash)) === '#s02' && (await page.inputValue('#f-name')) === '');
    ok('A: czas ścieżki (automat) < 2 min', Date.now() - t0 < 120000);
    await page.context().close();
  }

  // 3. Ścieżka główna B: s01 → szybki formularz → s04.2 → s05 (1440)
  {
    const page = await newPage(1440, 900);
    await page.fill('#q1-od', '2027-07-10');
    await page.fill('#q1-do', '2027-07-17');
    await page.selectOption('#q1-os', '4');
    await page.click('[data-quick="1"] button[type=submit]');
    await page.waitForTimeout(200);
    ok('B: s04 po szybkim formularzu', (await page.evaluate(() => location.hash)) === '#s04');
    ok('B: s04.2 dane przeniesione', (await page.inputValue('#f-start')) === '2027-07-10' && (await page.inputValue('#f-end')) === '2027-07-17' && (await page.inputValue('#f-people')) === '4');
    ok('B: kursor na pierwszym pustym polu', await page.evaluate(() => document.activeElement.id === 'f-name'));
    ok('B: adres z parametrami', (await page.textContent('[data-url]')).includes('/zapytanie/?od=2027-07-10&do=2027-07-17&osoby=4'));
    ok('B: znacznik s04.2', (await mainText(page)).includes('s04.2'));
    await page.fill('#f-name', 'Jan Test');
    await page.fill('#f-phone', '600 700 800');
    await page.check('#f-consent');
    await page.click('[data-submit]');
    await page.waitForFunction(() => location.hash === '#s05', null, { timeout: 4000 });
    const t = await mainText(page);
    ok('B: s05 podsumowanie z kamperem „Bez znaczenia”', t.includes('Bez znaczenia') && t.includes('Jan Test') && t.includes('600 700 800'));
    ok('B: s05 bez informacji o mailu, gdy brak e-maila', !t.includes('wysłaliśmy też na adres'));
    await page.screenshot({ path: OUT + 'b-1440-s05.png', fullPage: true });
    await page.context().close();
  }

  // 4. Stany z panelu
  {
    const page = await newPage(390, 844);
    const expect = async (id, nth, checks, shot) => {
      await sc(page, id, nth);
      for (const [label, fn] of checks) ok(`${id}${nth ? '#' + nth : ''}: ${label}`, await fn());
      if (shot) await page.screenshot({ path: OUT + shot, fullPage: false });
    };
    const has = (s) => async () => (await mainText(page)).includes(s);
    const hasNot = (s) => async () => !(await mainText(page)).includes(s);
    const hashIs = (h) => async () => (await page.evaluate(() => location.hash)) === h;

    await expect('s01.2', 0, [['brak daty', has('Podaj datę odbioru.')], ['aria-invalid', async () => (await page.getAttribute('#q1-od', 'aria-invalid')) === 'true']]);
    await expect('s01.2', 1, [['odbiór w przeszłości', has('Data odbioru nie może być w przeszłości.')]], 's01-2-390.png');
    await expect('s01.2', 2, [['zwrot ≤ odbiór', has('Data zwrotu musi być późniejsza niż data odbioru.')]]);
    await expect('s01.3', 0, [['→ s04', hashIs('#s04')], ['daty przeniesione', async () => (await page.inputValue('#f-start')) === '2027-07-10']]);
    await expect('s01.5', 0, [['menu otwarte', async () => page.isVisible('#menu-mobile')]], 's01-5-390.png');
    await expect('s01.6', 0, [['z pamięci', has('offline: strona z pamięci')], ['nadal s01', async () => (await page.locator('main h1').innerText()) === 'Wynajem kamperów Wrocław']]);
    await page.click('[data-sim-toggle]'); await page.click('[data-reset]'); await page.waitForTimeout(100);
    await expect('s02.5', 0, [['404', has('Nie ma takiej strony')], ['adres slug', has('/kampery/baron-999/')]]);
    await expect('s03.2', 0, [['Twój termin', async () => page.isVisible('[data-season="wysoki"] [data-badge]')], ['live', async () => (await page.textContent('[data-season-live]')).includes('wysokim')]], 's03-2-390.png');
    await expect('s03.3', 0, [['podsumowanie', has('Popraw zaznaczone pola (3).')], ['imię', has('Podaj imię i nazwisko.')], ['e-mail', has('Sprawdź adres e-mail.')], ['zgoda', has('Zaznacz zgodę')], ['fokus na podsumowaniu', async () => page.evaluate(() => document.activeElement.hasAttribute('data-summary'))], ['symulacja', has('symulacja')]], 's03-3-390.png');
    // link z podsumowania przenosi fokus do pola
    await page.locator('[data-summary] a').first().click();
    ok('s03.3: link w podsumowaniu ustawia fokus na polu', await page.evaluate(() => document.activeElement.id === 'f-name'));
    await expect('s03.4', 0, [['przeszłość', has('Data odbioru nie może być w przeszłości.')], ['podsumowanie (1)', has('Popraw zaznaczone pola (1).')]]);
    await expect('s03.5', 0, [['zwrot', has('Data zwrotu musi być późniejsza niż data odbioru.')]]);
    await expect('s03.6', 0, [['podpowiedź 5 osób', has('Baron 573 ma 4 miejsca, Baron 65 ma 5.')], ['bez blokady: brak błędu', hasNot('Popraw zaznaczone')]], 's03-6-390.png');
    // wysyłka mimo podpowiedzi
    await page.click('[data-submit]');
    await page.waitForFunction(() => location.hash === '#s05', null, { timeout: 4000 });
    ok('s03.6: zapytanie z 5 osobami da się wysłać', true);
    await expect('s03.7', 0, [['minimum', has('Minimalny najem w sezonie niskim to 3 doby, a Twój termin ma 2 doby.')]], 's03-7-390.png');
    await page.click('[data-submit]');
    await page.waitForFunction(() => location.hash === '#s05', null, { timeout: 4000 });
    ok('s03.7: krótszy termin da się wysłać', true);
    await expect('s03.8', 0, [['Wysyłamy…', async () => (await page.textContent('[data-submit]')) === 'Wysyłamy…'], ['disabled', async () => page.isDisabled('[data-submit]')], ['aria-busy', async () => (await page.getAttribute('[data-submit]', 'aria-busy')) === 'true']], 's03-8-390.png');
    // podwójne kliknięcie nie wysyła drugi raz
    await page.evaluate(() => document.querySelector('form[data-form]').requestSubmit());
    ok('s03.8: drugi submit w czasie wysyłki ignorowany', (await page.textContent('[data-submit]')) === 'Wysyłamy…');
    await expect('s03.9', 0, [['→ s05', async () => { await page.waitForFunction(() => location.hash === '#s05', null, { timeout: 4000 }); return true; }], ['201', has('wysłano (201)')]]);
    await expect('s03.10', 0, [['503 → zwykłe potwierdzenie', async () => { await page.waitForFunction(() => location.hash === '#s05', null, { timeout: 4000 }); const t = await mainText(page); return t.includes('Dziękujemy, zapytanie dotarło.') && t.includes('503'); }]], 's03-10-390.png');
    await expect('s03.11', 0, [['komunikat awarii', async () => { await page.waitForSelector('[data-result] [data-msg]', { timeout: 4000 }); return (await mainText(page)).includes('Nie udało się wysłać zapytania.'); }], ['dane zostały', async () => (await page.inputValue('#f-name')) === 'Anna Wiśniewska'], ['przycisk odblokowany', async () => !(await page.isDisabled('[data-submit]'))]], null);
    await page.locator('[data-result]').scrollIntoViewIfNeeded(); await page.screenshot({ path: OUT + 's03-11-390.png' });
    await expect('s03.12', 0, [['brak sieci', async () => { await page.waitForSelector('[data-result] [data-msg]', { timeout: 4000 }); return (await mainText(page)).includes('Brak sieci. Zadzwoń:'); }], ['dane zostały', async () => (await page.inputValue('#f-email')) === 'anna@example.com']]);
    await page.locator('[data-result]').scrollIntoViewIfNeeded(); await page.screenshot({ path: OUT + 's03-12-390.png' });
    await expect('s03.13', 0, [['→ s04', hashIs('#s04')], ['dane przeniesione', async () => (await page.inputValue('#f-name')) === 'Anna Wiśniewska' && (await page.inputValue('#f-crit')) === 'baron-573']]);
    await page.click('[data-sim-toggle]'); await page.click('[data-reset]'); await page.waitForTimeout(100);
    await expect('s04.3', 0, [['kryterium Baron 573', async () => (await page.inputValue('#f-crit')) === 'baron-573'], ['adres', async () => (await page.textContent('[data-url]')) === '/zapytanie/?kamper=baron-573']]);
    await expect('s04.4', 0, [['podpowiedź pomocy', has('Powiedz nam, ile osób jedzie')]]);
    await expect('s04.5', 0, [['Bez znaczenia', async () => (await page.inputValue('#f-crit')) === 'any']]);
    await expect('s04.6', 0, [['podsumowanie', has('Popraw zaznaczone pola (3).')], ['ID s04.6', has('s04.6')]]);
    await expect('s04.7', 0, [['przeszłość', has('Data odbioru nie może być w przeszłości.')]]);
    await expect('s04.8', 0, [['zwrot', has('Data zwrotu musi być późniejsza niż data odbioru.')]]);
    await expect('s04.9', 0, [['5 osób', has('Baron 573 ma 4 miejsca, Baron 65 ma 5.')]]);
    // przy „Bez znaczenia” podpowiedź znika
    await page.selectOption('#f-crit', 'any');
    ok('s04.9: przy „Bez znaczenia” brak podpowiedzi', !(await page.isVisible('#h-seats')));
    await expect('s04.10', 0, [['minimum', has('Minimalny najem w sezonie niskim')]]);
    await expect('s04.11', 0, [['Wysyłamy…', async () => (await page.textContent('[data-submit]')) === 'Wysyłamy…']]);
    await expect('s04.12', 0, [['→ s05', async () => { await page.waitForFunction(() => location.hash === '#s05', null, { timeout: 4000 }); return true; }]]);
    await expect('s04.13', 0, [['503 → s05', async () => { await page.waitForFunction(() => location.hash === '#s05', null, { timeout: 4000 }); return true; }]]);
    await expect('s04.14', 0, [['awaria', async () => { await page.waitForSelector('[data-result] [data-msg]', { timeout: 4000 }); return (await mainText(page)).includes('Nie udało się wysłać zapytania.'); }]]);
    await expect('s04.15', 0, [['brak sieci', async () => { await page.waitForSelector('[data-result] [data-msg]', { timeout: 4000 }); return (await mainText(page)).includes('Brak sieci. Zadzwoń:'); }]]);
    await expect('s04.16', 0, [['→ s16', has('Jesteś offline')], ['szkic', has('szkic do akceptacji')]], 's16-390.png');
    await page.click('[data-sim-toggle]'); await page.click('[data-reset]'); await page.waitForTimeout(100);
    await expect('s05.5', 1, [['bez zapytania → s04', async () => (await page.locator('main h1').innerText()) === 'Zapytaj o wolny termin'], ['komunikat', has('bez wysłanego zapytania')]]);
    await expect('s05.5', 0, [['odświeżenie', has('nic nie zostało wysłane drugi raz')], ['s05', has('Dziękujemy, zapytanie dotarło.')]]);
    await expect('s05.6', 0, [['offline → s16', has('Jesteś offline')]]);
    await page.click('[data-sim-toggle]'); await page.click('[data-reset]'); await page.waitForTimeout(100);
    await expect('s15.1', 0, [['404', has('Nie ma takiej strony')]], 's15-390.png');
    await expect('s16.2', 0, [['s16', has('Jesteś offline')]]);
    await page.click('[data-retry]');
    await page.waitForTimeout(200);
    ok('s16.2: „Spróbuj ponownie” przy sieci → s04', (await page.locator('main h1').innerText()) === 'Zapytaj o wolny termin');
    // nieznany hash → 404
    await page.evaluate(() => { location.hash = 'xyz'; });
    await page.waitForTimeout(150);
    ok('nieznany adres → s15', (await mainText(page)).includes('Nie ma takiej strony'));
    // etap 2: dawne zaślepki są pełnymi ekranami (H1 z treści); s14 publicznie (projekt) → 404
    const H1S = { s06: 'Dopasuj kampera do swojej podróży', s08: 'Jak wynająć kampera krok po kroku', s09: 'Cennik wynajmu kampera', s10: 'Najczęstsze pytania o wynajem kampera', s11: 'O EraCampera', s12: 'Kontakt', s13: 'Księga Pokładowa', s14: 'Nie ma takiej strony' };
    for (const s of Object.keys(H1S)) {
      await page.evaluate((x) => { location.hash = x; }, s);
      await page.waitForTimeout(80);
      ok(`ekran etapu 2 ${s} (H1)`, (await page.locator('main h1').innerText()).trim() === H1S[s]);
    }
    // flota: strzałki i licznik
    await page.evaluate(() => { location.hash = 's01'; });
    await page.waitForTimeout(100);
    await page.locator('#kampery').scrollIntoViewIfNeeded();
    ok('s01.4: licznik 1 z 2', (await page.textContent('[data-count="fleet"]')) === '1 z 2');
    await page.click('[data-next="fleet"]');
    await page.waitForTimeout(400);
    ok('s01.4: po strzałce 2 z 2', (await page.textContent('[data-count="fleet"]')) === '2 z 2');
    await page.screenshot({ path: OUT + 's01-4-390.png' });
    await page.context().close();
  }

  // 5. Zrzuty kluczowych ekranów
  for (const [w, h] of [[390, 844], [1440, 900]]) {
    const page = await newPage(w, h);
    for (const id of ['s01', 's02', 's04']) {
      await page.evaluate((x) => { location.hash = x; }, id);
      await page.waitForTimeout(150);
      await page.screenshot({ path: OUT + `${id}-${w}.png`, fullPage: true });
    }
    await sc(page, 's03.3');
    await page.screenshot({ path: OUT + `s03-3-${w}-view.png` });
    await page.context().close();
  }

  // 6. Rozmiary pisma w treści (bez hero, H1 karty, znaczników prototypu)
  for (const w of [390, 1440]) {
    const page = await newPage(w, 900);
    const sizes = {};
    for (const id of ['s01', 's02', 's04', 's05.1']) {
      await page.evaluate((x) => { location.hash = x; }, id);
      await page.waitForTimeout(150);
      const r = await page.evaluate(() => {
        const out = {};
        document.querySelectorAll('main *').forEach((el) => {
          if (el.closest('.sid, .simnote, [data-hero-title], #kamper-h1')) return;
          const own = [...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim());
          if (!own && !['INPUT', 'SELECT', 'TEXTAREA', 'BUTTON'].includes(el.tagName)) return;
          const cs = getComputedStyle(el);
          if (cs.display === 'none' || el.closest('[hidden]')) return;
          const fs = Math.round(parseFloat(cs.fontSize) * 10) / 10;
          (out[fs] = out[fs] || []).push(el.tagName + '.' + el.className);
        });
        return Object.fromEntries(Object.entries(out).map(([k, v]) => [k, v.length + ' np. ' + v.slice(0, 2).join(', ')]));
      });
      Object.entries(r).forEach(([k, v]) => { sizes[k] = (sizes[k] || '') + ' ' + id + ':' + v.split(' ')[0]; });
    }
    ok(`rozmiary pisma ${w}`, Object.keys(sizes).length === 3, JSON.stringify(sizes));
    await page.context().close();
  }

  await browser.close();
  ok('brak błędów JS w konsoli', errors.length === 0, errors.join(' | '));
  const fails = results.filter((r) => r[0] === 'FAIL');
  results.forEach((r) => { if (r[0] === 'FAIL' || process.argv.includes('-v')) console.log(r.join(' | ')); });
  console.log(`\n${results.length - fails.length}/${results.length} PASS`);
})();
