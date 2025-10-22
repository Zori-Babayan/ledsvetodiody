<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $item
 * @var array $actualItem
 * @var array $minOffer
 * @var array $itemIds
 * @var array|null $price
 * @var float|int|null $measureRatio
 * @var bool $haveOffers
 * @var bool $showSubscribe
 * @var array $morePhoto
 * @var bool $showSlider
 * @var bool $itemHasDetailUrl
 * @var string $imgTitle
 * @var string $productTitle
 * @var string $buttonSizeClass
 * @var string $discountPositionClass
 * @var string $labelPositionClass
 * @var CatalogSectionComponent $component
 */
?>

<div class="product-item">
    <a href="<?= $item['DETAIL_PAGE_URL'] ?>">


        <? if ($itemHasDetailUrl): ?>

        <? /*
// Получаем элемент
$res = CIBlockElement::GetList(
    array(),
    array("ID" => $actualItem['ID']),
    false,
    false,
    array("ID")
);

if ($element = $res->GetNext()) {
    echo $element["ID"];
} else {
    echo "Элемент не найден";
}*/


        ?><!--<pre>
    <? /*
    $arFilter = Array("IBLOCK_ID"=>$item['IBLOCK_ID'], "ID"=>$item['ID']);
    $res = CIBlockElement::GetList(Array(), $arFilter); // с помощью метода CIBlockElement::GetList вытаскиваем все значения из нужного элемента
    if ($ob = $res->GetNextElement()){; // переходим к след элементу, если такой есть
        $arFields = $ob->GetFields(); // поля элемента

        $arProps = $ob->GetProperties(); // свойства элемента
        print_r($arProps['SVETOVOY_POTOK_LM']['VALUE']);
        */ ?><br><? /*
        print_r($arProps['MOSHCHNOST_W']['VALUE']);
    }*/ ?>
</pre>-->


        <div class="product-item-image-wrapper" data-entity="image-wrapper">
            <div class="side-icons">
                <div class="product-item-rating">
                    <?
                    print_r($arParams['VOTE_DISPLAY_AS_RATING']);
                    $APPLICATION->IncludeComponent(
                        "bitrix:iblock.vote",
                        "sections_vote",
                        array('CUSTOM_SITE_ID' => $item['CUSTOM_SITE_ID'] ?? null,
                            'IBLOCK_TYPE' => '1c_catalog',
                            'IBLOCK_ID' => '7',
                            'ELEMENT_ID' => $item['ID'],
                            'ELEMENT_CODE' => '',
                            'MAX_VOTE' => '5',
                            'VOTE_NAMES' => array('1', '2', '3', '4', '5'),
                            'SET_STATUS_404' => 'N',
                            'DISPLAY_AS_RATING' => 'vote_avg',
                        ),
                        $component,
                        array('HIDE_ICONS' => 'Y')
                    ); ?>
                </div>
                <div class="side-icons__wrapper">

                    <div class="item-action item-action__compare">
                        <?
                        $iblockid = $item['IBLOCK_ID'];
                        $id = $item['ID'];
                        $isCompared = isset($_SESSION["CATALOG_COMPARE_LIST"][$iblockid]["ITEMS"][$id]);
                        ?>
                        <input
                                type="checkbox"
                                id="compareid_<?= $item['ID'] ?>"
                                onchange="compare_tov(<?= $item['ID'] ?>, '<?= addslashes($item['NAME']) ?>', '<?= $item['PREVIEW_PICTURE']['SRC'] ?>');"
                            <?= $isCompared ? 'checked' : '' ?>
                                class="compare-checkbox visually-hidden">
                        <label for="compareid_<?= $item['ID'] ?>" class="compare-label">
                            <svg width="22" height="22" viewBox="0 0 26 26" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path class="compare-icon" d="M1 25L1 1" stroke="white" stroke-width="1.7"
                                      stroke-linecap="round"/>
                                <path class="compare-icon" d="M9 25L9 10.6" stroke="white" stroke-width="1.7"
                                      stroke-linecap="round"/>
                                <path class="compare-icon" d="M17 25V1" stroke="white" stroke-width="1.7"
                                      stroke-linecap="round"/>
                                <path class="compare-icon" d="M25 25V10.6" stroke="white" stroke-width="1.7"
                                      stroke-linecap="round"/>
                            </svg>
                        </label>
                    </div>


                    <div class="item-action item-action__favorite">
                        <button data-id="<?= $item['ID'] ?>" class="item-action__button bazarow_add_favor">
                            <!--<svg fill="none" height="27" viewBox="0 0 25 26" width="26"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.645 21.4107L11.6384 21.4071L11.6158 21.3949C11.5965 21.3844 11.5689 21.3693 11.5336 21.3496C11.4629 21.3101 11.3612 21.2524 11.233 21.1769C10.9765 21.0261 10.6132 20.8039 10.1785 20.515C9.31074 19.9381 8.15122 19.0901 6.9886 18.0063C4.68781 15.8615 2.25 12.6751 2.25 8.75C2.25 5.82194 4.7136 3.5 7.6875 3.5C9.43638 3.5 11.0023 4.29909 12 5.5516C12.9977 4.29909 14.5636 3.5 16.3125 3.5C19.2864 3.5 21.75 5.82194 21.75 8.75C21.75 12.6751 19.3122 15.8615 17.0114 18.0063C15.8488 19.0901 14.6893 19.9381 13.8215 20.515C13.3868 20.8039 13.0235 21.0261 12.767 21.1769C12.6388 21.2524 12.5371 21.3101 12.4664 21.3496C12.4311 21.3693 12.4035 21.3844 12.3842 21.3949L12.3616 21.4071L12.355 21.4107L12.3523 21.4121C12.1323 21.5289 11.8677 21.5289 11.6477 21.4121L11.645 21.4107Z"
                                      stroke="#666666" stroke-linejoin="round"
                                      stroke-width="1.5"></path>
                            </svg>-->
                        </button>
                    </div>


                    <style>
                        /* Базовые стили */
                        .compare-checkbox:checked + .compare-label .compare-icon {
                            stroke: var(--color-gray);
                            /* Красный цвет при активном состоянии */
                            transition: stroke 0.3s ease;
                        }

                        /* Альтернативный вариант с иконкой */
                        .compare-label {
                            cursor: pointer;
                            display: inline-block;
                        }

                        .compare-checkbox:checked + .compare-label svg {
                            /*filter: drop-shadow(0 0 2px rgba(255, 0, 0, 0.5));*/
                        }

                        /* Для анимации переключения */
                        .compare-icon {
                            transition: all 0.3s ease;
                            stroke: var(--color-light-gray-DE);
                        }
                    </style>
                </div>
            </div>
            <!--<a href="<? /*= $item['DETAIL_PAGE_URL'] */ ?>?quick_view=Y" class="button__quick-view-btn" data-fancybox
           data-type="ajax" data-src="<? /*= $item['DETAIL_PAGE_URL'] */ ?>?quick_view=Y">Быстрый просмотр</a>-->
            <? else: ?>
            <span class="product-item-image-wrapper" data-entity="image-wrapper">
            <? endif; ?>
            <span class="product-item-image-slider-slide-container slide" id="<?= $itemIds['PICT_SLIDER'] ?>"
                <?= ($showSlider ? '' : 'style="display: none;"') ?>
                data-slider-interval="<?= $arParams['SLIDER_INTERVAL'] ?>" data-slider-wrap="true">
                <?
                if ($showSlider) {
                    foreach ($morePhoto as $key => $photo) {
                        ?>
                        <span class="product-item-image-slide item <?= ($key == 0 ? 'active' : '') ?>"
                              style="background-image: url('<?= $photo['SRC'] ?>');"></span>
                        <?
                    }
                }
                ?>
            </span>
            <? $bgImage = !empty($item['PREVIEW_PICTURE_SECOND']) ? $item['PREVIEW_PICTURE_SECOND']['SRC'] : $item['PREVIEW_PICTURE']['SRC'];
            ?>
            <span class="product-item-image-original" id="<?= $itemIds['PICT'] ?>"
                  style="background-image: url('<?= $bgImage ?>'); <?= ($showSlider ? 'display: none;' : '') ?>"></span>
            <?
            if ($item['SECOND_PICT']) {
                $bgImage = !empty($item['PREVIEW_PICTURE_SECOND']) ? $item['PREVIEW_PICTURE_SECOND']['SRC'] : $item['PREVIEW_PICTURE']['SRC'];
                ?>
                <span class="product-item-image-alternative" id="<?= $itemIds['SECOND_PICT'] ?>"
                      style="background-image: url('<?= $bgImage ?>'); <?= ($showSlider ? 'display: none;' : '') ?>"></span>
                <?
            }

            if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y' && !empty($price)) {
                ?>
                <div class="product-item-label-ring <?= $discountPositionClass ?>" id="<?= $itemIds['DSC_PERC'] ?>"
                    <?= ($price['PERCENT'] > 0 ? '' : 'style="display: none;"') ?>>
                    <span><?= -$price['PERCENT'] ?>%</span>
                </div>
                <?
            }

            if ($item['LABEL']) {
                ?>
                <div class="product-item-label-text <?= $labelPositionClass ?>" id="<?= $itemIds['STICKER_ID'] ?>">
                    <?
                    if (!empty($item['LABEL_ARRAY_VALUE'])) {
                        foreach ($item['LABEL_ARRAY_VALUE'] as $code => $value) {
                            ?>
                            <div<?= (!isset($item['LABEL_PROP_MOBILE'][$code]) ? ' class="d-none d-sm-block"' : '') ?>>
                                <span title="<?= $value ?>"><?= $value ?></span>
                </div>
                            <?
                        }
                    }
                    ?>
        </div>
                <?
            }
            ?>
    <span class="product-item-image-slider-control-container" id="<?= $itemIds['PICT_SLIDER'] ?>_indicator"
        <?= ($showSlider ? '' : 'style="display: none;"') ?>>
        <?
        if ($showSlider) {
            foreach ($morePhoto as $key => $photo) {
                ?>
                <span class="product-item-image-slider-control<?= ($key == 0 ? ' active' : '') ?>"
                      data-go-to="<?= $key ?>"></span>
                <?
            }
        }
        ?>
    </span>
    <?
    if ($arParams['SLIDER_PROGRESS'] === 'Y') {
        ?>
        <span class="product-item-image-slider-progress-bar-container">
            <span class="product-item-image-slider-progress-bar" id="<?= $itemIds['PICT_SLIDER'] ?>_progress_bar"
                  style="width: 0;"></span>
        </span>
        <?
    }
    ?>
                <? if ($itemHasDetailUrl): ?>
    </a>
</div>

<div class="product-item-body">


    <? else: ?>
        </span>
    <? endif; ?>


    <div class="product-item-title">
        <? if ($itemHasDetailUrl): ?>
        <a class="product-item-title-link h6" href="<?= $item['DETAIL_PAGE_URL'] ?>"
           title="<?= $productTitle ?>">
            <? endif; ?>
            <?= mb_strlen($productTitle, 'UTF-8') > 55 ? mb_substr($productTitle, 0, 55, 'UTF-8') . '…' : $productTitle ?>
            <? if ($itemHasDetailUrl): ?>
        </a>
    <? endif; ?>

        <span class="product-item-art">
                арт. <span> <?= $item['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE'] ?> </span>

                </span>
    </div>
    <?
    if (!empty($arParams['PRODUCT_BLOCKS_ORDER'])) {
    foreach ($arParams['PRODUCT_BLOCKS_ORDER'] as $blockName) {
    switch ($blockName) {
    case 'price': ?>

        <div class="product-item-info-container product-item-price-container" data-entity="price-block">
            <?
            if ($arParams['SHOW_OLD_PRICE'] === 'Y' && !empty($price)) {
                ?>
            <span class="product-item-price-old" id="<?= $itemIds['PRICE_OLD'] ?>"
                            <?= ($price['RATIO_PRICE'] >= $price['RATIO_BASE_PRICE'] ? 'style="display: none;"' : '') ?>>
                <?= $price['PRINT_RATIO_BASE_PRICE'] ?>
                </span><?
            } ?>
            <span class="product-item-price-current h4" id="<?= $itemIds['PRICE'] ?>">
                        <?
                        if (!empty($price)) {
                            if ($arParams['PRODUCT_DISPLAY_MODE'] === 'N' && $haveOffers) {
                                echo Loc::getMessage(
                                    'CT_BCI_TPL_MESS_PRICE_SIMPLE_MODE',
                                    array(
                                        '#PRICE#' => $price['PRINT_RATIO_PRICE'],
                                        '#VALUE#' => $measureRatio,
                                        '#UNIT#' => $minOffer['ITEM_MEASURE']['TITLE']
                                    )
                                );
                            } else {
                                echo $price['PRINT_RATIO_PRICE'];
                            }
                        }
                        ?>
                    </span>

            <span class="product-item-price-inStock">в наличии</span>
        </div>
        <?
        break;

    case 'quantityLimit':
        if ($arParams['SHOW_MAX_QUANTITY'] !== 'N') {
            if ($haveOffers) {
                if ($arParams['PRODUCT_DISPLAY_MODE'] === 'Y') {
                    ?>
                    <div class="product-item-info-container product-item-hidden visually-hidden"
                         id="<?= $itemIds['QUANTITY_LIMIT'] ?>"
                         style="display: none;"
                         data-entity="quantity-limit-block">
                        <div class="product-item-info-container-title text-muted">
                            <?= $arParams['MESS_SHOW_MAX_QUANTITY'] ?>:
                            <span class="product-item-quantity text-dark" data-entity="quantity-limit-value"></span>
                        </div>
                    </div>
                    <?
                }
            } else {
                if (
                    $measureRatio
                    && (float)$actualItem['CATALOG_QUANTITY'] > 0
                    && $actualItem['CATALOG_QUANTITY_TRACE'] === 'Y'
                    && $actualItem['CATALOG_CAN_BUY_ZERO'] === 'N'
                ) {
                    ?>
                    <div class="product-item-info-container product-item-hidden visually-hidden"
                         id="<?= $itemIds['QUANTITY_LIMIT'] ?>">
                        <div class="product-item-info-container-title text-muted">
                            <?= $arParams['MESS_SHOW_MAX_QUANTITY'] ?>:
                            <span class="product-item-quantity text-dark" data-entity="quantity-limit-value">
                                        <?
                                        if ($arParams['SHOW_MAX_QUANTITY'] === 'M') {
                                            if ((float)$actualItem['CATALOG_QUANTITY'] / $measureRatio >= $arParams['RELATIVE_QUANTITY_FACTOR']) {
                                                echo $arParams['MESS_RELATIVE_QUANTITY_MANY'];
                                            } else {
                                                echo $arParams['MESS_RELATIVE_QUANTITY_FEW'];
                                            }
                                        } else {
                                            echo $actualItem['CATALOG_QUANTITY'] . ' ' . $actualItem['ITEM_MEASURE']['TITLE'];
                                        }
                                        ?>
                                    </span>
                        </div>
                    </div>
                    <?
                }
            }
        }

        break;

    case 'quantity':
        if (!$haveOffers) {
            if ($actualItem['CAN_BUY'] && $arParams['USE_PRODUCT_QUANTITY']) {
                ?>
                <div class="product-item-info-container product-item-hidden visually-hidden"
                     data-entity="quantity-block">
                    <div class="product-item-amount">
                        <div class="product-item-amount-field-container">
                                    <span class="product-item-amount-field-btn-minus no-select"
                                          id="<?= $itemIds['QUANTITY_DOWN'] ?>"></span>
                            <div class="product-item-amount-field-block">
                                <input class="product-item-amount-field" id="<?= $itemIds['QUANTITY'] ?>"
                                       type="number" name="<?= $arParams['PRODUCT_QUANTITY_VARIABLE'] ?>"
                                       value="<?= $measureRatio ?>">
                                <span class="product-item-amount-description-container">
                                            <span id="<?= $itemIds['QUANTITY_MEASURE'] ?>"><?= $actualItem['ITEM_MEASURE']['TITLE'] ?></span>
                                            <span id="<?= $itemIds['PRICE_TOTAL'] ?>"></span>
                                        </span>
                            </div>
                            <span class="product-item-amount-field-btn-plus no-select"
                                  id="<?= $itemIds['QUANTITY_UP'] ?>"></span>
                        </div>
                    </div>
                </div>
                <?
            }
        } elseif ($arParams['PRODUCT_DISPLAY_MODE'] === 'Y') {
            if ($arParams['USE_PRODUCT_QUANTITY']) {
                ?>
                <div class="product-item-info-container product-item-hidden" data-entity="quantity-block">
                    <div class="product-item-amount">
                        <div class="product-item-amount-field-container">
                                    <span class="product-item-amount-field-btn-minus no-select"
                                          id="<?= $itemIds['QUANTITY_DOWN'] ?>"></span>
                            <div class="product-item-amount-field-block">
                                <input class="product-item-amount-field" id="<?= $itemIds['QUANTITY'] ?>"
                                       type="number" name="<?= $arParams['PRODUCT_QUANTITY_VARIABLE'] ?>"
                                       value="<?= $measureRatio ?>">
                                <span class="product-item-amount-description-container">
                                            <span id="<?= $itemIds['QUANTITY_MEASURE'] ?>"><?= $actualItem['ITEM_MEASURE']['TITLE'] ?></span>
                                            <span id="<?= $itemIds['PRICE_TOTAL'] ?>"></span>
                                        </span>
                            </div>
                            <span class="product-item-amount-field-btn-plus no-select"
                                  id="<?= $itemIds['QUANTITY_UP'] ?>"></span>
                        </div>
                    </div>
                </div>
                <?
            }
        }

        break;

    case 'buttons':
    ?>
</div>
    <div class="product-item-info-container" data-entity="buttons-block">
        <?
        if (!$haveOffers) {
            if ($actualItem['CAN_BUY']) {
                ?>
                <div class="product-item-button-container" id="<?= $itemIds['BASKET_ACTIONS'] ?>">
                    <span class="button btn-dark <?= $buttonSizeClass ?>" id="<?= $itemIds['BUY_LINK'] ?>"
                          rel="nofollow">
                        <?= ($arParams['ADD_TO_BASKET_ACTION'] === 'BUY' ? $arParams['MESS_BTN_BUY'] : $arParams['MESS_BTN_ADD_TO_BASKET']) ?>
                    </span>

                    <a class="button btn-light js-fast-order-btn <?= $buttonSizeClass ?>"
                       id="<?= $itemIds['BUY_LINK'] ?>"
                       href="javascript:void(0)" rel="nofollow"
                       data-fancybox
                       data-src="#Order-form"
                       data-product-name="<?= htmlspecialcharsbx($productTitle) ?>"
                       data-product-url="<?= $item['DETAIL_PAGE_URL'] ?>"
                    >
                        <?= Loc::getMessage('FAST_ORDER_MESSAGE') ?>
                    </a>

                </div>
                <?
            } else {
                ?>
                <div class="product-item-button-container">
                    <?
                    if ($showSubscribe) {
                        $APPLICATION->IncludeComponent(
                            'bitrix:catalog.product.subscribe',
                            '',
                            array(
                                'PRODUCT_ID' => $actualItem['ID'],
                                'BUTTON_ID' => $itemIds['SUBSCRIBE_LINK'],
                                'BUTTON_CLASS' => 'btn btn-primary ' . $buttonSizeClass,
                                'DEFAULT_DISPLAY' => true,
                                'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],
                            ),
                            $component,
                            array('HIDE_ICONS' => 'Y')
                        );
                    }
                    ?>
                    <button class="button btn-dark <?= $buttonSizeClass ?>"
                            id="<?= $itemIds['NOT_AVAILABLE_MESS'] ?>" href="javascript:void(0)" rel="nofollow">
                        <?= $arParams['MESS_NOT_AVAILABLE'] ?>
                    </button>
                </div>
                <?
            }
        } else {
            if ($arParams['PRODUCT_DISPLAY_MODE'] === 'Y') {
                ?>
                <div class="product-item-button-container">
                    <?
                    if ($showSubscribe) {
                        $APPLICATION->IncludeComponent(
                            'bitrix:catalog.product.subscribe',
                            '',
                            array(
                                'PRODUCT_ID' => $item['ID'],
                                'BUTTON_ID' => $itemIds['SUBSCRIBE_LINK'],
                                'BUTTON_CLASS' => 'btn btn-primary ' . $buttonSizeClass,
                                'DEFAULT_DISPLAY' => !$actualItem['CAN_BUY'],
                                'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],
                            ),
                            $component,
                            array('HIDE_ICONS' => 'Y')
                        );
                    }
                    ?>
                    <button class="btn btn-link <?= $buttonSizeClass ?>"
                            id="<?= $itemIds['NOT_AVAILABLE_MESS'] ?>" href="javascript:void(0)" rel="nofollow"
                        <?= ($actualItem['CAN_BUY'] ? 'style="display: none;"' : '') ?>>
                        <?= $arParams['MESS_NOT_AVAILABLE'] ?>
                    </button>
                    <div id="<?= $itemIds['BASKET_ACTIONS'] ?>" <?= ($actualItem['CAN_BUY'] ? '' : 'style="display: none;"') ?>>
                        <button class="btn btn-primary <?= $buttonSizeClass ?>" id="<?= $itemIds['BUY_LINK'] ?>"
                                href="javascript:void(0)" rel="nofollow">
                            <?= ($arParams['ADD_TO_BASKET_ACTION'] === 'BUY' ? $arParams['MESS_BTN_BUY'] : $arParams['MESS_BTN_ADD_TO_BASKET']) ?>
                        </button>
                    </div>
                </div>
                <?
            } else {
                ?>
                <div class="product-item-button-container">
                    <a class="btn btn-primary <?= $buttonSizeClass ?>" href="<?= $item['DETAIL_PAGE_URL'] ?>">
                        <?= $arParams['MESS_BTN_DETAIL'] ?>
                    </a>
                </div>
                <?
            }
        }
        ?>
    </div>
<?
break;

case 'props':
    if (!$haveOffers) {
        if (!empty($item['DISPLAY_PROPERTIES'])) {
            ?>
            <div class="product-item-info-container product-item-hidden" data-entity="props-block">
                <dl class="product-item-properties">
                    <?
                    foreach ($item['DISPLAY_PROPERTIES'] as $code => $displayProperty) {
                        ?>
                        <dt class="text-muted<?= (!isset($item['PROPERTY_CODE_MOBILE'][$code]) ? ' d-none d-sm-block' : '') ?>">
                            <?= $displayProperty['NAME'] ?>
                        </dt>
                        <dd class="text-dark<?= (!isset($item['PROPERTY_CODE_MOBILE'][$code]) ? ' d-none d-sm-block' : '') ?>">
                            <?= (is_array($displayProperty['DISPLAY_VALUE'])
                                ? implode(' / ', $displayProperty['DISPLAY_VALUE'])
                                : $displayProperty['DISPLAY_VALUE']) ?>
                        </dd>
                        <?
                    }
                    ?>
                </dl>
            </div>
            <?
        }

        if ($arParams['ADD_PROPERTIES_TO_BASKET'] === 'Y' && !empty($item['PRODUCT_PROPERTIES'])) {
            ?>
            <div id="<?= $itemIds['BASKET_PROP_DIV'] ?>" style="display: none;">
                <?
                if (!empty($item['PRODUCT_PROPERTIES_FILL'])) {
                    foreach ($item['PRODUCT_PROPERTIES_FILL'] as $propID => $propInfo) {
                        ?>
                        <input type="hidden" name="<?= $arParams['PRODUCT_PROPS_VARIABLE'] ?>[<?= $propID ?>]"
                               value="<?= htmlspecialcharsbx($propInfo['ID']) ?>">
                        <?
                        unset($item['PRODUCT_PROPERTIES'][$propID]);
                    }
                }

                if (!empty($item['PRODUCT_PROPERTIES'])) {
                    ?>
                    <table>
                        <?
                        foreach ($item['PRODUCT_PROPERTIES'] as $propID => $propInfo) {
                            ?>
                            <tr>
                                <td><?= $item['PROPERTIES'][$propID]['NAME'] ?></td>
                                <td>
                                    <?
                                    if (
                                        $item['PROPERTIES'][$propID]['PROPERTY_TYPE'] === 'L'
                                        && $item['PROPERTIES'][$propID]['LIST_TYPE'] === 'C'
                                    ) {
                                        foreach ($propInfo['VALUES'] as $valueID => $value) {
                                            ?>
                                            <label>
                                                <? $checked = $valueID === $propInfo['SELECTED'] ? 'checked' : ''; ?>
                                                <input type="radio"
                                                       name="<?= $arParams['PRODUCT_PROPS_VARIABLE'] ?>[<?= $propID ?>]"
                                                       value="<?= $valueID ?>" <?= $checked ?>>
                                                <?= $value ?>
                                            </label>
                                            <br/>
                                            <?
                                        }
                                    } else {
                                        ?>
                                        <select name="<?= $arParams['PRODUCT_PROPS_VARIABLE'] ?>[<?= $propID ?>]">
                                            <?
                                            foreach ($propInfo['VALUES'] as $valueID => $value) {
                                                $selected = $valueID === $propInfo['SELECTED'] ? 'selected' : '';
                                                ?>
                                                <option value="<?= $valueID ?>" <?= $selected ?>>
                                                    <?= $value ?>
                                                </option>
                                                <?
                                            }
                                            ?>
                                        </select>
                                        <?
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?
                        }
                        ?>
                    </table>
                    <?
                }
                ?>
            </div>
            <?
        }
    } else {
        $showProductProps = !empty($item['DISPLAY_PROPERTIES']);
        $showOfferProps = $arParams['PRODUCT_DISPLAY_MODE'] === 'Y' && $item['OFFERS_PROPS_DISPLAY'];

        if ($showProductProps || $showOfferProps) {
            ?>
            <div class="product-item-info-container product-item-hidden" data-entity="props-block">
                <dl class="product-item-properties">
                    <?
                    if ($showProductProps) {
                        foreach ($item['DISPLAY_PROPERTIES'] as $code => $displayProperty) {
                            ?>
                            <dt class="text-muted<?= (!isset($item['PROPERTY_CODE_MOBILE'][$code]) ? ' d-none d-sm-block' : '') ?>">
                                <?= $displayProperty['NAME'] ?>
                            </dt>
                            <dd class="text-dark<?= (!isset($item['PROPERTY_CODE_MOBILE'][$code]) ? ' d-none d-sm-block' : '') ?>">
                                <?= (is_array($displayProperty['DISPLAY_VALUE'])
                                    ? implode(' / ', $displayProperty['DISPLAY_VALUE'])
                                    : $displayProperty['DISPLAY_VALUE']) ?>
                            </dd>
                            <?
                        }
                    }

                    if ($showOfferProps) {
                        ?>
                        <span id="<?= $itemIds['DISPLAY_PROP_DIV'] ?>" style="display: none;"></span>
                        <?
                    }
                    ?>
                </dl>
            </div>
            <?
        }
    }

    break;

case 'sku':
    if ($arParams['PRODUCT_DISPLAY_MODE'] === 'Y' && $haveOffers && !empty($item['OFFERS_PROP'])) {
        ?>
        <div class="product-item-info-container product-item-hidden" id="<?= $itemIds['PROP_DIV'] ?>">
            <?
            foreach ($arParams['SKU_PROPS'] as $skuProperty) {
                $propertyId = $skuProperty['ID'];
                $skuProperty['NAME'] = htmlspecialcharsbx($skuProperty['NAME']);
                if (!isset($item['SKU_TREE_VALUES'][$propertyId]))
                    continue;
                ?>
                <div data-entity="sku-block">
                    <div class="product-item-scu-container" data-entity="sku-line-block">
                        <div class="product-item-scu-block-title text-muted"><?= $skuProperty['NAME'] ?></div>
                        <div class="product-item-scu-block">
                            <div class="product-item-scu-list">
                                <ul class="product-item-scu-item-list">
                                    <?
                                    foreach ($skuProperty['VALUES'] as $value) {
                                        if (!isset($item['SKU_TREE_VALUES'][$propertyId][$value['ID']]))
                                            continue;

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
                                                         style="background-image: url('<?= $value['PICT']['SRC'] ?>');"></div>
                                                </div>
                                            </li>
                                            <?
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
                                            <?
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?
            }
            ?>
        </div>
        <?
        foreach ($arParams['SKU_PROPS'] as $skuProperty) {
            if (!isset($item['OFFERS_PROP'][$skuProperty['CODE']]))
                continue;

            $skuProps[] = array(
                'ID' => $skuProperty['ID'],
                'SHOW_MODE' => $skuProperty['SHOW_MODE'],
                'VALUES' => $skuProperty['VALUES'],
                'VALUES_COUNT' => $skuProperty['VALUES_COUNT']
            );
        }

        unset($skuProperty, $value);

        if ($item['OFFERS_PROPS_DISPLAY']) {
            foreach ($item['JS_OFFERS'] as $keyOffer => $jsOffer) {
                $strProps = '';

                if (!empty($jsOffer['DISPLAY_PROPERTIES'])) {
                    foreach ($jsOffer['DISPLAY_PROPERTIES'] as $displayProperty) {
                        $strProps .= '<dt>' . $displayProperty['NAME'] . '</dt><dd>'
                            . (is_array($displayProperty['VALUE'])
                                ? implode(' / ', $displayProperty['VALUE'])
                                : $displayProperty['VALUE'])
                            . '</dd>';
                    }
                }

                $item['JS_OFFERS'][$keyOffer]['DISPLAY_PROPERTIES'] = $strProps;
            }
            unset($jsOffer, $strProps);
        }
    }

    break;
}
}
}

if (
    $arParams['DISPLAY_COMPARE']
    && (!$haveOffers || $arParams['PRODUCT_DISPLAY_MODE'] === 'Y')
) {
    ?>
    <div class="product-item-compare-container">
        <div class="product-item-compare">
            <div class="checkbox">
                <label id="<?= $itemIds['COMPARE_LINK'] ?>">
                    <input type="checkbox" data-entity="compare-checkbox">
                    <span data-entity="compare-title"><?= $arParams['MESS_BTN_COMPARE'] ?></span>
                </label>
            </div>
        </div>
    </div>
    <?
}
?>
</div>

