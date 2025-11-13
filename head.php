<?php
// head.php の先頭に置く（BOM/空白より前）
if (session_status() !== PHP_SESSION_ACTIVE) {
    // 既に出力が始まってないか一応チェック（必要ならデバッグ用に）
    // if (headers_sent($f, $l)) { error_log("headers already sent: $f:$l"); }
    session_start();
}
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" href="common/reset.css">
        <link rel="stylesheet" href="styles/style.css">
        <link rel="icon alternate" href="images/logo.svg" type="image/svg">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans+JP:wght@100..900&family=Noto+Serif+JP:wght@200..900&display=swap" rel="stylesheet">
    