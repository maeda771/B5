<?php
// カートの数量変更・削除

$result = [
    'ok' => false,
    'message' => 'カートを更新できませんでした。画面を再読み込みしてください。',
];

try {
    // トークン確認
    if (!verifyCsrfToken($_POST['token'] ?? null)) {
        throw new RuntimeException('CSRFトークンが一致しません。');
    }

    // カート内削除→delete、数量変更→update
    $action = $_POST['action'] ?? '';
    //商品詳細番号の取得
    $productDetailsId = filter_input(
        INPUT_POST,
        'product_details_id',
        FILTER_VALIDATE_INT
    );

    if (
        !in_array($action, ['delete', 'update'], true)
        || !$productDetailsId
        || $productDetailsId < 1
    ) {
        throw new RuntimeException('操作内容が正しくありません。');
    }

    // カート内削除処理
    if ($action === 'delete') {
        $stmt = $pdo->prepare('
            DELETE FROM carts
            WHERE member_id = ?
              AND product_details_id = ?
        ');
        $stmt->execute([(int) $memberId, $productDetailsId]);

        $result = ['ok' => true];
    } else {
        // actionがupdateの場合は数量を変更
        $quantity = filter_input(
            INPUT_POST,
            'quantity',
            FILTER_VALIDATE_INT
        );
        if (!$quantity || $quantity < 1) {
            throw new RuntimeException('数量が正しくありません。');
        }
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('
            SELECT
                products.is_deleted,
                product_details.stock_quantity
            FROM carts
            INNER JOIN product_details
                ON product_details.product_details_id
                    = carts.product_details_id
            INNER JOIN products
                ON products.product_id = product_details.product_id
            WHERE carts.member_id = ?
              AND carts.product_details_id = ?
            FOR UPDATE
        ');
        $stmt->execute([(int) $memberId, $productDetailsId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            throw new RuntimeException('対象の商品を取得できません。');
        }

        // 商品が論理削除されていた場合
        if ((int) $item['is_deleted'] === 1) {
            throw new InvalidArgumentException(
                'この商品は販売を終了しています。'
            );
        }
        // 在庫不足のチェック
        $stock = (int) $item['stock_quantity'];
        if ($quantity > $stock) {
            throw new InvalidArgumentException(
                '在庫が不足しています。現在の在庫は'
                . $stock . '点です。'
            );
        }

        // 変更した数量を保存
        $stmt = $pdo->prepare('
            UPDATE carts
            SET cart_quantity = ?
            WHERE member_id = ?
              AND product_details_id = ?
        ');
        $stmt->execute([
            $quantity,
            (int) $memberId,
            $productDetailsId,
        ]);

        $pdo->commit();

        $result = [
            'ok' => true,
            'quantity' => $quantity,
            'stock' => $stock,
        ];
    }
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($exception instanceof InvalidArgumentException) {
        // 販売終了・在庫不足の場合は専用メッセージの表示
        $result['message'] = $exception->getMessage();
    } else {
        // その他は共通メッセージを表示し、詳細はログに残す
        error_log((string) $exception);
    }
}

// 処理結果をJSに返す
header('Content-Type: application/json; charset=UTF-8');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
exit;