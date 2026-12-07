// 指定されたパスワード欄の表示・非表示を切り替える共通処理

function togglePassword(
    inputId = "password",
    iconId = "eyeIcon"
) {
    const password = document.getElementById(inputId);
    const eyeIcon = document.getElementById(iconId);

    if (!password || !eyeIcon) return;

    if (password.type === "password") {
        password.type = "text";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    } else {
        password.type = "password";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
    }
}