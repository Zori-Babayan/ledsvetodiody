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


// Сортируем разделы по ID по возрастанию
usort($arResult['SECTIONS'], function ($a, $b) {
    return $a['ID'] - $b['ID'];
});
?>
<div class="section-catalog__list">
    <? foreach ($arResult['SECTIONS'] as $arSection) {
        /* echo '<pre>';
        print_r($arSection['ID']);
        echo '</pre>';  */?>
        <div class="section-catalog__item">
            <a class="section-catalog__link" href="<?= $arSection['SECTION_PAGE_URL'] ?>">
                <?php if (!empty($arSection['PICTURE']['SRC'])): ?>
                    <img width="50" src="<?= $arSection['PICTURE']['SRC'] ?>"
                        alt="<?= $arSection['PICTURE']['ALT'] ?>">
                <?php endif; ?>
                <span> <?= $arSection['NAME'] ?> </span>
            </a>
        </div>

    <? } ?>
</div>
<?
