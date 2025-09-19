<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * @global array $arParams
 * @global CUser $USER
 * @global CMain $APPLICATION
 * @global string $cartId
 */
$compositeStub = (isset($arResult['COMPOSITE_STUB']) && $arResult['COMPOSITE_STUB'] == 'Y');
?>
<? if (!$compositeStub && $arParams['SHOW_AUTHOR'] == 'Y'): ?>
    <div class="bx-basket-block">
        <? if ($USER->IsAuthorized()):
            $name = trim($USER->GetFullName());
            if (!$name)
                $name = trim($USER->GetLogin());
            if (mb_strlen($name) > 15)
                $name = mb_substr($name, 0, 12) . '...';
            ?>
            <a href="<?= $arParams['PATH_TO_PROFILE'] ?>"><?= htmlspecialcharsbx($name) ?></a>
            &nbsp;
            <a href="?logout=yes&<?= bitrix_sessid_get() ?>"><?= GetMessage('TSB1_LOGOUT') ?></a>
        <? else:
        $arParamsToDelete = array(
            "login",
            "login_form",
            "logout",
            "register",
            "forgot_password",
            "change_password",
            "confirm_registration",
            "confirm_code",
            "confirm_user_id",
            "logout_butt",
            "auth_service_id",
            "clear_cache",
            "backurl",
        );

        $currentUrl = urlencode($APPLICATION->GetCurPageParam("", $arParamsToDelete));
        if ($arParams['AJAX'] == 'N')
        {
        ?>
            <script><?=$cartId?>.currentUrl = '<?=$currentUrl?>';</script><?
        }
        else {
            $currentUrl = '#CURRENT_URL#';
        }

        $pathToAuthorize = $arParams['PATH_TO_AUTHORIZE'];
        $pathToAuthorize .= (mb_stripos($pathToAuthorize, '?') === false ? '?' : '&');
        $pathToAuthorize .= 'login=yes&backurl=' . $currentUrl;
        ?>
            <a href="<?= $pathToAuthorize ?>">
                <?= GetMessage('TSB1_LOGIN') ?>
            </a>
        <?
        if ($arParams['SHOW_REGISTRATION'] === 'Y')
        {
        $pathToRegister = $arParams['PATH_TO_REGISTER'];
        $pathToRegister .= (mb_stripos($pathToRegister, '?') === false ? '?' : '&');
        $pathToRegister .= 'register=yes&backurl=' . $currentUrl;
        ?>
            <a href="<?= $pathToRegister ?>">
                <?= GetMessage('TSB1_REGISTER') ?>
            </a>
            <?
        }
            ?>
        <? endif ?>
    </div>
<? endif ?>
    <a class="header__body--link" href="<?= $arParams['PATH_TO_BASKET'] ?>">
        <?
        if (!$arResult["DISABLE_USE_BASKET"]) {
            ?>
            <svg fill="none" height="20" viewBox="0 0 20 20" width="20" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.37996 15.5562C5.22678 15.5562 4.29199 16.491 4.29199 17.6441C4.29199 18.7973 5.22682 19.7321 6.37996 19.7321C7.53313 19.7321 8.46792 18.7972 8.46792 17.6441C8.46796 16.491 7.53313 15.5562 6.37996 15.5562ZM6.37996 18.8041C5.73931 18.8041 5.21999 18.2848 5.21999 17.6442C5.21999 17.0035 5.73931 16.4842 6.37996 16.4842C7.0206 16.4842 7.53993 17.0035 7.53993 17.6442C7.53997 18.2848 7.0206 18.8041 6.37996 18.8041Z" fill="#1C1D1D"></path>
                <path d="M15.1959 15.5562C14.0427 15.5562 13.1079 16.491 13.1079 17.6441C13.1079 18.7973 14.0427 19.7321 15.1959 19.7321C16.349 19.7321 17.2838 18.7972 17.2838 17.6441C17.2838 16.491 16.3491 15.5562 15.1959 15.5562ZM15.1959 18.8041C14.5552 18.8041 14.0359 18.2848 14.0359 17.6442C14.0359 17.0035 14.5552 16.4842 15.1959 16.4842C15.8365 16.4842 16.3558 17.0035 16.3558 17.6442C16.3559 18.2848 15.8365 18.8041 15.1959 18.8041Z" fill="#1C1D1D"></path>
                <path d="M19.9054 3.37639C19.8088 3.27083 19.6766 3.20476 19.5342 3.19077L4.43117 2.98197L4.01358 1.70597C3.71939 0.85298 2.92062 0.277125 2.01838 0.267578H0.463997C0.207731 0.267578 0 0.475309 0 0.731575C0 0.987841 0.207731 1.19557 0.463997 1.19557H2.01838C2.52287 1.20672 2.96711 1.53066 3.13199 2.00758L6.07836 10.8931L5.84639 11.4267C5.58763 12.0939 5.66534 12.8449 6.05518 13.4451C6.44129 14.0345 7.09086 14.3983 7.79518 14.4195H16.8199C17.0762 14.4195 17.2839 14.2117 17.2839 13.9555C17.2839 13.6992 17.0762 13.4915 16.8199 13.4915H7.79514C7.3974 13.4815 7.03127 13.2723 6.82074 12.9347C6.61257 12.6012 6.5698 12.1903 6.70475 11.821L6.89037 11.4035L16.6575 10.3827C17.7303 10.2645 18.6129 9.48419 18.8615 8.43386L19.9751 3.77071C20.0253 3.63643 19.9986 3.4854 19.9054 3.37639ZM17.9567 8.22511C17.806 8.90123 17.232 9.39995 16.5415 9.45471L6.89037 10.4523L4.73278 3.90997L18.9542 4.11876L17.9567 8.22511Z" fill="#1C1D1D"></path>
            </svg>
            <span class="icon icon--basket hidden-tablet"><?= GetMessage('TSB1_CART') ?></span>
            <?
        }
        if (!$compositeStub) {
            if ($arParams['SHOW_NUM_PRODUCTS'] == 'Y' && ($arResult['NUM_PRODUCTS'] > 0 || $arParams['SHOW_EMPTY_VALUES'] == 'Y')) {
                ?>
                <span class="basket_counter-badge hidden">
                <? echo $arResult['NUM_PRODUCTS']; ?>
                </span><?

            }
        }
        ?>
    </a>
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            // 1. Функция для обновления видимости бейджа
            function updateBadgeVisibility() {
                const badgeElements = jQuery('.basket_counter-badge');

                badgeElements.each(function() {
                    const badgeElement = jQuery(this);
                    const currentValue = badgeElement.text().trim();

                    if (currentValue === '0') {
                        badgeElement.addClass('hidden');
                    } else {
                        badgeElement.removeClass('hidden');
                    }
                });
            }

            // 2. Проверяем начальное состояние при загрузке
            updateBadgeVisibility();

            // 3. Наблюдатель за изменениями в DOM (если AJAX меняет текст или заменяет элемент)
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    // Если изменился сам элемент .basket_counter-badge или его родитель
                    if (mutation.target.classList.contains('basket_counter-badge') ||
                        mutation.target.contains(document.querySelector('.basket_counter-badge'))) {
                        updateBadgeVisibility();
                    }
                });
            });

            // Наблюдаем за всем документом на случай, если AJAX заменяет блок целиком
            observer.observe(document.body, {
                childList: true,  // Отслеживаем добавление/удаление элементов
                subtree: true,    // Смотрим все вложенные элементы
                characterData: true // Отслеживаем изменения текста
            });

            // 4. Дополнительно: Перехватываем AJAX-запросы (если используется jQuery)
            if (typeof $ !== 'undefined') {
                $(document).ajaxComplete(function() {
                    setTimeout(updateBadgeVisibility, 100); // Ждём, пока DOM обновится
                });
            }

            // 5. Кастомное событие для ручного обновления (если AJAX вызывает его вручную)
            document.addEventListener('basketUpdated', updateBadgeVisibility);
        });

    </script>
<?php