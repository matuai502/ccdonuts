<?php
    require_once __DIR__ . '/app/bootstrap.php';
    $dbh = dbh();
    
    $userName = $_SESSION['user']['name'] ?? 'ゲスト';

    $breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => '購入確認', 'href' => 'checkout.php'],
    ['label' => '購入確認'],
    ];

    // カート取得（空なら戻す）
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) { header('Location: cart.php'); exit; }

    // ★削除：ここにあった「new PDO(...);」の生PDO接続は二重接続になるので削除
    // （上で $dbh = dbh(); 済みのため）

    // 互換吸収
    $needIds=[]; $items=[];
    $assocIdQty = (!empty($cart) && array_keys($cart)!==range(0,count($cart)-1) && is_numeric(array_key_first($cart)));

    if ($assocIdQty) {
    foreach($cart as $pid=>$qty){
        $pid=(int)$pid; $qty=(int)$qty;
        if($pid>0 && $qty>0) $needIds[$pid]=($needIds[$pid]??0)+$qty;
    }
    } else {
    foreach($cart as $row){
        $qty=(int)($row['qty'] ?? $row['quantity'] ?? 0);
        $id = $row['product_id'] ?? $row['id'] ?? ($row['product']['id'] ?? null);
        $name  = $row['name']  ?? ($row['product']['name']  ?? null);
        $price = $row['price'] ?? ($row['product']['price'] ?? null);

        if($qty<=0 || $id===null) continue;

        if($name!==null && $price!==null){
        $items[]=['id'=>(int)$id,'name'=>(string)$name,'price'=>(int)$price,'qty'=>$qty];
        }else{
        $needIds[(int)$id]=($needIds[(int)$id]??0)+$qty;
        }
    }
    }

    // DB補完（↑で作った $dbh をそのまま使う）
    if(!empty($needIds)){
    $ids=array_keys($needIds);
    $ph=implode(',',array_fill(0,count($ids),'?'));
    $st=$dbh->prepare("SELECT id,name,price FROM products WHERE id IN ($ph)");
    foreach($ids as $i=>$pid){ $st->bindValue($i+1,$pid,PDO::PARAM_INT); }
    $st->execute();
    $map=[];
    foreach($st->fetchAll(PDO::FETCH_ASSOC) as $p){ $map[(int)$p['id']]=['name'=>$p['name'],'price'=>(int)$p['price']]; }
    foreach($needIds as $pid=>$qty){
        if(isset($map[$pid])) $items[]=['id'=>$pid,'name'=>$map[$pid]['name'],'price'=>$map[$pid]['price'],'qty'=>$qty];
    }
    }

    // 合計
    $itemsCount=0; $total=0;
    foreach($items as $it){ $itemsCount+=$it['qty']; $total+=$it['price']*$it['qty']; }

    /**
     * 1) 入力情報の“正規化”
     *   - $_SESSION['shipping'] が無い/足りない場合は DB から補完
     *   - 郵便番号は 3桁 + 4桁（postcode_a/postcode_b や zip1/zip2）を 123-4567 形式に
     */

    // まず shipping の素（前ページで入れてる想定のセッション）を拾う
    $src = $_SESSION['shipping']
        ?? $_SESSION['address']
        ?? ($_SESSION['order']['shipping'] ?? []);

    // ログイン済みなら DB でも補完（customers: id, name, postcode_a, postcode_b, address）
    if (
        (empty($src['name']) || empty($src['address']) || empty($src['postal'])) &&
        !empty($_SESSION['user']['id'])
    ) {
        try {
            // ★ここも上の $dbh を再利用（再接続しない）
            $st = $dbh->prepare('SELECT name, postcode_a, postcode_b, address FROM customers WHERE id = ?');
            $st->execute([$_SESSION['user']['id']]);
            if ($row = $st->fetch(PDO::FETCH_ASSOC)) {
                // 空のとこだけ埋める（セッション優先）
                $src['name']    = $src['name']    ?? ($row['name'] ?? '');
                $src['address'] = $src['address'] ?? ($row['address'] ?? '');
                if (empty($src['postal']) && isset($row['postcode_a'], $row['postcode_b'])) {
                    $src['postal'] = sprintf('%03d-%04d', (int)$row['postcode_a'], (int)$row['postcode_b']);
                }
            }
        } catch (Throwable $e) {
            // 失敗しても画面は続行（ログに吐くならここ）
        }
    }

    // POST直渡しのときの保険（zip1+zip2 / postcode_a+postcode_b）
    if (empty($src['postal'])) {
        $zip1 = $src['zip1'] ?? $_POST['zip1'] ?? $_POST['postcode_a'] ?? null;
        $zip2 = $src['zip2'] ?? $_POST['zip2'] ?? $_POST['postcode_b'] ?? null;
        if ($zip1 !== null && $zip2 !== null) {
            $src['postal'] = sprintf('%03d-%04d', (int)$zip1, (int)$zip2);
        }
    }

    // 最終的に画面で使う統一キー
    $shipping = [
        'name'    => $src['name']    ?? ($src['username'] ?? $src['recipient'] ?? ''),
        'postal'  => $src['postal']  ?? '',
        'address' => $src['address'] ?? implode('', array_filter([
            $src['pref'] ?? $src['prefecture'] ?? '',
            $src['city'] ?? '',
            $src['ward'] ?? '',
            $src['town'] ?? '',
            $src['street'] ?? $src['addr'] ?? '',
            $src['building'] ?? $src['bldg'] ?? '',
        ])),
    ];

    // 2) 支払い情報の“正規化”
    //   - $_SESSION['payment'] or $_SESSION['card'] から method/brand を抽出
    $pay = $_SESSION['payment'] ?? $_SESSION['card'] ?? [];
    $paymentMethod = $pay['method'] ?? 'クレジットカード';
    $paymentBrand  = $pay['cardtype']  ?? $pay['card_brand'] ?? $pay['brand_name'] ?? '';

    // 3) 画面表示に使うユーザー名（ゲスト対策）
    $userName = $_SESSION['user']['name'] ?? 'ゲスト';

require 'head.php'; ?>
<title>C.C.Donuts｜ご購入確認</title>
</head>
<?php require 'header.php'; ?>
<main>
  <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
  <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>

  <section class="checkoutSec">
    <div class="formTitle"><h4>ご購入確認</h4></div>
    <div class="checkoutCon">
      <h5>ご購入商品</h5>
      <?php if (empty($items)): ?>
        <p>カートに商品がありません。</p>
      <?php else: foreach ($items as $it): $sum=$it['price']*$it['qty']; ?>
      <div class="checkoutBox">
        <p><span>商品名</span><?php echo htmlspecialchars($it['name'],ENT_QUOTES,'UTF-8'); ?></p>
        <p><span>数量</span><?php echo (int)$it['qty']; ?>点</p>
        <p><span>合計金額</span>税込 ￥<?php echo number_format($sum); ?></p>
      </div>  
      <?php endforeach; ?>
      <div class="checkoutBoxCount">
        <p><span>合計数量</span><?php echo $itemsCount; ?>点</p>
        <p><span>合計金額</span>税込 ￥<?php echo number_format($total); ?></p>
      <?php endif; ?>
    </div>
    <h5>お届け先</h5>
    <div class="checkoutBox"> 
      <p><span>お名前</span><?php echo htmlspecialchars($shipping['name'] ?: '—', ENT_QUOTES,'UTF-8'); ?></p>
      <p><span>郵便番号</span><?php echo htmlspecialchars($shipping['postal'] ?: '—', ENT_QUOTES,'UTF-8'); ?></p>
      <p><span>住所</span><?php echo htmlspecialchars($shipping['address'] ?: '—', ENT_QUOTES,'UTF-8'); ?></p>
    </div>
    <h5>お支払い方法</h5>    
    <div class="checkoutBox">
      <p><span>お支払い</span><?php echo htmlspecialchars($paymentMethod, ENT_QUOTES, 'UTF-8'); ?></p>
      <p><span>ブランド</span><?php echo htmlspecialchars($paymentBrand ?: '—', ENT_QUOTES,'UTF-8'); ?></p>
    </div>

    <form action="orderEnd.php" method="post" class="registerForm">
        <button class="formBtn" type="submit">購入を確定する</button>
    </form>
    <div class="backNav">
      <a href="cart.php">カートへ戻る</a>
      </div>  
  </section>
</main>
<?php require 'footer.php'; ?>
