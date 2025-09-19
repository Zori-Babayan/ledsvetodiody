<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}

/**
 * @var CBitrixComponentTemplate $this
 * @var CBitrixMenuComponent $component
 * @var array $arParams
 * @var array $arResult
 */

if (!empty($arResult))
{
	?>
	<ul class="footer__menu-list">
		<?php
		foreach ($arResult as $item)
		{
			if ($arParams['MAX_LEVEL'] === 1 && $item['DEPTH_LEVEL'] > 1)
			{
				continue;
			}

			?>
			<li class="footer__menu-item<?=($item['SELECTED'] ? ' selected' : '')?>">
				<a href="<?=$item['LINK']?>" class="footer__menu-link"><?=$item['TEXT']?></a>
			</li>
			<?php
		}
		?>
	</ul>
	<?php
}