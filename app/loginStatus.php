<?php
// /app/breadcrumb.php
// 使用例：<p class="pan"><?php require __DIR__.'/app/breadcrumb.php'; </p>
// 前段で $breadcrumb を用意できるなら配列から生成、なければフォールバックで
// 既存のような「TOP＞商品一覧＞商品詳細」の全角区切りを出力する

$SEP = '＞'; // 全角区切り

// 1) $breadcrumb が配列で来てたらそれ優先（['label'=>'TOP','href'=>'index.php'] 形式）
if (!empty($breadcrumb) && is_array($breadcrumb)) {
    $parts = [];
    foreach ($breadcrumb as $node) {
        $label = h($node['label'] ?? '');
        $href  = $node['href'] ?? '';
        if ($href) {
            $parts[] = '<a href="' . h($href) . '">' . $label . '</a>';
        } else {
            $parts[] = $label;
        }
    }
    echo implode($SEP, $parts);
    return;
}

// 2) 明示が無い場合は「TOP」だけ（既存の表示が各ページで固定文なら、そのまま固定文にしてOK）
echo '<a href="index.php">TOP</a>';
