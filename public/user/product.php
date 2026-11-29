<!-- U12 商品詳細画面 -->
<!-- 実装する機能：商品情報と色・サイズ別情報の表示。色・サイズ・数量選択、お気に入り操作、カート追加。同じ商品詳細がカート内にあれば数量を更新する。 -->

<?php
require_once __DIR__ . '/../../app/products/find.php';

// カードのリンクから渡された商品番号を取得する。
$productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);

if (!$productId || $productId < 1) {
    http_response_code(404);
    exit('商品が見つかりません。');
}

// 削除されていない対象商品を、共通処理で取得する。
$product = findProductById($pdo, $productId);

if ($product === null) {
    http_response_code(404);
    exit('商品が見つかりません。');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/user-product-detail.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../js/common-list.js" defer></script>
    <title>商品詳細画面</title>
</head>
<body class="has-header has-footer">
    <?php 
    require __DIR__ . '/../../app/views/layouts/header.php';
    renderHeader('商品詳細','back','products.php');
    ?>

    <main class="user-product-detail">
        <!-- 商品画像 -->
        <div class="user-product-image">
            <?php if (!empty($product['image'])): ?>
                <img
                    src="<?= htmlspecialchars(
                        '/B5/public/' . ltrim($product['image'], '/'),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    alt="<?= htmlspecialchars(
                        $product['product_name'], ENT_QUOTES, 'UTF-8'
                    ) ?>"
                >
            <?php else: ?>
                <span>画像なし</span>
            <?php endif; ?>
        </div>

        <!-- 商品名・価格 -->
        <h1 class="user-product-name">
            <?= htmlspecialchars(
                $product['product_name'], ENT_QUOTES, 'UTF-8'
            ) ?>
        </h1>

        <p class="user-product-price">
            ¥<?= number_format($product['product_price']) ?>
            <small>（税込）</small>
        </p>

        <!-- 商品説明 -->
        <p class="user-product-description"><?= htmlspecialchars(
            $product['description'], ENT_QUOTES, 'UTF-8'
        ) ?></p>
    </main>
    

    <?php 
    // フッターの表示
    require_once __DIR__ . '/../../app/views/layouts/footer.php';
    renderFooter(''); 
    ?>
</body>
</html>
