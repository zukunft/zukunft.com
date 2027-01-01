<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_type_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\language_forms;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\user_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\shared\types\element_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;

/**
 * the default id of each backend type list, which is the id of the code id that the list names as default,
 * read from the types of the csv files that the system cache of the fixture holds
 */
final class CfgTypeListDefaultTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_user_lists(): void
    {
        $test_name = 'the default user profile is the normal user';
        global $sys;
        $usr_pro_lst = $sys->typ_lst->usr_pro;
        $def_id = $usr_pro_lst->default_id();
        $code_id = $usr_pro_lst->code_id($def_id);
        $this->assertSame(user_profiles::NORMAL, $code_id, $test_name);

        $test_name = 'a user profile list without profiles has no default';
        $def_id = $this->empty_list($usr_pro_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default user type is the guest';
        $usr_typ_lst = $sys->typ_lst->usr_typ;
        $def_id = $usr_typ_lst->default_id();
        $code_id = $usr_typ_lst->code_id($def_id);
        $this->assertSame(user_types::GUEST, $code_id, $test_name);

        $test_name = 'a user type list without types has no default';
        $def_id = $this->empty_list($usr_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default user status is active';
        $usr_sta_lst = $sys->typ_lst->usr_sta;
        $def_id = $usr_sta_lst->default_id();
        $code_id = $usr_sta_lst->code_id($def_id);
        $this->assertSame(user_statuum::ACTIVE, $code_id, $test_name);

        $test_name = 'a user status list without statuum has no default';
        $def_id = $this->empty_list($usr_sta_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_system_log_lists(): void
    {
        $test_name = 'the default log function is the undefined function';
        global $sys;
        $log_fnc_lst = $sys->typ_lst->sys_log_fnc;
        $def_id = $log_fnc_lst->default_id();
        $code_id = $log_fnc_lst->code_id($def_id);
        $this->assertSame(sys_log_function::UNDEFINED, $code_id, $test_name);

        $test_name = 'a log function list without functions has no default';
        $def_id = $this->empty_list($log_fnc_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default log level is undefined';
        $log_lvl_lst = $sys->typ_lst->sys_log_lvl;
        $def_id = $log_lvl_lst->default_id();
        $code_id = $log_lvl_lst->code_id($def_id);
        $this->assertSame(sys_log_levels::UNDEFINED, $code_id, $test_name);

        $test_name = 'a log level list without levels has no default';
        $def_id = $this->empty_list($log_lvl_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default log status is open';
        $log_sta_lst = $sys->typ_lst->sys_log_sta;
        $def_id = $log_sta_lst->default_id();
        $code_id = $log_sta_lst->code_id($def_id);
        $this->assertSame(sys_log_statuum::OPEN, $code_id, $test_name);

        $test_name = 'a log status list without statuum has no default';
        $def_id = $this->empty_list($log_sta_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default system time type is not specified';
        $sys_tim_typ_lst = new system_time_type_list();
        $sys_tim_typ_lst->load_dummy();
        $def_id = $sys_tim_typ_lst->default_id();
        $code_id = $sys_tim_typ_lst->code_id($def_id);
        $this->assertSame(system_time_type::DEFAULT, $code_id, $test_name);

        $test_name = 'a system time type list without types has no default';
        $def_id = $this->empty_list($sys_tim_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_change_log_lists(): void
    {
        $test_name = 'the default change action is add';
        global $sys;
        $cng_act_lst = $sys->typ_lst->cng_act;
        $def_id = $cng_act_lst->default_id();
        $code_id = $cng_act_lst->code_id($def_id);
        $this->assertSame(change_actions::ADD, $code_id, $test_name);

        $test_name = 'a change action list without actions has no default';
        $def_id = $this->empty_list($cng_act_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default change table is the value table';
        $cng_tbl_lst = $sys->typ_lst->cng_tbl;
        $def_id = $cng_tbl_lst->default_id();
        $code_id = $cng_tbl_lst->code_id($def_id);
        $this->assertSame(change_tables::VALUE, $code_id, $test_name);

        $test_name = 'a change table list without tables has no default';
        $def_id = $this->empty_list($cng_tbl_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        // the code id of a change field starts with the table id, so the id is compared
        $test_name = 'the default change field is the word name';
        $cng_fld_lst = $sys->typ_lst->cng_fld;
        $def_id = $cng_fld_lst->default_id();
        $this->assertSame(change_fields::FLD_WORD_NAME_ID, $def_id, $test_name);

        $test_name = 'a change field list without fields has no default';
        $def_id = $this->empty_list($cng_fld_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_job_and_cache_lists(): void
    {
        $test_name = 'the default job type is the value update';
        global $sys;
        $job_typ_lst = $sys->typ_lst->job_typ;
        $def_id = $job_typ_lst->default_id();
        $code_id = $job_typ_lst->code_id($def_id);
        $this->assertSame(job_types::VALUE_UPDATE, $code_id, $test_name);

        $test_name = 'a job type list without types has no default';
        $def_id = $this->empty_list($job_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default job status is new';
        $job_sta_lst = $sys->typ_lst->job_sta;
        $def_id = $job_sta_lst->default_id();
        $code_id = $job_sta_lst->code_id($def_id);
        $this->assertSame(job_statuum::STATUS_NEW, $code_id, $test_name);

        $test_name = 'a job status list without statuum has no default';
        $def_id = $this->empty_list($job_sta_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default cache type is the system configuration';
        $cac_typ_lst = $sys->typ_lst->cac_typ;
        $def_id = $cac_typ_lst->default_id();
        $code_id = $cac_typ_lst->code_id($def_id);
        $this->assertSame(db_cache_types::SYSTEM_CONFIG, $code_id, $test_name);

        $test_name = 'a cache type list without types has no default';
        $def_id = $this->empty_list($cac_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default cache status is dirty';
        $cac_sta_lst = $sys->typ_lst->cac_sta;
        $def_id = $cac_sta_lst->default_id();
        $code_id = $cac_sta_lst->code_id($def_id);
        $this->assertSame(db_cache_statuum::DIRTY, $code_id, $test_name);

        $test_name = 'a cache status list without statuum has no default';
        $def_id = $this->empty_list($cac_sta_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_language_lists(): void
    {
        $test_name = 'the default language is the default language code';
        global $sys;
        $lan_lst = $sys->typ_lst->lan;
        $def_id = $lan_lst->default_id();
        $code_id = $lan_lst->code_id($def_id);
        $this->assertSame(languages::DEFAULT, $code_id, $test_name);

        $test_name = 'a language list without languages has no default';
        $def_id = $this->empty_list($lan_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default language form is the standard form';
        $lan_for_lst = $sys->typ_lst->lan_for;
        $def_id = $lan_for_lst->default_id();
        $code_id = $lan_for_lst->code_id($def_id);
        $this->assertSame(language_forms::DEFAULT, $code_id, $test_name);

        $test_name = 'a language form list without forms has no default';
        $def_id = $this->empty_list($lan_for_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_sandbox_lists(): void
    {
        $test_name = 'the default share type is public';
        global $sys;
        $shr_typ_lst = $sys->typ_lst->shr_typ;
        $def_id = $shr_typ_lst->default_id();
        $code_id = $shr_typ_lst->code_id($def_id);
        $this->assertSame(share_types::PUBLIC, $code_id, $test_name);

        $test_name = 'a share type list without types has no default';
        $def_id = $this->empty_list($shr_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default protection is no protection';
        $ptc_typ = $sys->typ_lst->ptc_typ;
        $def_id = $ptc_typ->default_id();
        $code_id = $ptc_typ->code_id($def_id);
        $this->assertSame(protection_types::NO_PROTECT, $code_id, $test_name);

        $test_name = 'a protection type list without types has no default';
        $def_id = $this->empty_list($ptc_typ::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_phrase_and_ref_lists(): void
    {
        $test_name = 'the default phrase type is the normal type';
        global $sys;
        $phr_typ_lst = $sys->typ_lst->phr_typ;
        $def_id = $phr_typ_lst->default_id();
        $code_id = $phr_typ_lst->code_id($def_id);
        $this->assertSame(phrase_types::NORMAL, $code_id, $test_name);

        $test_name = 'a phrase type list without types has no default';
        $def_id = $this->empty_list($phr_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default ref type is wikipedia';
        $ref_typ_lst = $sys->typ_lst->ref_typ;
        $def_id = $ref_typ_lst->default_id();
        $code_id = $ref_typ_lst->code_id($def_id);
        $this->assertSame(ref_types::WIKIPEDIA, $code_id, $test_name);

        $test_name = 'a ref type list without types has no default';
        $def_id = $this->empty_list($ref_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default source type is xbrl';
        $src_typ_lst = $sys->typ_lst->src_typ;
        $def_id = $src_typ_lst->default_id();
        $code_id = $src_typ_lst->code_id($def_id);
        $this->assertSame(source_types::XBRL, $code_id, $test_name);

        $test_name = 'a source type list without types has no default';
        $def_id = $this->empty_list($src_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_formula_lists(): void
    {
        $test_name = 'the default formula type is the calculation';
        global $sys;
        $frm_typ_lst = $sys->typ_lst->frm_typ;
        $def_id = $frm_typ_lst->default_id();
        $code_id = $frm_typ_lst->code_id($def_id);
        $this->assertSame(formula_type::CALC, $code_id, $test_name);

        $test_name = 'a formula type list without types has no default';
        $def_id = $this->empty_list($frm_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default formula link type is the simple link';
        $frm_lnk_typ_lst = $sys->typ_lst->frm_lnk_typ;
        $def_id = $frm_lnk_typ_lst->default_id();
        $code_id = $frm_lnk_typ_lst->code_id($def_id);
        $this->assertSame(formula_link_types::DEFAULT, $code_id, $test_name);

        $test_name = 'a formula link type list without types has no default';
        $def_id = $this->empty_list($frm_lnk_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default element type is the word';
        $elm_typ_lst = $sys->typ_lst->elm_typ;
        $def_id = $elm_typ_lst->default_id();
        $code_id = $elm_typ_lst->code_id($def_id);
        $this->assertSame(element_types::WORD_SELECTOR, $code_id, $test_name);

        $test_name = 'an element type list without types has no default';
        $def_id = $this->empty_list($elm_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_view_lists(): void
    {
        $test_name = 'the default view type is the default view';
        global $sys;
        $msk_typ_lst = $sys->typ_lst->msk_typ;
        $def_id = $msk_typ_lst->default_id();
        $code_id = $msk_typ_lst->code_id($def_id);
        $this->assertSame(view_types::DEFAULT, $code_id, $test_name);

        $test_name = 'a view type list without types has no default';
        $def_id = $this->empty_list($msk_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default view style is the eight column style';
        $sty_lst = $sys->typ_lst->msk_sty;
        $def_id = $sty_lst->default_id();
        $code_id = $sty_lst->code_id($def_id);
        $this->assertSame(view_styles::COL_SM_8, $code_id, $test_name);

        $test_name = 'a view style list without styles has no default';
        $def_id = $this->empty_list($sty_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default view link type is the main word';
        $msk_lnk_typ_lst = $sys->typ_lst->msk_lnk_typ;
        $def_id = $msk_lnk_typ_lst->default_id();
        $code_id = $msk_lnk_typ_lst->code_id($def_id);
        $this->assertSame(view_link_types::DEFAULT, $code_id, $test_name);

        $test_name = 'a view link type list without types has no default';
        $def_id = $this->empty_list($msk_lnk_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default view relation type is the default relation';
        $mrl_typ_lst = $sys->typ_lst->mrl_typ;
        $def_id = $mrl_typ_lst->default_id();
        $code_id = $mrl_typ_lst->code_id($def_id);
        $this->assertSame(view_relation_type::DEFAULT, $code_id, $test_name);

        $test_name = 'a view relation type list without types has no default';
        $def_id = $this->empty_list($mrl_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_component_lists(): void
    {
        $test_name = 'the default component type is the text';
        global $sys;
        $cmp_typ_lst = $sys->typ_lst->cmp_typ;
        $def_id = $cmp_typ_lst->default_id();
        $code_id = $cmp_typ_lst->code_id($def_id);
        $this->assertSame(component_types::TEXT, $code_id, $test_name);

        $test_name = 'a component type list without types has no default';
        $def_id = $this->empty_list($cmp_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default position type is below';
        $pos_typ_lst = $sys->typ_lst->pos_typ;
        $def_id = $pos_typ_lst->default_id();
        $code_id = $pos_typ_lst->code_id($def_id);
        $this->assertSame(position_types::DEFAULT, $code_id, $test_name);

        $test_name = 'a position type list without types has no default';
        $def_id = $this->empty_list($pos_typ_lst::class)->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    /**
     * @param string $class the class of the type list
     * @return type_list a list of the class without any type, as before the load
     */
    private function empty_list(string $class): type_list
    {
        return new $class();
    }

}
