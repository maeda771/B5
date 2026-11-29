<?php
// 商品詳細から送信された内容を確認してカートへ追加

require_once __DIR__ . '/add.php';
// 未ログインならログイン画面へ移動
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

// CSRFトークンを確認
if (!verifyCsrfToken($_POST['token'] ?? null)) {
    $errors[] = '画面を開き直してから操作してください。';
    return;
}

// 色・サイズ・数量を受け取る
$colorId = filter_input(INPUT_POST, 'color_id', FILTER_VALIDATE_INT);
$size = is_string($_POST['size'] ?? null)
    ? $_POST['size']
    : '';
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

if (!$colorId || $colorId < 1) {
    $errors[] = 'カラーを選択してください。';
}
if (!in_array($size, $sizeOptions, true)) {
    $errors[] = 'サイズを選択してください。';
}
if ($quantity === false || $quantity === null || $quantity < 1) {
    $errors[] = '数量が正しくありません。';
}
if ($errors) {
    return;
}
try {
    addCartItem(
        $pdo,
        (int) $memberId,
        $productId,
        $colorId,
        $size,
        $quantity
    );
    // 追加後は商品詳細を再表示
    // POSTの再送信による重複追加を防ぐ
    $redirectUrl = 'product.php?' . http_build_query([
        'product_id' => $productId,
        'return_to' => $returnUrl,
        'added' => '1',
    ]);
    header('Location: ' . $redirectUrl, true, 303);
    exit;
} catch (InvalidArgumentException $exception) {
    $errors[] = $exception->getMessage();
} catch (PDOException $exception) {
    error_log((string) $exception);
    $errors[] = 'カートに追加できませんでした。もう一度お試しください。';
}