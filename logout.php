<?php
// 共通初期化
require_once __DIR__ . '/app/bootstrap.php';
$dbh = dbh();

// パンくず
$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'マイページ', 'href' => 'mypage.php'],
    ['label' => 'ログアウト'],
];

// ===== ログアウト処理 =====
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $p['path'], $p['domain'], $p['secure'], $p['httponly']
    );
}

session_destroy();

// ===== 表示部分 =====
require 'head.php'; ?>
<title>C.C.Donuts｜ログアウト完了</title>
</head>
<?php require 'header.php'; ?>
  <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
  <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
<main>
 <div class="outputCon">
    <div class="formTitle"><h4>ログアウトしました</h4></div>
    <div class="outputBox">
      <p>C.C.Donutsをご利用いただき<br>ありがとうございました。</p>
      <p>またのご来店をお待ちしております。</p>
    </div> 
    <div class="outConnav">
      <a href="loginForm.php" class="checkoutBtn">再ログイン</a>
      <a href="index.php" class="checkoutBtn" >トップページへ戻る</a>
    </div>
  </div>
</main>

<?php require 'footer.php'; ?>
