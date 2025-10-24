{**
* 2007-2016 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2016 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}

{if $czhomeslider.slides}
	<div class="flexslider" data-interval="{$czhomeslider.speed}" data-pause="{$czhomeslider.pause}">
		<div class="loadingdiv spinner"></div>
		<ul class="slides">
			{foreach from=$czhomeslider.slides item=slide name=sliderLoop}
				<li class="slide">
					<a href="{$slide.url}" title="{$slide.legend|escape:'html':'UTF-8'}">
						{if $smarty.foreach.sliderLoop.first}
							<img src="{$slide.image_url}" alt="{$slide.legend|escape:'html':'UTF-8'}" title="{$slide.title|escape:'html':'UTF-8'}" {if isset($slide.size)}{$slide.size}{/if} />
						{else}
							<img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 400'%3E%3C/svg%3E" data-lazy="{$slide.image_url}" alt="{$slide.legend|escape:'html':'UTF-8'}" title="{$slide.title|escape:'html':'UTF-8'}" {if isset($slide.size)}{$slide.size}{/if} loading="lazy" />
						{/if}
					</a>
				</li>
			{/foreach}
		</ul>
	</div>
{/if}

