
<div role="main">
  <div class="reex-phero" style="background:#000000;padding:clamp(120px,18vw,150px) clamp(20px,5vw,60px) clamp(50px,8vw,80px);">
    <div style="max-width:1280px;margin:0 auto;">
      <div style="font-family:Poppins,Arial;font-weight:600;font-size:13px;letter-spacing:4px;text-transform:uppercase;color:#EA562F;margin-bottom:12px;">Gallery</div>
      <h1 style="font-family:Poppins,Arial;font-weight:700;font-size:clamp(30px,6vw,46px);line-height:1;letter-spacing:-1.6px;margin:0 0 18px;color:#fff;max-width:16ch;">Our work, by sector</h1>
      <p style="font-size:15px;line-height:1.6;color:#bdbdbd;margin:0;max-width:60ch;">Browse recent installations across lifts, hospitality, residential, commercial and kitchen refurbishment.</p>
    </div>
  </div>
  <div style="max-width:1280px;margin:0 auto;padding:clamp(40px,6vw,56px) clamp(20px,5vw,60px) 0;">
    <div style="display:flex;flex-wrap:wrap;gap:10px;">
      <button data-filter="all" style="font-family:Poppins,Arial;font-weight:600;font-size:13.5px;padding:11px 20px;border-radius:30px;border:1px solid ;background:;color:;cursor:pointer;">All</button>
      <button data-filter="Lifts" style="font-family:Poppins,Arial;font-weight:600;font-size:13.5px;padding:11px 20px;border-radius:30px;border:1px solid ;background:;color:;cursor:pointer;">Lifts</button>
      <button data-filter="Hotels" style="font-family:Poppins,Arial;font-weight:600;font-size:13.5px;padding:11px 20px;border-radius:30px;border:1px solid ;background:;color:;cursor:pointer;">Hotels</button>
      <button data-filter="Residential" style="font-family:Poppins,Arial;font-weight:600;font-size:13.5px;padding:11px 20px;border-radius:30px;border:1px solid ;background:;color:;cursor:pointer;">Residential</button>
      <button data-filter="Commercial" style="font-family:Poppins,Arial;font-weight:600;font-size:13.5px;padding:11px 20px;border-radius:30px;border:1px solid ;background:;color:;cursor:pointer;">Commercial</button>
      <button data-filter="Kitchens" style="font-family:Poppins,Arial;font-weight:600;font-size:13.5px;padding:11px 20px;border-radius:30px;border:1px solid ;background:;color:;cursor:pointer;">Kitchens</button>
    </div>
  </div>
  <div class="reex-grid reex-gallery" style="max-width:1280px;margin:0 auto;padding:clamp(30px,5vw,40px) clamp(20px,5vw,60px) clamp(60px,10vw,90px);display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;">
    <?php reex_gallery_items(); ?>
  </div>
  <div class="reex-cta" style="background:#EA562F;padding:clamp(50px,8vw,70px) clamp(20px,5vw,60px);">
    <div style="max-width:1280px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;gap:40px;flex-wrap:wrap;">
      <h2 style="font-family:Poppins,Arial;font-weight:700;font-size:28px;line-height:1.1;letter-spacing:-0.8px;color:#fff;margin:0;">Like what you see?</h2>
      <a role="link" tabindex="0" data-open-quote="1" style="background:#fff;color:#EA562F;font-family:Poppins,Arial;font-weight:600;font-size:15px;padding:16px 30px;border-radius:6px;white-space:nowrap;cursor:pointer;">Send photos for a quote</a>
    </div>
  </div>
</div>
