<?php
require __DIR__.'/_header.php';
global $DEFAULT_CONTENT;

$page = $_GET['page'] ?? $_POST['page'] ?? '';
$key  = $_GET['key'] ?? $_POST['key'] ?? '';
if (!isset($DEFAULT_CONTENT[$page][$key])) {
  echo '<div class="error">Невалидна секция.</div>';
  require __DIR__.'/_footer.php';
  exit;
}

$sectionLabels = [
  'home' => 'Начална страница', 'about' => 'За нас', 'initiatives' => 'Инициативи', 'news' => 'Новини',
  'events' => 'Събития', 'partners' => 'Партньори', 'donate' => 'Дарения', 'contact' => 'Контакти',
  'privacy' => 'Поверителност', 'terms' => 'Условия'
];
$keyLabels = [
  'hero'=>'Hero / първи екран', 'intro'=>'Основни направления', 'mission'=>'Мисия', 'impact'=>'Въздействие / статистики',
  'initiatives'=>'Инициативи на начална', 'campaign'=>'Активна кампания', 'news'=>'Новини на начална',
  'partners'=>'Партньори', 'donation_cta'=>'CTA за дарение', 'content'=>'Основно съдържание', 'values'=>'Ценности',
  'cards'=>'Карти / програми', 'process'=>'Процес', 'posts'=>'Новини', 'list'=>'Списък със събития', 'grid'=>'Партньорска мрежа',
  'cta'=>'CTA секция', 'info'=>'Контактна информация'
];
$fieldLabels = [
  'eyebrow'=>'Малък надпис над заглавието', 'title'=>'Заглавие', 'subtitle'=>'Подзаглавие / тагове', 'body'=>'Основен текст',
  'image_url'=>'Основна снимка', 'button_text'=>'Текст на бутон', 'button_url'=>'Линк на бутон',
  'second_image'=>'Втора снимка', 'impact_number'=>'Число в плаващата карта', 'impact_text'=>'Текст в плаващата карта',
  'secondary_button_text'=>'Текст на втори бутон', 'secondary_button_url'=>'Линк на втори бутон', 'note_title'=>'Заглавие в бележка',
  'bank_title'=>'Заглавие за банков превод', 'recipient'=>'Получател', 'iban'=>'IBAN', 'reason'=>'Основание', 'note'=>'Бележка',
  'address'=>'Адрес', 'email'=>'Имейл', 'phone'=>'Телефон'
];
$repeaterLabels = [
  'items'=>'Елементи', 'cards'=>'Карти / блокове', 'stats'=>'Статистики', 'posts'=>'Новини / публикации', 'partners'=>'Партньори', 'events'=>'Събития',
  'amounts'=>'Суми за дарение', 'principles'=>'Принципи', 'checks'=>'Отметки'
];
$columnLabels = [
  'num'=>'Номер', 'icon'=>'Икона', 'title'=>'Заглавие', 'body'=>'Текст', 'url'=>'Линк', 'link'=>'Текст на линк/бутон',
  'number'=>'Число', 'label'=>'Етикет', 'date'=>'Дата', 'image'=>'Снимка', 'day'=>'Ден', 'month'=>'Месец', 'meta'=>'Място/час/детайли',
  'amount'=>'Сума', 'value'=>'Текст', 'name'=>'Име', 'logo'=>'Лого/снимка', 'alt'=>'Alt текст'
];

/* Section-specific editor schemas.
   `fields` contains only the real frontend fields used by that section.
   This prevents useless admin inputs such as image/button fields on sections that never render them.
   Any repeater listed here can add/remove/reorder items. */
$sectionSchemas = [
  // Shared page hero sections rendered by page_hero().
  'about.hero'       => ['fields'=>['eyebrow','title','body','image_url','subtitle']],
  'initiatives.hero' => ['fields'=>['eyebrow','title','body','image_url']],
  'news.hero'        => ['fields'=>['eyebrow','title','body']],
  'events.hero'      => ['fields'=>['eyebrow','title','body']],
  'partners.hero'    => ['fields'=>['eyebrow','title','body']],
  'donate.hero'      => ['fields'=>['eyebrow','title','body']],
  'contact.hero'     => ['fields'=>['eyebrow','title','body']],
  'privacy.hero'     => ['fields'=>['eyebrow','title','body']],
  'terms.hero'       => ['fields'=>['eyebrow','title','body']],

  // Homepage.
  'home.hero' => [
    'fields'=>['eyebrow','title','body','subtitle','image_url','button_text','button_url'],
    'scalars'=>['second_image'=>'','impact_number'=>'','impact_text'=>'','secondary_button_text'=>'','secondary_button_url'=>'']
  ],
  'home.intro' => [
    'fields'=>[],
    'repeaters'=>['items'=>['num'=>'','title'=>'','body'=>'']]
  ],
  'home.mission' => [
    'fields'=>['eyebrow','title','body','subtitle','image_url','button_text','button_url'],
    'scalars'=>['note_title'=>''],
    'repeaters'=>['checks'=>['value'=>'']]
  ],
  'home.impact' => [
    'fields'=>['eyebrow','title'],
    'repeaters'=>['stats'=>['number'=>'','label'=>'']]
  ],
  'home.initiatives' => [
    'fields'=>['eyebrow','title','body'],
    // `link` is intentionally not included here: the homepage card text is hardcoded as “Разгледай →”.
    'repeaters'=>['cards'=>['icon'=>'','title'=>'','body'=>'','url'=>'']]
  ],
  'home.campaign' => [
    'fields'=>['eyebrow','title','body','subtitle','image_url','button_text','button_url'],
    'scalars'=>['secondary_button_text'=>'','secondary_button_url'=>'']
  ],
  'home.news' => [
    'fields'=>['eyebrow','title','button_text','button_url'],
    // `link` is intentionally not included here: homepage post link text is hardcoded as “Прочети →”.
    'repeaters'=>['posts'=>['date'=>'','title'=>'','body'=>'','image'=>'','url'=>'']]
  ],
  'home.partners' => [
    'fields'=>['eyebrow','title'],
    'repeaters'=>['partners'=>['name'=>'','logo'=>'','url'=>'']]
  ],
  'home.donation_cta' => [
    'fields'=>['title','body','image_url','button_text','button_url']
  ],

  // Internal pages.
  'about.content' => [
    'fields'=>['eyebrow','title','body'],
    'repeaters'=>['principles'=>['value'=>'']]
  ],
  'about.values' => [
    'fields'=>[],
    'repeaters'=>['cards'=>['icon'=>'','title'=>'','body'=>'']]
  ],

  'initiatives.cards' => [
    'fields'=>[],
    'repeaters'=>['cards'=>['icon'=>'','title'=>'','body'=>'','url'=>'','link'=>'']]
  ],
  'initiatives.process' => [
    'fields'=>['eyebrow','title','body','image_url','button_text','button_url']
  ],

  'news.posts' => [
    'fields'=>[],
    'repeaters'=>['posts'=>['date'=>'','title'=>'','body'=>'','image'=>'','url'=>'','link'=>'']]
  ],

  'events.list' => [
    'fields'=>[],
    'repeaters'=>['events'=>['day'=>'','month'=>'','title'=>'','meta'=>'','body'=>'','image'=>'','url'=>'','link'=>'']]
  ],

  'partners.grid' => [
    'fields'=>[],
    'repeaters'=>['partners'=>['name'=>'','logo'=>'','url'=>'']]
  ],
  'partners.cta' => [
    'fields'=>['eyebrow','title','body','button_text','button_url']
  ],

  'donate.content' => [
    'fields'=>['eyebrow','title','body'],
    'scalars'=>['bank_title'=>'','recipient'=>'','iban'=>'','reason'=>'','note'=>''],
    'repeaters'=>['amounts'=>['amount'=>'','label'=>'']]
  ],

  'contact.info' => [
    'fields'=>['title','body'],
    'scalars'=>['address'=>'','email'=>'','phone'=>'']
  ],

  'privacy.content' => ['fields'=>['title','body']],
  'terms.content'   => ['fields'=>['title','body']]
];

function schema_for_section(string $page, string $key, array $defaultContent, array $sectionSchemas): array {
  $schema = $sectionSchemas[$page.'.'.$key] ?? ['fields'=>[], 'scalars'=>[], 'repeaters'=>[]];

  // Unknown/future sections fall back to the fields that exist in default_content.php.
  // Known sections use the explicit schemas above so the admin does not show useless controls.
  if (!isset($sectionSchemas[$page.'.'.$key])) {
    $default = $defaultContent[$page][$key] ?? [];
    $core = ['eyebrow','title','subtitle','body','image_url','button_text','button_url'];
    $schema['fields'] = array_values(array_filter($core, fn($f) => array_key_exists($f, $default)));
    $defaultExtra = $default['extra'] ?? [];
    foreach ($defaultExtra as $k=>$v) {
      if (is_array($v)) $schema['repeaters'][$k] = template_row_for($v);
      else $schema['scalars'][$k] = '';
    }
  }

  $schema['fields'] = $schema['fields'] ?? [];
  $schema['scalars'] = $schema['scalars'] ?? [];
  $schema['repeaters'] = $schema['repeaters'] ?? [];
  return $schema;
}

function field_is_visible(array $schema, string $field): bool {
  return in_array($field, $schema['fields'] ?? [], true);
}

function upload_image_admin(string $field): string {
  if (empty($_FILES[$field]['name']) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return '';
  $tmp = $_FILES[$field]['tmp_name'];
  if (!is_uploaded_file($tmp)) return '';
  if (filesize($tmp) > 5 * 1024 * 1024) return '';
  $info = @getimagesize($tmp);
  if ($info === false) return '';
  $allowedMimes = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
  $mime = $info['mime'] ?? '';
  if (!isset($allowedMimes[$mime])) return '';
  $ext = $allowedMimes[$mime];
  $name = 'media_'.date('Ymd_His').'_'.bin2hex(random_bytes(5)).'.'.$ext;
  $target = __DIR__.'/../uploads/'.$name;
  if (!is_dir(dirname($target))) @mkdir(dirname($target), 0755, true);
  if (move_uploaded_file($tmp, $target)) {
    $path = 'uploads/'.$name;
    $m = db();
    if ($m) {
      $original = $_FILES[$field]['name'] ?? $name;
      $stmt = $m->prepare('INSERT INTO media_assets(file_path, original_name, alt_text) VALUES(?,?,?)');
      if ($stmt) { $alt=''; $stmt->bind_param('sss', $path, $original, $alt); $stmt->execute(); }
    }
    return $path;
  }
  return '';
}

function media_assets_admin(): array {
  $m = db();
  if (!$m) return [];
  $m->query("CREATE TABLE IF NOT EXISTS media_assets (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, file_path TEXT NOT NULL, original_name VARCHAR(255) NULL, alt_text VARCHAR(255) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
  $res = $m->query('SELECT id,file_path,original_name,alt_text,created_at FROM media_assets ORDER BY id DESC LIMIT 120');
  return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

function clean_value($value): string { return trim((string)$value); }
function clean_array_recursive($value) {
  if (is_array($value)) {
    $out = [];
    foreach ($value as $k=>$v) {
      $clean = clean_array_recursive($v);
      if ($clean === '' || $clean === [] || $clean === null) continue;
      $out[$k] = $clean;
    }
    return $out;
  }
  return trim((string)$value);
}
function normalise_repeater_rows($rows): array {
  if (!is_array($rows)) return [];
  $out = [];
  foreach ($rows as $row) {
    if (is_array($row)) {
      $clean = clean_array_recursive($row);
      if ($clean !== []) $out[] = $clean;
    } else {
      $v = trim((string)$row);
      if ($v !== '') $out[] = ['value'=>$v];
    }
  }
  return $out;
}
function template_row_for($items) {
  if (!$items) return ['title'=>'','body'=>''];
  $first = $items[0] ?? null;
  if (is_string($first)) return ['value'=>''];
  if (is_array($first)) {
    $keys = array_keys($first);
    $row = [];
    foreach ($keys as $k) $row[$k]='';
    return $row ?: ['title'=>'','body'=>''];
  }
  return ['title'=>'','body'=>''];
}

$schema = schema_for_section($page, $key, $DEFAULT_CONTENT, $sectionSchemas);

$saved=false; $error='';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $m = db();
  if (!$m) {
    $error = 'Няма връзка с базата данни. Провери app/config.local.php и дали DB user-ът има ALL PRIVILEGES.';
  } else {
    $image = field_is_visible($schema, 'image_url') ? clean_value($_POST['image_url'] ?? '') : '';
    if (field_is_visible($schema, 'image_url')) {
      $uploaded = upload_image_admin('image_file');
      if ($uploaded) $image = $uploaded;
    }

    $extra = [];
    foreach (($_POST['extra_scalar'] ?? []) as $k=>$v) {
      $v = clean_value($v);
      if ($v !== '') $extra[$k] = $v;
    }
    foreach (($_POST['repeaters'] ?? []) as $name=>$rows) {
      $rows = normalise_repeater_rows($rows);
      if ($rows !== []) $extra[$name] = $rows;
    }
    $extraJson = json_encode($extra, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);

    $stmt = $m->prepare('INSERT INTO site_sections(page_slug,section_key,eyebrow,title,subtitle,body,image_url,button_text,button_url,extra_json) VALUES(?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE eyebrow=VALUES(eyebrow),title=VALUES(title),subtitle=VALUES(subtitle),body=VALUES(body),image_url=VALUES(image_url),button_text=VALUES(button_text),button_url=VALUES(button_url),extra_json=VALUES(extra_json),updated_at=CURRENT_TIMESTAMP');
    if (!$stmt) { $error = 'Грешка при подготовка на заявката към базата.'; }
    else {
      $eyebrow = field_is_visible($schema, 'eyebrow') ? clean_value($_POST['eyebrow'] ?? '') : '';
      $title = field_is_visible($schema, 'title') ? clean_value($_POST['title'] ?? '') : '';
      $subtitle = field_is_visible($schema, 'subtitle') ? clean_value($_POST['subtitle'] ?? '') : '';
      $body = field_is_visible($schema, 'body') ? trim((string)($_POST['body'] ?? '')) : '';
      $buttonText = field_is_visible($schema, 'button_text') ? clean_value($_POST['button_text'] ?? '') : '';
      $buttonUrl = field_is_visible($schema, 'button_url') ? clean_value($_POST['button_url'] ?? '') : '';
      $stmt->bind_param('ssssssssss',$page,$key,$eyebrow,$title,$subtitle,$body,$image,$buttonText,$buttonUrl,$extraJson);
      $stmt->execute();
      $saved = true;
    }
  }
}

$s = section_data($page,$key);
$extra = is_array($s['extra'] ?? null) ? $s['extra'] : [];
$media = media_assets_admin();
$scalarExtra = [];
foreach (($schema['scalars'] ?? []) as $ek=>$default) $scalarExtra[$ek] = $extra[$ek] ?? $default;
foreach ($extra as $k=>$v) if (!is_array($v) && !array_key_exists($k, $scalarExtra)) $scalarExtra[$k] = $v;
$repeaters = [];
foreach (($schema['repeaters'] ?? []) as $rk=>$tpl) $repeaters[$rk] = is_array($extra[$rk] ?? null) ? $extra[$rk] : [];
foreach ($extra as $k=>$v) if (is_array($v) && !array_key_exists($k, $repeaters)) $repeaters[$k] = $v;

function render_media_picker($name, $value, $media, $label) { ?>
  <div class="media-field" data-media-field>
    <label><?= e($label) ?></label>
    <input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>" data-media-input>
    <div class="media-current">
      <?php if ($value): ?><img src="../<?= e($value) ?>" onerror="this.src='<?= e($value) ?>'" alt="preview"><?php endif; ?>
      <div><code data-media-path><?= e($value ?: 'Няма избрана снимка') ?></code><br><button type="button" class="btn btn-outline small-btn" data-open-media>Избери от библиотеката</button> <button type="button" class="btn btn-outline small-btn" data-clear-media>Премахни</button></div>
    </div>
  </div>
<?php }
function input_for_cell($name, $key, $value, $media, $columnLabels) {
  if (str_contains((string)$key, 'image') || in_array($key, ['logo'], true)) {
    render_media_picker($name, $value, $media, $columnLabels[$key] ?? $key);
  } elseif (strlen((string)$value) > 85 || in_array($key, ['body','meta'], true)) { ?>
    <label><?= e($columnLabels[$key] ?? $key) ?></label><textarea class="small-textarea" name="<?= e($name) ?>"><?= e($value) ?></textarea>
  <?php } else { ?>
    <label><?= e($columnLabels[$key] ?? $key) ?></label><input name="<?= e($name) ?>" value="<?= e($value) ?>">
  <?php }
}
function row_template_for_repeater($page, $key, $rk, $schema, $rows) {
  if (isset($schema['repeaters'][$rk]) && is_array($schema['repeaters'][$rk])) return $schema['repeaters'][$rk];
  return template_row_for($rows);
}
?>
<h1>Редакция: <?= e($sectionLabels[$page] ?? $page) ?> / <?= e($keyLabels[$key] ?? $key) ?></h1>
<?php if($saved): ?><div class="notice">Запазено успешно.</div><?php endif; ?>
<?php if($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>

<div class="admin-card admin-help-card">
  <strong>Как работи:</strong> празно поле = елементът се скрива на сайта след запис. В списъците можеш да добавяш, премахваш и пренареждаш елементи. За снимки избери от библиотеката или качи нова снимка от меню „Медия“.
</div>

<div class="admin-card">
<form class="admin-form section-editor" method="post" enctype="multipart/form-data">
  <input type="hidden" name="page" value="<?= e($page) ?>">
  <input type="hidden" name="key" value="<?= e($key) ?>">

  <?php $coreFields = $schema['fields'] ?? []; ?>
  <?php if ($coreFields): ?>
    <h2 class="admin-section-title">Основни полета, които реално се показват на сайта</h2>
    <div class="editor-grid <?= field_is_visible($schema, 'image_url') ? '' : 'one-col' ?>">
      <div>
        <?php if (field_is_visible($schema, 'eyebrow')): ?>
          <label><?= e($fieldLabels['eyebrow']) ?></label>
          <input name="eyebrow" value="<?= e($s['eyebrow'] ?? '') ?>">
        <?php endif; ?>

        <?php if (field_is_visible($schema, 'title')): ?>
          <label><?= e($fieldLabels['title']) ?></label>
          <input name="title" value="<?= e($s['title'] ?? '') ?>">
        <?php endif; ?>

        <?php if (field_is_visible($schema, 'subtitle')): ?>
          <label><?= e($fieldLabels['subtitle']) ?></label>
          <textarea class="small-textarea" name="subtitle"><?= e($s['subtitle'] ?? '') ?></textarea>
        <?php endif; ?>

        <?php if (field_is_visible($schema, 'body')): ?>
          <label><?= e($fieldLabels['body']) ?></label>
          <textarea name="body"><?= e($s['body'] ?? '') ?></textarea>
        <?php endif; ?>

        <?php if (field_is_visible($schema, 'button_text') || field_is_visible($schema, 'button_url')): ?>
          <div class="editor-grid two">
            <?php if (field_is_visible($schema, 'button_text')): ?>
              <div><label><?= e($fieldLabels['button_text']) ?></label><input name="button_text" value="<?= e($s['button_text'] ?? '') ?>"></div>
            <?php endif; ?>
            <?php if (field_is_visible($schema, 'button_url')): ?>
              <div><label><?= e($fieldLabels['button_url']) ?></label><input name="button_url" value="<?= e($s['button_url'] ?? '') ?>"></div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <?php if (field_is_visible($schema, 'image_url')): ?>
        <div>
          <?php render_media_picker('image_url', $s['image_url'] ?? '', $media, $fieldLabels['image_url']); ?>
          <label>Качи нова основна снимка</label>
          <input type="file" name="image_file" accept="image/*">
          <p class="muted">Качената тук снимка автоматично се записва и в библиотеката.</p>
        </div>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="admin-card admin-help-card compact-help">Тази секция няма общи заглавия/бутони/основна снимка. Редактират се само елементите в списъка по-долу.</div>
  <?php endif; ?>

  <?php if ($scalarExtra): ?>
    <h2 class="admin-section-title">Допълнителни полета</h2>
    <div class="editor-grid two">
    <?php foreach ($scalarExtra as $ek=>$ev): ?>
      <div>
        <?php if (str_contains($ek, 'image') || $ek === 'logo'): ?>
          <?php render_media_picker('extra_scalar['.$ek.']', $ev, $media, $fieldLabels[$ek] ?? $ek); ?>
        <?php else: ?>
          <label><?= e($fieldLabels[$ek] ?? $ek) ?></label>
          <input name="extra_scalar[<?= e($ek) ?>]" value="<?= e($ev) ?>">
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php foreach ($repeaters as $rk=>$rows): $tpl = row_template_for_repeater($page,$key,$rk,$schema,$rows); ?>
    <div class="repeater" data-repeater="<?= e($rk) ?>">
      <div class="repeater-head"><div><h2><?= e($repeaterLabels[$rk] ?? $rk) ?></h2><p class="muted">Добавяй нови елементи, премахвай празните и използвай стрелките за подредба.</p></div><button type="button" class="btn btn-outline small-btn" data-add-row>+ Добави елемент</button></div>
      <div class="repeater-rows">
      <?php foreach ($rows as $i=>$row): $row = is_array($row) ? $row : ((array_key_exists('name', $tpl)) ? ['name'=>$row] : ['value'=>$row]); $row = array_merge($tpl, $row); ?>
        <div class="repeater-row">
          <div class="row-tools"><button type="button" class="move-row" data-move="up" title="Нагоре">↑</button><button type="button" class="move-row" data-move="down" title="Надолу">↓</button><button type="button" class="remove-row" title="Премахни">×</button></div>
          <div class="editor-grid two">
          <?php foreach ($row as $ck=>$cv): ?>
            <div><?php input_for_cell('repeaters['.$rk.']['.$i.']['.$ck.']', $ck, $cv, $media, $columnLabels); ?></div>
          <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
      </div>
      <template data-row-template>
        <div class="repeater-row">
          <div class="row-tools"><button type="button" class="move-row" data-move="up" title="Нагоре">↑</button><button type="button" class="move-row" data-move="down" title="Надолу">↓</button><button type="button" class="remove-row" title="Премахни">×</button></div>
          <div class="editor-grid two">
          <?php foreach ($tpl as $ck=>$cv): ?>
            <div><?php input_for_cell('repeaters['.$rk.'][__INDEX__]['.$ck.']', $ck, '', $media, $columnLabels); ?></div>
          <?php endforeach; ?>
          </div>
        </div>
      </template>
    </div>
  <?php endforeach; ?>

  <div class="form-actions">
    <button class="btn btn-primary" type="submit">Запази секцията</button>
    <a class="btn btn-outline" href="sections.php?page=<?= e($page) ?>">Назад</a>
  </div>
</form>
</div>

<div class="media-modal" id="mediaModal" hidden>
  <div class="media-modal-panel">
    <div class="media-modal-head"><h2>Избери снимка от библиотеката</h2><button type="button" class="remove-row" id="closeMedia">×</button></div>
    <?php if (!$media): ?><p class="muted">Все още няма качени снимки. Качи снимка от меню „Медия“ или от полето за снимка в тази секция.</p><?php endif; ?>
    <div class="media-library-grid">
      <?php foreach ($media as $img): ?><button type="button" class="media-choice" data-path="<?= e($img['file_path']) ?>"><img src="../<?= e($img['file_path']) ?>" alt=""><span><?= e($img['original_name'] ?: basename($img['file_path'])) ?></span></button><?php endforeach; ?>
    </div>
  </div>
</div>

<script>
let activeMediaField = null;
document.addEventListener('click', function(e){
  const open = e.target.closest('[data-open-media]');
  if(open){ activeMediaField = open.closest('[data-media-field]'); document.getElementById('mediaModal').hidden = false; }
  if(e.target.closest('#closeMedia') || e.target.id === 'mediaModal'){ document.getElementById('mediaModal').hidden = true; }
  const clear = e.target.closest('[data-clear-media]');
  if(clear){ const field=clear.closest('[data-media-field]'); const input=field.querySelector('[data-media-input]'); input.value=''; field.querySelector('[data-media-path]').textContent='Няма избрана снимка'; const img=field.querySelector('img'); if(img) img.remove(); }
  const choice = e.target.closest('.media-choice');
  if(choice && activeMediaField){ const path=choice.dataset.path; const input=activeMediaField.querySelector('[data-media-input]'); input.value=path; activeMediaField.querySelector('[data-media-path]').textContent=path; let img=activeMediaField.querySelector('.media-current img'); if(!img){ img=document.createElement('img'); activeMediaField.querySelector('.media-current').prepend(img); } img.src='../'+path; document.getElementById('mediaModal').hidden = true; }
  const remove = e.target.closest('.remove-row');
  if(remove && remove.closest('.repeater-row')) remove.closest('.repeater-row').remove();
  const mover = e.target.closest('.move-row');
  if(mover){ const row=mover.closest('.repeater-row'); if(!row) return; if(mover.dataset.move === 'up' && row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling); if(mover.dataset.move === 'down' && row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row); }
  const add = e.target.closest('[data-add-row]');
  if(add){ const rep=add.closest('[data-repeater]'); const rows=rep.querySelector('.repeater-rows'); const tpl=rep.querySelector('template').innerHTML; const idx=Date.now() + Math.floor(Math.random()*1000); const div=document.createElement('div'); div.innerHTML=tpl.replaceAll('__INDEX__', idx); rows.append(...div.childNodes); }
});
</script>
<?php require __DIR__.'/_footer.php'; ?>
