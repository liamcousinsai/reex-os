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
