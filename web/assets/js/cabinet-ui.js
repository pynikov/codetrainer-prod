(()=>{'use strict';
 const button=document.querySelector('.ct-nav-toggle'),nav=document.getElementById('ct-cabinet-nav');
 if(button&&nav){const close=()=>{nav.classList.remove('is-open');button.setAttribute('aria-expanded','false')};button.addEventListener('click',()=>{const open=button.getAttribute('aria-expanded')!=='true';button.setAttribute('aria-expanded',String(open));nav.classList.toggle('is-open',open)});document.addEventListener('keydown',e=>{if(e.key==='Escape'&&button.getAttribute('aria-expanded')==='true'){close();button.focus()}});nav.addEventListener('click',e=>{if(e.target.closest('a'))close()});}
 const current=location.pathname;document.querySelectorAll('.top nav a').forEach(a=>{if(new URL(a.href).pathname===current)a.setAttribute('aria-current','page')});
})();
