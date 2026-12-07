<?php
// U23 会員情報変更画面
require_once __DIR__ . '/../../../app/auth.php';

$memberId = getMemberId();
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../../app/db.php';
require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/members/find.php';
require_once __DIR__ . '/../../../app/members/validate.php';

$member = findMemberById($pdo, (int) $memberId);
if ($member === null) {
    http_response_code(404);
    exit('会員情報が見つかりません。');
}

// 既存の会員情報を初期値に設定
$values = getMemberFormValues($member);
$errors = [];
$token = getCsrfToken();

require_once __DIR__ . '/../../../app/members/handle-update.php';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/member-edit.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../../js/address-search.js" defer></script>
    <script src="../../js/password-toggle.js" defer></script>
    <title>会員情報変更画面</title>
</head>
<body class="has-header">
    <?php
    require_once __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('会員情報変更', 'back', 'index.php');
    ?>

    <main class="member-edit-page">
        <?php if ($errors): ?>
            <div class="form-error" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars(
                        $error, ENT_QUOTES, 'UTF-8'
                    ) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="member-edit-form" action="edit.php" method="post">
            <input type="hidden" name="token"
                value="<?= htmlspecialchars(
                    $token, ENT_QUOTES, 'UTF-8'
                ) ?>">

            <h2 class="member-edit-heading">お客様情報</h2>
            <div class="form-group">
                <label class="form-label" for="member-name">
                    お名前 <span class="required">※必須</span>
                </label>
                <input class="form-input"
                    type="text"
                    id="member-name"
                    name="member_name"
                    autocomplete="name"
                    maxlength="30"
                    value="<?= htmlspecialchars(
                        $values['member_name'], ENT_QUOTES, 'UTF-8'
                    ) ?>"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label" for="member-email">
                    メールアドレス <span class="required">※必須</span>
                </label>
                <input class="form-input"
                    type="email"
                    id="member-email"
                    name="email"
                    autocomplete="email"
                    maxlength="100"
                    value="<?= htmlspecialchars(
                        $values['email'], ENT_QUOTES, 'UTF-8'
                    ) ?>"
                    required>
            </div>
            <div class="form-group">
                <label class="form-label" for="member-password">
                    パスワード
                </label>

                <p class="member-edit-note" id="password-note">
                    変更する場合のみ、新しいパスワードを入力してください。
                </p>

                <div class="password-box">
                    <input class="form-input"
                        type="password"
                        id="member-password"
                        name="password"
                        autocomplete="new-password"
                        maxlength="50"
                        aria-describedby="password-note">
                    <button type="button"
                        class="eye-btn"
                        onclick="togglePassword('member-password', 'member-eye-icon')"
                        aria-label="パスワードの表示切り替え">
                        <i id="member-eye-icon"
                            class="fas fa-eye-slash"
                            aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="member-password-confirm">
                    パスワード（確認用）
                </label>

                <div class="password-box">
                    <input class="form-input"
                        type="password"
                        id="member-password-confirm"
                        name="password_confirm"
                        autocomplete="new-password"
                        maxlength="50">

                    <button type="button"
                        class="eye-btn"
                        onclick="togglePassword('member-password-confirm', 'member-eye-icon-confirm')"
                        aria-label="確認用パスワードの表示切り替え">
                        <i id="member-eye-icon-confirm"
                            class="fas fa-eye-slash"
                            aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="member-phone">
                    電話番号 <span class="required">※必須</span>
                </label>
                <input class="form-input"
                    type="tel"
                    id="member-phone"
                    name="phone"
                    autocomplete="tel-national"
                    inputmode="numeric"
                    pattern="[0-9]{10,11}"
                    maxlength="11"
                    placeholder="ハイフンなしで入力"
                    value="<?= htmlspecialchars(
                        $values['phone'], ENT_QUOTES, 'UTF-8'
                    ) ?>"
                    required>
            </div>

            <h2 class="member-edit-heading">お届け先情報</h2>
            <div class="form-group">
                <label class="form-label" for="member-postal">
                    郵便番号 <span class="required">※必須</span>
                </label>
                <div class="member-form-postal">
                    <input class="form-input"
                        type="text"
                        id="member-postal"
                        name="postal_code"
                        autocomplete="postal-code"
                        inputmode="numeric"
                        pattern="[0-9]{7}"
                        maxlength="7"
                        placeholder="例：8120000"
                        value="<?= htmlspecialchars(
                            $values['postal_code'], ENT_QUOTES, 'UTF-8'
                        ) ?>"
                        required>

                    <button type="button"
                        class="common-button"
                        data-address-search
                        data-postal-target="#member-postal"
                        data-address-target="#member-address">
                        住所検索
                    </button>
                </div>
                <p class="member-edit-note"
                    data-address-message
                    role="status"></p>
            </div>

            <div class="form-group">
                <label class="form-label" for="member-address">
                    ご住所 <span class="required">※必須</span>
                </label>
                <input class="form-input"
                    type="text"
                    id="member-address"
                    name="address"
                    autocomplete="street-address"
                    maxlength="255"
                    value="<?= htmlspecialchars(
                        $values['address'], ENT_QUOTES, 'UTF-8'
                    ) ?>"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label" for="member-building">
                    建物名・部屋番号
                </label>
                <input class="form-input"
                    type="text"
                    id="member-building"
                    name="building_name"
                    maxlength="255"
                    value="<?= htmlspecialchars(
                        $values['building_name'], ENT_QUOTES, 'UTF-8'
                    ) ?>">
            </div>

            <div class="member-form-actions">
                <button type="submit" class="button">
                    変更する
                </button>
            </div>
        </form>

    </main>
    
</body>
</html>