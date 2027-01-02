<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\change_log_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;

final class WebChangeLogListTest extends TestCase
{
    // the row id of the table user_words in db_code_links/change_tables.csv, which has no const
    private const int TABLE_WORD_USR_ID = 28;
    // the ids of the changed fields in the field cache of this test
    private const int FIELD_IMPACT_ID = 1;
    private const int FIELD_DESCRIPTION_ID = 2;
    // the code id of a changed field is the table id followed by the field name
    private const string FIELD_IMPACT_CODE_ID = change_tables::WORD_ID . fields::FLD_IMPACT;
    private const string FIELD_DESCRIPTION_CODE_ID = change_tables::WORD_ID . fields::FLD_DESCRIPTION;
    // the changed fields of the word changes without and with the admin-only field
    private const array FIELDS_WITHOUT_ADMIN = [fields::FLD_DESCRIPTION];
    private const array FIELDS_ALL = [fields::FLD_IMPACT, fields::FLD_DESCRIPTION];
    // three word changes, one of them of the user sandbox, and one triple change
    private const array CHANGES_BY_TYPE = [
        change_tables::WORD => 3,
        change_tables::TRIPLE => 1,
    ];

    // the changes of the word Pi in the word table and in the user sandbox table of words
    private const int CHANGES_OF_PI = 2;
    // the text of the change that has added the description of Pi with the message id of the translator of this test
    private const string ADDED_PI_COM = msg_id::LOG_ADD->value . ' "' . word_names::PI_COM . '"';
    // the start of a table cell, which only a change row has and not the header
    private const string CELL = '<' . html_base::TD . '>';
    // the header of the type column with the message id of the translator of this test
    private const string HEAD_TYPE = msg_id::CHANGE_LOG_TBL_TYPE->value;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr, $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $this->previousSys = $sys ?? null;
        $this->set_type_cache();
        // a translator that keeps the table name, so that the type of a changed object is its standard table name,
        // and that shows the message id and the field, so that no text depends on a language
        $mtr = new class {
            public function text_db_table(string $tbl): string
            {
                return $tbl;
            }

            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }

            public function text_db_field(string $fld, string $lan = ''): string
            {
                return $fld;
            }
        };
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr, $sys;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
        $sys = $this->previousSys;
    }

    public function test_filter_admin_fields(): void
    {
        $test_name = 'a user who is not logged in sees no change of an admin-only field';
        $chg_lst = $this->word_changes();
        $flt_lst = $chg_lst->filter_admin_fields(null);
        $fld_names = $this->fields($flt_lst);
        $this->assertSame(self::FIELDS_WITHOUT_ADMIN, $fld_names, $test_name);

        $test_name = 'a normal user sees no change of an admin-only field';
        $usr = $this->user(users::SYSTEM_TEST_NORMAL_ID, user_profiles::NORMAL_ID);
        $flt_lst = $chg_lst->filter_admin_fields($usr);
        $fld_names = $this->fields($flt_lst);
        $this->assertSame(self::FIELDS_WITHOUT_ADMIN, $fld_names, $test_name);

        $test_name = 'an admin sees the changes of the admin-only fields too';
        $usr = $this->user(users::SYSTEM_TEST_ADMIN_ID, user_profiles::ADMIN_ID);
        $flt_lst = $chg_lst->filter_admin_fields($usr);
        $fld_names = $this->fields($flt_lst);
        $this->assertSame(self::FIELDS_ALL, $fld_names, $test_name);
    }

    public function test_split_by_object_type(): void
    {
        $test_name = 'the changes are split by the type of the changed object';
        $chg_lst = $this->word_changes();
        $chg_lst->add_obj($this->change(change_tables::TRIPLE_ID, self::FIELD_DESCRIPTION_ID), true);
        $chg_lst->add_obj($this->change(self::TABLE_WORD_USR_ID, self::FIELD_DESCRIPTION_ID), true);
        $lst_by_typ = $chg_lst->split_by_object_type();
        $cnt_by_typ = $this->counts($lst_by_typ);
        $this->assertSame(self::CHANGES_BY_TYPE, $cnt_by_typ, $test_name);

        $test_name = 'an empty change log has no object type';
        $chg_lst = new change_log_list();
        $lst_by_typ = $chg_lst->split_by_object_type();
        $this->assertSame([], $lst_by_typ, $test_name);
    }

    public function test_filter(): void
    {
        $test_name = 'the changes of a word include the changes of its user sandbox rows';
        global $sys;
        $sys = $this->backend_change_tables();
        $chg_lst = new change_log_list();
        $chg_lst->add_obj($this->row_change(change_tables::WORD_ID, word_names::PI_ID), true);
        $chg_lst->add_obj($this->row_change(self::TABLE_WORD_USR_ID, word_names::PI_ID), true);
        $chg_lst->add_obj($this->row_change(change_tables::WORD_ID, word_names::MATH_ID), true);
        $chg_lst->add_obj($this->row_change(change_tables::TRIPLE_ID, word_names::PI_ID), true);
        $flt_lst = $chg_lst->filter($this->word(word_names::PI_ID));
        $cnt = $flt_lst->count();
        $this->assertSame(self::CHANGES_OF_PI, $cnt, $test_name);

        $test_name = 'a word without changes has no change';
        $flt_lst = $chg_lst->filter($this->word(word_names::CITY_ID));
        $cnt = $flt_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_head(): void
    {
        $test_name = 'only the first change is kept';
        $chg_lst = $this->word_changes();
        $head_lst = $chg_lst->head(1);
        $fld_names = $this->fields($head_lst);
        $this->assertSame([fields::FLD_IMPACT], $fld_names, $test_name);

        $test_name = 'a limit of zero keeps no change';
        $head_lst = $chg_lst->head(0);
        $cnt = $head_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_load_fallback(): void
    {
        $test_name = 'an empty change log uses the fallback of the last changes';
        $chg_lst = new change_log_list();
        $is_fallback = $chg_lst->load_fallback();
        $this->assertTrue($is_fallback, $test_name);

        $test_name = 'a change log with changes keeps its changes';
        $chg_lst = $this->word_changes();
        $is_fallback = $chg_lst->load_fallback();
        $this->assertFalse($is_fallback, $test_name);
    }

    public function test_dsp(): void
    {
        $test_name = 'the change log shows the text of each change';
        $chg_lst = new change_log_list();
        $chg_lst->add_obj($this->pi_description_change(), true);
        $txt = $chg_lst->dsp();
        $this->assertStringContainsString(self::ADDED_PI_COM, $txt, $test_name);

        $test_name = 'an empty change log shows no change';
        $chg_lst = new change_log_list();
        $txt = $chg_lst->dsp();
        $this->assertSame('', $txt, $test_name);
    }

    public function test_tbl(): void
    {
        $test_name = 'the change table shows the new value of each change';
        $chg_lst = new change_log_list();
        $chg_lst->add_obj($this->pi_description_change(), true);
        $tbl = $chg_lst->tbl();
        $this->assertStringContainsString(word_names::PI_COM, $tbl, $test_name);

        $test_name = 'an empty change table has no row of a change';
        $chg_lst = new change_log_list();
        $tbl = $chg_lst->tbl();
        $this->assertStringNotContainsString(self::CELL, $tbl, $test_name);
    }

    public function test_tbl_when_who_what(): void
    {
        $test_name = 'a table of the changes of more than one object type has a type column';
        $chg_lst = new change_log_list();
        $chg_lst->add_obj($this->pi_description_change(), true);
        $tbl = $chg_lst->tbl_when_who_what(0, 0, true, false, [change_log_actions::OBJECT_TYPE]);
        $this->assertStringContainsString(self::HEAD_TYPE, $tbl, $test_name);

        $test_name = 'the change table of one object has no type column';
        $tbl = $chg_lst->tbl_when_who_what(0, 0, true);
        $this->assertStringNotContainsString(self::HEAD_TYPE, $tbl, $test_name);

        $test_name = 'more changes than the row limit add the forward icon';
        $chg_lst->add_obj($this->pi_description_change(), true);
        $tbl = $chg_lst->tbl_when_who_what(0, 1, true);
        $this->assertStringContainsString(icons::PAGE_FORWARD, $tbl, $test_name);
    }

    /**
     * @return change_log_named the change that has added the description of the word Pi
     */
    private function pi_description_change(): change_log_named
    {
        $chg_ui = $this->change(change_tables::WORD_ID, self::FIELD_DESCRIPTION_ID);
        $chg_ui->new_value = word_names::PI_COM;
        $chg_ui->change_time = new DateTime(test_const::DUMMY_DATETIME);
        return $chg_ui;
    }

    /**
     * @param int $table_id the id of the changed table
     * @param int $row_id the id of the changed row
     * @return change_log_named the change of the row in the table
     */
    private function row_change(int $table_id, int $row_id): change_log_named
    {
        $chg_ui = new change_log_named();
        $chg_ui->table_id = $table_id;
        $chg_ui->row_id = $row_id;
        return $chg_ui;
    }

    /**
     * @param int $id the database id of the word
     * @return word the word with only the id, which is all the filter reads
     */
    private function word(int $id): word
    {
        $wrd = new word();
        $wrd->set_id($id);
        return $wrd;
    }

    /**
     * @return object the backend system with only the change tables, from which the filter reads the table ids
     */
    private function backend_change_tables(): object
    {
        $msg = new user_message(); // not reported: a fixture, whose table ids the asserts of the filter read
        $typ_lst = new type_lists();
        $typ_lst->set_change_table_list([
            $this->type(change_tables::WORD_ID, change_tables::WORD, change_tables::WORD),
            $this->type(self::TABLE_WORD_USR_ID, change_tables::WORD_USR, change_tables::WORD_USR),
            $this->type(change_tables::TRIPLE_ID, change_tables::TRIPLE, change_tables::TRIPLE),
        ], $msg);
        return (object)['typ_lst' => $typ_lst];
    }

    /**
     * @return change_log_list a change of the admin-only impact and of the description of a word
     */
    private function word_changes(): change_log_list
    {
        $chg_lst = new change_log_list();
        // the api change entries carry no own id, so the same id zero is allowed for each entry
        $chg_lst->add_obj($this->change(change_tables::WORD_ID, self::FIELD_IMPACT_ID), true);
        $chg_lst->add_obj($this->change(change_tables::WORD_ID, self::FIELD_DESCRIPTION_ID), true);
        return $chg_lst;
    }

    /**
     * @param int $table_id the id of the changed table
     * @param int $field_id the id of the changed field
     * @return change_log_named the change of the field in the table
     */
    private function change(int $table_id, int $field_id): change_log_named
    {
        $chg_ui = new change_log_named();
        $chg_ui->table_id = $table_id;
        $chg_ui->field_id = $field_id;
        return $chg_ui;
    }

    /**
     * @param change_log_list $chg_lst the changes in the order of the list
     * @return string[] the names of the changed fields in the same order
     */
    private function fields(change_log_list $chg_lst): array
    {
        return array_map(fn(change_log_named $chg) => $chg->field(), $chg_lst->lst());
    }

    /**
     * @param change_log_list[] $lst_by_typ the change lists by the type of the changed object
     * @return int[] the number of changes by the type of the changed object
     */
    private function counts(array $lst_by_typ): array
    {
        return array_map(fn(change_log_list $chg_lst) => $chg_lst->count(), $lst_by_typ);
    }

    /**
     * @param int $id the id of the user
     * @param int $profile_id the id of the profile that gives the user the rights
     * @return user the user as the api sends it
     */
    private function user(int $id, int $profile_id): user
    {
        $msg = new user_message(); // not reported: a helper, whose user the asserts of the rights check read
        $usr = new user();
        $usr->api_mapper([json_fields::ID => $id, json_fields::PROFILE_ID => $profile_id], $msg);
        return $usr;
    }

    /**
     * fill the frontend cache with the user profiles, the change tables and the change fields of the tests
     */
    private function set_type_cache(): void
    {
        global $ui_sys;
        $msg = new user_message(); // not reported: a helper, whose types the asserts of the change log read
        $typ_lst = new type_lists();
        $typ_lst->set_user_profiles([
            $this->type(user_profiles::NORMAL_ID, user_profiles::NORMAL, user_profiles::NORMAL_NAME),
            $this->type(user_profiles::ADMIN_ID, user_profiles::ADMIN, user_profiles::ADMIN),
        ], $msg);
        $typ_lst->set_change_table_list([
            $this->type(change_tables::WORD_ID, change_tables::WORD, change_tables::WORD),
            $this->type(self::TABLE_WORD_USR_ID, change_tables::WORD_USR, change_tables::WORD_USR),
            $this->type(change_tables::TRIPLE_ID, change_tables::TRIPLE, change_tables::TRIPLE),
        ], $msg);
        $typ_lst->set_change_field_list([
            $this->type(self::FIELD_IMPACT_ID, self::FIELD_IMPACT_CODE_ID, fields::FLD_IMPACT),
            $this->type(self::FIELD_DESCRIPTION_ID, self::FIELD_DESCRIPTION_CODE_ID, fields::FLD_DESCRIPTION),
        ], $msg);
        // the change time is shown in the date format of the config
        $ui_sys = (object)['cfg' => new config(), 'typ_lst_cache' => $typ_lst];
    }

    /**
     * @param int $id the id of the type
     * @param string $code_id the code id of the type
     * @param string $name the name of the type
     * @return array the type as the api sends it
     */
    private function type(int $id, string $code_id, string $name): array
    {
        return [
            json_fields::ID => $id,
            json_fields::CODE_ID => $code_id,
            json_fields::NAME => $name,
        ];
    }
}
