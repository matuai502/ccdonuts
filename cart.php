<?php
// 共通初期化（セッション・関数・DB）
require_once __DIR__ . '/app/bootstrap.php';

$dbh = dbh();

$breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'カート'],
]; 
// -----------------------------
// 受け取り：追加 / 更新 / 削除
// -----------------------------
// 追加：products.phpやitem.phpから POST: product_id, quantity
if (isset($_POST['action']) && $_POST['action'] === 'add') {
  $pid = (int)($_POST['product_id'] ?? 0);
  $qty = max(1, (int)($_POST['quantity'] ?? 1));
  if ($pid > 0) {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + $qty; // 加算
  }
  // 追加後に自分のページへ（F5で二重送信防止）
  header('Location: cart.php');
  exit;
}

// 数量再計算：POST: update_id, update_qty
if (isset($_POST['action']) && $_POST['action'] === 'update') {
  $pid = (int)($_POST['update_id'] ?? 0);
  $qty = max(1, (int)($_POST['update_qty'] ?? 1));
  if (isset($_SESSION['cart'][$pid])) {
    $_SESSION['cart'][$pid] = $qty;
  }
  header('Location: cart.php');
  exit;
}

// 削除：POST: remove_id
if (isset($_POST['action']) && $_POST['action'] === 'remove') {
  $pid = (int)($_POST['remove_id'] ?? 0);
  unset($_SESSION['cart'][$pid]);
  header('Location: cart.php');
  exit;
}

// -----------------------------
// 表示用データ作成
// -----------------------------
$cart = $_SESSION['cart'] ?? [];

$items = [];
$total_qty = 0;
$total_price = 0;

if (!empty($cart)) {
  // IN句で一気に取得
  $ids = array_keys($cart);
  $placeholders = implode(',', array_fill(0, count($ids), '?'));
  $stmt = $dbh->prepare("SELECT * FROM products WHERE id IN ($placeholders) ORDER BY id ASC");
  $stmt->execute($ids);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  foreach ($rows as $row) {
    $pid = (int)$row['id'];
    $qty = (int)$cart[$pid];
    $price = (int)$row['price'];
    $subtotal = $price * $qty;

    $items[] = [
      'id' => $pid,
      'name' => $row['name'],
      'price' => $price,
      'qty' => $qty,
      'subtotal' => $subtotal,
      'img' => "images/products{$pid}.jpg",
      'intro' => $row['introduction'],
    ];
    $total_qty += $qty;
    $total_price += $subtotal;
  }
}
?>

<?php require 'head.php'; ?>
    <title>C.C.Donuts|カート</title>
</head>
<?php require 'header.php'; ?>
<main>  
  <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
  <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
  <!-- 合計ボックス（上） -->
  <section class="cartSummary">
    <div class="cartSummaryBox">
      <p>現在　商品<?php echo (int)$total_qty; ?>点</p>
      <p>ご注文小計：税込 <span>￥<?php echo number_format($total_price); ?></span></p>
      <form action="checkout.php" method="post">
      <button type="submit" class="cartPrimaryBtn" <?php echo $total_qty ? '' : 'disabled'; ?>>購入手続きへ進む</button>
      </form>
    </div>
  </section>

  <!-- カート一覧 -->
  <section class="cartSec">
    <?php if (empty($items)): ?>
      <p class="cartEmpty">カートは空です</p>
    <?php else: ?>
      <div class="cartList">
        <?php foreach ($items as $it): ?>
          <article class="cartItem">
            <div class="cartItemImg">
              <a href="item.php?id=<?php echo htmlspecialchars($it['id']); ?>">
                <img src="<?php echo htmlspecialchars($it['img']); ?>" alt="<?php echo htmlspecialchars($it['name']); ?>">
              </a>
            </div>
            <div class="cartItemBody">
                <p class="cartItemName"><?php echo htmlspecialchars($it['name']); ?></p>
                <div class="cartItemAct">
                    <p class="cartItemPrice">税込 ￥<?php echo number_format($it['price']); ?></p>
                    <!-- 数量更新 -->
                    <form action="cart.php" method="post" class="cartQtyForm">
                        <div class="cartCount">
                            <label for="qty_<?php echo $it['id']; ?>">数量</label>
                            <input type="number" id="qty_<?php echo $it['id']; ?>" name="update_qty" value="<?php echo (int)$it['qty']; ?>" min="1">
                            <span>個</span>
                        </div>    
                        <input type="hidden" name="update_id" value="<?php echo (int)$it['id']; ?>">
                        <input type="hidden" name="action" value="update">
                        <button type="submit" class="cartSecondaryBtn">再計算</button>
                    </form>
                </div>
                <!-- 削除 -->
                <form action="cart.php" method="post" class="cartRemoveForm">
                  <input type="hidden" name="remove_id" value="<?php echo (int)$it['id']; ?>">
                  <input type="hidden" name="action" value="remove">
                  <button type="submit" class="cartRemoveBtn">削除する</button>
                </form>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- 合計ボックス（下） -->
  <section class="cartSummary">
    <div class="cartSummaryBox">
      <p>現在　商品<?php echo (int)$total_qty; ?>点</p>
      <p>ご注文小計：税込 <span>￥<?php echo number_format($total_price); ?></span></p>
      <form action="checkout.php" method="post">
        <button type="submit" class="cartPrimaryBtn" <?php echo $total_qty ? '' : 'disabled'; ?>>購入手続きへ進む</button>
      </form>
    </div>
    <a href="products.php" class="cartLinkBtn">買い物を続ける</a>
  </section>
</main>

<?php require 'footer.php'; ?>



