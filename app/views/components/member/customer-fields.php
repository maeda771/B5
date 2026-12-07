<?php
// お客様情報の入力欄。
// $isRegister：新規登録はtrue、会員情報変更はfalse

?>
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
        <?php if ($isRegister): ?>
            <span class="required">※必須</span>
        <?php endif; ?>
    </label>

    <?php if (!$isRegister): ?>
        <p class="member-form-note" id="password-note">
            変更する場合のみ、新しいパスワードを入力してください。
        </p>
    <?php endif; ?>

    <div class="member-password-box">
        <input class="form-input"
            type="password"
            id="member-password"
            name="password"
            autocomplete="new-password"
            maxlength="50"
            <?= $isRegister
                ? 'required'
                : 'aria-describedby="password-note"' ?>>

        <button type="button"
            class="eye-btn"
            data-password-toggle
            aria-controls="member-password"
            aria-label="パスワードを表示"
            aria-pressed="false">
            <i class="fas fa-eye-slash" aria-hidden="true"></i>
        </button>
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="member-password-confirm">
        パスワード（確認用）
        <?php if ($isRegister): ?>
            <span class="required">※必須</span>
        <?php endif; ?>
    </label>

    <div class="member-password-box">
        <input class="form-input"
            type="password"
            id="member-password-confirm"
            name="password_confirm"
            autocomplete="new-password"
            maxlength="50"
            <?= $isRegister ? 'required' : '' ?>>

        <button type="button"
            class="eye-btn"
            data-password-toggle
            aria-controls="member-password-confirm"
            aria-label="確認用パスワードを表示"
            aria-pressed="false">
            <i class="fas fa-eye-slash" aria-hidden="true"></i>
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