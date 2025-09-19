<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Избранные Товары");
?><?$APPLICATION->IncludeComponent(
	"bazarow:favorites.list", 
	".default", 
	array(
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"DATE_FORMAT" => "d.m.Y",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_TOP_PAGER" => "Y",
		"FAVORITES_COUNT" => "300",
		"FILTER_NAME" => "",
		"NAV_TEMPLATE" => "",
		"SET_TITLE" => "Y",
		"SORT_BY" => "DATE_INSERT",
		"SORT_ORDER" => "DESC",
		"COMPONENT_TEMPLATE" => ".default"
	),
	false
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>