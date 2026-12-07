<?php
// 購入手続き画面の表示準備

$errors = [];
$checkoutItems = [];
$totalQuantity = 0;
$subtotal = 0;
// 配送料(一律0円)
$shippingFee = 0;
$billingAmount = 0;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['token'] ?? null)) {
            throw new RuntimeException('トークンが一致しません。');
        }
        // 前回の購入対象をクリア
        unset($_SESSION['checkout']);
        $receivedIds = $_POST['selected_ids'] ?? [];
    } else {
        // 再読み込み時はセッションの購入対象を使う
        $checkout = $_SESSION['checkout'] ?? [];
        if (($checkout['member_id'] ?? null) !== (int) $memberId) {
            header('Location: cart.php');
            exit;
        }
        $receivedIds = $checkout['product_details_ids'] ?? [];
    }

    if (!is_array($receivedIds) || !$receivedIds) {
        throw new InvalidArgumentException(
            'カートから購入する商品を選択してください。'
        );
    }

    // 商品詳細番号を整数として受け取る
    $selectedIds = [];

    foreach ($receivedIds as $value) {
        $id = filter_var(
            $value,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            throw new RuntimeException('商品詳細番号が正しくありません。');
        }

        $selectedIds[] = $id;
    }

    $selectedIds = array_values(array_unique($selectedIds));

    // 本人のカートから、チェックした商品だけを取り出す
    $cartItems = findCartItems($pdo, (int) $memberId);

    $checkoutItems = array_values(array_filter(
        $cartItems,
        static function ($item) use ($selectedIds) {
            return in_array(
                (int) $item['product_details_id'],
                $selectedIds,
                true
            );
        }
    ));

    if (count($checkoutItems) !== count($selectedIds)) {
        throw new RuntimeException('購入対象の商品を取得できません。');
    }

    foreach ($checkoutItems as $item) {
        if ((int) $item['is_deleted'] === 1) {
            throw new InvalidArgumentException(
                '販売を終了した商品があります。カートを確認してください。'
            );
        }

        $quantity = (int) $item['quantity'];

        if ($quantity < 1) {
            throw new RuntimeException('数量が正しくありません。');
        }

        if ($quantity > (int) $item['stock_quantity']) {
            throw new InvalidArgumentException(
                '在庫が不足している商品があります。カートを確認してください。'
            );
        }

        $totalQuantity += $quantity;
        $subtotal += (int) $item['unit_price'] * $quantity;
    }

    $billingAmount = $subtotal + $shippingFee;

    // 登録済みの会員情報をお届け先に使う
    $member = findMemberById($pdo, (int) $memberId);

    if ($member === null) {
        throw new RuntimeException('会員情報を取得できません。');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION['checkout'] = [
            'member_id' => (int) $memberId,
            'product_details_ids' => $selectedIds,
        ];
        header('Location: checkout.php', true, 303);
        exit;
    }
} catch (Throwable $exception) {
    if ($exception instanceof InvalidArgumentException) {
        $errors[] = $exception->getMessage();
    } else {
        error_log((string) $exception);
        $errors[] = '購入情報を取得できませんでした。カートからやり直してください。';
    }
}