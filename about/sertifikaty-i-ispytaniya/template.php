<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("template");
?>

<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="license-list-inner license-list-inner--view-block">
  <div class="license-list-inner__section">
    <div class="license-list-inner__section-content">
      
      <div class="license-list-inner__section-title font_24 font_weight--500">
        Сертификаты
      </div>

      <div class="license-list-inner__section-description">
        Сертификат соответствия — документ, подтверждающий соответствие продукции требованиям качества и безопасности, установленными для нее действующими стандартами и правилами.
      </div>

    </div>

    <div class="license-list-inner__list grid-list grid-list--items-4">

      <?foreach($arResult["ITEMS"] as $arItem):?>
        <div class="license-list-inner__wrapper grid-list__item">
          <div class="license-list-inner__item height-100 outer-rounded-x shadow-hovered shadow-no-border-hovered">
            
            <div class="license-list-inner__image-wrapper">
              <a class="license-list-inner__image fancy" 
                 href="<?=$arItem["DETAIL_PICTURE"]["SRC"]?>" 
                 data-caption="<?=htmlspecialcharsbx($arItem["NAME"])?>">
                <img src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>" 
                     alt="<?=htmlspecialcharsbx($arItem["NAME"])?>" 
                     loading="lazy" />
              </a>
            </div>

            <div class="license-list-inner__content-wrapper license-list-inner__content--with-icon">
              <div class="license-list-inner__top">
                
                <div class="license-list-inner__name font_weight--500">
                  <?=$arItem["NAME"]?>
                </div>

                <?if(!empty($arItem["DETAIL_PICTURE"]["FILE_SIZE"])):?>
                  <div class="license-list-inner__label font_13 font_short">
                    <?=CFile::FormatSize($arItem["DETAIL_PICTURE"]["FILE_SIZE"]);?>
                  </div>
                <?endif;?>

              </div>
            </div>

          </div>
        </div>
      <?endforeach;?>

    </div>
  </div>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>