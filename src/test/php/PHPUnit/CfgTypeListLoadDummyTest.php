<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_list;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_sys_list;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\language_forms;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\user_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\shared\types\element_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the dummy load of each type list for the unit tests without database:
 * positive the list has a type of its csv resource, negative a type added before the load is dropped
 */
final class CfgTypeListLoadDummyTest extends TestCase
{
    // the id of the type that a test adds before the dummy load
    private const int TYPE_ID_ADDED = 9999;
    // the dummy ref list has only the wikidata reference
    private const int REF_DUMMY_COUNT = 1;

    // the system object of the request, which each test replaces by one with empty type lists
    private mixed $sys_before = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_before = $sys ?? null;
        $sys = new system_object(self::class);
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_before;
    }

    public function test_user_profile_list(): void
    {
        $test_name = 'the dummy user profiles have the normal profile';
        global $sys;
        $usr_pro_lst = $sys->typ_lst->usr_pro;
        $usr_pro_lst->load_dummy();
        $id = $usr_pro_lst->id(user_profiles::NORMAL);
        $this->assertSame(user_profiles::NORMAL_ID, $id, $test_name);

        $test_name = 'the dummy user profiles drop a type added before';
        $this->add_type($usr_pro_lst);
        $usr_pro_lst->load_dummy();
        $id = $usr_pro_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_user_type_list(): void
    {
        $test_name = 'the dummy user types have the verified type';
        global $sys;
        $usr_typ_lst = $sys->typ_lst->usr_typ;
        $usr_typ_lst->load_dummy();
        $id = $usr_typ_lst->id(user_types::VERIFIED);
        $this->assertSame(user_types::VERIFIED_ID, $id, $test_name);

        $test_name = 'the dummy user types drop a type added before';
        $this->add_type($usr_typ_lst);
        $usr_typ_lst->load_dummy();
        $id = $usr_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_user_status_list(): void
    {
        $test_name = 'the dummy user statuum have the read-only status';
        global $sys;
        $usr_sta_lst = $sys->typ_lst->usr_sta;
        $usr_sta_lst->load_dummy();
        $id = $usr_sta_lst->id(user_statuum::READ_ONLY);
        $this->assertSame(user_statuum::READ_ONLY_ID, $id, $test_name);

        $test_name = 'the dummy user statuum drop a type added before';
        $this->add_type($usr_sta_lst);
        $usr_sta_lst->load_dummy();
        $id = $usr_sta_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_user_list(): void
    {
        // the profile of each system user is taken from the preloaded profiles
        $test_name = 'the dummy system users have the test user';
        global $sys;
        $sys->typ_lst->usr_pro->load_dummy();
        $usr_lst = new user_list();
        $usr_lst->load_dummy();
        $id = $usr_lst->id(users::SYSTEM_TEST_CODE_ID);
        $this->assertSame(users::SYSTEM_TEST_ID, $id, $test_name);

        $test_name = 'a name that is no system user is not in the dummy system users';
        $usr_lst->load_dummy();
        $usr = $usr_lst->get_by_code_id(word_names::PI, false);
        $this->assertNull($usr, $test_name);
    }

    public function test_sys_log_function_list(): void
    {
        $test_name = 'the dummy log functions have the base config import';
        global $sys;
        $log_fnc_lst = $sys->typ_lst->sys_log_fnc;
        $log_fnc_lst->load_dummy();
        $id = $log_fnc_lst->id(sys_log_functions::IMPORT_BASE_CONFIG);
        $this->assertSame(sys_log_functions::IMPORT_BASE_CONFIG_ID, $id, $test_name);

        $test_name = 'the dummy log functions drop a type added before';
        $this->add_type($log_fnc_lst);
        $log_fnc_lst->load_dummy();
        $id = $log_fnc_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_sys_log_level_list(): void
    {
        $test_name = 'the dummy log levels have the debug level';
        global $sys;
        $log_lvl_lst = $sys->typ_lst->sys_log_lvl;
        $log_lvl_lst->load_dummy();
        $id = $log_lvl_lst->id(sys_log_levels::DEBUG);
        $this->assertSame(sys_log_levels::DEBUG_ID, $id, $test_name);

        $test_name = 'the dummy log levels drop a type added before';
        $this->add_type($log_lvl_lst);
        $log_lvl_lst->load_dummy();
        $id = $log_lvl_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_sys_log_status_list(): void
    {
        $test_name = 'the dummy log statuum have the open status';
        global $sys;
        $log_sta_lst = $sys->typ_lst->sys_log_sta;
        $log_sta_lst->load_dummy();
        $id = $log_sta_lst->id(sys_log_statuum::OPEN);
        $this->assertSame(sys_log_statuum::OPEN_ID, $id, $test_name);

        $test_name = 'the dummy log statuum drop a type added before';
        $this->add_type($log_sta_lst);
        $log_sta_lst->load_dummy();
        $id = $log_sta_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_change_action_list(): void
    {
        $test_name = 'the dummy change actions have the add action';
        global $sys;
        $cng_act_lst = $sys->typ_lst->cng_act;
        $cng_act_lst->load_dummy();
        $id = $cng_act_lst->id(change_actions::ADD);
        $this->assertSame(change_actions::ADD_ID, $id, $test_name);

        $test_name = 'the dummy change actions drop a type added before';
        $this->add_type($cng_act_lst);
        $cng_act_lst->load_dummy();
        $id = $cng_act_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_change_table_list(): void
    {
        $test_name = 'the dummy change tables have the word table';
        global $sys;
        $cng_tbl_lst = $sys->typ_lst->cng_tbl;
        $cng_tbl_lst->load_dummy();
        $id = $cng_tbl_lst->id(change_tables::WORD);
        $this->assertSame(change_tables::WORD_ID, $id, $test_name);

        $test_name = 'the dummy change tables drop a type added before';
        $this->add_type($cng_tbl_lst);
        $cng_tbl_lst->load_dummy();
        $id = $cng_tbl_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_change_field_list(): void
    {
        // the code id of a change field starts with the id of its table, so the tables are loaded first
        $test_name = 'the dummy change fields have the word name';
        global $sys;
        $sys->typ_lst->cng_tbl->load_dummy();
        $cng_fld_lst = $sys->typ_lst->cng_fld;
        $cng_fld_lst->load_dummy();
        $fld_code_id = change_tables::WORD_ID . change_fields::FLD_WORD_NAME;
        $id = $cng_fld_lst->id($fld_code_id);
        $this->assertSame(change_fields::FLD_WORD_NAME_ID, $id, $test_name);

        $test_name = 'the dummy change fields drop a type added before';
        $this->add_type($cng_fld_lst);
        $cng_fld_lst->load_dummy();
        $id = $cng_fld_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_db_cache_status_list(): void
    {
        $test_name = 'the dummy cache statuum have the clean status';
        global $sys;
        $cac_sta_lst = $sys->typ_lst->cac_sta;
        $cac_sta_lst->load_dummy();
        $id = $cac_sta_lst->id(db_cache_statuum::CLEAN);
        $this->assertSame(db_cache_statuum::CLEAN_ID, $id, $test_name);

        $test_name = 'the dummy cache statuum drop a type added before';
        $this->add_type($cac_sta_lst);
        $cac_sta_lst->load_dummy();
        $id = $cac_sta_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_db_cache_type_list(): void
    {
        $test_name = 'the dummy cache types have the system configuration';
        global $sys;
        $cac_typ_lst = $sys->typ_lst->cac_typ;
        $cac_typ_lst->load_dummy();
        $id = $cac_typ_lst->id(db_cache_types::SYSTEM_CONFIG);
        $this->assertSame(db_cache_types::SYSTEM_CONFIG_ID, $id, $test_name);

        $test_name = 'the dummy cache types drop a type added before';
        $this->add_type($cac_typ_lst);
        $cac_typ_lst->load_dummy();
        $id = $cac_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_job_status_list(): void
    {
        $test_name = 'the dummy job statuum have the new status';
        global $sys;
        $job_sta_lst = $sys->typ_lst->job_sta;
        $job_sta_lst->load_dummy();
        $id = $job_sta_lst->id(job_statuum::STATUS_NEW);
        $this->assertSame(job_statuum::STATUS_NEW_ID, $id, $test_name);

        $test_name = 'the dummy job statuum drop a type added before';
        $this->add_type($job_sta_lst);
        $job_sta_lst->load_dummy();
        $id = $job_sta_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_job_type_list(): void
    {
        $test_name = 'the dummy job types have the value update';
        global $sys;
        $job_typ_lst = $sys->typ_lst->job_typ;
        $job_typ_lst->load_dummy();
        $id = $job_typ_lst->id(job_types::VALUE_UPDATE);
        $this->assertSame(job_types::VALUE_UPDATE_ID, $id, $test_name);

        $test_name = 'the dummy job types drop a type added before';
        $this->add_type($job_typ_lst);
        $job_typ_lst->load_dummy();
        $id = $job_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_language_list(): void
    {
        $test_name = 'the dummy languages have the default language';
        global $sys;
        $lan_lst = $sys->typ_lst->lan;
        $lan_lst->load_dummy();
        $id = $lan_lst->id(languages::DEFAULT);
        $this->assertSame(languages::DEFAULT_ID, $id, $test_name);

        $test_name = 'the dummy languages drop a type added before';
        $this->add_type($lan_lst);
        $lan_lst->load_dummy();
        $id = $lan_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_language_form_list(): void
    {
        $test_name = 'the dummy language forms have the plural';
        global $sys;
        $lan_for_lst = $sys->typ_lst->lan_for;
        $lan_for_lst->load_dummy();
        $id = $lan_for_lst->id(language_forms::PLURAL);
        $this->assertSame(language_forms::PLURAL_ID, $id, $test_name);

        $test_name = 'the dummy language forms drop a type added before';
        $this->add_type($lan_for_lst);
        $lan_for_lst->load_dummy();
        $id = $lan_for_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_share_type_list(): void
    {
        $test_name = 'the dummy share types have the public type';
        global $sys;
        $shr_typ_lst = $sys->typ_lst->shr_typ;
        $shr_typ_lst->load_dummy();
        $id = $shr_typ_lst->id(share_types::PUBLIC);
        $this->assertSame(share_types::PUBLIC_ID, $id, $test_name);

        $test_name = 'the dummy share types drop a type added before';
        $this->add_type($shr_typ_lst);
        $shr_typ_lst->load_dummy();
        $id = $shr_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_protection_type_list(): void
    {
        $test_name = 'the dummy protection types have the no protection type';
        global $sys;
        $ptc_typ = $sys->typ_lst->ptc_typ;
        $ptc_typ->load_dummy();
        $id = $ptc_typ->id(protection_types::NO_PROTECT);
        $this->assertSame(protection_types::NO_PROTECT_ID, $id, $test_name);

        $test_name = 'the dummy protection types drop a type added before';
        $this->add_type($ptc_typ);
        $ptc_typ->load_dummy();
        $id = $ptc_typ->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_verb_list(): void
    {
        $test_name = 'the dummy verbs have the is verb';
        global $sys;
        $vrb_lst = $sys->typ_lst->vrb;
        $vrb_lst->load_dummy();
        $id = $vrb_lst->id(verbs::IS);
        $this->assertSame(verbs::IS_ID, $id, $test_name);

        $test_name = 'a word is no verb of the dummy verbs';
        $vrb_lst->load_dummy();
        $id = $vrb_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_phrase_types(): void
    {
        $test_name = 'the dummy phrase types have the normal type';
        global $sys;
        $phr_typ_lst = $sys->typ_lst->phr_typ;
        $phr_typ_lst->load_dummy();
        $id = $phr_typ_lst->id(phrase_types::NORMAL);
        $this->assertSame(phrase_types::NORMAL_ID, $id, $test_name);

        $test_name = 'the dummy phrase types drop a type added before';
        $this->add_type($phr_typ_lst);
        $phr_typ_lst->load_dummy();
        $id = $phr_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_ref_type_list(): void
    {
        $test_name = 'the dummy ref types have wikidata';
        global $sys;
        $ref_typ_lst = $sys->typ_lst->ref_typ;
        $ref_typ_lst->load_dummy();
        $id = $ref_typ_lst->id(ref_types::WIKIDATA);
        $this->assertSame(ref_types::WIKIDATA_ID, $id, $test_name);

        $test_name = 'the dummy ref types drop a type added before';
        $this->add_type($ref_typ_lst);
        $ref_typ_lst->load_dummy();
        $id = $ref_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_source_type_list(): void
    {
        $test_name = 'the dummy source types have xbrl';
        global $sys;
        $src_typ_lst = $sys->typ_lst->src_typ;
        $src_typ_lst->load_dummy();
        $id = $src_typ_lst->id(source_types::XBRL);
        $this->assertSame(source_types::XBRL_ID, $id, $test_name);

        $test_name = 'the dummy source types drop a type added before';
        $this->add_type($src_typ_lst);
        $src_typ_lst->load_dummy();
        $id = $src_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_formula_type_list(): void
    {
        $test_name = 'the dummy formula types have the calculation type';
        global $sys;
        $frm_typ_lst = $sys->typ_lst->frm_typ;
        $frm_typ_lst->load_dummy();
        $id = $frm_typ_lst->id(formula_types::CALC);
        $this->assertSame(formula_types::CALC_ID, $id, $test_name);

        $test_name = 'the dummy formula types drop a type added before';
        $this->add_type($frm_typ_lst);
        $frm_typ_lst->load_dummy();
        $id = $frm_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_formula_link_type_list(): void
    {
        $test_name = 'the dummy formula link types have the default type';
        global $sys;
        $frm_lnk_typ_lst = $sys->typ_lst->frm_lnk_typ;
        $frm_lnk_typ_lst->load_dummy();
        $id = $frm_lnk_typ_lst->id(formula_link_types::DEFAULT);
        $this->assertSame(formula_link_types::DEFAULT_ID, $id, $test_name);

        $test_name = 'the dummy formula link types drop a type added before';
        $this->add_type($frm_lnk_typ_lst);
        $frm_lnk_typ_lst->load_dummy();
        $id = $frm_lnk_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_element_type_list(): void
    {
        $test_name = 'the dummy element types have the word selector';
        global $sys;
        $elm_typ_lst = $sys->typ_lst->elm_typ;
        $elm_typ_lst->load_dummy();
        $id = $elm_typ_lst->id(element_types::WORD_SELECTOR);
        $this->assertSame(element_types::WORD_SELECTOR_ID, $id, $test_name);

        $test_name = 'the dummy element types drop a type added before';
        $this->add_type($elm_typ_lst);
        $elm_typ_lst->load_dummy();
        $id = $elm_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_view_type_list(): void
    {
        $test_name = 'the dummy view types have the default type';
        global $sys;
        $msk_typ_lst = $sys->typ_lst->msk_typ;
        $msk_typ_lst->load_dummy();
        $id = $msk_typ_lst->id(view_types::DEFAULT);
        $this->assertSame(view_types::DEFAULT_ID, $id, $test_name);

        $test_name = 'the dummy view types drop a type added before';
        $this->add_type($msk_typ_lst);
        $msk_typ_lst->load_dummy();
        $id = $msk_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_view_style_list(): void
    {
        $test_name = 'the dummy view styles have the third of the width';
        global $sys;
        $msk_sty_lst = $sys->typ_lst->msk_sty;
        $msk_sty_lst->load_dummy();
        $id = $msk_sty_lst->id(view_styles::COL_SM_4);
        $this->assertSame(view_styles::COL_SM_4_ID, $id, $test_name);

        $test_name = 'the dummy view styles drop a type added before';
        $this->add_type($msk_sty_lst);
        $msk_sty_lst->load_dummy();
        $id = $msk_sty_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_view_link_type_list(): void
    {
        $test_name = 'the dummy view link types have the main word';
        global $sys;
        $msk_lnk_typ_lst = $sys->typ_lst->msk_lnk_typ;
        $msk_lnk_typ_lst->load_dummy();
        $id = $msk_lnk_typ_lst->id(view_link_types::MAIN_WORD);
        $this->assertSame(view_link_types::MAIN_WORD_ID, $id, $test_name);

        $test_name = 'the dummy view link types drop a type added before';
        $this->add_type($msk_lnk_typ_lst);
        $msk_lnk_typ_lst->load_dummy();
        $id = $msk_lnk_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_component_type_list(): void
    {
        $test_name = 'the dummy component types have the phrase name';
        global $sys;
        $cmp_typ_lst = $sys->typ_lst->cmp_typ;
        $cmp_typ_lst->load_dummy();
        $id = $cmp_typ_lst->id(component_types::PHRASE_NAME);
        $this->assertSame(component_types::PHRASE_NAME_ID, $id, $test_name);

        $test_name = 'the dummy component types drop a type added before';
        $this->add_type($cmp_typ_lst);
        $cmp_typ_lst->load_dummy();
        $id = $cmp_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_component_link_type_list(): void
    {
        $test_name = 'the dummy component link types have the always type';
        global $sys;
        $cmp_lnk_typ_lst = $sys->typ_lst->cmp_lnk_typ;
        $cmp_lnk_typ_lst->load_dummy();
        $id = $cmp_lnk_typ_lst->id(component_link_types::ALWAYS);
        $this->assertSame(component_link_types::ALWAYS_ID, $id, $test_name);

        $test_name = 'the dummy component link types drop a type added before';
        $this->add_type($cmp_lnk_typ_lst);
        $cmp_lnk_typ_lst->load_dummy();
        $id = $cmp_lnk_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_position_type_list(): void
    {
        $test_name = 'the dummy position types have below';
        global $sys;
        $pos_typ_lst = $sys->typ_lst->pos_typ;
        $pos_typ_lst->load_dummy();
        $id = $pos_typ_lst->id(position_types::BELOW);
        $this->assertSame(position_types::BELOW_ID, $id, $test_name);

        $test_name = 'the dummy position types drop a type added before';
        $this->add_type($pos_typ_lst);
        $pos_typ_lst->load_dummy();
        $id = $pos_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_view_relation_type_list(): void
    {
        $test_name = 'the dummy view relation types have the add type';
        global $sys;
        $mrl_typ_lst = $sys->typ_lst->mrl_typ;
        $mrl_typ_lst->load_dummy();
        $id = $mrl_typ_lst->id(view_relation_types::ADD);
        $this->assertSame(view_relation_types::ADD_ID, $id, $test_name);

        $test_name = 'the dummy view relation types drop a type added before';
        $this->add_type($mrl_typ_lst);
        $mrl_typ_lst->load_dummy();
        $id = $mrl_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_system_time_type_list(): void
    {
        $test_name = 'the dummy system time types have the db read';
        $sys_tim_typ_lst = new system_time_type_list();
        $sys_tim_typ_lst->load_dummy();
        $has_db_read = $sys_tim_typ_lst->has_code_id(system_time_type::DB_READ);
        $this->assertTrue($has_db_read, $test_name);

        $test_name = 'the dummy system time types drop a type added before';
        $this->add_type($sys_tim_typ_lst);
        $sys_tim_typ_lst->load_dummy();
        $id = $sys_tim_typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_type_list(): void
    {
        $test_name = 'the dummy base type list is empty';
        $typ_lst = new type_list();
        $typ_lst->load_dummy();
        $is_empty = $typ_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);

        $test_name = 'the dummy base type list drops a type added before';
        $this->add_type($typ_lst);
        $typ_lst->load_dummy();
        $id = $typ_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_type_lists(): void
    {
        // the system users get their profile from the type lists of the request
        $test_name = 'the dummy type lists have the verbs and the system users';
        global $sys;
        $typ_lst = $sys->typ_lst;
        $typ_lst->load_dummy();
        $vrb_lst = $typ_lst->vrb;
        $vrb_id = $vrb_lst->id(verbs::IS);
        $usr_lst = $typ_lst->system_users;
        $usr_id = $usr_lst->id(users::SYSTEM_TEST_CODE_ID);
        $this->assertSame(verbs::IS_ID, $vrb_id, $test_name);
        $this->assertSame(users::SYSTEM_TEST_ID, $usr_id, $test_name);

        $test_name = 'the dummy type lists drop a type added before';
        $cng_act_lst = $typ_lst->cng_act;
        $this->add_type($cng_act_lst);
        $typ_lst->load_dummy();
        $id = $cng_act_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    public function test_ref_list(): void
    {
        $test_name = 'the dummy ref list has the wikidata reference';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $ref_lst = new ref_list($usr);
        $ref_lst->load_dummy();
        $ref = $ref_lst->lst()[0];
        $code_id = $ref->code_id;
        $this->assertSame(refs::WIKIDATA_TYPE, $code_id, $test_name);

        $test_name = 'a second dummy load adds the wikidata reference only once';
        $ref_lst->load_dummy();
        $cnt = $ref_lst->count();
        $this->assertSame(self::REF_DUMMY_COUNT, $cnt, $test_name);
    }

    public function test_view_sys_list(): void
    {
        $test_name = 'the dummy system views have the word view';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $sys_msk_lst = new view_sys_list($usr);
        $sys_msk_lst->load_dummy();
        $has_word = $sys_msk_lst->has_code_id(views::WORD);
        $this->assertTrue($has_word, $test_name);

        $test_name = 'the dummy system views drop a type added before';
        $this->add_type($sys_msk_lst);
        $sys_msk_lst->load_dummy();
        $id = $sys_msk_lst->id(word_names::PI, false);
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $id, $test_name);
    }

    /**
     * add a type with a code id that no dummy list has, so that a test can check that the dummy load drops it
     */
    private function add_type(type_list $typ_lst): void
    {
        $typ = new type_object(word_names::PI, word_names::PI, null, self::TYPE_ID_ADDED);
        $typ_lst->add($typ);
    }
}
