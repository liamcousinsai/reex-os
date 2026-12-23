<?php
/* Cookie choice and visitor analytics.
   Nothing that tracks visitors runs until the visitor accepts. Google tags (Site Kit) start in denied mode and are switched on by the same choice. */
if (!defined('REEX_APOLLO_ID')) define('REEX_APOLLO_ID', '693984b46cf6740021b712fe');
if (!defined('REEX_CLARITY_ID')) define('REEX_CLARITY_ID', '');
add_action('wp_head', function () {
  if (is_admin()) return; ?>
<script>
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}
var reexC=null;try{reexC=localStorage.getItem('reex_consent')}catch(e){}
gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:reexC==='yes'?'granted':'denied'});
function reexTrack(){if(window.__reexT)return;window.__reexT=1;
<?php if (REEX_APOLLO_ID) : ?>var o=document.createElement('script');o.src='https://assets.apollo.io/micro/website-tracker/tracker.iife.js?nocache='+Math.random().toString(36).substring(7);o.async=true;o.defer=true;o.onload=function(){window.trackingFunctions&&window.trackingFunctions.onLoad({appId:<?php echo wp_json_encode(REEX_APOLLO_ID); ?>})};document.head.appendChild(o);
<?php endif; if (REEX_CLARITY_ID) : ?>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src='https://www.clarity.ms/tag/'+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y)})(window,document,'clarity','script',<?php echo wp_json_encode(REEX_CLARITY_ID); ?>);window.clarity('consent');
<?php endif; ?>}
function reexConsent(v){try{localStorage.setItem('reex_consent',v)}catch(e){}gtag('consent','update',{analytics_storage:v==='yes'?'granted':'denied'});if(v==='yes')reexTrack();var b=document.getElementById('reex-cookie');if(b)b.hidden=true}
if(reexC==='yes')reexTrack();
</script>
<?php }, 0);
add_action('wp_footer', function () { ?>
<div id="reex-cookie" role="dialog" aria-label="Cookie choice" hidden>
  <p><strong>Cookies</strong> We would like to use analytics cookies to see how the site is used and which companies visit. Nothing is set unless you accept. <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy notice</a></p>
  <div><button type="button" onclick="reexConsent('no')">Reject</button><button type="button" onclick="reexConsent('yes')">Accept</button></div>
</div>
<script>(function(){var b=document.getElementById('reex-cookie');if(!b)return;var c=null;try{c=localStorage.getItem('reex_consent')}catch(e){}if(!c)b.hidden=false;document.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('[data-cookie-settings]');if(a){e.preventDefault();b.hidden=false}})})();</script>
<?php }, 50);

/* WhatsApp hello: a small chat card that greets each visitor once per visit and opens a WhatsApp chat with REEX */
add_action('wp_footer', function () {
  $wa = 'https://wa.me/447777187561?text=' . rawurlencode('Hello REEX, I am on your website and would like to ask about '); ?>
<div id="reex-hello" role="dialog" aria-label="Chat with REEX on WhatsApp" hidden>
  <button type="button" class="reex-hello-x" aria-label="Close">&times;</button>
  <div class="reex-hello-h"><span aria-hidden="true">RE</span><div><strong>REEX Group</strong><small>We usually reply within one working day</small></div></div>
  <p>Hello. Got a lift, door or room that needs renewing? Message us on WhatsApp and one of the team will pick it up.</p>
  <a href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener">Start a WhatsApp chat</a>
</div>
<script>(function(){var h=document.getElementById('reex-hello');if(!h)return;var seen=null;try{seen=sessionStorage.getItem('reex_hello')}catch(e){}if(seen)return;
function open(){var c=document.getElementById('reex-cookie'),q=document.getElementById('reex-quote');if((c&&!c.hidden)||(q&&q.style.display==='block')){setTimeout(open,4000);return}h.hidden=false;try{sessionStorage.setItem('reex_hello','1')}catch(e){}}
setTimeout(open,7000);h.querySelector('.reex-hello-x').addEventListener('click',function(){h.hidden=true});h.querySelector('a').addEventListener('click',function(){h.hidden=true})})();</script>
<?php }, 60);
