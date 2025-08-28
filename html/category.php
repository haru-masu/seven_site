<?php
require __DIR__ . '/db.php';
require __DIR__ . '/require_login.php';
if (session_status()!==PHP_SESSION_ACTIVE) session_start();

$category = $_GET['cat'] ?? '';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>カテゴリ <?= htmlspecialchars($category,ENT_QUOTES,'UTF-8'); ?> - ナナマート</title>
<link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include __DIR__.'/header.php'; ?>

<h2>カテゴリ：<?= htmlspecialchars($category,ENT_QUOTES,'UTF-8'); ?></h2>
<div class="grid">
<?php
$stmt = $mysqli->prepare("SELECT * FROM products WHERE category = ? ORDER BY popularity DESC, id DESC");
$stmt->bind_param("s", $category);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<p>このカテゴリの商品はありません。</p>";
}

while ($row = $res->fetch_assoc()):
  $name = htmlspecialchars($row['product_name'], ENT_QUOTES, 'UTF-8');
  $img  = htmlspecialchars($row['image_file'], ENT_QUOTES, 'UTF-8');
?>
  <div class="card">
    <div class="thumb"><img src="/images/<?= $img ?>" alt="<?= $name ?>"></div>
    <div class="badge"><?= htmlspecialchars($row['category'],ENT_QUOTES,'UTF-8') ?></div>
    <h3><?= $name ?></h3>
    <div class="price"><?= (int)$row['price'] ?>円</div>
  </div>
<?php endwhile; ?>
</div>
</body>
</html>
