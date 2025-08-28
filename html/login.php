<?php
require __DIR__ . '/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$err = '';
$info = '';
if (isset($_GET['registered'])) {
  $info = '登録が完了しました。ログインしてください。';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    $err = 'ユーザー名とパスワードを入力してください。';
  } else {
    $st = $mysqli->prepare("SELECT id, username, password_hash, is_admin FROM users WHERE username=?");
    $st->bind_param("s", $username);
    $st->execute();
    $res = $st->get_result();
    if ($u = $res->fetch_assoc()) {
      if (password_verify($password, $u['password_hash'])) {
        $_SESSION['user'] = [
          'id' => (int)$u['id'],
          'username' => $u['username'],
          'is_admin' => (int)$u['is_admin'],
        ];
        header("Location: /");
        exit;
      }
    }
    $err = 'ユーザー名またはパスワードが違います。';
  }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>ログイン</title>
<link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<h2>ログイン</h2>
<?php if ($info): ?><p class="message-success"><?= htmlspecialchars($info,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?>
<?php if ($err): ?><p class="message-error"><?= htmlspecialchars($err,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?>

<form method="post" accept-charset="UTF-8">
  <label>ユーザー名<input type="text" name="username" required></label>
  <label>パスワード<input type="password" name="password" required></label>
  <p><button type="submit">ログイン</button></p>
</form>
</body>
</html>
