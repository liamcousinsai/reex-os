
<div role="main">
  <div class="reex-phero" style="background:#000000;padding:clamp(120px,18vw,150px) clamp(20px,5vw,60px) clamp(50px,8vw,80px);">
    <div style="max-width:1280px;margin:0 auto;">
      <div style="font-family:Poppins,Arial;font-weight:600;font-size:13px;letter-spacing:4px;text-transform:uppercase;color:#EA562F;margin-bottom:12px;">Projects</div>
      <h1 style="font-family:Poppins,Arial;font-weight:700;font-size:clamp(30px,6vw,46px);line-height:1;letter-spacing:-1.6px;margin:0 0 18px;color:#fff;max-width:16ch;">Recent transformations</h1>
      <p style="font-size:15px;line-height:1.6;color:#bdbdbd;margin:0;max-width:60ch;">A selection of recent REEX installations across lifts, hospitality, reception and washroom refurbishment.</p>
    </div>
  </div>
  <div class="reex-filters" role="group" aria-label="Filter projects by sector">
    <?php $secs = array_count_values(array_column(reex_projects(), 'sector'));
    echo '<button type="button" data-filter="all" aria-pressed="true">All (' . array_sum($secs) . ')</button>';
    foreach ($secs as $s => $n) echo '<button type="button" data-filter="' . esc_attr($s) . '" aria-pressed="false">' . esc_html($s) . ' (' . (int) $n . ')</button>'; ?>
  </div>
  <div class="reex-grid" style="max-width:1280px;margin:0 auto;padding:clamp(60px,10vw,90px) clamp(20px,5vw,60px);display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:28px;">
    <?php reex_projects_cards(false); ?>
  </div>
  <div class="reex-cta" style="background:#EA562F;padding:clamp(50px,8vw,70px) clamp(20px,5vw,60px);">
    <div style="max-width:1280px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;gap:40px;flex-wrap:wrap;">
      <h2 style="font-family:Poppins,Arial;font-weight:700;font-size:28px;line-height:1.1;letter-spacing:-0.8px;color:#fff;margin:0;min-height:1.1em;">Have a project like this in mind?<span style="display:inline-block;width:3px;height:0.9em;background:#fff;margin-left:3px;vertical-align:-0.1em;animation:chatBlink 0.9s step-start infinite;"></span></h2>
      <a role="link" tabindex="0" data-open-quote="1" style="background:#fff;color:#EA562F;font-family:Poppins,Arial;font-weight:600;font-size:15px;padding:16px 30px;border-radius:6px;white-space:nowrap;cursor:pointer;">Send photos for a quote</a>
    </div>
  </div>
</div>
