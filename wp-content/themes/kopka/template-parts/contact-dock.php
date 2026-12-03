<?php
require_once get_template_directory() . '/inc/site-data.php';
$contacts = kopka_site_data();
?>
<style>
.ek-dock{position:fixed;right:clamp(12px,2vw,28px);bottom:22px;z-index:800;display:grid;justify-items:end;gap:8px}
.ek-dock [hidden]{display:none!important}
.ek-chat > span{display:grid;place-items:center;width:32px;height:32px;grid-area:1/1;border-radius:50%;font:700 11px/1 sans-serif;color:white}
.ek-chat .channel-phone{background:#242424;color:#ffad42}
.ek-chat .channel-telegram{background:#249dce}
.ek-chat .channel-max{background:linear-gradient(140deg,#2784ef,#6847db)}
.ek-chat span i{font-size:17px}
.ek-dock .ek-chat{position:relative;overflow:visible}
@media(prefers-reduced-motion:no-preference){
 .ek-chat.is-rippling::before,.ek-chat.is-rippling::after{
   content:"";position:absolute;inset:-1px;border:3px solid #ffad42;border-radius:50%;
   pointer-events:none;animation:ek-channel-wave 850ms ease-out both;
 }
 .ek-chat.is-rippling::after{animation-delay:160ms;border-width:2px}
 @keyframes ek-channel-wave{from{transform:scale(1);opacity:.5}to{transform:scale(1.48);opacity:0}}
}
.ek-dock button{width:50px;height:50px;display:grid;place-items:center;border:1px solid #ffc16a;border-radius:50%;background:#ffad42;color:#1c1711;cursor:pointer;font-size:23px;box-shadow:0 3px 14px #0005}
.ek-dock button:focus-visible,.ek-dock a:focus-visible{outline:3px solid white;outline-offset:2px}
.ek-dock nav{position:absolute;bottom:60px;right:0;width:min(264px,calc(100vw - 32px));padding:16px;background:#232426;color:#fff;border:1px solid #655747;border-radius:16px;box-shadow:0 10px 32px #0007}
.ek-dock nav{bottom:calc(100% + 8px)}
.ek-dock strong{display:block;margin:0 0 8px}
.ek-dock nav a{display:flex;align-items:center;gap:12px;padding:10px 6px;min-height:44px;color:white;text-decoration:none}
.ek-dock nav a:hover{text-decoration:none}
.ek-dock nav i{width:26px;text-align:center;color:#ffad42}
@media(max-width:768px){.ek-dock{bottom:calc(78px + env(safe-area-inset-bottom));right:12px}.ek-dock button{width:46px;height:46px}}
</style>
<div class="ek-dock">
 <button type="button" class="ek-up" aria-label="В начало страницы" hidden>
   <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
     <path d="M12 20V4m-7 7 7-7 7 7" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
   </svg>
 </button>
 <button type="button" class="ek-chat" aria-label="Связаться с оператором" aria-controls="ek-contact-list" aria-expanded="false">
  <span class="channel-phone" aria-hidden="true"><i class="fas fa-phone"></i></span>
  <span class="channel-telegram" aria-hidden="true" hidden><i class="fab fa-telegram-plane"></i></span>
  <span class="channel-max" aria-hidden="true" hidden>MAX</span>
  <i class="fas fa-times" aria-hidden="true" hidden></i>
 </button>
 <nav id="ek-contact-list" aria-label="Связь с оператором" hidden>
  <strong>Связаться с оператором</strong>
  <a href="<?php echo esc_attr('tel:' . $contacts['phone_raw']); ?>"><i class="fas fa-phone" aria-hidden="true"></i>Позвонить</a>
  <a href="<?php echo esc_url($contacts['telegram']); ?>" target="_blank" rel="noopener"><i class="fab fa-telegram" aria-hidden="true"></i>Telegram</a>
  <a href="<?php echo esc_url($contacts['max']); ?>" target="_blank" rel="noopener"><i class="fas fa-comment-dots" aria-hidden="true"></i>MAX</a>
 </nav>
</div>
<script>
(() => {
 const dock=document.querySelector('.ek-dock'), chat=dock.querySelector('.ek-chat'), up=dock.querySelector('.ek-up'), panel=dock.querySelector('nav');
 const channels=Array.from(chat.querySelectorAll('span'));
 const reducedMotion=matchMedia('(prefers-reduced-motion: reduce)');
 let channel=0, timer;
 function renderChannel(){
   channels.forEach((icon,index)=>{icon.hidden=!panel.hidden || index!==channel;});
   chat.lastElementChild.hidden=panel.hidden;
 }
 function scheduleChannels(){
   clearInterval(timer);
   chat.classList.remove('is-rippling');
   renderChannel();
   if(panel.hidden && !document.hidden && !reducedMotion.matches){
     timer=setInterval(()=>{
       channel=(channel+1)%channels.length;
       renderChannel();
       chat.classList.add('is-rippling');
     },2500);
   }
 }
 document.addEventListener('visibilitychange',scheduleChannels);
 chat.addEventListener('animationend',event=>{
   if(event.animationName==='ek-channel-wave' && event.pseudoElement==='::after'){
     chat.classList.remove('is-rippling');
   }
 });
 reducedMotion.addEventListener('change',scheduleChannels);
 scheduleChannels();
 function setOpen(open){
   panel.hidden=!open;
   chat.setAttribute('aria-expanded',String(open));
   chat.setAttribute('aria-label',open?'Закрыть контакты':'Связаться с оператором');
   scheduleChannels();
   refresh();
 }
 function refresh(){up.hidden=window.scrollY<=0;}
 chat.addEventListener('click',()=>setOpen(panel.hidden));
 document.addEventListener('pointerdown',e=>{if(!panel.hidden && !dock.contains(e.target))setOpen(false);});
 document.addEventListener('keydown',e=>{if(e.key==='Escape' && !panel.hidden){setOpen(false);chat.focus();}});
 dock.addEventListener('focusout',e=>{if(!panel.hidden && !dock.contains(e.relatedTarget))setOpen(false);});
 up.addEventListener('click',()=>{
   setOpen(false);
   window.scrollTo({top:0,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'});
 });
 window.addEventListener('scroll',refresh,{passive:true});
 refresh();
})();
</script>
