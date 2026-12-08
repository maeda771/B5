<?php
// U22 レビュー保存完了画面

require_once __DIR__ . '/../../../app/auth.php';
$memberId = getMemberId();
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../../app/db.php';
require_once __DIR__ . '/../../../app/orders/find.php';
require_once __DIR__ . '/../../../app/views/components/order-item.php';

// 保存元の注文番号・商品番号を取得
$orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
$productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId < 1 || !$productId || $productId < 1) {
    http_response_code(404);
    exit('レビューが見つかりません。');
}

// 自分の注文に含まれる商品を取得
$orderItems = getMemberOrderItems(
    $pdo,
    (int) $memberId,
    $orderId
);
$reviewItem = null;
foreach ($orderItems as $item) {
    if ((int) $item['product_id'] === $productId) {
        $reviewItem = $item;
        break;
    }
}

if ($reviewItem === null) {
    http_response_code(404);
    exit('購入商品が見つかりません。');
}

// 自分の注文に対して保存した評価を取得
$stmt = $pdo->prepare('
    SELECT reviews.rating
    FROM reviews
    INNER JOIN orders
        ON reviews.order_id = orders.order_id
    WHERE orders.member_id = ?
      AND reviews.order_id = ?
      AND reviews.product_id = ?
');
$stmt->execute([
    (int) $memberId,
    $orderId,
    $productId,
]);
$savedRating = $stmt->fetchColumn();
if ($savedRating === false) {
    http_response_code(404);
    exit('レビューが見つかりません。');
}
$savedRating = (int) $savedRating;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/review-complete.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>レビュー登録完了画面</title>
</head>
<body class="has-header has-footer">
    <?php
    require_once __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('レビュー保存完了');
    ?>

        <main class="review-complete-page">
        <div class="review-complete-message">
            <i class="far fa-star" aria-hidden="true"></i>
            <h1>レビューが保存されました！</h1>
        </div>
        <section class="review-complete-content"
            aria-label="保存内容">
            <div class="review-complete-heading">
                <h2>保存内容</h2>
                <span>注文番号：<?= (int) $orderId ?></span>
            </div>
            <?php
            renderOrderItem($reviewItem, null, $savedRating);
            ?>
        </section>
        <a href="index.php" class="review-complete-back">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
                <span>マイページへ戻る</span>
        </a>
    </main>

    <?php
    require_once __DIR__ . '/../../../app/views/layouts/footer.php';
    renderFooter('mypage');
    ?>
</body>
</html>