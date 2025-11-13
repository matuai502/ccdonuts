<?php
  // 共通初期化
  require_once __DIR__ . '/app/bootstrap.php';
  $dbh = dbh();

  // パンくず
  $breadcrumb = [
      ['label' => 'TOP', 'href' => 'index.php'],
      ['label' => '購入確認', 'href' => 'checkout.php'],
      ['label' => 'カード情報', 'href' => 'cardForm.php'],
      ['label' => '情報確認'],
];

    // フォームから受け取り（フォームのnameと1対1で合わせる）
    $cardname     = $_POST['cardname']     ?? '';
    $cardNumber   = $_POST['cardNumber']   ?? '';
    $cardtype     = $_POST['cardtype']     ?? '';
    $expiryMonth  = $_POST['expiryMonth']  ?? '';
    $expiryYear   = $_POST['expiryYear']   ?? '';
    $cvc          = $_POST['cvc']          ?? '';

    // 未入力チェック
    if (
        $cardname === '' ||
        $cardNumber === '' ||
        $cardtype === '' ||
        $expiryMonth === '' ||
        $expiryYear === '' ||
        $cvc === ''
    ) {
      require 'head.php'; ?>
          <title>C.C.Donuts|入力不備</title>
          </head>
          <?php require 'header.php'; ?>
          <main>
              <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
              <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
              <div class="formTitle"><h4>入力エラー</h4></div>
              <div class="outputBox">
                  <p>入力に不備があります。</p>
              </div>
              <div class="backNav"> 
                <a href="cardForm.php">クレジットカード入力へ戻る</a>
              </div>
          </main>
          <?php require 'footer.php'; ?>
      <?php exit; }

          // 確認画面用にセッションへ保存（キー名も統一）
          $_SESSION['card'] = [
              'cardname'    => $cardname,
              'cardNumber'  => $cardNumber,
              'cardtype'    => $cardtype,
              'expiryMonth' => $expiryMonth,
              'expiryYear'  => $expiryYear,
              'cvc'         => $cvc,
          ];

require 'head.php'; ?>
<title>C.C.Donuts｜カード入力情報確認</title>
</head>
<?php require 'header.php'; ?>

<main>
  <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
  <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
  <section class="cardConfirmSec">
    <div class="formTitle"><h4>入力情報確認</h4></div>

    <div class="registerForm">
      <p>お名前<span class="formLine"><?php echo htmlspecialchars($cardname, ENT_QUOTES, 'UTF-8'); ?></span></p>     
      <p>カード番号<span class="formLine"><?php echo $cardNumber; ?></span></p>
      <p>カード会社<span class="formLine"><?php echo htmlspecialchars($cardtype, ENT_QUOTES, 'UTF-8'); ?></span></p>
      <p>有効期限<span class="formLine"><?php echo htmlspecialchars($expiryMonth, ENT_QUOTES, 'UTF-8'); ?> / <?php echo htmlspecialchars($expiryYear, ENT_QUOTES, 'UTF-8'); ?></span></p>
      <p>セキュリティコード<span class="formLine"><?php echo $cvc; ?></span></p>
    </div>  

    <form action="cardEnd.php" method="post"class="registerForm">
      <button class="formBtn" type="submit" >登録する</button>
    </form>

    <div class="backNav">
      <button class="formBtn" type="button" onclick="history.back()">入力フォームへ戻る</button>
    </div>
  </section>
</main>

<?php require 'footer.php'; ?>
