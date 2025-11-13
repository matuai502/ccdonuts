<?php
// /app/auth.php

// ここでは「ログイン済みか？」「名前」「ID」を取り出すだけ。
// 実際のログイン処理は既存 loginOutput.php のまま（HTML変更しない）

function is_logged_in(): bool {
    return !empty($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

function current_user_id(): ?int {
    return is_logged_in() ? (int)$_SESSION['user']['id'] : null;
}

function current_user_name(): string {
    return is_logged_in() ? (string)($_SESSION['user']['name'] ?? '') : '';
}

// ログアウトの共通処理（logout.php から呼ばれてもOK）
function do_logout(): void {
    // カートは残す？ → 残すなら cart は消さんとく。全部消すなら session_destroy() へ。
    unset($_SESSION['user']);
    // session_destroy(); // すべて消すならこっち
}
