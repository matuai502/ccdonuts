<?php
    // =======================
    // 購入確認：checkout.php
    // =======================
    require_once __DIR__ . '/app/bootstrap.php';

    $dbh = dbh();
// ===== パンくず =====
    $breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'カート', 'href' => 'cart.php'],
    ['label' => '購入確認', 'href' => 'checkout.php'],
];
    // ---- ログイン中の名前・住所を取得（DB構造に合わせて）----
    $customer_name = !empty($_SESSION['user']['name']) ? $_SESSION['user']['name'] : 'ゲスト';
    // customersテーブルは postcode_a（3桁）と postcode_b（4桁）に分かれてる！
    $postal_a = $_SESSION['user']['postcode_a'] ?? 0;
    $postal_b = $_SESSION['user']['postcode_b'] ?? 0;
    $postal_code = sprintf('%03d-%04d', $postal_a, $postal_b); // ←ここで結合！

    $address = !empty($_SESSION['user']['address']) ? $_SESSION['user']['address'] : '千葉県○○市中央1-1-1';

    // ---- カートの中身（[product_id => quantity]）----
    $cart = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];

    // カートが空なら商品一覧へ案内
    if (empty($cart)) {
    require 'head.php'; ?>
        <title>C.C.Donuts｜購入確認</title>
    </head>
    <?php require 'header.php'; ?>
    <main>
        <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
        <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
        <div class="formTitle"><h4>ご購入確認</h4></div>
        <div class="outputBox">
            <p>カートが空です。</p>
        </div>
        <div class="backNav">
            <a href="products.php">商品一覧へ戻る</a>
        </div>
    </main>
    <?php require 'footer.php'; ?>
    <?php exit; }

   
    // ---- カート内の商品IDを使って products から取得 ----
    $productIds = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));

    $sql = "SELECT id, name, price FROM products WHERE id IN ($placeholders) ORDER BY id ASC";
    $stmt = $dbh->prepare($sql);
    $stmt->execute($productIds);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // rows を [id => row] に整形
    $products = [];
    foreach ($rows as $r) {
        $products[(int)$r['id']] = $r;
    }

    // ---- 表示用配列を作成（数量と小計を付与）----
    $displayItems = [];
    $totalQuantity = 0;
    $totalAmount   = 0;

    foreach ($cart as $pid => $qty) {
        $pid = (int)$pid;
        $qty = max(1, (int)$qty); // 最低1個

        if (!isset($products[$pid])) {
            // DBに存在しないIDがカートに混ざってた場合はスキップ
            continue;
        }
        $name  = $products[$pid]['name'];
        $price = (int)$products[$pid]['price'];
        $subtotal = $price * $qty;

        $displayItems[] = [
            'name'     => $name,
            'quantity' => $qty,
            'price'    => $price,
            'subtotal' => $subtotal,
        ];

        $totalQuantity += $qty;
        $totalAmount   += $subtotal;
    }
?>
<?php require 'head.php'; ?>
<title>C.C.Donuts｜購入確認</title>
</head>
<?php require 'header.php'; ?>

<main>
    <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
    <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
    <section class="checkoutSec">
    <div class="formTitle"><h4>ご購入確認</h4></div>
        <div class="checkoutCon">
            <h5>ご購入商品</h5>
            <?php foreach ($displayItems as $item): ?>
                <div class="checkoutBox">
                    <p><span>商品名</span><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><span>数量</span><?php echo (int)$item['quantity']; ?>個</p>
                    <p><span>合計金額</span>税込 ￥<?php echo number_format($item['price']); ?></p>
                </div>
            <?php endforeach; ?>
                <div class="checkoutBoxCount">
                    <p><span>合計数量</span><?php echo (int)$totalQuantity; ?>個</p>
                    <p><span>合計金額</span>税込 ￥<?php echo number_format($totalAmount); ?></p>
                </div>
            <h5>お届け先</h5> 
            <div class="checkoutBox">
                <p><span>お名前</span><?php echo htmlspecialchars($customer_name, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><span>郵便番号</span><?php echo htmlspecialchars($postal_code, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><span>住所</span><?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <h5>お支払方法</h5>  
            <div class="checkoutBoxbtn">
                <a href="cardForm.php">カード情報登録する</a>
                <p>カード情報登録がまだのお客様はこちらへお進みください。</p>
            </div>
        </div>
    </section>
</main>

<?php require 'footer.php'; ?>

