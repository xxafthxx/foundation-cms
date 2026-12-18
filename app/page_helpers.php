<?php
function has_text($v): bool { return trim((string)$v) !== ''; }
function has_item($item): bool {
  if (is_array($item)) { foreach ($item as $v) if (has_item($v)) return true; return false; }
  return has_text($item);
}
function render_button($text, $url, $class='btn btn-primary') {
  if (has_text($text) && has_text($url)) echo '<a class="'.e($class).'" href="'.e($url).'">'.e($text).'</a>';
}
function page_hero($page){ $s=section_data($page,'hero');
  $hasCopy = has_text($s['eyebrow']??'') || has_text($s['title']??'') || has_text($s['body']??'');
  $hasImage = has_text($s['image_url']??'');
  if (!$hasCopy && !$hasImage) return;
?>
<section class="hero page-hero"><div class="container hero-inner">
  <?php if($hasCopy): ?><div><?php if(has_text($s['eyebrow']??'')): ?><div class="eyebrow"><?= e($s['eyebrow']) ?></div><?php endif; ?><?php if(has_text($s['title']??'')): ?><h1><?= e($s['title']) ?></h1><?php endif; ?><?php if(has_text($s['body']??'')): ?><p><?= e($s['body']) ?></p><?php endif; ?></div><?php endif; ?>
  <?php if($hasImage): ?><aside class="hero-card page-hero-card"><img src="<?= e($s['image_url']) ?>" alt="<?= e($s['title']??'') ?>"><?php if(has_text($s['subtitle']??'')): ?><div class="hero-card-info"><strong>Northwind Foundation</strong><span><?= e($s['subtitle']) ?></span></div><?php endif; ?></aside><?php endif; ?>
</div></section>
<?php }
function partner_has_content($p): bool {
  if (is_array($p)) return has_item([$p['name']??'', $p['logo']??'', $p['url']??'']);
  return has_text($p);
}
function render_partner_item($p): void {
  if (is_array($p)) {
    $name = $p['name'] ?? ($p['value'] ?? '');
    $logo = $p['logo'] ?? ($p['image'] ?? '');
    $url = $p['url'] ?? '';
    $inner = '';
    if (has_text($logo)) $inner .= '<img class="partner-logo" src="'.e($logo).'" alt="'.e($name).'">';
    if (has_text($name)) $inner .= '<span>'.e($name).'</span>';
    if (!$inner) return;
    echo '<div class="partner">';
    if (has_text($url)) echo '<a href="'.e($url).'">'.$inner.'</a>'; else echo $inner;
    echo '</div>';
  } else {
    if (has_text($p)) echo '<div class="partner">'.e($p).'</div>';
  }
}
?>
