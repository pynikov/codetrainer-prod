(()=>{'use strict';
document.addEventListener('DOMContentLoaded',()=>{
 const root=document.getElementById('practice-main'),bank=window.CT_PRACTICE_BANK;if(!root||!bank)return;
 const all=bank.exercises,items=all.filter(q=>q.language===root.dataset.language),key='codetrainer.practice.v1';if(!items.length)return;
 let progress={};try{const raw=JSON.parse(localStorage.getItem(key)||'{}');if(raw&&typeof raw==='object'&&!Array.isArray(raw))for(const[id,v]of Object.entries(raw)){if(/^\d{1,4}$/.test(id)&&all.some(q=>q.id===Number(id))&&v&&typeof v==='object')progress[id]={passed:v.passed===true,attempts:Number.isSafeInteger(v.attempts)&&v.attempts>=0?v.attempts:0};}}catch{}
 const $=id=>document.getElementById('practice-'+id),nav=$('question-nav'),choices=$('choices'),feedback=$('feedback'),form=$('form');
 let index=Math.max(0,items.findIndex(q=>q.id===Number(root.dataset.initial)));if(!Number(root.dataset.initial)){const next=items.findIndex(q=>!progress[q.id]?.passed);if(next>=0)index=next;}
 let selected=null,checked=false;
 function save(){try{localStorage.setItem(key,JSON.stringify(progress));}catch{}}
 function update(){
  const passed=items.filter(q=>progress[q.id]?.passed).length;$('completed').textContent=`Решено ${passed} из ${items.length}`;$('count').textContent=`${items.length} заданий`;$('progress-fill').style.width=(passed/items.length*100)+'%';
  const track=document.querySelector('.practice-progress-track');track.setAttribute('aria-valuenow',passed);track.setAttribute('aria-valuemax',items.length);
  for(const el of document.querySelectorAll('[data-language-progress]')){const lang=el.dataset.languageProgress,part=all.filter(q=>q.language===lang);el.textContent=part.filter(q=>progress[q.id]?.passed).length+'/'+part.length;}
  for(const button of nav.querySelectorAll('button')){const i=Number(button.dataset.index),q=items[i];button.classList.toggle('is-passed',!!progress[q.id]?.passed);button.classList.toggle('is-current',i===index);button.setAttribute('aria-current',i===index?'step':'false');button.setAttribute('aria-label',`Задание ${i+1}: ${q.topic}${progress[q.id]?.passed?', решено':''}`);}
 }
 function render(){
  const q=items[index];selected=null;checked=false;feedback.hidden=true;feedback.className='practice-feedback';choices.replaceChildren();$('title').textContent=q.topic;$('prompt').textContent=q.question;$('code').textContent=q.code;$('code-wrap').hidden=!q.code;$('position').textContent=`Задание ${index+1} из ${items.length}`;$('level').textContent={junior:'Основы',middle:'Практика',senior:'Углублённо'}[q.level];$('check').disabled=false;
  q.options.forEach((text,i)=>{const label=document.createElement('label');label.className='practice-choice';const input=document.createElement('input');input.type='radio';input.name='answer';input.required=true;input.value=String(i);input.addEventListener('change',()=>{selected=i;if(checked){feedback.hidden=true;checked=false;for(const el of choices.children)el.classList.remove('is-correct','is-wrong');}});const content=document.createElement('span');content.textContent=text;label.append(input,content);choices.appendChild(label);});
  $('prev').disabled=index===0;$('next').textContent=index===items.length-1?'К первому заданию ↻':'Следующее →';
  const url=new URL(location.href);url.searchParams.set('language',root.dataset.language);url.searchParams.set('question',q.id);history.replaceState(null,'',url);update();
 }
 function explain(reveal){
  const q=items[index];if(!reveal&&selected===null){$('prompt').focus?.();const first=choices.querySelector('input');first?.focus();return;}
  const correct=!reveal&&selected===q.correct;checked=!reveal;
  if(!reveal){const prev=progress[q.id]||{passed:false,attempts:0};progress[q.id]={passed:prev.passed||correct,attempts:prev.attempts+1};save();}
  feedback.hidden=false;feedback.className='practice-feedback '+(reveal?'is-explanation':correct?'is-success':'is-retry');$('feedback-title').textContent=reveal?'Разбор задания':correct?'Верно!':'Разберём этот пример';$('correct').textContent='Правильный ответ: '+q.options[q.correct];$('explanation').textContent=q.explanation;$('source').href=q.source_url;
  for(const[i,label]of[...choices.children].entries()){label.classList.toggle('is-correct',i===q.correct);label.classList.toggle('is-wrong',!reveal&&i===selected&&!correct);}
  update();
 }
 items.forEach((q,i)=>{const button=document.createElement('button');button.type='button';button.textContent=String(i+1);button.dataset.index=String(i);button.addEventListener('click',()=>{index=i;render();});nav.appendChild(button);});
 form.addEventListener('submit',event=>{event.preventDefault();explain(false);});$('reveal').addEventListener('click',()=>explain(true));$('prev').addEventListener('click',()=>{if(index>0){index--;render();}});$('next').addEventListener('click',()=>{index=(index+1)%items.length;render();});render();
});})();
