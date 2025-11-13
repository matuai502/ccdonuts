<?php
// 共通初期化
require_once __DIR__ . '/app/bootstrap.php';
$dbh = dbh();

// パンくず
$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'ログイン'],
];
require 'head.php'; ?>
    <title>C.C.Donuts|ログインフォーム</title>
</head>
    <?php require 'header.php'; ?>
    <main>
        <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
        <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
        <div class="formTitle"><h4>ログイン</h4></div>
        <form action="loginOutput.php" method="post" class="loginCon">
            <div class="loginForm">
                <div class="formGroup">
                    <label for="mail">メールアドレス</label>
                    <input type="mail" id="mail" name="mail"placeholder="123@gmail.com" required>
                </div>
                <div class="formGroup">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="password"placeholder="半角英数字8文字以上20文字以内" required>
                </div>
            </div>
            <div class="formActions">
                <button class="formBtn" type="submit" name="login">ログインする</button>
            </div>
        </form>
        <div class="outConnav">     
            <a href="registerForm.php"> <p>会員登録はこちら</p></a>
        </div>    
</main>        
    <?php require 'footer.php'; ?>
