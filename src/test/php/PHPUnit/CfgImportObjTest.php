<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the import of the backend objects and lists without database: with a closed connection import_obj only maps the
 * json, so the mapped fields and the reported problems are checked
 */
final class CfgImportObjTest extends TestCase
{
    // a share type that is not in the share types of the csv file
    private const string SHARE_UNKNOWN = 'no share type';
    // a text that cannot be converted to a time
    private const string TIME_INVALID = 'no time';
    // a text that is not a number
    private const string NUMBER_INVALID = 'no number';

    private mixed $sys_keep = null;
    private mixed $db_con_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        global $db_con;
        $this->sys_keep = $sys ?? null;
        $this->db_con_keep = $db_con ?? null;
        CfgSandboxFixture::set_system_cache();
        $db_con = $this->db_con_closed();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $db_con;
        $sys = $this->sys_keep;
        $db_con = $this->db_con_keep;
    }

    public function test_import_obj_db_object_seq_id(): void
    {
        $test_name = 'a source import maps the name';
        $msg = new user_message($this->usr);
        $src = new source($this->usr);
        $src->import_obj([json_fields::NAME => sources::SIB], $msg);
        $src_name = $src->name();
        $this->assertSame(sources::SIB, $src_name, $test_name);

        $test_name = 'a source import with a view that is not imported is reported';
        $src = new source($this->usr);
        $src_json = [json_fields::NAME => sources::SIB, json_fields::VIEW => views::START_NAME];
        $is_ok = $src->import_obj($src_json, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::IMPORT_NOT_FIND_VIEW, $err_id, $test_name);
    }

    public function test_import_obj_sandbox_multi(): void
    {
        $test_name = 'a time series import maps the share type';
        $msg = new user_message($this->usr);
        $vts = new value_time_series($this->usr);
        $vts->import_obj([json_fields::SHARE => share_types::PERSONAL], $msg);
        $shr_code_id = $vts->share_type_code_id();
        $this->assertSame(share_types::PERSONAL, $shr_code_id, $test_name);

        $test_name = 'a time series import with an unknown share type is reported';
        $vts = new value_time_series($this->usr);
        $is_ok = $vts->import_obj([json_fields::SHARE => self::SHARE_UNKNOWN], $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::SHARE_TYPE_NOT_EXPECTED, $err_id, $test_name);
    }

    public function test_import_obj_component_list(): void
    {
        $test_name = 'a component list import adds the mapped component';
        $msg = new user_message($this->usr);
        $cmp_lst = new component_list($this->usr);
        $cmp_lst->import_obj([[json_fields::NAME => components::WORD_NAME]], $msg);
        $cmp_names = $cmp_lst->names();
        $this->assertSame([components::WORD_NAME], $cmp_names, $test_name);

        $test_name = 'a component with an unknown share type is reported and not added';
        $cmp_lst = new component_list($this->usr);
        $cmp_json = [json_fields::NAME => components::WORD_NAME, json_fields::SHARE => self::SHARE_UNKNOWN];
        $cmp_lst->import_obj([$cmp_json], $msg);
        $cmp_cnt = $cmp_lst->count();
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(0, $cmp_cnt, $test_name);
        $this->assertSame(msg_id::SHARE_TYPE_NOT_EXPECTED, $err_id, $test_name);
    }

    public function test_import_obj_formula_list(): void
    {
        $test_name = 'a formula list import adds the mapped formula';
        $msg = new user_message($this->usr);
        $frm_lst = new formula_list($this->usr);
        $frm_json = [
            json_fields::NAME => formula_names::SCALE_TO_SEC,
            json_fields::EXPRESSION => formula_names::SCALE_TO_SEC_EXP
        ];
        $frm_lst->import_obj([$frm_json], $msg);
        $frm_names = $frm_lst->names();
        $this->assertSame([formula_names::SCALE_TO_SEC], $frm_names, $test_name);

        $test_name = 'a formula with an unknown share type is reported and not added';
        $frm_lst = new formula_list($this->usr);
        $frm_json = [json_fields::NAME => formula_names::SCALE_TO_SEC, json_fields::SHARE => self::SHARE_UNKNOWN];
        $frm_lst->import_obj([$frm_json], $msg);
        $frm_cnt = $frm_lst->count();
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(0, $frm_cnt, $test_name);
        $this->assertSame(msg_id::SHARE_TYPE_NOT_EXPECTED, $err_id, $test_name);
    }

    public function test_import_obj_formula_map(): void
    {
        $test_name = 'a formula import maps the expression';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $frm_json = [
            json_fields::NAME => formula_names::SCALE_TO_SEC,
            json_fields::EXPRESSION => formula_names::SCALE_TO_SEC_EXP
        ];
        $frm->import_obj($frm_json, $msg);
        $frm_exp = $frm->usr_text;
        $this->assertSame(formula_names::SCALE_TO_SEC_EXP, $frm_exp, $test_name);

        $test_name = 'a formula import that assigns two phrases via assigned_word is reported';
        $frm = new formula($this->usr);
        $phr_names = [word_names::MINUTE, word_names::HOUR];
        $frm_json = [json_fields::NAME => formula_names::SCALE_TO_SEC, json_fields::ASSIGNED_WORD => $phr_names];
        $is_ok = $frm->import_obj($frm_json, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::IMPORT_FORMULA_ASSIGN_USE_ASSIGNED, $err_id, $test_name);
    }

    public function test_import_obj_result(): void
    {
        $test_name = 'a result import maps the number';
        $msg = new user_message($this->usr);
        $res = new result($this->usr);
        $res->import_obj([json_fields::NUMBER => values::SAMPLE_FLOAT], $msg);
        $res_num = $res->number();
        $this->assertSame(values::SAMPLE_FLOAT, $res_num, $test_name);

        $test_name = 'a result import with a timestamp that is no time is reported';
        $res = new result($this->usr);
        $res_json = [json_fields::NUMBER => values::SAMPLE_FLOAT, json_fields::TIMESTAMP => self::TIME_INVALID];
        $is_ok = $res->import_obj($res_json, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::CANNOT_ADD_TIMESTAMP, $err_id, $test_name);
    }

    public function test_import_obj_triple_list(): void
    {
        $test_name = 'a triple list import adds the mapped triple';
        $msg = new user_message($this->usr);
        $trp_lst = new triple_list($this->usr);
        $trp_json = [
            json_fields::EX_FROM => word_names::ZH,
            json_fields::EX_VERB => verbs::IS_NAME,
            json_fields::EX_TO => word_names::CITY
        ];
        $trp_lst->import_obj([$trp_json], $msg);
        $trp_cnt = $trp_lst->count();
        $this->assertSame(1, $trp_cnt, $test_name);

        $test_name = 'a triple without to phrase is reported and not added';
        $trp_lst = new triple_list($this->usr);
        $trp_json[json_fields::EX_TO] = '';
        $trp_lst->import_obj([$trp_json], $msg);
        $trp_cnt = $trp_lst->count();
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(0, $trp_cnt, $test_name);
        $this->assertSame(msg_id::TO_NAME_NOT_EMPTY, $err_id, $test_name);
    }

    public function test_import_obj_user(): void
    {
        $test_name = 'a normal user may not import the code id of a user';
        $msg = new user_message($this->usr);
        $imp_usr = new user();
        $usr_json = [
            json_fields::NAME => users::SYSTEM_TEST_NORMAL_NAME,
            json_fields::CODE_ID => users::SYSTEM_TEST_NORMAL_CODE_ID
        ];
        $is_ok = $imp_usr->import_obj($usr_json, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::NOT_ALLOWED_TO, $err_id, $test_name);
    }

    public function test_import_obj_value_base(): void
    {
        $test_name = 'a value import maps the number';
        $msg = new user_message($this->usr);
        $val = new value($this->usr);
        $val->import_obj([json_fields::NUMBER => values::SAMPLE_FLOAT], $msg);
        $val_num = $val->number();
        $this->assertSame(values::SAMPLE_FLOAT, $val_num, $test_name);

        $test_name = 'a value import with a number that is no number is reported';
        $val = new value($this->usr);
        $is_ok = $val->import_obj([json_fields::NUMBER => self::NUMBER_INVALID], $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::IMPORT_VALUE_NOT_NUMERIC, $err_id, $test_name);
    }

    public function test_import_obj_value_list(): void
    {
        $test_name = 'a value list import adds a value of the context and the phrase of the number';
        $msg = new user_message($this->usr);
        $val_lst = new value_list($this->usr);
        $val_json = [
            json_fields::CONTEXT => [word_names::CANTON],
            json_fields::VALUES => [[word_names::ZH => values::SAMPLE_INT]]
        ];
        $val_lst->import_obj($val_json, $msg);
        $val_cnt = $val_lst->count();
        $this->assertSame(1, $val_cnt, $test_name);
    }

    public function test_import_obj_verb(): void
    {
        $test_name = 'a verb import maps the reverse name of the verb file';
        $msg = new user_message($this->usr);
        $vrb = new verb();
        $vrb->import_obj([json_fields::NAME => verbs::IS_NAME, verb_db::FLD_REVERSE => verbs::IS_REVERSE], $msg);
        $vrb_rev = $vrb->reverse;
        $this->assertSame(verbs::IS_REVERSE, $vrb_rev, $test_name);

        $test_name = 'a verb import by a normal user does not set the code id';
        $vrb = new verb();
        $vrb->import_obj([json_fields::NAME => verbs::IS_NAME, json_fields::CODE_ID => verbs::IS], $msg);
        $code_id = $vrb->code_id;
        $this->assertNull($code_id, $test_name);
    }

    public function test_import_obj_view(): void
    {
        $test_name = 'a view import maps the name';
        $msg = new user_message($this->usr);
        $msk = new view($this->usr);
        $msk->import_obj([json_fields::NAME => views::START_NAME], $msg);
        $msk_name = $msk->name();
        $this->assertSame(views::START_NAME, $msk_name, $test_name);

        $test_name = 'a view import with an unknown share type reports the failed import';
        $msk = new view($this->usr);
        $msk_json = [json_fields::NAME => views::START_NAME, json_fields::SHARE => self::SHARE_UNKNOWN];
        $is_ok = $msk->import_obj($msk_json, $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($is_ok, $test_name);
        $this->assertContains(msg_id::VIEW_IMPORT_ERROR, $msg_ids, $test_name);
    }

    public function test_import_obj_view_list(): void
    {
        $test_name = 'a view list import adds the mapped view';
        $msg = new user_message($this->usr);
        $msk_lst = new view_list($this->usr);
        $msk_lst->import_obj([[json_fields::NAME => views::START_NAME]], $msg);
        $msk_names = $msk_lst->names();
        $this->assertSame([views::START_NAME], $msk_names, $test_name);

        $test_name = 'a view with an unknown share type is reported and not added';
        $msk_lst = new view_list($this->usr);
        $msk_json = [json_fields::NAME => views::START_NAME, json_fields::SHARE => self::SHARE_UNKNOWN];
        $msk_lst->import_obj([$msk_json], $msg);
        $msk_cnt = $msk_lst->count();
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(0, $msk_cnt, $test_name);
        $this->assertSame(msg_id::SHARE_TYPE_NOT_EXPECTED, $err_id, $test_name);
    }

    public function test_import_obj_word_list(): void
    {
        $test_name = 'a word list import adds the mapped word';
        $msg = new user_message($this->usr);
        $wrd_lst = new word_list($this->usr);
        $wrd_lst->import_obj([[json_fields::NAME => words::MATH]], $msg);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([words::MATH], $wrd_names, $test_name);

        $test_name = 'a word with an unknown share type is reported and not added';
        $wrd_lst = new word_list($this->usr);
        $wrd_json = [json_fields::NAME => words::MATH, json_fields::SHARE => self::SHARE_UNKNOWN];
        $wrd_lst->import_obj([$wrd_json], $msg);
        $wrd_cnt = $wrd_lst->count();
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(0, $wrd_cnt, $test_name);
        $this->assertSame(msg_id::SHARE_TYPE_NOT_EXPECTED, $err_id, $test_name);
    }

    /**
     * @return object a stub of a database connection that is not open, so that import_obj only maps the json,
     *                because a real sql_db needs the environment of a pod
     */
    private function db_con_closed(): object
    {
        return new class {
            public function is_open(): bool
            {
                return false;
            }
        };
    }

}
