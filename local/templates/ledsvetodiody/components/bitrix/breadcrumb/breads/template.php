<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/**
 * @global CMain $APPLICATION
 */

global $APPLICATION;

//delayed function must return a string
if(empty($arResult))
    return "";

$strReturn = '';

//we can't use $APPLICATION->SetAdditionalCSS() here because we are inside the buffered function GetNavChain()
$css = $APPLICATION->GetCSSArray();

$strReturn .= '<div class="bx-breadcrumb container" itemscope itemtype="http://schema.org/BreadcrumbList">';

$itemSize = count($arResult);
for($index = 0; $index < $itemSize; $index++)
{
    // Преобразуем текст: первая буква — заглавная, остальные — строчные
    $title = htmlspecialcharsex($arResult[$index]["TITLE"]);
    $title = mb_strtolower($title, 'UTF-8'); // Сначала приводим весь текст к нижнему регистру
    $title = mb_strtoupper(mb_substr($title, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($title, 1, null, 'UTF-8'); // Первую букву делаем заглавной

    $arrow = ($index > 0 ? '<i>&gt;</i>' : '');

    if($arResult[$index]["LINK"] <> "" && $index != $itemSize-1)
    {
        $strReturn .= '
            <div class="bx-breadcrumb-item" id="bx_breadcrumb_'.$index.'" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                '.$arrow.'
                <a href="'.$arResult[$index]["LINK"].'" title="'.$title.'" itemprop="item">
                    <span itemprop="name">'.$title.'</span>
                </a>
                <meta itemprop="position" content="'.($index + 1).'" />
            </div>';
    }
    else
    {
        $strReturn .= '
            <div class="bx-breadcrumb-item">
                '.$arrow.'
                <span>'.$title.'</span>
            </div>';
    }
}

$strReturn .= '<div style="clear:both"></div></div>';

return $strReturn;