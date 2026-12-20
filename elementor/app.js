(() => {
  const cards=document.querySelector('#blocks');
  const status=document.querySelector('#status');
  const cache=new Map();
  const setStatus=(message,error=false)=>{status.textContent=message;status.classList.toggle('error',error)};
  const esc=s=>s.replaceAll('&','&amp;').replaceAll('"','&quot;').replaceAll('<','&lt;').replaceAll('>','&gt;');
  function address(id,fallback){
    const raw=document.querySelector(id).value.trim()||fallback;
    if(!/^(https?:\/\/|\/)/i.test(raw))throw new Error('Utilise une adresse commençant par /, https:// ou http://.');
    const parsed=new URL(raw,location.origin);
    if(!['http:','https:'].includes(parsed.protocol))throw new Error('Adresse web non valide.');
    return raw.split('#')[0];
  }
  function configured(code){
    const home=esc(address('#home-url','/'));
    const quote=esc(address('#quote-url','/devis-gratuit/'));
    const form=document.querySelector('#form-url').value.trim();
    if(form){
      let url;try{url=new URL(form)}catch{throw new Error('Le lien du Google Form n’est pas valide.')}
      if(url.protocol!=='https:'||!((url.hostname==='forms.gle'&&url.pathname.length>1)||(url.hostname==='docs.google.com'&&url.pathname.startsWith('/forms/'))))throw new Error('Colle le lien public forms.gle ou docs.google.com/forms du formulaire.');
    }
    return code.replaceAll('href="/#gb-','href="'+home+'#gb-').replaceAll('href="/"','href="'+home+'"').replaceAll('href="/devis-gratuit/"','href="'+quote+'"').replace('data-google-form=""','data-google-form="'+esc(form)+'"');
  }
  async function codeFor(block){
    if(!cache.has(block.file)){
      const response=await fetch('blocs/'+block.file+'?v=2',{cache:'no-store'});
      if(!response.ok)throw new Error('Le code n’a pas pu être chargé. Actualise cette page.');
      cache.set(block.file,await response.text());
    }
    return configured(cache.get(block.file));
  }
  function makeCard(block){
    const article=document.createElement('article');article.className='block'+(block.bonus?' bonus':'');
    const head=document.createElement('div');head.className='block-head';
    const text=document.createElement('div');const title=document.createElement('h3');title.textContent=block.title;
    const note=document.createElement('p');note.className='description';note.textContent=block.note;text.append(title,note);
    const actions=document.createElement('div');actions.className='actions';
    const copy=document.createElement('button');copy.type='button';copy.textContent='Copier le code';
    const download=document.createElement('button');download.type='button';download.className='secondary';download.textContent='Télécharger';actions.append(copy,download);head.append(text,actions);
    const details=document.createElement('details');const summary=document.createElement('summary');summary.textContent='Voir le code';
    const area=document.createElement('textarea');area.className='code';area.readOnly=true;area.spellcheck=false;area.setAttribute('aria-label','Code du bloc '+block.title);
    details.append(summary,area);article.append(head,details);
    async function refresh(){area.value=await codeFor(block);return area.value}
    details.addEventListener('toggle',()=>{if(details.open)refresh().catch(e=>setStatus(e.message,true))});
    copy.addEventListener('click',async()=>{
      try{
        const code=await refresh();
        try{await navigator.clipboard.writeText(code);copy.textContent='Copié !';setStatus('Code « '+block.title+' » copié. Tu peux le coller dans le widget HTML Elementor.');setTimeout(()=>copy.textContent='Copier le code',1800)}
        catch{details.open=true;area.focus();area.select();setStatus('Le code est sélectionné : appuie sur Ctrl + C (ou Cmd + C), puis colle-le dans Elementor.')}
      }catch(e){setStatus(e.message,true)}
    });
    download.addEventListener('click',async()=>{
      try{const code=await refresh();const blob=new Blob([code],{type:'text/plain;charset=utf-8'});const url=URL.createObjectURL(blob);const a=document.createElement('a');a.href=url;a.download='galiana-'+block.file.replace('.txt','.html');a.click();setTimeout(()=>URL.revokeObjectURL(url),2000);setStatus('Fichier « '+block.title+' » téléchargé. Ouvre-le dans un éditeur de texte pour copier le code.')}
      catch(e){setStatus(e.message,true)}
    });
    return article;
  }
  fetch('catalogue.json?v=2',{cache:'no-store'}).then(r=>{if(!r.ok)throw new Error('Chargement impossible. Actualise cette page.');return r.json()}).then(blocks=>{
    cards.replaceChildren();
    for(const block of blocks){if(block.bonus){const label=document.createElement('p');label.className='section-label';label.textContent='PAGE DEVIS GRATUIT · À PART';cards.append(label)}cards.append(makeCard(block))}
  }).catch(e=>{cards.textContent=e.message;setStatus(e.message,true)});
})();
