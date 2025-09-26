<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Фильтр новостей");
?>

<?php
// Пример использования компонента
$APPLICATION->IncludeComponent(
    "custom:news.filter",
    ".default",
    [
        "IBLOCK_ID" => "1", // ID инфоблока "Новости"
        "NEWS_COUNT" => "20",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600",
        "AJAX_MODE" => "Y",
        "AJAX_OPTION_JUMP" => "N",
        "AJAX_OPTION_STYLE" => "Y",
        "AJAX_OPTION_HISTORY" => "N"
    ],
    false
);
?>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>
