<?php require __DIR__.'/db.php'; if (session_status()!==PHP_SESSION_ACTIVE) session_start();

$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $username = trim($_POST['username'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $pass     = $_POST['password'] ?? '';
  $pass2    = $_POST['password2'] ?? '';

  if ($username==='' || $pass==='') {
    $err = 'ユーザー名とパスワードは必須です。';
  } elseif ($pass !== $pass2) {
    $err = 'パスワードが一致しません。';
  } else {
    $st = $mysqli->prepare("SELECT 1 FROM users WHERE username=?");
    $st->bind_param("s", $username);
    $st->execute();
    if ($st->get_result()->fetch_row()) {
      $err = 'そのユーザー名は既に使われています。';
    } else {
      $hash = password_hash($pass, PASSWORD_DEFAULT);
    $st = $mysqli->prepare("INSERT INTO users (username,email,password_hash) VALUES (?,?,?)");
    $st->bind_param("sss", $username, $email, $hash);
    $st->execute();

// 自動ログインはせず、ログインページへ
header("Location: /login.php?registered=1");
exit;

    }
  }
}
?>
<!DOCTYPE html><html lang="ja"><head>
<meta charset="UTF-8"><title>新規登録</title><link rel="stylesheet" href="/style.css">
</head><body>
<?php include __DIR__.'/header.php'; ?>
<h2>新規登録</h2>
<?php if($err): ?><p class="error"><?= htmlspecialchars($err,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?>
<form method="post">
  <label>ユーザー名<input type="text" name="username" required></label>
  <label>メール（任意）<input type="email" name="email"></label>
  <label>パスワード<input type="password" name="password" required></label>
  <label>パスワード（確認）<input type="password" name="password2" required></label>
  <p><button type="submit">登録する</button></p>
</form>
</body></html>
