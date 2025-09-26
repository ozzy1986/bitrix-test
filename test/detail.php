<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Детальная новость");

CModule::IncludeModule("iblock");

$elementId = (int)$_GET['ID'];

if ($elementId > 0) {
    $res = CIBlockElement::GetList(
        [],
        ['IBLOCK_ID' => 3, 'ID' => $elementId, 'ACTIVE' => 'Y'],
        false,
        false,
        ['ID', 'NAME', 'ACTIVE_FROM', 'DETAIL_TEXT', 'DETAIL_PICTURE', 'PROPERTY_COST', 'PROPERTY_FEATURE']
    );

    if ($item = $res->Fetch()) {
        $APPLICATION->SetTitle($item['NAME']);
        
        // Обработка изображения
        if ($item['DETAIL_PICTURE']) {
            $item['DETAIL_PICTURE'] = CFile::GetFileArray($item['DETAIL_PICTURE']);
        }
        
        // Форматирование даты
        if ($item['ACTIVE_FROM']) {
            $item['DISPLAY_ACTIVE_FROM'] = CIBlockFormatProperties::DateFormat(
                "d.m.Y H:i",
                MakeTimeStamp($item['ACTIVE_FROM'], CSite::GetDateFormat())
            );
        }
        ?>
        
        <div class="news-detail">
            <h1><?= htmlspecialchars($item['NAME']) ?></h1>
            
            <div class="news-detail-meta">
                <div class="news-detail-date">
                    <?= $item['DISPLAY_ACTIVE_FROM'] ?>
                </div>
                <?php if ($item['PROPERTY_COST_VALUE']): ?>
                    <div class="news-detail-cost">
                        Стоимость: <?= number_format($item['PROPERTY_COST_VALUE'], 2) ?> руб.
                    </div>
                <?php endif; ?>
                <?php if ($item['PROPERTY_FEATURE_VALUE']): ?>
                    <div class="news-detail-feature">
                        Особенность: <?= htmlspecialchars($item['PROPERTY_FEATURE_VALUE']) ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if ($item['DETAIL_PICTURE']): ?>
                <div class="news-detail-image">
                    <img src="<?= $item['DETAIL_PICTURE']['SRC'] ?>" 
                         alt="<?= htmlspecialchars($item['NAME']) ?>"
                         width="<?= $item['DETAIL_PICTURE']['WIDTH'] ?>"
                         height="<?= $item['DETAIL_PICTURE']['HEIGHT'] ?>">
                </div>
            <?php endif; ?>
            
            <div class="news-detail-text">
                <?= $item['DETAIL_TEXT'] ?>
            </div>
            
            <div class="news-detail-actions">
                <a href="/test/" class="btn btn-primary">← Назад к списку</a>
            </div>
        </div>
        
        <style>
        .news-detail {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .news-detail h1 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .news-detail-meta {
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
        }
        
        .news-detail-meta > div {
            margin-bottom: 8px;
        }
        
        .news-detail-cost {
            font-weight: 500;
            color: #333;
        }
        
        .news-detail-feature {
            font-weight: 500;
            color: #333;
        }
        
        .news-detail-image {
            margin-bottom: 20px;
        }
        
        .news-detail-image img {
            max-width: 100%;
            height: auto;
            border-radius: 6px;
        }
        
        .news-detail-text {
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .news-detail-actions {
            margin-top: 30px;
        }
        
        .btn {
            padding: 8px 16px;
            border: 1px solid #007bff;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: background-color 0.2s;
        }
        
        .btn-primary {
            background: #fff;
            color: #007bff;
            border-color: #007bff;
        }
        
        .btn-primary:hover {
            background: #f8f9fa;
            border-color: #007bff;
            color: #007bff;
        }
        </style>
        
        <?php
    } else {
        $APPLICATION->SetTitle("Новость не найдена");
        ?>
        <div class="news-not-found">
            <h1>Новость не найдена</h1>
            <p>Запрашиваемая новость не существует или была удалена.</p>
            <a href="/test/" class="btn btn-primary">← Назад к списку</a>
        </div>
        <?php
    }
} else {
    $APPLICATION->SetTitle("Ошибка");
    ?>
    <div class="news-error">
        <h1>Ошибка</h1>
        <p>Не указан ID новости.</p>
        <a href="/test/" class="btn btn-primary">← Назад к списку</a>
    </div>
    <?php
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
