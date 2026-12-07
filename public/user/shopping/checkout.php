<?php
// U14 購入手続き画面

require_once __DIR__ . '/../../../app/auth.php';

$memberId = getMemberId();
// ログインしていない場合はログイン画面へ
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../../app/db.php';
require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/cart/find.php';
require_once __DIR__ . '/../../../app/members/find.php';
require_once __DIR__ . '/../../../app/views/components/order-item.php';

$token = getCsrfToken();

// 購入確定の送信なら、保存処理へ
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'purchase'
) {
    require __DIR__ . '/../../../app/checkout/handle-purchase.php';
}

require_once __DIR__ . '/../../../app/checkout/prepare.php';

// 購入処理に失敗した場合のメッセージ
if (isset($_SESSION['purchase_error'])) {
    $errors = [$_SESSION['purchase_error']];
    unset($_SESSION['purchase_error']);
}

if (!$errors) {
    $_SESSION['checkout']['purchase_token'] = bin2hex(random_bytes(32));
    $_SESSION['checkout']['items'] = $checkoutItems;
    $_SESSION['checkout']['shipping'] = $member;
    $_SESSION['checkout']['billing_amount'] = $billingAmount;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/checkout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>購入手続き画面</title>
</head>
<body class="has-header">
    <?php
    require_once __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('購入手続き', 'back', 'cart.php');
    ?>

    <main class="checkout-page">
        <?php if ($errors): ?>
            <div class="form-error" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars(
                        $error, ENT_QUOTES, 'UTF-8'
                    ) ?></p>
                <?php endforeach; ?>
            </div>

            <a href="cart.php" class="common-button">
                カートへ戻る
            </a>
        <?php else: ?>
            <!-- 金額 -->
            <section class="checkout-amount" aria-label="お支払い金額">
                <div class="checkout-amount-row">
                    <p>
                        小計
                        <span>（<?= number_format($totalQuantity) ?>点）</span>
                    </p>
                    <strong>¥<?= number_format($subtotal) ?></strong>
                </div>

                <div class="checkout-amount-row checkout-shipping">
                    <p>配送料</p>
                    <strong>¥<?= number_format($shippingFee) ?></strong>
                </div>

                <div class="checkout-amount-row checkout-total">
                    <p>ご請求額</p>
                    <strong>
                        ¥<?= number_format($billingAmount) ?>
                        <small>（税込）</small>
                    </strong>
                </div>
            </section>

            <!-- お届け先 -->
            <section class="checkout-address">
                <h1>
                    お届け先：<?= htmlspecialchars(
                        $member['member_name'], ENT_QUOTES, 'UTF-8'
                    ) ?>
                </h1>

                <p>
                    〒<?= htmlspecialchars(
                        substr($member['postal_code'], 0, 3)
                            . '-' . substr($member['postal_code'], 3),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p><?= htmlspecialchars(
                    $member['address'], ENT_QUOTES, 'UTF-8'
                ) ?></p>

                <?php if (!empty($member['building_name'])): ?>
                    <p><?= htmlspecialchars(
                        $member['building_name'], ENT_QUOTES, 'UTF-8'
                    ) ?></p>
                <?php endif; ?>
            </section>

            <!-- 購入する商品 -->
            <section class="checkout-items" aria-label="購入する商品">
                <?php foreach ($checkoutItems as $item): ?>
                    <?php renderOrderItem($item); ?>
                <?php endforeach; ?>
            </section>

            <form action="checkout.php" method="post">
                <input type="hidden" name="action" value="purchase">

                <input type="hidden" name="token"
                    value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden" name="purchase_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['checkout']['purchase_token'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>">

                <button type="submit" class="button">
                    購入確定
                </button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>