<?php
// お気に入り登録のDB操作

require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../csrf.php';

// 結果をJSON形式で返す。
header('Content-Type: application/json; charset=UTF-8');

// POST以外では変更しない。
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => '送信方法が正しくありません。'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 会員番号は、送信値ではなくログイン情報から取得する。
$memberId = getMemberId();

if ($memberId === false) {
    http_response_code(401);
    echo json_encode(['error' => 'お気に入りを使うにはログインしてください。'], JSON_UNESCAPED_UNICODE);
    exit;
}

// CSRFトークンを確認する。
if (!verifyCsrfToken($_POST['token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['error' => '画面を開き直してから操作してください。'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 商品番号と、登録・解除の指定を受け取る。
$productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$action = is_string($_POST['action'] ?? null)
    ? $_POST['action']
    : '';

if (
    !$productId
    || $productId < 1
    || !in_array($action, ['add', 'remove'], true)
) {
    http_response_code(422);
    echo json_encode(['error' => '送信内容が正しくありません。'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if ($action === 'add') {
        // 削除されていない商品だけ登録できるようにする。
        $stmt = $pdo->prepare('
            SELECT products.product_id
            FROM products
            WHERE products.product_id = ?
              AND products.is_deleted = FALSE
        ');
        $stmt->execute([$productId]);

        if ($stmt->fetchColumn() === false) {
            http_response_code(404);
            echo json_encode(['error' => '商品が見つかりません。'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // 登録済みの場合は、重複して追加しない。
        $stmt = $pdo->prepare('
            INSERT INTO favorites (member_id, product_id)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE product_id = VALUES(product_id)
        ');
        $stmt->execute([$memberId, $productId]);
    } else {
        // 自分のお気に入りだけを解除する。
        $stmt = $pdo->prepare('
            DELETE FROM favorites
            WHERE favorites.member_id = ?
              AND favorites.product_id = ?
        ');
        $stmt->execute([$memberId, $productId]);
    }

    // 保存後の状態をJSへ返す。
    echo json_encode([
        'product_id' => $productId,
        'is_favorite' => $action === 'add',
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $exception) {
    error_log((string) $exception);
    http_response_code(500);
    echo json_encode([
        'error' => 'お気に入りを変更できませんでした。もう一度お試しください。',
    ], JSON_UNESCAPED_UNICODE);
}