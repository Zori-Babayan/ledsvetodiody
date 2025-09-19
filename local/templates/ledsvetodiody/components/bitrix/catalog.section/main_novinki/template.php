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
?>
<div class="novelties-slider__slider swiper container">
    <div class="novelties-slider__wrapper swiper-wrapper">

        <? /*if (count($arResult["ITEMS"]) > 0):
            foreach ($arResult["ITEMS"][0]["DISPLAY_PROPERTIES"] as $arProperty):*/ ?><!--
                <td><? /*= $arProperty["NAME"] */ ?></td>
            <? /*endforeach;
        endif; */ ?>
        <? /* foreach ($arResult["PRICES"] as $code => $arPrice): */ ?>
            <td><? /*= $arPrice["TITLE"] */ ?></td>
        <? /* endforeach */ ?>
        <? /* if (count($arResult["PRICES"]) > 0): */ ?>
            <td>&nbsp;</td>
        --><? /* endif */ ?>

        <? foreach ($arResult["ITEMS"] as $arElement): ?>
            <?
            $this->AddEditAction($arElement['ID'], $arElement['EDIT_LINK'], CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arElement['ID'], $arElement['DELETE_LINK'], CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BCS_ELEMENT_DELETE_CONFIRM')));
            ?>
            <div id="<?= $this->GetEditAreaId($arElement['ID']); ?>" class="novelties-slider__slide swiper-slide">

                <div class="novelties-card">
                    <div class="novelties-card__preview">
                        <div class="side-icons">
                            <div class="side-icons__wrapper">
                                <div class="item-action item-action__favorite">
                                        <button data-id="<?= $arElement['ID'] ?>" class="item-action__button bazarow_add_favor">
                                            <svg fill="none" height="27" viewBox="0 0 25 26" width="26"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11.645 21.4107L11.6384 21.4071L11.6158 21.3949C11.5965 21.3844 11.5689 21.3693 11.5336 21.3496C11.4629 21.3101 11.3612 21.2524 11.233 21.1769C10.9765 21.0261 10.6132 20.8039 10.1785 20.515C9.31074 19.9381 8.15122 19.0901 6.9886 18.0063C4.68781 15.8615 2.25 12.6751 2.25 8.75C2.25 5.82194 4.7136 3.5 7.6875 3.5C9.43638 3.5 11.0023 4.29909 12 5.5516C12.9977 4.29909 14.5636 3.5 16.3125 3.5C19.2864 3.5 21.75 5.82194 21.75 8.75C21.75 12.6751 19.3122 15.8615 17.0114 18.0063C15.8488 19.0901 14.6893 19.9381 13.8215 20.515C13.3868 20.8039 13.0235 21.0261 12.767 21.1769C12.6388 21.2524 12.5371 21.3101 12.4664 21.3496C12.4311 21.3693 12.4035 21.3844 12.3842 21.3949L12.3616 21.4071L12.355 21.4107L12.3523 21.4121C12.1323 21.5289 11.8677 21.5289 11.6477 21.4121L11.645 21.4107Z"
                                                      stroke="#666666" stroke-linejoin="round"
                                                      stroke-width="1.5"></path>
                                            </svg>
                                        </button>

                                </div>
                            </div>
                        </div>
                        <img
                                alt=""
                                class="novelties-card__image"
                                height="190"
                                loading="lazy"
                                src="<?= $arElement['PREVIEW_PICTURE']['SAFE_SRC'] ?>"
                                width="270"
                        >
                    </div>
                    <div class="novelties-card__body">
                        <!--<div class="novelties-card__subtitle">13 моделей</div>-->
                        <div class="novelties-card__title h5"><a
                                    href="<?= $arElement["DETAIL_PAGE_URL"] ?>"><?= $arElement["NAME"] ?></a></div>
                        <div class="novelties-card__description">
                            <?= $arElement['PREVIEW_TEXT'] ?>
                        </div>
                    </div>
                </div>

            </div>
        <? endforeach; ?>

    </div>
</div>