<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = [
    "NAME" => "Список новостей с фильтром",
    "DESCRIPTION" => "Выводит новости с фильтром по названию, стоимости и дате активности",
    "ICON" => "/images/icon.gif",
    "SORT" => 10,
    "PATH" => [
        "ID" => "custom",
        "NAME" => "Custom компоненты",
        "CHILD" => [
            "ID" => "news",
            "NAME" => "Новости"
        ]
    ],
];
