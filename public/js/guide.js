// ガイドページを取得
const pages = document.querySelectorAll(".guide-page");

// ステップを取得
const steps = document.querySelectorAll(".step");

// ボタンを取得
const nextButton = document.getElementById("next-button");
const backButton = document.getElementById("back-button");

// ページ数表示
const pageCount = document.getElementById("page-count");

// 現在のページ
let currentPage = 0;


// ページを切り替える関数
function showPage() {

    // すべてのページを非表示
    pages.forEach(function(page) {
        page.classList.remove("active");
    });

    // 現在のページを表示
    pages[currentPage].classList.add("active");


    // ステップの色を変更
    steps.forEach(function(step, index) {

        if (index <= currentPage && currentPage < 5) {
            step.classList.add("active");
        } else if (currentPage === 5) {
            step.classList.add("active");
        } else {
            step.classList.remove("active");
        }

    });


    // ページ数を更新
    pageCount.textContent = (currentPage + 1) + " / 6";


    // 戻るボタン
    if (currentPage === 0) {
        backButton.style.visibility = "hidden";
    } else {
        backButton.style.visibility = "visible";
    }


    // 最後のページ
    if (currentPage === 5) {
        nextButton.textContent = "トップページへ";
    } else {
        nextButton.textContent = "つぎへ";
    }

}


// 次へボタン
nextButton.addEventListener("click", function() {

    if (currentPage < 5) {

        currentPage++;
        showPage();

    } else {

        // トップページへ移動
        location.href = "index.php";

    }

});


// 戻るボタン
backButton.addEventListener("click", function() {

    if (currentPage > 0) {

        currentPage--;
        showPage();

    }

});


// 最初のページを表示
showPage();