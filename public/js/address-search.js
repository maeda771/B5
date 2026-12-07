// 郵便番号から住所を検索する共通処理

(() => {
    document.querySelectorAll('[data-address-search]').forEach(button => {
        const form = button.closest('form');
        const postal = form?.querySelector(button.dataset.postalTarget);
        const address = form?.querySelector(button.dataset.addressTarget);
        const message = form?.querySelector('[data-address-message]');

        if (!postal || !address || !message) return;

        button.addEventListener('click', async () => {
            if (button.disabled) return;

            const zipcode = postal.value.trim();

            if (!/^[0-9]{7}$/.test(zipcode)) {
                message.textContent =
                    '郵便番号はハイフンなしの半角数字7桁で入力してください。';
                postal.focus();
                return;
            }

            button.disabled = true;
            message.textContent = '住所を検索しています...';

            try {
                // zipcloudのAPIを利用して住所を検索する
                const response = await fetch(
                    'https://zipcloud.ibsnet.co.jp/api/search?'
                    + new URLSearchParams({ zipcode }),
                    { signal: AbortSignal.timeout(10000) }
                );

                if (!response.ok) {
                    throw new Error('住所検索に失敗しました。');
                }

                const result = await response.json();

                // 検索中に郵便番号が変わった場合は反映しない
                if (postal.value.trim() !== zipcode) {
                    message.textContent =
                        '郵便番号が変更されました。もう一度検索してください。';
                    return;
                }

                if (result.status !== 200) {
                    message.textContent =
                        '住所を検索できませんでした。入力内容を確認してください。';
                    return;
                }

                if (!result.results?.length) {
                    message.textContent =
                        '住所が見つかりませんでした。郵便番号を確認してください。';
                    return;
                }

                // 複数候補がある場合は、誤った住所を自動入力しない。
                if (result.results.length > 1) {
                    message.textContent =
                        '複数の住所が該当しました。住所を手入力してください。';
                    address.focus();
                    return;
                }

                const found = result.results[0];

                address.value =
                    found.address1 + found.address2 + found.address3;

                address.dispatchEvent(
                    new Event('input', { bubbles: true })
                );

                message.textContent =
                    '住所を入力しました。続けて番地を入力してください。';
                address.focus();
            } catch (error) {
                message.textContent =
                    '通信に失敗しました。再度検索するか、住所を手入力してください。';
            } finally {
                button.disabled = false;
            }
        });
    });
})();