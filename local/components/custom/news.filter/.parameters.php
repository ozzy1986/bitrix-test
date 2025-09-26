<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentParameters = [
    "GROUPS" => [
        "SETTINGS" => [
            "NAME" => "Настройки",
            "SORT" => 100
        ]
    ],
    "PARAMETERS" => [
        "IBLOCK_ID" => [
            "PARENT" => "SETTINGS",
            "NAME" => "ID инфоблока",
            "TYPE" => "STRING",
            "DEFAULT" => "1"
        ],
        "NEWS_COUNT" => [
            "PARENT" => "SETTINGS",
            "NAME" => "Количество элементов на странице",
            "TYPE" => "STRING",
            "DEFAULT" => "20"
        ]
    ]
];

// Получение списка инфоблоков для выбора
if (CModule::IncludeModule("iblock"))
{
    $arIBlocks = [];
    $rsIBlocks = CIBlock::GetList(["SORT" => "ASC"], ["ACTIVE" => "Y"]);
    while ($arIBlock = $rsIBlocks->Fetch())
    {
        $arIBlocks[$arIBlock["ID"]] = "[" . $arIBlock["ID"] . "] " . $arIBlock["NAME"];
    }
    
    $arComponentParameters["PARAMETERS"]["IBLOCK_ID"]["TYPE"] = "LIST";
    $arComponentParameters["PARAMETERS"]["IBLOCK_ID"]["VALUES"] = $arIBlocks;
}
