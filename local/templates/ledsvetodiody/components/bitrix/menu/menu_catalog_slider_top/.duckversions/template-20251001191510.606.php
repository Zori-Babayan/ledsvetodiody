<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<div class="emotions-slider__slider swiper container">
    <div class="emotions-slider__wrapper swiper-wrapper">

        <? if (!empty($arResult)): ?>
            <?
            $currentUrl = $APPLICATION->GetCurPage(); // Получаем текущий URL

            $urlParts = explode('/', $currentUrl);
            // Получаем первые два сегмента после пустого элемента
            $basePath = '/' . $urlParts[1] . '/' . $urlParts[2] . '/';

            $previousLevel = 0;
            foreach ($arResult as $arItem): ?>
                <? if ($arItem["DEPTH_LEVEL"] == 1): ?>
                    <div class="emotions-slider__slide swiper-slide">
                        <div class="emotions-slider__item emotions-slider-item<?= ($basePath == $arItem["LINK"]) ? ' active' : '' ?>">
                            <a href="<?= $arItem["LINK"] ?>"><?= $arItem["TEXT"] ?></a>
                        </div>
                    </div>

                    <pre>
    <? print_r($arItem["LINK"]) ?>
</pre>
                <? endif ?>
            <? endforeach ?>
        <? endif ?>

    </div>
</div>

<pre>
    <? print_r($currentUrl) ?><!-- /catalog/promyshlennye/svetilniki_aysber/aysber_75w/ -->
</pre>