// Tryb testu z ludźmi (S5.1): #test, obie drogi do wysłania, brak oznaczeń roboczych, czas, przeładowanie, koniec
const { chromium } = require('playwright-core');
const FILE = require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href;
const results = [];
const ok = (name, cond, info) => { results.push([cond ? 'PASS' : 'FAIL', name, info || '']); };
(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM || process.env.HOME + '/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome' });
  const errors = [];
  for (const w of [320, 390, 1440]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: w > 1000 ? 900 : 844 }, reducedMotion: 'reduce' });
    const open = async (h) => { const p = await ctx.newPage(); p.on('pageerror', (e) => errors.push(w + ': ' + e.message)); p.on('console', (m) => { if (m.type() === 'error') errors.push(w + ': ' + m.text()); }); await p.goto(FILE + h); await p.waitForSelector('html[data-proto-ready]'); await p.waitForTimeout(300); return p; };
    const page = await open('#test');
    const hash = async (h) => { await page.evaluate((x) => { location.hash = x; }, h); await page.waitForTimeout(150); };
    const dirty = () => page.evaluate(() => {
      const t = document.body.innerText, out = [];
      if (/__[A-Z]/.test(t)) out.push('placeholder: ' + t.match(/__[A-Z_a-z]+/)[0]);
      ['symulacja', 'do prawnika', 'szkic do akceptacji', 'kwoty szacunkowe', 'Symulacja', 'właściciele chcą pokazać'].forEach((x) => { if (t.includes(x)) out.push(x); });
      if ([...document.querySelectorAll('.sid, .pid, .simwrap')].some((e) => e.getClientRects().length)) out.push('ID');
      if (document.documentElement.scrollWidth > innerWidth) out.push('przewijanie w bok');
      return out.join(', ');
    });
    const time = () => page.textContent('[data-test-time]');
    ok(`${w}: #test otwiera stronę główną`, (await page.evaluate(() => location.hash)) === '#s01' && await page.isVisible('.ptest'));
    for (const s of ['s01', 's02', 's04', 's06', 's07', 's08', 's09', 's10', 's11', 's12', 's13', 's15', 's16', 's18']) { await hash(s); const d = await dirty(); ok(`${w} ${s}: bez oznaczeń roboczych`, d === '', d); }
    ok(`${w}: przed wysłaniem bez czasu`, (await time()) === '');
    const fill = async () => {
      await page.fill('#f-start', '2027-07-10'); await page.fill('#f-end', '2027-07-17');
      await page.fill('#f-name', 'Test'); await page.fill('#f-email', 'test@example.com'); await page.check('#f-consent');
      await page.click('[data-submit]'); await page.waitForTimeout(1600);
    };
    // droga A: główna → karta → formularz
    await hash('s01'); await page.locator('main a[href="#s02"]:visible').first().click(); await page.waitForTimeout(200);
    await page.click('[data-ask]'); await fill();
    ok(`${w} A: potwierdzenie i czas w pasku`, (await page.textContent('main h1')).includes('zapytanie dotarło') && /^czas \d+:\d\d$/.test(await time()), await time());
    { const d = await dirty(); ok(`${w} s05: bez oznaczeń roboczych`, d === '', d); }
    const t1 = await time();
    await page.reload(); await page.waitForSelector('html[data-proto-ready]'); await page.waitForTimeout(300);
    ok(`${w}: przeładowanie zostaje w trybie testu z tym samym czasem`, (await time()) === t1 && (await dirty()) === '', (await time()) + ' / ' + t1);
    // droga B: nowy test, wejście do /zapytanie/
    await hash('test'); ok(`${w}: ponowne #test zeruje czas`, (await time()) === '');
    await page.click('header a[href="#s04"]'); await page.waitForTimeout(200); await fill();
    ok(`${w} B: potwierdzenie i czas`, (await page.textContent('main h1')).includes('zapytanie dotarło') && /^czas/.test(await time()));
    await hash('test-koniec');
    ok(`${w}: #test-koniec przywraca oznaczenia`, await page.isVisible('[data-pid]') && (await page.evaluate(() => document.body.innerText)).includes('__'));
    const other = await open(''); ok(`${w}: nowa karta przeglądarki bez trybu testu`, await other.isVisible('[data-sim-toggle]'));
    await other.click('[data-sim-toggle]'); await other.click('[data-test-start]'); await other.waitForTimeout(200);
    ok(`${w}: start z panelu „Symulacja”`, await other.isVisible('.ptest') && !(await other.isVisible('#sim')));
    if (w === 390) { await other.screenshot({ path: require('path').join(require('os').tmpdir(), 'makiety-tm-390.png') }); }
    await ctx.close();
  }
  ok('0 błędów JS', errors.length === 0, errors.slice(0, 5).join(' | '));
  await browser.close();
  results.forEach((r) => { if (r[0] === 'FAIL' || process.env.ALL) console.log(r.join(' | ')); });
  console.log(results.filter((r) => r[0] === 'PASS').length + '/' + results.length + ' PASS');
})();
