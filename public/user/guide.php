<!-- U05 ガイド一連画面 -->
<!-- 実装する機能：お買い物の流れを案内する。次へ・前へ・説明終了の操作。 -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お買い物ガイド</title>
    <link rel="stylesheet" href="../css/guide.css">
    <script src="../js/guide.js" defer></script>
</head>
<body>
    <div class="guide-container">
        <!-- タイトル -->
        <header class="guide-header">
            <h1>お買い物の流れ</h1>
        </header>
        <!-- ステップ表示 -->
        <div class="step-area">
            <div class="step active">
                <span>1</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <span>2</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <span>3</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <span>4</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <span>5</span>
            </div>
        </div>
        <!-- ガイド内容 -->
        <main class="guide-content">
            <!-- 1ページ目 -->
            <section class="guide-page active">
                <p class="page-number">STEP 1</p>
                <h2>商品を探しましょう</h2>
                <p class="description">
                    まずは、欲しい商品を探してみましょう。
                    <br>
                    カテゴリーから選んだり、検索ボタンから
                    商品名を入力して探すことができます。
                </p>
                <div class="image-area">
                    <img src="../images/guide/step1.png"
                         alt="トップページの画面"
                         onerror="this.style.display='none'">
                    <p>ここにトップページの画像を入れます</p>
                </div>
                <p class="point">
                    ポイント：気になるカテゴリーを押してみましょう！
                </p>
            </section>
            <!-- 2ページ目 -->
            <section class="guide-page">
                <p class="page-number">STEP 2</p>
                <h2>気になる商品を選びましょう</h2>
                <p class="description">
                    欲しい商品が見つかったら、
                    商品の写真や名前を押してみましょう。
                    <br>
                    商品の詳しい説明や値段を確認できます。
                </p>
                <div class="image-area">
                    <img src="../images/guide/step2.png"
                         alt="商品一覧の画面"
                         onerror="this.style.display='none'">
                    <p>ここに商品一覧の画像を入れます</p>
                </div>
                <p class="point">
                    ポイント：値段や商品の内容をよく確認しましょう！
                </p>
            </section>
            <!-- 3ページ目 -->
            <section class="guide-page">
                <p class="page-number">STEP 3</p>
                <h2>買いたい商品をカートに入れましょう</h2>
                <p class="description">
                    商品が決まったら、色やサイズ、
                    買いたい個数を選びましょう。
                    <br>
                    選び終わったら「カートに入れる」を押します。
                </p>
                <div class="image-area">
                    <img src="../images/guide/step3.png"
                         alt="商品詳細の画面"
                         onerror="this.style.display='none'">
                    <p>ここに商品詳細の画像を入れます</p>
                </div>
                <p class="point">
                    ポイント：色・サイズ・個数を確認しましょう！
                </p>
            </section>
            <!-- 4ページ目 -->
            <section class="guide-page">
                <p class="page-number">STEP 4</p>
                <h2>買い物かごの中身を確認しましょう</h2>
                <p class="description">
                    買い物かごを開いて、
                    入れた商品を確認しましょう。
                    <br>
                    商品の個数や金額に間違いがなければ、
                    「購入手続きへ」を押します。
                </p>
                <div class="image-area">
                    <img src="../images/guide/step4.png"
                         alt="買い物かごの画面"
                         onerror="this.style.display='none'">
                    <p>ここに買い物かごの画像を入れます</p>
                </div>
                <p class="point">
                    ポイント：商品と個数に間違いがないか確認しましょう！
                </p>
            </section>
            <!-- 5ページ目 -->
            <section class="guide-page">
                <p class="page-number">STEP 5</p>
                <h2>お届け先と注文内容を確認しましょう</h2>
                <p class="description">
                    商品を届ける住所やお支払い金額を確認しましょう。
                    <br>
                    間違いがなければ、
                    「注文を確定する」を押してください。
                </p>
                <div class="image-area">
                    <img src="../images/guide/step5.png"
                         alt="注文確認の画面"
                         onerror="this.style.display='none'">
                    <p>ここに注文確認の画像を入れます</p>
                </div>
                <p class="point">
                    ポイント：住所と金額を最後に確認しましょう！
                </p>
            </section>
            <!-- 6ページ目 -->
            <section class="guide-page completion">
                <div class="complete-icon">✓</div>
                <h2>お買い物完了です！</h2>
                <p class="description">
                    ご注文ありがとうございます。
                    <br>
                    これでお買い物は完了です。
                    <br><br>
                    注文した商品は「マイページ」の
                    注文履歴から確認できます。
                    <br><br>
                    ぜひ、またお買い物をお楽しみください！
                </p>
            </section>
        </main>
        <!-- ページ切り替えボタン -->
        <div class="button-area">
            <button type="button" id="back-button" class="back-button">
                前に戻る
            </button>
            <span id="page-count">1 / 6</span>
            <button type="button" id="next-button" class="next-button">
                つぎへ
            </button>
        </div>
    </div>
</body>
</html>