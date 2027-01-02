<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_type;
use Zukunft\ZukunftCom\main\php\cfg\component\position_type;
use Zukunft\ZukunftCom\main\php\cfg\component\view_style;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_status;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_id_object_non_sandbox;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\language_form;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range_db;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_db;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status;
use Zukunft\ZukunftCom\main\php\cfg\system\job_type;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_db;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_level;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_link_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_db;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the db field names that each backend class names by a function, e.g. the name field of a word,
 * so that a generic sql builder can use the field of each class
 */
final class CfgFieldNameTest extends TestCase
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

    public function test_name_field_of_types(): void
    {
        $test_name = 'a type is named by the type name field';
        $typ = new type_object();
        $fld = $typ->name_field();
        $this->assertSame(type_object::FLD_NAME, $fld, $test_name);

        $test_name = 'a type is not named by the status name field';
        $fld = $typ->name_field();
        $this->assertNotSame(job_status::FLD_NAME, $fld, $test_name);

        $test_name = 'a job status is named by the status name field';
        $job_sta = new job_status();
        $fld = $job_sta->name_field();
        $this->assertSame(job_status::FLD_NAME, $fld, $test_name);

        $test_name = 'a job status is not named by the type name field';
        $fld = $job_sta->name_field();
        $this->assertNotSame(type_object::FLD_NAME, $fld, $test_name);

        $test_name = 'a log status is named by the status name field';
        $log_sta = new sys_log_status();
        $fld = $log_sta->name_field();
        $this->assertSame(sys_log_status::FLD_NAME, $fld, $test_name);

        $test_name = 'a log status is not named by the type name field';
        $fld = $log_sta->name_field();
        $this->assertNotSame(type_object::FLD_NAME, $fld, $test_name);

        $test_name = 'a cache status is named by the status name field';
        $dbc_sta = new db_cache_status();
        $fld = $dbc_sta->name_field();
        $this->assertSame(db_cache_status::FLD_NAME, $fld, $test_name);

        $test_name = 'a cache status is not named by the type name field';
        $fld = $dbc_sta->name_field();
        $this->assertNotSame(type_object::FLD_NAME, $fld, $test_name);
    }

    public function test_name_field_of_log_and_user_types(): void
    {
        $test_name = 'a log function is named by its own name field';
        $log_fnc = new sys_log_function();
        $fld = $log_fnc->name_field();
        $this->assertSame(sys_log_function::FLD_NAME, $fld, $test_name);

        $test_name = 'a log function is not named by the log level name field';
        $fld = $log_fnc->name_field();
        $this->assertNotSame(sys_log_level::FLD_NAME, $fld, $test_name);

        $test_name = 'a log level is named by its own name field';
        $log_typ = new sys_log_level();
        $fld = $log_typ->name_field();
        $this->assertSame(sys_log_level::FLD_NAME, $fld, $test_name);

        $test_name = 'a log level is not named by the log function name field';
        $fld = $log_typ->name_field();
        $this->assertNotSame(sys_log_function::FLD_NAME, $fld, $test_name);

        $test_name = 'a user profile is named by its own name field';
        $usr_prf = new user_profile();
        $fld = $usr_prf->name_field();
        $this->assertSame(user_profile::FLD_NAME, $fld, $test_name);

        $test_name = 'a user profile is not named by the user status name field';
        $fld = $usr_prf->name_field();
        $this->assertNotSame(user_status::FLD_NAME, $fld, $test_name);

        $test_name = 'a user status is named by its own name field';
        $usr_sta = new user_status();
        $fld = $usr_sta->name_field();
        $this->assertSame(user_status::FLD_NAME, $fld, $test_name);

        $test_name = 'a user status is not named by the user profile name field';
        $fld = $usr_sta->name_field();
        $this->assertNotSame(user_profile::FLD_NAME, $fld, $test_name);
    }

    public function test_name_field_of_language_and_style_types(): void
    {
        $test_name = 'a language is named by its own name field';
        $lan = new language();
        $fld = $lan->name_field();
        $this->assertSame(language::FLD_NAME, $fld, $test_name);

        $test_name = 'a language is not named by the language form name field';
        $fld = $lan->name_field();
        $this->assertNotSame(language_form::FLD_NAME, $fld, $test_name);

        $test_name = 'a language form is named by its own name field';
        $lan_for = new language_form();
        $fld = $lan_for->name_field();
        $this->assertSame(language_form::FLD_NAME, $fld, $test_name);

        $test_name = 'a language form is not named by the language name field';
        $fld = $lan_for->name_field();
        $this->assertNotSame(language::FLD_NAME, $fld, $test_name);

        $test_name = 'a view style is named by its own name field';
        $style = new view_style();
        $fld = $style->name_field();
        $this->assertSame(view_style::FLD_NAME, $fld, $test_name);

        $test_name = 'a view style is not named by the type name field';
        $fld = $style->name_field();
        $this->assertNotSame(type_object::FLD_NAME, $fld, $test_name);
    }

    public function test_name_field_of_change_log_types(): void
    {
        $test_name = 'a change table is named by its own name field';
        $tbl = new change_table();
        $fld = $tbl->name_field();
        $this->assertSame(change_table::FLD_NAME, $fld, $test_name);

        $test_name = 'a change table is not named by the change field name field';
        $fld = $tbl->name_field();
        $this->assertNotSame(change_field::FLD_NAME, $fld, $test_name);

        $test_name = 'a change field is named by its own name field';
        $typ = new change_field();
        $fld = $typ->name_field();
        $this->assertSame(change_field::FLD_NAME, $fld, $test_name);

        $test_name = 'a change field is not named by the change table name field';
        $fld = $typ->name_field();
        $this->assertNotSame(change_table::FLD_NAME, $fld, $test_name);

        $test_name = 'a change action is named by its own name field';
        $act = new change_action();
        $fld = $act->name_field();
        $this->assertSame(change_action::FLD_NAME, $fld, $test_name);

        $test_name = 'a change action is not named by the change table name field';
        $fld = $act->name_field();
        $this->assertNotSame(change_table::FLD_NAME, $fld, $test_name);
    }

    public function test_name_field_of_phrases_and_terms(): void
    {
        $test_name = 'a word is named by the word name field';
        $usr = new user();
        $wrd = new word($usr);
        $fld = $wrd->name_field();
        $this->assertSame(word_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a word is not named by the triple name field';
        $fld = $wrd->name_field();
        $this->assertNotSame(triple_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a triple is named by the triple name field';
        $trp = new triple($usr);
        $fld = $trp->name_field();
        $this->assertSame(triple_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a triple is not named by the word name field';
        $fld = $trp->name_field();
        $this->assertNotSame(word_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a phrase is named by the phrase name field';
        $phr = new phrase($usr);
        $fld = $phr->name_field();
        $this->assertSame(phrase::FLD_NAME, $fld, $test_name);

        $test_name = 'a phrase is not named by the word name field';
        $fld = $phr->name_field();
        $this->assertNotSame(word_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a term is named by the term name field';
        $trm = new term($usr);
        $fld = $trm->name_field();
        $this->assertSame(term::FLD_NAME, $fld, $test_name);

        $test_name = 'a term is not named by the phrase name field';
        $fld = $trm->name_field();
        $this->assertNotSame(phrase::FLD_NAME, $fld, $test_name);

        $test_name = 'a verb is named by the verb name field';
        $vrb = new verb();
        $fld = $vrb->name_field();
        $this->assertSame(verb_db::FLD_NAME, $fld, $test_name);

        $test_name = 'a verb is not named by the triple name field';
        $fld = $vrb->name_field();
        $this->assertNotSame(triple_fields::FLD_NAME, $fld, $test_name);
    }

    public function test_name_field_of_named_objects(): void
    {
        $test_name = 'a source is named by the source name field';
        $usr = new user();
        $src = new source($usr);
        $fld = $src->name_field();
        $this->assertSame(source_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a source is not named by the word name field';
        $fld = $src->name_field();
        $this->assertNotSame(word_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a formula is named by the formula name field';
        $frm = new formula($usr);
        $fld = $frm->name_field();
        $this->assertSame(formula_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a formula is not named by the term name field';
        $fld = $frm->name_field();
        $this->assertNotSame(term::FLD_NAME, $fld, $test_name);

        $test_name = 'a component is named by the component name field';
        $cmp = new component($usr);
        $fld = $cmp->name_field();
        $this->assertSame(component_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a component is not named by the view name field';
        $fld = $cmp->name_field();
        $this->assertNotSame(view_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a view is named by the view name field';
        $msk = new view($usr);
        $fld = $msk->name_field();
        $this->assertSame(view_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a view is not named by the component name field';
        $fld = $msk->name_field();
        $this->assertNotSame(component_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a group is named by the group name field';
        $grp = new group($usr);
        $fld = $grp->name_field();
        $this->assertSame(group_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a group is not named by the phrase name field';
        $fld = $grp->name_field();
        $this->assertNotSame(phrase::FLD_NAME, $fld, $test_name);
    }

    public function test_name_field_of_links(): void
    {
        $test_name = 'a ref has no name field';
        $usr = new user();
        $ref = new ref($usr);
        $fld = $ref->name_field();
        $this->assertSame('', $fld, $test_name);

        $test_name = 'a ref is not named by its source';
        $fld = $ref->name_field();
        $this->assertNotSame(source_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a component link has no name field';
        $cmp_lnk = new component_link($usr);
        $fld = $cmp_lnk->name_field();
        $this->assertSame('', $fld, $test_name);

        $test_name = 'a component link is not named by its component';
        $fld = $cmp_lnk->name_field();
        $this->assertNotSame(component_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a formula link has no name field';
        $frm_lnk = new formula_link($usr);
        $fld = $frm_lnk->name_field();
        $this->assertSame('', $fld, $test_name);

        $test_name = 'a formula link is not named by its formula';
        $fld = $frm_lnk->name_field();
        $this->assertNotSame(formula_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a view relation has no name field';
        $mrl = new view_relation($usr);
        $fld = $mrl->name_field();
        $this->assertSame('', $fld, $test_name);

        $test_name = 'a view relation is not named by its views';
        $fld = $mrl->name_field();
        $this->assertNotSame(view_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a term view link has no name field';
        $trm_msk = new term_view($usr);
        $fld = $trm_msk->name_field();
        $this->assertSame('', $fld, $test_name);

        $test_name = 'a term view link is not named by its term';
        $fld = $trm_msk->name_field();
        $this->assertNotSame(term::FLD_NAME, $fld, $test_name);
    }

    public function test_name_field_of_system_objects(): void
    {
        $test_name = 'an ip range is named by its key';
        $ipr = new ip_range();
        $fld = $ipr->name_field();
        $this->assertSame(ip_range_db::FLD_KEY, $fld, $test_name);

        $test_name = 'an ip range is not named by its id';
        $fld = $ipr->name_field();
        $this->assertNotSame(ip_range_db::FLD_ID, $fld, $test_name);

        $test_name = 'a cache entry is named by its type';
        $cac = new db_cache(new user());
        $fld = $cac->name_field();
        $this->assertSame(db_cache_db::FLD_TYPE, $fld, $test_name);

        $test_name = 'a cache entry is not named by its id';
        $fld = $cac->name_field();
        $this->assertNotSame(db_cache_db::FLD_ID, $fld, $test_name);

        $test_name = 'a cached page is named by its url';
        $cac_page = new db_cache_page();
        $fld = $cac_page->name_field();
        $this->assertSame(db_cache_page::FLD_URL, $fld, $test_name);

        $test_name = 'a cached page is not named by the cache type';
        $fld = $cac_page->name_field();
        $this->assertNotSame(db_cache_db::FLD_TYPE, $fld, $test_name);

        $test_name = 'a log entry has no name field';
        $slg = new sys_log();
        $fld = $slg->name_field();
        $this->assertSame('', $fld, $test_name);

        $test_name = 'a log entry is not named by its function';
        $fld = $slg->name_field();
        $this->assertNotSame(sys_log_function::FLD_NAME, $fld, $test_name);
    }

    public function test_name_field_of_sandbox_base(): void
    {
        $test_name = 'the sandbox base object has no name field, which is logged as error';
        global $sys;
        $this->sandbox_base()->name_field();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the name field of the sandbox base object names the class that misses the overwrite';
        $fld = $this->sandbox_base()->name_field();
        $this->assertStringContainsString(sandbox::class, $fld, $test_name);
    }

    public function test_name_field_of_named_link_base(): void
    {
        $test_name = 'the named link base object has no name field, which is logged as warning';
        global $sys;
        $this->named_link_base()->name_field();
        $err_cnt = $sys->errors;
        $log_cnt = $sys->log_dropped;
        $this->assertSame(0, $err_cnt, $test_name);
        $this->assertSame(1, $log_cnt, $test_name);

        $test_name = 'the name field of the named link base object names the class that misses the overwrite';
        $fld = $this->named_link_base()->name_field();
        $this->assertStringContainsString(sandbox_link_named::class, $fld, $test_name);
    }

    public function test_name_field_of_value(): void
    {
        $test_name = 'a value has no name field, which is logged as error';
        global $sys;
        $val = new value(new user());
        $val->name_field();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the name field of a value names the class that misses the overwrite';
        $fld = $val->name_field();
        $this->assertStringContainsString(value::class, $fld, $test_name);
    }

    public function test_id_field(): void
    {
        $test_name = 'a word is stored with the word id';
        $usr = new user();
        $wrd = new word($usr);
        $fld = $wrd->id_field();
        $this->assertSame(word_fields::FLD_ID, $fld, $test_name);

        $test_name = 'a word is not stored with the phrase id';
        $fld = $wrd->id_field();
        $this->assertNotSame(phrase::FLD_ID, $fld, $test_name);

        $test_name = 'a verb is stored with the verb id';
        $vrb = new verb();
        $fld = $vrb->id_field();
        $this->assertSame(verb_db::FLD_ID, $fld, $test_name);

        $test_name = 'a phrase is identified by the phrase id';
        $phr = new phrase($usr);
        $fld = $phr->id_field();
        $this->assertSame(phrase::FLD_ID, $fld, $test_name);

        $test_name = 'a term is identified by the term id';
        $trm = new term($usr);
        $fld = $trm->id_field();
        $this->assertSame(term::FLD_ID, $fld, $test_name);

        $test_name = 'a phrase is not identified by the word id';
        $fld = $phr->id_field();
        $this->assertNotSame(word_fields::FLD_ID, $fld, $test_name);

        $test_name = 'a group is stored with the group id';
        $grp = new group($usr);
        $fld = $grp->id_field();
        $this->assertSame(group_fields::FLD_ID, $fld, $test_name);

        $test_name = 'a group is not stored with the phrase id';
        $fld = $grp->id_field();
        $this->assertNotSame(phrase::FLD_ID, $fld, $test_name);
    }

    public function test_id_field_of_system_objects(): void
    {
        $test_name = 'an ip range is stored with its id';
        $ipr = new ip_range();
        $fld = $ipr->id_field();
        $this->assertSame(ip_range_db::FLD_ID, $fld, $test_name);

        $test_name = 'an ip range is not stored with its key';
        $fld = $ipr->id_field();
        $this->assertNotSame(ip_range_db::FLD_KEY, $fld, $test_name);

        $test_name = 'a job is stored with the job id';
        $job = new job(new user());
        $fld = $job->id_field();
        $this->assertSame(job_db::FLD_ID, $fld, $test_name);

        $test_name = 'a job is not stored with its type id';
        $fld = $job->id_field();
        $this->assertNotSame(job_type::FLD_ID, $fld, $test_name);

        $test_name = 'a log entry is stored with the log id';
        $slg = new sys_log();
        $fld = $slg->id_field();
        $this->assertSame(sys_log_db::FLD_ID, $fld, $test_name);

        $test_name = 'a log entry is not stored with the job id';
        $fld = $slg->id_field();
        $this->assertNotSame(job_db::FLD_ID, $fld, $test_name);

        $test_name = 'a cache type is stored with the type id';
        $dbc_typ = new db_cache_type();
        $fld = $dbc_typ->id_field();
        $this->assertSame(db_cache_type::FLD_ID, $fld, $test_name);

        $test_name = 'a cache type is not stored with the status id';
        $fld = $dbc_typ->id_field();
        $this->assertNotSame(db_cache_status::FLD_ID, $fld, $test_name);

        $test_name = 'a cache status is stored with the status id';
        $dbc_sta = new db_cache_status();
        $fld = $dbc_sta->id_field();
        $this->assertSame(db_cache_status::FLD_ID, $fld, $test_name);

        $test_name = 'a cache status is not stored with the type id';
        $fld = $dbc_sta->id_field();
        $this->assertNotSame(db_cache_type::FLD_ID, $fld, $test_name);
    }

    public function test_id_field_of_value(): void
    {
        $test_name = 'a value of up to four phrases is stored with the phrase ids of the prime key';
        $usr = new user();
        $grp = CfgSandboxFixture::group($usr, [words::MATH_ID, word_names::CONST_ID]);
        $val = new value($usr, null, $grp);
        $fld_lst = $val->id_field();
        $key_lst = array_column(value::FLD_KEY_PRIME, 0);
        $this->assertSame($key_lst, $fld_lst, $test_name);

        $test_name = 'a value of more phrases is stored with the group id';
        $phr_ids = [words::MATH_ID, words::TIME_ID, words::DAY_ID, words::WEEK_ID, words::SECOND_ID];
        $grp = CfgSandboxFixture::group($usr, $phr_ids);
        $val = new value($usr, null, $grp);
        $fld = $val->id_field();
        $this->assertSame(group_fields::FLD_ID, $fld, $test_name);
    }

    public function test_all_sandbox_fields_of_phrases(): void
    {
        $test_name = 'the sandbox fields of a word are the fields a user can change';
        $usr = new user();
        $wrd = new word($usr);
        $fld_lst = $wrd->all_sandbox_fields();
        $this->assertSame(word_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the word id is no sandbox field, because it is the key of the row';
        $fld_lst = $wrd->all_sandbox_fields();
        $this->assertNotContains(word_fields::FLD_ID, $fld_lst, $test_name);

        $test_name = 'the sandbox fields of a triple are the fields a user can change';
        $trp = new triple($usr);
        $fld_lst = $trp->all_sandbox_fields();
        $this->assertSame(triple_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the from phrase is no sandbox field, because another from phrase means another triple';
        $fld_lst = $trp->all_sandbox_fields();
        $this->assertNotContains(triple_fields::FLD_FROM, $fld_lst, $test_name);

        $test_name = 'the sandbox fields of a group are the fields a user can change';
        $grp = new group($usr);
        $fld_lst = $grp->all_sandbox_fields();
        $this->assertSame(group_db::ALL_SANDBOX_FLD_NAMES, $fld_lst, $test_name);

        $test_name = 'the group id is no sandbox field, because it is the key of the row';
        $fld_lst = $grp->all_sandbox_fields();
        $this->assertNotContains(group_fields::FLD_ID, $fld_lst, $test_name);

        $test_name = 'the sandbox fields of a value are the fields a user can change';
        $val = new value($usr);
        $fld_lst = $val->all_sandbox_fields();
        $this->assertSame(value::ALL_SANDBOX_FLD_NAMES, $fld_lst, $test_name);

        $test_name = 'the group of a value is no sandbox field, because it is the key of the row';
        $fld_lst = $val->all_sandbox_fields();
        $this->assertNotContains(group_fields::FLD_ID, $fld_lst, $test_name);
    }

    public function test_all_sandbox_fields_of_named_objects(): void
    {
        $test_name = 'the sandbox fields of a source are the fields a user can change';
        $usr = new user();
        $src = new source($usr);
        $fld_lst = $src->all_sandbox_fields();
        $this->assertSame(source_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the source id is no sandbox field, because it is the key of the row';
        $fld_lst = $src->all_sandbox_fields();
        $this->assertNotContains(source_fields::FLD_ID, $fld_lst, $test_name);

        $test_name = 'the sandbox fields of a formula are the fields a user can change';
        $frm = new formula($usr);
        $fld_lst = $frm->all_sandbox_fields();
        $this->assertSame(formula_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the formula id is no sandbox field, because it is the key of the row';
        $fld_lst = $frm->all_sandbox_fields();
        $this->assertNotContains(formula_fields::FLD_ID, $fld_lst, $test_name);

        $test_name = 'the sandbox fields of a component are the fields a user can change';
        $cmp = new component($usr);
        $fld_lst = $cmp->all_sandbox_fields();
        $this->assertSame(component_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the component id is no sandbox field, because it is the key of the row';
        $fld_lst = $cmp->all_sandbox_fields();
        $this->assertNotContains(component_fields::FLD_ID, $fld_lst, $test_name);

        $test_name = 'the sandbox fields of a view are the fields a user can change';
        $msk = new view($usr);
        $fld_lst = $msk->all_sandbox_fields();
        $this->assertSame(view_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the view id is no sandbox field, because it is the key of the row';
        $fld_lst = $msk->all_sandbox_fields();
        $this->assertNotContains(view_fields::FLD_ID, $fld_lst, $test_name);

        $test_name = 'the sandbox fields of a component link are the fields a user can change';
        $cmp_lnk = new component_link($usr);
        $fld_lst = $cmp_lnk->all_sandbox_fields();
        $this->assertSame(component_link::ALL_SANDBOX_FLD_NAMES, $fld_lst, $test_name);

        $test_name = 'the view is no sandbox field, because another view means another component link';
        $fld_lst = $cmp_lnk->all_sandbox_fields();
        $this->assertNotContains(view_fields::FLD_ID, $fld_lst, $test_name);
    }

    public function test_link_fields_of_component_link(): void
    {
        $test_name = 'a component link is from the view';
        $cmp_lnk = new component_link(new user());
        $fld = $cmp_lnk->from_field();
        $this->assertSame(view_fields::FLD_ID, $fld, $test_name);

        $test_name = 'a component link is not from the component';
        $fld = $cmp_lnk->from_field();
        $this->assertNotSame(component::FLD_ID, $fld, $test_name);

        $test_name = 'a component link is to the component';
        $fld = $cmp_lnk->to_field();
        $this->assertSame(component::FLD_ID, $fld, $test_name);

        $test_name = 'a component link is not to the view';
        $fld = $cmp_lnk->to_field();
        $this->assertNotSame(view_fields::FLD_ID, $fld, $test_name);

        $test_name = 'the type of a component link is the component link type';
        $fld = $cmp_lnk->type_field();
        $this->assertSame(component_link_type::FLD_ID, $fld, $test_name);

        $test_name = 'the type of a component link is not its position type';
        $fld = $cmp_lnk->type_field();
        $this->assertNotSame(position_type::FLD_ID, $fld, $test_name);
    }

    public function test_link_fields_of_formula_link(): void
    {
        $test_name = 'a formula link is from the formula';
        $frm_lnk = new formula_link(new user());
        $fld = $frm_lnk->from_field();
        $this->assertSame(formula_fields::FLD_ID, $fld, $test_name);

        $test_name = 'a formula link is not from the phrase';
        $fld = $frm_lnk->from_field();
        $this->assertNotSame(phrase::FLD_ID, $fld, $test_name);

        $test_name = 'a formula link is to the phrase';
        $fld = $frm_lnk->to_field();
        $this->assertSame(phrase::FLD_ID, $fld, $test_name);

        $test_name = 'a formula link is not to the formula';
        $fld = $frm_lnk->to_field();
        $this->assertNotSame(formula_fields::FLD_ID, $fld, $test_name);

        $test_name = 'the type of a formula link is the formula link type';
        $fld = $frm_lnk->type_field();
        $this->assertSame(formula_link_type::FLD_ID, $fld, $test_name);

        $test_name = 'the type of a formula link is not the type of its formula';
        $fld = $frm_lnk->type_field();
        $this->assertNotSame(formula_fields::FLD_TYPE, $fld, $test_name);
    }

    public function test_link_fields_of_view_relation(): void
    {
        $test_name = 'a view relation is from the parent view';
        $mrl = new view_relation(new user());
        $fld = $mrl->from_field();
        $this->assertSame(view_relation_db::FLD_PARENT, $fld, $test_name);

        $test_name = 'a view relation is not from the child view';
        $fld = $mrl->from_field();
        $this->assertNotSame(view_relation_db::FLD_CHILD, $fld, $test_name);

        $test_name = 'a view relation is to the child view';
        $fld = $mrl->to_field();
        $this->assertSame(view_relation_db::FLD_CHILD, $fld, $test_name);

        $test_name = 'a view relation is not to the parent view';
        $fld = $mrl->to_field();
        $this->assertNotSame(view_relation_db::FLD_PARENT, $fld, $test_name);

        $test_name = 'the type of a view relation is the view relation type';
        $fld = $mrl->type_field();
        $this->assertSame(view_relation_type::FLD_ID, $fld, $test_name);

        $test_name = 'the type of a view relation is not the type of its views';
        $fld = $mrl->type_field();
        $this->assertNotSame(view_fields::FLD_TYPE, $fld, $test_name);
    }

    public function test_link_fields_of_term_view(): void
    {
        $test_name = 'a term view link is from the view';
        $trm_msk = new term_view(new user());
        $fld = $trm_msk->from_field();
        $this->assertSame(view_fields::FLD_ID, $fld, $test_name);

        $test_name = 'a term view link is not from the term';
        $fld = $trm_msk->from_field();
        $this->assertNotSame(term::FLD_ID, $fld, $test_name);

        $test_name = 'a term view link is to the term';
        $fld = $trm_msk->to_field();
        $this->assertSame(term::FLD_ID, $fld, $test_name);

        $test_name = 'a term view link is not to the view';
        $fld = $trm_msk->to_field();
        $this->assertNotSame(view_fields::FLD_ID, $fld, $test_name);

        $test_name = 'the type of a term view link is the view link type';
        $fld = $trm_msk->type_field();
        $this->assertSame(view_link_type::FLD_ID, $fld, $test_name);

        $test_name = 'the type of a term view link is not the type of its view';
        $fld = $trm_msk->type_field();
        $this->assertNotSame(view_fields::FLD_TYPE, $fld, $test_name);
    }

    public function test_key_field_of_non_sandbox_base(): void
    {
        $test_name = 'the non sandbox base object has no key field, which is logged as error';
        global $sys;
        $this->non_sandbox_base()->key_field();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the key field of the non sandbox base object is empty';
        $fld = $this->non_sandbox_base()->key_field();
        $this->assertSame('', $fld, $test_name);
    }

    /**
     * @return sandbox the base object of the sandbox objects, which only a child gives a name field
     */
    private function sandbox_base(): sandbox
    {
        return new sandbox(new user());
    }

    /**
     * @return sandbox_link_named the base object of the named links, which only a child gives a name field
     */
    private function named_link_base(): sandbox_link_named
    {
        return new sandbox_link_named(new user());
    }

    /**
     * @return db_id_object_non_sandbox the base object of the objects without sandbox, which only a child gives a key
     */
    private function non_sandbox_base(): db_id_object_non_sandbox
    {
        return new db_id_object_non_sandbox();
    }

}
