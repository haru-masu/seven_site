<?php
require __DIR__ . '/db.php';
require __DIR__ . '/require_login.php';
if (session_status()!==PHP_SESSION_ACTIVE) session_start();
?>

<?php require __DIR__ . '/db.php'; if (session_status()!==PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>
<html lang="ja"><head>
<meta charset="UTF-8"><title>人気順 - ナナマート</title>
<link rel="stylesheet" href="/style.css">
</head><body>
<?php include __DIR__.'/header.php'; ?>

<div class="grid">
<?php
$res = $mysqli->query("SELECT * FROM products ORDER BY popularity DESC, id DESC");
while ($row = $res->fetch_assoc()):
  $name = htmlspecialchars($row['product_name'], ENT_QUOTES, 'UTF-8');
  $cat  = htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8');
  $img  = htmlspecialchars($row['image_file'], ENT_QUOTES, 'UTF-8');
?>
  <div class="card">
    <div class="thumb"><img src="/images/<?= $img ?>" alt="<?= $name ?>"></div>
    <div class="badge"><?= $cat ?></div>
    <h3><?= $name ?></h3>
    <div class="price"><?= (int)$row['price'] ?>円</div>
    <div>人気度: <?= (int)$row['popularity'] ?></div>
  </div>
<?php endwhile; ?>
</div>
</body></html>
