<?php
/* Detailed page content rendered from data/detail.json (owner's content document). */
function reex_d($k = null) { static $d; if ($d === null) $d = json_decode(file_get_contents(get_theme_file_path('data/detail.json')), true); return $k ? ($d[$k] ?? []) : $d; }
function reex_firedoor() { return ['Can fire doors be resurfaced?', 'Often, yes, but we check first. A fire door is certified as a complete set. The film\'s fire rating covers how the film itself reacts to fire. It does not replace the door\'s own certificate. Before we start we ask for the door\'s certificate or data sheet, and for your fire door inspector or responsible person to approve the film. We keep labels, seals, hinges and gaps clear.']; }
function reex_linkmap() { return [
  'entrances' => ['entrances', 'Lift door resurfacing'], 'ceilings and lighting' => ['ceilings-lighting', 'Lift ceilings and lighting'], 'handrails and mirrors' => ['handrails-mirrors', 'Lift handrails and mirrors'],
  'flooring' => ['flooring', 'Lift and commercial flooring'], 'lift companies' => ['lift-companies', 'For lift companies'], 'resurface or replace' => ['resurface-or-replace', 'Resurface or replace guide'],
  'lift interiors' => ['lifts', 'Lift interior refurbishment'], 'property managers' => ['property-managers', 'For property managers'], 'stainless steel' => ['stainless', 'Stainless steel panels and trims'],
  'branding' => ['branding', 'Branded lifts and wayfinding'], 'repairs' => ['repairs', 'Lift interior repairs'], 'fabrications' => ['fabrications', 'Metal fabrications'], 'doors' => ['doors', 'Door and wall resurfacing'],
  'furniture' => ['furniture', 'Furniture resurfacing'], 'finishes' => ['finishes', 'Film and flooring finishes'], 'architects and specifiers' => ['specifiers', 'For architects and specifiers'], 'hotels' => ['hotels', 'Hotel refurbishment'],
  'wrapping' => ['wrapping', 'Architectural vinyl wrapping'], 'washrooms' => ['washrooms', 'Washroom refurbishment'], 'retail projects' => ['projects', 'Retail projects'], 'tiling' => ['tiling', 'Commercial tiling'],
  'offices' => ['sectors', 'Offices'], 'retail' => ['sectors', 'Retail'], 'student housing and build-to-rent' => ['sectors', 'Student housing and build-to-rent'], 'carpentry' => ['carpentry', 'Carpentry and joinery'],
  'decorating' => ['decorating', 'Commercial decorating'], 'kitchens' => ['kitchens', 'Kitchen resurfacing'], 'spraying' => ['spraying', 'Spraying and powder coating'], 'modernisation' => ['modernisation', 'Lift modernisation'],
  'partner programme' => ['partners', 'Partner programme'], 'contact' => ['contact', 'Contact the team'],
]; }
function reex_table($key) {
  $t = reex_d('tables')[$key] ?? null; if (!$t) return;
  echo '<div class="reex-tbl-wrap"><table class="reex-tbl"><thead><tr>';
  foreach ($t['head'] as $h) echo $h === '' ? '<td></td>' : '<th scope="col">' . esc_html($h) . '</th>';
  echo '</tr></thead><tbody>';
  foreach ($t['rows'] as $r) { echo '<tr>'; foreach ($r as $i => $c) echo $i === 0 ? '<th scope="row">' . esc_html($c) . '</th>' : '<td data-h="' . esc_attr($t['head'][$i]) . '">' . esc_html($c) . '</td>'; echo '</tr>'; }
  echo '</tbody></table></div>';
}
function reex_items($items, $slug) {
  foreach ($items as $it) {
    if (isset($it['p'])) { $p = esc_html($it['p']); $p = preg_replace('/^(Works on|Not right for|What we need to quote|What we do for you|Good for):/', '<strong>$1:</strong>', $p); echo '<p>' . $p . '</p>'; }
    elseif (isset($it['label'])) echo '<p class="reex-dt-label">' . esc_html($it['label']) . '</p>';
    elseif (isset($it['ul'])) { echo '<ul>'; foreach ($it['ul'] as $li) echo '<li>' . esc_html($li) . '</li>'; echo '</ul>'; }
    elseif (isset($it['ol'])) { echo '<ol>'; foreach ($it['ol'] as $li) echo '<li>' . esc_html($li) . '</li>'; echo '</ol>'; }
    elseif (isset($it['table'])) reex_table($it['table']);
    elseif (($it['special'] ?? '') === 'marine') echo '<p>We source films with the marine fire approvals your vessel needs, and confirm the paperwork for the exact product before you order.</p>';
    elseif (($it['special'] ?? '') === 'firedoor') { $f = reex_firedoor(); echo '<p><strong>' . esc_html($f[0]) . '</strong> ' . esc_html($f[1]) . '</p>'; }
    elseif (($it['special'] ?? '') === 'londonprojects') {
      echo '<div class="reex-lp">';
      $want = ['london-bridge-mirrors', 'fulham-broadway-target', 'o2-chequerplate', 'whotels-door-wrapping'];
      foreach (reex_projects() as $pr) if (in_array($pr['id'], $want, true)) echo '<a href="' . esc_url(home_url('/projects/' . $pr['id'] . '/')) . '"><span class="reex-shot" style="--shot:url(\'' . esc_url(get_theme_file_uri($pr['image'])) . '\')"><img src="' . esc_url(get_theme_file_uri($pr['image'])) . '" alt="' . esc_attr($pr['title']) . '" loading="lazy" decoding="async"></span><strong>' . esc_html($pr['title']) . '</strong><em>' . esc_html($pr['summary']) . '</em></a>';
      echo '</div>';
    }
  }
}
function reex_detail($slug, $with_intro_p = false) {
  $p = reex_d('pages')[$slug] ?? null; if (!$p) return;
  $secs = $p['secs']; $first = array_shift($secs); $lead = $first['items'];
  if (!$with_intro_p && $lead && isset($lead[0]['p'])) array_shift($lead);
  echo '<section class="reex-dt" aria-label="In detail"><div class="reex-dt-in">';
  if (count($secs) > 2) { echo '<nav class="reex-dt-nav" aria-label="On this page"><p>On this page</p><ul>'; foreach ($secs as $i => $s) echo '<li><a href="#' . esc_attr($slug . '-s' . ($i + 1)) . '">' . esc_html($s['h']) . '</a></li>'; if (!empty($p['faq']) || !empty($p['oldfaq'])) echo '<li><a href="#' . esc_attr($slug) . '-faq">Questions and answers</a></li>'; echo '</ul></nav>'; }
  echo '<div class="reex-dt-body">';
  if ($lead) { echo '<div class="reex-dt-lead">'; reex_items($lead, $slug); echo '</div>'; }
  foreach ($secs as $i => $s) { echo '<div class="reex-dt-sec" id="' . esc_attr($slug . '-s' . ($i + 1)) . '"><h2>' . esc_html($s['h']) . '</h2>'; reex_items($s['items'], $slug); echo '</div>'; }
  echo '</div></div></section>';
}
function reex_faq($slug, $heading = 'Questions and answers') {
  reex_more_work($slug);
  $p = reex_d('pages')[$slug] ?? null; if (!$p) return;
  $qa = array_merge($p['faq'], $p['oldfaq'] ?? []); if (!$qa) return;
  echo '<section class="reex-qa" id="' . esc_attr($slug) . '-faq"><div class="reex-qa-in"><h2>' . esc_html($heading) . '</h2><div>';
  $ld = [];
  foreach ($qa as $x) { echo '<details><summary>' . esc_html($x[0]) . '</summary><p>' . esc_html($x[1]) . '</p></details>'; $ld[] = ['@type' => 'Question', 'name' => $x[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $x[1]]]; }
  echo '</div></div></section><script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld]) . '</script>';
}
function reex_related($slug) {
  $p = reex_d('pages')[$slug] ?? null; if (!$p || empty($p['links'])) return; $m = reex_linkmap();
  echo '<nav class="reex-rel" aria-label="Related pages"><div class="reex-rel-in"><p>Related</p><ul>';
  foreach (array_map('trim', explode(',', $p['links'])) as $l) if (isset($m[$l])) echo '<li><a href="' . esc_url(home_url('/' . $m[$l][0] . '/')) . '">' . esc_html($m[$l][1]) . '</a></li>';
  echo '</ul></div></nav>';
}
function reex_cta($h = 'Tell us about it. We will tell you straight.', $t = 'Send photos, call or email. We will say what we can do, what it will cost and how long it will take. If resurfacing is the wrong answer, we will say so.') {
  echo '<section class="reex-end"><div class="reex-end-in"><div><h2>' . esc_html($h) . '</h2><p>' . esc_html($t) . '</p></div><div class="reex-end-btns"><a class="reex-btn" href="' . esc_url(home_url('/contact/')) . '" data-open-quote="1">Get a quote</a><a class="reex-btn reex-btn-q" href="tel:02033717685">Call 020 3371 7685</a></div><p class="reex-ways">Prefer to talk? Call <a href="tel:02033717685">020 3371 7685</a>, email <a href="mailto:hello@reexgroup.com">hello@reexgroup.com</a> or message us on <a href="https://wa.me/447777187561" target="_blank" rel="noopener">WhatsApp</a>.</p></div></section>';
}
function reex_head($crumb, $h1, $intro, $btn = 'Get a quote') {
  echo '<div class="reex-phero reex-nh"><div class="reex-nh-in"><nav class="reex-crumb" aria-label="Breadcrumb"><a href="' . esc_url(home_url('/')) . '">Home</a><span aria-hidden="true">/</span><span>' . esc_html($crumb) . '</span></nav><h1>' . esc_html($h1) . '</h1><p>' . esc_html($intro) . '</p><div class="reex-end-btns"><a class="reex-btn" href="' . esc_url(home_url('/contact/')) . '" data-open-quote="1">' . esc_html($btn) . '</a><a class="reex-btn reex-btn-q" href="tel:02033717685">Call 020 3371 7685</a></div></div></div>';
}
function reex_page($slug, $btn = 'Get a quote') {
  $p = reex_d('pages')[$slug] ?? null; if (!$p) return;
  $intro = $p['secs'][0]['items'][0]['p'] ?? '';
  echo '<div role="main">'; reex_head($p['name'], $p['h1'], $intro, $btn); reex_detail($slug); reex_faq($slug); reex_related($slug); reex_cta(); echo '</div>';
}

/* Extra photos of finished work on the matching service page (photos from the REEX Flickr albums) */
function reex_more_work($slug) {
  static $done = []; if (isset($done[$slug])) return; $done[$slug] = 1;
  $f = get_theme_file_path('data/morework.json'); if (!is_readable($f)) return;
  $m = json_decode(file_get_contents($f), true); if (empty($m[$slug])) return;
  $up = wp_get_upload_dir(); $out = '';
  foreach ($m[$slug] as $x) { if (!file_exists($up['basedir'] . '/reex-flickr/' . $x[0] . '.jpg')) continue; $webp = file_exists($up['basedir'] . '/reex-flickr/' . $x[0] . '.webp') ? '<source type="image/webp" srcset="' . esc_url($up['baseurl'] . '/reex-flickr/' . $x[0] . '.webp') . '">' : '';
    $out .= '<figure><picture>' . $webp . '<img src="' . esc_url($up['baseurl'] . '/reex-flickr/' . $x[0] . '.jpg') . '" alt="' . esc_attr($x[1]) . '" loading="lazy" decoding="async"></picture></figure>'; }
  if ($out) echo '<section class="reex-mw"><div class="reex-mw-in"><h2>More of our work</h2><div class="reex-mw-grid">' . $out . '</div></div></section>';
}
