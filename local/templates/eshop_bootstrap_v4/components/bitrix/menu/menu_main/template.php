<?php

use Bitrix\Main\Web\Json;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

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

$this->setFrameMode(true);

if (empty($arResult["ALL_ITEMS"]))
    return;

CUtil::InitJSCore();
\Bitrix\Main\UI\Extension::load('ui.fonts.opensans');

$menuBlockId = "catalog_menu_" . $this->randString();
?>
<div class="bx-top-nav bx-<? $arParams["MENU_THEME"] ?>" id="<?= $menuBlockId ?>">
    <nav class="bx-top-nav-container" id="cont_<?= $menuBlockId ?>">
        <ul class="bx-nav-list-1-lvl" id="ul_<?= $menuBlockId ?>">
            <li
                    class="bx-nav-1-lvl bx-nav-parent bx-active"
                    onmouseover="BX.CatalogMenu.itemOver(this);"
                    onmouseout="BX.CatalogMenu.itemOut(this)"
                    data-role="bx-menu-item"
                    onclick="if (BX.hasClass(document.documentElement, 'bx-touch')) obj_<?= $menuBlockId ?>.clickInMobile(this, event);"
            >
                <a class="bx-nav-1-lvl-link" href="#">
					<span class="bx-nav-1-lvl-link-text">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="22" viewBox="0 0 16 22" fill="none" class="lamp-icon">
                            <path d="M8.00015 3.87155C6.23334 3.87155 4.53889 4.57342 3.28957 5.82274C2.04024 7.07207 1.33838 8.76651 1.33838 10.5333H14.6619C14.6619 8.76651 13.9601 7.07207 12.7107 5.82274C11.4614 4.57342 9.76696 3.87155 8.00015 3.87155ZM8.00015 3.87155V1.03174M4.66927 10.5333C4.66927 11.4167 5.0202 12.5551 5.64486 13.1798C6.26952 13.8044 7.11675 14.1554 8.00015 14.1554C8.88356 14.1554 9.73078 13.8044 10.3554 13.1798C10.9801 12.5551 11.331 11.4167 11.331 10.5333M8.00015 18.3064V20.527M12.4413 17.1961L14.6619 18.8616M3.55897 17.1961L1.33838 18.8616"
                                  stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Каталог
					</span>
                </a>
                <span class="bx-nav-parent-arrow" onclick="obj_<?= $menuBlockId ?>.toggleInMobile(this)"><i
                            class="bx-nav-angle-bottom"></i></span> <!-- for mobile -->
                <div class="bx-nav-2-lvl-container">
                    <?
                    foreach ($arResult["MENU_STRUCTURE"] as $itemID => $arColumns) {
                        $existPictureDescColomn = ($arResult["ALL_ITEMS"][$itemID]["PARAMS"]["picture_src"] || $arResult["ALL_ITEMS"][$itemID]["PARAMS"]["description"]) ? true : false;
                        ?>
                        <ul class="bx-nav-list-2-lvl">
                            <li class="bx-nav-2-lvl">
                                <a class="bx-nav-2-lvl-link"
                                   href="<?= $arResult["ALL_ITEMS"][$itemID]["LINK"] ?>"
                                    <? if ($existPictureDescColomn):?>
                                        onmouseover="window.obj_<?= $menuBlockId ?> && obj_<?= $menuBlockId ?>.changeSectionPicure(this, '<?= $itemID ?>');"
                                    <?endif ?>
                                   data-picture="<?= $arResult["ALL_ITEMS"][$itemID]["PARAMS"]["picture_src"] ?>"
                                   <? if ($arResult["ALL_ITEMS"][$itemID]["SELECTED"]): ?>class="bx-active"<?endif ?>
                                >
                                    <span class="bx-nav-2-lvl-link-text"><?= htmlspecialcharsbx($arResult["ALL_ITEMS"][$itemID]["TEXT"], ENT_COMPAT, false) ?></span>
                                </a>
                                <?
                                if (is_array($arColumns) && !empty($arColumns)) {
                                    ?>
                                    <ul class="bx-nav-list-3-lvl">
                                        <?
                                        foreach ($arColumns as $key => $arRow) {
                                            foreach ($arRow as $itemIdLevel_2 => $arLevel_3) {
                                                foreach ($arLevel_3 as $itemIdLevel_3) {
                                                    ?>
                                                    <li class="bx-nav-3-lvl">
                                                        <a
                                                                class="bx-nav-3-lvl-link"
                                                                href="<?= $arResult["ALL_ITEMS"][$itemIdLevel_3]["LINK"] ?>"
                                                            <? if ($existPictureDescColomn):?>
                                                                onmouseover="window.obj_<?= $menuBlockId ?> && obj_<?= $menuBlockId ?>.changeSectionPicure(this, '<?= $itemIdLevel_3 ?>');return false;"
                                                            <?endif ?>
                                                                data-picture="<?= $arResult["ALL_ITEMS"][$itemIdLevel_3]["PARAMS"]["picture_src"] ?>"
                                                                <? if ($arResult["ALL_ITEMS"][$itemIdLevel_3]["SELECTED"]): ?>class="bx-active"<?endif ?>
                                                        >
                                                            <span class="bx-nav-3-lvl-link-text"><?= $arResult["ALL_ITEMS"][$itemIdLevel_3]["TEXT"] ?></span>
                                                        </a>
                                                    </li>
                                                    <?
                                                }
                                            }
                                        }
                                        ?>
                                    </ul>
                                    <?
                                }
                                ?>
                            </li>
                        </ul>
                        <?
                    }
                    ?>
                    <? if ($existPictureDescColomn): ?>
                        <div class="bx-nav-list-2-lvl bx-nav-catinfo dbg" data-role="desc-img-block">
                            <a class="bx-nav-2-lvl-link-image" href="#">
                                <img src="<?= $arResult["ALL_ITEMS"][$itemID]["PARAMS"]["picture_src"] ?>" alt="">
                            </a>
                            <p><?= $arResult["ALL_ITEMS"][$itemID]["PARAMS"]["description"] ?></p>
                        </div>
                    <? endif ?>
                </div>
            </li>
        </ul>
    </nav>
</div>

<script>
    BX.ready(function () {
        window.obj_<?=$menuBlockId?> = new BX.Main.MenuComponent.CatalogHorizontal('<?=CUtil::JSEscape($menuBlockId)?>', <?= Json::encode($arResult["ITEMS_IMG_DESC"]) ?>);
    });
</script>