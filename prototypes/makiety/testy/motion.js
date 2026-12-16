const { chromium } = require('playwright-core');
(async () => {
  const b = await chromium.launch({ executablePath: process.env.CHROMIUM || process.env.HOME + '/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome' });
  const p = await b.newPage({ viewport: { width: 390, height: 844 } });
  const errs = []; p.on('pageerror', e => errs.push(e.message)); p.on('console', m => { if (m.type() === 'error') errs.push(m.text()); });
  await p.goto(require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href); await p.waitForSelector('html[data-proto-ready]');
  console.log('motion class:', await p.evaluate(() => document.documentElement.classList.contains('motion')));
  await p.evaluate(async () => { for (let y = 0; y < document.documentElement.scrollHeight; y += 300) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 60)); } });
  await p.waitForTimeout(1500);
  console.log('reveal:', await p.evaluate(() => { const a = [...document.querySelectorAll('[data-reveal]')]; return a.filter(e => e.classList.contains('is-in')).length + '/' + a.length + ' ukrytych=' + a.filter(e => getComputedStyle(e).opacity === '0').length; }));
  // klawiatura we flocie
  await p.evaluate(() => { location.hash = 's01'; }); await p.waitForTimeout(400);
  await p.focus('[data-track="fleet"]'); await p.keyboard.press('ArrowRight'); await p.waitForTimeout(900);
  console.log('flota po ArrowRight:', await p.textContent('[data-count="fleet"]'));
  // galeria klawiatura
  await p.evaluate(() => { location.hash = 's02'; }); await p.waitForTimeout(400);
  await p.focus('[data-track="gal"]'); await p.keyboard.press('ArrowRight'); await p.waitForTimeout(900);
  console.log('galeria scrollLeft po ArrowRight:', await p.evaluate(() => Math.round(document.querySelector('[data-track="gal"]').scrollLeft)));
  // brak żądań sieciowych przy wysyłce
  const reqs = []; p.on('request', r => reqs.push(r.url()));
  await p.evaluate(() => { location.hash = 's03-9'; }); await p.waitForFunction(() => location.hash === '#s05', null, { timeout: 6000 });
  console.log('żądania w czasie wysyłki (poza file:/data:):', reqs.filter(u => !u.startsWith('file:') && !u.startsWith('data:')));
  // pamięć panelu
  await p.click('[data-sim-toggle]'); await p.reload(); await p.waitForSelector('html[data-proto-ready]');
  console.log('panel po przeładowaniu otwarty:', await p.isVisible('#sim'));
  console.log('błędy:', errs);
  await b.close();
})();
