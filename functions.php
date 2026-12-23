<?php
require_once __DIR__ . '/inc/detail.php';
require_once __DIR__ . '/inc/home.php';
require_once __DIR__ . '/inc/pages2.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/flickr.php';
require_once __DIR__ . '/inc/consent.php';
if (!defined('ABSPATH')) exit;

define('REEX_TO', 'hello@reexgroup.com');

function reex_data($name) {
  $f = get_theme_file_path('data/' . $name . '.json');
  return file_exists($f) ? json_decode(file_get_contents($f), true) : [];
}
function reex_projects() { static $p = null; if ($p === null) $p = reex_data('projects'); return $p; }
function reex_img($f) { return esc_url(get_theme_file_uri(ltrim($f, '/'))); }

/* Performance: give every theme image explicit width/height (its natural size) so the browser reserves space.
   Inline CSS on each image still controls the displayed size, so nothing changes visually. */
function reex_add_img_dims($html) {
  $base = trailingslashit(get_stylesheet_directory_uri());
  $dir  = trailingslashit(get_stylesheet_directory());
  return preg_replace_callback('/<img\b[^>]*>/i', function ($m) use ($base, $dir) {
    $tag = $m[0];
    if (preg_match('/\swidth\s*=/i', $tag) && preg_match('/\sheight\s*=/i', $tag)) return $tag;
    if (!preg_match('/\ssrc\s*=\s*(["\'])(.*?)\1/i', $tag, $s)) return $tag;
    $src = html_entity_decode($s[2]);
    $src = strtok($src, '?');
    if (strpos($src, $base) !== 0) return $tag;
    $path = $dir . ltrim(substr($src, strlen($base)), '/');
    static $cache = [];
    if (!isset($cache[$path])) { $cache[$path] = (is_readable($path) && ($i = @getimagesize($path))) ? [$i[0], $i[1]] : false; }
    if (!$cache[$path]) return $tag;
    $tag = preg_replace('/\s(width|height)\s*=\s*(["\']).*?\2/i', '', $tag);
    return preg_replace('/<img\b/i', '<img width="' . (int) $cache[$path][0] . '" height="' . (int) $cache[$path][1] . '"', $tag, 1);
  }, $html);
}
add_action('template_redirect', function () {
  if (is_admin() || is_feed() || wp_doing_ajax() || is_robots()) return;
  ob_start(function ($h) { return reex_webp_html(reex_links_html(reex_a11y_html(reex_add_img_dims($h)))); });
}, 0);

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
  add_theme_support('post-thumbnails');
});

add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('reex', get_stylesheet_uri(), [], (string) filemtime(get_stylesheet_directory() . '/style.css'));
  wp_enqueue_script('reex', get_theme_file_uri('js/main.js'), [], (string) filemtime(get_theme_file_path('js/main.js')), true);
  wp_localize_script('reex', 'reexWP', ['ajax' => admin_url('admin-ajax.php')]);
});

/* Clean URLs for projects: /projects/{slug}/ */
add_action('init', function () {
  add_rewrite_rule('^projects/([^/]+)/?$', 'index.php?reex_project=$matches[1]', 'top');
});
add_filter('query_vars', function ($v) { $v[] = 'reex_project'; return $v; });
add_filter('template_include', function ($t) {
  $slug = get_query_var('reex_project');
  if ($slug) {
    foreach (reex_projects() as $p) if ($p['id'] === $slug) return get_theme_file_path('single-project.php');
    global $wp_query; $wp_query->set_404(); status_header(404);
  }
  return $t;
});

/* SEO: per-page title + description + schema */
function reex_page_key() { return is_front_page() ? 'home' : (is_page() ? get_post_field('post_name', get_the_ID()) : ''); }
function reex_current_project() {
  $slug = get_query_var('reex_project');
  if ($slug) foreach (reex_projects() as $p) if ($p['id'] === $slug) return $p;
  return null;
}
add_filter('pre_get_document_title', function ($title) {
  if ($p = reex_current_project()) return !empty($p['seo_title']) ? $p['seo_title'] : $p['title'] . ' | REEX Group';
  if (is_singular('post')) return reex_post_seo(0);
  $m = reex_data('meta'); $k = reex_page_key();
  return ($k && isset($m[$k][0])) ? $m[$k][0] : $title;
});
add_action('wp_head', function () {
  $desc = '';
  if ($p = reex_current_project()) $desc = reex_project_desc($p);
  elseif (is_singular('post')) $desc = reex_post_seo(1);
  else { $m = reex_data('meta'); $k = reex_page_key(); if ($k && isset($m[$k][1])) $desc = $m[$k][1]; }
  if ($desc && strlen($desc) > 158) $desc = rtrim(preg_replace('/\s+\S*$/', '', substr($desc, 0, 156)), ' ,;:—-') . '…';
  if ($desc) echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
  echo '<link rel="canonical" href="' . esc_url(is_front_page() ? home_url('/') : (reex_current_project() ? home_url('/projects/' . get_query_var('reex_project') . '/') : get_permalink())) . '">' . "\n";
  if (is_front_page()) {
    $ld = ['@context' => 'https://schema.org'] + reex_org_ld();
    echo '<script type="application/ld+json">' . wp_json_encode($ld) . '</script>' . "\n";
  }
}, 1);

/* Accessibility: every form control gets an accessible name (from its placeholder or field name) */
function reex_a11y_html($html) {
  $h2 = ['approach' => 'How a job runs', 'gallery' => 'All photos', 'news' => 'Latest news', 'projects' => 'All case studies', 'services' => 'All services'];
  $k = function_exists('reex_page_key') ? reex_page_key() : '';
  if (isset($h2[$k]) && !reex_current_project() && ($p = stripos($html, '</h1>')) !== false && ($q = stripos($html, '<h3', $p)) !== false && stripos(substr($html, $p, $q - $p), '<h2') === false) $html = substr($html, 0, $q) . '<h2 class="reex-sr">' . $h2[$k] . '</h2>' . substr($html, $q);
  return preg_replace_callback('/<(input|textarea|select)\b[^>]*>/i', function ($m) {
    $t = $m[0];
    if (preg_match('/type\s*=\s*["\'](hidden|submit|button|image|reset)["\']/i', $t) || preg_match('/aria-label(ledby)?\s*=/i', $t)) return $t;
    $l = '';
    if (preg_match('/placeholder\s*=\s*"([^"]+)"/i', $t, $p)) $l = $p[1];
    elseif (preg_match('/name\s*=\s*"([^"]+)"/i', $t, $n)) $l = ucfirst(trim(preg_replace('/^(quote|cf|nl)_|[_\-\[\]]+/i', ' ', $n[1])));
    if ($l === '') return $t;
    return preg_replace('/^<(\w+)/', '<$1 aria-label="' . addcslashes(esc_attr($l), '\\$') . '"', $t, 1);
  }, $html);
}

/* Accessibility: AA contrast for small brand-orange text and white-on-orange buttons */
add_action('wp_head', function () {
  echo '<style>[data-rx="bg"]{background-color:#C8431F!important}[data-rx="txt"]{color:#B93A17!important}</style>' . "\n";
}, 3);
add_action('wp_footer', function () { ?>
<script>
(function(){function p(c){var m=c.match(/[\d.]+/g);return m?[+m[0],+m[1],+m[2],m[3]===undefined?1:+m[3]]:[0,0,0,0]}
function f(v){v/=255;return v<=.03928?v/12.92:Math.pow((v+.055)/1.055,2.4)}
function L(r){return .2126*f(r[0])+.7152*f(r[1])+.0722*f(r[2])}
function C(a,b){var x=L(a),y=L(b);return (Math.max(x,y)+.05)/(Math.min(x,y)+.05)}
function bg(e){while(e){var s=getComputedStyle(e);if(s.backgroundImage!=='none')return null;var c=p(s.backgroundColor);if(c[3]>.95)return c;e=e.parentElement}return [255,255,255,1]}
function isO(c){return Math.abs(c[0]-234)<3&&Math.abs(c[1]-86)<3&&Math.abs(c[2]-47)<3}
function run(){document.querySelectorAll('[style*="EA562F" i]').forEach(function(e){if(e.hasAttribute('data-rx')||!e.textContent.trim())return;var s=getComputedStyle(e),fs=parseFloat(s.fontSize),fw=+s.fontWeight;if(fs>=24||(fs>=18.66&&fw>=700))return;var col=p(s.color),sb=p(s.backgroundColor);
if(isO(sb)&&sb[3]>.95&&C(col,sb)<4.5&&L(col)>.8){e.setAttribute('data-rx','bg');return}
if(isO(col)){var b=bg(e);if(b&&L(b)>.3&&C(col,b)<4.5)e.setAttribute('data-rx','txt')}})}
if(document.readyState!=='loading')run();else addEventListener('DOMContentLoaded',run);addEventListener('load',function(){setTimeout(run,300)});
})();
</script>
<?php }, 99);

/* SEO: social cards, breadcrumbs and theme colour on every page */
add_action('wp_head', function () {
  $proj = reex_current_project(); $ps = reex_projects();
  $m = reex_data('meta'); $k = reex_page_key();
  $title = $proj ? (!empty($proj['seo_title']) ? $proj['seo_title'] : $proj['title'] . ' | REEX Group') : (is_singular('post') ? reex_post_seo(0) : (($k && isset($m[$k][0])) ? $m[$k][0] : wp_get_document_title()));
  $desc = $proj ? reex_project_desc($proj) : (is_singular('post') ? reex_post_seo(1) : (($k && isset($m[$k][1])) ? $m[$k][1] : ''));
  $url = is_front_page() ? home_url('/') : ($proj ? home_url('/projects/' . get_query_var('reex_project') . '/') : get_permalink());
  $img = $proj ? $proj['image'] : (!empty($ps[0]['image']) ? $ps[0]['image'] : 'assets/reex-mark-black.png');
  if (is_front_page()) { $img = 'assets/og-home.jpg'; $title = 'REEX Group | Bringing Together Refurbishment & Excellence'; $desc = 'One team for every trade, nationwide. Lifts, hotels and commercial interiors renewed on site, usually in days. Send photos, call or email for a quote.'; }
  echo '<meta name="theme-color" content="#000000">' . "\n";
  echo '<meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1">' . "\n";
  echo '<meta property="og:type" content="' . ($proj ? 'article' : 'website') . '"><meta property="og:site_name" content="REEX Group"><meta property="og:locale" content="en_GB">' . "\n";
  echo '<meta property="og:title" content="' . esc_attr($title) . '"><meta property="og:url" content="' . esc_url($url) . '"><meta property="og:image" content="' . reex_img($img) . '">' . "\n";
  if ($desc) echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
  if ($desc) echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
  if (is_front_page()) echo '<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="Escalator wrapped in orange film by REEX Group">' . "\n";
  echo '<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="' . esc_attr($title) . '"><meta name="twitter:image" content="' . reex_img($img) . '">' . "\n";
  if (!is_front_page() && ($proj || is_page())) {
    $crumbs = [['Home', home_url('/')]];
    if ($proj) { $crumbs[] = ['Projects', home_url('/projects/')]; $crumbs[] = [$proj['title'], $url]; }
    else $crumbs[] = [trim(explode('|', $title)[0]), $url];
    $items = []; foreach ($crumbs as $i => $c) $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]];
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items]) . '</script>' . "\n";
  }
}, 2);

/* Create every page on activation, set the homepage, clean permalinks */
add_action('after_switch_theme', function () {
  $meta = reex_data('meta');
  $slugs = array_map(function ($f) { return basename($f, '.php'); }, glob(get_theme_file_path('template-parts/pages/*.php')));
  $home = 0;
  foreach ($slugs as $s) {
    $title = $s === 'home' ? 'Home' : (isset($meta[$s][0]) ? trim(explode('|', $meta[$s][0])[0]) : ucfirst($s));
    $ex = get_page_by_path($s);
    $id = $ex ? $ex->ID : wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $s, 'post_content' => '']);
    if ($s === 'home') $home = $id;
  }
  if ($home) { update_option('show_on_front', 'page'); update_option('page_on_front', $home); }
  update_option('permalink_structure', '/%postname%/');
  flush_rewrite_rules();
});

/* Project + gallery rendering */
function reex_project_card($p, $carousel = false) {
  $w = $carousel ? 'flex:0 0 min(78vw,340px);scroll-snap-align:start;' : '';
  echo '<a class="reex-card" aria-label="' . esc_attr('Project: ' . $p['title']) . '" data-sector="' . esc_attr($p['sector']) . '" href="' . esc_url(home_url('/projects/' . $p['id'] . '/')) . '" style="display:block;color:inherit;' . $w . '"><div class="reex-shot" style="--shot:url(\'' . reex_img($p['image']) . '\')"><img src="' . reex_img($p['image']) . '" alt="' . esc_attr($p['title']) . '" loading="lazy" ></div>';
  echo '<div style="font-family:Poppins,Arial;font-weight:600;font-size:12px;letter-spacing:1.8px;text-transform:uppercase;color:#EA562F;margin-bottom:6px;">' . esc_html($p['sector']) . '</div>';
  echo '<h3 style="font-family:Poppins,Arial;font-weight:700;font-size:17px;letter-spacing:-0.3px;margin:0 0 6px;color:#000;">' . esc_html($p['title']) . '</h3>';
  if (!$carousel) echo '<p style="font-size:14px;line-height:1.55;color:#444;margin:0;">' . esc_html($p['summary']) . '</p>';
  echo '</a>';
}
function reex_projects_cards($carousel = false) { $all = reex_projects(); if ($carousel) $all = array_slice($all, 0, 10); foreach ($all as $p) reex_project_card($p, $carousel); }
function reex_gallery_items() {
  $GLOBALS['reex_gi'] = 0;
  $map = ['Lift Interiors' => 'Lifts', 'Hospitality' => 'Hotels', 'Residential' => 'Residential', 'Kitchens' => 'Kitchens'];
  foreach (reex_projects() as $p) foreach (array_unique($p['gallery']) as $img) {
    $s = isset($map[$p['sector']]) ? $map[$p['sector']] : 'Commercial';
    echo '<div data-sector="' . esc_attr($s) . '"><a class="reex-shot" href="' . esc_url(home_url('/projects/' . $p['id'] . '/')) . '" style="--shot:url(\'' . reex_img($img) . '\')"><img src="' . reex_img($img) . '" alt="' . esc_attr($p['title']) . '"' . (++$GLOBALS['reex_gi'] > 4 ? ' loading="lazy"' : ' fetchpriority="high"') . ' ></a>';
    echo '<div style="font-family:Poppins,Arial;font-weight:600;font-size:12px;letter-spacing:1.8px;text-transform:uppercase;color:#EA562F;margin-bottom:6px;">' . esc_html($p['sector']) . '</div><h3 style="font-family:Poppins,Arial;font-weight:700;font-size:15.5px;letter-spacing:-0.3px;margin:0;">' . esc_html($p['title']) . '</h3></div>';
  }
}

/* Enquiry forms: contact page + quote pop-up, emailed with photo attachments */
function reex_enquiry() {
  if (!empty($_POST['website'])) wp_send_json_success();
  require_once ABSPATH . 'wp-admin/includes/file.php';
  $skip = ['action', 'website', 'photos'];
  $rows = []; $name = ''; $email = ''; $phone = '';
  foreach ($_POST as $k => $v) {
    if (in_array($k, $skip, true)) continue;
    $v = is_array($v) ? implode(', ', array_map('sanitize_text_field', $v)) : sanitize_textarea_field(wp_unslash($v));
    if ($v === '') continue;
    $rows[] = ucfirst(str_replace(['_', '-'], ' ', preg_replace('/^(quote|cf)_/', '', $k))) . ': ' . $v;
    if (stripos($k, 'name') !== false && !$name) $name = $v;
    if (stripos($k, 'email') !== false && !$email) $email = sanitize_email($v);
    if (stripos($k, 'phone') !== false && !$phone) $phone = $v;
  }
  if (!$name && !empty($_POST['nl_email'])) $name = 'Newsletter sign-up';
  if (!$name || !is_email($email)) wp_send_json_error(['message' => 'Please give your name and a valid email address.']);
  $att = [];
  if (!empty($_FILES['photos']['name'][0])) {
    $n = min(10, count($_FILES['photos']['name']));
    for ($i = 0; $i < $n; $i++) {
      if ($_FILES['photos']['error'][$i] !== UPLOAD_ERR_OK || $_FILES['photos']['size'][$i] > 12 * MB_IN_BYTES) continue;
      $f = ['name' => $_FILES['photos']['name'][$i], 'type' => $_FILES['photos']['type'][$i], 'tmp_name' => $_FILES['photos']['tmp_name'][$i], 'error' => 0, 'size' => $_FILES['photos']['size'][$i]];
      $up = wp_handle_upload($f, ['test_form' => false, 'mimes' => ['jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp', 'heic' => 'image/heic']]);
      if (!empty($up['file'])) $att[] = $up['file'];
    }
  }
  $to = apply_filters('reex_enquiry_to', REEX_TO);
  $ok = wp_mail($to, 'Website enquiry from ' . $name, implode("\n", $rows), ['Reply-To: ' . $name . ' <' . $email . '>'], $att);
  foreach ($att as $a) @unlink($a);
  $ok ? wp_send_json_success(['ref' => 'REEX-' . date('ymd') . '-' . strtoupper(wp_generate_password(4, false))]) : wp_send_json_error(['message' => 'The message could not be sent. Please call 020 3371 7685.']);
}
add_action('wp_ajax_nopriv_reex_enquiry', 'reex_enquiry');
add_action('wp_ajax_reex_enquiry', 'reex_enquiry');


/* One-off upgrade: a replaced theme does not fire after_switch_theme */
add_action('init', function () {
  if (get_option('reex_version') === '1.1.0') return;
  $p = get_page_by_path('privacy-policy');
  if (!$p) wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Privacy notice', 'post_name' => 'privacy-policy', 'post_content' => '']);
  elseif ($p->post_status !== 'publish') wp_update_post(['ID' => $p->ID, 'post_status' => 'publish', 'post_title' => 'Privacy notice']);
  flush_rewrite_rules();
  update_option('reex_version', '1.1.0');
}, 99);

/* SEO: give short project summaries a full meta description */
function reex_project_desc($p) {
  if (!empty($p['seo_desc'])) return $p['seo_desc'];
  $d = rtrim($p['summary'], '. ') . '.';
  return strlen($d) >= 70 ? $d : $d . ' ' . $p['title'] . ' by REEX Group, lift and interior refurbishment specialists. Call 020 3371 7685.';
}

/* SEO: project pages are virtual, so add them to the WordPress sitemap */
add_action('init', function () {
  if (!class_exists('WP_Sitemaps_Provider')) return;
  wp_register_sitemap_provider('reexprojects', new class extends WP_Sitemaps_Provider {
    public function __construct() { $this->name = 'reexprojects'; $this->object_type = 'reexprojects'; }
    public function get_url_list($page_num, $object_subtype = '') {
      return array_map(function ($p) { return ['loc' => home_url('/projects/' . $p['id'] . '/')]; }, reex_projects());
    }
    public function get_max_num_pages($object_subtype = '') { return 1; }
  });
});

/* SEO: the theme prints its own canonical tag */
remove_action('wp_head', 'rel_canonical');

/* 2.2: self-hosted Poppins (no third-party font request), British English, real hrefs on script-driven links */
add_action('wp_head', function () {
  foreach (['400', '700'] as $w) echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url(get_theme_file_uri('assets/fonts/poppins-latin-' . $w . '-normal.woff2')) . '">' . "\n";
}, 1);
add_filter('language_attributes', function ($out) { return preg_replace('/lang="[^"]*"/', 'lang="en-GB"', $out); });
function reex_links_html($html) {
  $contact = esc_url(home_url('/contact/'));
  $html = preg_replace_callback('/<a\b(?![^>]*\bhref=)[^>]*>/i', function ($m) use ($contact) {
    $t = $m[0];
    if (strpos($t, 'data-open-quote') !== false) $h = $contact;
    elseif (preg_match('/data-jump="([^"]+)"/', $t, $j)) $h = '#' . $j[1];
    elseif (strpos($t, 'data-back-top') !== false) $h = '#main';
    else return $t;
    return '<a href="' . $h . '"' . substr($t, 2);
  }, $html);
  return preg_replace('/<button data-toggle-menu="1"(?![^>]*aria-label)/', '<button data-toggle-menu="1" aria-label="Menu"', $html);
}

/* 2.4: create pages added by the content update, once */
add_action('init', function () {
  if (get_option('reex_pages_v') === '2.4.0') return;
  foreach (['lift-companies' => 'Lift companies', 'property-managers' => 'Property and building managers', 'handrails-mirrors' => 'Handrails, mirrors and skirtings', 'ceilings-lighting' => 'Lift ceilings and lighting', 'resurface-or-replace' => 'Resurface or replace?', 'london' => 'London', 'who-we-work-with' => 'Who we work with'] as $s => $t) {
    if (!get_page_by_path($s)) wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $t, 'post_name' => $s, 'post_content' => '']);
  }
  $hw = get_page_by_path('hello-world', OBJECT, 'post'); if ($hw) wp_trash_post($hw->ID);
  flush_rewrite_rules(); update_option('reex_pages_v', '2.4.0');
}, 99);
add_filter('wp_sitemaps_add_provider', function ($p, $n) { return $n === 'users' ? false : $p; }, 10, 2);

/* 2.7: preload the home hero image so the main content paints sooner */
add_action('wp_head', function () {
  if (!is_front_page()) return;
  echo '<link rel="preload" as="image" type="image/webp" fetchpriority="high" imagesrcset="' . esc_url(get_theme_file_uri('assets/puttshack-escalator-640.webp')) . ' 640w, ' . esc_url(get_theme_file_uri('assets/puttshack-escalator-1024.webp')) . ' 1024w" imagesizes="100vw">' . "\n";
}, 1);

/* Guides (blog posts carried over from the previous reexgroup.com) */
function reex_post_seo($i) {
  $id = get_queried_object_id();
  if ($i === 0) { $t = get_post_meta($id, '_reex_title', true); return $t ? $t : get_the_title($id) . ' | REEX Group'; }
  $d = get_post_meta($id, '_reex_desc', true); return $d ? $d : wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $id)), 24, '');
}
/* Old addresses from the previous site keep working */
add_action('template_redirect', function () {
  $p = trim((string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH), '/');
  $map = ['contact-us' => '/contact/', 'terms-conditions' => '/terms/', 'home' => '/', 'blog' => '/news/', 'sample-page' => '/'];
  if (isset($map[$p])) { wp_safe_redirect(home_url($map[$p]), 301); exit; }
  $to = reex_old_service_target($p);
  if ($to) { wp_safe_redirect(home_url($to), 301); exit; }
}, 0);
/* Old /service/... addresses go to the closest page on the new site */
function reex_old_service_target($p) {
  if ($p === 'service' || $p === 'about-us') return $p === 'service' ? '/services/' : '/about/';
  if (strpos($p, 'service/') !== 0) return '';
  $s = substr($p, 8);
  $rules = [
    'lift-entrance' => '/entrances/', 'lift-modernisation' => '/modernisation/', 'lift-repair' => '/repairs/', 'lift' => '/lifts/',
    'cruise' => '/marine/', 'marine' => '/marine/', 'ship' => '/marine/',
    'furniture' => '/furniture/', 'joinery' => '/carpentry/', 'hotel' => '/hotels/', 'hospitality' => '/hotels/',
    'door' => '/doors/', 'wash' => '/washrooms/', 'bathroom' => '/washrooms/', 'toilet' => '/washrooms/', 'kitchen' => '/kitchens/',
    'office' => '/commercial/', 'commercial' => '/commercial/', 'floor' => '/flooring/',
    'residential' => '/sectors/#sector-residential-blocks', 'student' => '/sectors/#sector-student-housing-and-build-to-rent',
    'education' => '/sectors/#sector-education', 'school' => '/sectors/#sector-education', 'healthcare' => '/sectors/#sector-healthcare',
    'retail' => '/sectors/#sector-retail-and-shopping-centres', 'leisure' => '/sectors/#sector-leisure-and-venues',
    'wrap' => '/wrapping/', 'vinyl' => '/wrapping/', 'resurfac' => '/wrapping/', 'film' => '/wrapping/',
  ];
  foreach ($rules as $k => $v) if (strpos($s, $k) !== false) return $v;
  return '/services/';
}
function reex_guides() {
  $q = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 12]);
  if (!$q) return;
  echo '<section class="reex-guides"><div class="reex-guides-in"><h2>Guides</h2><div class="reex-guides-grid">';
  foreach ($q as $p) echo '<a href="' . esc_url(get_permalink($p)) . '"><strong>' . esc_html(get_the_title($p)) . '</strong><span>' . esc_html(wp_trim_words(wp_strip_all_tags($p->post_content), 22, '.')) . '</span><em>Read the guide</em></a>';
  echo '</div></div></section>';
}

/* Sitemap: no category or tag archives (they are empty) */
add_filter('wp_sitemaps_add_provider', function ($p, $n) { return $n === 'taxonomies' ? false : $p; }, 10, 2);

/* Lighter photos: theme JPEGs are converted to WebP a few at a time, then served in place of the JPEG */
function reex_webp_paths() { $u = wp_get_upload_dir(); return [trailingslashit($u['basedir']) . 'reex-webp/', trailingslashit($u['baseurl']) . 'reex-webp/']; }
function reex_webp_html($html) {
  static $have = null; list($dir, $url) = reex_webp_paths();
  if ($have === null) { $have = []; foreach ((glob($dir . '*.webp') ?: []) as $f) $have[basename($f, '.webp')] = 1; }
  if (!$have) return $html;
  $base = preg_quote(get_theme_file_uri('assets/'), '#');
  return preg_replace_callback('#(<img\\b[^>]*?\\bsrc=")' . $base . '([A-Za-z0-9._-]+)\\.jpe?g(")#', function ($m) use ($have, $url) { return isset($have[$m[2]]) ? $m[1] . esc_url($url . $m[2] . '.webp') . $m[3] : $m[0]; }, $html);
}
add_action('shutdown', function () {
  if (is_admin() || wp_doing_ajax() || !function_exists('imagewebp') || get_option('reex_webp_done') === '1' || get_transient('reex_webp_lock')) return;
  set_transient('reex_webp_lock', 1, 60);
  list($dir) = reex_webp_paths(); if (!is_dir($dir)) wp_mkdir_p($dir);
  $n = 0; $left = 0;
  foreach ((glob(get_theme_file_path('assets/') . '*.jpg') ?: []) as $jpg) {
    $name = basename($jpg, '.jpg'); if (file_exists($dir . $name . '.webp') || file_exists($dir . $name . '.skip')) continue;
    if ($n >= 5) { $left++; continue; }
    $im = @imagecreatefromjpeg($jpg); if (!$im) { @touch($dir . $name . '.skip'); continue; }
    $tmp = $dir . $name . '.tmp'; @imagewebp($im, $tmp, 78); imagedestroy($im);
    if (file_exists($tmp) && filesize($tmp) > 0 && filesize($tmp) < filesize($jpg)) rename($tmp, $dir . $name . '.webp'); else { @unlink($tmp); @touch($dir . $name . '.skip'); }
    $n++;
  }
  if (!$left) { update_option('reex_webp_done', '1', false); do_action('litespeed_purge_all'); }
  delete_transient('reex_webp_lock');
});
