// D81: walidacja pól przy wypełnianiu (po wyjściu z pola), telefon, licznik w podsumowaniu; s03, s07, s04, szybki formularz s01
const { chromium } = require('playwright-core');
const FILE = require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href;
const results = [];
const ok = (name, cond, info) => { results.push([cond ? 'PASS' : 'FAIL', name, info || '']); };
(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM || process.env.HOME + '/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome' });
  const errors = [];
  for (const w of [320, 390, 1440]) {
    const touch = w < 1000;
    const ctx = await browser.newContext({ viewport: { width: w, height: 844 }, reducedMotion: 'reduce', hasTouch: touch, isMobile: touch });
    const page = await ctx.newPage();
    page.on('pageerror', (e) => errors.push(w + ': ' + e.message)); page.on('console', (m) => { if (m.type() === 'error') errors.push(w + ': ' + m.text()); });
    await page.goto(FILE); await page.waitForSelector('html[data-proto-ready]');
    const hit = (sel) => (touch ? page.tap(sel) : page.click(sel));
    const open = async (h) => { await page.evaluate(() => { location.hash = 's16'; }); await page.waitForTimeout(120); await page.evaluate((x) => { location.hash = x; }, h); await page.waitForTimeout(250); };
    const leave = async (sel) => { await page.locator(sel).blur(); await page.waitForTimeout(280); };
    const err = (id) => page.evaluate((i) => { const e = document.getElementById(i); return e.hidden ? '' : e.querySelector('span').firstChild.textContent.trim(); }, id);
    const inv = (id) => page.getAttribute('#' + id, 'aria-invalid');
    const wide = () => page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
    for (const s of ['s02', 's07', 's04']) {
      const T = (n) => `${w} ${s}: ${n}`;
      await open(s);
      ok(T('na starcie bez błędów'), (await page.locator('form[data-form] .err:visible').count()) === 0);
      await hit('#f-name'); await leave('#f-name');
      ok(T('puste imię po wyjściu z pola'), (await err('e-name')) === 'Podaj imię i nazwisko.' && (await inv('f-name')) === 'true', await err('e-name'));
      ok(T('komunikat dla czytnika ekranu'), (await page.textContent('[data-err-live]')) === 'Podaj imię i nazwisko.');
      ok(T('inne pola jeszcze bez błędów, bez podsumowania'), (await page.locator('form[data-form] .err:visible').count()) === 1 && await page.locator('[data-summary]').isHidden());
      await page.type('#f-name', 'Ola'); ok(T('błąd imienia znika przy pisaniu'), (await err('e-name')) === '' && (await inv('f-name')) === 'false');
      await page.locator('#f-email').pressSequentially('ola@poczta'); ok(T('e-mail: bez błędu w trakcie pisania'), (await err('e-email')) === '');
      await leave('#f-email'); ok(T('zły e-mail po wyjściu'), (await err('e-email')) === 'Sprawdź adres e-mail.' && (await inv('f-phone')) !== 'true');
      ok(T('bez przewijania w bok z błędem'), (await wide()) <= 0);
      await page.locator('#f-email').pressSequentially('.pl'); ok(T('poprawiony e-mail: błąd znika od razu'), (await err('e-email')) === '');
      for (const [v, good] of [['abc', 0], ['600100', 0], ['600 100 200', 1], ['+48 600-100-200', 1], ['+48 600 100', 0], ['0048600100200', 1], ['+49 151 23456789', 1], ['6001002000', 0], ['(71) 600 10 20', 1]]) {
        await page.fill('#f-phone', v); await leave('#f-phone'); const e = await err('e-phone');
        ok(T(`telefon „${v}” ${good ? 'dobry' : 'zły'}`), good ? e === '' : e.startsWith('Sprawdź numer telefonu'), e);
      }
      await page.fill('#f-email', ''); await page.fill('#f-phone', ''); await leave('#f-phone');
      ok(T('oba kontakty puste'), (await err('e-contact')) === 'Podaj e-mail albo telefon.' && (await inv('f-email')) === 'true' && (await inv('f-phone')) === 'true');
      await page.fill('#f-phone', '600100200'); await leave('#f-phone'); ok(T('sam telefon wystarcza'), (await err('e-contact')) === '' && (await inv('f-email')) === 'false');
      await page.fill('#f-start', '2027-01-10'); ok(T('odbiór w przeszłości od razu po wyborze'), (await err('e-start')).includes('przeszłości'));
      await page.fill('#f-start', '2027-07-10'); await page.fill('#f-end', '2027-07-09'); ok(T('zwrot przed odbiorem od razu'), (await err('e-end')).includes('późniejsza') && (await err('e-start')) === '');
      await page.fill('#f-end', '2027-07-17'); ok(T('poprawne daty bez błędów'), (await err('e-end')) === '');
      await hit('#f-consent'); await hit('#f-consent'); ok(T('odznaczona zgoda'), (await err('e-consent')).startsWith('Zaznacz zgodę'));
      // wysłanie z błędami i licznik
      await page.fill('#f-name', ''); await hit('[data-submit]'); await page.waitForTimeout(300);
      ok(T('podsumowanie (2) z fokusem'), (await page.textContent('[data-summary]')).includes('Popraw zaznaczone pola (2).') && await page.evaluate(() => document.activeElement.hasAttribute('data-summary')), await page.textContent('[data-summary]'));
      await page.fill('#f-name', 'Ola'); ok(T('licznik spada do (1)'), (await page.textContent('[data-summary]')).includes('(1)'));
      await page.check('#f-consent'); ok(T('po poprawkach podsumowanie znika'), await page.locator('[data-summary]').isHidden());
      // błąd pojawiający się po wyjściu z pola nie zabiera dotknięcia „Wyślij zapytanie”
      await page.locator('#f-name').focus(); await hit('[data-submit]'); await page.waitForTimeout(1500);
      ok(T('poprawny formularz wysłany'), (await page.textContent('main h1')).includes('zapytanie dotarło'));
      await open(s); await page.locator('#f-email').focus(); await page.keyboard.type('zle'); await hit('[data-submit]'); await page.waitForTimeout(300);
      ok(T('dotknięcie przycisku prosto z pola działa'), await page.locator('[data-summary]').isVisible());
    }
    // szybki formularz na s01
    await open('s01');
    await page.locator('#q1-od').focus(); await leave('#q1-od'); ok(`${w} s01: puste pole daty bez błędu przed wysłaniem`, (await err('q1-eod')) === '');
    await page.fill('#q1-od', '2027-07-10'); await page.fill('#q1-do', '2027-07-08'); await leave('#q1-do'); ok(`${w} s01: zwrot przed odbiorem od razu`, (await err('q1-edo')).includes('późniejsza'));
    await page.fill('#q1-do', '2027-07-17'); ok(`${w} s01: poprawka usuwa błąd`, (await err('q1-edo')) === '');
    await hit('form[data-quick="1"] button'); await page.waitForTimeout(300);
    await leave('#f-name'); ok(`${w} s04 z szybkiego formularza: kursor ustawiony przez stronę nie daje błędu`, (await err('e-name')) === '' && (await page.inputValue('#f-start')) === '2027-07-10');
    if (w === 390) { await open('s02'); await page.fill('#f-email', 'ola@poczta'); await leave('#f-email'); await page.fill('#f-phone', '600'); await leave('#f-phone'); await page.locator('#f-name').focus(); await leave('#f-name'); await page.locator('form[data-form]').screenshot({ path: require('path').join(require('os').tmpdir(), 'makiety-val-390.png') }); }
    await ctx.close();
  }
  ok('0 błędów JS', errors.length === 0, errors.slice(0, 5).join(' | '));
  await browser.close();
  results.forEach((r) => { if (r[0] === 'FAIL' || process.env.ALL) console.log(r.join(' | ')); });
  console.log(results.filter((r) => r[0] === 'PASS').length + '/' + results.length + ' PASS');
})();
