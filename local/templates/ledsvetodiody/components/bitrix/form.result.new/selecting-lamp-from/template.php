<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * @var array $arResult
 */

if ($arResult["isFormErrors"] == "Y"):?><?= $arResult["FORM_ERRORS_TEXT"]; ?><? endif; ?>
<?php if ($arResult["isFormNote"] == "Y"): ?>

    <hr class="services__hr">
    <div class="selectLamp_page__success selectLamp_page-form" style="
    text-align: center;
">
        <div class="selectLamp_page__title h3">
            Спасибо! Мы получили вашу заявку и скоро свяжемся с вами.
        </div>
    </div>
    <hr class="services__hr">
<?php endif; ?>


<? if ($arResult["isFormNote"] != "Y") { ?>
    <?= $arResult["FORM_HEADER"] ?>
    <? if ($arResult["isFormDescription"] == "Y" || $arResult["isFormTitle"] == "Y" || $arResult["isFormImage"] == "Y") { ?>

        <hr class="services__hr" id="selectLampForm">
        <div class="selectLamp_page-form" >
        <div class="selectLamp_page__title h3"><?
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

    <? /*foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
        if ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'hidden') {
            echo $arQuestion["HTML_CODE"];
        } else {
            */ ?><!--
            <div class="calc-form__cell field">
                <label class="field__label">
                    <? /* if (isset($arResult["FORM_ERRORS"][$FIELD_SID])): */ ?>
                        <span class="error-fld"
                              title="<? /*= htmlspecialcharsbx($arResult["FORM_ERRORS"][$FIELD_SID]) */ ?>"></span>
                    <? /* endif; */ ?>
                    <? /*= $arQuestion["CAPTION"] */ ?><? /* if ($arQuestion["REQUIRED"] == "Y"): */ ?><? /*= $arResult["REQUIRED_SIGN"]; */ ?><? /* endif; */ ?>
                    <? /*= $arQuestion["IS_INPUT_CAPTION_IMAGE"] == "Y" ? "<br />" . $arQuestion["IMAGE"]["HTML_CODE"] : "" */ ?>
                </label>
                <? /*= $arQuestion["HTML_CODE"] */ ?>
            </div>
            --><? /*
        }
    }
    */ ?>


    <div class="selectLamp_page__cell list">
        <div class="selectLamp_page__cell field">
            <input type="text" class="field__control bg-light" name="form_text_30" placeholder="ИМЯ" value="" required>
        </div>

        <div class="selectLamp_page__cell field">
            <input type="text" class="field__control bg-light" name="form_text_34" placeholder="ТЕЛЕФОН" value=""
                   required>
        </div>

        <div class="selectLamp_page__cell field">
            <input type="text" class="field__control bg-light" name="form_email_32" placeholder="ЭЛЕКТРОННАЯ ПОЧТА"
                   value="">
        </div>

        <div class="drag-drop-container">
            <div class="drag-drop-area" id="drag-drop-area">
                <div class="drag-drop-content">
                    <div class="drag-drop-text">фото</div>
                    <div class="drag-drop-subtext">Нажмите для загрузки вручную или просто перетащите файл сюда</div>
                    <div class="drag-drop-subtext">PNG или JPG размером не более 10 Мб</div>
                    <div class="drag-drop-icon">
                        <svg width="140" height="88" viewBox="0 0 140 88" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="2.00024" width="136" height="84" rx="14" stroke="#B9BBBD" stroke-width="4"/>
                            <path d="M42.2183 29.4548C42.2183 34.6764 37.9854 38.9093 32.7638 38.9093C27.5422 38.9093 23.3092 34.6764 23.3092 29.4548C23.3092 24.2332 27.5422 20.0002 32.7638 20.0002C37.9854 20.0002 42.2183 24.2332 42.2183 29.4548Z"
                                  fill="#B9BBBD"/>
                            <path d="M4 84.0002C18.7827 66.873 26.1475 55.5986 32.8014 55.5986C39.8401 55.5986 44.7282 63.7128 48.9319 66.8003C50.9831 68.3068 53.3698 68.1821 55.4789 66.8003C58.1915 65.023 75.3358 41.3894 79.7544 34.9983C84.813 27.6813 94.0576 27.5995 99.2544 34.9983C100.579 36.8848 105.504 42.5044 136 84.0002H4Z"
                                  fill="#B9BBBD"/>
                            <circle cx="32.7456" cy="30.0002" r="10" fill="#B9BBBD"/>
                        </svg>
                    </div>

                </div>
                <input type="file" id="drag-drop-input" name="form_file_36" style="display: none;"
                       accept=".jpg,.jpeg,.png">
                <div class="file-info" id="file-info"></div>
                <div class="error-message" id="error-message"></div>
            </div>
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


        <?
        if ($arResult["isUseCaptcha"] == "Y") {
            ?>
            <div class="captcha">
                <div class="control_form__cell field">
                    <input type="text" name="captcha_word" size="30" maxlength="50" value="" class="field__control bg-light"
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

        <div class="selectLamp_page__action">
            <input class="button" type="submit" name="web_form_submit" value="Отправить">
        </div>

        <div class="qr-code hidden-mobile">
            <div class="qr-code__title h5">
                Для открытия формы с мобильного устройства — наведите камеру на куар-код ниже:
            </div>
            <img class="qr-code__img" width="128" src="<?= SITE_TEMPLATE_PATH ?>/images/qr-code.png" alt="qr-code">
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dragDropArea = document.getElementById('drag-drop-area');
            const dragDropInput = document.getElementById('drag-drop-input');
            const fileInput = document.getElementById('file-upload');
            const fileInfo = document.getElementById('file-info');
            const errorMessage = document.getElementById('error-message');

            const MAX_FILE_SIZE = 10 * 1024 * 1024; // 10 МБ в байтах
            const ALLOWED_TYPES = ['image/jpeg', 'image/jpg', 'image/png'];

            // Синхронизация с оригинальным полем
            function syncWithOriginalInput(files) {
                const dataTransfer = new DataTransfer();
                for (let file of files) {
                    dataTransfer.items.add(file);
                }
                fileInput.files = dataTransfer.files;
            }

            // Валидация файла
            function validateFile(file) {
                // Проверка типа файла
                if (!ALLOWED_TYPES.includes(file.type)) {
                    return {
                        isValid: false,
                        message: '❌ Разрешены только файлы JPG и PNG'
                    };
                }

                // Проверка размера файла
                if (file.size > MAX_FILE_SIZE) {
                    return {
                        isValid: false,
                        message: `❌ Файл слишком большой. Максимальный размер: 10 МБ`
                    };
                }

                // Проверка расширения файла
                const extension = file.name.split('.').pop().toLowerCase();
                if (!['jpg', 'jpeg', 'png'].includes(extension)) {
                    return {
                        isValid: false,
                        message: '❌ Разрешены только файлы с расширениями .jpg, .jpeg, .png'
                    };
                }

                return {
                    isValid: true,
                    message: ''
                };
            }

            // Обработчики для drag and drop
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dragDropArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            // Подсветка области при наведении с файлом
            ['dragenter', 'dragover'].forEach(eventName => {
                dragDropArea.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dragDropArea.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                dragDropArea.classList.add('drag-over');
                dragDropArea.classList.remove('error');
                hideError();
            }

            function unhighlight() {
                dragDropArea.classList.remove('drag-over');
            }

            // Обработка dropped файлов
            dragDropArea.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const files = e.dataTransfer.files;

                if (files.length > 0) {
                    processFiles(files);
                }
            }


            // Обработка клика по области
            dragDropArea.addEventListener('click', function (e) {
                if (e.target === dragDropArea) {
                    dragDropInput.click();
                }
            });

            // Обновление при выборе файла через диалог
            dragDropInput.addEventListener('change', function () {
                if (this.files.length > 0) {
                    processFiles(this.files);
                }
            });

            function processFiles(files) {
                hideError();
                dragDropArea.classList.remove('error');

                // Обрабатываем только первый файл (можно изменить для multiple)
                const file = files[0];

                const validation = validateFile(file);

                if (!validation.isValid) {
                    showError(validation.message);
                    dragDropArea.classList.add('error');
                    clearFileSelection();
                    return;
                }

                // Файл прошел валидацию
                dragDropInput.files = files;
                syncWithOriginalInput(files);
                updateFileInfo(file);
            }

            function updateFileInfo(file) {
                fileInfo.textContent = `✅ ${file.name} (${formatFileSize(file.size)})`;
                fileInfo.classList.add('show');
            }

            function showError(message) {
                errorMessage.textContent = message;
                errorMessage.classList.add('show');
                fileInfo.classList.remove('show');
            }

            function hideError() {
                errorMessage.classList.remove('show');
            }

            function clearFileSelection() {
                dragDropInput.value = '';
                fileInput.value = '';
                fileInfo.classList.remove('show');
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Скрываем оригинальное поле
            document.querySelector('.selectLamp_page__cell.field-upload').style.display = 'none';
        });
    </script>


    </div>
    <?= $arResult["FORM_FOOTER"] ?>

<? }



/* if ($arResult["isFormNote"] == "Y"): ?>
    <div id="success-form" style="display: none;">
        <div style="padding: 40px; text-align: center;">
            <div class="selectLamp_page__title h3">
                Спасибо! Мы получили вашу заявку и скоро свяжемся с вами.
            </div>
        </div>

        <button type="button" data-fancybox-close="" class="fancybox-button fancybox-close-small" title="Close">
            <svg xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 24 24">
                <path d="M13 12l5-5-1-1-5 5-5-5-1 1 5 5-5 5 1 1 5-5 5 5 1-1z"></path>
            </svg>
        </button>
    </div>

    <script>
        // Просто ждем 1 секунду и показываем окно
        setTimeout(function () {
            if (typeof $.fancybox !== 'undefined') {
                // Закрываем все открытые модальные окна
                $.fancybox.close();

                // Показываем окно успеха
                $.fancybox.open({
                    src: '#success-form',
                    type: 'inline',
                    modal: true,
                    touch: false
                });
            }
        }, 100);
    </script>
<?php endif; */