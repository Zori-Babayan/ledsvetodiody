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
$this->setFrameMode(true); ?>
<?
$INPUT_ID = trim($arParams["~INPUT_ID"]);
if ($INPUT_ID == '')
    $INPUT_ID = "title-search-input";
$INPUT_ID = CUtil::JSEscape($INPUT_ID);

$CONTAINER_ID = trim($arParams["~CONTAINER_ID"]);
if ($CONTAINER_ID == '')
    $CONTAINER_ID = "title-search";
$CONTAINER_ID = CUtil::JSEscape($CONTAINER_ID);

if ($arParams["SHOW_INPUT"] !== "N"):?>
    <div id="<? echo $CONTAINER_ID ?>">
        <form action="<? echo $arResult["FORM_ACTION"] ?>">
            <input id="<? echo $INPUT_ID ?>" type="text" name="q" value="" size="40" maxlength="50" autocomplete="off"
                   placeholder="поиск" class="search__input"/>&nbsp;
            <input name="s" id="action_search" class="visually-hidden" type="submit" value="<?= GetMessage("CT_BST_SEARCH_BUTTON"); ?>"/>
            <label for="action_search">
                <button class="search__button" type="submit">
                    <svg fill="none" height="22" viewBox="0 0 24 22" width="24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M21.7099 18.3612L17.9999 15.0492C19.44 13.4331 20.1374 11.3819 19.9487 9.31733C19.76 7.25273 18.6996 5.33166 16.9854 3.94914C15.2713 2.56661 13.0337 1.82772 10.7328 1.88438C8.43194 1.94105 6.24263 2.78896 4.61505 4.25379C2.98747 5.71861 2.04534 7.68899 1.98237 9.75979C1.91941 11.8306 2.74041 13.8444 4.27655 15.3871C5.81269 16.9299 7.94721 17.8843 10.2412 18.0541C12.5352 18.2239 14.8143 17.5962 16.6099 16.3002L20.2899 19.6122C20.3829 19.6965 20.4935 19.7635 20.6153 19.8092C20.7372 19.8549 20.8679 19.8784 20.9999 19.8784C21.1319 19.8784 21.2626 19.8549 21.3845 19.8092C21.5063 19.7635 21.6169 19.6965 21.7099 19.6122C21.8901 19.4443 21.9909 19.2201 21.9909 18.9867C21.9909 18.7533 21.8901 18.529 21.7099 18.3612V18.3612ZM10.9999 16.3002C9.61544 16.3002 8.26206 15.9307 7.11091 15.2384C5.95977 14.5462 5.06256 13.5622 4.53275 12.4111C4.00293 11.2599 3.86431 9.99317 4.13441 8.77109C4.4045 7.54901 5.07119 6.42646 6.05016 5.54539C7.02912 4.66432 8.27641 4.0643 9.63427 3.82121C10.9921 3.57812 12.3996 3.70289 13.6787 4.17972C14.9578 4.65655 16.051 5.46404 16.8202 6.50007C17.5894 7.5361 17.9999 8.75414 17.9999 10.0002C17.9999 11.671 17.2624 13.2735 15.9497 14.4549C14.6369 15.6364 12.8564 16.3002 10.9999 16.3002V16.3002Z"
                              fill="#6C6C6C"/>
                    </svg>
                </button>
            </label>
        </form>
    </div>

    <script>
        BX.ready(function () {
            new JCTitleSearch({
                'AJAX_PAGE': '<?echo CUtil::JSEscape(POST_FORM_ACTION_URI)?>',
                'CONTAINER_ID': '<?echo $CONTAINER_ID?>',
                'INPUT_ID': '<?echo $INPUT_ID?>',
                'MIN_QUERY_LEN': 2
            });
        });
    </script>
<? endif ?>
