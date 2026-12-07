<?php
// U15 購入完了画面

require_once __DIR__ . '/../../../app/auth.php';
$memberId = getMemberId();
// ログインしていない場合はログイン画面へ
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../../app/db.php';
require_once __DIR__ . '/../../../app/orders/find.php';
require_once __DIR__ . '/../../../app/views/components/order-item.php';

$orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
if (!$orderId || $orderId < 1) {
    header('Location: cart.php');
    exit;
}
$stmt = $pdo->prepare('
    SELECT order_id, billing_amount
    FROM orders
    WHERE order_id = ?
      AND member_id = ?
');
$stmt->execute([$orderId, (int) $memberId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    http_response_code(404);
    exit('注文が見つかりません。');
}

$orderItems = getMemberOrderItems(
    $pdo,
    (int) $memberId,
    $orderId
);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/purchase-complete.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>購入完了画面</title>
</head>
<body class="has-header">
    <?php
    require_once __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('購入完了');
    ?>

    <main class="purchase-complete-page">
        <div class="purchase-complete-message">
            <i class="fas fa-check-circle" aria-hidden="true"></i>

            <h1>ご購入ありがとうございます！</h1>

            <p>
                ご購入が完了しました。<br>
                購入した商品の詳細は、マイページの<br>
                注文履歴から確認できます。
            </p>
        </div>

        <section class="purchase-complete-content">
            <div class="purchase-complete-heading">
                <h2>注文内容</h2>
                <span>注文番号：<?= (int) $orderId ?></span>
            </div>

            <?php foreach ($orderItems as $item): ?>
                <?php renderOrderItem($item); ?>
            <?php endforeach; ?>

            <div class="purchase-complete-total">
                <span>ご請求額（税込）</span>
                <strong>
                    ¥<?= number_format((int) $order['billing_amount']) ?>
                </strong>
            </div>
        </section>

        <a href="../account/orders.php" class="button">
            注文履歴へ
        </a>

        <a href="../index.php" class="purchase-complete-home">
            <i class="fas fa-home" aria-hidden="true"></i>
            <span>ホームに戻る</span>
        </a>
    </main>
</body>
</html>