<?php
    // 共通初期化（セッション・関数・DB接続など）
    require_once __DIR__ . '/app/bootstrap.php';

    // ===== DB接続 =====
    $dbh = dbh();

    // ===== パンくず =====
    $breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => '商品一覧', 'href' => 'products.php'],];
    // ===== 商品一覧を取得 =====
    $sql_top = 'SELECT * FROM products ORDER BY id ASC LIMIT 6';
    $stmt_top = $dbh->query($sql_top);
    $products_top = $stmt_top->fetchAll(PDO::FETCH_ASSOC);

    // ===== 下段：7番以降 =====
    $sql_bottom = 'SELECT * FROM products ORDER BY id ASC LIMIT 6 OFFSET 6';
    $stmt_bottom = $dbh->query($sql_bottom);
    $products_bottom = $stmt_bottom->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require 'head.php'; ?>
<title>C.C.Donuts|商品一覧</title>
</head>
<?php require 'header.php'; ?>
<main>  
        <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
        <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
    <h3 class="productsTitle">商品一覧</h4>
    <h4>メインメニュー</h4>
    <section class="productsSec">
        <div class="rankBox">
            <?php foreach ($products_top as $item): ?>
                <div class="rank" id="rank<?php echo htmlspecialchars($item['id']); ?>">
                    <div class="ccdImg">
                            <a href="item.php?id=<?php echo htmlspecialchars($item['id']); ?>">
                                <img src="images/products<?php echo htmlspecialchars($item['id']); ?>.jpg" 
                                    alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </a>        
                    </div>
                    <p class="ccdName">
                        <a href="item.php?id=<?php echo htmlspecialchars($item['id']); ?>">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </a>    
                    </p>
                    <p class="ccdPlice">税込 ￥<?php echo number_format($item['price']); ?></p>
                    <form action="cart.php" method="post">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit">カートに入れる</button>
                    </form>
                </div>
        <?php endforeach; ?>
    </div>
  </section>

    <h4>バラエティーセット</h4>
    <section class="productsSec">
        <div class="rankBox">
            <?php foreach ($products_bottom as $item): ?>
                <div class="rank" id="rank<?php echo htmlspecialchars($item['id']); ?>">
                    <div class="ccdImg">
                        <a href="item.php?id=<?php echo htmlspecialchars($item['id']); ?>">
                            <img src="images/products<?php echo htmlspecialchars($item['id']); ?>.jpg" 
                            alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </a>    
                    </div>
                    <p class="ccdName">
                        <a href="item.php?id=<?php echo htmlspecialchars($item['id']); ?>">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </a>    
                    </p>
                    <p class="ccdPlice">税込 ￥<?php echo number_format($item['price']); ?></p>
                    <form action="cart.php" method="post">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                    <button type="submit">カートに入れる</button>
                    </form>

                </div>
            <?php endforeach; ?>
        </div>
  </section>
</main>
<?php require 'footer.php'; ?>
