/**
 * Compares the same pages on two copies of the site, element by element: box,
 * font, colour, spacing. For a dependency update, run it before pushing, while
 * dev still has the old code and the same content:
 *
 *   node scripts/visual-diff.mjs https://dev-mcc2026.pantheonsite.io http://127.0.0.1
 *
 * Screenshots land in the gitignored .visual-diff/. A centred box can differ only
 * in its margin (0px against 40px) with the same position: that is noise.
 */
import { chromium } from 'playwright';
import fs from 'node:fs';
const [A,B]=process.argv.slice(2); const out='.visual-diff'; fs.mkdirSync(out,{recursive:true});
const pages=['/','/im-new','/about','/about/leadership','/ministries','/ministries/youth','/calendar?year=2026&month=12','/calendar/worship/christmas-eve-candlellight-service','/announcements/christmas-eve-candlelight-service','/contact','/give','/get-involved','/user/login','/no-such-page'];
const jobs=pages.flatMap(p=>[1280,390].map(w=>[p,w]));
const b=await chromium.launch();
const grab=async(base,p,w,tag)=>{const pg=await b.newPage({viewport:{width:w,height:900}});
 await pg.goto(base+p,{waitUntil:'load',timeout:60000}); await pg.evaluate(()=>document.fonts.ready); await pg.waitForTimeout(2000);
 const r=await pg.evaluate(()=>[...document.querySelectorAll('body *')].filter(e=>{const r=e.getBoundingClientRect();return r.width&&r.height&&!['SCRIPT','STYLE'].includes(e.tagName)&&!e.closest('svg svg, picture')}).map(e=>{const s=getComputedStyle(e),r=e.getBoundingClientRect();return {k:e.tagName+'.'+(typeof e.className==='string'?e.className:'').split(/\s+/).slice(0,2).join('.'),v:[Math.round(r.width),Math.round(r.height),Math.round(r.x),s.fontFamily.slice(0,24),s.fontSize,s.fontWeight,s.color,s.backgroundColor,s.display,s.padding,s.margin,s.borderRadius,s.textAlign].join('|')}}));
 await pg.screenshot({path:`${out}/${(p.replace(/\W+/g,'_'))}-${w}-${tag}.png`,fullPage:true}); await pg.close(); return r;};
let i=0; const lines=[];
await Promise.all([0,1,2,3].map(async()=>{while(i<jobs.length){const [p,w]=jobs[i++]; try{const [a,c]=await Promise.all([grab(A,p,w,'A'),grab(B,p,w,'B')]);
 let d=0,first=[]; const n=Math.min(a.length,c.length); for(let j=0;j<n;j++) if(a[j].k!==c[j].k||a[j].v!==c[j].v){d++; if(first.length<2)first.push(a[j].k+' '+a[j].v+'  ==>  '+c[j].k+' '+c[j].v);}
 lines.push(`${d||a.length!==c.length?'DIFF':'same'} ${p} @${w} els ${a.length}/${c.length} differing ${d}${first.map(f=>'\n     '+f).join('')}`);}catch(e){lines.push('ERR '+p+' @'+w+' '+String(e).slice(0,150));}}}));
console.log(lines.sort().join('\n')); await b.close();
