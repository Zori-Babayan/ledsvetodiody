<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Catalog\ProductTable;

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CatalogSectionComponent $component
 * @var CBitrixComponentTemplate $this
 * @var string $templateName
 * @var string $componentPath
 * @var string $templateFolder
 */

$this->setFrameMode(true);
$this->addExternalCss('/bitrix/css/main/bootstrap.css');

$templateLibrary = array('popup', 'fx', 'ui.fonts.opensans');
$currencyList = '';

if (!empty($arResult['CURRENCIES'])) {
    $templateLibrary[] = 'currency';
    $currencyList = CUtil::PhpToJSObject($arResult['CURRENCIES'], false, true, true);
}

$haveOffers = !empty($arResult['OFFERS']);

$templateData = [
    'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
    'TEMPLATE_LIBRARY' => $templateLibrary,
    'CURRENCIES' => $currencyList,
    'ITEM' => [
        'ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
    ],
];
if ($haveOffers) {
    $templateData['ITEM']['OFFERS_SELECTED'] = $arResult['OFFERS_SELECTED'];
    $templateData['ITEM']['JS_OFFERS'] = $arResult['JS_OFFERS'];
}
unset($currencyList, $templateLibrary);

$mainId = $this->GetEditAreaId($arResult['ID']);
$itemIds = array(
    'ID' => $mainId,
    'DISCOUNT_PERCENT_ID' => $mainId . '_dsc_pict',
    'STICKER_ID' => $mainId . '_sticker',
    'BIG_SLIDER_ID' => $mainId . '_big_slider',
    'BIG_IMG_CONT_ID' => $mainId . '_bigimg_cont',
    'SLIDER_CONT_ID' => $mainId . '_slider_cont',
    'OLD_PRICE_ID' => $mainId . '_old_price',
    'PRICE_ID' => $mainId . '_price',
    'DESCRIPTION_ID' => $mainId . '_description',
    'DISCOUNT_PRICE_ID' => $mainId . '_price_discount',
    'PRICE_TOTAL' => $mainId . '_price_total',
    'SLIDER_CONT_OF_ID' => $mainId . '_slider_cont_',
    'QUANTITY_ID' => $mainId . '_quantity',
    'QUANTITY_DOWN_ID' => $mainId . '_quant_down',
    'QUANTITY_UP_ID' => $mainId . '_quant_up',
    'QUANTITY_MEASURE' => $mainId . '_quant_measure',
    'QUANTITY_LIMIT' => $mainId . '_quant_limit',
    'BUY_LINK' => $mainId . '_buy_link',
    'ADD_BASKET_LINK' => $mainId . '_add_basket_link',
    'BASKET_ACTIONS_ID' => $mainId . '_basket_actions',
    'NOT_AVAILABLE_MESS' => $mainId . '_not_avail',
    'COMPARE_LINK' => $mainId . '_compare_link',
    'TREE_ID' => $mainId . '_skudiv',
    'DISPLAY_PROP_DIV' => $mainId . '_sku_prop',
    'DISPLAY_MAIN_PROP_DIV' => $mainId . '_main_sku_prop',
    'OFFER_GROUP' => $mainId . '_set_group_',
    'BASKET_PROP_DIV' => $mainId . '_basket_prop',
    'SUBSCRIBE_LINK' => $mainId . '_subscribe',
    'TABS_ID' => $mainId . '_tabs',
    'TAB_CONTAINERS_ID' => $mainId . '_tab_containers',
    'SMALL_CARD_PANEL_ID' => $mainId . '_small_card_panel',
    'TABS_PANEL_ID' => $mainId . '_tabs_panel'
);
$obName = $templateData['JS_OBJ'] = 'ob' . preg_replace('/[^a-zA-Z0-9_]/', 'x', $mainId);
$name = !empty($arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'])
    ? $arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']
    : $arResult['NAME'];
$title = !empty($arResult['IPROPERTY_VALUES']['ELEMENT_DETAIL_PICTURE_FILE_TITLE'])
    ? $arResult['IPROPERTY_VALUES']['ELEMENT_DETAIL_PICTURE_FILE_TITLE']
    : $arResult['NAME'];
$alt = !empty($arResult['IPROPERTY_VALUES']['ELEMENT_DETAIL_PICTURE_FILE_ALT'])
    ? $arResult['IPROPERTY_VALUES']['ELEMENT_DETAIL_PICTURE_FILE_ALT']
    : $arResult['NAME'];

if ($haveOffers) {
    $actualItem = $arResult['OFFERS'][$arResult['OFFERS_SELECTED']] ?? reset($arResult['OFFERS']);
    $showSliderControls = false;

    foreach ($arResult['OFFERS'] as $offer) {
        if ($offer['MORE_PHOTO_COUNT'] > 1) {
            $showSliderControls = true;
            break;
        }
    }
} else {
    $actualItem = $arResult;
    $showSliderControls = $arResult['MORE_PHOTO_COUNT'] > 1;
}

$skuProps = array();
$price = $actualItem['ITEM_PRICES'][$actualItem['ITEM_PRICE_SELECTED']];
$measureRatio = $actualItem['ITEM_MEASURE_RATIOS'][$actualItem['ITEM_MEASURE_RATIO_SELECTED']]['RATIO'];
$showDiscount = $price['PERCENT'] > 0;

if ($arParams['SHOW_SKU_DESCRIPTION'] === 'Y') {
    $skuDescription = false;
    foreach ($arResult['OFFERS'] as $offer) {
        if ($offer['DETAIL_TEXT'] != '' || $offer['PREVIEW_TEXT'] != '') {
            $skuDescription = true;
            break;
        }
    }
    $showDescription = $skuDescription || !empty($arResult['PREVIEW_TEXT']) || !empty($arResult['DETAIL_TEXT']);
} else {
    $showDescription = !empty($arResult['PREVIEW_TEXT']) || !empty($arResult['DETAIL_TEXT']);
}

$showBuyBtn = in_array('BUY', $arParams['ADD_TO_BASKET_ACTION']);
$buyButtonClassName = in_array('BUY', $arParams['ADD_TO_BASKET_ACTION_PRIMARY']) ? 'btn-default' : 'btn-link';
$showAddBtn = in_array('ADD', $arParams['ADD_TO_BASKET_ACTION']);
$showButtonClassName = in_array('ADD', $arParams['ADD_TO_BASKET_ACTION_PRIMARY']) ? 'btn-default' : 'btn-link';
$showSubscribe = $arParams['PRODUCT_SUBSCRIPTION'] === 'Y' && ($arResult['PRODUCT']['SUBSCRIBE'] === 'Y' || $haveOffers);

$arParams['MESS_BTN_BUY'] = $arParams['MESS_BTN_BUY'] ?: Loc::getMessage('CT_BCE_CATALOG_BUY');
$arParams['MESS_BTN_ADD_TO_BASKET'] = $arParams['MESS_BTN_ADD_TO_BASKET'] ?: Loc::getMessage('CT_BCE_CATALOG_ADD');

if ($arResult['MODULES']['catalog'] && $arResult['PRODUCT']['TYPE'] === ProductTable::TYPE_SERVICE) {
    $arParams['~MESS_NOT_AVAILABLE_SERVICE'] ??= '';
    $arParams['~MESS_NOT_AVAILABLE'] = $arParams['~MESS_NOT_AVAILABLE_SERVICE']
        ?: Loc::getMessage('CT_BCE_CATALOG_NOT_AVAILABLE_SERVICE');

    $arParams['MESS_NOT_AVAILABLE_SERVICE'] ??= '';
    $arParams['MESS_NOT_AVAILABLE'] = $arParams['MESS_NOT_AVAILABLE_SERVICE']
        ?: Loc::getMessage('CT_BCE_CATALOG_NOT_AVAILABLE_SERVICE');
} else {
    $arParams['~MESS_NOT_AVAILABLE'] ??= '';
    $arParams['~MESS_NOT_AVAILABLE'] = $arParams['~MESS_NOT_AVAILABLE']
        ?: Loc::getMessage('CT_BCE_CATALOG_NOT_AVAILABLE');

    $arParams['MESS_NOT_AVAILABLE'] ??= '';
    $arParams['MESS_NOT_AVAILABLE'] = $arParams['MESS_NOT_AVAILABLE']
        ?: Loc::getMessage('CT_BCE_CATALOG_NOT_AVAILABLE');
}

$arParams['MESS_BTN_COMPARE'] = $arParams['MESS_BTN_COMPARE'] ?: Loc::getMessage('CT_BCE_CATALOG_COMPARE');
$arParams['MESS_PRICE_RANGES_TITLE'] = $arParams['MESS_PRICE_RANGES_TITLE'] ?: Loc::getMessage('CT_BCE_CATALOG_PRICE_RANGES_TITLE');
$arParams['MESS_DESCRIPTION_TAB'] = $arParams['MESS_DESCRIPTION_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_DESCRIPTION_TAB');
$arParams['MESS_PROPERTIES_TAB'] = $arParams['MESS_PROPERTIES_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_PROPERTIES_TAB');
$arParams['MESS_COMMENTS_TAB'] = $arParams['MESS_COMMENTS_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_COMMENTS_TAB');
$arParams['MESS_SHOW_MAX_QUANTITY'] = $arParams['MESS_SHOW_MAX_QUANTITY'] ?: Loc::getMessage('CT_BCE_CATALOG_SHOW_MAX_QUANTITY');
$arParams['MESS_RELATIVE_QUANTITY_MANY'] = $arParams['MESS_RELATIVE_QUANTITY_MANY'] ?: Loc::getMessage('CT_BCE_CATALOG_RELATIVE_QUANTITY_MANY');
$arParams['MESS_RELATIVE_QUANTITY_FEW'] = $arParams['MESS_RELATIVE_QUANTITY_FEW'] ?: Loc::getMessage('CT_BCE_CATALOG_RELATIVE_QUANTITY_FEW');

$positionClassMap = array(
    'left' => 'product-item-label-left',
    'center' => 'product-item-label-center',
    'right' => 'product-item-label-right',
    'bottom' => 'product-item-label-bottom',
    'middle' => 'product-item-label-middle',
    'top' => 'product-item-label-top'
);

if ($_REQUEST['quick_view'] == 'Y') {
    $APPLICATION->RestartBuffer();
    ?>
    <div class="quick-view-container">
        <h2><?= $arResult['NAME'] ?></h2>

        <div class="simple-slider">
            <?php if (!empty($actualItem['MORE_PHOTO'])): ?>
                <div class="slides-container">
                    <?php foreach ($actualItem['MORE_PHOTO'] as $index => $photo): ?>
                        <div class="slide<?= $index === 0 ? ' active' : '' ?>">
                            <img src="<?= $photo['SRC'] ?>" alt="<?= $alt ?>">
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($actualItem['MORE_PHOTO']) > 1): ?>
                    <div class="slider-controls">
                        <button class="prev-btn" type="button">‹</button>
                        <div class="slider-dots">
                            <?php foreach ($actualItem['MORE_PHOTO'] as $index => $photo): ?>
                                <span class="dot<?= $index === 0 ? ' active' : '' ?>" data-index="<?= $index ?>"></span>
                            <?php endforeach; ?>
                        </div>
                        <button class="next-btn" type="button">›</button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="quick-view-price"><?= $price['PRINT_RATIO_PRICE'] ?></div>
        <div class="quick-view-desc"></div>
        <!--<button class="button btn-primary">Купить</button>-->
    </div>

    <style>
        .quick-view-container {
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            font-family: Arial, sans-serif;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .quick-view-container h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .simple-slider {
            position: relative;
            margin-bottom: 20px;
            border-radius: 10px;
            overflow: hidden;
        }

        .slides-container {
            position: relative;
            width: 100%;
            height: 400px;
        }

        .slide {
            display: none; /* скрыт по умолчанию */
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            transition: opacity 0.5s ease;
            z-index: 0;
        }

        .slide.active {
            display: block; /* показываем активный */
            position: relative;
            z-index: 1;
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 10px;
        }

        .slider-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }

        .prev-btn, .next-btn {
            background-color: #eee;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .prev-btn:hover, .next-btn:hover {
            background-color: #ccc;
        }

        .slider-dots {
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
        }

        .dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background-color: #bbb;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
        }

        .dot.active {
            background-color: #333;
            transform: scale(1.2);
        }

        .quick-view-price {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin: 15px 0;
        }

        .quick-view-desc {
            text-align: center;
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
        }

        .btn.btn-primary {
            display: block;
            margin: 0 auto;
            padding: 12px 24px;
            background-color: #007bff;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn.btn-primary:hover {
            background-color: #0056b3;
        }
    </style>


    <script>
        (function initQuickViewSlider() {
            const container = document.querySelector('.quick-view-container');
            if (!container) return;

            const slides = container.querySelectorAll('.slide');
            const dots = container.querySelectorAll('.dot');
            const prevBtn = container.querySelector('.prev-btn');
            const nextBtn = container.querySelector('.next-btn');
            let currentIndex = 0;

            function showSlide(index) {
                if (!slides.length) return;
                if (index < 0) index = slides.length - 1;
                if (index >= slides.length) index = 0;

                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });

                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === index);
                });

                currentIndex = index;
            }

            if (dots.length) {
                dots.forEach(dot => {
                    dot.addEventListener('click', () => {
                        const index = parseInt(dot.getAttribute('data-index'));
                        showSlide(index);
                    });
                });
            }

            if (prevBtn) prevBtn.addEventListener('click', () => showSlide(currentIndex - 1));
            if (nextBtn) nextBtn.addEventListener('click', () => showSlide(currentIndex + 1));
        })();
    </script>
    <?php
    die();
}


$discountPositionClass = 'product-item-label-big';
if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y' && !empty($arParams['DISCOUNT_PERCENT_POSITION'])) {
    foreach (explode('-', $arParams['DISCOUNT_PERCENT_POSITION']) as $pos) {
        $discountPositionClass .= isset($positionClassMap[$pos]) ? ' ' . $positionClassMap[$pos] : '';
    }
}

$labelPositionClass = 'product-item-label-big';
if (!empty($arParams['LABEL_PROP_POSITION'])) {
    foreach (explode('-', $arParams['LABEL_PROP_POSITION']) as $pos) {
        $labelPositionClass .= isset($positionClassMap[$pos]) ? ' ' . $positionClassMap[$pos] : '';
    }
}
?>
    <section class="section-catalog-element" aria-labelledby="catalog-element">

        <?/*
        $res = CIBlockElement::GetByID($item["ID"]);
        if($ar_res = $res->GetNext())
            echo 'Просмотров: '.$ar_res['SHOW_COUNTER'];
        echo '<br>Дата первого показа: '.$ar_res['SHOW_COUNTER_START'];
        */?>


        <?/*$resElement = CIBlockElement::GetByID($arResult['ID'])->GetNext();*/?><!--
        <div class="counter-from">
            просмотры<b><?/*=$resElement["SHOW_COUNTER"];*/?></b>
        </div>-->
        <div class="catalog-element" id="<?= $itemIds['ID'] ?>"
             itemscope itemtype="http://schema.org/Product">

            <div class="catalog-element__inner container">
                <? if ($arParams['DISPLAY_NAME'] === 'Y') { ?>
                    <div class="catalog-element__title">
                    <h1><?= $name ?></h1>
                    </div><?
                } ?>
                <div class="catalog-element__info">
                    <div class="catalog-element__image">
                        <div class="product-item-detail-image"
                             data-entity="image">
                            <!--  <img src="<? /*= $arResult["DETAIL_PICTURE"]["SRC"] */ ?>"
                                 alt="<? /*= $arResult["DETAIL_PICTURE"]["ALT"] */ ?>"
                                 title="<? /*= $arResult["DETAIL_PICTURE"]["TITLE"] */ ?>">-->
                            <?
                            /*print_r($arResult["DETAIL_PICTURE"])*/
                            ?>

                            <div class="product-item-detail-slider-container" id="<?= $itemIds['BIG_SLIDER_ID'] ?>">
                                <span class="product-item-detail-slider-close" data-entity="close-popup"></span>
                                <div class="product-item-detail-slider-block
						<?= ($arParams['IMAGE_RESOLUTION'] === '1by1' ? 'product-item-detail-slider-block-square' : '') ?>"
                                     data-entity="images-slider-block">
                                        <span class="product-item-detail-slider-left" data-entity="slider-control-left"
                                              style="display: none;"></span>
                                    <span class="product-item-detail-slider-right"
                                          data-entity="slider-control-right" style="display: none;"></span>
                                    <div class="product-item-label-text <?= $labelPositionClass ?>"
                                         id="<?= $itemIds['STICKER_ID'] ?>"
                                        <?= (!$arResult['LABEL'] ? 'style="display: none;"' : '') ?>>
                                        <?php
                                        if ($arResult['LABEL'] && !empty($arResult['LABEL_ARRAY_VALUE'])) {
                                            foreach ($arResult['LABEL_ARRAY_VALUE'] as $code => $value) {
                                                ?>
                                                <div<?= (!isset($arParams['LABEL_PROP_MOBILE'][$code]) ? ' class="hidden-xs"' : '') ?>>
                                                    <span title="<?= $value ?>"><?= $value ?></span>
                                                </div>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </div>
                                    <?php
                                    if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y') {
                                        if ($haveOffers) {
                                            ?>
                                            <div class="product-item-label-ring <?= $discountPositionClass ?>"
                                                 id="<?= $itemIds['DISCOUNT_PERCENT_ID'] ?>"
                                                 style="display: none;">
                                            </div>
                                            <?php
                                        } else {
                                            if ($price['DISCOUNT'] > 0) {
                                                ?>
                                                <div class="product-item-label-ring <?= $discountPositionClass ?>"
                                                     id="<?= $itemIds['DISCOUNT_PERCENT_ID'] ?>"
                                                     title="<?= -$price['PERCENT'] ?>%">
                                                    <span><?= -$price['PERCENT'] ?>%</span>
                                                </div>
                                                <?php
                                            }
                                        }
                                    }
                                    ?>
                                    <div class="product-item-detail-slider-images-container"
                                         data-entity="images-container">
                                        <?php
                                        if (!empty($actualItem['MORE_PHOTO'])) {
                                            foreach ($actualItem['MORE_PHOTO'] as $key => $photo) {
                                                ?>
                                                <div class="product-item-detail-slider-image<?= ($key == 0 ? ' active' : '') ?>"
                                                     data-entity="image" data-id="<?= $photo['ID'] ?>">
                                                    <img src="<?= $photo['SRC'] ?>" alt="<?= $alt ?>"
                                                         title="<?= $title ?>"<?= ($key == 0 ? ' itemprop="image"' : '') ?>>
                                                </div>
                                                <?php
                                            }
                                        }

                                        if ($arParams['SLIDER_PROGRESS'] === 'Y') {
                                            ?>
                                            <div class="product-item-detail-slider-progress-bar"
                                                 data-entity="slider-progress-bar" style="width: 0;"></div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <?php
                                if ($showSliderControls) {
                                    if ($haveOffers) {
                                        foreach ($arResult['OFFERS'] as $keyOffer => $offer) {
                                            if (!isset($offer['MORE_PHOTO_COUNT']) || $offer['MORE_PHOTO_COUNT'] <= 0)
                                                continue;

                                            $strVisible = $arResult['OFFERS_SELECTED'] == $keyOffer ? '' : 'none';
                                            ?>
                                            <div class="product-item-detail-slider-controls-block"
                                                 id="<?= $itemIds['SLIDER_CONT_OF_ID'] . $offer['ID'] ?>"
                                                 style="display: <?= $strVisible ?>;">
                                                <?php
                                                foreach ($offer['MORE_PHOTO'] as $keyPhoto => $photo) {
                                                    ?>
                                                    <div class="product-item-detail-slider-controls-image<?= ($keyPhoto == 0 ? ' active' : '') ?>"
                                                         data-entity="slider-control"
                                                         data-value="<?= $offer['ID'] . '_' . $photo['ID'] ?>">
                                                        <img src="<?= $photo['SRC'] ?>">
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="product-item-detail-slider-controls-block"
                                             id="<?= $itemIds['SLIDER_CONT_ID'] ?>">
                                            <?php
                                            if (!empty($actualItem['MORE_PHOTO'])) {
                                                foreach ($actualItem['MORE_PHOTO'] as $key => $photo) {
                                                    ?>
                                                    <div class="product-item-detail-slider-controls-image<?= ($key == 0 ? ' active' : '') ?>"
                                                         data-entity="slider-control"
                                                         data-value="<?= $photo['ID'] ?>">
                                                        <img src="<?= $photo['SRC'] ?>">
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                            <?
                            foreach ($arParams['PRODUCT_PAY_BLOCK_ORDER'] as $blockName) {
                                switch ($blockName) {
                                    case 'rating':
                                        if ($arParams['USE_VOTE_RATING'] === 'Y') {
                                            $APPLICATION->IncludeComponent(
                                                'bitrix:iblock.vote',
                                                'stars',
                                                array(
                                                    'CUSTOM_SITE_ID' => $arParams['CUSTOM_SITE_ID'] ?? null,
                                                    'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
                                                    'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                                                    'ELEMENT_ID' => $arResult['ID'],
                                                    'ELEMENT_CODE' => '',
                                                    'MAX_VOTE' => '5',
                                                    'VOTE_NAMES' => array('1', '2', '3', '4', '5'),
                                                    'SET_STATUS_404' => 'N',
                                                    'DISPLAY_AS_RATING' => $arParams['VOTE_DISPLAY_AS_RATING'],
                                                    'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                                                    'CACHE_TIME' => $arParams['CACHE_TIME']
                                                ),
                                                $component,
                                                array('HIDE_ICONS' => 'Y')
                                            );
                                        }

                                        break;
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <div class="catalog-element__props">
                        <div class="catalog-element__props-subtitle">
                            <span>Краткое описание</span>
                            <p>Модель создана для подвесных и деревянных потолков.
                                За счет светодиодной лампы защищает прилегающую поверхность от нагревания.</p>
                        </div>
                        <span class="catalog-element__props-title h5">
                            <?= Loc::getMessage('CT_BCE_CATALOG_PROPERTIES_TAB') ?>
                        </span>
                        <ul class="catalog-element__props--list collapsed" id="propsList">
                            <?php
                            $excludedProperties = ['VIDEO_TAB', 'OPLATA_TAB', 'DOSTAVKA_TAB', 'SERTIFIKAT_TABS', 'CML2_TAXES', 'MORE_PHOTO', 'BLOG_POST_ID', 'CML2_TRAITS', 'CML2_BASE_UNIT', 'GARANTIYNYY_SROK', 'FILES'];

                            foreach ($arResult['PROPERTIES'] as $property) {
                                // Пропускаем свойство, если его код есть в списке исключений
                                if (in_array($property['CODE'], $excludedProperties)) {
                                    continue;
                                }
                                if (!empty($property['VALUE'])): ?>
                                    <li class="catalog-element__props--item">
                                        <span class="catalog-element__props--item-name"><?= $property['NAME'] ?></span>

                                        <span class="catalog-element__props--item-value"><?= $property['VALUE'] ?></span>
                                        <!--<span class="catalog-element__props--item-value"><? /*= $property['CODE']  */ ?></span>-->
                                    </li>
                                <?php endif;
                            }
                            unset($property); ?>
                        </ul>
                        <button class="catalog-element__props--toggle h5" id="toggleButton">
                            <span class="toggle-text">Раскрыть все</span>
                            <span class="catalog-element__props--toggle-icon toggle-icon">
        <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 1.00031L5 5.00031L1 1.00031" stroke="#1C1D1D" stroke-width="1.2"
                  stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
                        </button>


                        <style>

                            /* Анимированное скрытие элементов */
                            .catalog-element__props--list.collapsed .catalog-element__props--item:nth-child(n+11) {
                                max-height: 0;
                                padding-top: 0;
                                padding-bottom: 0;
                                border-bottom-width: 0;
                                opacity: 0;
                                margin-top: 0;
                                margin-bottom: 0;
                                transform: translateY(-10px);
                            }

                            .catalog-element__props--toggle.active .catalog-element__props--toggle-icon {
                                transform: rotate(180deg);
                            }
                        </style>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const list = document.getElementById('propsList');
                                const toggleButton = document.getElementById('toggleButton');
                                const textElement = toggleButton.querySelector('.toggle-text');
                                const iconElement = toggleButton.querySelector('.toggle-icon');
                                const items = list.querySelectorAll('.catalog-element__props--item');
                                const visibleCount = 10;

                                if (items.length > visibleCount) {
                                    list.classList.add('collapsed');
                                    toggleButton.style.display = 'inline-flex';
                                    updateToggleText();

                                    toggleButton.addEventListener('click', function () {
                                        const wasCollapsed = list.classList.contains('collapsed');

                                        if (!wasCollapsed) {
                                            // При сворачивании: сначала скроллим, потом меняем контент
                                            const buttonRect = toggleButton.getBoundingClientRect();
                                            const targetScroll = window.pageYOffset + buttonRect.top - 1500;

                                            window.scrollTo({
                                                top: targetScroll,
                                                behavior: 'smooth'
                                            });

                                            // Ждем завершения скролла и затем меняем контент
                                            setTimeout(() => {
                                                list.classList.add('collapsed');
                                                toggleButton.classList.remove('active');
                                                updateToggleText();
                                            }, 400); // Время должно совпадать с duration скролла
                                        } else {
                                            // При раскрытии: сразу меняем контент
                                            list.classList.remove('collapsed');
                                            toggleButton.classList.add('active');
                                            updateToggleText();
                                        }
                                    });

                                    function updateToggleText() {
                                        const isCollapsed = list.classList.contains('collapsed');

                                        if (isCollapsed) {
                                            textElement.textContent = `Раскрыть все`;//(${items.length - visibleCount})
                                        } else {
                                            textElement.textContent = 'Свернуть';
                                        }
                                    }
                                }
                            });
                        </script>

                        <? /*
                            foreach ($arParams['PRODUCT_INFO_BLOCK_ORDER'] as $blockName) {
                                switch ($blockName) {
                                    case 'sku':
                                        if ($haveOffers && !empty($arResult['OFFERS_PROP'])) {
                                            ?>
                                            <div id="<?= $itemIds['TREE_ID'] ?>">
                                                <?php
                                                foreach ($arResult['SKU_PROPS'] as $skuProperty) {
                                                    if (!isset($arResult['OFFERS_PROP'][$skuProperty['CODE']]))
                                                        continue;

                                                    $propertyId = $skuProperty['ID'];
                                                    $skuProps[] = array(
                                                        'ID' => $propertyId,
                                                        'SHOW_MODE' => $skuProperty['SHOW_MODE'],
                                                        'VALUES' => $skuProperty['VALUES'],
                                                        'VALUES_COUNT' => $skuProperty['VALUES_COUNT']
                                                    );
                                                    ?>
                                                    <div class="product-item-detail-info-container"
                                                         data-entity="sku-line-block">
                                                        <div class="product-item-detail-info-container-title"><?= htmlspecialcharsEx($skuProperty['NAME']) ?></div>
                                                        <div class="product-item-scu-container">
                                                            <div class="product-item-scu-block">
                                                                <div class="product-item-scu-list">
                                                                    <ul class="product-item-scu-item-list">
                                                                        <?php
                                                                        foreach ($skuProperty['VALUES'] as &$value) {
                                                                            $value['NAME'] = htmlspecialcharsbx($value['NAME']);

                                                                            if ($skuProperty['SHOW_MODE'] === 'PICT') {
                                                                                ?>
                                                                                <li class="product-item-scu-item-color-container"
                                                                                    title="<?= $value['NAME'] ?>"
                                                                                    data-treevalue="<?= $propertyId ?>_<?= $value['ID'] ?>"
                                                                                    data-onevalue="<?= $value['ID'] ?>">
                                                                                    <div class="product-item-scu-item-color-block">
                                                                                        <div class="product-item-scu-item-color"
                                                                                             title="<?= $value['NAME'] ?>"
                                                                                             style="background-image: url('<?= $value['PICT']['SRC'] ?>');">
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                                <?php
                                                                            } else {
                                                                                ?>
                                                                                <li class="product-item-scu-item-text-container"
                                                                                    title="<?= $value['NAME'] ?>"
                                                                                    data-treevalue="<?= $propertyId ?>_<?= $value['ID'] ?>"
                                                                                    data-onevalue="<?= $value['ID'] ?>">
                                                                                    <div class="product-item-scu-item-text-block">
                                                                                        <div class="product-item-scu-item-text"><?= $value['NAME'] ?></div>
                                                                                    </div>
                                                                                </li>
                                                                                <?php
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </ul>
                                                                    <div style="clear: both;"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                            <?php
                                        }

                                        break;

                                    case 'props':
                                        if (!empty($arResult['DISPLAY_PROPERTIES']) || $arResult['SHOW_OFFERS_PROPS']) {
                                            ?>
                                            <div class="product-item-detail-info-container">
                                                <?php
                                                if (empty($arResult['DISPLAY_PROPERTIES'])) {
                                                    ?>
                                                    <dl class="product-item-detail-properties">
                                                        <?php
                                                        foreach ($arResult['DISPLAY_PROPERTIES'] as $property) {
                                                            if (isset($arParams['MAIN_BLOCK_PROPERTY_CODE'][$property['CODE']])) {
                                                                ?>
                                                                <dt><?= $property['NAME'] ?></dt>
                                                                <dd><?= (is_array($property['DISPLAY_VALUE'])
                                                                        ? implode(' / ', $property['DISPLAY_VALUE'])
                                                                        : $property['DISPLAY_VALUE']) ?>
                                                                </dd>
                                                                <?php
                                                            }
                                                        }
                                                        unset($property);
                                                        ?>
                                                    </dl>
                                                    <?php
                                                }

                                                if ($arResult['SHOW_OFFERS_PROPS']) {
                                                    ?>
                                                    <dl class="product-item-detail-properties"
                                                        id="<?= $itemIds['DISPLAY_MAIN_PROP_DIV'] ?>"></dl>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                            <?php
                                        }

                                        break;
                                }
                            }
                           */ ?>

                    </div>
                    <div class="catalog-element__actions">
                        <div class="catalog-element__actions-top">

                            <div class="product-item-detail-info-container">
                                <?php
                                if ($arParams['SHOW_OLD_PRICE'] === 'Y') {
                                    ?>
                                    <div class="product-item-detail-price-old"
                                         id="<?= $itemIds['OLD_PRICE_ID'] ?>"
                                         style="display: <?= ($showDiscount ? '' : 'none') ?>;">
                                        <?= ($showDiscount ? $price['PRINT_RATIO_BASE_PRICE'] : '') ?>
                                    </div>
                                    <?php
                                }
                                ?>
                                <div class="catalog-element__actions--current-price h4"
                                     id="<?= $itemIds['PRICE_ID'] ?>">
                                    <?= $price['PRINT_RATIO_PRICE'] ?>
                                </div>
                                <?php
                                if ($arParams['SHOW_OLD_PRICE'] === 'Y') {
                                    ?>
                                    <div class="item_economy_price"
                                         id="<?= $itemIds['DISCOUNT_PRICE_ID'] ?>"
                                         style="display: <?= ($showDiscount ? '' : 'none') ?>;">
                                        <?php
                                        if ($showDiscount) {
                                            echo Loc::getMessage('CT_BCE_CATALOG_ECONOMY_INFO2', array('#ECONOMY#' => $price['PRINT_RATIO_DISCOUNT']));
                                        }
                                        ?>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>

                            <div class="catalog-element__actions--icon">
                                <div class="catalog-element__actions--favorite">

                                    <button data-id="<?= $arResult['ID'] ?>"
                                            class="item-action__button bazarow_add_favor">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10.8249 7.50031C7.96727 7.50031 5.6499 9.7371 5.6499 12.4968C5.6499 14.7245 6.55553 20.0116 15.47 25.3563C15.6299 25.4505 15.8131 25.5003 15.9999 25.5003C16.1867 25.5003 16.3699 25.4505 16.5298 25.3563C25.4453 20.0116 26.3499 14.7245 26.3499 12.4968C26.3499 9.7371 24.0325 7.50031 21.1749 7.50031C18.3173 7.50031 15.9999 10.5285 15.9999 10.5285C15.9999 10.5285 13.6825 7.50031 10.8249 7.50031Z"
                                                  stroke="#6B6B6C" stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="catalog-element__actions--compare">
                                    <? if ($arParams['DISPLAY_COMPARE']) { ?>
                                        <div class="checkbox">
                                            <label id="<?= $itemIds['COMPARE_LINK'] ?>">
                                                <input class="visually-hidden" type="checkbox"
                                                       data-entity="compare-checkbox">
                                                <span data-entity="compare-title">
                                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.5 26.8338V6.8338M13.1667 26.8338V14.8338M18.8333 26.8338V6.8338M24.5 26.8338V14.8338"
                                                          stroke="#6B6B6C"
                                                          stroke-width="1.5" stroke-linecap="round"/>
                                                </svg>

                                                <? $arParams['MESS_BTN_COMPARE'] ?>
                                            </span>
                                            </label>
                                        </div>
                                    <? } ?>
                                </div>
                                <div class="catalog-element__actions--share share">
                                    <button id="share-button" class="share-button">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.47607 20.7384V20.7457C6.47607 24.5479 7.40183 25.5004 11.7142 25.5003H20.2856C24.5979 25.5004 25.5237 24.5479 25.5237 20.7457M15.9999 5.50031V18.8336M15.9999 18.8336L11.7142 15.0241M15.9999 18.8336L20.2856 15.0241"
                                                  stroke="#6B6B6C" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>

                                    </button>
                                    <div class="share-dropdown" id="share-dropdown">
                                        <a href="#" class="share-link" data-social="copy">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                                                <path d="M16 1H4C2.9 1 2 1.9 2 3V17H4V3H16V1ZM19 5H8C6.9 5 6 5.9 6 7V21C6 22.1 6.9 23 8 23H19C20.1 23 21 22.1 21 21V7C21 5.9 20.1 5 19 5ZM19 21H8V7H19V21Z"
                                                      fill="#555"/>
                                            </svg>
                                            Копировать ссылку
                                        </a>
                                        <a href="#" class="share-link" data-social="tg">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                                                <path d="M9.78 18.65L10.06 14.42L17.74 7.5C18.08 7.19 17.67 7.02 17.22 7.31L7.74 13.3L3.64 12C2.76 11.75 2.75 11.14 3.84 10.7L19.81 4.54C20.54 4.21 21.24 4.72 20.96 5.84L18.24 18.65C18.05 19.56 17.5 19.78 16.74 19.36L12.6 16.3L10.61 18.23C10.38 18.46 10.19 18.65 9.78 18.65Z"
                                                      fill="#0088CC"/>
                                            </svg>
                                            Telegram</a>
                                        <a href="#" class="share-link" data-social="wa">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335 .157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
                                                      fill="#25D366"/>
                                            </svg>
                                            WhatsApp</a>
                                    </div>
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        const shareButton = document.getElementById('share-button');
                                        const shareDropdown = document.getElementById('share-dropdown');

                                        // Открытие/закрытие меню
                                        shareButton.addEventListener('click', function (e) {
                                            e.stopPropagation();
                                            shareDropdown.style.display = shareDropdown.style.display === 'block' ? 'none' : 'block';
                                        });

                                        // Закрытие при клике вне меню
                                        document.addEventListener('click', function () {
                                            shareDropdown.style.display = 'none';
                                        });

                                        // Обработка выбора соцсети
                                        document.querySelectorAll('.share-link').forEach(link => {
                                            link.addEventListener('click', function (e) {
                                                e.preventDefault();
                                                const social = this.getAttribute('data-social');
                                                const url = encodeURIComponent(window.location.href);
                                                const title = encodeURIComponent(document.title);

                                                if (social === 'copy') {
                                                    navigator.clipboard.writeText(window.location.href)
                                                        .then(() => {
                                                            alert('Ссылка скопирована в буфер обмена');
                                                        })
                                                        .catch(err => {
                                                            console.error('Ошибка копирования: ', err);
                                                            prompt('Скопируйте ссылку вручную:', window.location.href);
                                                        });
                                                } else if (social === 'tg') {
                                                    window.open(`https://t.me/share/url?url=${url}&text=${title}`, '_blank');
                                                } else if (social === 'wa') {
                                                    window.open(`https://wa.me/?text=${title}%20${url}`, '_blank');
                                                }

                                                shareDropdown.style.display = 'none';
                                            });
                                        });
                                    });
                                </script>
                            </div>


                        </div>

                        <?
                        foreach ($arParams['PRODUCT_PAY_BLOCK_ORDER'] as $blockName) {
                            switch ($blockName) {
                                case 'price':
                                    ?>

                                    <?php
                                    break;

                                case 'priceRanges':
                                    if ($arParams['USE_PRICE_COUNT']) {
                                        $showRanges = !$haveOffers && count($actualItem['ITEM_QUANTITY_RANGES']) > 1;
                                        $useRatio = $arParams['USE_RATIO_IN_RANGES'] === 'Y';
                                        ?>
                                        <div class="product-item-detail-info-container"
                                            <?= $showRanges ? '' : 'style="display: none;"' ?>
                                             data-entity="price-ranges-block">
                                            <div class="product-item-detail-info-container-title">
                                                <?= $arParams['MESS_PRICE_RANGES_TITLE'] ?>
                                                <span data-entity="price-ranges-ratio-header">
														(<?= (Loc::getMessage(
                                                        'CT_BCE_CATALOG_RATIO_PRICE',
                                                        array('#RATIO#' => ($useRatio ? $measureRatio : '1') . ' ' . $actualItem['ITEM_MEASURE']['TITLE'])
                                                    )) ?>)
													</span>
                                            </div>
                                            <dl class="product-item-detail-properties"
                                                data-entity="price-ranges-body">
                                                <?php
                                                if ($showRanges) {
                                                    foreach ($actualItem['ITEM_QUANTITY_RANGES'] as $range) {
                                                        if ($range['HASH'] !== 'ZERO-INF') {
                                                            $itemPrice = false;

                                                            foreach ($arResult['ITEM_PRICES'] as $itemPrice) {
                                                                if ($itemPrice['QUANTITY_HASH'] === $range['HASH']) {
                                                                    break;
                                                                }
                                                            }

                                                            if ($itemPrice) {
                                                                ?>
                                                                <dt>
                                                                    <?php
                                                                    echo Loc::getMessage(
                                                                            'CT_BCE_CATALOG_RANGE_FROM',
                                                                            array('#FROM#' => $range['SORT_FROM'] . ' ' . $actualItem['ITEM_MEASURE']['TITLE'])
                                                                        ) . ' ';

                                                                    if (is_infinite($range['SORT_TO'])) {
                                                                        echo Loc::getMessage('CT_BCE_CATALOG_RANGE_MORE');
                                                                    } else {
                                                                        echo Loc::getMessage(
                                                                            'CT_BCE_CATALOG_RANGE_TO',
                                                                            array('#TO#' => $range['SORT_TO'] . ' ' . $actualItem['ITEM_MEASURE']['TITLE'])
                                                                        );
                                                                    }
                                                                    ?>
                                                                </dt>
                                                                <dd><?= ($useRatio ? $itemPrice['PRINT_RATIO_PRICE'] : $itemPrice['PRINT_PRICE']) ?></dd>
                                                                <?php
                                                            }
                                                        }
                                                    }
                                                }
                                                ?>
                                            </dl>
                                        </div>
                                        <?php
                                        unset($showRanges, $useRatio, $itemPrice, $range);
                                    }

                                    break;

                                case 'quantityLimit':
                                    if ($arParams['SHOW_MAX_QUANTITY'] !== 'N') {
                                        if ($haveOffers) {
                                            ?>
                                            <div class="product-item-detail-info-container"
                                                 id="<?= $itemIds['QUANTITY_LIMIT'] ?>"
                                                 style="display: none;">
                                                <div class="product-item-detail-info-container-title">
                                                    <?= $arParams['MESS_SHOW_MAX_QUANTITY'] ?>:
                                                    <span class="product-item-quantity"
                                                          data-entity="quantity-limit-value"></span>
                                                </div>
                                            </div>
                                            <?php
                                        } else {
                                            if (
                                                $measureRatio
                                                && (float)$actualItem['PRODUCT']['QUANTITY'] > 0
                                                && $actualItem['CHECK_QUANTITY']
                                            ) {
                                                ?>
                                                <div class="product-item-detail-info-container"
                                                     id="<?= $itemIds['QUANTITY_LIMIT'] ?>">
                                                    <div class="product-item-detail-info-container-title">
                                                        <?= $arParams['MESS_SHOW_MAX_QUANTITY'] ?>:
                                                        <span class="product-item-quantity"
                                                              data-entity="quantity-limit-value">
																<?php
                                                                if ($arParams['SHOW_MAX_QUANTITY'] === 'M') {
                                                                    if ((float)$actualItem['PRODUCT']['QUANTITY'] / $measureRatio >= $arParams['RELATIVE_QUANTITY_FACTOR']) {
                                                                        echo $arParams['MESS_RELATIVE_QUANTITY_MANY'];
                                                                    } else {
                                                                        echo $arParams['MESS_RELATIVE_QUANTITY_FEW'];
                                                                    }
                                                                } else {
                                                                    echo $actualItem['PRODUCT']['QUANTITY'] . ' ' . $actualItem['ITEM_MEASURE']['TITLE'];
                                                                }
                                                                ?>
															</span>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }
                                    }

                                    break;

                                case 'quantity':
                                    if ($arParams['USE_PRODUCT_QUANTITY']) {
                                        ?>
                                        <div class="product-item-detail-info-container"
                                             style="<?= (!$actualItem['CAN_BUY'] ? 'display: none;' : 'display: none;') ?>"
                                             data-entity="quantity-block">
                                            <div class="product-item-detail-info-container-title"><?= Loc::getMessage('CATALOG_QUANTITY') ?></div>
                                            <div class="product-item-amount">
                                                <div class="product-item-amount-field-container">
                                                            <span class="product-item-amount-field-btn-minus no-select"
                                                                  id="<?= $itemIds['QUANTITY_DOWN_ID'] ?>"></span>
                                                    <input class="product-item-amount-field"
                                                           id="<?= $itemIds['QUANTITY_ID'] ?>" type="number"
                                                           value="<?= $price['MIN_QUANTITY'] ?>">
                                                    <span class="product-item-amount-field-btn-plus no-select"
                                                          id="<?= $itemIds['QUANTITY_UP_ID'] ?>"></span>
                                                    <span class="product-item-amount-description-container">
															<span id="<?= $itemIds['QUANTITY_MEASURE'] ?>">
																<?= $actualItem['ITEM_MEASURE']['TITLE'] ?>
															</span>
															<span id="<?= $itemIds['PRICE_TOTAL'] ?>"></span>
														</span>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }

                                    break;

                                case 'buttons':
                                    ?>

                                    <div id="<?= $itemIds['BASKET_ACTIONS_ID'] ?>"
                                         style="display: <?= ($actualItem['CAN_BUY'] ? '' : 'none') ?>;">
                                        <?php
                                        if ($showAddBtn) {
                                            ?>
                                            <div class="catalog-element__actions--buttons">
                                                <a class="button btn-dark <?= $showButtonClassName ?>"
                                                   id="<?= $itemIds['ADD_BASKET_LINK'] ?>"
                                                   href="javascript:void(0);">
                                                    <span><?= $arParams['MESS_BTN_ADD_TO_BASKET'] ?></span>
                                                </a>

                                                <a class="button btn-light <?= $showButtonClassName ?>"
                                                   id="<?= $itemIds['ADD_BASKET_LINK'] ?>"
                                                   href="javascript:void(0);"
                                                   data-fancybox
                                                   data-src="#fastOrder-form"
                                                >
                                                    <span><?= Loc::getMessage('FAST_ORDER_MESSAGE') ?></span>
                                                </a>


                                            </div>
                                            <?php
                                        }

                                        if ($showBuyBtn) {
                                            ?>
                                            <div class="product-item-detail-info-container">
                                                <a class="btn <?= $buyButtonClassName ?> product-item-detail-buy-button"
                                                   id="<?= $itemIds['BUY_LINK'] ?>"
                                                   href="javascript:void(0);">
                                                    <span><?= $arParams['MESS_BTN_BUY'] ?></span>
                                                </a>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                    <?php
                                    if ($showSubscribe) {
                                        ?>
                                        <div class="product-item-detail-info-container">
                                            <?php
                                            $APPLICATION->IncludeComponent(
                                                'bitrix:catalog.product.subscribe',
                                                '',
                                                array(
                                                    'CUSTOM_SITE_ID' => $arParams['CUSTOM_SITE_ID'] ?? null,
                                                    'PRODUCT_ID' => $arResult['ID'],
                                                    'BUTTON_ID' => $itemIds['SUBSCRIBE_LINK'],
                                                    'BUTTON_CLASS' => 'btn btn-default product-item-detail-buy-button',
                                                    'DEFAULT_DISPLAY' => !$actualItem['CAN_BUY'],
                                                    'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],
                                                ),
                                                $component,
                                                array('HIDE_ICONS' => 'Y')
                                            );
                                            ?>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    <div class="product-item-detail-info-container">
                                        <a class="btn btn-link product-item-detail-buy-button"
                                           id="<?= $itemIds['NOT_AVAILABLE_MESS'] ?>"
                                           href="javascript:void(0)"
                                           rel="nofollow"
                                           style="display: <?= (!$actualItem['CAN_BUY'] ? '' : 'none') ?>;">
                                            <?= $arParams['MESS_NOT_AVAILABLE'] ?>
                                        </a>
                                    </div>
                                    <?php
                                    break;
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="catalog-element__body">
                <?php
                if ($haveOffers) {
                    if ($arResult['OFFER_GROUP']) {
                        foreach ($arResult['OFFER_GROUP_VALUES'] as $offerId) {
                            ?>
                            <span id="<?= $itemIds['OFFER_GROUP'] . $offerId ?>" style="display: none;">
                                    <?php
                                    $APPLICATION->IncludeComponent(
                                        'bitrix:catalog.set.constructor',
                                        '.default',
                                        array(
                                            'CUSTOM_SITE_ID' => $arParams['CUSTOM_SITE_ID'] ?? null,
                                            'IBLOCK_ID' => $arResult['OFFERS_IBLOCK'],
                                            'ELEMENT_ID' => $offerId,
                                            'PRICE_CODE' => $arParams['PRICE_CODE'],
                                            'BASKET_URL' => $arParams['BASKET_URL'],
                                            'OFFERS_CART_PROPERTIES' => $arParams['OFFERS_CART_PROPERTIES'],
                                            'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                                            'CACHE_TIME' => $arParams['CACHE_TIME'],
                                            'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                            'TEMPLATE_THEME' => $arParams['~TEMPLATE_THEME'],
                                            'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                            'CURRENCY_ID' => $arParams['CURRENCY_ID']
                                        ),
                                        $component,
                                        array('HIDE_ICONS' => 'Y')
                                    );
                                    ?>
                                </span>
                            <?php
                        }
                    }
                } else {
                    if ($arResult['MODULES']['catalog'] && $arResult['OFFER_GROUP']) {
                        $APPLICATION->IncludeComponent(
                            'bitrix:catalog.set.constructor',
                            '.default',
                            array(
                                'CUSTOM_SITE_ID' => $arParams['CUSTOM_SITE_ID'] ?? null,
                                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                                'ELEMENT_ID' => $arResult['ID'],
                                'PRICE_CODE' => $arParams['PRICE_CODE'],
                                'BASKET_URL' => $arParams['BASKET_URL'],
                                'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                                'CACHE_TIME' => $arParams['CACHE_TIME'],
                                'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                'TEMPLATE_THEME' => $arParams['~TEMPLATE_THEME'],
                                'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                'CURRENCY_ID' => $arParams['CURRENCY_ID']
                            ),
                            $component,
                            array('HIDE_ICONS' => 'Y')
                        );
                    }
                }
                ?>

                <pre>
                    <? /*print_r($arResult['PROPERTIES']['VIDEO_TAB'])*/ ?>
                </pre>

                <div class="catalog-element__body--tabs" id="<?= $itemIds['TABS_ID'] ?>">
                    <ul class="catalog-element__body--tabs-list container">
                        <?php
                        if ($showDescription) {
                            ?>
                            <li class="catalog-element__body--tabs-item active" data-entity="tab"
                                data-value="description">
                                <a href="javascript:void(0);" class="catalog-element__body--tabs-item-link h5">
                                    <span><?= $arParams['MESS_DESCRIPTION_TAB'] ?></span>
                                </a>
                            </li>
                            <?php
                        }

                        if (!empty($arResult['DISPLAY_PROPERTIES']) || $arResult['SHOW_OFFERS_PROPS']) {
                            ?>
                            <li class="catalog-element__body--tabs-item" data-entity="tab"
                                data-value="properties">
                                <a href="javascript:void(0);" class="catalog-element__body--tabs-item-link h5">
                                    <span><?= $arParams['MESS_PROPERTIES_TAB'] ?></span>
                                </a>
                            </li>
                            <?php
                        }

                        if ($arParams['USE_COMMENTS'] === 'Y') {
                            ?>
                            <li class="catalog-element__body--tabs-item" data-entity="tab" data-value="comments">
                                <a href="javascript:void(0);" class="catalog-element__body--tabs-item-link h5">
                                    <span><?= $arParams['MESS_COMMENTS_TAB'] ?></span>
                                </a>
                            </li>
                            <?php
                        }
                        // Кастомный таб "Документы" - показываем только если есть соответствующее свойство
                        if (!empty($arResult['PROPERTIES']['FILES']['VALUE'])) {
                            ?>
                            <li class="catalog-element__body--tabs-item" data-entity="tab" data-value="documents">
                                <a href="javascript:void(0);" class="catalog-element__body--tabs-item-link h5">
                                    <span><?= !empty($arResult['PROPERTIES']['DOCUMENTS_TAB']['NAME']) ? $arResult['PROPERTIES']['DOCUMENTS_TAB']['NAME'] : 'Документы' ?></span>
                                </a>
                            </li>
                            <?php
                        }

                        // Кастомный таб "Видео" - показываем только если есть соответствующее свойство
                        if (!empty($arResult['PROPERTIES']['VIDEO_TAB']['VALUE'])) {
                            ?>
                            <li class="catalog-element__body--tabs-item" data-entity="tab" data-value="video">
                                <a href="javascript:void(0);" class="catalog-element__body--tabs-item-link h5">
                                    <span><?= !empty($arResult['PROPERTIES']['VIDEO_TAB']['NAME']) ? $arResult['PROPERTIES']['VIDEO_TAB']['NAME'] : 'Видео' ?></span>
                                </a>
                            </li>
                            <?php
                        }
                        // Кастомный таб "Оплата" - показываем только если есть соответствующее свойство
                        if (!empty($arResult['PROPERTIES']['OPLATA_TAB']['VALUE'])) {
                            ?>
                            <li class="catalog-element__body--tabs-item" data-entity="tab" data-value="oplata">
                                <a href="javascript:void(0);" class="catalog-element__body--tabs-item-link h5">
                                    <span><?= !empty($arResult['PROPERTIES']['OPLATA_TAB']['NAME']) ? $arResult['PROPERTIES']['OPLATA_TAB']['NAME'] : 'Оплата' ?></span>
                                </a>
                            </li>
                            <?php
                        }
                        // Кастомный таб "Доставка" - показываем только если есть соответствующее свойство
                        if (!empty($arResult['PROPERTIES']['DOSTAVKA_TAB']['VALUE'])) {
                            ?>
                            <li class="catalog-element__body--tabs-item" data-entity="tab" data-value="dostavka">
                                <a href="javascript:void(0);" class="catalog-element__body--tabs-item-link h5">
                                    <span><?= !empty($arResult['PROPERTIES']['DOSTAVKA_TAB']['NAME']) ? $arResult['PROPERTIES']['DOSTAVKA_TAB']['NAME'] : 'Доставка' ?></span>
                                </a>
                            </li>
                            <?php
                        }
                        // Кастомный таб "Сертификаты" - показываем только если есть соответствующее свойство
                        if (!empty($arResult['PROPERTIES']['SERTIFIKAT_TABS']['VALUE'])) {
                            ?>
                            <li class="catalog-element__body--tabs-item" data-entity="tab" data-value="sertifikaty">
                                <a href="javascript:void(0);" class="catalog-element__body--tabs-item-link h5">
                                    <span><?= !empty($arResult['PROPERTIES']['SERTIFIKAT_TABS']['NAME']) ? $arResult['PROPERTIES']['SERTIFIKAT_TABS']['NAME'] : 'Сертификаты' ?></span>
                                </a>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                </div>

                <div class="container tab_container" id="<?= $itemIds['TAB_CONTAINERS_ID'] ?>">
                    <div class="col-xs-12">
                        <?php
                        if ($showDescription) {
                            ?>
                            <div class="product-item-detail-tab-content active" data-entity="tab-container"
                                 data-value="description"
                                 itemprop="description" id="<?= $itemIds['DESCRIPTION_ID'] ?>">
                                <?php
                                if (
                                    $arResult['PREVIEW_TEXT'] != ''
                                    && (
                                        $arParams['DISPLAY_PREVIEW_TEXT_MODE'] === 'S'
                                        || ($arParams['DISPLAY_PREVIEW_TEXT_MODE'] === 'E' && $arResult['DETAIL_TEXT'] == '')
                                    )
                                ) {
                                    echo $arResult['PREVIEW_TEXT_TYPE'] === 'html' ? $arResult['PREVIEW_TEXT'] : '<p>' . $arResult['PREVIEW_TEXT'] . '</p>';
                                }

                                if ($arResult['DETAIL_TEXT'] != '') {
                                    echo $arResult['DETAIL_TEXT_TYPE'] === 'html' ? $arResult['DETAIL_TEXT'] : '<p>' . $arResult['DETAIL_TEXT'] . '</p>';
                                }
                                ?>
                            </div>
                            <?php
                        }

                        if (!empty($arResult['DISPLAY_PROPERTIES']) || $arResult['SHOW_OFFERS_PROPS']) {
                            ?>
                            <div class="product-item-detail-tab-content" data-entity="tab-container"
                                 data-value="properties">
                                <?php
                                if (!empty($arResult['DISPLAY_PROPERTIES'])) {
                                    ?>
                                    <dl class="product-item-detail-properties">
                                        <?php
                                        foreach ($arResult['DISPLAY_PROPERTIES'] as $property) {
                                            ?>
                                            <dt><?= $property['NAME'] ?></dt>
                                            <dd><?= (
                                                is_array($property['DISPLAY_VALUE'])
                                                    ? implode(' / ', $property['DISPLAY_VALUE'])
                                                    : $property['DISPLAY_VALUE']
                                                ) ?>
                                            </dd>
                                            <?php
                                        }
                                        unset($property);
                                        ?>
                                    </dl>
                                    <?php
                                }

                                if ($arResult['SHOW_OFFERS_PROPS']) {
                                    ?>
                                    <dl class="product-item-detail-properties"
                                        id="<?= $itemIds['DISPLAY_PROP_DIV'] ?>"></dl>
                                    <?php
                                }
                                ?>
                            </div>
                            <?php
                        }

                        //Контент для таба "Отзывы"
                        if ($arParams['USE_COMMENTS'] === 'Y') {
                            ?>
                            <div class="product-item-detail-tab-content" data-entity="tab-container"
                                 data-value="comments">
                                <?php
                                $componentCommentsParams = array(
                                    'ELEMENT_ID' => $arResult['ID'],
                                    'ELEMENT_CODE' => '',
                                    'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                                    'SHOW_DEACTIVATED' => $arParams['SHOW_DEACTIVATED'],
                                    'URL_TO_COMMENT' => '',
                                    'WIDTH' => '',
                                    'COMMENTS_COUNT' => '5',
                                    'BLOG_USE' => $arParams['BLOG_USE'],
                                    'FB_USE' => $arParams['FB_USE'],
                                    'FB_APP_ID' => $arParams['FB_APP_ID'],
                                    'VK_USE' => $arParams['VK_USE'],
                                    'VK_API_ID' => $arParams['VK_API_ID'],
                                    'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                                    'CACHE_TIME' => $arParams['CACHE_TIME'],
                                    'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                    'BLOG_TITLE' => '',
                                    'BLOG_URL' => $arParams['BLOG_URL'],
                                    'PATH_TO_SMILE' => '',
                                    'EMAIL_NOTIFY' => $arParams['BLOG_EMAIL_NOTIFY'],
                                    'AJAX_POST' => 'Y',
                                    'SHOW_SPAM' => 'Y',
                                    'SHOW_RATING' => 'N',
                                    'FB_TITLE' => '',
                                    'FB_USER_ADMIN_ID' => '',
                                    'FB_COLORSCHEME' => 'light',
                                    'FB_ORDER_BY' => 'reverse_time',
                                    'VK_TITLE' => '',
                                    'TEMPLATE_THEME' => $arParams['~TEMPLATE_THEME']
                                );
                                if (isset($arParams["USER_CONSENT"]))
                                    $componentCommentsParams["USER_CONSENT"] = $arParams["USER_CONSENT"];
                                if (isset($arParams["USER_CONSENT_ID"]))
                                    $componentCommentsParams["USER_CONSENT_ID"] = $arParams["USER_CONSENT_ID"];
                                if (isset($arParams["USER_CONSENT_IS_CHECKED"]))
                                    $componentCommentsParams["USER_CONSENT_IS_CHECKED"] = $arParams["USER_CONSENT_IS_CHECKED"];
                                if (isset($arParams["USER_CONSENT_IS_LOADED"]))
                                    $componentCommentsParams["USER_CONSENT_IS_LOADED"] = $arParams["USER_CONSENT_IS_LOADED"];
                                $APPLICATION->IncludeComponent(
                                    'bitrix:catalog.comments',
                                    '',
                                    $componentCommentsParams,
                                    $component,
                                    array('HIDE_ICONS' => 'Y')
                                );
                                ?>
                            </div>
                            <?php
                        }
                        // Контент для кастомного таба "Документы"
                        if (!empty($arResult['PROPERTIES']['FILES']['VALUE'])) {
                            ?>
                            <div class="product-item-detail-tab-content" data-entity="tab-container"
                                 data-value="documents">
                                <h3><?= !empty($arResult['PROPERTIES']['DOCUMENTS_TAB']['NAME']) ? $arResult['PROPERTIES']['DOCUMENTS_TAB']['NAME'] : 'Документы' ?></h3>
                                <div class="documents__list">
                                    <?php
                                    // Обработка свойства DOCUMENTS_TAB
                                    if (is_array($arResult['PROPERTIES']['FILES']['VALUE'])) {
                                        foreach ($arResult['PROPERTIES']['FILES']['VALUE'] as $key => $fileId) {
                                            $file = CFile::GetFileArray($fileId);
                                            $description = $arResult['PROPERTIES']['FILES']['DESCRIPTION'][$key] ?? $file['ORIGINAL_NAME'];
                                            ?>
                                            <div class="document__item">
                                                <div class="document__item-icon" data-ext="PDF">
                                                </div>
                                                <div class="document__item-body">
                                                    <div class="document__item-name"
                                                         title="Сертификат ЕАЭС"><?= htmlspecialcharsbx($description) ?></div>
                                                    <div class="document__item-download">
                                                        <a class="document__item-download-icon" rel="nofollow"
                                                           target="_blank" href="<?= $file['SRC'] ?>">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                 height="20" viewBox="0 0 16 16">
                                                                <path fill="currentColor"
                                                                      d="m9 9.114l1.85-1.943a.52.52 0 0 1 .77 0c.214.228.214.6 0 .829l-1.95 2.05a1.552 1.552 0 0 1-2.31 0L5.41 8a.617.617 0 0 1 0-.829a.52.52 0 0 1 .77 0L8 9.082V.556C8 .249 8.224 0 8.5 0s.5.249.5.556z"/>
                                                                <path fill="currentColor"
                                                                      d="M16 13.006V10h-1v3.006a.995.995 0 0 1-.994.994H3.01a.995.995 0 0 1-.994-.994V10h-1v3.006c0 1.1.892 1.994 1.994 1.994h10.996c1.1 0 1.994-.893 1.994-1.994"/>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <!--<span>(<?/*= CFile::FormatSize($file['FILE_SIZE']) */ ?>)</span>-->
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        $file = CFile::GetFileArray($arResult['PROPERTIES']['FILES']['VALUE']);
                                        $description = $arResult['PROPERTIES']['FILES']['DESCRIPTION'] ?? $file['ORIGINAL_NAME'];
                                        ?>
                                        <div class="document-item">
                                            <a href="<?= $file['SRC'] ?>" target="_blank" download>
                                                <i class="fa fa-file-pdf-o"></i>
                                                <?= htmlspecialcharsbx($description) ?>
                                            </a>
                                            <span>(<?= CFile::FormatSize($file['FILE_SIZE']) ?>)</span>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <?php
                        }
                        // Контент для кастомного таба "Документы"
                        if (!empty($arResult['PROPERTIES']['VIDEO_TAB']['VALUE'])) {
                            ?>
                            <div class="product-item-detail-tab-content" data-entity="tab-container"
                                 data-value="video">
                                <h3><?= !empty($arResult['PROPERTIES']['VIDEO_TAB']['NAME']) ? $arResult['PROPERTIES']['VIDEO_TAB']['NAME'] : 'Видео' ?></h3>

                            </div>
                            <?php
                        }
                        // Контент для кастомного таба "Оплата"
                        if (!empty($arResult['PROPERTIES']['OPLATA_TAB']['VALUE'])) {
                            ?>
                            <div class="product-item-detail-tab-content" data-entity="tab-container"
                                 data-value="oplata">
                                <h3><?= !empty($arResult['PROPERTIES']['OPLATA_TAB']['NAME']) ? $arResult['PROPERTIES']['OPLATA_TAB']['NAME'] : 'Оплата' ?></h3>

                            </div>
                            <?php
                        }
                        // Контент для кастомного таба "Доставка"
                        if (!empty($arResult['PROPERTIES']['DOSTAVKA_TAB']['VALUE'])) {
                            ?>
                            <div class="product-item-detail-tab-content" data-entity="tab-container"
                                 data-value="dostavka">
                                <h3><?= !empty($arResult['PROPERTIES']['DOSTAVKA_TAB']['NAME']) ? $arResult['PROPERTIES']['DOSTAVKA_TAB']['NAME'] : 'Доставка' ?></h3>

                            </div>
                            <?php
                        }
                        // Контент для кастомного таба "Сертификаты"
                        if (!empty($arResult['PROPERTIES']['SERTIFIKAT_TABS']['VALUE'])) {
                            ?>
                            <div class="product-item-detail-tab-content" data-entity="tab-container"
                                 data-value="sertifikaty">
                                <h3><?= !empty($arResult['PROPERTIES']['SERTIFIKAT_TABS']['NAME']) ? $arResult['PROPERTIES']['SERTIFIKAT_TABS']['NAME'] : 'Сертификаты' ?></h3>

                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>

                <script>
                    // Скрипт для переключения табов
                    document.addEventListener('DOMContentLoaded', function () {
                        const tabs = document.querySelectorAll('[data-entity="tab"]');
                        const tabContainers = document.querySelectorAll('[data-entity="tab-container"]');

                        tabs.forEach(tab => {
                            tab.addEventListener('click', function () {
                                const tabValue = this.getAttribute('data-value');

                                // Убираем активный класс у всех табов
                                tabs.forEach(t => t.classList.remove('active'));
                                // Добавляем активный класс текущему табу
                                this.classList.add('active');

                                // Скрываем все контейнеры
                                tabContainers.forEach(container => {
                                    container.style.display = 'none';
                                    container.classList.remove('active');
                                });

                                // Показываем нужный контейнер
                                const activeContainer = document.querySelector(`[data-entity="tab-container"][data-value="${tabValue}"]`);
                                if (activeContainer) {
                                    activeContainer.style.display = 'block';
                                    activeContainer.classList.add('active');
                                }
                            });
                        });
                    });
                </script>

                <style>
                    /* Стили для табов */
                    .catalog-element__body--tabs-item {
                        cursor: pointer;
                    }

                    /*.catalog-element__body--tabs-item.active {
                        border-bottom: 2px solid #0066cc;
                    }*/

                    .product-item-detail-tab-content {
                        display: none;
                        padding: 20px 0;
                    }

                    .product-item-detail-tab-content.active {
                        display: block;
                    }

                    /* Стили для документов */
                    .documents-list .document-item {
                        margin-bottom: 15px;
                        padding: 10px;
                        border-bottom: 1px solid #eee;
                    }

                    .documents-list .document-item a {
                        color: #0066cc;
                        text-decoration: none;
                    }

                    .documents-list .document-item a:hover {
                        text-decoration: underline;
                    }
                </style>

                <div class="col-sm-4 col-md-3">
                    <div>
                        <?php
                        if ($arParams['BRAND_USE'] === 'Y') {
                            $APPLICATION->IncludeComponent(
                                'bitrix:catalog.brandblock',
                                '.default',
                                array(
                                    'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
                                    'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                                    'ELEMENT_ID' => $arResult['ID'],
                                    'ELEMENT_CODE' => '',
                                    'PROP_CODE' => $arParams['BRAND_PROP_CODE'],
                                    'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                                    'CACHE_TIME' => $arParams['CACHE_TIME'],
                                    'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                    'WIDTH' => '',
                                    'HEIGHT' => ''
                                ),
                                $component,
                                array('HIDE_ICONS' => 'Y')
                            );
                        }
                        ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-12">
                        <?php
                        if ($arResult['CATALOG'] && $actualItem['CAN_BUY'] && \Bitrix\Main\ModuleManager::isModuleInstalled('sale')) {
                            $APPLICATION->IncludeComponent(
                                'bitrix:sale.prediction.product.detail',
                                '.default',
                                array(
                                    'BUTTON_ID' => $showBuyBtn ? $itemIds['BUY_LINK'] : $itemIds['ADD_BASKET_LINK'],
                                    'CUSTOM_SITE_ID' => $arParams['CUSTOM_SITE_ID'] ?? null,
                                    'POTENTIAL_PRODUCT_TO_BUY' => array(
                                        'ID' => $arResult['ID'] ?? null,
                                        'MODULE' => $arResult['MODULE'] ?? 'catalog',
                                        'PRODUCT_PROVIDER_CLASS' => $arResult['~PRODUCT_PROVIDER_CLASS'] ?? \Bitrix\Catalog\Product\Basket::getDefaultProviderName(),
                                        'QUANTITY' => $arResult['QUANTITY'] ?? null,
                                        'IBLOCK_ID' => $arResult['IBLOCK_ID'] ?? null,

                                        'PRIMARY_OFFER_ID' => $arResult['OFFERS'][0]['ID'] ?? null,
                                        'SECTION' => array(
                                            'ID' => $arResult['SECTION']['ID'] ?? null,
                                            'IBLOCK_ID' => $arResult['SECTION']['IBLOCK_ID'] ?? null,
                                            'LEFT_MARGIN' => $arResult['SECTION']['LEFT_MARGIN'] ?? null,
                                            'RIGHT_MARGIN' => $arResult['SECTION']['RIGHT_MARGIN'] ?? null,
                                        ),
                                    )
                                ),
                                $component,
                                array('HIDE_ICONS' => 'Y')
                            );
                        }

                        if ($arResult['CATALOG'] && $arParams['USE_GIFTS_DETAIL'] == 'Y' && \Bitrix\Main\ModuleManager::isModuleInstalled('sale')) {
                            ?>
                            <div data-entity="parent-container">
                                <?php
                                if (!isset($arParams['GIFTS_DETAIL_HIDE_BLOCK_TITLE']) || $arParams['GIFTS_DETAIL_HIDE_BLOCK_TITLE'] !== 'Y') {
                                    ?>
                                    <div class="catalog-block-header" data-entity="header" data-showed="false"
                                         style="display: none; opacity: 0;">
                                        <?= ($arParams['GIFTS_DETAIL_BLOCK_TITLE'] ?: Loc::getMessage('CT_BCE_CATALOG_GIFT_BLOCK_TITLE_DEFAULT')) ?>
                                    </div>
                                    <?php
                                }

                                CBitrixComponent::includeComponentClass('bitrix:sale.products.gift');
                                $APPLICATION->IncludeComponent(
                                    'bitrix:sale.products.gift',
                                    '.default',
                                    array(
                                        'CUSTOM_SITE_ID' => $arParams['CUSTOM_SITE_ID'] ?? null,
                                        'PRODUCT_ID_VARIABLE' => $arParams['PRODUCT_ID_VARIABLE'],
                                        'ACTION_VARIABLE' => $arParams['ACTION_VARIABLE'],

                                        'PRODUCT_ROW_VARIANTS' => "",
                                        'PAGE_ELEMENT_COUNT' => 0,
                                        'DEFERRED_PRODUCT_ROW_VARIANTS' => \Bitrix\Main\Web\Json::encode(
                                            SaleProductsGiftComponent::predictRowVariants(
                                                $arParams['GIFTS_DETAIL_PAGE_ELEMENT_COUNT'],
                                                $arParams['GIFTS_DETAIL_PAGE_ELEMENT_COUNT']
                                            )
                                        ),
                                        'DEFERRED_PAGE_ELEMENT_COUNT' => $arParams['GIFTS_DETAIL_PAGE_ELEMENT_COUNT'],

                                        'SHOW_DISCOUNT_PERCENT' => $arParams['GIFTS_SHOW_DISCOUNT_PERCENT'],
                                        'DISCOUNT_PERCENT_POSITION' => $arParams['DISCOUNT_PERCENT_POSITION'],
                                        'SHOW_OLD_PRICE' => $arParams['GIFTS_SHOW_OLD_PRICE'],
                                        'PRODUCT_DISPLAY_MODE' => 'Y',
                                        'PRODUCT_BLOCKS_ORDER' => $arParams['GIFTS_PRODUCT_BLOCKS_ORDER'],
                                        'SHOW_SLIDER' => $arParams['GIFTS_SHOW_SLIDER'],
                                        'SLIDER_INTERVAL' => $arParams['GIFTS_SLIDER_INTERVAL'] ?? '',
                                        'SLIDER_PROGRESS' => $arParams['GIFTS_SLIDER_PROGRESS'] ?? '',

                                        'TEXT_LABEL_GIFT' => $arParams['GIFTS_DETAIL_TEXT_LABEL_GIFT'],

                                        'LABEL_PROP_' . $arParams['IBLOCK_ID'] => array(),
                                        'LABEL_PROP_MOBILE_' . $arParams['IBLOCK_ID'] => array(),
                                        'LABEL_PROP_POSITION' => $arParams['LABEL_PROP_POSITION'],

                                        'ADD_TO_BASKET_ACTION' => ($arParams['ADD_TO_BASKET_ACTION'] ?? ''),
                                        'MESS_BTN_BUY' => $arParams['~GIFTS_MESS_BTN_BUY'],
                                        'MESS_BTN_ADD_TO_BASKET' => $arParams['~GIFTS_MESS_BTN_BUY'],
                                        'MESS_BTN_DETAIL' => $arParams['~MESS_BTN_DETAIL'],
                                        'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],
                                        'MESS_BTN_COMPARE' => $arParams['~MESS_BTN_COMPARE'],
                                        'MESS_NOT_AVAILABLE' => $arParams['~MESS_NOT_AVAILABLE'],
                                        'MESS_SHOW_MAX_QUANTITY' => $arParams['~MESS_SHOW_MAX_QUANTITY'],
                                        'MESS_RELATIVE_QUANTITY_MANY' => $arParams['~MESS_RELATIVE_QUANTITY_MANY'],
                                        'MESS_RELATIVE_QUANTITY_FEW' => $arParams['~MESS_RELATIVE_QUANTITY_FEW'],

                                        'SHOW_PRODUCTS_' . $arParams['IBLOCK_ID'] => 'Y',
                                        'PROPERTY_CODE_' . $arParams['IBLOCK_ID'] => [],
                                        'PROPERTY_CODE_MOBILE' . $arParams['IBLOCK_ID'] => [],
                                        'PROPERTY_CODE_' . $arResult['OFFERS_IBLOCK'] => $arParams['OFFER_TREE_PROPS'],
                                        'OFFER_TREE_PROPS_' . $arResult['OFFERS_IBLOCK'] => $arParams['OFFER_TREE_PROPS'],
                                        'CART_PROPERTIES_' . $arResult['OFFERS_IBLOCK'] => $arParams['OFFERS_CART_PROPERTIES'],
                                        'ADDITIONAL_PICT_PROP_' . $arParams['IBLOCK_ID'] => ($arParams['ADD_PICT_PROP'] ?? ''),
                                        'ADDITIONAL_PICT_PROP_' . $arResult['OFFERS_IBLOCK'] => ($arParams['OFFER_ADD_PICT_PROP'] ?? ''),

                                        'HIDE_NOT_AVAILABLE' => 'Y',
                                        'HIDE_NOT_AVAILABLE_OFFERS' => 'Y',
                                        'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
                                        'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
                                        'PRICE_CODE' => $arParams['PRICE_CODE'],
                                        'SHOW_PRICE_COUNT' => $arParams['SHOW_PRICE_COUNT'],
                                        'PRICE_VAT_INCLUDE' => $arParams['PRICE_VAT_INCLUDE'],
                                        'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                        'BASKET_URL' => $arParams['BASKET_URL'],
                                        'ADD_PROPERTIES_TO_BASKET' => $arParams['ADD_PROPERTIES_TO_BASKET'],
                                        'PRODUCT_PROPS_VARIABLE' => $arParams['PRODUCT_PROPS_VARIABLE'],
                                        'PARTIAL_PRODUCT_PROPERTIES' => $arParams['PARTIAL_PRODUCT_PROPERTIES'],
                                        'USE_PRODUCT_QUANTITY' => 'N',
                                        'PRODUCT_QUANTITY_VARIABLE' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
                                        'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                        'POTENTIAL_PRODUCT_TO_BUY' => array(
                                            'ID' => $arResult['ID'] ?? null,
                                            'MODULE' => $arResult['MODULE'] ?? 'catalog',
                                            'PRODUCT_PROVIDER_CLASS' => $arResult['~PRODUCT_PROVIDER_CLASS'] ?? \Bitrix\Catalog\Product\Basket::getDefaultProviderName(),
                                            'QUANTITY' => $arResult['QUANTITY'] ?? null,
                                            'IBLOCK_ID' => $arResult['IBLOCK_ID'] ?? null,

                                            'PRIMARY_OFFER_ID' => $arResult['OFFERS'][$arResult['OFFERS_SELECTED']]['ID'] ?? null,
                                            'SECTION' => array(
                                                'ID' => $arResult['SECTION']['ID'] ?? null,
                                                'IBLOCK_ID' => $arResult['SECTION']['IBLOCK_ID'] ?? null,
                                                'LEFT_MARGIN' => $arResult['SECTION']['LEFT_MARGIN'] ?? null,
                                                'RIGHT_MARGIN' => $arResult['SECTION']['RIGHT_MARGIN'] ?? null,
                                            ),
                                        ),

                                        'USE_ENHANCED_ECOMMERCE' => $arParams['USE_ENHANCED_ECOMMERCE'],
                                        'DATA_LAYER_NAME' => $arParams['DATA_LAYER_NAME'],
                                        'BRAND_PROPERTY' => $arParams['BRAND_PROPERTY']
                                    ),
                                    $component,
                                    array('HIDE_ICONS' => 'Y')
                                );
                                ?>
                            </div>
                            <?php
                        }

                        if ($arResult['CATALOG'] && $arParams['USE_GIFTS_MAIN_PR_SECTION_LIST'] == 'Y' && \Bitrix\Main\ModuleManager::isModuleInstalled('sale')) {
                            ?>
                            <div data-entity="parent-container">
                                <?php
                                if (!isset($arParams['GIFTS_MAIN_PRODUCT_DETAIL_HIDE_BLOCK_TITLE']) || $arParams['GIFTS_MAIN_PRODUCT_DETAIL_HIDE_BLOCK_TITLE'] !== 'Y') {
                                    ?>
                                    <div class="catalog-block-header" data-entity="header" data-showed="false"
                                         style="display: none; opacity: 0;">
                                        <?= ($arParams['GIFTS_MAIN_PRODUCT_DETAIL_BLOCK_TITLE'] ?: Loc::getMessage('CT_BCE_CATALOG_GIFTS_MAIN_BLOCK_TITLE_DEFAULT')) ?>
                                    </div>
                                    <?php
                                }

                                $APPLICATION->IncludeComponent(
                                    'bitrix:sale.gift.main.products',
                                    '.default',
                                    array(
                                        'CUSTOM_SITE_ID' => $arParams['CUSTOM_SITE_ID'] ?? null,
                                        'PAGE_ELEMENT_COUNT' => $arParams['GIFTS_MAIN_PRODUCT_DETAIL_PAGE_ELEMENT_COUNT'],
                                        'LINE_ELEMENT_COUNT' => $arParams['GIFTS_MAIN_PRODUCT_DETAIL_PAGE_ELEMENT_COUNT'],
                                        'HIDE_BLOCK_TITLE' => 'Y',
                                        'BLOCK_TITLE' => $arParams['GIFTS_MAIN_PRODUCT_DETAIL_BLOCK_TITLE'],

                                        'OFFERS_FIELD_CODE' => $arParams['OFFERS_FIELD_CODE'],
                                        'OFFERS_PROPERTY_CODE' => $arParams['OFFERS_PROPERTY_CODE'],

                                        'AJAX_MODE' => $arParams['AJAX_MODE'] ?? '',
                                        'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
                                        'IBLOCK_ID' => $arParams['IBLOCK_ID'],

                                        'ELEMENT_SORT_FIELD' => 'ID',
                                        'ELEMENT_SORT_ORDER' => 'DESC',
                                        'FILTER_NAME' => 'searchFilter',
                                        'SECTION_URL' => $arParams['SECTION_URL'],
                                        'DETAIL_URL' => $arParams['DETAIL_URL'],
                                        'BASKET_URL' => $arParams['BASKET_URL'],
                                        'ACTION_VARIABLE' => $arParams['ACTION_VARIABLE'],
                                        'PRODUCT_ID_VARIABLE' => $arParams['PRODUCT_ID_VARIABLE'],
                                        'SECTION_ID_VARIABLE' => $arParams['SECTION_ID_VARIABLE'],

                                        'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                                        'CACHE_TIME' => $arParams['CACHE_TIME'],

                                        'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                        'SET_TITLE' => $arParams['SET_TITLE'],
                                        'PROPERTY_CODE' => $arParams['PROPERTY_CODE'],
                                        'PRICE_CODE' => $arParams['PRICE_CODE'],
                                        'USE_PRICE_COUNT' => $arParams['USE_PRICE_COUNT'],
                                        'SHOW_PRICE_COUNT' => $arParams['SHOW_PRICE_COUNT'],

                                        'PRICE_VAT_INCLUDE' => $arParams['PRICE_VAT_INCLUDE'],
                                        'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                        'CURRENCY_ID' => $arParams['CURRENCY_ID'],
                                        'HIDE_NOT_AVAILABLE' => 'Y',
                                        'HIDE_NOT_AVAILABLE_OFFERS' => 'Y',
                                        'TEMPLATE_THEME' => ($arParams['TEMPLATE_THEME'] ?? ''),
                                        'PRODUCT_BLOCKS_ORDER' => $arParams['GIFTS_PRODUCT_BLOCKS_ORDER'],

                                        'SHOW_SLIDER' => $arParams['GIFTS_SHOW_SLIDER'],
                                        'SLIDER_INTERVAL' => $arParams['GIFTS_SLIDER_INTERVAL'] ?? '',
                                        'SLIDER_PROGRESS' => $arParams['GIFTS_SLIDER_PROGRESS'] ?? '',

                                        'ADD_PICT_PROP' => ($arParams['ADD_PICT_PROP'] ?? ''),
                                        'LABEL_PROP' => ($arParams['LABEL_PROP'] ?? ''),
                                        'LABEL_PROP_MOBILE' => ($arParams['LABEL_PROP_MOBILE'] ?? ''),
                                        'LABEL_PROP_POSITION' => ($arParams['LABEL_PROP_POSITION'] ?? ''),
                                        'OFFER_ADD_PICT_PROP' => ($arParams['OFFER_ADD_PICT_PROP'] ?? ''),
                                        'OFFER_TREE_PROPS' => ($arParams['OFFER_TREE_PROPS'] ?? ''),
                                        'SHOW_DISCOUNT_PERCENT' => ($arParams['SHOW_DISCOUNT_PERCENT'] ?? ''),
                                        'DISCOUNT_PERCENT_POSITION' => ($arParams['DISCOUNT_PERCENT_POSITION'] ?? ''),
                                        'SHOW_OLD_PRICE' => ($arParams['SHOW_OLD_PRICE'] ?? ''),
                                        'MESS_BTN_BUY' => ($arParams['~MESS_BTN_BUY'] ?? ''),
                                        'MESS_BTN_ADD_TO_BASKET' => ($arParams['~MESS_BTN_ADD_TO_BASKET'] ?? ''),
                                        'MESS_BTN_DETAIL' => ($arParams['~MESS_BTN_DETAIL'] ?? ''),
                                        'MESS_NOT_AVAILABLE' => ($arParams['~MESS_NOT_AVAILABLE'] ?? ''),
                                        'ADD_TO_BASKET_ACTION' => ($arParams['ADD_TO_BASKET_ACTION'] ?? ''),
                                        'SHOW_CLOSE_POPUP' => ($arParams['SHOW_CLOSE_POPUP'] ?? ''),
                                        'DISPLAY_COMPARE' => ($arParams['DISPLAY_COMPARE'] ?? ''),
                                        'COMPARE_PATH' => ($arParams['COMPARE_PATH'] ?? ''),
                                    )
                                    + array(
                                        'OFFER_ID' => empty($arResult['OFFERS'][$arResult['OFFERS_SELECTED']]['ID'])
                                            ? $arResult['ID']
                                            : $arResult['OFFERS'][$arResult['OFFERS_SELECTED']]['ID'],
                                        'SECTION_ID' => $arResult['SECTION']['ID'],
                                        'ELEMENT_ID' => $arResult['ID'],

                                        'USE_ENHANCED_ECOMMERCE' => $arParams['USE_ENHANCED_ECOMMERCE'],
                                        'DATA_LAYER_NAME' => $arParams['DATA_LAYER_NAME'],
                                        'BRAND_PROPERTY' => $arParams['BRAND_PROPERTY']
                                    ),
                                    $component,
                                    array('HIDE_ICONS' => 'Y')
                                );
                                ?>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

    </section>
    <!--Small Card--> <? /*
    <div class="product-item-detail-short-card-fixed hidden-xs" id="<?= $itemIds['SMALL_CARD_PANEL_ID'] ?>">
        <div class="product-item-detail-short-card-content-container">
            <table>
                <tr>
                    <td rowspan="2" class="product-item-detail-short-card-image">
                        <img src="" data-entity="panel-picture">
                    </td>
                    <td class="product-item-detail-short-title-container" data-entity="panel-title">
                        <span class="product-item-detail-short-title-text"><?= $name ?></span>
                    </td>
                    <td rowspan="2" class="product-item-detail-short-card-price">
                        <?php
                        if ($arParams['SHOW_OLD_PRICE'] === 'Y') {
                            ?>
                            <div class="product-item-detail-price-old"
                                 style="display: <?= ($showDiscount ? '' : 'none') ?>;"
                                 data-entity="panel-old-price">
                                <?= ($showDiscount ? $price['PRINT_RATIO_BASE_PRICE'] : '') ?>
                            </div>
                            <?php
                        }
                        ?>
                        <div class="product-item-detail-price-current" data-entity="panel-price">
                            <?= $price['PRINT_RATIO_PRICE'] ?>
                        </div>
                    </td>
                    <?php
                    if ($showAddBtn) {
                        ?>
                        <td rowspan="2" class="product-item-detail-short-card-btn"
                            style="display: <?= ($actualItem['CAN_BUY'] ? '' : 'none') ?>;"
                            data-entity="panel-add-button">
                            <a class="btn <?= $showButtonClassName ?> product-item-detail-buy-button"
                               id="<?= $itemIds['ADD_BASKET_LINK'] ?>"
                               href="javascript:void(0);">
                                <span><?= $arParams['MESS_BTN_ADD_TO_BASKET'] ?></span>
                            </a>
                        </td>
                        <?php
                    }

                    if ($showBuyBtn) {
                        ?>
                        <td rowspan="2" class="product-item-detail-short-card-btn"
                            style="display: <?= ($actualItem['CAN_BUY'] ? '' : 'none') ?>;"
                            data-entity="panel-buy-button">
                            <a class="btn <?= $buyButtonClassName ?> product-item-detail-buy-button"
                               id="<?= $itemIds['BUY_LINK'] ?>"
                               href="javascript:void(0);">
                                <span><?= $arParams['MESS_BTN_BUY'] ?></span>
                            </a>
                        </td>
                        <?php
                    }
                    ?>
                    <td rowspan="2" class="product-item-detail-short-card-btn"
                        style="display: <?= (!$actualItem['CAN_BUY'] ? '' : 'none') ?>;"
                        data-entity="panel-not-available-button">
                        <a class="btn btn-link product-item-detail-buy-button" href="javascript:void(0)"
                           rel="nofollow">
                            <?= $arParams['MESS_NOT_AVAILABLE'] ?>
                        </a>
                    </td>
                </tr>
                <?php
                if ($haveOffers) {
                    ?>
                    <tr>
                        <td>
                            <div class="product-item-selected-scu-container" data-entity="panel-sku-container">
                                <?php
                                $i = 0;

                                foreach ($arResult['SKU_PROPS'] as $skuProperty) {
                                    if (!isset($arResult['OFFERS_PROP'][$skuProperty['CODE']])) {
                                        continue;
                                    }

                                    $propertyId = $skuProperty['ID'];

                                    foreach ($skuProperty['VALUES'] as $value) {
                                        $value['NAME'] = htmlspecialcharsbx($value['NAME']);
                                        if ($skuProperty['SHOW_MODE'] === 'PICT') {
                                            ?>
                                            <div class="product-item-selected-scu product-item-selected-scu-color selected"
                                                 title="<?= $value['NAME'] ?>"
                                                 style="background-image: url('<?= $value['PICT']['SRC'] ?>'); display: none;"
                                                 data-sku-line="<?= $i ?>"
                                                 data-treevalue="<?= $propertyId ?>_<?= $value['ID'] ?>"
                                                 data-onevalue="<?= $value['ID'] ?>">
                                            </div>
                                            <?php
                                        } else {
                                            ?>
                                            <div class="product-item-selected-scu product-item-selected-scu-text selected"
                                                 title="<?= $value['NAME'] ?>"
                                                 style="display: none;"
                                                 data-sku-line="<?= $i ?>"
                                                 data-treevalue="<?= $propertyId ?>_<?= $value['ID'] ?>"
                                                 data-onevalue="<?= $value['ID'] ?>">
                                                <?= $value['NAME'] ?>
                                            </div>
                                            <?php
                                        }
                                    }

                                    $i++;
                                }
                                ?>
                            </div>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </table>
        </div>
    </div>
*/ ?>
    <!--Top tabs-->
    <div class="product-item-detail-tabs-container-fixed visually-hidden" id="<?= $itemIds['TABS_PANEL_ID'] ?>">
        <ul class="product-item-detail-tabs-list">
            <?php
            if ($showDescription) {
                ?>
                <li class="product-item-detail-tab active" data-entity="tab" data-value="description">
                    <a href="javascript:void(0);" class="product-item-detail-tab-link">
                        <span><?= $arParams['MESS_DESCRIPTION_TAB'] ?></span>
                    </a>
                </li>
                <?php
            }

            if (!empty($arResult['DISPLAY_PROPERTIES']) || $arResult['SHOW_OFFERS_PROPS']) {
                ?>
                <li class="product-item-detail-tab" data-entity="tab" data-value="properties">
                    <a href="javascript:void(0);" class="product-item-detail-tab-link">
                        <span><?= $arParams['MESS_PROPERTIES_TAB'] ?></span>
                    </a>
                </li>
                <?php
            }

            if ($arParams['USE_COMMENTS'] === 'Y') {
                ?>
                <li class="product-item-detail-tab" data-entity="tab" data-value="comments">
                    <a href="javascript:void(0);" class="product-item-detail-tab-link">
                        <span><?= $arParams['MESS_COMMENTS_TAB'] ?></span>
                    </a>
                </li>
                <?php
            }
            ?>
        </ul>
    </div>

    <meta itemprop="name" content="<?= $name ?>"/>
    <meta itemprop="category" content="<?= $arResult['CATEGORY_PATH'] ?>"/>
<?php
if ($haveOffers) {
    foreach ($arResult['JS_OFFERS'] as $offer) {
        $currentOffersList = array();

        if (!empty($offer['TREE']) && is_array($offer['TREE'])) {
            foreach ($offer['TREE'] as $propName => $skuId) {
                $propId = (int)mb_substr($propName, 5);

                foreach ($skuProps as $prop) {
                    if ($prop['ID'] == $propId) {
                        foreach ($prop['VALUES'] as $propId => $propValue) {
                            if ($propId == $skuId) {
                                $currentOffersList[] = $propValue['NAME'];
                                break;
                            }
                        }
                    }
                }
            }
        }

        $offerPrice = $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']];
        ?>
        <span itemprop="offers" itemscope itemtype="http://schema.org/Offer">
				<meta itemprop="sku" content="<?= htmlspecialcharsbx(implode('/', $currentOffersList)) ?>"/>
				<meta itemprop="price" content="<?= $offerPrice['RATIO_PRICE'] ?>"/>
				<meta itemprop="priceCurrency" content="<?= $offerPrice['CURRENCY'] ?>"/>
				<link itemprop="availability"
                      href="http://schema.org/<?= ($offer['CAN_BUY'] ? 'InStock' : 'OutOfStock') ?>"/>
			</span>
        <?php
    }

    unset($offerPrice, $currentOffersList);
} else {
    ?>
    <span itemprop="offers" itemscope itemtype="http://schema.org/Offer">
			<meta itemprop="price" content="<?= $price['RATIO_PRICE'] ?>"/>
			<meta itemprop="priceCurrency" content="<?= $price['CURRENCY'] ?>"/>
			<link itemprop="availability"
                  href="http://schema.org/<?= ($actualItem['CAN_BUY'] ? 'InStock' : 'OutOfStock') ?>"/>
		</span>
    <?php
}
?>
    </div>
<?php
if ($haveOffers) {
    $offerIds = array();
    $offerCodes = array();

    $useRatio = $arParams['USE_RATIO_IN_RANGES'] === 'Y';

    foreach ($arResult['JS_OFFERS'] as $ind => &$jsOffer) {
        $offerIds[] = (int)$jsOffer['ID'];
        $offerCodes[] = $jsOffer['CODE'];

        $fullOffer = $arResult['OFFERS'][$ind];
        $measureName = $fullOffer['ITEM_MEASURE']['TITLE'];

        $strAllProps = '';
        $strMainProps = '';
        $strPriceRangesRatio = '';
        $strPriceRanges = '';

        if ($arResult['SHOW_OFFERS_PROPS']) {
            if (!empty($jsOffer['DISPLAY_PROPERTIES'])) {
                foreach ($jsOffer['DISPLAY_PROPERTIES'] as $property) {
                    $current = '<dt>' . $property['NAME'] . '</dt><dd>' . (
                        is_array($property['VALUE'])
                            ? implode(' / ', $property['VALUE'])
                            : $property['VALUE']
                        ) . '</dd>';
                    $strAllProps .= $current;

                    if (isset($arParams['MAIN_BLOCK_OFFERS_PROPERTY_CODE'][$property['CODE']])) {
                        $strMainProps .= $current;
                    }
                }

                unset($current);
            }
        }

        if ($arParams['USE_PRICE_COUNT'] && count($jsOffer['ITEM_QUANTITY_RANGES']) > 1) {
            $strPriceRangesRatio = '(' . Loc::getMessage(
                    'CT_BCE_CATALOG_RATIO_PRICE',
                    array('#RATIO#' => ($useRatio
                            ? $fullOffer['ITEM_MEASURE_RATIOS'][$fullOffer['ITEM_MEASURE_RATIO_SELECTED']]['RATIO']
                            : '1'
                        ) . ' ' . $measureName)
                ) . ')';

            foreach ($jsOffer['ITEM_QUANTITY_RANGES'] as $range) {
                if ($range['HASH'] !== 'ZERO-INF') {
                    $itemPrice = false;

                    foreach ($jsOffer['ITEM_PRICES'] as $itemPrice) {
                        if ($itemPrice['QUANTITY_HASH'] === $range['HASH']) {
                            break;
                        }
                    }

                    if ($itemPrice) {
                        $strPriceRanges .= '<dt>' . Loc::getMessage(
                                'CT_BCE_CATALOG_RANGE_FROM',
                                array('#FROM#' => $range['SORT_FROM'] . ' ' . $measureName)
                            ) . ' ';

                        if (is_infinite($range['SORT_TO'])) {
                            $strPriceRanges .= Loc::getMessage('CT_BCE_CATALOG_RANGE_MORE');
                        } else {
                            $strPriceRanges .= Loc::getMessage(
                                'CT_BCE_CATALOG_RANGE_TO',
                                array('#TO#' => $range['SORT_TO'] . ' ' . $measureName)
                            );
                        }

                        $strPriceRanges .= '</dt><dd>' . ($useRatio ? $itemPrice['PRINT_RATIO_PRICE'] : $itemPrice['PRINT_PRICE']) . '</dd>';
                    }
                }
            }

            unset($range, $itemPrice);
        }

        $jsOffer['DISPLAY_PROPERTIES'] = $strAllProps;
        $jsOffer['DISPLAY_PROPERTIES_MAIN_BLOCK'] = $strMainProps;
        $jsOffer['PRICE_RANGES_RATIO_HTML'] = $strPriceRangesRatio;
        $jsOffer['PRICE_RANGES_HTML'] = $strPriceRanges;
    }

    $templateData['OFFER_IDS'] = $offerIds;
    $templateData['OFFER_CODES'] = $offerCodes;
    unset($jsOffer, $strAllProps, $strMainProps, $strPriceRanges, $strPriceRangesRatio, $useRatio);

    $jsParams = array(
        'CONFIG' => array(
            'USE_CATALOG' => $arResult['CATALOG'],
            'SHOW_QUANTITY' => $arParams['USE_PRODUCT_QUANTITY'],
            'SHOW_PRICE' => true,
            'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'] === 'Y',
            'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'] === 'Y',
            'USE_PRICE_COUNT' => $arParams['USE_PRICE_COUNT'],
            'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
            'SHOW_SKU_PROPS' => $arResult['SHOW_OFFERS_PROPS'],
            'OFFER_GROUP' => $arResult['OFFER_GROUP'],
            'MAIN_PICTURE_MODE' => $arParams['DETAIL_PICTURE_MODE'],
            'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
            'SHOW_CLOSE_POPUP' => $arParams['SHOW_CLOSE_POPUP'] === 'Y',
            'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
            'RELATIVE_QUANTITY_FACTOR' => $arParams['RELATIVE_QUANTITY_FACTOR'],
            'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
            'USE_STICKERS' => true,
            'USE_SUBSCRIBE' => $showSubscribe,
            'SHOW_SLIDER' => $arParams['SHOW_SLIDER'],
            'SLIDER_INTERVAL' => $arParams['SLIDER_INTERVAL'],
            'ALT' => $alt,
            'TITLE' => $title,
            'MAGNIFIER_ZOOM_PERCENT' => 200,
            'USE_ENHANCED_ECOMMERCE' => $arParams['USE_ENHANCED_ECOMMERCE'],
            'DATA_LAYER_NAME' => $arParams['DATA_LAYER_NAME'],
            'BRAND_PROPERTY' => !empty($arResult['DISPLAY_PROPERTIES'][$arParams['BRAND_PROPERTY']])
                ? $arResult['DISPLAY_PROPERTIES'][$arParams['BRAND_PROPERTY']]['DISPLAY_VALUE']
                : null,
            'SHOW_SKU_DESCRIPTION' => $arParams['SHOW_SKU_DESCRIPTION'],
            'DISPLAY_PREVIEW_TEXT_MODE' => $arParams['DISPLAY_PREVIEW_TEXT_MODE']
        ),
        'PRODUCT_TYPE' => $arResult['PRODUCT']['TYPE'],
        'VISUAL' => $itemIds,
        'DEFAULT_PICTURE' => array(
            'PREVIEW_PICTURE' => $arResult['DEFAULT_PICTURE'],
            'DETAIL_PICTURE' => $arResult['DEFAULT_PICTURE']
        ),
        'PRODUCT' => array(
            'ID' => $arResult['ID'],
            'ACTIVE' => $arResult['ACTIVE'],
            'NAME' => $arResult['~NAME'],
            'CATEGORY' => $arResult['CATEGORY_PATH'],
            'DETAIL_TEXT' => $arResult['DETAIL_TEXT'],
            'DETAIL_TEXT_TYPE' => $arResult['DETAIL_TEXT_TYPE'],
            'PREVIEW_TEXT' => $arResult['PREVIEW_TEXT'],
            'PREVIEW_TEXT_TYPE' => $arResult['PREVIEW_TEXT_TYPE']
        ),
        'BASKET' => array(
            'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
            'BASKET_URL' => $arParams['BASKET_URL'],
            'SKU_PROPS' => $arResult['OFFERS_PROP_CODES'],
            'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
            'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
        ),
        'OFFERS' => $arResult['JS_OFFERS'],
        'OFFER_SELECTED' => $arResult['OFFERS_SELECTED'],
        'TREE_PROPS' => $skuProps
    );
} else {
    $emptyProductProperties = empty($arResult['PRODUCT_PROPERTIES']);
    if ($arParams['ADD_PROPERTIES_TO_BASKET'] === 'Y' && !$emptyProductProperties) {
        ?>
        <div id="<?= $itemIds['BASKET_PROP_DIV'] ?>" style="display: none;">
            <?php
            if (!empty($arResult['PRODUCT_PROPERTIES_FILL'])) {
                foreach ($arResult['PRODUCT_PROPERTIES_FILL'] as $propId => $propInfo) {
                    ?>
                    <input type="hidden" name="<?= $arParams['PRODUCT_PROPS_VARIABLE'] ?>[<?= $propId ?>]"
                           value="<?= htmlspecialcharsbx($propInfo['ID']) ?>">
                    <?php
                    unset($arResult['PRODUCT_PROPERTIES'][$propId]);
                }
            }

            $emptyProductProperties = empty($arResult['PRODUCT_PROPERTIES']);
            if (!$emptyProductProperties) {
                ?>
                <table>
                    <?php
                    foreach ($arResult['PRODUCT_PROPERTIES'] as $propId => $propInfo) {
                        ?>
                        <tr>
                            <td><?= $arResult['PROPERTIES'][$propId]['NAME'] ?></td>
                            <td>
                                <?php
                                if (
                                    $arResult['PROPERTIES'][$propId]['PROPERTY_TYPE'] === 'L'
                                    && $arResult['PROPERTIES'][$propId]['LIST_TYPE'] === 'C'
                                ) {
                                    foreach ($propInfo['VALUES'] as $valueId => $value) {
                                        ?>
                                        <label>
                                            <input type="radio"
                                                   name="<?= $arParams['PRODUCT_PROPS_VARIABLE'] ?>[<?= $propId ?>]"
                                                   value="<?= $valueId ?>" <?= ($valueId == $propInfo['SELECTED'] ? 'checked' : '') ?>>
                                            <?= $value ?>
                                        </label>
                                        <br>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <select name="<?= $arParams['PRODUCT_PROPS_VARIABLE'] ?>[<?= $propId ?>]">
                                        <?php
                                        foreach ($propInfo['VALUES'] as $valueId => $value) {
                                            ?>
                                            <option value="<?= $valueId ?>" <?= ($valueId == $propInfo['SELECTED'] ? 'selected' : '') ?>>
                                                <?= $value ?>
                                            </option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <?php
                                }
                                ?>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
                <?php
            }
            ?>
        </div>
        <?php
    }

    $jsParams = array(
        'CONFIG' => array(
            'USE_CATALOG' => $arResult['CATALOG'],
            'SHOW_QUANTITY' => $arParams['USE_PRODUCT_QUANTITY'],
            'SHOW_PRICE' => !empty($arResult['ITEM_PRICES']),
            'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'] === 'Y',
            'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'] === 'Y',
            'USE_PRICE_COUNT' => $arParams['USE_PRICE_COUNT'],
            'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
            'MAIN_PICTURE_MODE' => $arParams['DETAIL_PICTURE_MODE'],
            'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
            'SHOW_CLOSE_POPUP' => $arParams['SHOW_CLOSE_POPUP'] === 'Y',
            'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
            'RELATIVE_QUANTITY_FACTOR' => $arParams['RELATIVE_QUANTITY_FACTOR'],
            'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
            'USE_STICKERS' => true,
            'USE_SUBSCRIBE' => $showSubscribe,
            'SHOW_SLIDER' => $arParams['SHOW_SLIDER'],
            'SLIDER_INTERVAL' => $arParams['SLIDER_INTERVAL'],
            'ALT' => $alt,
            'TITLE' => $title,
            'MAGNIFIER_ZOOM_PERCENT' => 200,
            'USE_ENHANCED_ECOMMERCE' => $arParams['USE_ENHANCED_ECOMMERCE'],
            'DATA_LAYER_NAME' => $arParams['DATA_LAYER_NAME'],
            'BRAND_PROPERTY' => !empty($arResult['DISPLAY_PROPERTIES'][$arParams['BRAND_PROPERTY']])
                ? $arResult['DISPLAY_PROPERTIES'][$arParams['BRAND_PROPERTY']]['DISPLAY_VALUE']
                : null
        ),
        'VISUAL' => $itemIds,
        'PRODUCT_TYPE' => $arResult['PRODUCT']['TYPE'],
        'PRODUCT' => array(
            'ID' => $arResult['ID'],
            'ACTIVE' => $arResult['ACTIVE'],
            'PICT' => reset($arResult['MORE_PHOTO']),
            'NAME' => $arResult['~NAME'],
            'SUBSCRIPTION' => true,
            'ITEM_PRICE_MODE' => $arResult['ITEM_PRICE_MODE'],
            'ITEM_PRICES' => $arResult['ITEM_PRICES'],
            'ITEM_PRICE_SELECTED' => $arResult['ITEM_PRICE_SELECTED'],
            'ITEM_QUANTITY_RANGES' => $arResult['ITEM_QUANTITY_RANGES'],
            'ITEM_QUANTITY_RANGE_SELECTED' => $arResult['ITEM_QUANTITY_RANGE_SELECTED'],
            'ITEM_MEASURE_RATIOS' => $arResult['ITEM_MEASURE_RATIOS'],
            'ITEM_MEASURE_RATIO_SELECTED' => $arResult['ITEM_MEASURE_RATIO_SELECTED'],
            'SLIDER_COUNT' => $arResult['MORE_PHOTO_COUNT'],
            'SLIDER' => $arResult['MORE_PHOTO'],
            'CAN_BUY' => $arResult['CAN_BUY'],
            'CHECK_QUANTITY' => $arResult['CHECK_QUANTITY'],
            'QUANTITY_FLOAT' => is_float($arResult['ITEM_MEASURE_RATIOS'][$arResult['ITEM_MEASURE_RATIO_SELECTED']]['RATIO']),
            'MAX_QUANTITY' => $arResult['PRODUCT']['QUANTITY'],
            'STEP_QUANTITY' => $arResult['ITEM_MEASURE_RATIOS'][$arResult['ITEM_MEASURE_RATIO_SELECTED']]['RATIO'],
            'CATEGORY' => $arResult['CATEGORY_PATH']
        ),
        'BASKET' => array(
            'ADD_PROPS' => $arParams['ADD_PROPERTIES_TO_BASKET'] === 'Y',
            'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
            'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
            'EMPTY_PROPS' => $emptyProductProperties,
            'BASKET_URL' => $arParams['BASKET_URL'],
            'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
            'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
        )
    );
    unset($emptyProductProperties);
}

if ($arParams['DISPLAY_COMPARE']) {
    $jsParams['COMPARE'] = array(
        'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
        'COMPARE_DELETE_URL_TEMPLATE' => $arResult['~COMPARE_DELETE_URL_TEMPLATE'],
        'COMPARE_PATH' => $arParams['COMPARE_PATH']
    );
}

$jsParams["IS_FACEBOOK_CONVERSION_CUSTOMIZE_PRODUCT_EVENT_ENABLED"] =
    $arResult["IS_FACEBOOK_CONVERSION_CUSTOMIZE_PRODUCT_EVENT_ENABLED"];

?>
    <script>
        BX.message({
            ECONOMY_INFO_MESSAGE: '<?=GetMessageJS('CT_BCE_CATALOG_ECONOMY_INFO2')?>',
            TITLE_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_TITLE_ERROR')?>',
            TITLE_BASKET_PROPS: '<?=GetMessageJS('CT_BCE_CATALOG_TITLE_BASKET_PROPS')?>',
            BASKET_UNKNOWN_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_BASKET_UNKNOWN_ERROR')?>',
            BTN_SEND_PROPS: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_SEND_PROPS')?>',
            BTN_MESSAGE_DETAIL_BASKET_REDIRECT: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_BASKET_REDIRECT')?>',
            BTN_MESSAGE_CLOSE: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_CLOSE')?>',
            BTN_MESSAGE_DETAIL_CLOSE_POPUP: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_CLOSE_POPUP')?>',
            TITLE_SUCCESSFUL: '<?=GetMessageJS('CT_BCE_CATALOG_ADD_TO_BASKET_OK')?>',
            COMPARE_MESSAGE_OK: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_OK')?>',
            COMPARE_UNKNOWN_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_UNKNOWN_ERROR')?>',
            COMPARE_TITLE: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_TITLE')?>',
            BTN_MESSAGE_COMPARE_REDIRECT: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_COMPARE_REDIRECT')?>',
            PRODUCT_GIFT_LABEL: '<?=GetMessageJS('CT_BCE_CATALOG_PRODUCT_GIFT_LABEL')?>',
            PRICE_TOTAL_PREFIX: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_PRICE_TOTAL_PREFIX')?>',
            RELATIVE_QUANTITY_MANY: '<?=CUtil::JSEscape($arParams['MESS_RELATIVE_QUANTITY_MANY'])?>',
            RELATIVE_QUANTITY_FEW: '<?=CUtil::JSEscape($arParams['MESS_RELATIVE_QUANTITY_FEW'])?>',
            SITE_ID: '<?=CUtil::JSEscape($component->getSiteId())?>'
        });

        var <?=$obName?> = new JCCatalogElement(<?=CUtil::PhpToJSObject($jsParams, false, true)?>);
    </script>
<?php
unset($actualItem, $itemIds, $jsParams);

$elementUrl = (CMain::IsHTTPS() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $arResult['DETAIL_PAGE_URL'];
?>

    <div id="fastOrder-form" class="fast__order-form" style="display: none;">
        <? $APPLICATION->IncludeComponent("bitrix:form.result.new", "fast_order", array(
            "CACHE_TIME" => "3600",    // Время кеширования (сек.)
            "CACHE_TYPE" => "A",    // Тип кеширования
            "CHAIN_ITEM_LINK" => "",    // Ссылка на дополнительном пункте в навигационной цепочке
            "CHAIN_ITEM_TEXT" => "",    // Название дополнительного пункта в навигационной цепочке
            "COMPONENT_TEMPLATE" => ".default",
            "EDIT_URL" => "result_edit.php",    // Страница редактирования результата
            "IGNORE_CUSTOM_TEMPLATE" => "Y",    // Игнорировать свой шаблон
            "LIST_URL" => "",    // Страница со списком результатов
            "SEF_MODE" => "N",    // Включить поддержку ЧПУ
            "SUCCESS_URL" => "",    // Страница с сообщением об успешной отправке
            "USE_EXTENDED_ERRORS" => "N",    // Использовать расширенный вывод сообщений об ошибках
            "WEB_FORM_ID" => "4",    // ID веб-формы
            "AJAX_MODE" => "Y",
            "PRODUCT_NAME" => "$name",
            "DETAIL_PAGE_URL" => "$elementUrl",
            "VARIABLE_ALIASES" => array(
                "WEB_FORM_ID" => "WEB_FORM_ID",
                "RESULT_ID" => "RESULT_ID",
            )
        ),
            false
        ); ?>
    </div> <?
