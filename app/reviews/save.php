<?php
// 同じ注文・同じ商品へのレビューは1回だけ登録する

function saveProductReview(
    PDO $pdo,
    int $memberId,
    int $orderId,
    int $productId,
    int $rating
): void {
    if ($rating < 1 || $rating > 5) {
        throw new InvalidArgumentException(
            '星を1〜5個で選んでください。'
        );
    }

    // ログイン中の会員本人の注文に含まれる商品か確認
    $stmt = $pdo->prepare('
        SELECT 1
        FROM orders
        INNER JOIN order_details
            ON orders.order_id = order_details.order_id
        INNER JOIN product_details
            ON order_details.product_details_id
                = product_details.product_details_id
        WHERE orders.member_id = ?
          AND orders.order_id = ?
          AND product_details.product_id = ?
        LIMIT 1
    ');
    $stmt->execute([$memberId, $orderId, $productId]);

    if ($stmt->fetchColumn() === false) {
        throw new InvalidArgumentException(
            '購入商品が見つかりません。'
        );
    }

    // レビューを登録
    try {
        $stmt = $pdo->prepare('
            INSERT INTO reviews (order_id, product_id, rating)
            VALUES (?, ?, ?)
        ');
        $stmt->execute([
            $orderId,
            $productId,
            $rating,
        ]);
    } catch (PDOException $exception) {
        // 同じ注文・商品の評価は上書きしない
        if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
            throw new InvalidArgumentException(
                'この注文の商品のレビューは登録済みです。'
            );
        }

        throw $exception;
    }
}