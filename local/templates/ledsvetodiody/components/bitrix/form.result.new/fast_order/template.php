<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * @var array $arResult
 * @var array $arParams
 */

/*echo '<pre>';
print_r($arParams['PRODUCT_NAME']);
echo '</pre>';*/

if ($arResult["isFormErrors"] == "Y"):?><?= $arResult["FORM_ERRORS_TEXT"]; ?><? endif; ?>
<?php if ($arResult["isFormNote"] == "Y"): ?>
    <div class="fast__order-form__success">
        Спасибо! Мы получили вашу заявку и скоро свяжемся с вами.
    </div>
<?php endif; ?>
<? if ($arResult["isFormNote"] != "Y") { ?>
    <?= $arResult["FORM_HEADER"] ?>
    <? if ($arResult["isFormDescription"] == "Y" || $arResult["isFormTitle"] == "Y" || $arResult["isFormImage"] == "Y") { ?>

        <div class="fast__order-form-form">
        <div class="fast__order-form__title h4"><?
            if ($arResult["isFormTitle"]) {
                ?>
                <span><?= $arResult["FORM_TITLE"] ?></span>
                <?
            } //endif ;

            if ($arResult["isFormImage"] == "Y") {
                ?>
                <a href="<?= $arResult["FORM_IMAGE"]["URL"] ?>" target="_blank" alt="<?= GetMessage("FORM_ENLARGE") ?>"><img
                            src="<?= $arResult["FORM_IMAGE"]["URL"] ?>"
                            <? if ($arResult["FORM_IMAGE"]["WIDTH"] > 300): ?>width="300"
                            <? elseif ($arResult["FORM_IMAGE"]["HEIGHT"] > 200): ?>height="200"<? else: ?><?= $arResult["FORM_IMAGE"]["ATTR"] ?><? endif;
                    ?> hspace="3" vscape="3" border="0" alt=""/></a>
                <? //=$arResult["FORM_IMAGE"]["HTML_CODE"]
                ?>
                <?
            } //endif
            ?>
            <? /*$arResult["FORM_DESCRIPTION"]*/
            ?>
        </div>
    <? } ?>


    <div class="fast__order-form__cell list">
        <div class="fast__order-form__cell field">
            <input type="text" class="field__control bg-1f" name="form_text_15" placeholder="ВАШЕ ИМЯ" value="">
        </div>

        <div class="fast__order-form__cell field">
            <input type="text" class="field__control bg-1f" name="form_text_16" placeholder="КОНТАКТНЫЙ ТЕЛЕФОН" value="" required>
        </div>

        <div class="fast__order-form__cell field">
            <input type="text" class="field__control" style="padding: 0; text-overflow: ellipsis;" name="form_text_17" placeholder="<?=$arParams['PRODUCT_NAME']?>" value="<?=$arParams['PRODUCT_NAME']?>" readonly>
            <input type="text" class="visually-hidden" name="form_text_18" placeholder="" value="<?=$arParams['DETAIL_PAGE_URL']?>" readonly>
        </div>
    </div>

    <?
    if ($arResult["isUseCaptcha"] == "Y") {
        ?>
        <div>
            <b><?= GetMessage("FORM_CAPTCHA_TABLE_TITLE") ?></b>
        </div>
        <tr>
            <td>&nbsp;</td>
            <td><input type="hidden" name="captcha_sid"
                       value="<?= htmlspecialcharsbx($arResult["CAPTCHACode"]); ?>"/><img
                        src="/bitrix/tools/captcha.php?captcha_sid=<?= htmlspecialcharsbx($arResult["CAPTCHACode"]); ?>"
                        width="180" height="40" alt=""/></td>
        </tr>
        <tr>
            <td><?= GetMessage("FORM_CAPTCHA_FIELD_TITLE") ?><?= $arResult["REQUIRED_SIGN"]; ?></td>
            <td><input type="text" name="captcha_word" size="30" maxlength="50" value="" class="field__control"/></td>
        </tr>
        <?
    } // isUseCaptcha
    ?>
    <div class="fast__order-form__action">
        <input class="button" type="submit" name="web_form_submit" value="Заказать">
    </div>


    <div class="licence">
            <span>
                 <? $APPLICATION->IncludeComponent(
                     "bitrix:main.include",
                     ".default",
                     array(
                         "AREA_FILE_RECURSIVE" => "N",
                         "AREA_FILE_SHOW" => "file",
                         "AREA_FILE_SUFFIX" => "aside",
                         "EDIT_TEMPLATE" => "",
                         "COMPONENT_TEMPLATE" => ".default",
                         "PATH" => "/local/includes/licenses/licenses_detail.php"
                     ),
                     false
                 ); ?>
            </span>
    </div>
    </div>

    <?= $arResult["FORM_FOOTER"] ?>

<? }