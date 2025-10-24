<?php
/**
 * Upgrade script for CZ Image Slider module
 * Version 1.0.1 - Performance optimizations for large catalogs (5000-10000 products)
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Upgrade to version 1.0.1
 * Adds database indexes and image_size column for better performance
 */
function upgrade_module_1_0_1($module)
{
    $result = true;

    // Add indexes to czhomeslider table
    $result &= Db::getInstance()->execute('
        ALTER TABLE `'._DB_PREFIX_.'czhomeslider`
        ADD INDEX IF NOT EXISTS `id_shop` (`id_shop`)
    ');

    // Add indexes to czhomeslider_slides table
    $result &= Db::getInstance()->execute('
        ALTER TABLE `'._DB_PREFIX_.'czhomeslider_slides`
        ADD INDEX IF NOT EXISTS `position` (`position`),
        ADD INDEX IF NOT EXISTS `active` (`active`)
    ');

    // Add image_size column and index to czhomeslider_slides_lang table
    $result &= Db::getInstance()->execute('
        ALTER TABLE `'._DB_PREFIX_.'czhomeslider_slides_lang`
        ADD COLUMN IF NOT EXISTS `image_size` varchar(100) DEFAULT NULL,
        ADD INDEX IF NOT EXISTS `id_lang` (`id_lang`)
    ');

    // Clear all caches
    $module->clearCache();

    return $result;
}
