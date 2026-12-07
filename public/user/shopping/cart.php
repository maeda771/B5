<?php
// U13 カート画面

require_once __DIR__ . '/../../../app/auth.php';

// 未ログインの場合はログイン画面へ移動
$memberId = getMemberId();
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../../app/db.php';
require_once __DIR__ . '/../../../app/cart/find.php';
require_once __DIR__ . '/../../../app/views/components/order-item.php';
require_once __DIR__ . '/../../../app/csrf.php';

$token = getCsrfToken();

// POSTの場合は数量変更・削除を処理して終了
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/../../../app/cart/handle-action.php';
}

$cartItems = findCartItems($pdo, (int) $memberId);
// カート内の商品点数と金額
$totalQuantity = 0;
$totalPrice = 0;

foreach ($cartItems as $item) {
    $quantity = (int) $item['quantity'];

    $totalQuantity += $quantity;
    $totalPrice += (int) $item['unit_price'] * $quantity;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../../js/cart.js" defer></script>
    <title>カート画面</title>
</head>
<body class="has-header has-footer">
    <!-- ヘッダーの表示 -->
    <?php 
    require __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('カート');
     ?>

    <main class="cart-page"
    data-token="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
        <?php if (!$cartItems): ?>
            <div class="cart-empty">
                <p>カートに商品がありません。</p>

                <a href="../products.php" class="common-button">
                    商品を探す
                </a>
            </div>
        <?php else: ?>

        <div class="cart-items">
            <?php foreach ($cartItems as $item): ?>
                <article class="cart-item"
                    data-id="<?= (int) $item['product_details_id'] ?>"
                    data-price="<?= (int) $item['unit_price'] ?>"
                    data-stock="<?= (int) $item['stock_quantity'] ?>"
                    data-active="<?= (int) $item['is_deleted'] === 1 ? '0' : '1' ?>">
                    <!-- 商品画像・購入対象のチェック -->
                    <div class="cart-image">
                        <input
                            type="checkbox"
                            class="cart-check"
                            name="selected_ids[]"
                            value="<?= (int) $item['product_details_id'] ?>"
                            form="checkout-form"
                            checked
                            disabled
                        >
                        <?php if (!empty($item['image'])): ?>
                            <img
                                src="<?= htmlspecialchars(
                                    '/B5/public/'
                                        . ltrim($item['image'], '/'),
                                       ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                alt="<?= htmlspecialchars(
                                    $item['product_name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >
                        <?php else: ?>
                        <span>画像なし</span>
                    <?php endif; ?>
                    </div>

                    <!-- 商品情報 -->
                    <div class="cart-info">
                        <h2 class="cart-name">
                            <?= htmlspecialchars(
                                $item['product_name'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </h2>
                        <p class="cart-variant">
                            カラー：<?= htmlspecialchars(
                                $item['color_name'],
                                ENT_QUOTES,
                                'UTF-8'
                                ) ?>
                            ／サイズ：<?= htmlspecialchars(
                                $item['size'],
                                ENT_QUOTES,
                                'UTF-8'
                                ) ?>
                        </p>

                        <p class="cart-price">
                            ¥<?= number_format((int) $item['unit_price']) ?>
                        </p>
                        <div class="cart-controls">
                            <div class="cart-quantity">
                                <button type="button" disabled>−</button>
                                    <input
                                        type="number"
                                        value="<?= (int) $item['quantity'] ?>"
                                        disabled
                                    >
                                    <button type="button" disabled>＋</button>
                            </div>

                            <button type="button" class="cart-delete" disabled>削除</button>
                        </div>
                    </div>

                    <?php if ((int) $item['is_deleted'] === 1): ?>
                        <p class="cart-warning">
                            この商品は販売を終了しています。
                        </p>
                    <?php elseif (
                        (int) $item['quantity']
                        > (int) $item['stock_quantity']
                    ): ?>
                        <p class="cart-warning">
                            在庫が不足しています。
                            現在の在庫は
                            <?= (int) $item['stock_quantity'] ?>点です。
                        </p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary">
            <p>小計<span>（<?= number_format($totalQuantity) ?>点）</span></p>
            <strong>¥<?= number_format($totalPrice) ?></strong>
        </div>
        <form id="checkout-form" action="checkout.php" method="post">
            <input type="hidden" name="token"
                value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
        </form>
        <button type="submit" id="checkout-button" class="button" form="checkout-form" disabled>購入手続きへ</button>
        <?php endif; ?>
    </main>


    <?php 
    // フッターの表示
    require_once __DIR__ . '/../../../app/views/layouts/footer.php';
    renderFooter('cart'); 
    ?>
</body>