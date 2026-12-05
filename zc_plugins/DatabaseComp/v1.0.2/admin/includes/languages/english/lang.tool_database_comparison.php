<?php
/**
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: Piloujp 2026 Aug 21 New in v3.0.0-dev $
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

$define = [
    'HEADING_TITLE' => 'Database Structure Compare Tool',
    'TABLE_HEADING_DATABASE' => 'Database',
    'TABLE_HEADING_TABLE' => 'Table',
    'TABLE_HEADING_COLUMN' => 'Column Name',
    'TABLE_HEADING_DEFAULT' => 'Default Value',
    'TABLE_HEADING_NULLABLE' => 'Null',
    'TABLE_HEADING_COLLATION' => 'Collation',
    'TABLE_HEADING_TYPE' => 'Type',
    'TEXT_CHOOSE_DATABASE' => 'Compare your database (%s) with :',
    'TEXT_SELECT_AN_OPTION' => 'Please Select ...',
    'TEXT_LEGEND' => 'Legend:',
    'TEXT_LEGEND_ONLY_LEFT' => 'Column only in your database (%s)',
    'TEXT_LEGEND_BOTH' => 'Column with differences in both databases',
    'TEXT_LEGEND_ONLY_RIGHT' => 'Column only in 2<sup>nd</sup> database (%s)',
    'TEXT_TABLES_OWN' => 'There are %s tables only present in your database: ',
    'TEXT_TABLES_OTHER' => 'There are %s tables only present in the 2<sup>nd</sup> database: ',
    'TEXT_SEPARATOR' => ' ~ ',
];

return $define;
