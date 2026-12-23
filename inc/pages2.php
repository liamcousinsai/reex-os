<?php
function reex_checklist() {
  $i = ['Site contact and phone number confirmed', 'Access hours, parking and loading agreed', 'Lift engineer booked for isolation and return to service', 'Lift emptied and drapes removed', 'Somewhere safe to keep materials, or a plan to bring them each day', 'Power available for hand tools', 'Site induction, permits and photo ID arranged', 'Asbestos information available where needed', 'Residents, guests or staff told what is happening', 'Finish code approved from a sample'];
  echo '<section class="reex-dt reex-check" id="before-we-arrive"><div class="reex-dt-in"><div class="reex-dt-body"><h2>Checklist: before we arrive</h2><ul class="reex-ticks">';
  foreach ($i as $x) echo '<li>' . esc_html($x) . '</li>';
  echo '</ul><button type="button" class="reex-btn reex-btn-q reex-print" data-print="1">Print this checklist</button></div></div></section>';
}
function reex_lift_method() {
  $survey = ['Width, depth and height, checked in more than one place', 'Door opening, returns and header', 'Position of buttons, indicators, handrail and mirror', 'Condition of every panel, edge and fixing', 'Floor build-up and threshold', 'Ceiling hatch, lights and ventilation', 'Number of landings and whether frames match', 'Access route from the street to the lift'];
  $steps = ['The lift company\'s engineer isolates the lift', 'Barriers and signs go up at open landings', 'Surfaces are degreased, cleaned, filled and smoothed', 'Primer is used on edges and returns where needed', 'Film is applied and kept clear of tracks, sills, locks and safety edges', 'Edges are heated, trimmed and checked', 'The engineer checks the doors and returns the lift to service'];
  echo '<section class="reex-qa"><div class="reex-qa-in"><h2>How the work is done</h2><div><details><summary>How we wrap a lift safely</summary><ol>';
  foreach ($steps as $x) echo '<li>' . esc_html($x) . '</li>';
  echo '</ol></details><details><summary>What we record at a lift survey</summary><ul>';
  foreach ($survey as $x) echo '<li>' . esc_html($x) . '</li>';
  echo '</ul></details></div></div></section>';
}
function reex_faq_page() {
  $cats = reex_d('faq'); $ld = [];
  $gl = ['Lift car or cabin' => 'The part of the lift people stand in.', 'Landing' => 'The floor area outside the lift doors on each level.', 'Architrave' => 'The frame around a lift entrance or doorway.', 'COP' => 'Car operating panel. The button panel inside the lift.', 'Reline' => 'Covering or replacing the wall linings inside a lift car with new solid panels.', 'RAMS' => 'Risk assessment and method statement. The safety paperwork sent before work starts.', 'Isolation' => 'The lift engineer making the lift safe to work in.', 'Return to service' => 'The lift engineer checking the lift and putting it back into use.', 'Bump rail' => 'A rail fixed to the wall to take knocks from trolleys and cases.', 'Threshold' => 'The strip at the floor where the lift car meets the landing.'];
  echo '<div role="main">';
  echo '<div class="reex-phero reex-nh"><div class="reex-nh-in"><nav class="reex-crumb" aria-label="Breadcrumb"><a href="' . esc_url(home_url('/')) . '">Home</a><span aria-hidden="true">/</span><span>FAQs</span></nav><h1>Questions, answered.</h1><p>Everything clients and partners ask us most, in one place. Cannot find what you need? Call 020 3371 7685 or email hello@reexgroup.com.</p>';
  echo '<label class="reex-fq-search"><span>Search the questions</span><input type="search" id="reex-fq-q" placeholder="For example: fire, cost, night work" autocomplete="off"></label><div class="reex-fq-tabs" role="group" aria-label="Topics">';
  foreach ($cats as $i => $c) echo '<a href="#fq-' . $i . '">' . esc_html($c['cat']) . '</a>';
  echo '</div><p class="reex-fq-none" hidden>No questions match. Try another word, or call us.</p></div></div>';
  foreach ($cats as $i => $c) {
    echo '<section class="reex-qa reex-fq" id="fq-' . $i . '"><div class="reex-qa-in"><h2>' . esc_html($c['cat']) . '</h2><div>';
    foreach ($c['qa'] as $x) { if ($x[0] === 'What happens at handover?') continue; echo '<details><summary>' . esc_html($x[0]) . '</summary><p>' . esc_html($x[1]) . '</p></details>'; $ld[] = ['@type' => 'Question', 'name' => $x[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $x[1]]]; }
    echo '</div></div></section>';
  }
  echo '<section class="reex-dt" id="glossary"><div class="reex-dt-in"><div class="reex-dt-body"><h2>Words you may hear us use</h2><dl class="reex-gloss">';
  foreach ($gl as $k => $v) echo '<dt>' . esc_html($k) . '</dt><dd>' . esc_html($v) . '</dd>';
  echo '</dl></div></div></section>';
  reex_checklist(); reex_cta();
  echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld]) . '</script></div>';
}
function reex_sectors_page() {
  $S = reex_d('sectors');
  $img = reex_sector_imgs();
  $id = function ($n) { return sanitize_title($n); };
  echo '<div role="main"><div class="reex-phero reex-nh"><div class="reex-nh-in"><nav class="reex-crumb" aria-label="Breadcrumb"><a href="' . esc_url(home_url('/')) . '">Home</a><span aria-hidden="true">/</span><span>Sectors</span></nav><h1>Every building has a different bad day. We plan around yours.</h1><p>Hotels, offices, shops, homes and lifts are all used differently. Pick your kind of building to see what we are asked for most and how we plan the work.</p><div class="reex-fq-tabs" role="group" aria-label="Sectors">';
  foreach ($S as $s) echo '<a href="#' . esc_attr($id($s['name'])) . '">' . esc_html($s['name']) . '</a>';
  echo '</div></div></div>';
  foreach ($S as $s) {
    $m = $img[$s['name']] ?? ['', '', ''];
    echo '<section class="reex-sector' . ($m[0] ? '' : ' reex-sector-noimg') . '" id="' . esc_attr($id($s['name'])) . '"><div class="reex-sector-in">';
    if ($m[0]) { $lk = home_url('/' . ($m[2] ? $m[2] . '/' : 'contact/')); echo '<a class="reex-shot" href="' . esc_url($lk) . '" style="--shot:url(\'' . esc_url(get_theme_file_uri('assets/' . $m[0])) . '\')"><img src="' . esc_url(get_theme_file_uri('assets/' . $m[0])) . '" alt="' . esc_attr($m[1]) . '" loading="lazy" decoding="async"></a>'; }
    echo '<div><h2>' . esc_html($s['name']) . '</h2><p>' . esc_html($s['p']) . '</p><details class="reex-sd"><summary>What we do and plan for here</summary><dl><dt>Most asked for</dt><dd>' . esc_html(ucfirst($s['asked'])) . '</dd><dt>We plan for</dt><dd>' . esc_html(ucfirst($s['plan'])) . '</dd><dt>Useful first step</dt><dd>' . esc_html(ucfirst($s['first'])) . '</dd></dl></details><script>if(matchMedia("(min-width:761px)").matches)document.currentScript.previousElementSibling.open=true</script><div class="reex-end-btns"><a class="reex-btn" href="' . esc_url(home_url('/contact/')) . '" data-open-quote="1">Get a quote</a>';
    if ($m[2]) echo '<a class="reex-tlink" href="' . esc_url(home_url('/' . $m[2] . '/')) . '">More for ' . esc_html(lcfirst($s['name'])) . '</a>';
    echo '</div></div></div></section>';
  }
  echo '<nav class="reex-rel" aria-label="Related pages"><div class="reex-rel-in"><p>Related</p><ul><li><a href="' . esc_url(home_url('/who-we-work-with/')) . '">Who we work with</a></li><li><a href="' . esc_url(home_url('/projects/')) . '">Projects</a></li><li><a href="' . esc_url(home_url('/services/')) . '">All services</a></li></ul></div></nav>';
  reex_cta(); echo '</div>';
}

function reex_sector_sections() {
  $S = reex_d('sectors'); $id = function ($n) { return 'sector-' . sanitize_title($n); };
  $img = reex_sector_imgs();
  echo '<section class="reex-secpick"><div class="reex-secpick-in"><div class="reex-secpick-head"><h2>Find your sector</h2><p>Pick your kind of building to see what we are asked for most and how we plan the work.</p></div><nav class="reex-secgrid" aria-label="Sectors">';
  foreach ($S as $s) echo '<a href="#' . esc_attr($id($s['name'])) . '"><span>' . esc_html($s['name']) . '</span><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M6 13l6 6 6-6"/></svg></a>';
  echo '</nav></div></section>';
  foreach ($S as $s) {
    $m = $img[$s['name']] ?? ['', '', ''];
    echo '<section class="reex-sector' . ($m[0] ? '' : ' reex-sector-noimg') . '" id="' . esc_attr($id($s['name'])) . '"><div class="reex-sector-in">';
    if ($m[0]) { $lk = home_url('/' . ($m[2] ? $m[2] . '/' : 'contact/')); echo '<a class="reex-shot" href="' . esc_url($lk) . '" style="--shot:url(\'' . esc_url(get_theme_file_uri('assets/' . $m[0])) . '\')"><img src="' . esc_url(get_theme_file_uri('assets/' . $m[0])) . '" alt="' . esc_attr($m[1]) . '" loading="lazy" decoding="async"></a>'; }
    echo '<div><h2>' . esc_html($s['name']) . '</h2><p>' . esc_html($s['p']) . '</p><details class="reex-sd"><summary>What we do and plan for here</summary><dl><dt>Most asked for</dt><dd>' . esc_html(ucfirst($s['asked'])) . '</dd><dt>We plan for</dt><dd>' . esc_html(ucfirst($s['plan'])) . '</dd><dt>Useful first step</dt><dd>' . esc_html(ucfirst($s['first'])) . '</dd></dl></details><script>if(matchMedia("(min-width:761px)").matches)document.currentScript.previousElementSibling.open=true</script><div class="reex-end-btns"><a class="reex-btn" href="' . esc_url(home_url('/contact/')) . '" data-open-quote="1">Get a quote</a>';
    if ($m[2]) echo '<a class="reex-tlink" href="' . esc_url(home_url('/' . $m[2] . '/')) . '">More for ' . esc_html(lcfirst($s['name'])) . '</a>';
    echo '</div></div></div></section>';
  }
}
function reex_sector_imgs() { return ['Hotels' => ['whotels-doors-1.jpg', 'Hotel corridor doors after resurfacing', 'hotels'], 'Offices' => ['reception-1.jpg', 'Office reception desk wrapped in marble-effect film', ''], 'Retail and shopping centres' => ['dunelm-reline-1.jpg', 'Relined lift car in a retail store', ''], 'Residential blocks' => ['oxford-lift-1.jpg', 'Residential lift car with wood-effect walls', 'property-managers'], 'Student housing and build-to-rent' => ['liftwrap-1.jpg', 'Lift car wrapped in architectural film', 'kitchens'], 'Lift companies' => ['deltron-lift-1.jpg', 'Lift car refurbished for a lift company', 'lift-companies'], 'Main and fit-out contractors' => ['conf-1.jpg', 'Wrapped walls and columns in a conference venue', ''], 'Leisure and venues' => ['puttshack-escalator.jpg', 'Wrapped escalator surround in a leisure venue', ''], 'Healthcare' => ['wash-cubicles.jpg', 'Washroom cubicles with easy-clean panels', 'washrooms'], 'Education' => ['sheridan-door-1.jpg', 'Resurfaced grey door with metal-effect frame', 'doors'], 'Transport' => ['lift-mod-1.jpg', 'Refurbished lift car interior', 'lifts'], 'Restaurants and bars' => ['', '', 'furniture'], 'Marine' => ['', '', 'marine']]; }
