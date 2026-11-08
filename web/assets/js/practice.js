(()=>{'use strict';
document.addEventListener('DOMContentLoaded',()=>{
 const root=document.getElementById('practice-main'),bank=window.CT_PRACTICE_BANK;if(!root||!bank)return;
 const all=bank.exercises,items=all.filter(q=>q.language===root.dataset.language),key='codetrainer.practice.v1';if(!items.length)return;
 function readProgress(){
  const raw=JSON.parse(localStorage.getItem(key)||'{}'),saved={};
  if(!raw||typeof raw!=='object'||Array.isArray(raw))throw new TypeError('Invalid practice progress');
  for(const[id,v]of Object.entries(raw))if(/^\d{1,4}$/.test(id)&&all.some(q=>q.id===Number(id))&&v&&typeof v==='object')saved[id]={passed:v.passed===true,attempts:Number.isSafeInteger(v.attempts)&&v.attempts>=0?v.attempts:0};
  return saved;
 }
 let progress={},readFailed=false;
 const storageNote=document.getElementById('practice-save-note'),storageWarning=document.getElementById('practice-storage-warning');
 function storageStatus(state,message){
  if(storageNote){storageNote.dataset.state=state;storageNote.textContent=message;}
  if(storageWarning){storageWarning.hidden=state!=='unavailable';storageWarning.textContent=state==='unavailable'?message:'';}
 }
 const readyMessage='Ваш прогресс сохраняется в этом браузере. Можно вернуться к любому заданию.';
 const readErrorMessage='Не удалось прочитать сохранённый прогресс. Новые ответы доступны только на этой странице и могут потеряться после перехода, обновления или закрытия.';
 try{progress=readProgress();storageStatus('ready',readyMessage);}catch{readFailed=true;storageStatus('unavailable',readErrorMessage);}
 const $=id=>document.getElementById('practice-'+id),nav=$('question-nav'),choices=$('choices'),feedback=$('feedback'),form=$('form');
 let index=Math.max(0,items.findIndex(q=>q.id===Number(root.dataset.initial)));if(!Number(root.dataset.initial)){const next=items.findIndex(q=>!progress[q.id]?.passed);if(next>=0)index=next;}
 let selected=null,checked=false;
 function save(){
  if(readFailed){
   try{
    const saved=readProgress();
    for(const[id,value]of Object.entries(progress)){const previous=saved[id]||{passed:false,attempts:0};saved[id]={passed:previous.passed||value.passed,attempts:Math.min(Number.MAX_SAFE_INTEGER,previous.attempts+value.attempts)};}
    progress=saved;readFailed=false;
   }catch{storageStatus('unavailable',readErrorMessage);return false;}
  }
  try{localStorage.setItem(key,JSON.stringify(progress));storageStatus('saved','Прогресс сохранён в этом браузере. Можно вернуться к любому заданию.');return true;}
  catch(error){
   const quota=error&&['QuotaExceededError','NS_ERROR_DOM_QUOTA_REACHED'].includes(error.name);
   storageStatus('unavailable',quota?'В хранилище браузера недостаточно места. Новые результаты пока доступны только на этой странице и могут потеряться после перехода, обновления или закрытия.':'Не удалось сохранить прогресс в браузере. Новые результаты доступны только на этой странице и могут потеряться после перехода, обновления или закрытия.');
   return false;
  }
 }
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
