<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/** @var array $arResult */
/** @var array $arParams */
/** @var string $templateFolder */

// Подключаем CSS и JS файлы только если не AJAX режим
if (!isset($arParams["AJAX_MODE"]) || $arParams["AJAX_MODE"] !== "Y") {
    $APPLICATION->SetAdditionalCSS($templateFolder . "/style.css");
    $APPLICATION->AddHeadScript($templateFolder . "/script.js");
}
?>

<div class="news-filter-container">
    <!-- Форма фильтрации -->
    <form id="news-filter-form" method="get" class="news-filter-form">
        <div class="filter-row">
            <div class="filter-field">
                <label for="filter_name">Поиск по названию:</label>
                <input type="text" 
                       id="filter_name" 
                       name="filter_name" 
                       placeholder="Введите название новости"
                       value="<?=htmlspecialchars($arResult['FILTER_VALUES']['filter_name'])?>">
            </div>
            
            <div class="filter-field">
                <label for="filter_cost_from">Стоимость от:</label>
                <input type="number" 
                       id="filter_cost_from" 
                       name="filter_cost_from" 
                       placeholder="0"
                       min="0" 
                       step="0.01"
                       value="<?=htmlspecialchars($arResult['FILTER_VALUES']['filter_cost_from'])?>">
            </div>
            
            <div class="filter-field">
                <label for="filter_cost_to">Стоимость до:</label>
                <input type="number" 
                       id="filter_cost_to" 
                       name="filter_cost_to" 
                       placeholder="1000"
                       min="0" 
                       step="0.01"
                       value="<?=htmlspecialchars($arResult['FILTER_VALUES']['filter_cost_to'])?>">
            </div>
            
            <div class="filter-field">
                <label for="filter_date">Период:</label>
                <select id="filter_date" name="filter_date">
                    <option value="all" <?=$arResult['FILTER_VALUES']['filter_date'] === 'all' ? 'selected' : ''?>>За всё время</option>
                    <option value="month" <?=$arResult['FILTER_VALUES']['filter_date'] === 'month' ? 'selected' : ''?>>За этот месяц</option>
                    <option value="week" <?=$arResult['FILTER_VALUES']['filter_date'] === 'week' ? 'selected' : ''?>>За эту неделю</option>
                </select>
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Фильтровать</button>
                <a href="?" class="btn btn-secondary">Сбросить</a>
            </div>
        </div>
    </form>

    <!-- Результаты -->
    <div id="news-results" class="news-results">
        <?php if (!empty($arResult['ITEMS'])): ?>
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
        <?php endif; ?>
    </div>
</div>
