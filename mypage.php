<?php
// 共通初期化
require_once __DIR__ . '/app/bootstrap.php';
$dbh = dbh();

// パンくず
$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'マイページ'],
];

// 未ログインならログインフォームへ
if (empty($_SESSION['user'])) {
    header('Location: loginForm.php');
    exit;
}

require 'head.php'; ?>
<title>C.C.Donuts｜マイページ</title>
</head>
<?php require 'header.php'; ?>

<main>
  <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
  <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
  <section class="mypageSec">
    <div class="formTitle"><h4>マイページ</h4>
    <div class="linkList">
      <a class="checkoutBtn" href="">購入確認へ</a>
      <a class="checkoutBtn" href="">カード情報登録へ</a>
      <a class="checkoutBtn" href="">会員情報の確認・修正</a>
    </div>
    <a class="checkoutBtn" href="logout.php">ログアウト</a>
  </section>
</main>

<?php require 'footer.php'; ?>

