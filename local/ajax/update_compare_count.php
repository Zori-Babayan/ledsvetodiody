<?
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

header('Content-Type: application/json; charset=utf-8');

function getCompareItemsCount() {
    $count = 0;
    $sessionKey = 'CATALOG_COMPARE_LIST';

    if (isset($_SESSION[$sessionKey]) && is_array($_SESSION[$sessionKey])) {
        foreach ($_SESSION[$sessionKey] as $iblockId => $iblockData) {
            if (isset($iblockData['ITEMS']) && is_array($iblockData['ITEMS'])) {
                $count += count($iblockData['ITEMS']);
            }
            elseif (is_array($iblockData)) {
                foreach ($iblockData as $key => $value) {
                    if (is_numeric($key) && $key > 0 && is_array($value)) {
                        $count++;
                    }
                }
            }
        }
    }

    return $count;
}

$compareCount = getCompareItemsCount();

echo json_encode(array(
    'success' => true,
    'count' => $compareCount
));

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_after.php');
?>