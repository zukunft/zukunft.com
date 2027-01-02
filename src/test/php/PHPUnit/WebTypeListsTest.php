<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\phrase_fields;
use Zukunft\ZukunftCom\main\php\shared\const\formulas;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\language_forms;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\component_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebTypeListsTest extends TestCase
{
    // the text that type_lists::phrase_types writes to the system log if the request has no type cache
    private const string PHRASE_TYPES_MISSING = 'the type cache is missing to read a phrase type';
    // the text that type_lists::get_html reports if the word view is not in the frontend cache
    private const string VIEW_WORD_MISSING = 'the system view "' . views::WORD . '" is missing in the frontend cache';

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_field_to_type_list(): void
    {
        $test_name = 'the share field names the share type list';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME);
        $typ_lst->set_share_types([$row], $msg);
        $shr_lst = $typ_lst->field_to_type_list(fields::FLD_SHARE);
        $shr_id = $shr_lst?->id(share_types::PUBLIC);
        $this->assertSame(share_types::PUBLIC_ID, $shr_id, $test_name);

        $test_name = '... but a field without a type id names no type list';
        $no_lst = $typ_lst->field_to_type_list(fields::FLD_DESCRIPTION);
        $this->assertNull($no_lst, $test_name);

        $test_name = '... and a type field whose types are not loaded neither';
        $no_lst = $typ_lst->field_to_type_list(phrase_fields::FLD_TYPE);
        $this->assertNull($no_lst, $test_name);
    }

    public function test_phrase_types(): void
    {
        $test_name = 'the phrase types are read from the type cache of the request';
        global $ui_sys;
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(phrase_types::NORMAL_ID, phrase_types::NORMAL, phrase_types::NORMAL_NAME);
        $typ_lst->set_phrase_types([$row], $msg);
        $dto = new data_object();
        $dto->typ_lst_cache = $typ_lst;
        $ui_sys = $dto;
        $phr_typ = type_lists::phrase_types($msg);
        $typ_id = $phr_typ?->id(phrase_types::NORMAL);
        $this->assertSame(phrase_types::NORMAL_ID, $typ_id, $test_name);

        $test_name = '... but without a type cache none and the reason is logged';
        $ui_sys = null;
        $msg->log_test_only = true;
        $no_typ = type_lists::phrase_types($msg);
        $log_txt = $msg->log_test_txt;
        $is_ok = $msg->is_ok();
        $this->assertNull($no_typ, $test_name);
        $this->assertSame(self::PHRASE_TYPES_MISSING, $log_txt, $test_name);
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_set_user_profiles(): void
    {
        $test_name = 'the user profiles are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(user_profiles::NORMAL_ID, user_profiles::NORMAL, user_profiles::NORMAL_NAME);
        $typ_lst->set_user_profiles([$row], $msg);
        $typ_id = $typ_lst->usr_pro?->id(user_profiles::NORMAL);
        $this->assertSame(user_profiles::NORMAL_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_user_profiles([], $msg);
        $typ_all = $typ_lst->usr_pro?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_phrase_types(): void
    {
        $test_name = 'the phrase types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(phrase_types::NORMAL_ID, phrase_types::NORMAL, phrase_types::NORMAL_NAME);
        $typ_lst->set_phrase_types([$row], $msg);
        $typ_id = $typ_lst->phr_typ?->id(phrase_types::NORMAL);
        $this->assertSame(phrase_types::NORMAL_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_phrase_types([], $msg);
        $typ_all = $typ_lst->phr_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_formula_types(): void
    {
        $test_name = 'the formula types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(formula_types::CALC_ID, formula_types::CALC, formula_types::CALC_NAME);
        $typ_lst->set_formula_types([$row], $msg);
        $typ_id = $typ_lst->frm_typ?->id(formula_types::CALC);
        $this->assertSame(formula_types::CALC_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_formula_types([], $msg);
        $typ_all = $typ_lst->frm_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_formula_link_types(): void
    {
        $test_name = 'the formula link types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(
            formula_link_types::DEFAULT_ID,
            formula_link_types::DEFAULT,
            formula_link_types::DEFAULT_NAME);
        $typ_lst->set_formula_link_types([$row], $msg);
        $typ_id = $typ_lst->frm_lnk_typ?->id(formula_link_types::DEFAULT);
        $this->assertSame(formula_link_types::DEFAULT_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_formula_link_types([], $msg);
        $typ_all = $typ_lst->frm_lnk_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_view_types(): void
    {
        $test_name = 'the view types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(view_types::DEFAULT_ID, view_types::DEFAULT, view_types::DEFAULT_NAME);
        $typ_lst->set_view_types([$row], $msg);
        $typ_id = $typ_lst->msk_typ?->id(view_types::DEFAULT);
        $this->assertSame(view_types::DEFAULT_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_view_types([], $msg);
        $typ_all = $typ_lst->msk_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_view_styles(): void
    {
        $test_name = 'the view styles are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(view_styles::COL_SM_4_ID, view_styles::COL_SM_4, view_styles::COL_SM_4_NAME);
        $typ_lst->set_view_styles([$row], $msg);
        $typ_id = $typ_lst->msk_sty?->id(view_styles::COL_SM_4);
        $this->assertSame(view_styles::COL_SM_4_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_view_styles([], $msg);
        $typ_all = $typ_lst->msk_sty?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_view_link_types(): void
    {
        $test_name = 'the view link types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(
            view_link_types::MAIN_WORD_ID,
            view_link_types::MAIN_WORD,
            view_link_types::MAIN_WORD_NAME);
        $typ_lst->set_view_link_types([$row], $msg);
        $typ_id = $typ_lst->msk_lnk_typ?->id(view_link_types::MAIN_WORD);
        $this->assertSame(view_link_types::MAIN_WORD_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_view_link_types([], $msg);
        $typ_all = $typ_lst->msk_lnk_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_view_relation_types(): void
    {
        $test_name = 'the view relation types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(view_relation_types::ADD_ID, view_relation_types::ADD, view_relation_types::ADD_NAME);
        $typ_lst->set_view_relation_types([$row], $msg);
        $typ_id = $typ_lst->mrl_typ?->id(view_relation_types::ADD);
        $this->assertSame(view_relation_types::ADD_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_view_relation_types([], $msg);
        $typ_all = $typ_lst->mrl_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_component_types(): void
    {
        $test_name = 'the component types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(
            component_types::CALC_SHEET_ID,
            component_types::CALC_SHEET,
            component_types::CALC_SHEET_NAME);
        $typ_lst->set_component_types([$row], $msg);
        $typ_id = $typ_lst->cmp_typ?->id(component_types::CALC_SHEET);
        $this->assertSame(component_types::CALC_SHEET_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_component_types([], $msg);
        $typ_all = $typ_lst->cmp_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_component_link_types(): void
    {
        $test_name = 'the component link types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(
            component_link_types::ALWAYS_ID,
            component_link_types::ALWAYS,
            component_link_types::ALWAYS_NAME);
        $typ_lst->set_component_link_types([$row], $msg);
        $typ_id = $typ_lst->cmp_lnk_typ?->id(component_link_types::ALWAYS);
        $this->assertSame(component_link_types::ALWAYS_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_component_link_types([], $msg);
        $typ_all = $typ_lst->cmp_lnk_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_position_types(): void
    {
        $test_name = 'the position types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(position_types::BELOW_ID, position_types::BELOW, position_types::BELOW_NAME);
        $typ_lst->set_position_types([$row], $msg);
        $typ_id = $typ_lst->pos_typ?->id(position_types::BELOW);
        $this->assertSame(position_types::BELOW_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_position_types([], $msg);
        $typ_all = $typ_lst->pos_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_source_types(): void
    {
        $test_name = 'the source types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(source_types::XBRL_ID, source_types::XBRL, source_types::XBRL_NAME);
        $typ_lst->set_source_types([$row], $msg);
        $typ_id = $typ_lst->src_typ?->id(source_types::XBRL);
        $this->assertSame(source_types::XBRL_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_source_types([], $msg);
        $typ_all = $typ_lst->src_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_ref_types(): void
    {
        $test_name = 'the ref types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(
            ref_types::WIKIDATA_ID,
            ref_types::WIKIDATA,
            ref_types::WIKIDATA_NAME,
            ref_types::WIKIDATA_COM);
        $typ_lst->set_ref_types([$row], $msg);
        $typ_id = $typ_lst->ref_typ?->id(ref_types::WIKIDATA);
        $this->assertSame(ref_types::WIKIDATA_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_ref_types([], $msg);
        $typ_all = $typ_lst->ref_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_share_types(): void
    {
        $test_name = 'the share types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME);
        $typ_lst->set_share_types([$row], $msg);
        $typ_id = $typ_lst->shr_typ?->id(share_types::PUBLIC);
        $this->assertSame(share_types::PUBLIC_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_share_types([], $msg);
        $typ_all = $typ_lst->shr_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_protection_types(): void
    {
        $test_name = 'the protection types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(
            protection_types::NO_PROTECT_ID,
            protection_types::NO_PROTECT,
            protection_types::NO_PROTECT_NAME);
        $typ_lst->set_protection_types([$row], $msg);
        $typ_id = $typ_lst->ptc_typ?->id(protection_types::NO_PROTECT);
        $this->assertSame(protection_types::NO_PROTECT_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_protection_types([], $msg);
        $typ_all = $typ_lst->ptc_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_languages(): void
    {
        $test_name = 'the languages are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(
            languages::DEFAULT_ID,
            languages::DEFAULT,
            languages::DEFAULT_NAME,
            languages::DEFAULT_COM);
        $typ_lst->set_languages([$row], $msg);
        $typ_id = $typ_lst->lan?->id(languages::DEFAULT);
        $this->assertSame(languages::DEFAULT_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_languages([], $msg);
        $typ_all = $typ_lst->lan?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_language_forms(): void
    {
        $test_name = 'the language forms are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(language_forms::PLURAL_ID, language_forms::PLURAL, language_forms::PLURAL_NAME);
        $typ_lst->set_language_forms([$row], $msg);
        $typ_id = $typ_lst->lan_for?->id(language_forms::PLURAL);
        $this->assertSame(language_forms::PLURAL_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_language_forms([], $msg);
        $typ_all = $typ_lst->lan_for?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_verbs(): void
    {
        $test_name = 'the verbs are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(verbs::HAS_ID, verbs::HAS, verbs::HAS_NAME);
        $typ_lst->set_verbs([$row], $msg);
        $vrb_id = $typ_lst->vrb?->id(verbs::HAS);
        $this->assertSame(verbs::HAS_ID, $vrb_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_verbs([], $msg);
        $vrb_all = $typ_lst->vrb?->lst();
        $this->assertSame([], $vrb_all, $test_name);
    }

    public function test_set_sys_log_levels(): void
    {
        $test_name = 'the system log levels are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(sys_log_levels::DEBUG_ID, sys_log_levels::DEBUG, sys_log_levels::DEBUG_NAME);
        $typ_lst->set_sys_log_levels([$row], $msg);
        $typ_id = $typ_lst->sys_log_lvl?->id(sys_log_levels::DEBUG);
        $this->assertSame(sys_log_levels::DEBUG_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_sys_log_levels([], $msg);
        $typ_all = $typ_lst->sys_log_lvl?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_sys_log_statuum(): void
    {
        $test_name = 'the system log statuses are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(sys_log_statuum::OPEN_ID, sys_log_statuum::OPEN, sys_log_statuum::OPEN_NAME);
        $typ_lst->set_sys_log_statuum([$row], $msg);
        $typ_id = $typ_lst->sys_log_sta?->id(sys_log_statuum::OPEN);
        $this->assertSame(sys_log_statuum::OPEN_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_sys_log_statuum([], $msg);
        $typ_all = $typ_lst->sys_log_sta?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_job_types(): void
    {
        $test_name = 'the job types are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(job_types::VALUE_UPDATE_ID, job_types::VALUE_UPDATE, job_types::VALUE_UPDATE_NAME);
        $typ_lst->set_job_types([$row], $msg);
        $typ_id = $typ_lst->job_typ?->id(job_types::VALUE_UPDATE);
        $this->assertSame(job_types::VALUE_UPDATE_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_job_types([], $msg);
        $typ_all = $typ_lst->job_typ?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_job_statuum(): void
    {
        $test_name = 'the job statuses are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(job_statuum::STATUS_NEW_ID, job_statuum::STATUS_NEW, job_statuum::STATUS_NEW_NAME);
        $typ_lst->set_job_statuum([$row], $msg);
        $typ_id = $typ_lst->job_sta?->id(job_statuum::STATUS_NEW);
        $this->assertSame(job_statuum::STATUS_NEW_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_job_statuum([], $msg);
        $typ_all = $typ_lst->job_sta?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_change_action_list(): void
    {
        $test_name = 'the change actions are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(change_actions::ADD_ID, change_actions::ADD, change_actions::ADD_NAME);
        $typ_lst->set_change_action_list([$row], $msg);
        $typ_id = $typ_lst->cng_act?->id(change_actions::ADD);
        $this->assertSame(change_actions::ADD_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_change_action_list([], $msg);
        $typ_all = $typ_lst->cng_act?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_change_table_list(): void
    {
        $test_name = 'the change tables are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(change_tables::USER_ID, change_tables::USER, change_tables::USER_NAME);
        $typ_lst->set_change_table_list([$row], $msg);
        $typ_id = $typ_lst->cng_tbl?->id(change_tables::USER);
        $this->assertSame(change_tables::USER_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_change_table_list([], $msg);
        $typ_all = $typ_lst->cng_tbl?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_change_field_list(): void
    {
        $test_name = 'the change fields are set from the api json';
        $msg = new user_message();
        $typ_lst = new type_lists();
        $row = $this->type_row(
            change_fields::FLD_WORD_NAME_ID,
            change_fields::FLD_WORD_NAME,
            change_fields::FLD_WORD_NAME_DSP);
        $typ_lst->set_change_field_list([$row], $msg);
        $typ_id = $typ_lst->cng_fld?->id(change_fields::FLD_WORD_NAME);
        $this->assertSame(change_fields::FLD_WORD_NAME_ID, $typ_id, $test_name);

        $test_name = '... and an empty api json replaces them with an empty list';
        $typ_lst->set_change_field_list([], $msg);
        $typ_all = $typ_lst->cng_fld?->lst();
        $this->assertSame([], $typ_all, $test_name);
    }

    public function test_set_system_views_and_view_code_ids(): void
    {
        $test_name = 'the system views are set from the api json with their code id';
        $typ_lst = new type_lists();
        $row = $this->type_row(views::WORD_ID, views::WORD, views::WORD_NAME);
        $typ_lst->set_system_views([$row]);
        $msk_ids = $typ_lst->view_code_ids();
        $this->assertSame([views::WORD_ID => views::WORD], $msk_ids, $test_name);

        $test_name = '... and an empty api json no code id';
        $typ_lst->set_system_views([]);
        $msk_ids = $typ_lst->view_code_ids();
        $this->assertSame([], $msk_ids, $test_name);

        $test_name = 'a type list without system views has no view code id';
        $typ_lst = new type_lists();
        $msk_ids = $typ_lst->view_code_ids();
        $this->assertSame([], $msk_ids, $test_name);
    }

    public function test_get_view_by_id_and_get_view(): void
    {
        $test_name = 'a system view is found by its id';
        $typ_lst = new type_lists();
        $row = $this->type_row(views::WORD_ID, views::WORD, views::WORD_NAME);
        $typ_lst->set_system_views([$row]);
        $msk = $typ_lst->get_view_by_id(views::WORD_ID);
        $msk_name = $msk?->name();
        $this->assertSame(views::WORD_NAME, $msk_name, $test_name);

        $test_name = '... and by its code id';
        $msk = $typ_lst->get_view(views::WORD);
        $msk_name = $msk?->name();
        $this->assertSame(views::WORD_NAME, $msk_name, $test_name);

        $test_name = 'without system views no view is found by its id';
        $typ_lst = new type_lists();
        $msk = $typ_lst->get_view_by_id(views::WORD_ID);
        $this->assertNull($msk, $test_name);

        $test_name = '... and neither by its code id';
        $msk = $typ_lst->get_view(views::WORD);
        $this->assertNull($msk, $test_name);
    }

    public function test_get_html(): void
    {
        $test_name = 'without system views the page of a view is empty and the missing view is reported';
        $msg = new user_message();
        // the internal error is kept on the message instead of the system log, which needs the database
        $msg->log_test_only = true;
        $typ_lst = new type_lists();
        $html = $typ_lst->get_html(views::WORD, $msg);
        $log_txt = $msg->log_test_txt;
        $this->assertSame('', $html, $test_name);
        $this->assertSame(self::VIEW_WORD_MISSING, $log_txt, $test_name);
    }

    public function test_set_system_phrases(): void
    {
        $test_name = 'the system phrases are set from the api json';
        $typ_lst = new type_lists();
        $row = [
            json_fields::OBJECT_CLASS => json_fields::CLASS_WORD,
            json_fields::ID => word_names::ZH_ID,
            json_fields::NAME => word_names::ZH,
        ];
        $typ_lst->set_system_phrases([$row]);
        $phr_names = $typ_lst->phr_sys?->lst_key();
        $this->assertSame([word_names::ZH_ID => word_names::ZH], $phr_names, $test_name);

        $test_name = '... and without phrases an empty list';
        $typ_lst->set_system_phrases();
        $phr_names = $typ_lst->phr_sys?->lst_key();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_set_system_formulas(): void
    {
        $test_name = 'the system formulas are set from the api json';
        $typ_lst = new type_lists();
        $row = [
            json_fields::ID => formulas::INCREASE_ID,
            json_fields::NAME => formulas::INCREASE,
        ];
        $typ_lst->set_system_formulas([$row]);
        $frm_names = $typ_lst->frm_sys?->lst_key();
        $this->assertSame([formulas::INCREASE_ID => formulas::INCREASE], $frm_names, $test_name);

        $test_name = '... and an empty api json sets an empty list';
        $typ_lst->set_system_formulas([]);
        $frm_names = $typ_lst->frm_sys?->lst_key();
        $this->assertSame([], $frm_names, $test_name);
    }

    /**
     * @param int $id the database id of the type
     * @param string $code_id the code id of the type
     * @param string $name the name of the type that is shown to the user
     * @param string $com the description of the type, which a ref type and a language always have
     * @return array the type as one row of the type list api json
     */
    private function type_row(int $id, string $code_id, string $name, string $com = ''): array
    {
        return [
            json_fields::ID => $id,
            json_fields::CODE_ID => $code_id,
            json_fields::NAME => $name,
            json_fields::DESCRIPTION => $com,
        ];
    }
}
