// Requires the disposable fixtures created by tests/flows.mjs.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');
const base='http://127.0.0.1:18491/';
const password=process.env.AIES_ADMIN_PASSWORD;
assert(password && process.env.AIES_DB==='aies_test');
const roles={
 admin:'1004050607081109',management:'0405060708091011',warehouse:'04070811',supervisor:'04070811',
 sales:'04',procurement:'0407',quality:'070811',csr:'040508',technician:'0506',hr:'06',
 manager:'04050609',maintenance:'09'
};
(async()=>{
 const browser=await chromium.launch({channel:'chrome'});
 try{
  const p=await browser.newPage();
  p.setDefaultTimeout(10000);
  const errors=[];
  p.on('pageerror',e=>errors.push(e.message));
  const wait=()=>p.locator('#progress[hidden]').waitFor({state:'attached'});
  const click=async selector=>{await p.locator(selector).click();
    if(selector==='#loginSubmitBtn') await p.waitForURL('**/dashboard.php*');
    if(selector.includes('Log out')) await p.waitForURL('**/login.php');
    await wait()};
  await p.goto(base);await wait();
  for(const view of ['change-password','recovery-codes','dashboard','orders','repairs','scheduling','procurement','quality','maintenance','admin','expiry']){
   assert.equal((await p.request.get(base+view+'.php')).status(),401);
  }
  await click('#registerLink');await click('#backToLoginLink');
  await click('#forgotLink');await click('#useRecoveryLink');await click('#backHelpLink');
  await click('#cantAccessEmailLink');await click('#backHelpLink');await click('#backLoginLink');
  for(const [role,codes] of Object.entries(roles)){
   await p.fill('#usernameInput',role==='admin'?role:'staff_'+role);
   await p.fill('#passwordInput',password+(role==='sales'?'x':''));
   await click('#loginSubmitBtn');
   const expected=codes.match(/../g);
   assert.equal(await p.locator('aside nav a').count(),expected.length+1,role);
   if(role==='manager'){
     await p.goto(base+'scheduling.php'); await wait();
     await click('[data-tab="calendar"]');
     assert.equal(await p.locator('.assignment-day').count(),7);
     const week=await p.innerText('#tabCalendar h2');
     await click('#tabCalendar button:has-text("Next week")');
     assert.notEqual(await p.innerText('#tabCalendar h2'),week);
     await click('#tabCalendar button:has-text("Today")');
     assert.equal(await p.innerText('#tabCalendar h2'),week);
     await p.goto(base+'dashboard.php'); await wait();
   }
   if(role==='warehouse'){
     await p.goto(base+'expiry.php'); await wait();
     assert.equal(await p.locator('#tabMonitor th').count(),6);
     await click('[data-tab="history"]');
     assert.equal(await p.locator('#tabHistory th').count(),7);
     await click('[data-tab="issuance"]');
     assert(await p.locator('#tabIssuance').isVisible());
     await click('[data-tab="monitor"]');
     assert.equal(await p.locator('#passBatchBtn').count(),0);
     await click('button:has-text("Issue earliest first") >> nth=0');
     assert.equal(await p.locator('#ordProduct option:checked').textContent(),'Machine');
     assert.equal(await p.evaluate(()=>sessionStorage.getItem('expiryProduct')),null);
     await click('aside nav a >> nth=0');
   }
   const cards=await p.locator('article').count();
   for(let i=0;i<cards;i++){
    const card=p.locator('article').nth(i);
    const code=await card.getAttribute('data-destination');
    await click('article button >> nth='+i);
    assert.equal(await p.locator('#root').getAttribute('data-screen'),code,role);
    assert.equal(await p.locator('main').count(),1);
    await click('aside nav a >> nth=0');
   }
   for(const [i,code] of expected.entries()){
    await click('aside nav a >> nth='+(i+1));
    assert.equal(await p.locator('#root').getAttribute('data-screen'),code,role);
    assert.equal(await p.locator('main').count(),1,role+' '+code);
    await click('aside nav a >> nth=0');
    assert.equal(await p.locator('#root').getAttribute('data-screen'),'03');
   }
   if(role==='sales')assert.equal((await p.request.get(base+'admin.php')).status(),403);
   await click('.account');await click('dialog button:has-text("Log out")');
   assert.equal(await p.locator('#loginForm').count(),1);
   console.log(role,expected.length,'links and',cards,'cards passed');
  }
  assert.deepEqual(errors,[]);
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
