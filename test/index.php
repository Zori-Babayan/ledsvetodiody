<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("test");
?>Text here....<? $APPLICATION->IncludeComponent(
    "bitrix:main.auth.form",
    "flat",
    array(
        "AUTH_FORGOT_PASSWORD_URL" => "",
        "AUTH_REGISTER_URL" => "",
        "AUTH_SUCCESS_URL" => "",
        "COMPONENT_TEMPLATE" => "flat"
    )
); ?><br>
    <br>
    <br>
<? $APPLICATION->IncludeComponent("bitrix:system.auth.form", "popup_auth_form", array(
    "FORGOT_PASSWORD_URL" => "/personal/?forgot_password=yes",    // Страница забытого пароля
    "PROFILE_URL" => "/personal/profile/",    // Страница профиля
    "REGISTER_URL" => "/personal/auth/registration.php",    // Страница регистрации
    "SHOW_ERRORS" => "Y",    // Показывать ошибки
),
    false
); ?><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>