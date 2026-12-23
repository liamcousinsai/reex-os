(function(){
  var $=function(s,c){return (c||document).querySelector(s)},$$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
  var mob=$('#reex-mobile'),quote=$('#reex-quote');
  function toggleMenu(open){if(!mob)return;var o=typeof open==='boolean'?open:mob.style.display==='none';mob.style.display=o?'block':'none';document.body.style.overflow=o?'hidden':''}
  function toggleQuote(open){if(!quote)return;quote.style.display=open?'block':'none';document.body.style.overflow=open?'hidden':''}
  document.addEventListener('click',function(e){
    var t=e.target.closest('[data-toggle-menu],[data-open-quote],[data-close-quote],[data-back-top],[data-jump],[data-filter],[data-carousel-prev],[data-carousel-next],#reex-mobile a[href]');if(!t)return;
    if(t.hasAttribute('data-toggle-menu')){e.preventDefault();toggleMenu()}
    else if(t.hasAttribute('data-open-quote')){e.preventDefault();toggleMenu(false);toggleQuote(true)}
    else if(t.hasAttribute('data-close-quote')){e.preventDefault();toggleQuote(false)}
    else if(t.hasAttribute('data-back-top')){e.preventDefault();window.scrollTo({top:0,behavior:'smooth'})}
    else if(t.hasAttribute('data-jump')){e.preventDefault();var el=document.getElementById(t.getAttribute('data-jump'));if(el)window.scrollTo({top:el.getBoundingClientRect().top+window.scrollY-150,behavior:'smooth'})}
    else if(t.hasAttribute('data-filter')){e.preventDefault();var f=t.getAttribute('data-filter');$$('[data-sector]').forEach(function(i){i.style.display=(f==='all'||i.getAttribute('data-sector')===f)?'':'none'});$$('[data-filter]').forEach(function(b){var on=b===t;b.setAttribute('aria-pressed',on);b.style.background=on?'#EA562F':'#fff';b.style.color=on?'#fff':'#000';b.style.borderColor=on?'#EA562F':'rgba(0,0,0,.25)'})}
    else if(t.hasAttribute('data-carousel-prev')||t.hasAttribute('data-carousel-next')){e.preventDefault();var c=$('[data-carousel]');if(c)c.scrollBy({left:(t.hasAttribute('data-carousel-next')?1:-1)*Math.max(280,c.clientWidth*0.8),behavior:'smooth'})}
    else if(mob&&mob.contains(t)){toggleMenu(false)}
  });
  document.addEventListener('keydown',function(e){
    if(e.key==='Escape'){toggleMenu(false);toggleQuote(false)}
    if((e.key==='Enter'||e.key===' ')&&e.target.matches&&e.target.matches('a[role="link"]:not([href])')){e.preventDefault();e.target.click()}
  });
  document.addEventListener('keydown',function(e){if(e.key==='Enter'&&e.target.matches&&e.target.matches('a[data-jump]')){e.preventDefault();e.target.click()}});
  var bar=$('#reex-bar');
  if(bar){var onScroll=function(){bar.classList.toggle('is-scrolled',window.scrollY>10)};window.addEventListener('scroll',onScroll,{passive:true});onScroll()}
  var slides=$$('.js-hero-slide');
  if(slides.length>1&&!(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)){
    var i=0;slides[0].classList.add('on');
    setInterval(function(){if(document.hidden)return;slides[i].style.opacity='0';slides[i].classList.remove('on');i=(i+1)%slides.length;slides[i].style.opacity='1';slides[i].classList.add('on')},5500);
  }
  $$('form.js-wp-form').forEach(function(form){
    var hp=document.createElement('input');hp.type='text';hp.name='website';hp.tabIndex=-1;hp.autocomplete='off';hp.setAttribute('aria-label','Leave this field empty');hp.id='reex-hp-'+Math.random().toString(36).slice(2,8);var hl=document.createElement('label');hl.className='screen-reader-text';hl.htmlFor=hp.id;hl.textContent='Leave this field empty';form.appendChild(hl);form.appendChild(hp);
    var btn=form.querySelector('[type=submit],button:not([type])');
    form.addEventListener('submit',function(e){
      e.preventDefault();
      var bad=false;$$('[required]',form).forEach(function(f){if(!f.value.trim()){bad=true;f.style.borderColor='#b83a14'}});
      var em=form.querySelector('[type=email]');if(em&&!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(em.value.trim())){bad=true;em.style.borderColor='#b83a14'}
      var cb=form.querySelector('[type=checkbox]');if(cb&&!cb.checked)bad=true;
      var old=$('.reex-err',form);if(old)old.remove();
      if(bad){var m=document.createElement('p');m.className='reex-err';m.setAttribute('role','alert');m.textContent=form.id==='reex-nl'?'Please enter a valid email address.':'Please complete your name, a valid email, the details and the tick box.';form.appendChild(m);return}
      var fd=new FormData(form);fd.append('action','reex_enquiry');if(btn){btn.disabled=true;btn.dataset.t=btn.textContent;btn.textContent='Sending…'}
      fetch(reexWP.ajax,{method:'POST',body:fd}).then(function(r){return r.json()}).then(function(j){
        if(j&&j.success){var d=document.createElement('div');d.className='reex-ok';d.setAttribute('role','status');d.innerHTML=form.id==='reex-nl'?'<h3>Thanks. You are on the list.</h3>':'<h3>Thank you.</h3><p>We have your details and will usually reply within one working day. If it is urgent, call 020 3371 7685.</p>'+(j.data&&j.data.ref?'<p><strong>Reference '+j.data.ref+'</strong></p>':'');form.replaceWith(d)}
        else throw new Error((j&&j.data&&j.data.message)||'Failed')
      }).catch(function(er){if(btn){btn.disabled=false;btn.textContent=btn.dataset.t}var m=document.createElement('p');m.className='reex-err';m.setAttribute('role','alert');m.textContent=(er.message||'That did not send.')+' Please try again, or call 020 3371 7685.';form.appendChild(m)});
    });
  });
})();


/* Gallery: show in batches */
(function(){var g=document.querySelector('.reex-gallery');if(!g)return;var step=18,max=step,f='all',btn=document.createElement('button');btn.type='button';btn.className='reex-more';btn.textContent='Show more';
  function draw(){var n=0,total=0;Array.prototype.forEach.call(g.children,function(i){var ok=f==='all'||i.getAttribute('data-sector')===f;if(ok)total++;i.style.display=ok&&n++<max?'':'none'});btn.hidden=total<=max}
  g.parentNode.insertBefore(btn,g.nextSibling);btn.addEventListener('click',function(){max+=step;draw()});
  document.addEventListener('click',function(e){var b=e.target.closest('[data-filter]');if(b){f=b.getAttribute('data-filter');max=step;draw()}});draw()})();

/* Phones: fold the footer link lists, and drop the ticker once scrolling */
(function(){var mq=window.matchMedia('(max-width:700px)');
  ['services','company','explore'].forEach(function(k){var box=document.getElementById('reex-footer-'+k);if(!box||box.children.length<2)return;var h=box.children[0];h.className='reex-fold';h.setAttribute('role','button');
    function sync(){if(mq.matches){h.tabIndex=0;h.setAttribute('aria-expanded',box.classList.contains('open'))}else{h.removeAttribute('tabindex');h.removeAttribute('aria-expanded')}}
    function flip(){if(!mq.matches)return;box.classList.toggle('open');sync()}
    h.addEventListener('click',flip);h.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();flip()}});mq.addEventListener('change',sync);sync()});
  var on=function(){document.body.classList.toggle('reex-scrolled',window.scrollY>80)};window.addEventListener('scroll',on,{passive:true});on()})();

/* Homepage header: solid once scrolled so white links stay readable */
(function(){var n=document.querySelector('#reex-header > [role="banner"]');if(!n)return;var f=function(){n.style.background=window.scrollY>60?'rgba(10,10,10,0.94)':''};window.addEventListener('scroll',f,{passive:true});f()})();

/* Phones: mark short heading blocks so they can be centred */
(function(){Array.prototype.forEach.call(document.querySelectorAll('[role="main"] h1,[role="main"] h2,#reex-footer-band>div'),function(h){var b=h.matches('h1,h2')?h.parentElement:h;if(!b)return;if(b.textContent.trim().length>520||b.querySelector('form,input,ul,ol,article')){if(h.matches('h2')){h.classList.add('reex-centre');var e=h.previousElementSibling;if(e&&e.textContent.trim().length<60)e.classList.add('reex-centre','reex-eyebrow')}return}b.classList.add('reex-centre');var n=b.nextElementSibling;if(n&&n.tagName==='A')n.classList.add('reex-centre-link')})})();

/* Guided brief builder (contact page) */
(function(){
  var bb=document.getElementById('reex-bb');if(!bb)return;
  var form=document.getElementById('reex-cf'),sum=bb.querySelector('.reex-bb-sum'),tip=bb.querySelector('.reex-bb-tip'),go=bb.querySelector('.reex-bb-go'),pick={};
  var tips={
    'Lift interior':'A full lift car is usually 1 to 2 days on site. Standard materials take about 7 working days from order.',
    'Lift entrances and landing doors':'Landing doors take hours, not days. One engineer day covers about three entrances.',
    'Doors and walls':'Most doors are resurfaced on site in under an hour, with no removal.',
    'Washrooms':'We phase washrooms in blocks so some facilities stay open throughout.',
    'Flooring':'Many lift and corridor floors can be completed over a single weekend.',
    'Reception or joinery':'Reception desks and joinery are usually resurfaced on site, often overnight.',
    'Something else':'Tell us what you have in mind and we will advise honestly on what can be renewed in situ.'
  };
  var sets=[].slice.call(bb.querySelectorAll('fieldset'));
  function render(){
    var done=sets.every(function(f){return pick[f.getAttribute('data-bb')]});
    if(pick.what){tip.textContent=tips[pick.what]||'';tip.hidden=false}
    sum.textContent=done?pick.what+' · '+pick.qty+' · '+pick.bld+' · '+pick.when:'Pick an option from each row.';
    go.disabled=!done;
  }
  bb.addEventListener('click',function(e){
    var b=e.target.closest('.reex-bb-opts button');
    if(b){var f=b.closest('fieldset');[].forEach.call(f.querySelectorAll('button'),function(x){x.setAttribute('aria-pressed',x===b?'true':'false')});pick[f.getAttribute('data-bb')]=b.textContent;render();return}
    if(e.target===go&&form){
      var ta=form.querySelector('textarea[name=message]'),head='Brief: ',line=head+'What: '+pick.what+'. How many: '+pick.qty+'. Building: '+pick.bld+'. Timing: '+pick.when+'.';
      var rest=ta.value.split('\n').filter(function(l){return l.indexOf(head)!==0}).join('\n').replace(/^\n+/,'');
      ta.value=line+'\n\n'+rest;
      var sel=form.querySelector('select[name=type]');if(sel)sel.value='Request a quote';
      go.textContent='Added. Finish your details below';
      var y=form.getBoundingClientRect().top+window.scrollY-140;window.scrollTo({top:y,behavior:(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)?'auto':'smooth'});
      var nm=form.querySelector('input[name=name]');if(nm)setTimeout(function(){nm.focus({preventScroll:true})},500);
    }
  });
})();
/* service groups: accordion on small screens */
(function(){var g=document.querySelectorAll('.reex-groups details');if(!g.length)return;var mq=window.matchMedia('(max-width:860px)');function set(){[].forEach.call(g,function(d){d.open=!mq.matches})}set();if(mq.addEventListener)mq.addEventListener('change',set);[].forEach.call(g,function(d){d.querySelector('summary').addEventListener('click',function(e){if(!mq.matches)e.preventDefault()})})})();
/* FAQ search, print checklist */
(function(){
  var q=document.getElementById('reex-fq-q');
  if(q){var none=document.querySelector('.reex-fq-none');q.addEventListener('input',function(){var v=q.value.trim().toLowerCase(),any=false;[].forEach.call(document.querySelectorAll('.reex-fq'),function(s){var hit=0;[].forEach.call(s.querySelectorAll('details'),function(d){var m=!v||d.textContent.toLowerCase().indexOf(v)>-1;d.hidden=!m;if(m)hit++});s.hidden=!hit;if(hit)any=true});if(none)none.hidden=any})}
  document.addEventListener('click',function(e){var b=e.target.closest('[data-print]');if(!b)return;document.body.classList.add('reex-printing');window.print();setTimeout(function(){document.body.classList.remove('reex-printing')},500)});
})();
/* three-question tool */
(function(){var f=document.getElementById('reex-tool'),r=document.getElementById('reex-tool-res');if(!f||!r)return;
var R={w:['Wrap it.','The panels are sound, so change the surface and keep the rest. Most lift cars take one to two days.'],l:['Reline it.','The surface is not the problem, the panels are. New ones go in and we finish everything to match. Usually two to five days.'],r:['Replace it.','Do not decorate a safety problem. Let your lift company put that right first. Then bring us in for the interior.']};
f.addEventListener('change',function(){var v=function(n){var i=f.querySelector('[name='+n+']:checked');return i&&i.value},a=v('a'),b=v('b'),c=v('c');if(!a||!b||!c)return;var k=c==='y'?'r':(a==='n'||b!=='s')?'l':'w',x=R[k],t=x[1];if(k==='l'&&b==='w')t='Find out where the damp or rust is coming from first. Then fit new panels. Covering it up only hides it for a while.';
r.innerHTML='';var s=document.createElement('strong');s.textContent=x[0];var p=document.createElement('p');p.textContent=t+' This is a guide, not a survey.';var btn=document.createElement('a');btn.className='reex-btn';btn.href=(document.querySelector('a[href*="/contact/"]')||{}).href||'/contact/';btn.setAttribute('data-open-quote','1');btn.textContent='Get a quote to check';r.appendChild(s);r.appendChild(p);r.appendChild(btn);
var ta=document.querySelector('#reex-quote textarea');if(ta&&ta.value.indexOf('The website guide said')===-1)ta.value='The website guide said: '+x[0]+'\n'+ta.value;else if(ta)ta.value=ta.value.replace(/The website guide said: [^\n]*/,'The website guide said: '+x[0])})})();
/* links inside decorative duplicates should not take keyboard focus */
(function(){[].forEach.call(document.querySelectorAll('[aria-hidden="true"] a,[aria-hidden="true"] button'),function(e){e.setAttribute('tabindex','-1')})})();

/* Quote pop-up in three short steps: the job, the site, your details */
(function(){try{var f=document.querySelector('#reex-quote form.js-wp-form');if(!f||f.getAttribute('data-steps'))return;
function lab(n){var i=f.querySelector('[name="'+n+'"]');return i?i.closest('label'):null}
var plan=[['The job',['description','photos[]']],['The site',['company','address']],['Your details',['name','email','phone']]];
var sub=f.querySelector('button[type=submit]');if(!sub)return;var steps=[];
for(var s=0;s<plan.length;s++){var d=document.createElement('div');d.className='reex-qs-step';for(var k=0;k<plan[s][1].length;k++){var l=lab(plan[s][1][k]);if(!l)return;d.appendChild(l)}steps.push(d)}
var head=document.createElement('div');head.className='reex-qs-head';var ht=document.createElement('strong'),hn=document.createElement('span');head.appendChild(ht);head.appendChild(hn);
var bar=document.createElement('div');bar.className='reex-qs-bar';var fill=document.createElement('i');bar.appendChild(fill);
var nav=document.createElement('div');nav.className='reex-qs-nav';var back=document.createElement('button');back.type='button';back.textContent='Back';var next=document.createElement('button');next.type='button';next.className='reex-qs-next';next.textContent='Next';nav.appendChild(back);nav.appendChild(next);
[].slice.call(f.children).forEach(function(c){if(c.tagName==='DIV'&&!c.querySelector('input,textarea,select'))c.remove()});
f.insertBefore(bar,f.firstChild);f.insertBefore(head,f.firstChild);steps.forEach(function(d){f.insertBefore(d,sub)});f.insertBefore(nav,sub);
var cur=0;function show(n){cur=n;steps.forEach(function(d,i){d.hidden=i!==n});ht.textContent=plan[n][0];hn.textContent='Step '+(n+1)+' of '+plan.length;fill.style.width=((n+1)/plan.length*100)+'%';back.hidden=n===0;next.hidden=n===plan.length-1;sub.style.display=n===plan.length-1?'':'none';var first=steps[n].querySelector('input:not([type=file]),textarea');if(first&&document.activeElement&&f.contains(document.activeElement))first.focus()}
next.addEventListener('click',function(){show(Math.min(cur+1,plan.length-1))});back.addEventListener('click',function(){show(Math.max(cur-1,0))});
f.setAttribute('data-steps','1');show(0)}catch(e){}})();
