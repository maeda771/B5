<?php
// U20 注文履歴画面
require_once __DIR__ . '/../../../app/auth.php';

// 未ログインならログイン画面へ移動する。
$memberId = getMemberId();
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../../app/db.php';

// 期間の選択と、注文・購入商品の取得
require __DIR__ . '/../../../app/orders/history-data.php';

// 購入商品の共通表示部品
require_once __DIR__ . '/../../../app/views/components/order-item.php';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/user-orders.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <title>注文履歴画面</title>
</head>
<body class="has-header has-footer">
    <?php
    require_once __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('注文履歴', 'back', 'index.php');
    ?>

    <main class="user-orders">
        <!-- 表示する期間 -->
        <nav class="user-orders-periods" aria-label="注文履歴の期間">
            <?php foreach ($periodOptions as $value => $label): ?>
                <a href="orders.php?period=<?= (int) $value ?>"
                    <?= $period === $value
                        ? 'class="is-current" aria-current="true"'
                        : '' ?>>
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (!$orders): ?>
            <p class="user-orders-empty">
                この期間の注文履歴はありません。
            </p>
        <?php endif; ?>

        <!-- 注文ごとの表示 -->
        <?php foreach ($orders as $order): ?>
            <article class="user-order">
                <div class="user-order-heading">
                    <time datetime="<?= htmlspecialchars(
                        date('c', strtotime($order['order_datetime'])),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>">
                        <?= htmlspecialchars(
                            date('Y/m/d H:i', strtotime($order['order_datetime'])),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </time>

                    <span>
                        注文番号：<?= (int) $order['order_id'] ?>
                    </span>
                </div>

                <!-- 共通部品で購入商品を表示 -->
                <?php foreach ($order['items'] as $item): ?>
                    <?php
                    $reviewUrl = 'review.php?' . http_build_query([
                        'order_id' => (int) $order['order_id'],
                        'product_id' => (int) $item['product_id'],
                    ]);

                    $reviewRating = isset($item['review_rating'])
                        ? (int) $item['review_rating']
                        : null;

                    // 未登録の商品にだけレビュー画面へのリンクを付ける。
                    $reviewUrl = $reviewRating === null
                        ? 'review.php?' . http_build_query([
                            'order_id' => (int) $order['order_id'],
                            'product_id' => (int) $item['product_id'],
                        ])
                        : null;

                    renderOrderItem(
                        $item,
                        $reviewUrl,
                        $reviewRating
                    );
                    ?>
                <?php endforeach; ?>

                <div class="user-order-total">
                    <span>ご請求額（税込）</span>
                    <strong>
                        ¥<?= number_format((int) $order['billing_amount']) ?>
                    </strong>
                </div>
            </article>
        <?php endforeach; ?>
    </main>

    <?php
    require_once __DIR__ . '/../../../app/views/layouts/footer.php';
    renderFooter('mypage');
    ?>
</body>
</html>
