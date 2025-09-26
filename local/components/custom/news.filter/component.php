<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

CModule::IncludeModule("iblock");

// Получаем параметры
$iblockId = $arParams["IBLOCK_ID"] ?? 3;
$newsCount = (int)($arParams["NEWS_COUNT"] ?? 20);
$ajaxMode = $arParams["AJAX_MODE"] ?? "N";

// Получаем значения фильтра из $_REQUEST
$filterName = $_REQUEST['filter_name'] ?? '';
$filterCostFrom = $_REQUEST['filter_cost_from'] ?? '';
$filterCostTo = $_REQUEST['filter_cost_to'] ?? '';
$filterDate = $_REQUEST['filter_date'] ?? 'all';

// Проверяем, это AJAX запрос?
$isAjax = ($ajaxMode === "Y") || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

// Базовый фильтр
$arFilter = [
    'IBLOCK_ID' => $iblockId,
    'ACTIVE' => 'Y',
    'ACTIVE_DATE' => 'Y'
];

// Фильтр по названию
if ($filterName) {
    $arFilter['%NAME'] = $filterName;
}

// Фильтр по стоимости
if ($filterCostFrom !== '') {
    $arFilter['>=PROPERTY_COST'] = (float)$filterCostFrom;
}
if ($filterCostTo !== '') {
    $arFilter['<=PROPERTY_COST'] = (float)$filterCostTo;
}

// Фильтр по дате активности
if ($filterDate === 'month') {
    $arFilter['>=ACTIVE_FROM'] = date('d.m.Y H:i:s', strtotime('first day of this month'));
} elseif ($filterDate === 'week') {
    $arFilter['>=ACTIVE_FROM'] = date('d.m.Y H:i:s', strtotime('-7 days'));
}

// Получение данных
$arResult['ITEMS'] = [];
$arResult['FILTER_VALUES'] = [
    'filter_name' => $filterName,
    'filter_cost_from' => $filterCostFrom,
    'filter_cost_to' => $filterCostTo,
    'filter_date' => $filterDate
];

$res = CIBlockElement::GetList(
    ['ACTIVE_FROM' => 'DESC', 'ID' => 'DESC'],
    $arFilter,
    false,
    ['nTopCount' => $newsCount],
    ['ID', 'NAME', 'ACTIVE_FROM', 'PREVIEW_TEXT', 'PREVIEW_PICTURE', 'DETAIL_PAGE_URL', 'PROPERTY_COST', 'PROPERTY_FEATURE']
);

    while ($item = $res->Fetch()) {
        // Обработка изображения
        if ($item['PREVIEW_PICTURE']) {
            $item['PREVIEW_PICTURE'] = CFile::GetFileArray($item['PREVIEW_PICTURE']);
        }
        
        // Форматирование даты
        if ($item['ACTIVE_FROM']) {
            $item['DISPLAY_ACTIVE_FROM'] = CIBlockFormatProperties::DateFormat(
                "d.m.Y",
                MakeTimeStamp($item['ACTIVE_FROM'], CSite::GetDateFormat())
            );
        }
        
        // Формируем правильный URL для детальной страницы
        $item['DETAIL_PAGE_URL'] = '/test/detail.php?ID=' . $item['ID'];
        
        $arResult['ITEMS'][] = $item;
    }

// Если это AJAX запрос, используем упрощенный шаблон
if ($isAjax) {
    $APPLICATION->RestartBuffer();
    
    // Определяем путь к шаблону напрямую
    $templateFolder = $_SERVER['DOCUMENT_ROOT'] . '/local/components/custom/news.filter/templates/.default';
    $ajaxTemplatePath = $templateFolder . "/ajax_template.php";
    
    if (file_exists($ajaxTemplatePath)) {
        include($ajaxTemplatePath);
    } else {
        // Fallback - выводим результаты напрямую
        if (!empty($arResult['ITEMS'])): ?>
            <div class="news-list">
                <?php foreach ($arResult['ITEMS'] as $news): ?>
                    <div class="news-item">
                        <div class="news-item-content">
                            <?php if ($news['PREVIEW_PICTURE']): ?>
                                <div class="news-item-image">
                                    <img src="<?=$news['PREVIEW_PICTURE']['SRC']?>" 
                                         alt="<?=htmlspecialchars($news['NAME'])?>"
                                         width="<?=$news['PREVIEW_PICTURE']['WIDTH']?>"
                                         height="<?=$news['PREVIEW_PICTURE']['HEIGHT']?>">
                                </div>
                            <?php endif; ?>
                            
                            <div class="news-item-text">
                                <h3 class="news-item-title">
                                    <a href="/test/detail.php?ID=<?=$news['ID']?>">
                                        <?=htmlspecialchars($news['NAME'])?>
                                    </a>
                                </h3>
                                
                                <div class="news-item-meta">
                                    <span class="news-item-date">
                                        <?=$news['DISPLAY_ACTIVE_FROM']?>
                                    </span>
                                    <?php if ($news['PROPERTY_COST_VALUE']): ?>
                                        <span class="news-item-cost">
                                            Стоимость: <?=number_format($news['PROPERTY_COST_VALUE'], 2)?> руб.
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($news['PROPERTY_FEATURE_VALUE']): ?>
                                        <span class="news-item-feature">
                                            Особенность: <?=htmlspecialchars($news['PROPERTY_FEATURE_VALUE'])?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($news['PREVIEW_TEXT']): ?>
                                    <div class="news-item-preview">
                                        <?=$news['PREVIEW_TEXT']?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="news-item-actions">
                                    <a href="/test/detail.php?ID=<?=$news['ID']?>" class="read-more">Открыть</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <p>Новостей не найдено.</p>
            </div>
        <?php endif;
    }
    die();
}

// Подключаем шаблон
$this->IncludeComponentTemplate();
