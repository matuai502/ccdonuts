<?php
  // 共通初期化
  require_once __DIR__ . '/app/bootstrap.php';
  $dbh = dbh();

  // パンくず
  $breadcrumb = [
    ['label' => 'TOP', 'href' => 'index.php'],
    ['label' => 'ログイン', 'href' => 'loginForm.php'],
    ['label' => '会員登録', 'href' => 'registerForm.php'],
    ['label' => '入力確認'],
];
	$input = [
	'name'           => $_POST['name'] ?? '',
	'furigana'       => $_POST['furigana'] ?? '',
	'postcode_a'     => $_POST['postcode_a'] ?? '',
	'postcode_b'     => $_POST['postcode_b'] ?? '',
	'address'        => $_POST['address'] ?? '',
	'mail'           => $_POST['mail'] ?? '',
	'mail_check'     => $_POST['mail_check'] ?? '',
	'password'       => $_POST['password'] ?? '',
	'password_check' => $_POST['password_check'] ?? '',
	];

	$errors = [];
	// 郵便番号（3桁 + 4桁）
	if (!preg_match('/^[0-9]{3}$/', $input['postcode_a'])) {
		$errors[] = '郵便番号(前)は3桁の数字で入力してください。';
	}
	if (!preg_match('/^[0-9]{4}$/', $input['postcode_b'])) {
		$errors[] = '郵便番号(後)は4桁の数字で入力してください。';
	}
	// メール形式
	if (!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $input['mail'])) {
		$errors[] = 'メールアドレスの形式が正しくありません。';
	}
	// パスワード（半角英数字8〜20文字）
	if (!preg_match('/^[a-zA-Z0-9]{8,20}$/', $input['password'])) {
		$errors[] = 'パスワードは半角英数字8〜20文字で入力してください。';
	}
	if ($input['mail'] !== $input['mail_check']) $errors[] = 'メールアドレスが一致しません。';
	if ($input['password'] !== $input['password_check']) $errors[] = 'パスワードが一致しません。';
?>
<?php require 'head.php'; ?>
    <title>C.C.Donuts|会員登録|入力確認</title>
</head>
<?php require 'header.php'; ?>
<main>
    <p class="pan"><?php require __DIR__ . '/app/breadcrumb.php'; ?></p><hr>
    <p class="guest"><?php require __DIR__ . '/app/loginStatus.php'; ?></p><hr>
    <div class="formTitle"><h4>入力確認</h4></div>

    <?php if ($errors): ?>
        <div class="outputBox">
            <ul>
                <?php foreach($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="backNav">
            <button class="formBtn" type="button" onclick="history.back()">前のページへ戻る</button>
        </div>
    <?php else: ?>
        <div class="registerForm">
            <p>お名前<span class="formLine"><?php echo htmlspecialchars($input['name']); ?></p>
            <p>お名前（フリガナ）<span class="formLine"><?php echo htmlspecialchars($input['furigana']); ?></span></p>
            <p>郵便番号<span class="formLine"><?php echo htmlspecialchars($input['postcode_a'].'-'.$input['postcode_b']); ?></span></p>
            <p>住所<span class="formLine"><?php echo htmlspecialchars($input['address']); ?></span></p>
            <p>メールアドレス<span class="formLine"><?php echo htmlspecialchars($input['mail']); ?></span></p>
			<p>メールアドレス（確認用）<span class="formLine"><?php echo htmlspecialchars($input['mail_check']); ?></span></p>
            <p>パスワード<span class="formLine"><?php echo htmlspecialchars($input['password']); ?></span></p>
			<p>パスワード（確認用）<span class="formLine"><?php echo htmlspecialchars($input['password_check']); ?></span></p>
        </div>

        <form action="registerEnd.php" method="post" class="registerForm">
            <?php foreach ($input as $k => $v): ?>
                <input type="hidden" name="<?php echo htmlspecialchars($k); ?>" value="<?php echo htmlspecialchars($v); ?>">
            <?php endforeach; ?>
            <div class="formActions">
                <button class="formBtn" type="submit">登録する</button>
            </div>
        </form>

        <div class="backNav">
            <button class="formBtn" type="button" onclick="history.back()">前のページへ戻る</button>
        </div>
    <?php endif; ?>
</main>
<?php require 'footer.php'; ?>

