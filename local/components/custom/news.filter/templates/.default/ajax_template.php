<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/** @var array $arResult */
?>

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
