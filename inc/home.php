<?php
function reex_reasons() { return [
  ['We work around your building', 'Nights, weekends, floor by floor. Your lift, lobby or corridor stays in use as much as possible.', 'Out of hours and phased'],
  ['Days, not weeks', 'A lift car is wrapped in 1 to 2 days. Landing entrances take hours. Most doors take under an hour.', 'Fast on site'],
  ['It costs less', 'Resurfacing typically costs 50 to 70% less than replacing, because we keep what is sound.', '50 to 70% less, typically'],
  ['Every trade, one team', 'Film, flooring, ceilings, mirrors, handrails, joinery and decorating. One contact and one invoice.', 'One team, one contact'],
  ['One clear price', 'Send photos and sizes. We usually quote within 24 hours and say exactly what is included. Labour and materials can be split if you need it.', 'Quotes usually in 24 hours'],
  ['Paperwork before we arrive', 'RAMS, insurance and operative names go to you at least 48 hours before the start.', 'RAMS 48 hours ahead'],
  ['Direct film supply', 'Our sister company supplies Samsung Interior Film, so samples, stock and technical data come quickly.', 'Direct film supply'],
  ['We put things right', 'If something slips you hear it from us first. Workmanship faults within 12 months are fixed free.', '12-month workmanship warranty'],
]; }
function reex_reasons_block($only = null, $heading = 'Why clients come back', $link = true) {
  $r = reex_reasons(); if ($only) $r = array_values(array_filter($r, function ($x) use ($only) { return in_array($x[0], $only, true); }));
  echo '<section class="reex-why" id="reasons"><div class="reex-why-in"><h2>' . esc_html($heading) . '</h2><div class="reex-why-grid">';
  $ic = ['Days, not weeks' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.500V12l3 2"/>', 'Every trade, one team' => '<circle cx="8" cy="9" r="3"/><circle cx="16.500" cy="9.500" r="2.500"/><path d="M2.500 19c0-3 2.400-5 5.500-5s5.500 2 5.500 5"/><path d="M15 14.200c3.200-.3 6 1.500 6 4.800"/>', 'Paperwork before we arrive' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.500h6M8.500 10.500h7M8.500 14h7M8.500 17.500h4"/>', 'We put things right' => '<path d="M12 3l7.500 3v5.500c0 4.500-3 8-7.500 9.500-4.500-1.500-7.500-5-7.500-9.500V6z"/><path d="M8.500 12l2.500 2.500 4.500-5"/>'];
  foreach ($r as $x) echo '<div>' . (isset($ic[$x[0]]) ? '<span class="reex-ic" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $ic[$x[0]] . '</svg></span>' : '') . '<h3>' . esc_html($x[0]) . '</h3><p>' . esc_html($x[1]) . '</p></div>';
  echo '</div>'; if ($link) echo '<a class="reex-tlink" href="' . esc_url(home_url('/about/#reasons')) . '">See all eight reasons</a>'; echo '</div></section>';
}
function reex_home_proof() {
  echo '<section class="reex-proof reex-proof2" aria-label="REEX in numbers"><dl>';
  foreach ([['477', 'jobs completed since July 2024', ''], ['1 to 2', 'days to wrap a lift car', ''], ['9 in 10', 'jobs this year from returning customers', 'Nearly'], ['1,000+', 'film finishes to choose from', '']] as $x) echo '<div><dt>' . ($x[2] ? '<small>' . esc_html($x[2]) . '</small>' : '') . esc_html($x[0]) . '</dt><dd>' . esc_html($x[1]) . '</dd></div>';
  echo '</dl></section>';
}
function reex_home_routes() {
  $c = [['I run a lift company', 'Your customer, your relationship. We just make you look good.', 'lift-companies', 'murray-lift-bronze-2.jpg', 'Refurbished lift car with bronze-effect walls, handrail and new lighting'], ['I run a hotel', 'Doors, corridors, lifts and bathrooms renewed around your guests.', 'hotels', 'whotels-doors-4.jpg', 'Hotel guest room door after resurfacing'], ['I manage a building', 'Turn tired lifts and lobbies around without a full replacement.', 'property-managers', 'faithdean-barrier-3.jpg', 'Office lobby with wrapped security barriers']];
  echo '<section class="reex-routes" aria-label="Choose your route"><h2 class="reex-routes-h">' . reex_re(' you.') . '</h2><div class="reex-routes-in">';
  foreach ($c as $x) echo '<a href="' . esc_url(home_url('/' . $x[2] . '/')) . '"><img src="' . esc_url(get_theme_file_uri('assets/' . $x[3])) . '" alt="' . esc_attr($x[4]) . '" loading="lazy" decoding="async"><span><strong>' . esc_html($x[0]) . '</strong><em>' . esc_html($x[1]) . '</em></span></a>';
  echo '</div></section>';
}
function reex_home_groups() {
  $g = ['Lifts' => ['lifts' => 'Interiors', 'entrances' => 'Entrances', 'ceilings-lighting' => 'Ceilings and lighting', 'handrails-mirrors' => 'Handrails and mirrors', 'repairs' => 'Repairs', 'modernisation' => 'Modernisation'],
    'Surfaces' => ['wrapping' => 'Film wrapping', 'doors' => 'Doors and walls', 'furniture' => 'Furniture', 'kitchens' => 'Kitchens', 'branding' => 'Branding'],
    'Rooms' => ['hotels' => 'Hotels', 'washrooms' => 'Washrooms', 'flooring' => 'Flooring', 'tiling' => 'Tiling', 'decorating' => 'Decorating', 'carpentry' => 'Carpentry'],
    'Metalwork' => ['stainless' => 'Stainless steel', 'fabrications' => 'Fabrications', 'spraying' => 'Spraying and powder coating'],
    'Specialist' => ['marine' => 'Marine and cruise']];
  echo '<div class="reex-groups">';
  foreach ($g as $name => $links) { echo '<details open><summary>' . esc_html($name) . '</summary><ul>'; foreach ($links as $s => $l) echo '<li><a href="' . esc_url(home_url('/' . $s . '/')) . '">' . esc_html($l) . '</a></li>'; echo '</ul></details>'; }
  echo '</div>';
}
function reex_promise() {
  $p = ['You will know the price before we start. If something changes, we agree it with you first.', 'You will know who is coming and when.', 'We protect the area, clean up every shift and take our waste away.', 'We tell you early if something goes wrong, and we fix our own mistakes free.'];
  echo '<section class="reex-dt"><div class="reex-dt-in"><div class="reex-dt-body"><h2>Our promise</h2><ul class="reex-ticks">'; foreach ($p as $x) echo '<li>' . esc_html($x) . '</li>'; echo '</ul></div></div></section>';
}
function reex_approach_steps() {
  $s = ['Send photos, sizes and the address', 'We quote, usually within 24 hours, or arrange a survey', 'You choose a finish from real samples', 'You confirm the order and finish code in writing', 'We order materials and agree dates', 'You receive RAMS, insurance and names at least 48 hours ahead', 'We do the work and send photos', 'You check it with us and receive the handover pack'];
  echo '<section class="reex-why"><div class="reex-why-in"><h2>How a job works, in eight steps</h2><ol class="reex-steps">'; foreach ($s as $x) echo '<li>' . esc_html($x) . '</li>'; echo '</ol></div></section>';
}
function reex_re($rest) { return '<span class="reex-re">RE:</span>' . esc_html($rest); }
function reex_home_tool() { ?>
<section class="reex-tool" id="wrap-reline-replace"><div class="reex-tool-in">
  <div class="reex-tool-head"><h2>Wrap it, reline it or <span class="reex-re">RE:</span>place it?</h2><p>Three questions. If wrapping is the wrong answer, we will say so.</p><a class="reex-tlink" href="<?php echo esc_url(home_url('/resurface-or-replace/')); ?>">Read the full guide</a></div>
  <div><form id="reex-tool" onsubmit="return false">
    <fieldset><legend>Press the wall. Is it solid?</legend><div><label><input type="radio" name="a" value="y"><span>Solid</span></label><label><input type="radio" name="a" value="n"><span>It moves</span></label></div></fieldset>
    <fieldset><legend>What is the damage?</legend><div><label><input type="radio" name="b" value="s"><span>Scratches and scuffs</span></label><label><input type="radio" name="b" value="d"><span>Deep dents</span></label><label><input type="radio" name="b" value="w"><span>Damp or rust</span></label></div></fieldset>
    <fieldset><legend>Has your lift company said it is unsafe or must be changed?</legend><div><label><input type="radio" name="c" value="n"><span>No</span></label><label><input type="radio" name="c" value="y"><span>Yes</span></label></div></fieldset>
  </form>
  <div class="reex-tool-res" id="reex-tool-res" role="status"><strong>Go on, then.</strong><p>Answer all three and we will tell you where we would start.</p></div></div>
</div></section>
<?php }
function reex_home_thread() {
  $m = [['You', 'My lift looks awful.', 'Six photos attached. Yes, including the ceiling.', 0], ['REEX', 'My lift looks awful.', 'We have seen worse. Here is one clear price and what is included. Samples can follow in the post.', 1], ['You', 'RE: My lift looks awful.', 'The oak. Can you do it without shutting the building?', 1], ['REEX', 'RE: RE: My lift looks great.', 'Risk assessments and names reach you 48 hours before we do. Then the work, a clean-up and a 12-month workmanship warranty.', 1]];
  echo '<section class="reex-thread" id="how-it-goes"><div class="reex-thread-in"><h2>' . reex_re(' how it goes.') . '</h2>';
  foreach ($m as $x) echo '<div class="reex-mail' . ($x[0] === 'REEX' ? ' reex-mail-us' : '') . '"><span>' . esc_html($x[0]) . '</span><strong>' . ($x[3] ? '<span class="reex-re">RE:</span> ' : '') . esc_html($x[1]) . '</strong><p>' . esc_html($x[2]) . '</p></div>';
  echo '<div class="reex-end-btns"><a class="reex-btn" href="' . esc_url(home_url('/contact/')) . '" data-open-quote="1">Get a quote</a><a class="reex-tlink" href="' . esc_url(home_url('/approach/')) . '">How a job works, step by step</a></div></div></section>';
}
