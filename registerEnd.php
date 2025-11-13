<?php
// 共通初期化
require_once __DIR__ . '/app/bootstrap.php';
$dbh = dbh();

// パンくず
$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'ログイン', 'href' => 'loginForm.php'],
    ['label' => '会員登録', 'href' => 'registerForm.php'],
    ['label' => '入力確認', 'href' => 'registerOutput.php'],
    ['label' => '会員登録完了'],
];

    // registerOutput.php から渡されたデータを受け取る
    $name       = $_POST['name'] ?? '';
    $furigana   = $_POST['furigana'] ?? '';
    $postcode_a = $_POST['postcode_a'] ?? '';
    $postcode_b = $_POST['postcode_b'] ?? '';
    $address    = $_POST['address'] ?? '';
    $mail       = $_POST['mail'] ?? '';
    $password   = $_POST['password'] ?? '';

    // エラー判定用
    $error = '';
    $ok    = false;

    try {
        // ★ $pdo → $dbh に統一
        $dbh->beginTransaction();

        // メールアドレス重複チェック
        $stmt = $dbh->prepare('SELECT COUNT(*) FROM customers WHERE mail = ?');
        $stmt->execute([$mail]);
        if ($stmt->fetchColumn() > 0) {
            throw new RuntimeException('このメールアドレスは既に登録されています。');
        }

        // パスワードをハッシュ化（DBカラムは varchar(255) ）
        //$hashed = password_hash($password, PASSWORD_DEFAULT);

        // INSERT
        $sql = 'INSERT INTO customers(name, furigana, postcode_a, postcode_b, address, mail, password)
                VALUES (:name, :furigana, :postcode_a, :postcode_b, :address, :mail, :password)';
        $stmt = $dbh->prepare($sql);
        $stmt->execute([
            ':name'       => $name,
            ':furigana'   => $furigana,
            ':postcode_a' => (int)$postcode_a,
            ':postcode_b' => (int)$postcode_b,
            ':address'    => $address,
            ':mail'       => $mail,
            ':password'   => $password
            //':password'   => $hashed
        ]);

        if ($dbh->lastInsertId()) {
            $dbh->commit();
            $ok = true;
        } else {
            throw new RuntimeException('登録に失敗しました。');
        }

    } catch (Throwable $e) {
        // ★ $pdo → $dbh に統一
        if ($dbh->inTransaction()) $dbh->rollBack();
        $error = $e->getMessage();
    }

require 'head.php'; ?>
    <title>C.C.Donuts|会員登録完了</title>
</head>
<?php require 'header.php'; ?>
<main>
    <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
    <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
    <?php if (!$ok): ?>
        <div class="outputCon">
            <div class="formTitle"><h4>エラー</h4>
            <div class="outputBox">
                <p><?php echo htmlspecialchars($error ?: '登録に失敗しました。', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="backNav">
                <a class="formBtn" href="registerForm.php">戻る</a>
            </div>
        </div>
    <?php else: ?>
        <div class="outputCon">
            <div class="formTitle"><h4>入力確認</h4>
            <div class="outputBox">
                <p>会員登録が完了しました。</p>
                <p>ログインページへお進みください。</p>
            </div> 
            <div class="outConnav">     
                <a href="cardForm.php">クレジットカード登録へすすむ</a>
                <a href="checkout.php">購入確認ページへすすむ</a>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php require 'footer.php'; ?>

