<?php
// /app/helpers.php

// HTMLエスケープ（短縮）
function h(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// リダイレクト
function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

// POST/GET 安全取り出し（未定義なら null）
function post(string $key): ?string { return $_POST[$key] ?? null; }
function getv(string $key): ?string { return $_GET[$key] ?? null; }

// セッション読み書き（補助）
function session_get(string $key, $default=null) {
    return $_SESSION[$key] ?? $default;
}
function session_set(string $key, $value): void {
    $_SESSION[$key] = $value;
}
function session_forget(string $key): void {
    unset($_SESSION[$key]);
}

// 数値フォーマット（価格表示など）
function jp_price($n): string {
    if ($n === null || $n === '') return '';
    return number_format((int)$n);
}
