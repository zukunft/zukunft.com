<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;

/**
 * the backend system cache with the preloaded types for the db-free tests of the views, components and refs, which
 * cannot use unit_env of src/test/php/create, because it needs the test environment
 */
final class CfgViewFixture
{
    // the script name that the system cache of the tests reports
    private const string SCRIPT_NAME = 'phpunit';

    /**
     * @return system_object the system cache with the type lists read from the internal csv resources as in unit_env
     */
    public static function system_with_types(): system_object
    {
        $sys = new system_object(self::SCRIPT_NAME);
        // a log entry would open the database, so it is only counted in log_dropped, which a test can read
        $sys->log_writing = true;
        $sys->typ_lst->usr_pro->load_dummy();
        $sys->typ_lst->phr_typ->load_dummy();
        $sys->typ_lst->vrb->load_dummy();
        $sys->typ_lst->msk_typ->load_dummy();
        $sys->typ_lst->msk_sty->load_dummy();
        $sys->typ_lst->msk_lnk_typ->load_dummy();
        $sys->typ_lst->mrl_typ->load_dummy();
        $sys->typ_lst->cmp_typ->load_dummy();
        $sys->typ_lst->cmp_lnk_typ->load_dummy();
        $sys->typ_lst->pos_typ->load_dummy();
        $sys->typ_lst->ref_typ->load_dummy();
        $sys->typ_lst->src_typ->load_dummy();
        $sys->typ_lst->shr_typ->load_dummy();
        $sys->typ_lst->ptc_typ->load_dummy();
        return $sys;
    }

}
