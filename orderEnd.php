<?php
    require_once __DIR__ . '/app/bootstrap.php';

    $dbh = dbh();
    // purchaseEnd.php  購入完了ページ（表示専用／状態変更なし）
    $userName = $_SESSION['user']['name'] ?? 'ゲスト';
    // パンくず
    $breadcrumb = [
        ['label' => 'TOP', 'href' => 'index.php'],
        ['label' => '購入確認', 'href' => 'checkout.php'],
        ['label' => '購入完了'],
    ];

require 'head.php';?>
    <title>C.C.Donuts|購入完了</title>
</head>
<?php require 'header.php'; ?>

<main>
    <!-- パンくず -->
    <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
    <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
    <div class="formTitle"><h4>ご購入完了</h4></div>
     <div class="outputBox">
        <p>ご購入いただきありがとうございます。</p>
        <p>今後ともご愛顧のほど、宜しくお願いいたします。</p>
    </div> 
    <div class="outConnav">   
        <a href="index.php">TOPページへすすむ</a>
    </div>    
</main>

<?php require 'footer.php'; ?>
