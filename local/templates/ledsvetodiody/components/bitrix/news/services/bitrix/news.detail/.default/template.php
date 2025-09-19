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


<div class="services__detail">

    <div class="services__description">
        <?= $arResult["DETAIL_TEXT"]; ?>
    </div>
    <? /*print_r($arResult["DISPLAY_PROPERTIES"]['HOW_TO_WORK']['VALUE_XML_ID'])*/ ?>

    <? if ($arResult["DISPLAY_PROPERTIES"]['HOW_TO_WORK']['VALUE_XML_ID'] === 'VISIBLE') {
        ?>
        <hr class="services__hr">

        <div class="howToWork">
            <div class="howToWork__title h3">Как это работает</div>
            <ul class="howToWork__list">
                <?php
                $counter = 1;
                foreach ($arResult["DISPLAY_PROPERTIES"]['PHOTOS']['FILE_VALUE'] as $item): ?>
                    <li class="howToWork__item">
                        <div class="howToWork__card">
                            <div class="howToWork__card-image-wrapper <?= $counter == 2 ? 'howToWork__card-image-wrapper--with-overlay' : '' ?>">
                                <img class="howToWork__card-image" src="<?= $item["SRC"] ?>"
                                     alt="<?= $item["DESCRIPTION"] ?>"/>
                                <?php if ($counter == 2): ?>
                                    <div class="howToWork__card-overlay">
                                        <div class="howToWork__card-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64"
                                                 viewBox="0 0 64 64" fill="none">
                                                <path d="M31.814 48.0797V4.0004M31.814 4.0004L15.5914 19.3694M31.814 4.0004L48.0367 19.3694M60 40.159V51.2504C60 56.0736 59.2073 60.0004 52.2073 60.0004H12C5 60.0004 4 56.0736 4 51.2504V40.159"
                                                      stroke="#1C1D1D" stroke-width="4" stroke-linecap="round"/>
                                            </svg>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="howToWork__card-info">
                                <div class="howToWork__card-num"><?= $counter ?></div>
                                <div class="howToWork__card-description">
                                    <?= $item["DESCRIPTION"] ?>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php $counter++; ?>
                <?php endforeach; ?>
                <!-- <li class="howToWork__item">
                     <div class="howToWork__card">
                         <img src="" alt="" class="howToWork__card-image" />
                         <div class="howToWork__card-info">
                             <div class="howToWork__card-num">1</div>
                             <div class="howToWork__card-descr">Сфотографируйте понравившуюся модель или возьмите изображение из интернета  </div>
                         </div>
                     </div>
                 </li>-->
            </ul>
        </div>
        <?
    }
    ?>

    <? if ($arResult["DISPLAY_PROPERTIES"]['SERVICES_FORM']['VALUE_XML_ID'] === 'VISIBLE') {
        ?>
        <? $APPLICATION->IncludeComponent(
            "bitrix:form.result.new",
            "selecting-lamp-from",
            array(
                "CACHE_TIME" => "3600",
                "CACHE_TYPE" => "A",
                "CHAIN_ITEM_LINK" => "",
                "CHAIN_ITEM_TEXT" => "",
                "EDIT_URL" => "",
                "IGNORE_CUSTOM_TEMPLATE" => "Y",
                "LIST_URL" => "",
                "SEF_MODE" => "N",
                "SUCCESS_URL" => "",
                "AJAX_MODE" => "Y",
                "USE_EXTENDED_ERRORS" => "N",
                "VARIABLE_ALIASES" => array(
                    "RESULT_ID" => "RESULT_ID",
                    "WEB_FORM_ID" => "WEB_FORM_ID"
                ),
                "WEB_FORM_ID" => "7"
            )
        );
    }
    ?>
</div>


<? /*
<div class="news-detail">
    <? if ($arParams["DISPLAY_PICTURE"] != "N" && is_array($arResult["DETAIL_PICTURE"])): ?>
        <img
                class="detail_picture"
                border="0"
                src="<?= $arResult["DETAIL_PICTURE"]["SRC"] ?>"
                width="<?= $arResult["DETAIL_PICTURE"]["WIDTH"] ?>"
                height="<?= $arResult["DETAIL_PICTURE"]["HEIGHT"] ?>"
                alt="<?= $arResult["DETAIL_PICTURE"]["ALT"] ?>"
                title="<?= $arResult["DETAIL_PICTURE"]["TITLE"] ?>"
        />
    <? endif ?>
    <? if ($arParams["DISPLAY_DATE"] != "N" && $arResult["DISPLAY_ACTIVE_FROM"]): ?>
        <span class="news-date-time"><?= $arResult["DISPLAY_ACTIVE_FROM"] ?></span>
    <? endif; ?>
    <? if ($arParams["DISPLAY_NAME"] != "N" && $arResult["NAME"]): ?>
        <h3><?= $arResult["NAME"] ?></h3>
    <? endif; ?>
    <? if ($arParams["DISPLAY_PREVIEW_TEXT"] != "N" && ($arResult["FIELDS"]["PREVIEW_TEXT"] ?? '')): ?>
        <p><?= $arResult["FIELDS"]["PREVIEW_TEXT"];
            unset($arResult["FIELDS"]["PREVIEW_TEXT"]); ?></p>
    <? endif; ?>
    <? if ($arResult["NAV_RESULT"]): ?>
        <? if ($arParams["DISPLAY_TOP_PAGER"]): ?><?= $arResult["NAV_STRING"] ?><br/><? endif; ?>
        <? echo $arResult["NAV_TEXT"]; ?>
        <? if ($arParams["DISPLAY_BOTTOM_PAGER"]): ?><br/><?= $arResult["NAV_STRING"] ?><? endif; ?>
    <? elseif ($arResult["DETAIL_TEXT"] <> ''): ?>
        <? echo $arResult["DETAIL_TEXT"]; ?>
    <? else: ?>
        <? echo $arResult["PREVIEW_TEXT"]; ?>
    <? endif ?>
    <div style="clear:both"></div>
    <br/>
    <? foreach ($arResult["FIELDS"] as $code => $value):
        if ('PREVIEW_PICTURE' == $code || 'DETAIL_PICTURE' == $code) {
            ?><?= GetMessage("IBLOCK_FIELD_" . $code) ?>:&nbsp;<?
            if (!empty($value) && is_array($value)) {
                ?><img border="0" src="<?= $value["SRC"] ?>" width="<?= $value["WIDTH"] ?>"
                       height="<?= $value["HEIGHT"] ?>"><?
            }
        } else {
            ?><?= GetMessage("IBLOCK_FIELD_" . $code) ?>:&nbsp;<?= $value; ?><?
        }
        ?><br/>
    <?endforeach;
    foreach ($arResult["DISPLAY_PROPERTIES"] as $pid => $arProperty):?>

        <?= $arProperty["NAME"] ?>:&nbsp;
        <? if (is_array($arProperty["DISPLAY_VALUE"])):?>
            <?= implode("&nbsp;/&nbsp;", $arProperty["DISPLAY_VALUE"]); ?>
        <? else:?>
            <?= $arProperty["DISPLAY_VALUE"]; ?>
        <?endif ?>
        <br/>
    <?endforeach;
    if (array_key_exists("USE_SHARE", $arParams) && $arParams["USE_SHARE"] == "Y") {
        ?>
        <div class="news-detail-share">
            <noindex>
                <?
                $APPLICATION->IncludeComponent("bitrix:main.share", "", array(
                    "HANDLERS" => $arParams["SHARE_HANDLERS"],
                    "PAGE_URL" => $arResult["~DETAIL_PAGE_URL"],
                    "PAGE_TITLE" => $arResult["~NAME"],
                    "SHORTEN_URL_LOGIN" => $arParams["SHARE_SHORTEN_URL_LOGIN"],
                    "SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
                    "HIDE" => $arParams["SHARE_HIDE"],
                ),
                    $component,
                    array("HIDE_ICONS" => "Y")
                );
                ?>
            </noindex>
        </div>
        <?
    }
    ?>
</div>
*/ ?>
