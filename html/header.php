<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
?>
<div class="header">
  <h1><a href="/" style="text-decoration:none;color:inherit;">ナナマート</a></h1>
  <nav>
    <a href="/popular.php">人気順</a>
    <a href="/category.php?cat=おにぎり">おにぎり</a>
    <a href="/category.php?cat=惣菜">惣菜</a>
    <a href="/category.php?cat=スイーツ">スイーツ</a>
    <a href="/category.php?cat=ドリンク">ドリンク</a>
    <a href="/category.php?cat=お菓子">お菓子</a>
    <?php if (!empty($_SESSION['user'])): ?>
      <?php if (!empty($_SESSION['user']['is_admin'])): ?>
        <a href="/add_product.php">新商品追加</a>
      <?php endif; ?>
      <span class="badge">ようこそ <?= htmlspecialchars($_SESSION['user']['username'],ENT_QUOTES,'UTF-8') ?> さん</span>
      <a href="/logout.php">ログアウト</a>
    <?php else: ?>
      <a href="/register.php">新規登録</a>
      <a href="/login.php">ログイン</a>
    <?php endif; ?>
  </nav>
</div>
