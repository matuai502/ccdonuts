
<?php
// 共通初期化（セッション開始・関数・PDOなど）
require_once __DIR__ . '/app/bootstrap.php';

// ===== DB接続 =====
$dbh = dbh();

// ===== パンくず =====
//$breadcrumb = [['label' => 'TOP', 'href' => 'index.php'],]; 

// ===== ランキング（上位3商品） =====
$sql_rank = 'SELECT * FROM products ORDER BY id ASC LIMIT 6';
$stmt_rank = $dbh->query($sql_rank);
$ranks = $stmt_rank->fetchAll(PDO::FETCH_ASSOC);

// ===== 新商品（is_new=1） =====
$sql_new = 'SELECT * FROM products WHERE is_new = 1 LIMIT 1';
$stmt_new = $dbh->query($sql_new);
$new_product = $stmt_new->fetch(PDO::FETCH_ASSOC);
?>

<?php require 'head.php'; ?>
<title>C.C.Donuts | トップページ</title>
</head>
    <?php require 'header.php'; ?>
  <main>  
    <!--<p class="guest"><//?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>-->
    <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr> 
    <div class="heroImg"></div>    
    <!-- ===== 新商品セクション ===== -->
    <section class="topSec">
        <div class="topBox">
            <div class="new">
                <?php if ($new_product): ?>
                <a href="item.php?id=<?php echo htmlspecialchars($new_product['id']); ?>">
                    <img src="images/products<?php echo htmlspecialchars($new_product['id']); ?>.jpg"
                        alt="<?php echo htmlspecialchars($new_product['name']); ?>">
                    <span>新商品</span>
                    <p>サマーシトラス</p>
                </a>
                <?php else: ?>
                <p>新商品は現在ありません</p>
                <?php endif; ?>
            </div>
            <div class="life"><p>ドーナツのある生活</p></div>
        </div>
        <a href="products.php" class=products><p class=burner>商品一覧</p></a>
    </section>
    <section id="philosophySec" class="philosophySec">  
                <div class="philBox">
                    <p class="philText">philosophy</p>
                    <p>私たちの信念</P>
                    <p class="philText2">"Creating Connections"</P>
                    <p>「ドーナツでつながる」</p>
                </div>    
    </section>              
    <!-- ===== ランキングセクション ===== -->
    <section class="popularSec">
    <h3 class="rankTitle">人気ランキング</h3>
    <div class="rankBox">
        <?php foreach ($ranks as $rank): ?>
        <div class="rank" id="rank<?php echo htmlspecialchars($rank['id']); ?>">

            <!-- ランクNoは画像の上に出したいならここ（位置変更） -->
            <div class="rankNo"><?php echo htmlspecialchars($rank['id']); ?></div>

            <div class="ccdImg">
            <a href="item.php?id=<?php echo htmlspecialchars($rank['id']); ?>">
                <img src="images/products<?php echo htmlspecialchars($rank['id']); ?>.jpg"
                    alt="<?php echo htmlspecialchars($rank['name']); ?>">
            </a>
            </div>

            <p class="ccdName"><?php echo htmlspecialchars($rank['name']); ?></p>
            <p class="ccdPlice">税込 ￥<?php echo number_format($rank['price']); ?></p>

            <!-- カートに入れるボタン-->
            <form action="cart.php" method="post">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= (int)$rank['id'] ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit">カートに入れる</button>
            </form>

        </div>
        <?php endforeach; ?>
    </div>
    </section>

    </main>

    <?php require 'footer.php'; ?>

