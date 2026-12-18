<?php require __DIR__.'/app/db.php'; require __DIR__.'/app/header.php'; require __DIR__.'/app/page_helpers.php'; ?>
<main>
<?php page_hero('partners'); $s=section_data('partners','grid'); $partners=array_values(array_filter($s['extra']['partners']??[], 'partner_has_content')); if($partners): ?>
<section class="content-section"><div class="container"><div class="partner-grid partner-grid-large"><?php foreach($partners as $p): ?><?php render_partner_item($p); ?><?php endforeach; ?></div></div></section><?php endif; ?>
<?php $s=section_data('partners','cta'); if(has_item([$s['eyebrow']??'',$s['title']??'',$s['body']??'',$s['button_text']??''])): ?><section class="highlight"><div class="container"><div class="cta-panel"><div><?php if(has_text($s['eyebrow']??'')): ?><div class="section-kicker"><?= e($s['eyebrow']) ?></div><?php endif; ?><?php if(has_text($s['title']??'')): ?><h2><?= e($s['title']) ?></h2><?php endif; ?><?= has_text($s['body']??'') ? nl2p($s['body']) : '' ?></div><?php render_button($s['button_text']??'', $s['button_url']??'', 'btn btn-primary'); ?></div></div></section><?php endif; ?>
</main><?php require __DIR__.'/app/footer.php'; ?>
