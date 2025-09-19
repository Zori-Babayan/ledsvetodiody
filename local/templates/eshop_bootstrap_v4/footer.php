<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
</div><!--end .bx-content -->

<!-- region Sidebar -->
<? if (!$needSidebar): ?>
    <div class="sidebar col-md-3 col-sm-4">
        <? $APPLICATION->IncludeComponent(
            "bitrix:main.include",
            "",
            array(
                "AREA_FILE_SHOW" => "sect",
                "AREA_FILE_SUFFIX" => "sidebar",
                "AREA_FILE_RECURSIVE" => "Y",
                "EDIT_MODE" => "html",
            ),
            false,
            array('HIDE_ICONS' => 'Y')
        ); ?>
    </div>
<? endif ?>
<!--endregion -->

</div><!--end row-->
<? $APPLICATION->IncludeComponent(
    "bitrix:main.include",
    "",
    array(
        "AREA_FILE_SHOW" => "sect",
        "AREA_FILE_SUFFIX" => "bottom",
        "AREA_FILE_RECURSIVE" => "N",
        "EDIT_MODE" => "html",
    ),
    false,
    array('HIDE_ICONS' => 'Y')
); ?>
</div><!--end .container.bx-content-section-->
</div><!--end .workarea-->

<footer class="bx-footer">
    <div class="bx-footer-section">
        <div class="container">

            <? $APPLICATION->IncludeComponent(
                "bitrix:main.include",
                "",
                array(
                    "AREA_FILE_SHOW" => "file",
                    "PATH" => SITE_DIR . "include/sender.php",
                    "AREA_FILE_RECURSIVE" => "N",
                    "EDIT_MODE" => "html",
                ),
                false,
                array('HIDE_ICONS' => 'Y')
            ); ?>
            <? /*$APPLICATION->IncludeComponent(
					"bitrix:main.include",
					"",
					Array(
						"AREA_FILE_SHOW" => "file",
						"PATH" => SITE_DIR."include/socnet_footer.php",
						"AREA_FILE_RECURSIVE" => "N",
						"EDIT_MODE" => "html",
					),
					false,
					Array('HIDE_ICONS' => 'Y')
				);*/ ?>
        </div>
    </div>
    <div class="bx-footer-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-lg-3 order-lg-2 order-1 mb-4 mb-lg-0 mobile-accordion">
                    <div class="bx-block-inner mobile-accordion__toggle">
						<span class="bx-block-title text-light h5">
							<? $APPLICATION->IncludeComponent(
                                "bitrix:main.include",
                                "",
                                array(
                                    "AREA_FILE_SHOW" => "file",
                                    "PATH" => SITE_DIR . "include/bottom_menu-order1Title.php"
                                ),
                                false
                            ); ?>
						</span>
                        <i class="fas fa-chevron-down visible-mobile-s mobile-accordion__icon"></i>
                    </div>
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "bottom_menu",
                        array(
                            "ROOT_MENU_TYPE" => "bottom",
                            "MAX_LEVEL" => "1",
                            "MENU_CACHE_TYPE" => "A",
                            "CACHE_SELECTED_ITEMS" => "N",
                            "MENU_CACHE_TIME" => "36000000",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "MENU_CACHE_GET_VARS" => array(),
                        ),
                        false
                    ); ?>
                </div>
                <div class="col-sm-6 col-lg-3 order-lg-3 order-2 mb-4 mb-lg-0 mobile-accordion">
                    <div class="bx-block-inner mobile-accordion__toggle">
						<span class="bx-block-title text-light h5">
							<? $APPLICATION->IncludeComponent(
                                "bitrix:main.include",
                                "",
                                array(
                                    "AREA_FILE_SHOW" => "file",
                                    "PATH" => SITE_DIR . "include/catalog_title.php"
                                ),
                                false
                            ); ?>
						</span>
                        <i class="fas fa-chevron-down visible-mobile-s mobile-accordion__icon"></i>
                    </div>
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "bottom_menu",
                        array(
                            "ROOT_MENU_TYPE" => "left",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "36000000",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "MENU_CACHE_GET_VARS" => array(),
                            "CACHE_SELECTED_ITEMS" => "N",
                            "MAX_LEVEL" => "1",
                            "USE_EXT" => "Y",
                            "DELAY" => "N",
                            "ALLOW_MULTI_SELECT" => "N"
                        ),
                        false
                    ); ?>
                </div>
                <div class="col-sm-6 col-lg-3 order-lg-4 order-4">
                    <div class="bx-block-inner mobile-accordion__toggle">
                        <span class="bx-block-title text-light h5">
                            <? $APPLICATION->IncludeComponent(
                                "bitrix:main.include",
                                "",
                                array(
                                    "AREA_FILE_SHOW" => "file",
                                    "PATH" => SITE_DIR . "include/bottom_menu-order3Title.php"
                                ),
                                false
                            ); ?>
                        </span>
                    </div>
                    <ul class="footer__column-ul footer__column-ul--first list-unstyled">
                        <li class="footer__column-li footer__contacts-li">
                            <i class="footer__column-icon fa fa-fwfas fa-phone-alt"></i>
                            <a class="footer__column-a uni-href" href="tel:+74954773747">
                                +7 (495) 477-37-47
                            </a>
                        </li>
                        <li class="footer__column-li footer__contacts-li">
                            <i class="footer__column-icon fa fa-fwfas fa-phone-alt"></i>
                            <a class="footer__column-a uni-href" href="tel:+79778330123">
                                +7 (977) 833-01-23
                            </a>
                        </li>
                        <li class="footer__column-li footer__contacts-li">
                            <i class="footer__column-icon fa fa-envelope fa-fw"></i>
                            <a class="footer__column-a uni-href" href="mailto:info@ledsvetodiody.ru">
                                info@ledsvetodiody.ru
                            </a>
                        </li>
                    </ul>
                    <div class="footer__column-heading bx-block-title text-light h5">Наш адрес</div>
                    <ul class="footer__column-ul footer__contacts list-unstyled">
                        <li class="footer__column-li footer__contacts-li">
                            <i class="footer__column-icon fa fa-map-marker fa-fw"></i>
                            <a class="footer__column-a uni-href"
                               data-href="https://u3051486.isp.regruhosting.ru/index.php?route=information/contact">
                                143006, Московская область, г. Одинцово, г.о. Одинцовский, ул. Союзная, д.7, Внуковский
                                завод
                                огнеупорных изделий
                            </a>
                        </li>
                        <li class="footer__column-li footer__contacts-li">
                            <i class="footer__column-icon fa fa-clock fa-fw"></i>
                            Пн-пт 09:00 - 19:00
                        </li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-3 order-lg-1 order-3 mobile-accordion">
                    <div class="bx-block-inner mobile-accordion__toggle">
                        <span class="bx-block-title text-light h5">
                            <? $APPLICATION->IncludeComponent(
                                "bitrix:main.include",
                                "",
                                array(
                                    "AREA_FILE_SHOW" => "file",
                                    "PATH" => SITE_DIR . "include/bottom_menu-order4Title.php"
                                ),
                                false
                            ); ?>
                        </span>
                        <i class="fas fa-chevron-down visible-mobile-s mobile-accordion__icon"></i>
                    </div>
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "bottom_menu",
                        array(
                            "ROOT_MENU_TYPE" => "bottom",
                            "MAX_LEVEL" => "1",
                            "MENU_CACHE_TYPE" => "A",
                            "CACHE_SELECTED_ITEMS" => "N",
                            "MENU_CACHE_TIME" => "36000000",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "MENU_CACHE_GET_VARS" => array(),
                        ),
                        false
                    ); ?>

                    <!--<div class="mb-3">
							<a class="bx-footer-logo" href="<? /*=SITE_DIR*/ ?>">
								<? /* $APPLICATION->IncludeComponent(
									"bitrix:main.include",
									"",
									array(
										"AREA_FILE_SHOW" => "file",
										"PATH" => SITE_DIR."include/company_logo_mobile.php"
									),
								false
								);*/ ?>
							</a>
						</div>
						<div class="mb-3 d-flex align-items-center">
							<i class="fa fa-phone pr-3 text-white" style="font-size: 25px;"></i>
							<span class="text-white">
								<? /* $APPLICATION->IncludeComponent(
									"bitrix:main.include",
									"", array(
										"AREA_FILE_SHOW" => "file",
										"PATH" => SITE_DIR."include/telephone.php"
									),
									false
								);*/ ?>
							</span>
						</div>
						<div class="mb-3 text-white">
							<? /* $APPLICATION->IncludeComponent(
								"bitrix:main.include",
								"",
								array(
									"AREA_FILE_SHOW" => "file",
									"PATH" => SITE_DIR."include/schedule.php"
								),
								false
							);*/ ?>
						</div>
						<div class="mb-3 text-white">
							<? /* $APPLICATION->IncludeComponent(
								"bitrix:main.include",
								"",
								array(
									"AREA_FILE_SHOW" => "file",
									"PATH" => SITE_DIR."include/personal.php"
								),
								false
							);*/ ?>
						</div>-->
                </div>
            </div>
        </div>
    </div>
    <div class="bx-footer-section py-2">
        <div class="container bx-footer-section--bottom">
            <div class="row">
               <!-- <div class="col-sm-6 bx-up">
                    <a href="javascript:void(0)" data-role="eshopUpButton" class="text-white"><i
                                class="fa fa-caret-up"></i> <?/*= GetMessage("FOOTER_UP_BUTTON") */?></a>
                </div>-->
                <div class="<!--col-sm-6--> text-center pt-1">
                    <? $APPLICATION->IncludeComponent("bitrix:main.include", "", array(
                        "AREA_FILE_SHOW" => "file",
                        "PATH" => SITE_DIR . "include/copyright.php"
                    ), false); ?>
                </div>
            </div>
        </div>
    </div>
</footer>
<div class="col d-sm-none">
    <? $APPLICATION->IncludeComponent("bitrix:sale.basket.basket.line", "bootstrap_v4", array(
        "PATH_TO_BASKET" => SITE_DIR . "personal/cart/",
        "PATH_TO_PERSONAL" => SITE_DIR . "personal/",
        "SHOW_PERSONAL_LINK" => "N",
        "SHOW_NUM_PRODUCTS" => "Y",
        "SHOW_TOTAL_PRICE" => "Y",
        "SHOW_PRODUCTS" => "N",
        "POSITION_FIXED" => "Y",
        "POSITION_HORIZONTAL" => "center",
        "POSITION_VERTICAL" => "bottom",
        "SHOW_AUTHOR" => "Y",
        "PATH_TO_REGISTER" => SITE_DIR . "login/",
        "PATH_TO_PROFILE" => SITE_DIR . "personal/"
    ),
        false,
        array()
    ); ?>
</div>
</div> <!-- //bx-wrapper -->


<script>

    $(document).ready(function () {
        $(document).on('click', '.mobile-accordion__toggle', function () {
            const $content = $(this).closest('.mobile-accordion').find('.mobile-accordion__content');
            const $icon = $(this).find('.mobile-accordion__icon');

            // Закрываем другие открытые меню
            $('.mobile-accordion__content').not($content).removeClass('mobile-accordion__content--active');
            $('.mobile-accordion__icon').not($icon).removeClass('mobile-accordion__icon--active');

            // Переключаем текущее
            $content.toggleClass('mobile-accordion__content--active');
            $icon.toggleClass('mobile-accordion__icon--active');
        });
    });


    BX.ready(function () {
        var upButton = document.querySelector('[data-role="eshopUpButton"]');
        BX.bind(upButton, "click", function () {
            var windowScroll = BX.GetWindowScrollPos();
            (new BX.easing({
                duration: 500,
                start: {scroll: windowScroll.scrollTop},
                finish: {scroll: 0},
                transition: BX.easing.makeEaseOut(BX.easing.transitions.quart),
                step: function (state) {
                    window.scrollTo(0, state.scroll);
                },
                complete: function () {
                }
            })).animate();
        })
    });
</script>
</body>
</html>