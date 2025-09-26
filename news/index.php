<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Новости с фильтром");
?>

<div class="news-page">
    <div class="page-header">
        <h1><?= $APPLICATION->GetTitle() ?></h1>
        <p>Список новостей с возможностью фильтрации</p>
    </div>

    <?php
    $APPLICATION->IncludeComponent(
        "custom:news.filter",
        ".default",
        [
            "IBLOCK_ID" => 1, // Замените на ID вашего инфоблока
            "NEWS_COUNT" => 20
        ]
    );
    ?>
</div>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>