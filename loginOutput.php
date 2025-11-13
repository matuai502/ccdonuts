<?php
// 共通初期化
require_once __DIR__ . '/app/bootstrap.php';
$dbh = dbh();

// パンくず
$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'ログイン', 'href' => 'loginForm.php'],
    ['label' => 'ログイン結果'],
];

// ===== フォームからの値を取得 =====
$mail = $_POST['mail'] ?? '';
$password = $_POST['password'] ?? '';

// ===== 未入力チェック =====
if (empty($mail) || empty($password)) {
    echo 'メールアドレスとパスワードを入力してください。';
    echo '<br><a href="../loginForm.php">ログインページへ戻る</a>';
    exit;
}

// ===== customersテーブルから照合 =====
$sql = 'SELECT * FROM customers WHERE mail = ? AND password = ?';
$stmt = $dbh->prepare($sql);
$stmt->execute([$mail, $password]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

// ===== 結果判定 =====
if ($userData) {
    // =============================
    // ✅ ログイン成功：セッション登録
    // =============================
    $_SESSION['user'] = [
        'id'          => $userData['id'],
        'name'        => $userData['name'],
        'postcode_a'  => $userData['postcode_a'],
        'postcode_b'  => $userData['postcode_b'],
        'address'     => $userData['address'],
        'mail'        => $userData['mail']
    ];

    // ===== 表示部分（HTML構成） =====
    require 'head.php'; ?>
    <title>C.C.Donuts｜ログイン成功</title>
    </head>
    <?php require 'header.php'; ?>

    <main>
        <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
        <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
        <div class="outputCon">
            <div class="formTitle"><h4>ログイン完了</h4></div>
            <div class="outputBox">
                <p>ログインが完了しました</p>
                <p>引き続きお楽しみください。</p>
            </div> 
            <div class="outConnav">   
                <a href="checkout.php">購入確認ページへ進む</a><br>
                <a href="index.php">TOPページへ戻る</a>
            </div>    
        </div>
    </main>

    <?php require 'footer.php'; ?>
<?php
} else {
    // ===== 失敗時 =====
    require 'head.php'; ?>
    <title>C.C.Donuts｜ログインエラー</title>
    </head>
    <?php require 'header.php'; ?>
    <main>
        <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
        <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
        <div class="outputCon">
            <div class="formTitle"><h4>ログイン失敗しました</h4></div>
            <div class="outputBox">
                <p>メールアドレスまたはパスワードが違います。</p>
            </div> 
            <div class="backNav">
                <a href="loginForm.php">ログインページへ戻る</a>
            </div>
        </div>    
    </main>
    <?php require 'footer.php'; ?>
<?php
}
?>
