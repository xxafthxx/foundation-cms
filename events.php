<?php require __DIR__.'/app/db.php'; require __DIR__.'/app/header.php'; require __DIR__.'/app/page_helpers.php'; ?>
<main>
<?php page_hero('events'); $s=section_data('events','list'); $events=array_values(array_filter($s['extra']['events']??[], 'has_item')); if($events): ?>
<section class="content-section"><div class="container event-list">
<?php foreach($events as $ev): ?>
  <article class="event-card large-event">
    <?php if(has_text($ev['image']??'')): ?><img class="event-card-image" src="<?= e($ev['image']) ?>" alt="<?= e($ev['title']??'') ?>"><?php endif; ?>
    <?php if(has_item([$ev['day']??'',$ev['month']??''])): ?><div class="date-box"><?php if(has_text($ev['day']??'')): ?><strong><?= e($ev['day']) ?></strong><?php endif; ?><?php if(has_text($ev['month']??'')): ?><span><?= e($ev['month']) ?></span><?php endif; ?></div><?php endif; ?>
    <div>
      <?php if(has_text($ev['title']??'')): ?><h3><?= e($ev['title']) ?></h3><?php endif; ?>
      <?php if(has_text($ev['meta']??'')): ?><p><?= e($ev['meta']) ?></p><?php endif; ?>
      <?php if(has_text($ev['body']??'')): ?><p><?= e($ev['body']) ?></p><?php endif; ?>
      <?php render_button($ev['link']??'', $ev['url']??'', 'read-more'); ?>
    </div>
  </article>
<?php endforeach; ?>
</div></section><?php endif; ?>
</main><?php require __DIR__.'/app/footer.php'; ?>
