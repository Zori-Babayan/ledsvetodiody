<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Контакты");
?>
    <div class="contact_page">
        <div class="contact_page-info">
            <div class="contact_page-info--top top info">
                <div class="top__left">
                    <div class="top__left-title title h6">
                        Офис и склад
                    </div>
                    <span class="icon icon--position">
				143006, Московская область, г. Одинцово, г.о. Одинцовский, ул. Союзная, д.7, Внуковский завод огнеупорных изделий </span>
                    <div class="top__left-title title h6">
                        режим работы
                    </div>
                    <span class="icon icon--openingHours">Пн-пт 09:00 - 19:00</span>
                </div>
                <div class="top__right">
                    <div class="top__right-title title h6">
                        контакты
                    </div>
                    <ul class="top__right-list">
                        <li class="top__right-item"><a class="top__right-link" href=""> <span class="icon icon--phone">+7 (495) 477-37-47</span>
                            </a></li>
                        <li class="top__right-item"><a class="top__right-link" href=""> <span class="icon icon--phone">+7 (977) 833-01-23</span>
                            </a></li>
                        <li class="top__right-item"><a class="top__right-link" href=""> <span class="icon icon--email">info@ledsvetodiody.ru</span>
                            </a></li>
                        <li class="top__right-item"><a aria-label="WhatsApp" href="https://wa.me/+79778330123"
                                                       title="WhatsApp" class="top__right-link"> <span
                                        class="icon icon--whatsApp">WhatsApp</span> </a></li>
                    </ul>
                </div>
            </div>
            <div class="contact_page-info--bottom bottom">
                <div class="bottom__title title h6">
                    реквизиты
                </div>
                <table class="contact_page-details" cellpadding="15" cellspacing="0"
                       style="border-collapse: collapse; width: 100%;">
                    <tbody>
                    <tr>
                        <td>
                            Полное наименование
                        </td>
                        <td>
                            Общество с ограниченной ответственностью «ВИКТОРИЯ»
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Сокращенное наименование
                        </td>
                        <td>
                            ООО «ВИКТОРИЯ»
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Юридический адрес
                        </td>
                        <td>
                            143006, МОСКОВСКАЯ ОБЛАСТЬ, Г. ОДИНЦОВО, Г.О. ОДИНЦОВСКИЙ, УЛ. СОЮЗНАЯ, Д. 7, ПОМЕЩ. 22
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Почтовый адрес
                        </td>
                        <td>
                            143081, МО, Одинцовский район, с. Юдино, ул. Красная, д. 20, кВ. 66 (для Козловой Ольги
                            Сергеевны)
                        </td>
                    </tr>
                    <tr>
                        <td>
                            ИНН
                        </td>
                        <td>
                            5032373318
                        </td>
                    </tr>
                    <tr>
                        <td>
                            КПП
                        </td>
                        <td>
                            503201001
                        </td>
                    </tr>
                    <tr>
                        <td>
                            ОГРН
                        </td>
                        <td>
                            1235000167588
                        </td>
                    </tr>
                    <tr>
                        <td>
                            ОКПО
                        </td>
                        <td>
                            94695586
                        </td>
                    </tr>
                    <tr>
                        <td>
                            ОКВЭД
                        </td>
                        <td>
                            46.47.2, 27.40, 33.14, 46.43, 46.49, 46.90, 47.19, 47.54, 47.59, 47.59.3, 47.78, 47.89,
                            47.91.1, 47.91.2, 47.91.3, 47.91.4, 47.99, 74.10, 82.99, 95.22.1
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Расчетный счет
                        </td>
                        <td>
                            40702810140000000006 в ПАО СБЕРБАНК
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Корреспондентский счет
                        </td>
                        <td>
                            30101810400000000225
                        </td>
                    </tr>
                    <tr>
                        <td>
                            БИК
                        </td>
                        <td>
                            044525225
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Генеральный директор
                        </td>
                        <td>
                            Козлова Ольга Сергеевна
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Главный бухгалтер
                        </td>
                        <td>
                            Козлова Ольга Сергеевна
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="contact_page-formContainer">
            <? $APPLICATION->IncludeComponent(
	"bitrix:form.result.new", 
	"callback_form_contact", 
	array(
		"AJAX_MODE" => "Y",
		"CACHE_TIME" => "3600",
		"CACHE_TYPE" => "A",
		"CHAIN_ITEM_LINK" => "",
		"CHAIN_ITEM_TEXT" => "",
		"EDIT_URL" => "",
		"IGNORE_CUSTOM_TEMPLATE" => "Y",
		"LIST_URL" => "",
		"SEF_MODE" => "N",
		"SUCCESS_URL" => "",
		"USE_EXTENDED_ERRORS" => "N",
		"WEB_FORM_ID" => "2",
		"COMPONENT_TEMPLATE" => "callback_form_contact",
		"VARIABLE_ALIASES" => array(
			"WEB_FORM_ID" => "WEB_FORM_ID",
			"RESULT_ID" => "RESULT_ID",
		)
	),
	false
); ?>
        </div>
    </div>

    <div class="contact_map">
        <div class="contact_map-bg"></div>
        <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A957cb3ff108104c785b5eaea30cba66603049aea196f7c45a106cbfce0c809e5&amp;source=constructor" width="100%" height="400" frameborder="0"></iframe>
    </div>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>