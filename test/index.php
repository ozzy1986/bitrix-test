<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Тестовый компонент фильтрации новостей");

// Подключаем CSS и JS для компонента
$APPLICATION->SetAdditionalCSS("/local/components/custom/news.filter/templates/.default/style.css");
$APPLICATION->AddHeadScript("/local/components/custom/news.filter/templates/.default/script.js");
?>

<div class="container">
    <h1><?= $APPLICATION->GetTitle() ?></h1>

    <?php
    // Подключаем наш компонент
    $APPLICATION->IncludeComponent(
        "custom:news.filter", // namespace:имя_компонента
        ".default",           // шаблон компонента
        [
            "IBLOCK_ID" => 3, // Замени на реальный ID твоего инфоблока "Новости"
            "NEWS_COUNT" => 20
        ]
    );
    ?>

</div>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>
