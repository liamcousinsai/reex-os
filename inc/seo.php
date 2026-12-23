<?php
/* Search and AI-search helpers: richer organisation data, Service data on service pages, and a plain-text site guide at /llms.txt */
function reex_org_ld() {
  return ['@type' => 'GeneralContractor', '@id' => home_url('/#organisation'), 'name' => 'REEX Group', 'legalName' => 'REEX Group Limited', 'url' => home_url('/'),
    'logo' => get_theme_file_uri('assets/reex-mark-black.png'), 'foundingDate' => '2024', 'telephone' => '+44 20 3371 7685', 'email' => 'hello@reexgroup.com',
    'description' => 'Lift interior refurbishment, architectural film wrapping and commercial interior refurbishment, carried out on site across London, the South East and the UK.',
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Unit 7a Victoria Business Park, Short Street', 'addressLocality' => 'Southend-on-Sea', 'addressRegion' => 'Essex', 'postalCode' => 'SS2 5BY', 'addressCountry' => 'GB'],
    'areaServed' => [['@type' => 'City', 'name' => 'London'], ['@type' => 'AdministrativeArea', 'name' => 'South East England'], ['@type' => 'Country', 'name' => 'United Kingdom']],
    'sameAs' => ['https://uk.linkedin.com/company/reexgroup', 'https://www.instagram.com/reexgroup/', 'https://x.com/reexgroup', 'https://www.youtube.com/@reexgroup', 'https://www.tiktok.com/@reexgroup'],
    'knowsAbout' => ['Lift interior refurbishment', 'Lift entrance and door resurfacing', 'Architectural film wrapping', 'Hotel door resurfacing', 'Commercial washroom refurbishment', 'Lift flooring']];
}
function reex_service_slugs() { return ['lifts', 'entrances', 'modernisation', 'repairs', 'wrapping', 'doors', 'flooring', 'washrooms', 'kitchens', 'furniture', 'decorating', 'tiling', 'carpentry', 'fabrications', 'stainless', 'spraying', 'branding', 'hotels', 'marine', 'handrails-mirrors', 'ceilings-lighting']; }
add_action('wp_head', function () {
  $k = reex_page_key(); $m = reex_data('meta');
  if ($k && in_array($k, reex_service_slugs(), true) && isset($m[$k])) {
    $name = trim(explode('|', $m[$k][0])[0]);
    $ld = ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $name, 'serviceType' => $name, 'description' => $m[$k][1], 'url' => get_permalink(), 'provider' => reex_org_ld(), 'areaServed' => ['@type' => 'Country', 'name' => 'United Kingdom']];
    echo '<script type="application/ld+json">' . wp_json_encode($ld) . '</script>' . "\n";
  }
}, 2);
add_action('init', function () {
  $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
  if ($path !== 'llms.txt') return;
  $m = reex_data('meta'); $line = function ($s) use ($m) { if (!isset($m[$s])) return ''; return '- [' . trim(explode('|', $m[$s][0])[0]) . '](' . home_url($s === 'home' ? '/' : '/' . $s . '/') . '): ' . $m[$s][1] . "\n"; };
  $o = "# REEX Group\n\n> REEX Group Limited renews lift interiors, hotel doors and commercial interiors on site, using architectural film, new linings, flooring and metalwork. Based in Southend-on-Sea, Essex. Works across London, the South East and the UK. Phone 020 3371 7685. Email hello@reexgroup.com.\n\n";
  $o .= "Key facts: a lift car wrap usually takes 1 to 2 days on site. A fuller cabin refurbishment usually takes 2 to 5 days. Most doors are resurfaced on site in under an hour. Quotes are usually returned within 24 hours from photos. Resurfacing typically costs 50 to 70% less than replacement. 12-month workmanship warranty on everything installed. 10-year manufacturer warranty on qualifying architectural film.\n\n";
  $o .= "## Lift services\n"; foreach (['lifts', 'entrances', 'ceilings-lighting', 'handrails-mirrors', 'repairs', 'modernisation'] as $s) $o .= $line($s);
  $o .= "\n## Surfaces and rooms\n"; foreach (['wrapping', 'doors', 'furniture', 'kitchens', 'branding', 'hotels', 'washrooms', 'flooring', 'tiling', 'decorating', 'carpentry'] as $s) $o .= $line($s);
  $o .= "\n## Metalwork and specialist\n"; foreach (['stainless', 'fabrications', 'spraying', 'marine'] as $s) $o .= $line($s);
  $o .= "\n## Who it is for\n"; foreach (['lift-companies', 'property-managers', 'sectors', 'who-we-work-with', 'london'] as $s) $o .= $line($s);
  $o .= "\n## Guides and answers\n"; foreach (['resurface-or-replace', 'faq', 'approach', 'warranty', 'technical', 'finishes'] as $s) $o .= $line($s);
  $o .= "\n## Company\n"; foreach (['about', 'projects', 'contact'] as $s) $o .= $line($s);
  $posts = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 20]);
  if ($posts) { $o .= "\n## Articles\n"; foreach ($posts as $p) $o .= '- [' . get_the_title($p) . '](' . get_permalink($p) . '): ' . wp_trim_words(wp_strip_all_tags($p->post_content), 24, '.') . "\n"; }
  $o .= "\n## Recent projects\n"; foreach (array_slice(reex_projects(), 0, 12) as $p) $o .= '- [' . $p['title'] . '](' . home_url('/projects/' . $p['id'] . '/') . '): ' . rtrim($p['summary'], '. ') . ".\n";
  status_header(200); header('Content-Type: text/plain; charset=utf-8'); header('X-Robots-Tag: noindex'); echo $o; exit;
}, -1000);

/* Old sitemap addresses (the previous site used Yoast) point to the current sitemap */
add_action('init', function () {
  $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
  if (in_array($path, ['sitemap_index.xml', 'sitemap.xml', 'post-sitemap.xml', 'page-sitemap.xml'], true)) { wp_safe_redirect(home_url('/wp-sitemap.xml'), 301); exit; }
}, -999);
/* robots.txt: say plainly that search and AI crawlers are welcome, and point to the site guide */
add_filter('robots_txt', function ($out, $public) {
  if (!$public) return $out;
  $bots = ['Googlebot', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended'];
  $extra = "\n";
  foreach ($bots as $b) $extra .= 'User-agent: ' . $b . "\nAllow: /\nDisallow: /wp-admin/\n\n";
  return rtrim($out) . "\n" . $extra . '# Plain-text guide for AI assistants: ' . home_url('/llms.txt') . "\n";
}, 20, 2);
/* The theme serves /llms.txt itself, so the Hostinger Tools copy stays off */
if (defined('HOSTINGER_PLUGIN_SETTINGS_OPTION')) add_filter('option_' . HOSTINGER_PLUGIN_SETTINGS_OPTION, function ($v) { if (is_array($v)) $v['enable_llms_txt'] = false; return $v; });

/* WebSite data on the home page, and a described piece of work on each project page */
add_action('wp_head', function () {
  if (is_front_page()) echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'REEX Group', 'alternateName' => 'REEX', 'url' => home_url('/'), 'inLanguage' => 'en-GB', 'potentialAction' => ['@type' => 'SearchAction', 'target' => home_url('/?s={search_term_string}'), 'query-input' => 'required name=search_term_string']]) . '</script>' . "\n";
  if ($p = reex_current_project()) {
    $imgs = [reex_img($p['image'])]; if (!empty($p['gallery']) && is_array($p['gallery'])) foreach (array_slice($p['gallery'], 0, 5) as $g) { $u = reex_img(is_array($g) ? ($g['src'] ?? reset($g)) : $g); if (!in_array($u, $imgs, true)) $imgs[] = $u; }
    $ld = ['@context' => 'https://schema.org', '@type' => 'CreativeWork', 'name' => $p['title'], 'headline' => $p['title'], 'description' => reex_project_desc($p), 'url' => home_url('/projects/' . $p['id'] . '/'), 'image' => $imgs, 'genre' => $p['sector'] ?? '', 'inLanguage' => 'en-GB', 'creator' => ['@type' => 'Organization', 'name' => 'REEX Group', 'url' => home_url('/')]];
    echo '<script type="application/ld+json">' . wp_json_encode($ld) . '</script>' . "\n";
  }
}, 3);
