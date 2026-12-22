<?php
$p = reex_current_project();
get_header();
$lab = 'font-family:Poppins,Arial;font-weight:600;font-size:13px;letter-spacing:4px;text-transform:uppercase;color:#EA562F;margin-bottom:14px;';
$h2 = 'font-family:Poppins,Arial;font-weight:700;font-size:clamp(22px,3vw,30px);letter-spacing:-0.8px;margin:0 0 12px;color:#000;';
?>
<main id="main" role="main">
<div style="background:#000;padding:clamp(130px,18vw,170px) clamp(20px,5vw,60px) clamp(40px,6vw,64px);">
  <div style="max-width:1280px;margin:0 auto;">
    <a href="<?php echo esc_url(home_url('/projects/')); ?>" style="font-family:Poppins,Arial;font-weight:600;font-size:13px;color:#fff;border-bottom:2px solid #EA562F;padding-bottom:3px;">&larr; All projects</a>
    <div style="<?php echo $lab; ?>margin-top:28px;"><?php echo esc_html($p['category']); ?></div>
    <h1 style="font-family:Poppins,Arial;font-weight:700;font-size:clamp(32px,6vw,64px);line-height:1.02;letter-spacing:-2px;color:#fff;margin:0 0 16px;max-width:20ch;"><?php echo esc_html($p['title']); ?></h1>
    <p style="font-size:18px;line-height:1.6;color:#d0d0d0;margin:0;max-width:56ch;"><?php echo esc_html($p['summary']); ?></p>
  </div>
</div>
<div style="max-width:1280px;margin:0 auto;padding:clamp(32px,5vw,56px) clamp(20px,5vw,60px) 0;">
<?php if (!empty($p['hasCompare'])) : ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:14px;margin-bottom:14px;">
    <figure style="margin:0;position:relative;"><img src="<?php echo reex_img($p['before']); ?>" alt="Before: <?php echo esc_attr($p['title']); ?>" style="width:100%;display:block;border-radius:6px;"><figcaption style="position:absolute;left:12px;top:12px;background:#000;color:#fff;font-family:Poppins,Arial;font-weight:600;font-size:12px;letter-spacing:2px;padding:6px 12px;border-radius:2px;">BEFORE</figcaption></figure>
    <figure style="margin:0;position:relative;"><img src="<?php echo reex_img($p['after']); ?>" alt="After: <?php echo esc_attr($p['title']); ?>" style="width:100%;display:block;border-radius:6px;"><figcaption style="position:absolute;left:12px;top:12px;background:#EA562F;color:#fff;font-family:Poppins,Arial;font-weight:600;font-size:12px;letter-spacing:2px;padding:6px 12px;border-radius:2px;">AFTER</figcaption></figure>
  </div>
<?php endif; ?>
  <div style="display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch;">
  <?php foreach (array_unique($p['gallery']) as $img) : if (!empty($p['hasCompare']) && ($img === $p['after'] || $img === $p['before'])) continue; ?>
    <img src="<?php echo reex_img($img); ?>" alt="<?php echo esc_attr($p['title']); ?>" loading="lazy" style="flex:0 0 min(86vw,760px);width:min(86vw,760px);aspect-ratio:4/3;object-fit:cover;border-radius:6px;scroll-snap-align:start;">
  <?php endforeach; ?>
  </div>
</div>
<div style="max-width:1280px;margin:0 auto;padding:clamp(40px,6vw,72px) clamp(20px,5vw,60px);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:clamp(32px,5vw,64px);">
  <div>
    <div style="<?php echo $lab; ?>">The brief</div><h2 style="<?php echo $h2; ?>">The challenge</h2><p style="font-size:16px;line-height:1.7;color:#2b2b2b;margin:0 0 28px;"><?php echo esc_html($p['challenge']); ?></p>
    <h2 style="<?php echo $h2; ?>">What we did</h2><p style="font-size:16px;line-height:1.7;color:#2b2b2b;margin:0 0 28px;"><?php echo esc_html($p['approach']); ?></p>
    <h2 style="<?php echo $h2; ?>">The result</h2><p style="font-size:16px;line-height:1.7;color:#2b2b2b;margin:0;"><?php echo esc_html($p['result']); ?></p>
  </div>
  <div style="background:#F1F0EE;border-top:4px solid #EA562F;border-radius:4px;padding:clamp(24px,3.5vw,36px);align-self:start;">
    <div style="<?php echo $lab; ?>">At a glance</div>
    <p style="margin:0 0 6px;font-family:Poppins,Arial;font-weight:600;font-size:13px;">Sector</p><p style="margin:0 0 18px;font-size:15px;"><?php echo esc_html($p['sector']); ?></p>
    <?php if (!empty($p['duration'])) : ?><p style="margin:0 0 6px;font-family:Poppins,Arial;font-weight:600;font-size:13px;">Programme</p><p style="margin:0 0 18px;font-size:15px;"><?php echo esc_html($p['duration']); ?></p><?php endif; ?>
    <p style="margin:0 0 10px;font-family:Poppins,Arial;font-weight:600;font-size:13px;">Scope</p>
    <ul style="margin:0 0 24px;padding-left:18px;font-size:15px;line-height:1.7;"><?php foreach ((array)$p['scope'] as $s) echo '<li>' . esc_html($s) . '</li>'; ?></ul>
    <a data-open-quote="1" role="link" tabindex="0" style="display:inline-block;background:#EA562F;color:#fff;font-family:Poppins,Arial;font-weight:600;font-size:14px;letter-spacing:1.2px;text-transform:uppercase;padding:16px 28px;border-radius:2px;cursor:pointer;">Discuss a project like this</a>
  </div>
</div>
<?php $rel = array_values(array_filter(reex_projects(), function ($x) use ($p) { return $x['sector'] === $p['sector'] && $x['id'] !== $p['id']; })); $rel = array_slice($rel, 0, 3); if ($rel) : ?>
<div style="background:#F1F0EE;padding:clamp(48px,7vw,80px) clamp(20px,5vw,60px);"><div style="max-width:1280px;margin:0 auto;"><div style="<?php echo $lab; ?>">Related work</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:24px;"><?php foreach ($rel as $r) reex_project_card($r); ?></div></div></div>
<?php endif; ?>
</main>
<?php get_footer(); ?>
