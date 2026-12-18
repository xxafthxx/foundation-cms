<?php
require __DIR__.'/_header.php';
$error=''; $uploaded='';
$m = db();
if ($m) {
  $m->query("CREATE TABLE IF NOT EXISTS media_assets (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, file_path TEXT NOT NULL, original_name VARCHAR(255) NULL, alt_text VARCHAR(255) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}
function media_upload_page($field='image') {
  if (empty($_FILES[$field]['name']) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return [null, 'Не е избран файл.'];
  $tmp = $_FILES[$field]['tmp_name'];
  if (!is_uploaded_file($tmp)) return [null, 'Невалидно качване.'];
  if (filesize($tmp) > 5 * 1024 * 1024) return [null, 'Файлът е твърде голям. Максимум 5MB.'];
  $info = @getimagesize($tmp);
  if (!$info) return [null, 'Файлът не е валидна снимка.'];
  $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
  $mime = $info['mime'] ?? '';
  if (!isset($allowed[$mime])) return [null, 'Позволени са JPG, PNG, WEBP и GIF.'];
  $name='media_'.date('Ymd_His').'_'.bin2hex(random_bytes(5)).'.'.$allowed[$mime];
  $target=__DIR__.'/../uploads/'.$name;
  if (!is_dir(dirname($target))) @mkdir(dirname($target), 0755, true);
  if (!move_uploaded_file($tmp, $target)) return [null, 'Качването не успя. Провери дали uploads/ е writable.'];
  return ['uploads/'.$name, null];
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  if (isset($_POST['delete_id']) && $m) {
    $id=(int)$_POST['delete_id'];
    $stmt=$m->prepare('SELECT file_path FROM media_assets WHERE id=?');
    $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
    if ($row) {
      $file=realpath(__DIR__.'/../'.$row['file_path']); $uploads=realpath(__DIR__.'/../uploads');
      if ($file && $uploads && str_starts_with($file, $uploads)) @unlink($file);
      $stmt=$m->prepare('DELETE FROM media_assets WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
    }
  } else {
    [$path,$err]=media_upload_page('image');
    if ($err) $error=$err; else {
      $uploaded=$path;
      if ($m) { $original=$_FILES['image']['name'] ?? basename($path); $alt=trim($_POST['alt_text'] ?? ''); $stmt=$m->prepare('INSERT INTO media_assets(file_path,original_name,alt_text) VALUES(?,?,?)'); $stmt->bind_param('sss',$path,$original,$alt); $stmt->execute(); }
    }
  }
}
$assets=[];
if ($m) { $res=$m->query('SELECT id,file_path,original_name,alt_text,created_at FROM media_assets ORDER BY id DESC'); if($res) $assets=$res->fetch_all(MYSQLI_ASSOC); }
?>
<h1>Медия библиотека</h1>
<?php if($uploaded): ?><div class="notice">Снимката е качена: <code><?= e($uploaded) ?></code></div><?php endif; ?>
<?php if($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
<div class="admin-card">
  <form class="admin-form" method="post" enctype="multipart/form-data">
    <label>Качи нова снимка</label>
    <input type="file" name="image" accept="image/*" required>
    <label>Alt текст / описание</label>
    <input name="alt_text" placeholder="Например: деца в творческа работилница">
    <button class="btn btn-primary" type="submit">Качи в библиотеката</button>
  </form>
</div>
<div class="admin-card">
  <h2>Качени снимки</h2>
  <?php if(!$assets): ?><p class="muted">Все още няма качени снимки.</p><?php endif; ?>
  <div class="media-admin-grid">
    <?php foreach($assets as $a): ?>
      <article class="media-admin-card">
        <img src="../<?= e($a['file_path']) ?>" alt="">
        <code><?= e($a['file_path']) ?></code>
        <small><?= e($a['original_name'] ?? '') ?></small>
        <form method="post" onsubmit="return confirm('Да изтрия ли тази снимка? Ако се използва в секция, там ще остане празно място, докато не избереш друга.');">
          <input type="hidden" name="delete_id" value="<?= (int)$a['id'] ?>">
          <button class="btn btn-outline small-btn" type="submit">Изтрий</button>
        </form>
      </article>
    <?php endforeach; ?>
  </div>
</div>
<?php require __DIR__.'/_footer.php'; ?>
