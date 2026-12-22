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
  foreach ($r as $x) echo '<div><h3>' . esc_html($x[0]) . '</h3><p>' . esc_html($x[1]) . '</p></div>';
  echo '</div>'; if ($link) echo '<a class="reex-tlink" href="' . esc_url(home_url('/about/#reasons')) . '">See all eight reasons</a>'; echo '</div></section>';
}
function reex_home_proof() {
  echo '<section class="reex-proof" aria-label="REEX in numbers"><dl>';
  foreach ([['477', 'jobs completed since July 2024'], ['1 to 2 days', 'to wrap a lift car'], ['Nearly 9 in 10', 'jobs this year from returning customers'], ['1,000+', 'film finishes']] as $x) echo '<div><dt>' . esc_html($x[0]) . '</dt><dd>' . esc_html($x[1]) . '</dd></div>';
  echo '</dl></section>';
}
function reex_home_routes() {
  $c = [['I run a lift company', 'Your customer, your relationship. We just make you look good.', 'lift-companies', 'deltron-lift-1.jpg', 'Refurbished lift car with wood-effect and steel panels'], ['I run a hotel', 'Doors, corridors, lifts and bathrooms renewed around your guests.', 'hotels', 'whotels-doors-1.jpg', 'Hotel corridor doors after resurfacing'], ['I manage a building', 'Turn tired lifts and lobbies around without a full replacement.', 'property-managers', 'oxford-lift-1.jpg', 'Lift car interior in a managed building']];
  echo '<section class="reex-routes" aria-label="Choose your route"><div class="reex-routes-in">';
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
