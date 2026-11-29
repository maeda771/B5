<!-- U11・U16・U18で使用する商品カード。画像・商品名・価格・お気に入り状態・商品詳細へのリンクを表示する。データは呼び出し元が取得する。受け取る変数とお気に入り処理先は利用画面の担当者と決めて共有する。 -->
<?php
function renderProductCards(
    array $products,
    array $favoriteProductIds = [],
    string $returnUrl = 'products.php'
): void
{
    ?>
    <div class="product-cards">
        <?php 
            foreach ($products as $product):
            $isFavorite = in_array(
                (int) $product['product_id'],
                $favoriteProductIds,
                true
            );
        ?>
            <article class="product-card">
                <!-- 商品詳細へのリンク -->
                    <a class="product-card-link"
                        href="<?= htmlspecialchars(
                            'product.php?' . http_build_query([
                                'product_id' => (int) $product['product_id'],
                                'return_to' => $returnUrl,
                            ]),
                            ENT_QUOTES,
                            'UTF-8'
                    ) ?>">

                    <div class="product-card-image">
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
                                loading="lazy"
                            >
                        <?php else: ?>
                            <span>画像なし</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-card-info">
                        <h2 class="product-card-name">
                            <?= htmlspecialchars(
                                $product['product_name'], ENT_QUOTES, 'UTF-8'
                            ) ?>
                        </h2>

                        <p class="product-card-price">
                            ¥<?= number_format($product['product_price']) ?>
                            <small>（税込）</small>
                        </p>
                    </div>
                </a>

                <!-- お気に入りの登録・解除 -->
                <button
                    type="button"
                    class="product-favorite"
                    data-favorite-button
                    data-product-id="<?= (int) $product['product_id'] ?>"
                    data-product-name="<?= htmlspecialchars(
                        $product['product_name'], ENT_QUOTES, 'UTF-8'
                    ) ?>"
                    aria-label="<?= htmlspecialchars(
                        $product['product_name']
                            . ($isFavorite
                                ? 'をお気に入りから解除'
                                : 'をお気に入りに登録'),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    aria-pressed="<?= $isFavorite ? 'true' : 'false' ?>"
                >
                    <i class="<?= $isFavorite ? 'fas' : 'far' ?> fa-heart"
                        aria-hidden="true"></i>
                </button>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (!$products): ?>
        <p class="product-cards-empty">
            条件に一致する商品はありません。
        </p>
    <?php endif; ?>
    <?php
}