<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$APPLICATION->SetPageProperty("title", "Сравнение товаров");
$APPLICATION->AddChainItem("Сравнение товаров");
$isAjax = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isAjax = (
        (isset($_POST['ajax_action']) && $_POST['ajax_action'] == 'Y')
        || (isset($_POST['compare_result_reload']) && $_POST['compare_result_reload'] == 'Y')
    );
}

$templateData = array(
    'TEMPLATE_THEME' => $this->GetFolder() . '/themes/' . $arParams['TEMPLATE_THEME'] . '/style.css',
    'TEMPLATE_CLASS' => 'bx_' . $arParams['TEMPLATE_THEME']
);

?>


<div class="bx_compare container <? echo $templateData['TEMPLATE_CLASS']; ?>" id="bx_catalog_compare_block"><?
    if ($isAjax) {
        $APPLICATION->RestartBuffer();
    }
    ?>

    <h1 id="pagetitle" data-heading-tag="H1">Сравнение товаров</h1>

    <div class="bx_sort_container">
        <div class="sorttext"><?= GetMessage("CATALOG_SHOWN_CHARACTERISTICS") ?>:</div>
        <a class="sortbutton<? echo(!$arResult["DIFFERENT"] ? ' current' : ''); ?>"
           href="<? echo $arResult['COMPARE_URL_TEMPLATE'] . 'DIFFERENT=N'; ?>"
           rel="nofollow"><?= GetMessage("CATALOG_ALL_CHARACTERISTICS") ?></a>
        <a class="sortbutton<? echo($arResult["DIFFERENT"] ? ' current' : ''); ?>"
           href="<? echo $arResult['COMPARE_URL_TEMPLATE'] . 'DIFFERENT=Y'; ?>"
           rel="nofollow"><?= GetMessage("CATALOG_ONLY_DIFFERENT") ?></a>
    </div>
    <?
    if (!empty($arResult["ALL_FIELDS"]) || !empty($arResult["ALL_PROPERTIES"]) || !empty($arResult["ALL_OFFER_FIELDS"]) || !empty($arResult["ALL_OFFER_PROPERTIES"])) {
        ?>
        <div class="bx_filtren_container">
            <?
            $hasVisibleProperties = false;
            foreach ($arResult["ALL_PROPERTIES"] as $arProp) {
                if ($arProp["IS_DELETED"] != "N") {
                    $hasVisibleProperties = true;
                    break;
                }
            }
            ?>
            <?php if ($hasVisibleProperties): ?>
                <h5><?= GetMessage("CATALOG_COMPARE_PARAMS") ?></h5>
            <?php endif; ?>
            <ul><?
                /*if (!empty($arResult["ALL_FIELDS"])) {
                    foreach ($arResult["ALL_FIELDS"] as $propCode => $arProp) {
                        if (!isset($arResult['FIELDS_REQUIRED'][$propCode])) {
                            ?>
                            <li><span onclick="CatalogCompareObj.MakeAjaxAction('<?= CUtil::JSEscape($arProp["ACTION_LINK"]) ?>')">
			<span><input type="checkbox"
                         id="PF_<?= $propCode ?>"<? echo($arProp["IS_DELETED"] == "N" ? ' checked="checked"' : ''); ?>></span>
			<label for="PF_<?= $propCode ?>"><?= GetMessage("IBLOCK_FIELD_" . $propCode) ?></label>
		</span></li>
                            <?
                        }
                    }
                }*/
                /* if (!empty($arResult["ALL_OFFER_FIELDS"])) {
                     foreach ($arResult["ALL_OFFER_FIELDS"] as $propCode => $arProp) { ?>
                         <li>test<span
                                     onclick="CatalogCompareObj.MakeAjaxAction('<?= CUtil::JSEscape($arProp["ACTION_LINK"]) ?>')">
                                 <span><input type="checkbox"
                                              id="OF_<?= $propCode ?>"<? echo($arProp["IS_DELETED"] == "N" ? ' checked="checked"' : ''); ?>></span>
                                 <label for="OF_<?= $propCode ?>"><?= GetMessage("IBLOCK_OFFER_FIELD_" . $propCode) ?></label>
                             </span></li>
                     <? }
                 } */
                /* if (!empty($arResult["ALL_OFFER_PROPERTIES"])) {
                     foreach ($arResult["ALL_OFFER_PROPERTIES"] as $propCode => $arProp) {
                         ?>
                         <li> test<span onclick="CatalogCompareObj.MakeAjaxAction('<?= CUtil::JSEscape($arProp["ACTION_LINK"]) ?>')">
             <span><input type="checkbox"
                          id="OP_<?= $propCode ?>"<? echo($arProp["IS_DELETED"] == "N" ? ' checked="checked"' : ''); ?>></span>
             <label for="OP_<?= $propCode ?>"><?= $arProp["NAME"] ?></label>
         </span></li>
                         <?
                     }
                 }*/
                if (!empty($arResult["ALL_PROPERTIES"])) {
                    foreach ($arResult["ALL_PROPERTIES"] as $propCode => $arProp): ?>
                        <li class="property-item" <?= $arProp["IS_DELETED"] == "N" ? 'style="display: none;"' : '' ?>>
        <span class="property-control"
              onclick="CatalogCompareObj.MakeAjaxAction('<?= CUtil::JSEscape($arProp["ACTION_LINK"]) ?>')">
            <span class="property-icon">+</span>
            <label for="PP_<?= $propCode ?>"><?= $arProp["NAME"] ?></label>

            <!-- Скрытый чекбокс для сохранения функционала -->
            <input type="checkbox"
                   id="PP_<?= $propCode ?>"
                   class="visually-hidden"
                   <?= $arProp["IS_DELETED"] == "N" ? 'checked="checked"' : '' ?>>
        </span>
                        </li>
                    <?php endforeach;
                }
                ?>
            </ul>
        </div>
        <?
    }
    ?>
    <div class="table_compare">
        <table class="data-table">
            <?
            if (!empty($arResult["SHOW_FIELDS"])) {
                foreach ($arResult["SHOW_FIELDS"] as $code => $arProp) {
                    $showRow = true;
                    if ((!isset($arResult['FIELDS_REQUIRED'][$code]) || $arResult['DIFFERENT']) && count($arResult["ITEMS"]) > 1) {
                        $arCompare = array();
                        foreach ($arResult["ITEMS"] as $arElement) {
                            $arPropertyValue = $arElement["FIELDS"][$code];
                            if (is_array($arPropertyValue)) {
                                sort($arPropertyValue);
                                $arPropertyValue = implode(" / ", $arPropertyValue);
                            }
                            $arCompare[] = $arPropertyValue;
                        }
                        unset($arElement);
                        $showRow = (count(array_unique($arCompare)) > 1);
                    }
                    if ($showRow) {
                        ?><tr <?= $code == "PREVIEW_PICTURE" ? 'class="table_compare__img"' : 'class="table_compare__name"' ?>>
                        <?
                        foreach ($arResult["ITEMS"] as $arElement) {
                            ?>
                            <td valign="top">
                                <?

                                switch ($code) {
                                    case "NAME":
                                        ?>
                                        <div class="table_compare__info">
                                            <a class="table_compare__title"
                                               href="<?= $arElement["DETAIL_PAGE_URL"] ?>"><?= $arElement[$code] ?></a>


                                            <div class="table_compare__price">
                                                <span class="prop-title"><?= GetMessage('CATALOG_COMPARE_PRICE'); ?></span>
                                                <span class="prop-value"><? echo $arElement['MIN_PRICE']['PRINT_DISCOUNT_VALUE']; ?></span>
                                            </div>


                                            <? if ($arElement["CAN_BUY"]): ?>
                                                <noindex><a class="button table_compare__btn"
                                                            href="<?= $arElement["BUY_URL"] ?>"
                                                            rel="nofollow"><? GetMessage("CATALOG_COMPARE_BUY"); ?>
                                                        КУПИТЬ</a>
                                                </noindex>
                                                <!--<pre>
                                    <? /*var_dump($arElement)*/ ?>
                                    </pre>-->
                                            <? elseif (!empty($arResult["PRICES"]) || is_array($arElement["PRICE_MATRIX"])): ?>
                                                <?= GetMessage("CATALOG_NOT_AVAILABLE") ?>
                                            <? endif; ?>
                                        </div>
                                        <?
                                        break;
                                    case "PREVIEW_PICTURE":
                                    case "DETAIL_PICTURE":
                                        if (!empty($arElement["FIELDS"][$code]) && is_array($arElement["FIELDS"][$code])):?>
                                            <div class="">
                                                <a href="<?= $arElement["DETAIL_PAGE_URL"] ?>"><img
                                                            border="0" src="<?= $arElement["FIELDS"][$code]["SRC"] ?>"
                                                            width="auto" height="150"
                                                            alt="<?= $arElement["FIELDS"][$code]["ALT"] ?>"
                                                            title="<?= $arElement["FIELDS"][$code]["TITLE"] ?>"
                                                    /></a>
                                            </div>
                                        <?endif;
                                        break;
                                    default:
                                        echo $arElement["FIELDS"][$code];
                                        break;
                                }
                                ?>
                            </td>
                            <?
                        }
                        unset($arElement);
                    }
                    ?>
                    </tr>
                    <?
                }
            }
            if (!empty($arResult["SHOW_OFFER_FIELDS"])) {
                foreach ($arResult["SHOW_OFFER_FIELDS"] as $code => $arProp) {
                    $showRow = true;
                    if ($arResult['DIFFERENT']) {
                        $arCompare = array();
                        foreach ($arResult["ITEMS"] as $arElement) {
                            $Value = $arElement["OFFER_FIELDS"][$code];
                            if (is_array($Value)) {
                                sort($Value);
                                $Value = implode(" / ", $Value);
                            }
                            $arCompare[] = $Value;
                        }
                        unset($arElement);
                        $showRow = (count(array_unique($arCompare)) > 1);
                    }
                    if ($showRow) {
                        ?>
                        <tr>
                            <td><?= GetMessage("IBLOCK_OFFER_FIELD_" . $code) ?></td>
                            <? foreach ($arResult["ITEMS"] as $arElement) {
                                ?>
                                <td><?
                                switch ($code) {
                                    case 'PREVIEW_PICTURE':
                                    case 'DETAIL_PICTURE':
                                        if (!empty($arElement["OFFER_FIELDS"][$code]) && is_array($arElement["OFFER_FIELDS"][$code])) {
                                            ?><img border="0" src="<?= $arElement["OFFER_FIELDS"][$code]["SRC"] ?>"
                                                   width="auto" height="150"
                                                   alt="<?= $arElement["OFFER_FIELDS"][$code]["ALT"] ?>"
                                                   title="<?= $arElement["OFFER_FIELDS"][$code]["TITLE"] ?>"
                                            /><?
                                        }
                                        break;
                                    default:
                                        ?><?= (is_array($arElement["OFFER_FIELDS"][$code]) ? implode("/ ", $arElement["OFFER_FIELDS"][$code]) : $arElement["OFFER_FIELDS"][$code]) ?><?
                                        break;
                                }
                                ?></td><?
                            }
                            unset($arElement);
                            ?>
                        </tr>
                        <?
                    }
                }
            } ?>

            <? if (!empty($arResult["SHOW_PROPERTIES"])) {
                foreach ($arResult["SHOW_PROPERTIES"] as $code => $arProperty) {
                    $showRow = true;
                    if ($arResult['DIFFERENT']) {
                        $arCompare = array();
                        foreach ($arResult["ITEMS"] as $arElement) {
                            $arPropertyValue = $arElement["DISPLAY_PROPERTIES"][$code]["VALUE"];
                            if (is_array($arPropertyValue)) {
                                sort($arPropertyValue);
                                $arPropertyValue = implode(" / ", $arPropertyValue);
                            }
                            $arCompare[] = $arPropertyValue;
                        }
                        unset($arElement);
                        $showRow = (count(array_unique($arCompare)) > 1);
                    }
                    if ($showRow) { ?>
                        <tr>
                            <?php foreach ($arResult["ITEMS"] as $index => $arElement): ?>
                                <td <?= $index === 0 ? 'class="table_compare__first-row-cell"' : '' ?>>
                                    <?php if ($index === 0): ?>
                                        <div class="props">
                                            <?php foreach ($arResult["ALL_PROPERTIES"] as $propCode => $arProp): ?>
                                                <?php if ($propCode == $code): ?>
                                                    <a href="#"
                                                       onclick="CatalogCompareObj.MakeAjaxAction('<?= CUtil::JSEscape($arProp["ACTION_LINK"]) ?>'); return false;"
                                                       title="Удалить свойство">
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                             stroke="currentColor" stroke-width="2">
                                                            <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        </svg> <!-- Иконка корзины из Font Awesome -->
                                                    </a>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                        <span class="prop-name"><?= $arProperty["NAME"] ?></span>
                                    <?php endif; ?>
                                    <span class="prop-value">
            <?= is_array($arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"])
                ? implode("/ ", $arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"])
                : $arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]
            ?>
        </span>
                                </td>
                            <?php endforeach;
                            unset($arElement);
                            ?>
                        </tr>
                        <?
                    }
                }
            }

            if (!empty($arResult["SHOW_OFFER_PROPERTIES"])) {
                foreach ($arResult["SHOW_OFFER_PROPERTIES"] as $code => $arProperty) {
                    $showRow = true;
                    if ($arResult['DIFFERENT']) {
                        $arCompare = array();
                        foreach ($arResult["ITEMS"] as $arElement) {
                            $arPropertyValue = $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["VALUE"];
                            if (is_array($arPropertyValue)) {
                                sort($arPropertyValue);
                                $arPropertyValue = implode(" / ", $arPropertyValue);
                            }
                            $arCompare[] = $arPropertyValue;
                        }
                        unset($arElement);
                        $showRow = (count(array_unique($arCompare)) > 1);
                    }
                    if ($showRow) {
                        ?>
                        <tr>
                            <td><?= $arProperty["NAME"] ?></td>
                            <? foreach ($arResult["ITEMS"] as $arElement) {
                                ?>
                                <td>
                                    <?= (is_array($arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]) ? implode("/ ", $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]) : $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]) ?>
                                </td>
                                <?
                            }
                            unset($arElement);
                            ?>
                        </tr>
                        <?
                    }
                }
            }
            ?>
            <tr>

                <? foreach ($arResult["ITEMS"] as $arElement) {
                    ?>
                    <td>
                        <a onclick="CatalogCompareObj.delete('<?= CUtil::JSEscape($arElement['~DELETE_URL']) ?>');"
                           href="javascript:void(0)"><?= GetMessage("CATALOG_REMOVE_PRODUCT") ?></a>
                    </td>
                    <?
                }
                unset($arElement);
                ?>
            </tr>
        </table>
    </div>
    <?
    if ($isAjax) {
        die();
    }
    ?>
</div>
<script>
    var CatalogCompareObj = new BX.Iblock.Catalog.CompareClass("bx_catalog_compare_block", '<?=CUtil::JSEscape($arResult['~COMPARE_URL_TEMPLATE']); ?>');
</script>