<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * @var array $arResult
 */

if ($arResult["isFormErrors"] == "Y"):?><?= $arResult["FORM_ERRORS_TEXT"]; ?><? endif; ?>
<?php if ($arResult["isFormNote"] == "Y"): ?>
    <div class="calc-form__success">
        Спасибо! Мы получили вашу заявку и скоро свяжемся с вами.
    </div>
<?php endif; ?>
<? if ($arResult["isFormNote"] != "Y") { ?>
    <?= $arResult["FORM_HEADER"] ?>
    <? if ($arResult["isFormDescription"] == "Y" || $arResult["isFormTitle"] == "Y" || $arResult["isFormImage"] == "Y") { ?>
        <div class="calc-form__body">


        <div class="calc-form__inner">
            <img src="<?= SITE_TEMPLATE_PATH . '/images/lamp.png' ?>" alt="">

        </div>
        <div class="calc-form__form">
        <div class="calc-form__title h5"><?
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


    <div class="calc-form__cell list">
        <div class="calc-form__cell field">
            <input type="text" class="field__control" name="form_text_1" placeholder="ИМЯ" value="" required>
        </div>

        <div class="calc-form__cell field">
            <input type="text" class="field__control" name="form_text_3" placeholder="ЭЛЕКТРОННАЯ ПОЧТА" value="">
        </div>

        <div class="calc-form__cell field">
            <input type="text" class="field__control" name="form_text_2" placeholder="ТЕЛЕФОН" value="" required>
        </div>

        <div class="calc-form__cell field">
            <input type="text" class="field__control" name="form_text_4"
                   placeholder="ОПИСАНИЕ ОБЪЕКТА (ВЫСОТА, ПЛОЩАДЬ, НАЗНАЧЕНИЕ)" value="">
        </div>

        <div class="calc-form__cell field-upload">
            <label class="field-upload__label" for="file-upload">+ ПРИКРЕПИТЬ ФАЙЛ</label>
            <input id="file-upload" name="form_file_5" style="display: none;" size="0" type="file"><span class="bx-input-file-desc"></span>
        </div>
    </div>


    <!--<div class="calc-form__cell list">-->
    <?php /*foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
            if ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'hidden') {
                echo $arQuestion["HTML_CODE"];
            } else {
                ?>
                <div class="calc-form__cell field">
                    <label class="field__label">
                        <? if (isset($arResult["FORM_ERRORS"][$FIELD_SID])): ?>
                            <span class="error-fld"
                                  title="<?= htmlspecialcharsbx($arResult["FORM_ERRORS"][$FIELD_SID]) ?>"></span>
                        <? endif; ?>
                        <?= $arQuestion["CAPTION"] ?><? if ($arQuestion["REQUIRED"] == "Y"): ?><?= $arResult["REQUIRED_SIGN"]; ?><? endif; ?>
                        <?= $arQuestion["IS_INPUT_CAPTION_IMAGE"] == "Y" ? "<br />" . $arQuestion["IMAGE"]["HTML_CODE"] : "" ?>
                    </label>
                    <?= $arQuestion["HTML_CODE"] ?>
                </div>
                <?
            }
        } //endwhile
       */ ?>
    <!--</div>-->

    <?
    if ($arResult["isUseCaptcha"] == "Y") {
        ?>
        <div class="captcha">
            <div class="control_form__cell field">
                <input type="text" name="captcha_word" size="30" maxlength="50" value="" class="field__control bg-1f"
                       placeholder="<?= GetMessage("FORM_CAPTCHA_FIELD_TITLE") ?>" required
                />
            </div>
            <div class="control_form__cell field">
                <input type="hidden" name="captcha_sid"
                       value="<?= htmlspecialcharsbx($arResult["CAPTCHACode"]); ?>"/><img
                        src="/bitrix/tools/captcha.php?captcha_sid=<?= htmlspecialcharsbx($arResult["CAPTCHACode"]); ?>"
                        width="180" height="40" alt=""/>
            </div>
        </div>

        <?
    } // isUseCaptcha
    ?>
    <div class="calc-form__action">
        <input class="button" type="submit" name="web_form_submit" value="Отправить заявку">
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
    </div>
    <?= $arResult["FORM_FOOTER"] ?>

<? }