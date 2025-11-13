<?php
    // 共通初期化（セッション開始・DB・関数読み込み）
    require_once __DIR__ . '/app/bootstrap.php';

    // ===== DB接続 =====
    $dbh = dbh();
// ===== パンくず =====
$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => '商品一覧', 'href' => 'products.php'],
    ['label' => '商品詳細'], // 末尾はリンクなし
]; 
// ===== URLパラメータでID取得 =====
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '商品が見つかりません。';
    exit;
}
$id = (int) $_GET['id'];

// ===== 商品を1件だけ取得 =====
$sql = 'SELECT * FROM products WHERE id = ?';
$stmt = $dbh->prepare($sql);
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo '該当する商品がありません。';
    exit;
}
?>

<?php require 'head.php'; ?>
<title>C.C.Donuts|商品詳細|<?php echo htmlspecialchars($product['name']); ?></title>
</head>
<?php require 'header.php'; ?>
<main>  
    <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
    <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
  <section id="itemSec" class="itemSec">
    <div class="itemCon">
        <div class="itemImg">
            <img src="images/products<?php echo htmlspecialchars($product['id']); ?>.jpg" 
                alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="itemBox">
            <p class="itemName"><?php echo htmlspecialchars($product['name']); ?></p>
            <p class="itemText"><?php echo nl2br(htmlspecialchars($product['introduction'])); ?></p>
            <p class="itemPlice">税込 ￥<?php echo number_format($product['price']); ?></p>

            <div class="itemAct">
                <form action="cart.php" method="post">
                    <!-- 追加に必要なhidden -->
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">

                    <div class="itemCount">
                        <input type="number" id="quantity" name="quantity" value="1" min="1">
                        <span>個</span>
                    </div>

                    <button type="submit">カートに入れる</button>
                </form>
                <button class="productFav" type="button" aria-label="お気に入りに追加"></button>
            </div>
        </div>
    </div>    
  </section>
</main>

<?php require 'footer.php'; ?>


    