<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$this->IncludeLangFile('template.php');

$cartId = $arParams['cartId'];

require(realpath(__DIR__) . '/top_template.php');

if ($arParams["SHOW_PRODUCTS"] == "Y" && ($arResult['NUM_PRODUCTS'] > 0 || !empty($arResult['CATEGORIES']['DELAY']))) {
    ?>
    <div data-role="basket-item-list" class="header_body--small-cart-list hidden-tablet">
        <div id="<?= $cartId ?>products">
            <? foreach ($arResult["CATEGORIES"] as $category => $items):
                if (empty($items))
                    continue;
                ?>
                <? foreach ($items as $v): ?>
                <div class="bx-basket-item-list-item line-item">
                    <a class="line-item__link" href="<?= $v["DETAIL_PAGE_URL"] ?>">
                        <span class="line-item__image" style="background-image: url(<?= $v["PICTURE_SRC"] ?>);"></span>
                        <span class="line-item__title">
                        <?= $v["NAME"] ?>  <?= $v["QUANTITY"] ?> <?= $v["MEASURE_NAME"] ?>
                             <span class="line-item__price">
                            <? if ($v["FULL_PRICE"] != $v["PRICE_FMT"]): ?>
                                <del> <?= $v["FULL_PRICE"] ?> </del>
                            <? endif ?>
                                 <?= $v["PRICE_FMT"] ?>
                        </span>
                        </span>
                        <span class="line-item__summ">
                        <?= $v["SUM"] ?>
                        </span>
                    </a>

                    <button class="bx-basket-item-list-item-remove"
                            onclick="<?= $cartId ?>.removeItemFromCart(<?= $v['ID'] ?>)">X
                    </button>
                </div>
            <? endforeach ?>
            <? endforeach ?>
        </div>
        <div class="header_cart_list_footer">
            <span>Итого: <?=$arResult['TOTAL_PRICE']?></span>
            <a href="/personal/order_make/"><?= GetMessage("TSB1_2ORDER") ?></a>
        </div>
    </div>

    <script>
        BX.ready(function () {
            <?=$cartId?>.fixCart();
        });
    </script>
    <?
}