<?php
// 購入処理

try {
    if (!verifyCsrfToken($_POST['token'] ?? null)) {
        throw new RuntimeException('トークンが一致しません。');
    }
    $checkout = $_SESSION['checkout'] ?? [];
    // 購入対象がなければカートへ
    if (($checkout['member_id'] ?? null) !== (int) $memberId) {
        header('Location: cart.php', true, 303);
        exit;
    }

    $purchaseToken = $_POST['purchase_token'] ?? '';
    $savedToken = $checkout['purchase_token'] ?? '';

    if (
        !is_string($purchaseToken)
        || $savedToken === ''
        || !hash_equals($savedToken, $purchaseToken)
    ) {
        throw new RuntimeException('購入確認番号が一致しません。');
    }

    $selectedIds = $checkout['product_details_ids'] ?? [];

    if (!$selectedIds) {
        throw new RuntimeException('購入対象がありません。');
    }
    $pdo->beginTransaction();
    $placeholders = implode(
        ',',
        array_fill(0, count($selectedIds), '?')
    );
    $stmt = $pdo->prepare('
        SELECT
            carts.product_details_id,
            carts.cart_quantity AS quantity,
            products.product_price AS unit_price,
            products.is_deleted,
            product_details.stock_quantity
        FROM carts
        INNER JOIN product_details
            ON product_details.product_details_id
                = carts.product_details_id
        INNER JOIN products
            ON products.product_id = product_details.product_id
        WHERE carts.member_id = ?
          AND carts.product_details_id IN (' . $placeholders . ')
        ORDER BY product_details.product_details_id
        FOR UPDATE
    ');
    $stmt->execute(array_merge([(int) $memberId], $selectedIds));
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($items) !== count($selectedIds)) {
        throw new RuntimeException('購入対象を取得できません。');
    }

    // 確認画面に表示していた商品情報
    $displayedItems = array_column(
        $checkout['items'],
        null,
        'product_details_id'
    );
    $billingAmount = 0;
    foreach ($items as $item) {
        $id = (int) $item['product_details_id'];
        $quantity = (int) $item['quantity'];
        $unitPrice = (int) $item['unit_price'];
        if ((int) $item['is_deleted'] === 1) {
            throw new InvalidArgumentException(
                '販売を終了した商品があります。カートを確認してください。'
            );
        }
        if ($quantity > (int) $item['stock_quantity']) {
            throw new InvalidArgumentException(
                '在庫が不足している商品があります。カートを確認してください。'
            );
        }
        $displayed = $displayedItems[$id] ?? null;
        if (
            $quantity < 1
            || !$displayed
            || $quantity !== (int) $displayed['quantity']
            || $unitPrice !== (int) $displayed['unit_price']
        ) {
            throw new RuntimeException('購入内容が変更されています。');
        }

        $billingAmount += $unitPrice * $quantity;
    }

    if ($billingAmount !== (int) $checkout['billing_amount']) {
        throw new RuntimeException('請求額が一致しません。');
    }

    $shipping = $checkout['shipping'];

    // 注文を保存
    $stmt = $pdo->prepare('
        INSERT INTO orders (
            member_id,
            order_datetime,
            billing_amount,
            order_status,
            shipping_postal_code,
            shipping_address,
            shipping_building_name
        )
        VALUES (?, NOW(), ?, ?, ?, ?, ?)
    ');
    $stmt->execute([
        (int) $memberId,
        $billingAmount,
        '注文受付',
        $shipping['postal_code'],
        $shipping['address'],
        $shipping['building_name'],
    ]);

    $orderId = (int) $pdo->lastInsertId();

    // 商品ごとの保存処理を準備
    $saveDetail = $pdo->prepare('
        INSERT INTO order_details (
            order_id,
            product_details_id,
            quantity,
            unit_price
        )
        VALUES (?, ?, ?, ?)
    ');

    $updateStock = $pdo->prepare('
        UPDATE product_details
        SET stock_quantity = ?
        WHERE product_details_id = ?
    ');

    $saveHistory = $pdo->prepare('
        INSERT INTO inventory_change_logs (
            product_details_id,
            change_type,
            quantity_before,
            quantity_after,
            quantity_change,
            order_id,
            created_at
        )
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ');

    foreach ($items as $item) {
        $id = (int) $item['product_details_id'];
        $quantity = (int) $item['quantity'];
        $stockBefore = (int) $item['stock_quantity'];
        $stockAfter = $stockBefore - $quantity;

        // 注文明細を保存
        $saveDetail->execute([
            $orderId,
            $id,
            $quantity,
            (int) $item['unit_price'],
        ]);
        // 在庫を減算
        $updateStock->execute([$stockAfter, $id]);
        // 在庫変動履歴を保存
        $saveHistory->execute([
            $id,
            '購入',
            $stockBefore,
            $stockAfter,
            -$quantity,
            $orderId,
        ]);
    }
    // 購入した商品をカートから削除
    $stmt = $pdo->prepare('
        DELETE FROM carts
        WHERE member_id = ?
          AND product_details_id IN (' . $placeholders . ')
    ');
    $stmt->execute(array_merge([(int) $memberId], $selectedIds));
    $pdo->commit();
    // 購入対象と確認番号を削除
    unset($_SESSION['checkout'], $_SESSION['purchase_error']);

    header('Location: complete.php?order_id=' . $orderId, true, 303);
    exit;
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($exception instanceof InvalidArgumentException) {
        $_SESSION['purchase_error'] = $exception->getMessage();
    } else {
        error_log((string) $exception);

        $_SESSION['purchase_error'] ='購入できませんでした。カートを確認してもう一度お試しください。';
    }
    header('Location: checkout.php', true, 303);
    exit;
}