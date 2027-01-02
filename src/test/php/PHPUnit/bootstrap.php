<?php

/*

    src/test/php/PHPUnit/bootstrap.php - standalone bootstrap for DB-free PHPUnit tests
    ----------------------------------

*/

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__, 4) . DIRECTORY_SEPARATOR);
}
if (!defined('PHP_PATH')) {
    define('PHP_PATH', ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR);
}
if (!defined('WEB')) {
    define('WEB', PHP_PATH . 'web' . DIRECTORY_SEPARATOR);
}

$vendor_autoload = ROOT_PATH . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (is_file($vendor_autoload)) {
    include_once $vendor_autoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'Zukunft\\ZukunftCom\\';
        if (str_starts_with($class, $prefix)) {
            $file = ROOT_PATH . 'src' . DIRECTORY_SEPARATOR
                . str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                include_once $file;
            }
        }
    });
}

include_once ROOT_PATH . 'src/main/php/cfg/const/paths.php';
include_once ROOT_PATH . 'src/main/php/web/const/paths.php';
// Preload sql_db.php before any web/ or cfg/ class so the circular include_once chain
// (system_time_type.php -> cfg/helper/type_object.php -> db_object_seq_id.php -> sql_db.php
// -> component.php -> sql_par_field_list.php -> term_view.php -> sandbox_link.php -> sandbox.php
// -> db_object_seq_id_user.php -> change.php -> change_log.php) does not hit
// "Class db_object_seq_id_user not found" when loading classes standalone.
include_once ROOT_PATH . 'src/main/php/cfg/db/sql_db.php';
include_once ROOT_PATH . 'src/main/php/cfg/log_text/text_log_functions.php';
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
// the phrase before any other web class, because e.g. the phrase list, value or view as the first one ends in a
// circular include that declares a class twice
include_once ROOT_PATH . 'src/main/php/web/phrase/phrase.php';

// the consts of shared/const/env.php and test/test_const.php that the db-free code reads; env.php is not included,
// because it reads the .env, so the values are its fallbacks
if (!defined('THIS_URL')) {
    define('THIS_URL', 'http://localhost/');
}
if (!defined('POD_NAME')) {
    define('POD_NAME', 'zukunft.com');
}
if (!defined('ENV_DB_UPGRADE')) {
    define('ENV_DB_UPGRADE', 'DB_UPGRADE');
}
if (!defined('ENV_DB_UPGRADE_ON')) {
    define('ENV_DB_UPGRADE_ON', 'true');
}
if (!defined('POSTGRES')) {
    define('POSTGRES', \Zukunft\ZukunftCom\main\php\cfg\db\sql_db::POSTGRES);
}
if (!defined('MYSQL')) {
    define('MYSQL', \Zukunft\ZukunftCom\main\php\cfg\db\sql_db::MYSQL);
}
if (!defined('TEST_PATH')) {
    define('TEST_PATH', \Zukunft\ZukunftCom\main\php\cfg\const\paths::SRC . 'test' . DIRECTORY_SEPARATOR);
}
