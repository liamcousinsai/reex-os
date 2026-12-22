<?php
$rows = [
  ['Lift companies', 'lift-companies', 'A fast price and no drama on site', 'White-label work, RAMS and clear handover'],
  ['Hotels', 'hotels', 'Better rooms without empty rooms', 'Phased and out-of-hours work'],
  ['Property managers', 'property-managers', 'Good value they can explain', 'Clear scope, photos and resident dates'],
  ['Main contractors', 'sectors', 'A reliable finishing trade', 'Coordinated film, floor, joinery and lift work'],
  ['Architects and designers', 'specifiers', 'The right look and data', 'Samples, product data and mock-ups'],
  ['Building owners', 'resurface-or-replace', 'A smarter building without waste', 'Honest advice on what to keep'],
];
echo '<div role="main">';
reex_head('Who we work with', 'The people who call us when the finish matters.', 'Lift companies, hotels, building managers, contractors and designers bring us in when the finish has to be right.');
?>
<section class="reex-dt"><div class="reex-dt-in"><div class="reex-dt-body">
  <div class="reex-tbl-wrap"><table class="reex-tbl"><thead><tr><th scope="col">Client</th><th scope="col">What they need</th><th scope="col">How we help</th></tr></thead><tbody>
  <?php foreach ($rows as $r) : ?><tr><th scope="row"><a href="<?php echo esc_url(home_url('/' . $r[1] . '/')); ?>"><?php echo esc_html($r[0]); ?></a></th><td data-h="What they need"><?php echo esc_html($r[2]); ?></td><td data-h="How we help"><?php echo esc_html($r[3]); ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <p>Clients include lift firms, hotel groups, property managers and contractors.</p>
</div></div></section>
<?php reex_cta(); echo '</div>';
