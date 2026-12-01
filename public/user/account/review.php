<?php
// U21 レビュー登録画面
require_once __DIR__ . '/../../../app/auth.php';

// 未ログインならログイン画面へ移動
$memberId = getMemberId();
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../../app/db.php';
require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/orders/find.php';

// 注文履歴から渡された番号を取得
$orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
$productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId < 1 || !$productId || $productId < 1) {
    http_response_code(404);
    exit('購入商品が見つかりません。');
}

// 自分の注文に含まれる商品を、既存の共通処理で取得
$orderItems = getMemberOrderItems(
    $pdo,
    (int) $memberId,
    $orderId
);

// レビュー対象の商品を探す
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

// レビューを登録済みなら、保存内容を表示
if ($reviewItem['review_rating'] !== null) {
    $completeUrl = 'review-complete.php?' . http_build_query([
        'order_id' => $orderId,
        'product_id' => $productId,
    ]);

    header('Location: ' . $completeUrl, true, 303);
    exit;
}

$token = getCsrfToken();
$errors = [];
$selectedRating = null;

require_once __DIR__ . '/../../../app/reviews/handle-save.php';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/review.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../../js/review.js" defer></script>
    <title>レビュー登録画面</title>
</head>
<body class="has-header has-footer">
    <?php
    require_once __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('レビュー', 'back', 'orders.php');
    ?>

    <main class="review-page">
        <!-- レビュー対象の商品 -->
        <section class="review-product">
            <div class="review-product-image">
                <?php if (!empty($reviewItem['image'])): ?>
                    <img
                        src="<?= htmlspecialchars('/B5/public/' . ltrim($reviewItem['image'], '/'),
                            ENT_QUOTES,
                            'UTF-8'
                    ) ?>"
                        alt="<?= htmlspecialchars(
                            $reviewItem['product_name'], ENT_QUOTES, 'UTF-8'
                            ) ?>"
                        >
                <?php else: ?>
                <span>画像なし</span>
                <?php endif; ?>
            </div>
            <div class="review-product-info">
                <h1 class="review-product-name">
                    <?= htmlspecialchars(
                        $reviewItem['product_name'], ENT_QUOTES, 'UTF-8'
                    ) ?>
                </h1>

                <p class="review-product-price">
                    ¥<?= number_format((int) $reviewItem['unit_price']) ?>
                    <small>（税込）</small>
                </p>

                <dl class="review-product-variant">
                    <dt>カラー</dt>
                    <dd><?= htmlspecialchars(
                        $reviewItem['color_name'], ENT_QUOTES, 'UTF-8'
                    ) ?></dd>

                    <dt>サイズ</dt>
                    <dd><?= htmlspecialchars(
                        $reviewItem['size'], ENT_QUOTES, 'UTF-8'
                    ) ?></dd>
                </dl>
            </div>
        </section>

        <!-- 保存時のエラー -->
        <?php if ($errors): ?>
            <div class="form-error" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars(
                        $error, ENT_QUOTES, 'UTF-8'
                    ) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="review-form" method="post"
            action="<?= htmlspecialchars(
                'review.php?' . http_build_query([
                    'order_id' => $orderId,
                    'product_id' => $productId,
                ]),
                ENT_QUOTES,
                'UTF-8'
            ) ?>">

            <input type="hidden" name="token"
                value="<?= htmlspecialchars(
                    $token, ENT_QUOTES, 'UTF-8'
                ) ?>">

            <!-- 評価する -->
            <fieldset class="review-rating">
                <legend>商品の評価</legend>
                <p>星を選んで評価してください。</p>

                <div class="review-stars">
                    <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                        <label class="review-star-choice">
                            <input type="radio"
                                name="rating"
                                value="<?= $rating ?>"
                                aria-label="<?= $rating ?>つ星"
                                <?= $selectedRating === $rating ? 'checked' : '' ?>
                                required>
                            <span>
                                <i class="fas fa-star" aria-hidden="true"></i>
                            </span>
                        </label>
                    <?php endfor; ?>
                </div>
            </fieldset>

            <button type="submit"
                class="common-button review-submit"
                disabled>
                レビューを保存
            </button>
        </form>
    </main>

    <?php
    require_once __DIR__ . '/../../../app/views/layouts/footer.php';
    renderFooter('mypage');
    ?>
</body>
</html>