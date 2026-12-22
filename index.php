<?php get_header(); ?>
<main id="main">
<?php
$slug = is_page() ? get_post_field('post_name', get_the_ID()) : '';
if ($slug && locate_template('template-parts/pages/' . $slug . '.php')) {
  get_template_part('template-parts/pages/' . $slug);
} elseif (have_posts()) {
  echo '<div style="max-width:880px;margin:0 auto;padding:160px 24px 80px;font-family:Arial,sans-serif;line-height:1.7">';
  while (have_posts()) { the_post(); echo '<h1 style="font-family:Poppins,Arial;letter-spacing:-1px">' . esc_html(get_the_title()) . '</h1>'; the_content(); }
  echo '</div>';
} else {
  echo '<div style="max-width:880px;margin:0 auto;padding:180px 24px 100px"><h1 style="font-family:Poppins,Arial;letter-spacing:-1px">Page not found</h1><p><a href="' . esc_url(home_url('/')) . '">Back to the homepage</a></p></div>';
}
?>
</main>
<?php get_footer(); ?>
