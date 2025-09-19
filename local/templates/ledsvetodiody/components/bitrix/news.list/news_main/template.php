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
<div class="news-slider__slider swiper container">
    <div class="news-slider__wrapper swiper-wrapper">
        <? foreach ($arResult["ITEMS"] as $arItem): ?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>
            <div class="news-slider__slide swiper-slide" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="<?= $arItem["PREVIEW_PICTURE"]["SRC"] ?>"  alt=""
                             class="news-card__image" title="<?= $arItem["PREVIEW_PICTURE"]["TITLE"] ?>" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            <?= $arItem["NAME"] ?>
                        </div>
                        <div class="news-card__description">
                            <?= $arItem["PREVIEW_TEXT"] ?>
                        </div>
                        <time class="news-card__date"
                              datetime="2022-08-06"><? echo $arItem["DISPLAY_ACTIVE_FROM"] ?></time>
                    </div>
                    <a class="news-card__link" href="<?=$arItem["DETAIL_PAGE_URL"]?>"></a>
                </div>
                <? /* if ($arParams["DISPLAY_PICTURE"] != "N" && is_array($arItem["PREVIEW_PICTURE"])): */ ?><!--
                    <? /* if (!$arParams["HIDE_LINK_WHEN_NO_DETAIL"] || ($arItem["DETAIL_TEXT"] && $arResult["USER_HAVE_ACCESS"])): */ ?>
                        <a href="<? /*= $arItem["DETAIL_PAGE_URL"] */ ?>"><img
                                    class="preview_picture"
                                    border="0"
                                    src="<? /*= $arItem["PREVIEW_PICTURE"]["SRC"] */ ?>"
                                    width="<? /*= $arItem["PREVIEW_PICTURE"]["WIDTH"] */ ?>"
                                    height="<? /*= $arItem["PREVIEW_PICTURE"]["HEIGHT"] */ ?>"
                                    alt="<? /*= $arItem["PREVIEW_PICTURE"]["ALT"] */ ?>"
                                    title="<? /*= $arItem["PREVIEW_PICTURE"]["TITLE"] */ ?>"
                                    style="float:left"
                            /></a>
                    <? /* else: */ ?>
                        <img
                                class="preview_picture"
                                border="0"
                                src="<? /*= $arItem["PREVIEW_PICTURE"]["SRC"] */ ?>"
                                width="<? /*= $arItem["PREVIEW_PICTURE"]["WIDTH"] */ ?>"
                                height="<? /*= $arItem["PREVIEW_PICTURE"]["HEIGHT"] */ ?>"
                                alt="<? /*= $arItem["PREVIEW_PICTURE"]["ALT"] */ ?>"
                                title="<? /*= $arItem["PREVIEW_PICTURE"]["TITLE"] */ ?>"
                                style="float:left"
                        />
                    <? /* endif; */ ?>
                <? /* endif */ ?>
                <? /* if ($arParams["DISPLAY_DATE"] != "N" && $arItem["DISPLAY_ACTIVE_FROM"]): */ ?>
                    <span class="news-date-time"><? /* echo $arItem["DISPLAY_ACTIVE_FROM"] */ ?></span>
                <? /* endif */ ?>
                <? /* if ($arParams["DISPLAY_NAME"] != "N" && $arItem["NAME"]): */ ?>
                    <? /* if (!$arParams["HIDE_LINK_WHEN_NO_DETAIL"] || ($arItem["DETAIL_TEXT"] && $arResult["USER_HAVE_ACCESS"])): */ ?>
                        <a href="<? /* echo $arItem["DETAIL_PAGE_URL"] */ ?>"><b><? /* echo $arItem["NAME"] */ ?></b></a><br/>
                    <? /* else: */ ?>
                        <b><? /* echo $arItem["NAME"] */ ?></b><br/>
                    <? /* endif; */ ?>
                <? /* endif; */ ?>
                <? /* if ($arParams["DISPLAY_PREVIEW_TEXT"] != "N" && $arItem["PREVIEW_TEXT"]): */ ?>
                    <? /* echo $arItem["PREVIEW_TEXT"]; */ ?>
                <? /* endif; */ ?>
                <? /* if ($arParams["DISPLAY_PICTURE"] != "N" && is_array($arItem["PREVIEW_PICTURE"])): */ ?>
                    <div style="clear:both"></div>
                <? /* endif */ ?>
                <? /* foreach ($arItem["FIELDS"] as $code => $value): */ ?>
                    <small>
                        <? /*= GetMessage("IBLOCK_FIELD_" . $code) */ ?>:&nbsp;<? /*= $value; */ ?>
                    </small><br/>
                <? /* endforeach; */ ?>
                <? /* foreach ($arItem["DISPLAY_PROPERTIES"] as $pid => $arProperty): */ ?>
                    <small>
                        <? /*= $arProperty["NAME"] */ ?>:&nbsp;
                        <? /* if (is_array($arProperty["DISPLAY_VALUE"])): */ ?>
                            <? /*= implode("&nbsp;/&nbsp;", $arProperty["DISPLAY_VALUE"]); */ ?>
                        <? /* else: */ ?>
                            <? /*= $arProperty["DISPLAY_VALUE"]; */ ?>
                        <? /* endif */ ?>
                    </small><br/>
                --><? /* endforeach; */ ?>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="/local/templates/ledsvetodiody/images/novelties/1.jpg" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="/local/templates/ledsvetodiody/images/novelties/1.jpg" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="/local/templates/ledsvetodiody/images/novelties/1.jpg" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="/local/templates/ledsvetodiody/images/novelties/1.jpg" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="/local/templates/ledsvetodiody/images/novelties/1.jpg" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="/local/templates/ledsvetodiody/images/novelties/1.jpg" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="/local/templates/ledsvetodiody/images/novelties/1.jpg" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
            <div class="news-slider__slide swiper-slide">
                <div class="news-card">
                    <div class="news-card__preview">
                        <img width="270" src="/local/templates/ledsvetodiody/images/novelties/1.jpg" height="190" alt="" class="news-card__image" loading="lazy">
                    </div>
                    <div class="news-card__body">
                        <div class="news-card__title h5">
                            kroon FLASH LED ex AWLL
                        </div>
                        <div class="news-card__description">
                            Эта оригинальная люстра поражает своей формой и сложностью изготовления и...
                        </div>
                        <time class="news-card__date" datetime="2022-08-06">06.08.2022</time>
                    </div>
                    <a class="news-card__link" href=""></a>
                </div>
            </div>
        <? endforeach; ?>

    </div>
</div>
