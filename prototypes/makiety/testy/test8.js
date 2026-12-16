// S5.2: kryteria oznaczone „P”, których nie obejmują wprost testy 1–7
const {chromium}=require('playwright-core');const fs=require('fs');
const base=process.env.HOME+'/.cache/ms-playwright/chromium-1248/';
const ex=fs.readdirSync(base).find(d=>d.startsWith('chrome-'));
const U=require('url').pathToFileURL(require('path').join(__dirname, '..', 'index.html')).href;
let ok=0,bad=0;const t=(n,c,x)=>{c?ok++:bad++;if(!c)console.log('BŁĄD',n,x===undefined?'':JSON.stringify(x));};
(async()=>{const b=await chromium.launch({executablePath:base+ex+'/chrome'});
for(const w of [390,1440]){
 const c=await b.newContext({viewport:{width:w,height:844},reducedMotion:'reduce'});const p=await c.newPage();const errs=[];p.on('pageerror',e=>errs.push(e.message));
 const go=async(h,ms)=>{await p.goto('about:blank');await p.goto(U+'#'+h);await p.waitForTimeout(ms||900);};
 const txt=()=>p.evaluate(()=>document.querySelector('main').innerText);
 const cur=()=>p.evaluate(()=>({h:location.hash,id:document.querySelector('main h1')?.id,f:document.activeElement?.id}));
 const L=w+' ';
 // s02-2: przycisk i cena pod tytułem, przed galerią; oba przyciski do formularza
 await go('s02');
 const A=p.locator('main a,main button').filter({hasText:/^\s*Zapytaj o ten kamper\s*$/});t(L+'s02-2 dwa przyciski',await A.count()===2,await A.count());
 for(const i of [0,1]){await A.nth(i).click({timeout:5000});await p.waitForTimeout(500);
  t(L+'s02-2 do formularza '+i,await p.evaluate(()=>{const r=document.querySelector('#f-start').getBoundingClientRect();return r.top>0&&r.top<innerHeight;}));}
 // s02-3 galeria
 const g=p.locator('[data-track="gal"]');await g.scrollIntoViewIfNeeded();const x0=await g.evaluate(e=>e.scrollLeft);await g.focus();await p.keyboard.press('ArrowRight');await p.waitForTimeout(700);
 t(L+'s02-3 klawiatura',await g.evaluate(e=>e.scrollLeft)>x0);
 // s03-15 „zmień” przenosi wszystko
 await go('s02');
 await p.fill('#f-start','2027-07-10');await p.fill('#f-end','2027-07-17');await p.selectOption('#f-flex','3');await p.selectOption('#f-people','4');
 await p.fill('#f-name','Jan Test');await p.fill('#f-email','jan@example.com');await p.fill('#f-phone','600100200');await p.fill('#f-msg','Wiadomość testowa');await p.check('#f-consent');
 await p.click('[data-change]');await p.waitForTimeout(800);
 const v=await p.evaluate(()=>Object.fromEntries(['f-crit','f-start','f-end','f-flex','f-people','f-name','f-email','f-phone','f-msg'].map(i=>[i,document.getElementById(i).value]).concat([['c',document.getElementById('f-consent').checked]])));
 t(L+'s03-15 dane',v['f-crit']==='baron-573'&&v['f-start']==='2027-07-10'&&v['f-end']==='2027-07-17'&&v['f-flex']==='3'&&v['f-people']==='4'&&v['f-name']==='Jan Test'&&v['f-email']==='jan@example.com'&&v['f-phone']==='600100200'&&v['f-msg']==='Wiadomość testowa',v);
 t(L+'s03-15 zgoda',v.c,v.c);
 // s03-11 blokada przy wysyłce
 await go('s03-8',1200);t(L+'s03-11 blokada',await p.evaluate(()=>{const b=[...document.querySelectorAll('main button')].find(b=>b.textContent.includes('Wysyłamy'));return !!b&&(b.disabled||b.getAttribute('aria-disabled')==='true');}));
 // s04-2 fokus na pierwszym pustym polu, bez błędu
 await go('s04-2');t(L+'s04-2 fokus',(await cur()).f==='f-name',await cur());t(L+'s04-2 bez błędu',await p.evaluate(()=>!document.querySelector('main [aria-invalid="true"]')));
 // s04-1 wybór
 await go('s04-1');t(L+'s04-1 opcje',(await p.locator('#f-crit option').allInnerTexts()).join('|')==='Bez znaczenia|Elnagh Baron 573|Elnagh Baron 65');
 t(L+'s04-1 domyślnie',await p.evaluate(()=>document.querySelector('#f-crit').selectedOptions[0].text)==='Bez znaczenia');
 await go('s04-5');t(L+'s04-3 nieznany',await p.evaluate(()=>document.querySelector('#f-crit').selectedOptions[0].text)==='Bez znaczenia');
 await go('s04-3');t(L+'s04-3 573',await p.evaluate(()=>document.querySelector('#f-crit').value)==='baron-573');
 await go('s04-4');t(L+'s04-4 podpowiedź',(await p.locator('#f-msg').evaluate(e=>(e.placeholder||'')+(e.parentElement.innerText||''))).includes('ile osób jedzie'));
 // s03-9 / s07-2
 await go('s03-6');t(L+'s03-9',await p.locator('#h-seats a[href="#s07"]').isVisible());
 await go('s07');await p.selectOption('#f-people','5');t(L+'s07-2',await p.locator('#h-seats').isHidden());
 // s05-5 bez numeru, s05-6 wejście bez zapytania
 await go('s05-4');const s5=await txt();t(L+'s05-5 bez numeru',!/www-|external_ref/.test(s5)&&/7 dób/.test(s5));
 // s06-1..3
 await go('s06');const s6=await txt();t(L+'s06-2',s6.includes('Zobacz Baron 573')&&s6.includes('Zobacz Baron 65'));t(L+'s06-1 kafle',(s6.match(/2 auta/g)||[]).length===1);
 // s09-3, s09-5
 await go('s09');t(L+'s09-5 bez linków w projekcie',await p.locator('main #warunki a[href="#s14"]').count()===0);
 // s10-2
 await go('s10');const a=p.locator('[data-acc]').first();t(L+'s10-2 zwinięte',await a.getAttribute('aria-expanded')==='false');await a.focus();await p.keyboard.press('Enter');t(L+'s10-2 rozwinięte',await a.getAttribute('aria-expanded')==='true');
 const s10=await p.evaluate(()=>[...document.querySelectorAll('main a')].map(a=>a.textContent.trim()+a.getAttribute('href')));t(L+'s10-4',s10.some(x=>/Zadaj pytanie.*#s12/.test(x))&&s10.some(x=>/Sprawdź wolny termin.*#s04/.test(x)));
 // s11-1
 await go('s11');t(L+'s11-1',!/5 kamper|pięć kamper/i.test(await txt()));
 // s12-1
 await go('s12');t(L+'s12-1 tel i mail',await p.locator('main a[href^="tel:"]').count()>0&&await p.locator('main a[href^="mailto:"]').count()>0);t(L+'s12-1 bez formularza',await p.locator('main form').count()===0);
 // s13-1
 await go('s13');t(L+'s13-2 telefon w awarii',await p.locator('#awaria a[href^="tel:"]').count()>0);t(L+'s13-1 ostrzeżenia z ikoną',await p.evaluate(()=>[...document.querySelectorAll('[data-warn]')].length>0&&[...document.querySelectorAll('[data-warn]')].every(e=>e.querySelector('svg'))));
 // s15-1
 await go('s15');const s15=await txt();t(L+'s15-1',/Sprawdź wolny termin/.test(s15)&&/Zobacz kampery/.test(s15)&&await p.locator('main a[href^="tel:"]').count()>0);
 // s17
 await go('s17-6');const ft=await p.evaluate(()=>document.querySelector('footer').innerText);t(L+'s17-5 zdanie',ft.includes('Dokumenty pojawią się po zatwierdzeniu'),ft.slice(0,400));
 if(w===390){await go('s17-3');t(L+'s17-2 telefon i Księga',await p.evaluate(()=>{const m=document.querySelector('header').innerText;return /Księga/.test(m)&&/FAQ/.test(m);}));
  const vis=()=>p.evaluate(()=>[...document.querySelectorAll('header a')].some(a=>/FAQ/.test(a.textContent)&&a.offsetParent));t(L+'menu otwarte',await vis());
  await p.evaluate(()=>[...document.querySelectorAll('header a')].find(a=>/FAQ/.test(a.textContent)&&a.offsetParent).click());await p.waitForTimeout(800);t(L+'s17-2 zamyka po wyborze',!(await vis()));t(L+'s17-2 przejście',(await cur()).id==='s10-h1',await cur());}
 // s18-2, s18-5
 await go('s18-1');const n1=await p.evaluate(()=>[...document.querySelectorAll('main tr')].filter(r=>r.offsetParent).length);await p.locator('[data-cmp-diff]').click();await p.waitForTimeout(300);const n2=await p.evaluate(()=>[...document.querySelectorAll('main tr')].filter(r=>r.offsetParent).length);t(L+'s18-2',n2<n1&&!/Rok produkcji/.test(await txt()),[n1,n2]);
 // s00-8 część P: jeden H1
 for(const s of ['s01','s02','s04','s05-1','s06','s07','s08','s09','s10','s11','s12','s13','s14-1','s15','s16-1','s18-1']){await go(s,500);const n=await p.locator('main h1').count();t(L+'H1 '+s,n===1,n);}
 t(L+'bez błędów JS',errs.length===0,errs);await c.close();}
await b.close();console.log('OK',ok,'BŁĘDY',bad);})();
