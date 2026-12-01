<?php
// 購入商品を1件表示
// 注文履歴・購入完了・レビュー完了画面で使用
function renderOrderItem(
    array $item,
    ?string $reviewUrl = null,
    ?int $rating = null
): void {
    ?>
    <div class="order-item">
        <!-- 商品画像 -->
        <div class="order-item-image">
            <?php if (!empty($item['image'])): ?>
                <img
                    src="<?= htmlspecialchars(
                        '/B5/public/' . ltrim($item['image'], '/'),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    alt="<?= htmlspecialchars(
                        $item['product_name'], ENT_QUOTES, 'UTF-8'
                    ) ?>"
                    loading="lazy"
                >
            <?php else: ?>
                <span>画像なし</span>
            <?php endif; ?>
        </div>

        <!-- 商品情報 -->
        <div class="order-item-info">
            <p class="order-item-name">
                <?= htmlspecialchars(
                    $item['product_name'], ENT_QUOTES, 'UTF-8'
                ) ?>
            </p>

            <p class="order-item-variant">
                カラー：<?= htmlspecialchars(
                    $item['color_name'], ENT_QUOTES, 'UTF-8'
                ) ?>
                ／サイズ：<?= htmlspecialchars(
                    $item['size'], ENT_QUOTES, 'UTF-8'
                ) ?>
            </p>

            <?php if ($rating !== null): ?>
                <div class="order-item-rating"
                    aria-label="<?= (int) $rating ?>つ星">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <i
                            class="fas fa-star <?= $star <= $rating
                                ? 'is-filled'
                                : '' ?>"
                            aria-hidden="true"
                        ></i>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

            <?php if ($reviewUrl !== null): ?>
                <a class="order-item-review"
                    href="<?= htmlspecialchars(
                        $reviewUrl, ENT_QUOTES, 'UTF-8'
                    ) ?>">
                    <i class="fas fa-star" aria-hidden="true"></i>
                    レビューを書く
                </a>
            <?php endif; ?>
        </div>

        <!-- 数量と購入時の小計 -->
        <div class="order-item-amount">
            <p class="order-item-quantity">
                <?= number_format((int) $item['quantity']) ?>点
            </p>

            <p class="order-item-price">
                ¥<?= number_format(
                    (int) $item['unit_price'] * (int) $item['quantity']
                ) ?>
            </p>
        </div>
    </div>
    <?php
}