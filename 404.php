<?php get_header(); ?>
<div id="main"><div role="main">
  <div class="reex-phero reex-nh"><div class="reex-nh-in">
    <h1>That page has moved or no longer exists.</h1>
    <p>The site was rebuilt recently, so some old addresses have changed. These are the pages people look for most.</p>
    <div class="reex-end-btns"><a class="reex-btn" href="<?php echo esc_url(home_url('/services/')); ?>">All services</a><a class="reex-btn reex-btn-q" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact us</a></div>
  </div></div>
  <section class="reex-secpick"><div class="reex-secpick-in"><div class="reex-secpick-head"><h2>Popular pages</h2><p>Or call 020 3371 7685 and we will point you to the right person.</p></div><nav class="reex-secgrid" aria-label="Popular pages">
    <?php foreach ([['lifts','Lift interiors'],['entrances','Lift entrances and doors'],['wrapping','Vinyl wrapping'],['doors','Door wrapping'],['hotels','Hotels'],['commercial','Commercial interiors'],['projects','Projects'],['sectors','Sectors'],['about','About REEX']] as $l) echo '<a href="' . esc_url(home_url('/' . $l[0] . '/')) . '"><span>' . esc_html($l[1]) . '</span></a>'; ?>
  </nav></div></section>
</div></div>
<?php get_footer(); ?>
