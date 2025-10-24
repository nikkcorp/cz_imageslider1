<?php
/**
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
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2016 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registred Trademark & Property of PrestaShop SA
*/

include_once('../../config/config.inc.php');
include_once('../../init.php');
include_once('cz_imageslider.php');

$home_slider = new Cz_ImageSlider();
$slides = array();

if (!Tools::isSubmit('secure_key') || Tools::getValue('secure_key') != $home_slider->secure_key || !Tools::getValue('action'))
	die(1);

if (Tools::getValue('action') == 'updateSlidesPosition' && Tools::getValue('slides'))
{
	$slides = Tools::getValue('slides');

	// Security: Validate that slides is an array and not too large (max 100 slides)
	if (!is_array($slides) || count($slides) == 0 || count($slides) > 100) {
		die(json_encode(array('error' => 'Invalid slides data')));
	}

	// Optimize: Use single query with CASE statement instead of multiple queries
	// Security: All values are cast to (int) to prevent SQL injection
	$sql = 'UPDATE `'._DB_PREFIX_.'czhomeslider_slides` SET `position` = CASE `id_czhomeslider_slides` ';
	$ids = array();

	foreach ($slides as $position => $id_slide) {
		$id_slide = (int)$id_slide;
		$position = (int)$position;

		// Additional validation: only positive integers
		if ($id_slide <= 0 || $position < 0) {
			continue;
		}

		$sql .= 'WHEN '.$id_slide.' THEN '.$position.' ';
		$ids[] = $id_slide;
	}

	if (count($ids) > 0) {
		$sql .= 'END WHERE `id_czhomeslider_slides` IN ('.implode(',', $ids).')';
		$res = Db::getInstance()->execute($sql);
	}

	$home_slider->clearCache();
	die(json_encode(array('success' => true)));
}
