// 評価が選択されたときに保存ボタンを有効にする
(() => {
    const form = document.querySelector('#review-form');
    const button = form?.querySelector('.review-submit');
    if (!form || !button) return;
    const updateButton = () => {
        button.disabled = !form.querySelector(
            'input[name="rating"]:checked'
        );
    };
    form.addEventListener('change', updateButton);
    // 保存中の二重送信を防ぐ
    form.addEventListener('submit', () => {
        button.disabled = true;
    });

    window.addEventListener('pageshow', updateButton);

    updateButton();
})();