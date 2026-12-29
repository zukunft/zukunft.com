<?php

/*

    src/test/php/PHPUnit/bootstrap.php - standalone bootstrap for DB-free PHPUnit tests
    ----------------------------------

*/

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__, 4) . DIRECTORY_SEPARATOR);
}

$vendor_autoload = ROOT_PATH . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (is_file($vendor_autoload)) {
    include_once $vendor_autoload;
}

include_once ROOT_PATH . 'src/main/php/cfg/const/paths.php';
include_once ROOT_PATH . 'src/main/php/shared/const/def.php';
include_once ROOT_PATH . 'src/main/php/shared/group_id_url.php';
include_once ROOT_PATH . 'src/main/php/shared/calc/arithmetic.php';
include_once ROOT_PATH . 'src/main/php/shared/calc/phrase_kinds.php';
include_once ROOT_PATH . 'src/main/php/shared/calc/prior_operand.php';
include_once ROOT_PATH . 'src/main/php/shared/enum/table_orders.php';
include_once ROOT_PATH . 'src/main/php/shared/json_fields.php';
include_once ROOT_PATH . 'src/main/php/shared/helper/api_status.php';
include_once ROOT_PATH . 'src/main/php/shared/helper/mail_sender.php';
include_once ROOT_PATH . 'src/main/php/shared/helper/TextIdObject.php';
include_once ROOT_PATH . 'src/main/php/shared/types/api_type_list.php';
