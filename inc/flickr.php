<?php
/* One-off import of REEX's own public Flickr albums into uploads/reex-flickr, in small background batches.
   Approved by the site owner. Nothing is shown on the public site: photos appear only on the unlisted /photo-library/ picker page. */
function reex_fl_albums() { return ['Lifts' => '72177720321054602', 'Hotel' => '72177720321069533', 'Residential' => '72177720326320095', 'Commercial' => '72177720321053941', 'Kitchens' => '72177720321069903']; }
function reex_fl_dir() { $u = wp_upload_dir(); return [trailingslashit($u['basedir']) . 'reex-flickr/', trailingslashit($u['baseurl']) . 'reex-flickr/']; }
function reex_fl_state() { return get_option('reex_fl_state', ['phase' => 'index', 'album' => 0, 'page' => 1, 'photos' => [], 'done' => 0, 'fail' => 0, 'log' => '']); }
function reex_fl_kick() {
  $k = get_option('reex_fl_key'); if (!$k) { $k = wp_generate_password(24, false); update_option('reex_fl_key', $k, false); }
  if (!wp_next_scheduled('reex_fl_cron')) wp_schedule_single_event(time() + 60, 'reex_fl_cron');
  wp_remote_post(admin_url('admin-ajax.php'), ['timeout' => 0.01, 'blocking' => false, 'body' => ['action' => 'reex_fl_run', 'k' => $k]]);
}
function reex_fl_run() {
  if (get_transient('reex_fl_lock')) return; set_transient('reex_fl_lock', 1, 90);
  @set_time_limit(80); $s = reex_fl_state(); $t0 = time(); $albums = reex_fl_albums(); $names = array_keys($albums);
  $ua = ['timeout' => 20, 'user-agent' => 'REEX Group website photo import (hello@reexgroup.com)'];
  if ($s['phase'] === 'index') {
    if ($s['album'] >= count($names)) { $s['phase'] = 'download'; }
    else {
      $name = $names[$s['album']]; $url = 'https://www.flickr.com/photos/201604701@N04/albums/' . $albums[$name] . ($s['page'] > 1 ? '/page' . $s['page'] : '');
      $r = wp_remote_get($url, $ua); $new = 0;
      if (!is_wp_error($r) && wp_remote_retrieve_response_code($r) == 200) {
        if (preg_match_all('#live\.staticflickr\.com\\\\?/(\d+)\\\\?/(\d{9,13})_([0-9a-f]{8,12})(?:_[a-z0-9]{1,2})?\.jpg#', wp_remote_retrieve_body($r), $m, PREG_SET_ORDER)) {
          foreach ($m as $x) if (!isset($s['photos'][$x[2]])) { $s['photos'][$x[2]] = ['a' => $name, 's' => $x[1], 'k' => $x[3], 'ok' => 0]; $new++; }
        }
      } else { $s['log'] = 'index ' . $name . ' p' . $s['page'] . ': ' . (is_wp_error($r) ? $r->get_error_message() : wp_remote_retrieve_response_code($r)); }
      if ($new > 0 && $s['page'] < 20) $s['page']++; else { $s['album']++; $s['page'] = 1; }
    }
  } elseif ($s['phase'] === 'download') {
    list($dir) = reex_fl_dir(); if (!is_dir($dir)) wp_mkdir_p($dir);
    $n = 0; $left = 0;
    foreach ($s['photos'] as $id => &$p) {
      if ($p['ok']) continue;
      if ($n >= 20 || time() - $t0 > 35) { $left++; continue; }
      $r = wp_remote_get('https://live.staticflickr.com/' . $p['s'] . '/' . $id . '_' . $p['k'] . '_b.jpg', ['timeout' => 15] + $ua); $n++;
      $body = is_wp_error($r) ? '' : wp_remote_retrieve_body($r);
      if (!is_wp_error($r) && wp_remote_retrieve_response_code($r) == 200 && strlen($body) > 5000 && substr($body, 0, 2) === "\xFF\xD8") {
        file_put_contents($dir . $id . '.jpg', $body); $sz = @getimagesizefromstring($body); $p['ok'] = 1; $p['w'] = $sz ? $sz[0] : 0; $p['h'] = $sz ? $sz[1] : 0; $s['done']++;
      } else { $p['ok'] = -1; $s['fail']++; $s['log'] = 'photo ' . $id . ': ' . (is_wp_error($r) ? $r->get_error_message() : wp_remote_retrieve_response_code($r)); }
    }
    unset($p);
    if (!$left) $s['phase'] = 'finished';
  }
  $s['at'] = gmdate('H:i:s'); update_option('reex_fl_state', $s, false); delete_transient('reex_fl_lock');
  if ($s['phase'] !== 'finished') reex_fl_kick();
}
add_action('reex_fl_cron', 'reex_fl_run');
add_action('wp_ajax_nopriv_reex_fl_run', function () { if (!hash_equals((string) get_option('reex_fl_key'), (string) ($_POST['k'] ?? ''))) wp_die('', '', 403); ignore_user_abort(true); reex_fl_run(); wp_die('ok'); });
add_action('init', function () {
  if (get_option('reex_fl_started') !== '1') { update_option('reex_fl_started', '1', false); if (!get_page_by_path('photo-library')) wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Photo library', 'post_name' => 'photo-library', 'post_content' => '']); reex_fl_kick(); return; }
  $s = reex_fl_state(); if ($s['phase'] !== 'finished' && !wp_next_scheduled('reex_fl_cron')) wp_schedule_single_event(time() + 60, 'reex_fl_cron');
}, 100);
add_filter('wp_robots', function ($r) { if (is_page('photo-library')) { $r['noindex'] = true; $r['nofollow'] = true; } return $r; });
add_filter('wp_sitemaps_posts_query_args', function ($a) { $p = get_page_by_path('photo-library'); if ($p) $a['post__not_in'] = array_merge($a['post__not_in'] ?? [], [$p->ID]); return $a; });
function reex_fl_summary() { $s = reex_fl_state(); $by = []; foreach ($s['photos'] as $p) { $by[$p['a']] = ($by[$p['a']] ?? 0) + 1; } return ['phase' => $s['phase'], 'album' => $s['album'], 'page' => $s['page'], 'found' => count($s['photos']), 'by' => $by, 'done' => $s['done'], 'fail' => $s['fail'], 'log' => $s['log'], 'at' => $s['at'] ?? '']; }
add_filter('pre_option_reex_fl_summary', function () { return wp_json_encode(reex_fl_summary()); });
