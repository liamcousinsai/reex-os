<?php
echo '<div role="main">'; $p=reex_d('pages')['lift-companies']; reex_head($p['name'],$p['h1'],$p['secs'][0]['items'][0]['p'],'Send us a job'); reex_detail('lift-companies'); reex_checklist(); reex_faq('lift-companies'); reex_related('lift-companies'); reex_cta(); echo '</div>';
