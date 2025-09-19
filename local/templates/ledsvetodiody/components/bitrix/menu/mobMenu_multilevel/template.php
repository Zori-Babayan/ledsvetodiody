<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<? if (!empty($arResult)): ?>
    <div class="page-header">
        <div class="menu-wrapper">
            <div class="list-wrapper">
                <ul id="vertical-multilevel-menu" class="menu level-1">

                    <?
                    $previousLevel = 0;
                    foreach ($arResult

                    as $arItem): ?>

                    <? if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel): ?>
                        <?= str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"])); ?>
                    <? endif ?>

                    <? if ($arItem["IS_PARENT"]): ?>

                    <? if ($arItem["DEPTH_LEVEL"] == 1): ?>
                    <li><a href="<?= $arItem["LINK"] ?>"
                           class="<? if ($arItem["SELECTED"]): ?>root-item-selected<? else: ?>root-item<? endif ?> nested">
                            <?= $arItem["TEXT"] ?>
                            <svg fill="none" height="12" viewBox="0 0 9 16" width="10"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 15L6.41974 10.2577C7.78572 9.06249 7.78572 6.9375 6.41974 5.74227L0.999999 1"
                                      stroke="#1C1D1D" stroke-linecap="round" stroke-width="1.7"></path>
                            </svg>
                        </a>
                        <ul class="root-item sub-menu level-2">
                            <li><a class="sub-menu-title" href="<?= $arItem["LINK"] ?>"> <?= $arItem["TEXT"] ?> </a></li>
                            <? else: ?>
                            <li><a href="<?= $arItem["LINK"] ?>"
                                   class="parent<? if ($arItem["SELECTED"]): ?> item-selected<? endif ?> nested">
                                    <?= $arItem["TEXT"] ?>
                                    <svg fill="none" height="12" viewBox="0 0 9 16" width="10"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 15L6.41974 10.2577C7.78572 9.06249 7.78572 6.9375 6.41974 5.74227L0.999999 1"
                                              stroke="#1C1D1D" stroke-linecap="round" stroke-width="1.7"></path>
                                    </svg>
                                </a>
                                <ul class="level-3">
                                    <li><a class="sub-menu-title" href="<?= $arItem["LINK"] ?>"> <?= $arItem["TEXT"] ?> </a></li>

                                    <? endif ?>

                                    <? else: ?>

                                        <? if ($arItem["PERMISSION"] > "D"): ?>

                                            <? if ($arItem["DEPTH_LEVEL"] == 1): ?>
                                                <li><a href="<?= $arItem["LINK"] ?>"
                                                       class="<? if ($arItem["SELECTED"]): ?>root-item-selected<? else: ?>root-item<? endif ?>"><?= $arItem["TEXT"] ?></a>
                                                </li>
                                            <? else: ?>
                                                <li>
                                                    <a href="<?= $arItem["LINK"] ?>" <? if ($arItem["SELECTED"]): ?> class="item-selected"<? endif ?>><?= $arItem["TEXT"] ?></a>
                                                </li>
                                            <? endif ?>

                                        <? else: ?>

                                            <? if ($arItem["DEPTH_LEVEL"] == 1): ?>
                                                <li><a href=""
                                                       class="<? if ($arItem["SELECTED"]): ?>root-item-selected<? else: ?>root-item<? endif ?>"
                                                       title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><?= $arItem["TEXT"] ?></a>
                                                </li>
                                            <? else: ?>
                                                <li><a href="" class="denied"
                                                       title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><?= $arItem["TEXT"] ?></a>
                                                </li>
                                            <? endif ?>

                                        <? endif ?>

                                    <? endif ?>

                                    <? $previousLevel = $arItem["DEPTH_LEVEL"]; ?>

                                    <? endforeach ?>

                                    <? if ($previousLevel > 1)://close last item tags?>
                                        <?= str_repeat("</ul></li>", ($previousLevel - 1)); ?>
                                    <? endif ?>

                                </ul>
            </div>
            <div class="list-wrapper">
                <button type="button" class="back-one-level back-level-1">
                    <svg fill="none" height="18" viewBox="0 0 9 16" width="12" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1L2.58026 5.74227C1.21428 6.9375 1.21428 9.0625 2.58026 10.2577L8 15"
                              stroke="#1C1D1D" stroke-linecap="round" stroke-width="1.7"></path>
                    </svg>
                    <span>Назад</span>
                </button>
                <div class="sub-menu-wrapper"></div>
            </div>
            <div class="list-wrapper">
                <button type="button" class="back-one-level back-level-2">
                    <svg fill="none" height="18" viewBox="0 0 9 16" width="12" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1L2.58026 5.74227C1.21428 6.9375 1.21428 9.0625 2.58026 10.2577L8 15"
                              stroke="#1C1D1D" stroke-linecap="round" stroke-width="1.7"></path>
                    </svg>
                    <span>Назад</span>
                </button>
                <div class="sub-menu-wrapper"></div>
            </div>
        </div>
    </div>
<? endif ?>

<script>
    const pageHeader = document.querySelector(".page-header");
    const toggleMenu = document.querySelector(".burger-button__wrapper");
    const burgerButton = document.querySelector(".burger-button");
    const menuWrapper = pageHeader.querySelector(".menu-wrapper");
    const level1Links = pageHeader.querySelectorAll(".level-1 > li > a");
    const listWrapper2 = pageHeader.querySelector(".list-wrapper:nth-child(2)");
    const listWrapper3 = pageHeader.querySelector(".list-wrapper:nth-child(3)");
    const subMenuWrapper2 = listWrapper2.querySelector(".sub-menu-wrapper");
    const subMenuWrapper3 = listWrapper3.querySelector(".sub-menu-wrapper");
    const backOneLevelBtns = pageHeader.querySelectorAll(".back-one-level");
    const backOneLevelBtns1 = pageHeader.querySelectorAll(".back-level-1"); // У вас одна кнопка

    const isVisibleClass = "is-visible";
    const isActiveClass = "is-active";
    const forceTop = "force-top";

    toggleMenu.addEventListener("click", function () {
        menuWrapper.classList.toggle(isVisibleClass);
        if (!this.classList.contains(isVisibleClass)) {
            listWrapper2.classList.remove(isVisibleClass);
            listWrapper3.classList.remove(isVisibleClass);
            const menuLinks = menuWrapper.querySelectorAll("a");
            for (const menuLink of menuLinks) {
                menuLink.classList.remove(isActiveClass);
            }
        }
    });

    for (const level1Link of level1Links) {
        level1Link.addEventListener("click", function (e) {
            const siblingList = level1Link.nextElementSibling;
            if (siblingList) {
                e.preventDefault();
                this.classList.add(isActiveClass);
                const cloneSiblingList = siblingList.cloneNode(true);
                subMenuWrapper2.innerHTML = "";
                subMenuWrapper2.append(cloneSiblingList);
                listWrapper2.classList.add(isVisibleClass);

                burgerButton.classList.add(forceTop);
            }
        });
    }

    listWrapper2.addEventListener("click", function (e) {
        const target = e.target;
        if (target.tagName.toLowerCase() === "a" && target.nextElementSibling) {
            const siblingList = target.nextElementSibling;
            e.preventDefault();
            target.classList.add(isActiveClass);
            const cloneSiblingList = siblingList.cloneNode(true);
            subMenuWrapper3.innerHTML = "";
            subMenuWrapper3.append(cloneSiblingList);
            listWrapper3.classList.add(isVisibleClass);
        }
    });

    for (const backOneLevelBtn of backOneLevelBtns) {
        backOneLevelBtn.addEventListener("click", function () {
            const parent = this.closest(".list-wrapper");
            parent.classList.remove(isVisibleClass);

            parent.previousElementSibling
                .querySelector(".is-active")
                .classList.remove(isActiveClass);
        });
    }

    // Обработчик для кнопки "Назад" (у вас она одна)
    backOneLevelBtns1[0].addEventListener("click", function() {
        burgerButton.classList.remove(forceTop);
    });

</script>
