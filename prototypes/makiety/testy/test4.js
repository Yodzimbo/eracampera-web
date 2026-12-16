// D80: karta kampera w układzie B (wybór z trzech wersji S4.3): „Cena i termin” zaraz pod skrótem, na s02 i s07
const { chromium } = require('playwright-core');
const FILE = require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href;
const results = [];
const ok = (name, cond, info) => { results.push([cond ? 'PASS' : 'FAIL', name, info || '']); };
const ORDER = 'skrot-h2,cena-zap-h2,cena-h2,zap-h2,uklad-h2,wyp-h2,param-h2,warunki-h2';

(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM || process.env.HOME + '/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome' });
  const errors = [];
  for (const w of [320, 360, 390, 1440]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: w > 1000 ? 900 : 844 }, reducedMotion: 'reduce' });
    const page = await ctx.newPage();
    page.on('console', (m) => { if (m.type() === 'error') errors.push(w + ': ' + m.text()); });
    page.on('pageerror', (e) => errors.push(w + ' pageerror: ' + e.message));
    // dawny wybór wersji w przeglądarce nie może nic zmieniać
    await page.addInitScript(() => localStorage.setItem('eracampera-prototyp-s02-wersja', 'C'));
    await page.goto(FILE);
    await page.waitForSelector('html[data-proto-ready]', { timeout: 8000 });
    const hash = async (h) => { await page.evaluate((x) => { location.hash = x; }, h); await page.waitForTimeout(200); };
    const overflow = () => page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
    const sec = w > 1000 ? 72 : 48;
    for (const [scr, name] of [['s02', 'Elnagh Baron 573'], ['s07', 'Elnagh Baron 65']]) {
      await hash(scr);
      ok(`${scr} ${w}: właściwa karta`, (await page.textContent('main h1')).includes(name));
      ok(`${scr} ${w}: bez przełącznika wersji i paska C`, (await page.locator('[data-var], [data-askbar]').count()) === 0);
      const order = await page.evaluate(() => [...document.querySelectorAll('main h2[id]')].map((h) => h.id).join(','));
      ok(`${scr} ${w}: kolejność sekcji`, order === ORDER, order);
      ok(`${scr} ${w}: bez przewijania w bok`, (await overflow()) <= 0, String(await overflow()));
      const g = await page.evaluate(() => {
        const R = (e) => e.getBoundingClientRect(), q = (s) => document.querySelector(s), price = q('#cena-zap-h2').closest('section');
        const btns = [...document.querySelectorAll('main a.btn[href="#zapytanie"]')];
        return { a: Math.round(R(q('#cena-zap-h2')).top - R(q('#skrot-h2').closest('section')).bottom), b: Math.round(R(q('#uklad-h2')).top - R(price).bottom), c: Math.round(R(q('footer')).top - R(btns[btns.length - 1]).bottom), n: btns.length };
      });
      ok(`${scr} ${w}: odstępy skrót/cena/wnętrze i przycisk/stopka ${sec} px`, [g.a, g.b, g.c].every((x) => Math.abs(x - sec) <= 2), JSON.stringify(g));
      ok(`${scr} ${w}: dwa przyciski do formularza (pod tytułem i na końcu)`, g.n === 2, String(g.n));
      await page.locator('main a.btn[href="#zapytanie"]').last().click(); await page.waitForTimeout(400);
      const f = await page.evaluate(() => ({ id: document.activeElement.id, top: Math.round(document.querySelector('#zapytanie').getBoundingClientRect().top), head: Math.round(document.querySelector('header').getBoundingClientRect().bottom) }));
      ok(`${scr} ${w}: przycisk na końcu wraca do formularza z fokusem, nie pod nagłówkiem`, f.id === 'zapytanie' && f.top >= f.head - 1 && f.top < 400, JSON.stringify(f));
      const sizes = await page.evaluate(() => {
        const set = new Set();
        document.querySelectorAll('main *').forEach((el) => {
          if (el.closest('.sid, [data-price-sim], .simwrap, h1, .credit')) return;
          if (el.offsetParent !== null && [...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim())) set.add(parseFloat(getComputedStyle(el).fontSize));
        });
        return [...set].sort((a, b) => a - b);
      });
      ok(`${scr} ${w}: 3 rozmiary pisma`, sizes.length === 3, sizes.join('/'));
    }
    for (const st of ['s03-3', 's03-11', 's02-2', 's07-2']) { await hash(st); ok(`#${st} ${w}: bez przewijania w bok`, (await overflow()) <= 0); }
    await hash('s01'); await hash('s02-6');
    const t = await page.evaluate(() => Math.round(document.querySelector('#cena-zap-h2').getBoundingClientRect().top));
    ok(`#s02-6 ${w}: „Cena i termin” na ekranie`, t >= 0 && t < 400, String(t));
    await hash('s01'); await hash('s02-7');
    ok(`#s02-7 ${w}: dawny link otwiera kartę, nie 404`, (await page.textContent('main h1')).includes('Baron 573'));
    await ctx.close();
  }
  ok('0 błędów JS', errors.length === 0, errors.slice(0, 5).join(' | '));
  await browser.close();
  results.forEach((r) => { if (r[0] === 'FAIL' || process.env.ALL) console.log(r.join(' | ')); });
  console.log(results.filter((r) => r[0] === 'PASS').length + '/' + results.length + ' PASS');
})();
