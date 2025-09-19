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
$this->setFrameMode(true);
?>
<div class="certificates">
    <div class="certificates__list">

        <? foreach ($arResult["ITEMS"] as $arItem): ?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>
            <div class="certificates__item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">

                <img
                     data-fancybox="gallery"
                     data-src="<?= $arItem["PREVIEW_PICTURE"]["SRC"] ?>"
                        class="certificates__item-image"
                        src="<?= $arItem["PREVIEW_PICTURE"]["SRC"] ?>"
                        width="<?= $arItem["PREVIEW_PICTURE"]["WIDTH"] ?>"
                        height="<?= $arItem["PREVIEW_PICTURE"]["HEIGHT"] ?>"
                        alt="<?= $arItem["PREVIEW_PICTURE"]["ALT"] ?>"
                        title="<?= $arItem["PREVIEW_PICTURE"]["TITLE"] ?>"
                />
                <div class="certificates__item-body">
                <span class="certificates__item-info">
                    <span class="certificates__item-title h4"><?= $arItem["NAME"] ?></span>
                    <span class="certificates__item-description"><?= $arItem["PREVIEW_TEXT"] ?></span>
                </span>
                    <?php if (!empty($arItem["DISPLAY_PROPERTIES"]["PROP_PDF"]["FILE_VALUE"]["SRC"])): ?>
                        <a class="certificates__item-link download" target="_blank"
                           href="<?= $arItem["DISPLAY_PROPERTIES"]["PROP_PDF"]["FILE_VALUE"]["SRC"] ?>">
                            <b>Полная версия документа</b></a>
                    <?php endif; ?>
                </div>
            </div>
        <? endforeach; ?>

    </div>

</div>
