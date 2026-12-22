<?php get_header(); ?>
<main id="main">
<div style="max-width:880px;margin:0 auto;padding:160px 24px 80px;font-family:Arial,sans-serif;line-height:1.7">
<?php
if (is_search()) {
  echo '<h1 style="font-family:Poppins,Arial;letter-spacing:-1px">Search results for &ldquo;' . esc_html(get_search_query()) . '&rdquo;</h1>';
} else {
  echo '<h1 style="font-family:Poppins,Arial;letter-spacing:-1px">' . esc_html(wp_strip_all_tags(get_the_archive_title())) . '</h1>';
}
if (have_posts()) {
  while (have_posts()) { the_post();
    echo '<h2 style="font-family:Poppins,Arial;letter-spacing:-0.5px;font-size:22px;margin:32px 0 8px"><a href="' . esc_url(get_permalink()) . '" style="color:inherit">' . esc_html(get_the_title()) . '</a></h2>';
    echo '<p style="margin:0">' . esc_html(wp_trim_words(get_the_excerpt(), 30)) . '</p>';
  }
  the_posts_pagination();
} else {
  echo '<p>Nothing found. <a href="' . esc_url(home_url('/')) . '">Back to the homepage</a></p>';
}
?>
</div>
</main>
<?php get_footer(); ?>
