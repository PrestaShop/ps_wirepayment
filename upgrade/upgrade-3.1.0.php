<?php

/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param Ps_Wirepayment $module
 *
 * @return bool
 */
function upgrade_module_3_1_0($module)
{
    // A module update only adds or overwrites files: remove the copies of the dropped 1.6 payment page.
    $files = [
        'controllers/front/payment.php',
        'views/templates/hook/payment.tpl',
    ];

    foreach ($files as $file) {
        $path = _PS_MODULE_DIR_ . $module->name . '/' . $file;
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // The core only deletes the metas of the controllers still listed in $this->controllers.
    $db = Db::getInstance();
    $idMeta = (int) $db->getValue(
        'SELECT `id_meta` FROM `' . _DB_PREFIX_ . 'meta` WHERE `page` = \'' . pSQL('module-' . $module->name . '-payment') . '\''
    );
    if ($idMeta === 0) {
        return true;
    }

    return $db->delete('meta_lang', '`id_meta` = ' . $idMeta)
        && $db->delete('meta', '`id_meta` = ' . $idMeta);
}
