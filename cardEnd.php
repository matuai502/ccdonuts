<?php
// 共通初期化
require_once __DIR__ . '/app/bootstrap.php';
$dbh = dbh();

// パンくず
$breadcrumb = [
      ['label' => 'TOP', 'href' => 'index.php'],
      ['label' => '購入確認', 'href' => 'checkout.php'],
      ['label' => 'カード情報', 'href' => 'cardForm.php'],
      ['label' => '情報確認', 'href' => 'cardFormOutput.php'],
      ['label' => '登録完了'],
];
    // 表示用
    $userName   = $_SESSION['user']['name'] ?? 'ゲスト';
    $card       = $_SESSION['card'];
    $last4      = substr($card['cardNumber'], -4);
require 'head.php'; ?>
<title>C.C.Donuts｜カード情報登録完了</title>
</head>
<?php require 'header.php'; ?>

<main>
  <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
  <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
    <div class="outputCon">
      <div class="formTitle"><h4>カード情報登録完了</h4>
      <div class="outputBox">
        <p>支払い情報登録が完了しました。</p>
        <p>続けて購入確認ページへお進みください。</p>
      </div>

      <div class="outConnav">
        <a href="checkEnd.php">購入確認ページへすすむ</a>
      </div>
    </div>
</main>

<?php require 'footer.php'; ?>

