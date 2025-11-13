<?php
// /app/bootstrap.php
declare(strict_types=1);

// タイムゾーンと内部エンコ
date_default_timezone_set('Asia/Tokyo');

// セッション開始（多重呼び出しガード）
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ベースパス（絶対パスで require 迷子防止）
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// 共通読込
require_once BASE_PATH . '/app/config.php';
require_once BASE_PATH . '/app/helpers.php';
require_once BASE_PATH . '/app/db.php';
require_once BASE_PATH . '/app/auth.php';

// （必要に応じて）エラーモード：開発中だけONにしたい時はコメント外す
// ini_set('display_errors', '1');
// error_reporting(E_ALL);
