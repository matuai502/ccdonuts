<?php
// 共通初期化
require_once __DIR__ . '/app/bootstrap.php';
$dbh = dbh();

// ログイン中ユーザー名（表示だけに使う）
$customer_name = $_SESSION['user']['name'] ?? 'ゲスト';

// パンくず
$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => '購入確認', 'href' => 'checkout.php'],
    ['label' => 'カード情報入力'],
];
require 'head.php'; ?>
<meta name="robots" content="noindex">
    <title>C.C.Donuts|カード情報入力</title>
</head>

<?php require 'header.php'; ?>
    <main>
        <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
        <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
        <div class="formTitle"><h4>カード情報登録</h4></div>
        <form action="cardFormOutput.php" method="post" class="cardForm">
            <div class="formGroup">
                <label for="cardname">お名前<span>（必須）</span></label>
                <input type="text" id="cardname" name="cardname">
            </div>

            <div class="formGroup">
                <label for="cardNumber">カード番号<span>（必須）</span></label>
                <input type="text" id="cardNumber" name="cardNumber">
            </div>

            <div class="formGroup">
                <p>カード会社<span>（必須）</span></p>
                <div class="radioGroup">
                    <label>
                        <input type="radio" name="cardtype" value="JCB" required> JCB
                    </label>
                    <label>
                        <input type="radio" name="cardtype" value="Visa"> Visa
                    </label>
                    <label>
                        <input type="radio" name="cardtype" value="Mastercard"> Mastercard
                    </label>
                </div>
            </div>

            <div class="formGroup">
                <label for="expiryMonth">有効期限<span>（必須）</span></label>
                <div class="expiry"><input type="text" id="expiryMonth" name="expiryMonth" placeholder="MM"><span>月</span></div>
                <div class="expiry"><input type="text" id="expiryYear" name="expiryYear" placeholder="YY"><span>年</span></div>
            </div>

            <div class="formGroup">
                <label for="cvc">セキュリティコード<span>（必須）</span></label>
                <input type="text" id="cvc" name="cvc">
            </div>

            <div class="formActions"> 
                <p style="color: red; text-align: center; font-weight: bold;">当サイトは模擬サイトですので、実際の情報は絶対に登録しないでください</p>
                <button class="formBtn" type="submit" name="register">入力確認する</button>
            </div>
        </form>
    </main>        
<?php require 'footer.php'; ?>
