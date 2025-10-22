<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * @var array $arResult
 */

if ($arResult["isFormErrors"] == "Y"):?><?= $arResult["FORM_ERRORS_TEXT"]; ?><? endif; ?>
<?php if ($arResult["isFormNote"] == "Y"): ?>
    <div class="control_form__success">
        Спасибо! Мы получили вашу заявку и скоро свяжемся с вами.
    </div>
<?php endif; ?>
<? if ($arResult["isFormNote"] != "Y") { ?>
    <?= $arResult["FORM_HEADER"] ?>
    <? if ($arResult["isFormDescription"] == "Y" || $arResult["isFormTitle"] == "Y" || $arResult["isFormImage"] == "Y") { ?>

        <div class="control_form-form">
        <div class="control_form__title h5"><?
            if ($arResult["isFormTitle"]) {
                ?>
                <span>Уважаемые друзья, клиенты нашей компании!</span>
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

        <div class="control_form__subtitle">
            <p>
                У нас создана специальная мониторинговая служба, которое ежедневно отслеживает качество обслуживания
                клиентов нашей компанией. Ваше обращение поможет нашим службам быстро решить Вашу проблему. Сообщайте
                нам в мониторинговый отдел компании по любому вопросу, связанному с возникшей у Вас проблемой
                круглосуточно.
            </p>
        </div>
    <? } ?>


    <div class="control_form__cell list">
        <div class="control_form__box">


            <div class="control_form__cell field">
                <input type="text" class="field__control bg-1f" name="form_text_23" placeholder="ИМЯ" value="" required>
            </div>

            <div class="control_form__cell field">
                <input type="text" class="field__control bg-1f" name="form_email_27" placeholder="ЭЛЕКТРОННАЯ ПОЧТА"
                       value="">
            </div>

            <div class="control_form__cell field">
                <input type="text" class="field__control bg-1f" name="form_text_26" placeholder="ТЕЛЕФОН" value=""
                       required>
            </div>
        </div>

        <div class="control_form__cell field">
            <textarea name="form_textarea_29" cols="40" placeholder="ТЕКСТ СООБЩЕНИЯ.." rows="5"
                      class="field__control textarea bg-1f" required></textarea>
        </div>

    </div>

    <?
    if ($arResult["isUseCaptcha"] == "Y") {
        ?>
        <div class="control_form__cell list captcha">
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
    <div class="control_form__action">
        <input class="button" type="submit" name="web_form_submit" value="ОТПРАВИТЬ ЗАЯВКУ">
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