<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

// Устанавливаем заголовок для AJAX
header('Content-Type: text/html; charset=utf-8');

// Обрабатываем POST данные
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Копируем POST данные в $_REQUEST для компонента
    $_REQUEST = array_merge($_REQUEST, $_POST);
    
    $APPLICATION->IncludeComponent(
        "custom:news.filter",
        ".default",
        [
            "IBLOCK_ID" => 3,
            "NEWS_COUNT" => 20,
            "AJAX_MODE" => "Y"
        ]
    );
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
