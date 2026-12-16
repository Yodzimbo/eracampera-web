// D77 powiększanie rzutów, D78 linki typu z danych + „Co będzie dalej” na s04, D79 porównanie jak w sklepie (s18)
const { chromium } = require('playwright-core');
const FILE = require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href;
const results = [];
const ok = (name, cond, info) => { results.push([cond ? 'PASS' : 'FAIL', name, info || '']); };

(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM || process.env.HOME + '/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome' });
  const errors = [];
  async function newPage(w, h) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h || (w > 1000 ? 900 : 844) }, reducedMotion: 'reduce' });
    const page = await ctx.newPage();
    page.on('console', (m) => { if (m.type() === 'error') errors.push(w + ': ' + m.text()); });
    page.on('pageerror', (e) => errors.push(w + ' pageerror: ' + e.message));
    await page.goto(FILE);
    await page.waitForSelector('html[data-proto-ready]', { timeout: 8000 });
    return page;
  }
  const hash = async (page, h) => { await page.evaluate((x) => { location.hash = x; }, h); await page.waitForTimeout(250); };
  const overflow = (page) => page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
  const dlgOpen = (page) => page.evaluate(() => document.querySelector('[data-plan-dlg]').open);
  const imgW = (page) => page.evaluate(() => Math.round(document.querySelector('[data-plan-img]').getBoundingClientRect().width));

  // 1. Rzuty: s02, s07, s06, s18 przy 390 i 1440
  for (const w of [390, 1440]) {
    const page = await newPage(w);
    for (const [scr, n] of [['s02', 1], ['s07', 1], ['s06', 2]]) {
      await hash(page, scr);
      const btns = await page.locator('main [data-plan]').count();
      ok(`${w} ${scr}: ${n} rzut(y) jako przycisk`, btns === n, String(btns));
      for (let i = 0; i < n; i++) {
        const b = page.locator('main [data-plan]').nth(i);
        await b.scrollIntoViewIfNeeded();
        const box = await b.boundingBox();
        ok(`${w} ${scr}#${i}: przycisk ≥ 44 px`, box.height >= 44 && box.width >= 44);
        await b.click(); await page.waitForTimeout(150);
        ok(`${w} ${scr}#${i}: podgląd otwarty, fokus na „Zamknij”`, (await dlgOpen(page)) && await page.evaluate(() => document.activeElement.getAttribute('aria-label') === 'Zamknij'));
        const src = await page.evaluate(() => document.querySelector('[data-plan-img]').getAttribute('src'));
        const rot = await page.evaluate(() => document.querySelector('[data-plan-img]').classList.contains('rotate-180'));
        ok(`${w} ${scr}#${i}: właściwy rzut, Baron 65 obrócony`, /rzut/.test(src) && rot === /baron65/.test(src), src + ' ' + rot);
        const d = await page.evaluate(() => { const r = document.querySelector('[data-plan-dlg]').getBoundingClientRect(); return { w: Math.round(r.width), h: Math.round(r.height) }; });
        if (w < 1000) ok(`${w} ${scr}#${i}: podgląd na cały ekran`, d.w === w && d.h === 844, JSON.stringify(d));
        else ok(`${w} ${scr}#${i}: podgląd w dużej ramce`, d.w > 1000 && d.h > 700, JSON.stringify(d));
        const w0 = await imgW(page);
        const pageW = await page.evaluate(() => Math.round((document.querySelector('main [data-plan] img') || {}).getBoundingClientRect ? document.querySelector('main [data-plan] img').getBoundingClientRect().width : 0));
        ok(`${w} ${scr}#${i}: w podglądzie rzut większy niż na stronie`, w0 > pageW * 1.5, w0 + ' vs ' + pageW);
        if (w < 1000) ok(`${w} ${scr}#${i}: telefon startuje od przodu (lewa krawędź)`, await page.evaluate(() => document.querySelector('[data-plan-area]').scrollLeft === 0));
        await page.click('[data-plan-in]'); await page.waitForTimeout(80);
        const w1 = await imgW(page);
        if (await page.evaluate(() => !document.querySelector('[data-plan-in]').disabled || true)) ok(`${w} ${scr}#${i}: „+” powiększa albo jest na maksimum`, w1 > w0 || await page.evaluate(() => document.querySelector('[data-plan-in]').disabled));
        await page.click('[data-plan-out]'); await page.waitForTimeout(80);
        ok(`${w} ${scr}#${i}: „−” pomniejsza`, (await imgW(page)) < Math.max(w0, w1) + 1);
        const scrollable = await page.evaluate(() => { const a = document.querySelector('[data-plan-area]'); return a.scrollWidth > a.clientWidth; });
        if (w < 1000) ok(`${w} ${scr}#${i}: powiększony rzut przewija się w bok`, scrollable);
        ok(`${w} ${scr}#${i}: strona pod spodem bez przewijania`, await page.evaluate(() => getComputedStyle(document.documentElement).overflow === 'hidden'));
        await page.keyboard.press('Escape'); await page.waitForTimeout(100);
        ok(`${w} ${scr}#${i}: Escape zamyka, fokus wraca na rzut`, !(await dlgOpen(page)) && await page.evaluate(() => !!document.activeElement.closest('[data-plan]')));
      }
    }
    // klawisz +/− i zamknięcie przyciskiem
    await hash(page, 's02'); await page.locator('main [data-plan]').first().scrollIntoViewIfNeeded(); await page.locator('main [data-plan]').first().click(); await page.waitForTimeout(100);
    const a = await imgW(page); await page.keyboard.press('-'); await page.waitForTimeout(60); const b2 = await imgW(page);
    ok(`${w}: klawisz „−” działa`, b2 <= a);
    await page.click('[data-plan-close]'); await page.waitForTimeout(80);
    ok(`${w}: „Zamknij” zamyka`, !(await dlgOpen(page)));
    // skróty
    for (const h of ['s02-8', 's07-3', 's06-5']) { await hash(page, h); await page.waitForTimeout(200); ok(`${w} #${h} otwiera podgląd`, await dlgOpen(page)); await page.keyboard.press('Escape'); }
    // nawigacja zamyka podgląd
    await hash(page, 's02-8'); await page.waitForTimeout(200); await page.evaluate(() => { location.hash = 's01'; }); await page.waitForTimeout(250);
    ok(`${w}: zmiana ekranu zamyka podgląd`, !(await dlgOpen(page)));
  }

  // 2. D78: linki pod typami na s06
  {
    const page = await newPage(1440);
    await hash(page, 's06');
    const links = await page.evaluate(() => [...document.querySelectorAll('main a.tlink')].map((a) => a.textContent.trim() + '→' + a.getAttribute('href')).filter((t) => /^Zobacz Baron/.test(t)));
    ok('s06: „Zobacz Baron 573” i „Zobacz Baron 65” zamiast typów', links.includes('Zobacz Baron 573→#s02') && links.includes('Zobacz Baron 65→#s07'), links.join(' | '));
    ok('s06: bez „Zobacz półintegrę / alkowę”', !(await page.locator('main').innerText()).match(/Zobacz (półintegrę|alkowę)/));
    await page.locator('main a.tlink', { hasText: 'Zobacz Baron 65' }).first().click(); await page.waitForTimeout(250);
    ok('„Zobacz Baron 65” → s07', (await page.textContent('main h1')).includes('Baron 65'));
  }

  // 3. D78: s04 z „Co będzie dalej” obok formularza
  for (const w of [320, 390, 1440]) {
    const page = await newPage(w);
    await hash(page, 's04');
    const r = await page.evaluate(() => {
      const form = document.querySelector('main form').closest('.rounded-lg').getBoundingClientRect();
      const aside = document.querySelector('main aside').getBoundingClientRect();
      return { fr: Math.round(form.right), al: Math.round(aside.left), ft: Math.round(form.top), at: Math.round(aside.top), fb: Math.round(form.bottom), steps: document.querySelectorAll('main aside ol > li').length, wrapR: Math.round(document.querySelector('main .wrap').getBoundingClientRect().right) };
    });
    if (w > 1000) ok(`s04 ${w}: „Co będzie dalej” po prawej, równo z górą formularza`, r.al > r.fr && Math.abs(r.at - r.ft) <= 2, JSON.stringify(r));
    else ok(`s04 ${w}: „Co będzie dalej” pod formularzem`, r.at > r.fb, JSON.stringify(r));
    ok(`s04 ${w}: 3 kroki`, r.steps === 3);
    ok(`s04 ${w}: bez przewijania w bok`, (await overflow(page)) <= 0);
  }

  // 4. D79: porównanie
  for (const w of [320, 390, 1440]) {
    const page = await newPage(w);
    await page.evaluate(() => localStorage.removeItem('eracampera-prototyp-porownanie'));
    await hash(page, 's06');
    ok(`${w} s06: bez stałej tabeli porównania`, (await page.locator('main table').count()) === 0);
    ok(`${w} s06: pasek porównania ukryty`, !(await page.isVisible('[data-cmp-tray]')));
    const boxes = page.locator('main [data-cmp]');
    ok(`${w} s06: „Dodaj do porównania” przy 2 modelach`, (await boxes.count()) === 2);
    await boxes.nth(0).scrollIntoViewIfNeeded(); await boxes.nth(0).check(); await page.waitForTimeout(100);
    ok(`${w} s06: 1 zaznaczony → pasek z podpowiedzią, bez „Porównaj”`, (await page.isVisible('[data-cmp-tray]')) && (await page.isVisible('[data-cmp-need]')) && !(await page.isVisible('[data-cmp-go]')));
    ok(`${w} s06: pod paskiem odstęp (stopka nie zasłonięta)`, await page.evaluate(() => parseFloat(document.body.style.paddingBottom) >= document.querySelector('[data-cmp-tray]').offsetHeight - 1));
    if (w < 1000) { await page.click('[data-next="fleet"]'); await page.waitForTimeout(400); }
    await boxes.nth(1).scrollIntoViewIfNeeded(); await boxes.nth(1).check(); await page.waitForTimeout(100);
    ok(`${w} s06: 2 zaznaczone → „Porównaj (2)”`, (await page.textContent('[data-cmp-go]')).trim().startsWith('Porównaj (2)'));
    ok(`${w} s06: bez przewijania w bok z paskiem`, (await overflow(page)) <= 0);
    const tb = await page.evaluate(() => { const r = document.querySelector('[data-cmp-tray]').getBoundingClientRect(); return Math.round(r.bottom) === innerHeight; });
    ok(`${w} s06: pasek przy dolnej krawędzi`, tb);
    await page.click('[data-cmp-go]'); await page.waitForTimeout(300);
    ok(`${w}: „Porównaj” → s18 z adresem ?modele=`, (await page.textContent('main h1')).includes('Porównanie kamperów') && (await page.textContent('[data-url]')).includes('?modele=baron-573,baron-65'));
    ok(`${w} s18: 2 kolumny modeli`, (await page.locator('[data-cmp-table] thead th[scope=col]').count()) === 2);
    ok(`${w} s18: bez przewijania w bok`, (await overflow(page)) <= 0, String(await overflow(page)));
    ok(`${w} s18: pasek porównania niewidoczny na s18`, (await page.locator('[data-cmp-tray]').count()) === 0 && await page.evaluate(() => document.body.style.paddingBottom === ''));
    const rowsAll = await page.evaluate(() => [...document.querySelectorAll('[data-cmp-table] tbody tr')].filter((t) => t.offsetParent).length);
    await page.click('[data-cmp-diff]'); await page.waitForTimeout(80);
    const rowsDiff = await page.evaluate(() => [...document.querySelectorAll('[data-cmp-table] tbody tr')].filter((t) => t.offsetParent).length);
    ok(`${w} s18: „Pokaż tylko różnice” ukrywa takie same wiersze`, rowsDiff < rowsAll && await page.evaluate(() => [...document.querySelectorAll('[data-cmp-table] tr')].filter((t) => t.offsetParent && t.querySelector('th[scope=row]') && t.querySelector('th[scope=row]').textContent === 'Rok produkcji').length === 0), rowsAll + '→' + rowsDiff);
    // rzut w porównaniu
    await page.locator('main [data-plan]').first().scrollIntoViewIfNeeded(); await page.locator('main [data-plan]').first().click(); await page.waitForTimeout(100);
    ok(`${w} s18: rzut w porównaniu się powiększa`, await dlgOpen(page)); await page.keyboard.press('Escape');
    // rozmiary pisma
    const sizes = await page.evaluate(() => { const set = new Set(); document.querySelectorAll('main *').forEach((el) => { if (el.closest('.sid') || el.closest('.simwrap')) return; if ([...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim()) && el.offsetParent) set.add(parseFloat(getComputedStyle(el).fontSize)); }); return [...set].sort((a, b) => a - b); });
    ok(`${w} s18: 3 rozmiary pisma`, sizes.length === 3, sizes.join('/'));
    // usuń → podpowiedź
    await page.locator('[data-cmp-remove]').first().click(); await page.waitForTimeout(250);
    ok(`${w} s18: po usunięciu 1 modelu podpowiedź i „Dodaj Baron 573”`, (await page.locator('main [data-cmp-add]').count()) === 1 && (await page.textContent('main')).includes('W porównaniu jest tylko'));
    await page.locator('main [data-cmp-add]').click(); await page.waitForTimeout(250);
    ok(`${w} s18: „Dodaj” wraca do 2 kolumn`, (await page.locator('[data-cmp-table] thead th[scope=col]').count()) === 2);
    // „Zapytaj o ten kamper” z porównania
    await page.locator('[data-cmp-table] a[data-kamper="baron-65"]').click(); await page.waitForTimeout(250);
    ok(`${w} s18: „Zapytaj o ten kamper” → s04 z Baron 65`, (await page.textContent('[data-url]')).includes('/zapytanie/?kamper=baron-65') && (await page.$eval('main select', (s) => s.value)) === 'baron-65');
    // karta kampera: stan i link
    await hash(page, 's02');
    ok(`${w} s02: zaznaczony i „Zobacz porównanie (2)”`, (await page.isChecked('main [data-cmp="baron-573"]')) && (await page.textContent('[data-cmp-inline]')).includes('Zobacz porównanie (2)'));
    await page.locator('main [data-cmp="baron-573"]').uncheck(); await page.waitForTimeout(80);
    ok(`${w} s02: odznaczenie → podpowiedź`, (await page.textContent('[data-cmp-inline]')).includes('Dodaj jeszcze jeden'));
    await hash(page, 's18');
    ok(`${w} s18 z 1 modelem → podpowiedź`, (await page.locator('[data-cmp-table]').count()) === 0);
    await page.reload(); await page.waitForSelector('html[data-proto-ready]'); await hash(page, 's07');
    ok(`${w}: wybór pamiętany po przeładowaniu`, await page.isChecked('main [data-cmp="baron-65"]'));
    await page.click('main [data-cmp-inline]').catch(() => {});
    await hash(page, 's06'); await page.click('[data-cmp-clear]'); await page.waitForTimeout(80);
    ok(`${w} s06: „Wyczyść” chowa pasek i odznacza`, !(await page.isVisible('[data-cmp-tray]')) && (await page.locator('main [data-cmp]:checked').count()) === 0);
  }
  // 5. Skróty s06.6, s06.7, s02.9, s07.4, s18.1–s18.3
  {
    const page = await newPage(390);
    for (const [h, check] of [['s06-6', '[data-cmp-need]'], ['s06-7', '[data-cmp-go]'], ['s18-1', '[data-cmp-table]'], ['s18-3', 'main [data-cmp-add]']]) {
      await hash(page, h); await page.waitForTimeout(150);
      ok(`#${h}: stan widoczny`, await page.locator(check).first().isVisible());
    }
    await hash(page, 's18-2'); await page.waitForTimeout(150);
    ok('#s18-2: tylko różnice włączone', await page.isChecked('[data-cmp-diff]'));
    await hash(page, 's02-9'); ok('#s02-9: link do porównania', (await page.textContent('[data-cmp-inline]')).includes('(2)'));
    await hash(page, 's07-4'); ok('#s07-4: 1 model, podpowiedź', (await page.textContent('[data-cmp-inline]')).includes('Dodaj jeszcze jeden'));
  }

  ok('0 błędów JS', errors.length === 0, errors.slice(0, 5).join(' | '));
  await browser.close();
  results.forEach((r) => { if (r[0] === 'FAIL' || process.env.ALL) console.log(r.join(' | ')); });
  console.log(results.filter((r) => r[0] === 'PASS').length + '/' + results.length + ' PASS');
})();
