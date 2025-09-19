<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
if (!empty($arResult["CATEGORIES"]) && $arResult['CATEGORIES_ITEMS_EXISTS']):?>
    <div class="search_title_close-btn"></div>

    <ul class="search_title_content">
        <? foreach ($arResult["CATEGORIES"] as $category_id => $arCategory): ?>

            <? foreach ($arCategory["ITEMS"] as $i => $arItem): ?>

                <? if ($category_id === "all"): ?>
                    <li class="title-search-all">
                        <a class="button" href="<? echo $arItem["URL"] ?>"><? echo $arItem["NAME"] ?></a>
                    </li>
                <? elseif (isset($arItem["ICON"])): ?>
                    <li class="title-search-item search-item">
                        <?
                        $grab = GetIBlockElement($arItem["ITEM_ID"]);
                        if ($grab && $grab["PREVIEW_PICTURE"] && ($image_prw = CFile::GetPath($grab["PREVIEW_PICTURE"]))) {
                            ?>
                        <a href="<? echo $arItem["URL"] ?>">
                            <img src="<?= $image_prw; ?>" width="75" height="60" alt="img" />
                        </a>
                            <?php
                        }
                        ?>

                        <a class="search-item--title" href="<? echo $arItem["URL"] ?>">
                            <? echo $arItem["NAME"] ?>
                        </a>

                        <?
                        // Цена через модуль каталога
                        if (CModule::IncludeModule("catalog")) {
                            // Получаем оптимальную цену (со скидками)
                            $priceInfo = CCatalogProduct::GetOptimalPrice(
                                $arItem["ITEM_ID"],
                                1, // количество
                                array(), // группы пользователя
                                'N' // пересчет скидок
                            );

                            if ($priceInfo && $priceInfo['PRICE']['PRICE'] > 0) {
                                $price = $priceInfo['PRICE']['PRICE'];
                                $currency = $priceInfo['PRICE']['CURRENCY'];
                                ?>
                                <div class="price"><?= CurrencyFormat($price, $currency); ?></div>
                                <?
                            }
                        }
                        ?>
                    </li>

                <? endif; ?>

            <? endforeach; ?>
        <? endforeach; ?>

    </ul>
    <div class="title-search-fader"></div>
<?endif;
?>