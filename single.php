<?php get_header(); ?>
<div role="main">
<?php if (have_posts()) { while (have_posts()) { the_post(); ?>
<div class="reex-phero reex-nh"><div class="reex-nh-in"><nav class="reex-crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">/</span><a href="<?php echo esc_url(home_url('/news/')); ?>">News</a><span aria-hidden="true">/</span><span>Guide</span></nav><h1><?php echo esc_html(get_the_title()); ?></h1><p><?php echo esc_html(get_the_date('j F Y')); ?></p></div></div>
<article class="reex-article"><?php the_content(); ?></article>
<script type="application/ld+json"><?php echo wp_json_encode(['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => get_the_title(), 'datePublished' => get_the_date('c'), 'dateModified' => get_the_modified_date('c'), 'mainEntityOfPage' => get_permalink(), 'author' => ['@type' => 'Organization', 'name' => 'REEX Group'], 'publisher' => ['@type' => 'Organization', 'name' => 'REEX Group']]); ?></script>
<?php } reex_cta(); } else { ?>
<div style="max-width:880px;margin:0 auto;padding:160px 24px 80px"><h1>Page not found</h1><p><a href="<?php echo esc_url(home_url('/')); ?>">Back to the homepage</a></p></div>
<?php } ?>
</div>
<?php get_footer(); ?>
