<?php
// 選択した商品をカートへ追加
function addCartItem(
    PDO $pdo,
    int $memberId,
    int $productId,
    int $colorId,
    string $size,
    int $quantity
): void {
    if ($quantity < 1) {
        throw new InvalidArgumentException('数量が正しくありません。');
    }
    try {
        $pdo->beginTransaction();
        // 対象の色・サイズの在庫を確認
        // 同時に追加された場合も、確認と更新の順番をそろえる
        $stmt = $pdo->prepare('
            SELECT
                product_details.product_details_id,
                product_details.stock_quantity
            FROM product_details
            INNER JOIN products
                ON products.product_id = product_details.product_id
            WHERE product_details.product_id = ?
              AND product_details.color_id = ?
              AND product_details.size = ?
              AND products.is_deleted = FALSE
            FOR UPDATE
        ');
        $stmt->execute([$productId, $colorId, $size]);
        $variant = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$variant) {
            throw new InvalidArgumentException(
                '選択した商品が見つかりません。'
            );
        }
        $productDetailsId = (int) $variant['product_details_id'];
        $stock = (int) $variant['stock_quantity'];

        // 既にカートに入っている数量を取得
        $stmt = $pdo->prepare('
            SELECT carts.cart_quantity
            FROM carts
            WHERE carts.member_id = ?
              AND carts.product_details_id = ?
            FOR UPDATE
        ');
        $stmt->execute([$memberId, $productDetailsId]);
        $savedQuantity = $stmt->fetchColumn();
        $currentQuantity = $savedQuantity === false
            ? 0
            : (int) $savedQuantity;
        // カート内の数量との合計が、在庫数を超えないか確認
        if ($quantity > $stock - $currentQuantity) {
            throw new InvalidArgumentException(
                'カート内の数量と合わせて在庫数を超えています。'
            );
        }

        $newQuantity = $currentQuantity + $quantity;

        $stmt = $pdo->prepare('
            INSERT INTO carts (
                member_id,
                product_details_id,
                cart_quantity
            )
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE
                cart_quantity = VALUES(cart_quantity)
        ');
        $stmt->execute([
            $memberId,
            $productDetailsId,
            $newQuantity,
        ]);

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}