<?php get_header(); ?>
<main id="main">
<div style="max-width:880px;margin:0 auto;padding:160px 24px 80px;font-family:Arial,sans-serif;line-height:1.7">
<?php
if (have_posts()) {
  while (have_posts()) { the_post();
    echo '<h1 style="font-family:Poppins,Arial;letter-spacing:-1px">' . esc_html(get_the_title()) . '</h1>';
    the_content();
  }
} else {
  echo '<h1 style="font-family:Poppins,Arial;letter-spacing:-1px">Page not found</h1><p><a href="' . esc_url(home_url('/')) . '">Back to the homepage</a></p>';
}
?>
</div>
</main>
<?php get_footer(); ?>
