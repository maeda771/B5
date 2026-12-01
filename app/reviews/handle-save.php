<?php
require_once __DIR__ . '/save.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

$selectedRating = filter_input(
    INPUT_POST,
    'rating',
    FILTER_VALIDATE_INT
);

// CSRFトークンを確認
if (!verifyCsrfToken($_POST['token'] ?? null)) {
    $errors[] = '画面を開き直してから操作してください。';
}

if (
    $selectedRating === false
    || $selectedRating === null
    || $selectedRating < 1
    || $selectedRating > 5
) {
    $errors[] = '星を1〜5個で選んでください。';
}

if ($errors) {
    return;
}

try {
    saveProductReview(
        $pdo,
        (int) $memberId,
        $orderId,
        $productId,
        $selectedRating
    );

    // 保存完了画面へ移動
    $completeUrl = 'review-complete.php?' . http_build_query([
        'order_id' => $orderId,
        'product_id' => $productId,
    ]);

    header('Location: ' . $completeUrl, true, 303);
    exit;
} catch (InvalidArgumentException $exception) {
    $errors[] = $exception->getMessage();
} catch (PDOException $exception) {
    error_log((string) $exception);
    $errors[] = 'レビューを保存できませんでした。もう一度お試しください。';
}