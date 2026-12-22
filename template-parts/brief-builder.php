<?php /* Guided brief builder: no external service; fills the enquiry form on the same page. */
$reex_bb = [
  'what' => ['What needs renewing?', ['Lift interior', 'Lift entrances and landing doors', 'Doors and walls', 'Washrooms', 'Flooring', 'Reception or joinery', 'Something else']],
  'qty'  => ['How many?', ['1', '2 to 5', '6 to 20', 'More than 20', 'Not sure yet']],
  'bld'  => ['What kind of building?', ['Hotel', 'Office', 'Retail or leisure', 'Residential block', 'Other']],
  'when' => ['When do you need it done?', ['As soon as possible', 'Within a month', 'In 1 to 3 months', 'Just planning']],
];
?>
<section id="reex-bb" class="reex-bb" aria-labelledby="reex-bb-h">
  <div class="reex-bb-in">
    <div class="reex-bb-head">
      <h2 id="reex-bb-h">Build your brief in four taps.</h2>
      <p>Tell us the basics and we will add them to your enquiry, so our first reply can be a useful one.</p>
    </div>
    <div class="reex-bb-steps">
      <?php $n = 0; foreach ($reex_bb as $key => $step) : $n++; ?>
      <fieldset data-bb="<?php echo esc_attr($key); ?>">
        <legend><span aria-hidden="true"><?php echo (int) $n; ?></span><?php echo esc_html($step[0]); ?></legend>
        <div class="reex-bb-opts">
          <?php foreach ($step[1] as $opt) : ?><button type="button" aria-pressed="false"><?php echo esc_html($opt); ?></button><?php endforeach; ?>
        </div>
      </fieldset>
      <?php endforeach; ?>
    </div>
    <div class="reex-bb-out" aria-live="polite">
      <p class="reex-bb-sum">Pick an option from each row.</p>
      <p class="reex-bb-tip" hidden></p>
      <button type="button" class="reex-bb-go" disabled>Add to my enquiry</button>
    </div>
  </div>
</section>
