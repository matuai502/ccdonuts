<?php
// 共通初期化
require_once __DIR__ . '/app/bootstrap.php';
$dbh = dbh();

// パンくず
$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'ログイン', 'href' => 'loginForm.php'],
    ['label' => '会員登録'],
];
require 'head.php'; ?>
    <title>C.C.Donuts|会員登録</title>
</head>
<?php require 'header.php'; ?>
<main>
    <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
    <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
    <div class="formTitle"><h4>会員登録</h4></div>
    <form action="registerOutput.php" method="post" class="registerForm">

        <div class="formGroup">
            <label for="username">お名前<span>（必須）</span></label>
            <input type="text" id="username" name="name" placeholder="ドーナツ太郎" required>
        </div>

        <div class="formGroup">
            <label for="kana">お名前（フリガナ）<span>（必須）</span></label>
            <input type="text" id="kana" name="furigana" placeholder="ドーナツタロウ" required>
        </div>

        <div class="formGroup">
            <label for="postal_a">郵便番号<span>（必須）</span></label>
            <div class="postalBox">
                <input type="text" id="postal_a" name="postcode_a" inputmode="numeric" pattern="[0-9]{3}" placeholder="123" required>
                <input type="text" id="postal_b" name="postcode_b" inputmode="numeric" pattern="[0-9]{4}" placeholder="1234" required>
            </div>
        </div>

        <div class="formGroup">
            <label for="address">住所<span>（必須）</span></label>
            <input type="text" id="address" name="address" placeholder="千葉県〇〇市中央1-1-1" required>
        </div>

        <div class="formGroup">
            <label for="mail">メールアドレス<span>（必須）</span></label>
            <input type="mail" id="mail" name="mail" placeholder="123@gmail.com" required>
        </div>

        <div class="formGroup">
            <label for="mail_check">メールアドレス確認用<span>（必須）</span></label>
            <input type="mail" id="mail_check" name="mail_check" placeholder="123@gmail.com" required>
        </div>

        <div class="formGroup">
            <label for="password">パスワード<span>（必須）</span></label>
            <span>半角英数字8文字以上20文字以内で入力してください。※記号の使用はできません</span>
            <input type="password" id="password" name="password" minlength="8" maxlength="20" pattern="[a-zA-Z0-9]{8,20}" required>
        </div>

        <div class="formGroup">
            <label for="password_check">パスワード確認用<span>（必須）</span></label>
            <input type="password" id="password_check" name="password_check" minlength="8" maxlength="20" pattern="[a-zA-Z0-9]{8,20}" required>
        </div>

        <div class="formActions">
            <button class="formBtn" type="submit" name="register">入力確認する</button>
        </div>
    </form>
</main>
<?php require 'footer.php'; ?>
