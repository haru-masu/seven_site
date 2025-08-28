<?php
require __DIR__ . '/db.php';
require __DIR__ . '/require_login.php';
if (session_status()!==PHP_SESSION_ACTIVE) session_start();
?>

<?php
require __DIR__ . '/db.php';
require __DIR__ . '/require_login.php';
if (empty($_SESSION['user']['is_admin'])) { http_response_code(403); echo "権限がありません。"; exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['product_name'] ?? '');
  $cat  = trim($_POST['category'] ?? '');
  $price = (int)($_POST['price'] ?? 0);
  $pop   = (int)($_POST['popularity'] ?? 0);

  // 画像処理
  $imgName = null;
  if (!empty($_FILES['image']['tmp_name'])) {
    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
      $err = '画像サイズは最大5MBです。';
    } else {
      $mime = mime_content_type($_FILES['image']['tmp_name']);
      if (strpos($mime, 'image/') !== 0) {
        $err = '画像ファイルを選択してください。';
      } else {
        $ext  = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $base = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
        $safe = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $base);
        $imgName = $safe . '_' . time() . '.' . $ext;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/images/' . $imgName)) {
          $err = '画像の保存に失敗しました。';
        }
      }
    }
  }

  if (!$err) {
    if (!$imgName) { $imgName = $_POST['existing_image'] ?? ''; }

    $sql = "INSERT INTO products (product_name, category, price, popularity, image_file)
            VALUES (?,?,?,?,?)
            ON DUPLICATE KEY UPDATE
              category=VALUES(category),
              price=VALUES(price),
              popularity=VALUES(popularity),
              image_file=IF(VALUES(image_file)='', image_file, VALUES(image_file))";
    $st = $mysqli->prepare($sql);
    $st->bind_param("ssiis", $name, $cat, $price, $pop, $imgName);
    $st->execute();
    header("Location: /popular.php");
    exit;
  }
}
?>
<!DOCTYPE html><html lang="ja"><head>
<meta charset="UTF-8"><title>新商品追加（管理）</title>
<link rel="stylesheet" href="/style.css">
</head><body>
<?php include __DIR__.'/header.php'; ?>
<h2>新商品追加（管理）</h2>
<?php if ($err): ?><p class="error"><?= htmlspecialchars($err,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label>商品名<input type="text" name="product_name" required></label>
  <label>カテゴリ
    <input type="text" name="category" list="cats" required>
    <datalist id="cats">
      <option value="おにぎり"><option value="惣菜"><option value="スイーツ"><option value="ドリンク"><option value="お菓子">
    </datalist>
  </label>
  <label>価格（円）<input type="number" name="price" min="0" required></label>
  <label>人気度（0-100）<input type="number" name="popularity" min="0" max="100" required></label>
  <label>画像（5MBまで）<input type="file" name="image" accept="image/*"></label>
  <input type="hidden" name="existing_image" value="">
  <p><button type="submit">登録 / 更新</button></p>
</form>
</body></html>
