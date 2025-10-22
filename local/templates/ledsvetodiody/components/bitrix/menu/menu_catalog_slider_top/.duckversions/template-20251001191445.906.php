<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<div class="emotions-slider__slider swiper container">
    <div class="emotions-slider__wrapper swiper-wrapper">

        <? if (!empty($arResult)): ?>
            <?
            $currentUrl = $APPLICATION->GetCurPage(); // Получаем текущий URL
            $previousLevel = 0;
            foreach ($arResult as $arItem): ?>
                <? if ($arItem["DEPTH_LEVEL"] == 1): ?>
                    <div class="emotions-slider__slide swiper-slide">
                        <div class="emotions-slider__item emotions-slider-item<?= ($currentUrl == $arItem["LINK"]) ? ' active' : '' ?>">
                            <a href="<?= $arItem["LINK"] ?>"><?= $arItem["TEXT"] ?></a>
                        </div>
                    </div>
                    
<pre>
    <?print_r($arItem["LINK"])?>
</pre>
                <? endif ?>
            <? endforeach ?>
        <? endif ?>

    </div>
</div>

<pre>
    <?print_r($currentUrl)?>
</pre>
