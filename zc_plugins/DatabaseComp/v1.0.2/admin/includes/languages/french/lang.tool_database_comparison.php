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
    'HEADING_TITLE' => 'Outil de comparaison de structures de bases de données',
    'TABLE_HEADING_DATABASE' => 'Base de données',
    'TABLE_HEADING_TABLE' => 'Table',
    'TABLE_HEADING_COLUMN' => 'Nom du champ',
    'TABLE_HEADING_DEFAULT' => 'Valeur par défaut',
    'TABLE_HEADING_NULLABLE' => 'Null',
    'TABLE_HEADING_COLLATION' => 'Interclassement',
    'TABLE_HEADING_TYPE' => 'Type',
    'TEXT_CHOOSE_DATABASE' => 'Comparez votre base de données (%s) avec :',
    'TEXT_SELECT_AN_OPTION' => 'Veuillez sélectionner...',
    'TEXT_LEGEND' => 'Légende:',
    'TEXT_LEGEND_ONLY_LEFT' => 'Colonne présente uniquement dans votre base de données (%s)',
    'TEXT_LEGEND_BOTH' => 'Champ présentant des différences entre les deux bases de données',
    'TEXT_LEGEND_ONLY_RIGHT' => 'Champ présent uniquement dans la 2e base de données (%s)',
    'TEXT_TABLES_OWN' => 'Il y a %s tables présentes uniquement dans votre base de données : ',
    'TEXT_TABLES_OTHER' => 'Il y a %s tables présentes uniquement dans la deuxième base de données : ',
    'TEXT_SEPARATOR' => ' ~ ',
];

return $define;
