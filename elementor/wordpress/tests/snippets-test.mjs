import fs from 'node:fs/promises';
import vm from 'node:vm';
import assert from 'node:assert/strict';
const dir='elementor/';
const catalogue=JSON.parse(await fs.readFile(dir+'catalogue.json','utf8'));
assert.equal(catalogue.length,8);
const all=[];
for(const block of catalogue){
 const text=await fs.readFile(dir+'blocs/'+block.file,'utf8');
 for(const script of text.matchAll(/<script>([\s\S]*?)<\/script>/g))new vm.Script(script[1],{filename:block.file});
 assert(!text.includes('/devis-gratuit/'));
 assert(!text.includes('contact@galiana.fr'));
 const html=text.replace(/<(style|script)>[\s\S]*?<\/\1>/g,'');
 all.push(html);
}
const html=all.join('');const ids=[...html.matchAll(/\bid="([^"]+)"/g)].map(m=>m[1]);
assert.equal(ids.length,new Set(ids).size);
for(const m of html.matchAll(/href="\/#([^\"]+)"/g))assert(ids.includes(m[1]),'Missing anchor '+m[1]);
for(const m of html.matchAll(/\bfor="([^"]+)"/g))assert(ids.includes(m[1]),'Missing label target '+m[1]);
for(const m of html.matchAll(/<a\b[^>]*href="\/#gb-contact-form"[^>]*>/g))assert(!m[0].includes('target="_blank"'));
new vm.Script(await fs.readFile(dir+'app.js','utf8'));
console.log('PASS: eight valid snippets, unique IDs, working form labels, immediate form links and corrected email.');
