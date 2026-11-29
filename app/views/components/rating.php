<?php
// 平均評価とレビュー件数から星を表示

function renderRating(float $averageRating, int $reviewCount): void
{
    // 評価を0～5に収め、0.5刻みに丸める
    $rating = $reviewCount > 0
        ? round(max(0, min(5, $averageRating)) * 2) / 2
        : 0;

    $label = $reviewCount > 0
        ? '平均評価' . $rating . '、レビュー' . $reviewCount . '件'
        : 'レビュー0件';
    ?>
    <div class="product-rating"
        role="img"
        aria-label="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>">

        <span class="product-rating-stars" aria-hidden="true">
            <?php for ($star = 1; $star <= 5; $star++): ?>
                <?php
                // それぞれの星を0％・50％・100％の幅で塗る
                $fill = max(0, min(1, $rating - ($star - 1))) * 100;
                ?>

                <span class="product-rating-star">
                    <i class="fas fa-star"></i>

                    <span class="product-rating-fill"
                        style="width: <?= (int) $fill ?>%">
                        <i class="fas fa-star"></i>
                    </span>
                </span>
            <?php endfor; ?>
        </span>

        <span class="product-rating-count" aria-hidden="true">
            (<?= number_format($reviewCount) ?>)
        </span>
    </div>
    <?php
}