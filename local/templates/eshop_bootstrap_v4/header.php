<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
IncludeTemplateLangFile($_SERVER["DOCUMENT_ROOT"] . "/bitrix/templates/" . SITE_TEMPLATE_ID . "/header.php");
CJSCore::Init(array("fx"));

\Bitrix\Main\UI\Extension::load(["ui.bootstrap4", "ui.fonts.opensans"]);

if (isset($_GET["theme"]) && in_array($_GET["theme"], array("blue", "green", "yellow", "red"))) {
    COption::SetOptionString("main", "wizard_eshop_bootstrap_theme_id", $_GET["theme"], false, SITE_ID);
}
$theme = COption::GetOptionString("main", "wizard_eshop_bootstrap_theme_id", "green", SITE_ID);

$curPage = $APPLICATION->GetCurPage(true);

?>
<!DOCTYPE html>
<html xml:lang="<?= LANGUAGE_ID ?>" lang="<?= LANGUAGE_ID ?>">

<head>
    <title><? $APPLICATION->ShowTitle() ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="user-scalable=no, initial-scale=1.0, maximum-scale=1.0, width=device-width">
    <link rel="shortcut icon" type="image/x-icon" href="<?= SITE_DIR ?>favicon.ico"/>
    <!-- Font Awesome 6 (последняя версия) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <?

    use Bitrix\Main\Page\Asset;

    //JS
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/js/script.js');
    ?>
    <? $APPLICATION->ShowHead(); ?>
</head>

<body class="bx-background-image bx-theme-<? $theme ?>" <? $APPLICATION->ShowProperty("backgroundImage"); ?>>
<div id="panel"><? $APPLICATION->ShowPanel(); ?></div>
<? /*  $APPLICATION->IncludeComponent(
	"bitrix:eshop.banner",
	"",
	array()
); */ ?>
<div class="bx-wrapper" id="bx_eshop_wrap">
    <header class="bx-header">
        <div id="top" class="top-menu">
            <div class="container">
                <div class="prmn-cmngr">
                    <div class="prmn-cmngr__content">
                        <div class="prmn-cmngr__title">
                            <span class="prmn-cmngr__title-text"></span>
                            <a class="prmn-cmngr__city">
                                <span class="glyphicon glyphicon-map-marker fa fa-map-marker"></span>
                                <span class="prmn-cmngr__city-name">Не определено</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="top-menu__links">
                    <div class="top-links btn-group">
                        <button class="top-menu__btn dropdown-toggle top-links__burger" data-toggle="dropdown"
                                aria-expanded="false"><i
                                    class="fas fa-bars"></i></button>
                        <ul class="top-links__ul dropdown-menu-left">
                            <li class="top-links__li"><a class="top-links__a"
                                                         href="index.php?route=information/information&amp;information_id=6"
                                                         title="Получение и оплата">Получение и оплата</a></li>
                            <li class="top-links__li"><a class="top-links__a"
                                                         href="index.php?route=information/information&amp;information_id=7"
                                                         title="Сервис и поддержка">Сервис и поддержка</a></li>
                            <li class="top-links__li"><a class="top-links__a"
                                                         href="index.php?route=information/information&amp;information_id=9"
                                                         title="Компаниям">Компаниям</a></li>
                            <li class="top-links__li"><a class="top-links__a"
                                                         href="index.php?route=information/information&amp;information_id=8"
                                                         title="Гарантия">Гарантия</a></li>
                            <li class="top-links__li"><a class="top-links__a" href="contact"
                                                         title="Контакты">Контакты</a></li>
                        </ul>
                    </div>
                </div>

                <div class="top-menu__buttons">
                    <!--   <div class="top-menu__wishlist status-2" data-products="">
                           <div class="btn-group">
                               <button class="top-menu__btn top-menu__wishlist-btn uni-href"
                                       data-href="https://u3051486.isp.regruhosting.ru/index.php?route=account/wishlist"><i
                                           class="far fa-heart"></i><span class="top-menu__btn-text">Избранное</span><span
                                           class="top-menu__wishlist-total uni-badge"></span></button>
                           </div>
                       </div>-->
                    <!-- <div class="top-menu__compare status-2" data-products="">
                         <div class="btn-group">
                             <button class="top-menu__btn top-menu__compare-btn uni-href"
                                     data-href="https://u3051486.isp.regruhosting.ru/index.php?route=product/compare"><i
                                         class="top-menu__compare-icon fas fa-align-right"></i><span
                                         class="top-menu__btn-text">Сравнение</span><span
                                         class="top-menu__compare-total uni-badge">0</span></button>
                         </div>
                     </div>-->
                    <div class="top-menu__account status-2">
                        <div id="account" class="btn-group">
                            <button class="top-menu__btn dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                <i class="far fa-user"></i><span class="top-menu__btn-text">Личный кабинет</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-right">
                                <li><a href="https://u3051486.isp.regruhosting.ru/index.php?route=account/login"><i
                                                class="fas fa-fw fa-sign-in-alt"></i>Авторизация</a></li>
                                <li><a href="https://u3051486.isp.regruhosting.ru/index.php?route=account/register"><i
                                                class="fas fa-fw fa-user-plus"></i>Регистрация</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bx-header-section container">
            <!--region bx-header-->
            <div class="row pt-0 pt-md-3 align-items-center" style="position: relative;">
                <div class="d-block d-md-none bx-menu-button-mobile" data-role='bx-menu-button-mobile-position'></div>
                <div class="col-12 col-md-auto bx-header-logo">
                    <a class="bx-logo-block d-none d-md-block" href="<?= SITE_DIR ?>">
                        <? $APPLICATION->IncludeComponent(
                            "bitrix:main.include",
                            "",
                            array(
                                "AREA_FILE_SHOW" => "file",
                                "PATH" => SITE_DIR . "include/company_logo.php"
                            ),
                            false
                        ); ?>
                    </a>
                    <a class="bx-logo-block d-block d-md-none text-center" href="<?= SITE_DIR ?>">
                        <? $APPLICATION->IncludeComponent(
                            "bitrix:main.include",
                            "",
                            array(
                                "AREA_FILE_SHOW" => "file",
                                "PATH" => SITE_DIR . "include/company_logo_mobile.php"
                            ),
                            false
                        ); ?>
                    </a>
                </div>

                <div class="col-auto d-none d-md-block bx-header-personal">
                    <!--auth-->
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:sale.basket.basket.line",
                        "bootstrap_v5",
                        array(
                            "PATH_TO_BASKET" => SITE_DIR . "personal/cart/",
                            "PATH_TO_PERSONAL" => SITE_DIR . "personal/",
                            "SHOW_PERSONAL_LINK" => "N",
                            "SHOW_NUM_PRODUCTS" => "Y",
                            "SHOW_TOTAL_PRICE" => "Y",
                            "SHOW_PRODUCTS" => "N",
                            "POSITION_FIXED" => "N",
                            "SHOW_AUTHOR" => "Y",
                            "PATH_TO_REGISTER" => SITE_DIR . "login/",
                            "PATH_TO_PROFILE" => SITE_DIR . "personal/",
                            "COMPONENT_TEMPLATE" => "bootstrap_v5",
                            "PATH_TO_ORDER" => SITE_DIR . "personal/order/make/",
                            "SHOW_EMPTY_VALUES" => "Y",
                            "PATH_TO_AUTHORIZE" => "",
                            "SHOW_REGISTRATION" => "Y",
                            "HIDE_ON_BASKET_PAGES" => "Y"
                        ),
                        false
                    ); ?>

                    <!--min-basket-->
                    <? /* $APPLICATION->IncludeComponent(
                        "bitrix:sale.basket.basket.line",
                        "basket-top_v1",
                        array(
                            "PATH_TO_BASKET" => SITE_DIR . "personal/cart/",    // Страница корзины
                            "PATH_TO_PERSONAL" => SITE_DIR . "personal/",    // Страница персонального раздела
                            "SHOW_PERSONAL_LINK" => "N",    // Отображать персональный раздел
                            "SHOW_NUM_PRODUCTS" => "Y",    // Показывать количество товаров
                            "SHOW_TOTAL_PRICE" => "Y",    // Показывать общую сумму по товарам
                            "SHOW_PRODUCTS" => "N",    // Показывать список товаров
                            "POSITION_FIXED" => "N",    // Отображать корзину поверх шаблона
                            "SHOW_AUTHOR" => "Y",    // Добавить возможность авторизации
                            "PATH_TO_REGISTER" => SITE_DIR . "login/",    // Страница регистрации
                            "PATH_TO_PROFILE" => SITE_DIR . "personal/",    // Страница профиля
                            "COMPONENT_TEMPLATE" => "bootstrap_v4",
                            "PATH_TO_ORDER" => SITE_DIR . "personal/order/make/",    // Страница оформления заказа
                            "SHOW_EMPTY_VALUES" => "Y",    // Выводить нулевые значения в пустой корзине
                            "PATH_TO_AUTHORIZE" => "",    // Страница авторизации
                            "SHOW_REGISTRATION" => "Y",    // Добавить возможность регистрации
                            "HIDE_ON_BASKET_PAGES" => "Y",    // Не показывать на страницах корзины и оформления заказа
                        ),
                        false
                    ); */ ?>
                </div>

                <div class="col bx-header-contact  flex-column flex-sm-row flex-md-column flex-lg-row">
                    <div class="p-lg-3 p-1 contact__left">
                        <div class="bx-header-phone-block__list">
                            <? /*$APPLICATION->IncludeComponent(
                                            "bitrix:main.include",
                                            "",
                                            array(
                                                "AREA_FILE_SHOW" => "file",
                                                "PATH" => SITE_DIR . "include/telephone.php"
                                            ),
                                            false
                                        ); */ ?>
                            <div class="bx-header-phone-block__item">
                                <i class="bx-header-phone-icon"></i>
                                <a class="bx-header-phone-block__link" href="tel:+74954773747"
                                   data-target="_blank">+7 (495) 477-37-47</a>
                            </div>
                            <div class="bx-header-phone-block__item">
                                <i class="bx-header-phone-icon"></i>
                                <a class="bx-header-phone-block__link" href="tel:+79778330123"
                                   data-target="_blank">+7 (977) 833-01-23</a>
                            </div>
                            <span class="bx-worktime-title">Звонок бесплатный</span>
                        </div>
                        <div class="bx-header-worktime">
                            <div class="bx-worktime-title"><?= GetMessage('HEADER_WORK_TIME'); ?></div>
                            <div class="bx-worktime-schedule">
                                <? $APPLICATION->IncludeComponent(
                                    "bitrix:main.include",
                                    "",
                                    array(
                                        "AREA_FILE_SHOW" => "file",
                                        "PATH" => SITE_DIR . "include/schedule.php"
                                    ),
                                    false
                                ); ?>
                            </div>
                        </div>
                        <i class="contact__left--show-phone fas fa-chevron-down"
                           data-toggle="dropdown" data-target="header-phones__ul" aria-expanded="false"></i>
                        <ul class="contact__left--ul dropdown-menu dropdown-menu-right">
                            <li class="dropdown-menu__li">
                                <a class="dropdown-menu__link dropdown-menu__link-callback" href="#">
                                    <span class="header-phones__span">Заказать звонок</span></a>
                            </li>
                            <li class="dropdown-menu__li">
                                <a class="dropdown-menu__link" target="_blank" href="https://wa.me/+79778330123"
                                   data-target="_blank"> <i class="fab fa-whatsapp"></i>+7 (977) 833-01-23
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="p-lg-3 p-1 contact__actions">
                        <ul class="contact__actions--list">
                            <li class="contact__actions--item">
                                <a href="" class="contact__actions--link">
                                    <i class="fa fa-clock" aria-hidden="true"></i>
                                    Проверить статус заказа
                                </a>
                            </li>
                            <li class="contact__actions--item">
                                <a href="" class="contact__actions--link">
                                    <i class="fa fa-rub" aria-hidden="true"></i>
                                    Оплатить заказ онлайн
                                </a>
                            </li>
                            <li class="contact__actions--item">
                                <a href="" class="contact__actions--link">
                                    <i class="fa fa-headset" aria-hidden="true"></i>
                                    Служба контроля качества
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--endregion-->
            <!--region search.title -->
            <?php
            if ($curPage != SITE_DIR . "index.php"):
                if (\Bitrix\Main\ModuleManager::isModuleInstalled('search')):
                    ?>
                    <!--  <div class="row mb-4">
                        <div class="col">
                            <?/* $APPLICATION->IncludeComponent(
                                "bitrix:search.title",
                                "bootstrap_v4",
                                array(
                                    "NUM_CATEGORIES" => "1",
                                    "TOP_COUNT" => "5",
                                    "CHECK_DATES" => "N",
                                    "SHOW_OTHERS" => "N",
                                    "PAGE" => SITE_DIR . "catalog/",
                                    "CATEGORY_0_TITLE" => GetMessage("SEARCH_GOODS"),
                                    "CATEGORY_0" => array(
                                        0 => "iblock_catalog",
                                    ),
                                    "CATEGORY_0_iblock_catalog" => array(
                                        0 => "all",
                                    ),
                                    "CATEGORY_OTHERS_TITLE" => GetMessage("SEARCH_OTHER"),
                                    "SHOW_INPUT" => "Y",
                                    "INPUT_ID" => "title-search-input",
                                    "CONTAINER_ID" => "search",
                                    "PRICE_CODE" => array(
                                        0 => "BASE",
                                    ),
                                    "SHOW_PREVIEW" => "Y",
                                    "PREVIEW_WIDTH" => "75",
                                    "PREVIEW_HEIGHT" => "75",
                                    "CONVERT_CURRENCY" => "Y"
                                ),
                                false
                            ); */
                    ?>
                        </div>
                    </div>-->
                <?php
                endif;
            endif;
            ?>
            <!--endregion-->


        </div>
        <!--region menu-->
        <div class="row mb-4 d-none d-lg-block bx-header-section--bottom">
            <div class="bx-header-section--inner container">
                <div class="coll-1">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "menu_main",
                        array(
                            "ROOT_MENU_TYPE" => "left",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "36000000",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "MENU_THEME" => "site",
                            "CACHE_SELECTED_ITEMS" => "N",
                            "MENU_CACHE_GET_VARS" => array(),
                            "MAX_LEVEL" => "3",
                            "CHILD_MENU_TYPE" => "left",
                            "USE_EXT" => "Y",
                            "DELAY" => "N",
                            "ALLOW_MULTI_SELECT" => "N",
                            "COMPONENT_TEMPLATE" => "menu_main"
                        ),
                        false
                    ); ?>
                    <ul class="coll-1__action--list">
                        <li class="coll-1__action--item">
                            <a href="" class="coll-1__action--link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                                     fill="none">
                                    <path d="M2.41306 13.5873L13.5874 2.41292M3.81068 6.60428C4.55159 6.60428 5.26215 6.30995 5.78606 5.78605C6.30996 5.26215 6.60428 4.55159 6.60428 3.81068C6.60428 3.06978 6.30996 2.35922 5.78606 1.83531C5.26215 1.31141 4.55159 1.01709 3.81068 1.01709C3.06978 1.01709 2.35921 1.31141 1.83531 1.83531C1.31141 2.35922 1.01709 3.06978 1.01709 3.81068C1.01709 4.55159 1.31141 5.26215 1.83531 5.78605C2.35921 6.30995 3.06978 6.60428 3.81068 6.60428ZM12.1942 14.9857C12.9351 14.9857 13.6457 14.6914 14.1696 14.1675C14.6935 13.6436 14.9878 12.9331 14.9878 12.1921C14.9878 11.4512 14.6935 10.7407 14.1696 10.2168C13.6457 9.69288 12.9351 9.39855 12.1942 9.39855C11.4533 9.39855 10.7427 9.69288 10.2188 10.2168C9.69492 10.7407 9.4006 11.4512 9.4006 12.1921C9.4006 12.9331 9.69492 13.6436 10.2188 14.1675C10.7427 14.6914 11.4533 14.9857 12.1942 14.9857Z"
                                          stroke="#707070" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                                <span>Акции</span>
                            </a>
                        </li>
                        <li class="coll-1__action--item">
                            <a href="" class="coll-1__action--link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16"
                                     fill="none">
                                    <path d="M10.5467 2.52871L14.001 5.98307M16.5206 15.0507H13.0663M16.5206 12.46H13.0663M1.479 15.0507H4.93335L14.8646 5.11948C15.0914 4.89266 15.2713 4.62339 15.3941 4.32704C15.5169 4.03069 15.58 3.71307 15.58 3.3923C15.58 3.07154 15.5169 2.75391 15.3941 2.45756C15.2713 2.16121 15.0914 1.89194 14.8646 1.66513C14.6378 1.43831 14.3685 1.25839 14.0722 1.13564C13.7758 1.01289 13.4582 0.949707 13.1374 0.949707C12.8167 0.949707 12.499 1.01289 12.2027 1.13564C11.9063 1.25839 11.6371 1.43831 11.4103 1.66513L1.479 11.5964V15.0507Z"
                                          stroke="#6B6B6B" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                                <span>Расчёт проекта</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="coll-2"> <? $APPLICATION->IncludeComponent("bitrix:search.title", "search_title", array(
                        "NUM_CATEGORIES" => "1",    // Количество категорий поиска
                        "TOP_COUNT" => "5",    // Количество результатов в каждой категории
                        "CHECK_DATES" => "N",    // Искать только в активных по дате документах
                        "SHOW_OTHERS" => "N",    // Показывать категорию "прочее"
                        "PAGE" => SITE_DIR . "catalog/",    // Страница выдачи результатов поиска (доступен макрос #SITE_DIR#)
                        "CATEGORY_0_TITLE" => GetMessage("SEARCH_GOODS"),    // Название категории
                        "CATEGORY_0" => array(    // Ограничение области поиска
                            0 => "iblock_catalog",
                        ),
                        "CATEGORY_0_iblock_catalog" => array(    // Искать в информационных блоках типа "iblock_catalog"
                            0 => "all",
                        ),
                        "CATEGORY_OTHERS_TITLE" => GetMessage("SEARCH_OTHER"),
                        "SHOW_INPUT" => "Y",    // Показывать форму ввода поискового запроса
                        "INPUT_ID" => "title-search-input",    // ID строки ввода поискового запроса
                        "CONTAINER_ID" => "search",    // ID контейнера, по ширине которого будут выводиться результаты
                        "PRICE_CODE" => array(    // Тип цены
                            0 => "BASE",
                        ),
                        "SHOW_PREVIEW" => "Y",    // Показать картинку
                        "PREVIEW_WIDTH" => "75",    // Ширина картинки
                        "PREVIEW_HEIGHT" => "75",    // Высота картинки
                        "CONVERT_CURRENCY" => "Y",    // Показывать цены в одной валюте
                    ),
                        false
                    ); ?></div>
                <div class="coll-3">
                    <ul class="coll-3__action--list">
                        <li class="coll-3__action--item">
                            <a href="" class="coll-3__action--link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16"
                                     fill="none">
                                    <path d="M1.58203 7.2617V14.3585M11.4728 3.65742V14.3585M6.52742 2.44289V14.3585M16.4182 1.26542V14.3585"
                                          stroke="#6B6B6B" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                                <span>Сравнение</span>
                            </a>
                        </li>
                        <li class="coll-3__action--item">
                            <a href="" class="coll-3__action--link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16"
                                     fill="none">
                                    <path d="M5.07479 1C2.9072 1 1.14941 2.73973 1.14941 4.88612C1.14941 6.61879 1.83636 10.731 8.59821 14.888C8.71948 14.9613 8.85848 15 9.00017 15C9.14186 15 9.28086 14.9613 9.40213 14.888C16.1648 10.731 16.8509 6.61879 16.8509 4.88612C16.8509 2.73973 15.0931 1 12.9255 1C10.758 1 9.00017 3.35523 9.00017 3.35523C9.00017 3.35523 7.24239 1 5.07479 1Z"
                                          stroke="#6B6B6B" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                                <span>Избранное</span>
                            </a>
                        </li>
                        <li class="coll-3__action--item">
                            <a href="" class="coll-3__action--link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17"
                                     fill="none">
                                    <path d="M12.7 7.55L11.8 15.65M16.3 7.55L12.7 1.25M1 7.55H19M2.35 7.55L3.79 14.21C3.87415 14.6227 4.10036 14.9928 4.42926 15.2559C4.75815 15.519 5.1689 15.6585 5.59 15.65H14.41C14.8311 15.6585 15.2418 15.519 15.5707 15.2559C15.8996 14.9928 16.1258 14.6227 16.21 14.21L17.74 7.55M3.7 7.55L7.3 1.25M7.3 7.55L8.2 15.65"
                                          stroke="#6B6B6B" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                                <span>Корзина</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!--endregion-->


        <!--region breadcrumb-->
        <? if ($curPage != SITE_DIR . "index.php"): ?>
            <div class="row mb-4 container">
                <div class="col" id="navigation">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:breadcrumb",
                        "universal",
                        array(
                            "START_FROM" => "0",
                            "PATH" => "",
                            "SITE_ID" => "-"
                        ),
                        false,
                        array('HIDE_ICONS' => 'Y')
                    ); ?>
                </div>
            </div>
            <h1 class="container" id="pagetitle"><? $APPLICATION->ShowTitle(false); ?></h1>
        <? endif ?>
        <!--endregion-->

    </header>

    <div class="workarea">
        <div class="container bx-content-section">
            <div class="row">
                <? $needSidebar = preg_match("~^" . SITE_DIR . "(catalog|personal\/cart|personal\/order\/make)/~", $curPage); ?>
                <div class="bx-content <?= ($needSidebar ? "col" : "col-md-12 col-sm-12") ?>">