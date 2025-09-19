<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
$totalElements = 0; // Инициализируем переменную для суммы

foreach ($arResult['SECTIONS'] as $arSection) {
    if ($arParams["COUNT_ELEMENTS"]) {
        // Добавляем количество элементов текущего раздела к общей сумме
        $totalElements += $arSection['ELEMENT_CNT'];
    }
}

// Выводим общую сумму элементов
echo ' '. $totalElements .' <span> товаров </span>';