<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
\Bitrix\Main\UI\Extension::load('ui.bootstrap4');

$INPUT_ID = trim($arParams["~INPUT_ID"]);
if($INPUT_ID == '')
	$INPUT_ID = "title-search-input";
$INPUT_ID = CUtil::JSEscape($INPUT_ID);

$CONTAINER_ID = trim($arParams["~CONTAINER_ID"]);
if($CONTAINER_ID == '')
	$CONTAINER_ID = "title-search";
$CONTAINER_ID = CUtil::JSEscape($CONTAINER_ID);

$themeClass = isset($arParams['TEMPLATE_THEME']) ? ' bx-'.$arParams['TEMPLATE_THEME'] : '';

if($arParams["SHOW_INPUT"] !== "N"):?>
<div id="<?echo $CONTAINER_ID?>" class="bx-searchtitle <?=$themeClass;?>">
	<form action="<?echo $arResult["FORM_ACTION"]?>">
		<div class="input-group">
			<input id="<?echo $INPUT_ID?>" type="text" name="q" value="<?=htmlspecialcharsbx($_REQUEST["q"] ?? '')?>" autocomplete="off" class="form-control"/>
			<div class="input-group-append">
				<button class="btn search-title-button" type="submit" name="s">&nbsp;</button>
			</div>
		</div>
	</form>
</div>
<?endif?>
<script>
	BX.ready(function(){
		new JCTitleSearch({
			'AJAX_PAGE' : '<?echo CUtil::JSEscape(POST_FORM_ACTION_URI)?>',
			'CONTAINER_ID': '<?echo $CONTAINER_ID?>',
			'INPUT_ID': '<?echo $INPUT_ID?>',
			'MIN_QUERY_LEN': 2
		});
	});

    const input = document.getElementById('<?echo $INPUT_ID?>');
    const phrases = [
        "Лампа светодиодная",
        "Светильник Destiforma",
        "Навесное освещение"
    ];
    let currentPhrase = 0;
    let charIndex = 0;
    let isDeleting = false;
    let typingSpeed = 100; // Скорость печати (мс)

    function typeWriter() {
        const currentText = phrases[currentPhrase];

        // Печатаем текст
        if (!isDeleting && charIndex < currentText.length) {
            input.placeholder = currentText.substring(0, charIndex + 1);
            charIndex++;
            typingSpeed = 100; // Обычная скорость печати
        }
        // Стираем текст
        else if (isDeleting && charIndex >= 0) {
            input.placeholder = currentText.substring(0, charIndex);
            charIndex--;
            typingSpeed = 50; // Ускоряем стирание
        }
        // Переключаемся на следующий текст
        else if (isDeleting && charIndex < 0) {
            isDeleting = false;
            currentPhrase = (currentPhrase + 1) % phrases.length; // Зацикливаем массив
            typingSpeed = 500; // Пауза перед новой фразой
        }
        // Начинаем стирание после печати
        else if (charIndex === currentText.length) {
            isDeleting = true;
            typingSpeed = 1500; // Пауза перед стиранием
        }

        setTimeout(typeWriter, typingSpeed);
    }

    // Запускаем анимацию
    typeWriter();
</script>

