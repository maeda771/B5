<?php
// U12 商品詳細画面
// 商品情報・色・サイズ・数量の選択、お気に入り操作、カート追加

require_once __DIR__ . '/../../app/db.php';
require_once __DIR__ . '/../../app/products/find.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/csrf.php';
require_once __DIR__ . '/../../app/favorites/find.php';
require_once __DIR__ . '/../../app/views/components/rating.php';

// URLから商品番号を取得
$productId = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
if (!$productId || $productId < 1) {
    http_response_code(404);
    exit('商品が見つかりません。');
}

// 削除されていない対象商品を取得
$product = findProductById($pdo, $productId);
if ($product === null) {
    http_response_code(404);
    exit('商品が見つかりません。');
}

// 商品の平均評価とレビュー件数を取得
$stmt = $pdo->prepare('
    SELECT AVG(reviews.rating), COUNT(*)
    FROM reviews
    WHERE reviews.product_id = ?
');
$stmt->execute([$productId]);
$reviewSummary = $stmt->fetch(PDO::FETCH_NUM);

$averageRating = (float) ($reviewSummary[0] ?? 0);
$reviewCount = (int) $reviewSummary[1];

// 共通処理で色・サイズ別情報を取得
$variants = getProductVariants($pdo, $productId);
$colorOptions = groupProductVariantsByColor($variants);
$sizeOptions = getProductSizes($variants);

// お気に入り
$token = getCsrfToken();
$memberId = getMemberId();
$favoriteProductIds = $memberId !== false
    ? getFavoriteProductIds($pdo, (int) $memberId)
    : [];
$isFavorite = in_array($productId, $favoriteProductIds, true);

// 一覧へ戻るURLを受け取る
$returnUrl = is_string($_GET['return_to'] ?? null)
    ? $_GET['return_to']
    : 'products.php';
$returnPage = explode('?', $returnUrl, 2)[0];
if (!in_array(
    $returnPage,
    ['products.php', 'search.php', 'favorites.php'],
    true
)) {
    $returnUrl = 'products.php';
}

// カート追加時のエラー
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/../../app/cart/handle-add.php';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/user-product-detail.css">
    <link rel="stylesheet" href="../css/rating.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../js/common-list.js" defer></script>
    <script src="../js/quantity-control.js" defer></script>
    <script src="../js/product-detail.js" defer></script>
    <script src="../js/favorite.js" defer></script>
    <title>商品詳細画面</title>
</head>
<body class="has-header has-footer">
    <?php 
    require __DIR__ . '/../../app/views/layouts/header.php';
    renderHeader('商品詳細','back',$returnUrl);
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
            <!-- お気に入りの登録・解除 -->
            <button type="button"
                class="user-product-favorite"
                data-favorite-button
                data-product-id="<?= (int) $productId ?>"
                data-product-name="<?= htmlspecialchars(
                    $product['product_name'], ENT_QUOTES, 'UTF-8'
                ) ?>"
                aria-pressed="<?= $isFavorite ? 'true' : 'false' ?>"
                aria-label="<?= htmlspecialchars(
                    $product['product_name']
                        . ($isFavorite
                            ? 'をお気に入りから解除'
                            : 'をお気に入りに登録'),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>">
                <i class="<?= $isFavorite ? 'fas' : 'far' ?> fa-heart"
                    aria-hidden="true"></i>
            </button>
        </div>

        <div class="user-product-info">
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

            <!-- 平均評価とレビュー件数 -->
            <?php renderRating($averageRating, $reviewCount); ?>

            <!-- 商品説明 -->
            <p class="user-product-description"><?= htmlspecialchars(
                $product['description'], ENT_QUOTES, 'UTF-8'
            ) ?></p>

            <!-- カート追加に失敗した場合 -->
            <?php if ($errors): ?>
                <div class="form-error" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars(
                            $error, ENT_QUOTES, 'UTF-8'
                        ) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- カラー・サイズ・数量の選択 -->
            <form id="product-cart-form"
                action="<?= htmlspecialchars(
                    'product.php?' . http_build_query([
                        'product_id' => $productId,
                        'return_to' => $returnUrl,
                    ]),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            method="post">
                <input type="hidden" name="token"
                    value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="product_id"
                    value="<?= (int) $productId ?>">
                <!-- カラー -->
                <fieldset class="user-product-options">
                    <legend>カラー</legend>
                    <div class="user-product-choices">
                        <?php foreach ($colorOptions as $colorId => $color): ?>
                            <?php
                            $colorCode = preg_match(
                                '/\A[0-9a-fA-F]{6}\z/',
                                $color['code']
                            ) ? $color['code'] : 'CCCCCC';
                            ?>
                            <label class="user-product-color-choice">
                                <input type="radio"
                                    name="color_id"
                                    value="<?= (int) $colorId ?>"
                                    required>
                                <span class="product-color-dot user-product-color-dot"
                                    style="background-color: #<?= $colorCode ?>"
                                    title="<?= htmlspecialchars(
                                        $color['name'], ENT_QUOTES, 'UTF-8'
                                    ) ?>">
                                </span>
                                <span class="user-product-choice-name">
                                    <?= htmlspecialchars(
                                        $color['name'], ENT_QUOTES, 'UTF-8'
                                    ) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <!-- サイズ -->
                <fieldset class="user-product-options">
                    <legend>サイズ</legend>
                    <div class="user-product-choices">
                        <?php foreach ($sizeOptions as $size): ?>
                            <label class="user-product-size-choice">
                                <input type="radio"
                                    name="size"
                                    value="<?= htmlspecialchars(
                                        $size, ENT_QUOTES, 'UTF-8'
                                    ) ?>"
                                    required>
                                <span>
                                    <?= htmlspecialchars(
                                        $size, ENT_QUOTES, 'UTF-8'
                                    ) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <!-- 数量 -->
                <div class="user-product-options" data-quantity-control>
                    <label for="product-quantity">数量</label>
                    <div class="user-product-quantity">
                        <button type="button"
                            id="product-quantity-minus" data-quantity-minus>−</button>
                        <input type="number"
                            id="product-quantity"
                            name="quantity"
                            value="1"
                            min="1"
                            step="1"
                            readonly
                            required>
                        <button type="button"
                            id="product-quantity-plus" data-quantity-plus>＋</button>
                    </div>
                </div>

                <button type="submit"
                    class="common-button user-product-cart-button"
                    disabled>
                    <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                    カートに入れる
                </button>
            </form>
        </div>
    </main>

    <!-- 色・サイズ別の在庫数をJSへ渡す -->
    <script type="application/json" id="product-stock-data">
        <?= json_encode(
            $colorOptions,
            JSON_HEX_TAG
            | JSON_HEX_AMP
            | JSON_HEX_APOS
            | JSON_HEX_QUOT
        ) ?>
    </script>
    

    <?php 
    // フッターの表示
    require_once __DIR__ . '/../../app/views/layouts/footer.php';
    renderFooter(''); 
    ?>
</body>
</html>
