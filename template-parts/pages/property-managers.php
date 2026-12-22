<?php
echo '<div role="main">'; $p=reex_d('pages')['property-managers']; reex_head($p['name'],$p['h1'],$p['secs'][0]['items'][0]['p']); reex_detail('property-managers'); reex_checklist(); reex_faq('property-managers'); reex_related('property-managers'); reex_cta(); echo '</div>';
