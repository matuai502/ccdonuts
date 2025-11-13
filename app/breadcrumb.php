<?php
// /app/loginStatus.php
// 既存の <p class="guest"> ... </p> の「中身」として require する想定
// クラス名や周りのHTMLはいじらん

if (is_logged_in()) {
    echo 'ようこそ、' . h(current_user_name()) . '様';
} else {
    echo 'ようこそ、ゲスト様';
}
