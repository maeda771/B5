<?php
require_once __DIR__ . '/../../../app/csrf.php';
$token = getCsrfToken();

require_once __DIR__ . '/../../../app/members/validate.php';
require_once __DIR__ . '/../../../app/members/find.php';
$errors = [];

// POSTされた情報を取得
$step = $_POST['step'] ?? '1';
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';
$phone = $_POST['phone'] ?? '';
$postal = $_POST['postal'] ?? '';
$address = $_POST['address'] ?? '';
$building = $_POST['building'] ?? '';
// 不正なステップを防ぐ
if (!in_array($step, ['1', '2', '3', 'complete'], true)) {
    $step = '1';
}
// HTMLエスケープ
function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// 入力チェック
$values = [
    'member_name' => $name,
    'email' => $email,
    'password' => $password,
    'password_confirm' => $password_confirm,
    'phone' => $phone,
    'postal_code' => $postal,
    'address' => $address,
    'building_name' => $building,
];

if (in_array($step, ['2', '3', 'complete'], true)) {
    // お客様情報を確認
    $errors = array_merge(
        validateMemberDetails($values, false),
        validateMemberPassword($values, true)
    );
    if (!$errors) {
        try {
            require_once __DIR__ . '/../../../app/db.php';

            if (isMemberEmailRegistered($pdo, $email)) {
                $errors[] =
                    'このメールアドレスは既に登録されています。別のメールアドレスを入力してください。';
            }
        } catch (PDOException $e) {
            error_log((string) $e);
            $errors[] =
                '登録情報を確認できませんでした。時間をおいて再度お試しください。';
        }
    }

    if ($errors) {
        $step = '1';
    } elseif (in_array($step, ['3', 'complete'], true)) {
        // お届け先情報を確認
        $errors = validateMemberDetails($values);

        if ($errors) {
            $step = '2';
        }
    }
}

// 登録確定時のトークン確認
if ($step === 'complete') {
    if (!verifyCsrfToken($_POST['token'] ?? null)) {
        $errors[] =
            '操作を確認できませんでした。内容を確認して、もう一度登録してください。';

        $step = '3';
    }
}

// 会員登録処理
if ($step == 'complete') {
    try {
        // データベース接続
        require_once __DIR__ . '/../../../app/db.php';
        // パスワードをハッシュ化
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        // SQL文
        $sql = "INSERT INTO members
                (member_name, email, password_hash, registration_date, phone, postal_code, address, building_name)
                VALUES
                (:name, :email, :password, CURDATE(), :phone, :postal, :address, :building)";
        $stmt = $pdo->prepare($sql);
        // データ登録
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':phone' => $phone,
            ':postal' => $postal,
            ':address' => $address,
            ':building' => $building
        ]);
        $memberId = (int) $pdo->lastInsertId();
        // 登録後にログイン状態にする
        session_regenerate_id(true);
        $_SESSION['member_id'] = $memberId;
        $_SESSION['member_name'] = $name;
        } catch (PDOException $e) {
        if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
            $errors[] =
                'このメールアドレスは既に登録されています。別のメールアドレスを入力してください。';

            $step = '1';
        } else {
            $errors[] =
                '会員登録できませんでした。時間をおいて再度お試しください。';

            error_log((string) $e);
            $step = '3';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規会員登録</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- JavaScript -->
    <script src="../../js/address-search.js" defer></script>
    <script src="../../js/password-toggle.js" defer></script>
</head>
<body class="has-header">
<div>
    <?php
        require_once __DIR__ . '/../../../app/views/layouts/header.php';
        renderHeader('新規会員登録','none',null,false);
    ?>
    <!-- ステップ表示 -->
    <div class="step-area">
        <form method="POST" class="step-nav-form">
            <!-- 入力内容を保持 -->
            <input type="hidden" name="name" value="<?= h($name) ?>">
            <input type="hidden" name="email" value="<?= h($email) ?>">
            <input type="hidden" name="password" value="<?= h($password) ?>">
            <input type="hidden" name="password_confirm" value="<?= h($password_confirm) ?>">
            <input type="hidden" name="phone" value="<?= h($phone) ?>">
            <input type="hidden" name="postal" value="<?= h($postal) ?>">
            <input type="hidden" name="address" value="<?= h($address) ?>">
            <input type="hidden" name="building" value="<?= h($building) ?>">
            <!-- STEP 1 -->
            <?php if ($step == '1' || $step == '2' || $step == '3'): ?>
                <button
                    type="submit"
                    name="step"
                    value="1"
                    class="step <?= $step == '1' ? 'active' : 'completed' ?>">
                    <span class="step-number">1</span>
                    <span>お客様情報</span>
                </button>
            <?php else: ?>
                <div class="step completed">
                    <span class="step-number">1</span>
                    <span>お客様情報</span>
                </div>
            <?php endif; ?>
            <!-- STEP1とSTEP2の線 -->
            <div class="step-line <?= ($step == '2' || $step == '3' || $step == 'complete') ? 'completed-line' : '' ?>"></div>
            <!-- STEP 2 -->
            <?php if ($step == '2' || $step == '3'): ?>
                <button
                    type="submit"
                    name="step"
                    value="2"
                    class="step <?= $step == '2' ? 'active' : 'completed' ?>">
                    <span class="step-number">2</span>
                    <span>お届け先</span>
                </button>
            <?php else: ?>
                <div class="step <?= $step == 'complete' ? 'completed' : '' ?>">
                    <span class="step-number">2</span>
                    <span>お届け先</span>
                </div>
            <?php endif; ?>
            <!-- STEP2とSTEP3の線 -->
            <div class="step-line <?= ($step == '3' || $step == 'complete') ? 'completed-line' : '' ?>"></div>
            <!-- STEP 3 -->
            <?php if ($step == '3'): ?>
                <button
                    type="submit"
                    name="step"
                    value="3"
                    class="step active">
                    <span class="step-number">3</span>
                    <span>確認</span>
                </button>
            <?php else: ?>
                <div class="step <?= $step == 'complete' ? 'completed' : '' ?>">
                    <span class="step-number">3</span>
                    <span>確認</span>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- エラー表示 -->
    <?php if ($errors): ?>
        <div class="form-error" role="alert">
            <?php foreach ($errors as $error): ?>
                <p><?= h($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <main class="form-area">
        <?php if ($step == '1'): ?>
        <!-- =========================
             STEP 1 お客様情報
        ========================= -->
        <h2>お客様情報</h2>
        <form method="POST">
            <input type="hidden" name="step" value="2">
            <input type="hidden" name="postal" value="<?= h($postal) ?>">
            <input type="hidden" name="address" value="<?= h($address) ?>">
            <input type="hidden" name="building" value="<?= h($building) ?>">
            <div class="form-group">
                <label>お名前 <span class="required">※必須</span></label>
                <input
                    type="text"
                    name="name"
                    placeholder="お名前を入力"
                    value="<?= h($name) ?>"
                    required>
            </div>
            <div class="form-group">
                <label>メールアドレス <span class="required">※必須</span></label>
                <input
                    type="email"
                    name="email"
                    placeholder="メールアドレスを入力"
                    value="<?= h($email) ?>"
                    required>
            </div>
            <div class="form-group">
                <label>パスワード <span class="required">※必須</span></label>
                <div class="password-box">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="パスワードを入力"
                        value="<?= h($password) ?>"
                        required>
                    <button
                        type="button"
                        id="eyeBtn"
                        class="eye-btn"
                        onclick="togglePassword()">
                        <i id="eyeIcon" class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label>パスワード（確認用） <span class="required">※必須</span></label>
                <div class="password-box">
                    <input
                        type="password"
                        name="password_confirm"
                        id="password_confirm"
                        placeholder="パスワードを入力"
                        value="<?= h($password_confirm) ?>"
                        required>
                    <button
                        type="button"
                        class="eye-btn"
                        onclick="togglePassword('password_confirm', 'eyeIconConfirm')">
                        <i id="eyeIconConfirm" class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label>電話番号 <span class="required">※必須</span></label>
                <input
                    type="tel"
                    name="phone"
                    placeholder="電話番号を入力"
                    value="<?= h($phone) ?>"
                    required>
            </div>
            <div class="bottom-button member-form-actions">
                <button type="submit" class="button">
                    お届け先情報へ
                </button>
            </div>
        </form>
        <?php elseif ($step == '2'): ?>
        <!-- =========================
             STEP 2 お届け先情報
        ========================= -->
        <h2>お届け先情報</h2>
        <form method="POST">
            <input type="hidden" name="step" value="3">
            <!-- STEP1の情報を保持 -->
            <input type="hidden" name="name" value="<?= h($name) ?>">
            <input type="hidden" name="email" value="<?= h($email) ?>">
            <input type="hidden" name="password" value="<?= h($password) ?>">
            <input type="hidden" name="password_confirm" value="<?= h($password_confirm) ?>">
            <input type="hidden" name="phone" value="<?= h($phone) ?>">
            <div class="form-group">
                <label>郵便番号 <span class="required">※必須</span></label>
                <div class="member-form-postal">
                <input
                    type="text"
                    id="register-postal"
                    name="postal"
                    inputmode="numeric"
                    maxlength="7"
                    pattern="[0-9]{7}"
                    placeholder="例：8120000"
                    value="<?= h($postal) ?>"
                    required>
                <button type="button"
                    class="common-button"
                    data-address-search
                    data-postal-target="#register-postal"
                    data-address-target="#register-address">
                    住所検索
                </button>
            </div>

            <p class="description"
                data-address-message
                role="status"></p>
            </div>
            <div class="form-group">
                <label>住所 <span class="required">※必須</span></label>
                <input
                    type="text"
                    id="register-address"
                    name="address"
                    placeholder="都道府県・市区町村・番地"
                    value="<?= h($address) ?>"
                    required>
            </div>
            <div class="form-group">
                <label>建物名・部屋番号</label>
                <input
                    type="text"
                    name="building"
                    placeholder="建物名・部屋番号"
                    value="<?= h($building) ?>">
            </div>
            <div class="bottom-button member-form-actions">
                <button type="submit" class="button">
                    確認画面へ
                </button>
            </div>
        </form>
        <?php elseif ($step == '3'): ?>
        <!-- =========================
             STEP 3 確認画面
        ========================= -->
        <h3>登録内容の確認</h3>
        <div class="confirm-area">
            <h4>お客様情報</h4>
            <p>お名前：<?= h($name) ?></p>
            <p>メールアドレス：<?= h($email) ?></p>
            <p>電話番号：<?= h($phone) ?></p>
            <h4>お届け先情報</h4>
            <p>郵便番号：<?= h($postal) ?></p>
            <p>住所：<?= h($address) ?></p>
            <p>建物名：<?= h($building) ?></p>
        </div>
        <form method="POST">
            <input type="hidden" name="step" value="complete">
            <input type="hidden" name="token" value="<?= h($token) ?>">
            <input type="hidden" name="password_confirm" value="<?= h($password_confirm) ?>">
            <input type="hidden" name="name" value="<?= h($name) ?>">
            <input type="hidden" name="email" value="<?= h($email) ?>">
            <input type="hidden" name="password" value="<?= h($password) ?>">
            <input type="hidden" name="phone" value="<?= h($phone) ?>">
            <input type="hidden" name="postal" value="<?= h($postal) ?>">
            <input type="hidden" name="address" value="<?= h($address) ?>">
            <input type="hidden" name="building" value="<?= h($building) ?>">
            <div class="bottom-button member-form-actions">
                <button type="submit" class="button">
                    会員登録する
                </button>
            </div>
        </form>
        <?php elseif ($step == 'complete'): ?>
        <!-- =========================
             登録完了画面
        ========================= -->
        <div class="complete-area">
            <h3>会員登録が完了しました。</h3>
            <p class="complete-message">
                ご登録いただき、ありがとうございます。<br>
                お買い物をお楽しみください。
            </p>
            <!-- お買い物の流れカード -->
            <div class="guide-card shopping-card">
                <div class="guide-content">
                    <div class="guide-icon">
                        🛍️
                    </div>
                    <div class="guide-text">
                        <div class="guide-label">
                            初めてお買い物をする方へ
                        </div>
                        <p>
                            お買い物の流れを、画面の画像を見ながら
                            確認できます。
                        </p>
                    </div>
                </div>
                <a href="../guide.php" class="guide-button">
                    お買い物の流れを確認する
                </a>
            </div>
            <!-- ホーム画面カード -->
            <div class="guide-card home-card">
                <div class="guide-content">
                    <div class="guide-icon">
                        🛒
                    </div>
                    <div class="guide-text">
                        <div class="guide-label">
                            すぐにお買い物をはじめたい方へ
                        </div>
                        <p>
                            説明を見ずに、すぐに商品を探すことが
                            出来ます。
                        </p>
                    </div>
                </div>
                <a href="../index.php" class="home-button">
                    ホームへ
                </a>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>