<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgComponentTest extends TestCase
{
    // the id of the link type "always" in component_link_types.csv, because component_link_type has no id const
    private const int ALWAYS_LINK_TYPE_ID = 1;
    // a code id that no type list knows
    private const string UNKNOWN_CODE_ID = 'not_a_known_type';
    // the value above which the exception message of a component is shown
    private const float MSG_LIMIT = 0.5;

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgViewFixture::system_with_types();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_col_phrase(): void
    {
        $test_name = 'the column phrase returns its id';
        $usr = new user();
        $cmp = new component($usr);
        $cmp->set_col_phrase($this->word_phrase($usr, word_names::CANTON_ID, word_names::CANTON));
        $phr_id = $cmp->get_col_phrase_id();
        $this->assertSame(word_names::CANTON_ID, $phr_id, $test_name);

        $test_name = 'a removed column phrase returns the id zero';
        $usr = new user();
        $cmp = new component($usr);
        $cmp->set_col_phrase($this->word_phrase($usr, word_names::CANTON_ID, word_names::CANTON));
        $cmp->set_col_phrase(null);
        $phr_id = $cmp->get_col_phrase_id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_removed_formula(): void
    {
        $test_name = 'a removed formula is saved as unset, because the database has no formula with the id zero';
        $usr = new user();
        $msg = new user_message($usr);
        $cmp = new component($usr);
        $db_cmp = new component($usr);
        $db_cmp->set_formula($this->formula($usr));
        $fvt_lst = $cmp->db_fields_changed($db_cmp, $msg);
        $this->assertTrue($fvt_lst->has_name(formula_fields::FLD_ID), $test_name);
        $this->assertNull($fvt_lst->get_value(formula_fields::FLD_ID), $test_name);

        $test_name = '... but an added formula is saved with its id';
        $fvt_lst = $db_cmp->db_fields_changed($cmp, $msg);
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $fvt_lst->get_value(formula_fields::FLD_ID), $test_name);
    }

    public function test_col_phrase_by_id(): void
    {
        $test_name = 'the column phrase set by its id returns the id';
        $cmp = new component(new user());
        $cmp->set_col_phrase_by_id(word_names::CANTON_ID);
        $phr_id = $cmp->get_col_phrase_id();
        $this->assertSame(word_names::CANTON_ID, $phr_id, $test_name);

        $test_name = 'the column phrase id zero sets no column phrase';
        $cmp = new component(new user());
        $cmp->set_col_phrase_by_id(0);
        $phr_id = $cmp->get_col_phrase_id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_col_sub_phrase(): void
    {
        $test_name = 'the sub column phrase returns its id';
        $usr = new user();
        $cmp = new component($usr);
        $cmp->set_col_sub_phrase($this->word_phrase($usr, word_names::CITY_ID, word_names::CITY));
        $phr_id = $cmp->get_col_sub_phrase_id();
        $this->assertSame(word_names::CITY_ID, $phr_id, $test_name);

        $test_name = 'a removed sub column phrase returns the id zero';
        $usr = new user();
        $cmp = new component($usr);
        $cmp->set_col_sub_phrase($this->word_phrase($usr, word_names::CITY_ID, word_names::CITY));
        $cmp->set_col_sub_phrase(null);
        $phr_id = $cmp->get_col_sub_phrase_id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_col_sub_phrase_by_id(): void
    {
        $test_name = 'the sub column phrase set by its id returns the id';
        $cmp = new component(new user());
        $cmp->set_col_sub_phrase_by_id(word_names::CITY_ID);
        $phr_id = $cmp->get_col_sub_phrase_id();
        $this->assertSame(word_names::CITY_ID, $phr_id, $test_name);

        $test_name = 'the sub column phrase id null sets no sub column phrase';
        $cmp = new component(new user());
        $cmp->set_col_sub_phrase_by_id(null);
        $phr_id = $cmp->get_col_sub_phrase_id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_row_phrase_by_id(): void
    {
        $test_name = 'the row phrase set by its id returns the id';
        $cmp = new component(new user());
        $cmp->set_row_phrase_by_id(word_names::YEAR_2019_ID);
        $phr_id = $cmp->get_row_phrase_id();
        $this->assertSame(word_names::YEAR_2019_ID, $phr_id, $test_name);

        $test_name = 'the row phrase id null sets no row phrase';
        $cmp = new component(new user());
        $cmp->set_row_phrase_by_id(null);
        $phr_id = $cmp->get_row_phrase_id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_formula(): void
    {
        $test_name = 'the formula of the component returns its id';
        $usr = new user();
        $cmp = new component($usr);
        $cmp->set_formula($this->formula($usr));
        $frm_id = $cmp->get_formula_id();
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);

        $test_name = 'a component without formula returns the formula id zero';
        $cmp = new component(new user());
        $frm_id = $cmp->get_formula_id();
        $this->assertSame(0, $frm_id, $test_name);

        $test_name = 'the formula of the component is returned';
        $usr = new user();
        $cmp = new component($usr);
        $cmp->set_formula($this->formula($usr));
        $frm = $cmp->get_formula();
        $frm_name = $frm->name();
        $this->assertSame(formula_names::SCALE_TO_SEC, $frm_name, $test_name);

        $test_name = 'a component without formula returns no formula';
        $cmp = new component(new user());
        $frm = $cmp->get_formula();
        $this->assertNull($frm, $test_name);
    }

    public function test_set_formula_by_id(): void
    {
        $test_name = 'the formula set by its id returns the id';
        $usr = new user();
        $msg = new user_message($usr);
        $cmp = new component($usr);
        $cmp->set_formula_by_id(formula_names::SCALE_TO_SEC_ID, $msg);
        $frm_id = $cmp->get_formula_id();
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a negative formula id is reported and sets no formula';
        $usr = new user();
        $msg = new user_message($usr);
        $cmp = new component($usr);
        $cmp->set_formula_by_id(-formula_names::SCALE_TO_SEC_ID, $msg);
        $frm_id = $cmp->get_formula_id();
        $this->assertSame(0, $frm_id, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_link_type(): void
    {
        $test_name = 'the link type set by its code id gets the id of the type';
        $cmp = new component(new user());
        $cmp->set_link_type(component_link_type::ALWAYS);
        $this->assertSame(self::ALWAYS_LINK_TYPE_ID, $cmp->link_type_id, $test_name);

        $test_name = 'an unknown link type code id is logged and sets the not found id';
        global $sys;
        $cmp = new component(new user());
        $cmp->set_link_type(self::UNKNOWN_CODE_ID);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $cmp->link_type_id, $test_name);
        $this->assertSame(1, $log_cnt, $test_name);

        $test_name = 'the link type set by its id keeps the id';
        $cmp = new component(new user());
        $cmp->set_link_type_by_id(self::ALWAYS_LINK_TYPE_ID);
        $this->assertSame(self::ALWAYS_LINK_TYPE_ID, $cmp->link_type_id, $test_name);

        $test_name = 'the link type id null removes the link type';
        $cmp = new component(new user());
        $cmp->set_link_type_by_id(self::ALWAYS_LINK_TYPE_ID);
        $cmp->set_link_type_by_id(null);
        $this->assertNull($cmp->link_type_id, $test_name);
    }

    public function test_style(): void
    {
        $test_name = 'the style set by its id returns the style with its code id';
        $cmp = new component(new user());
        $cmp->set_style_by_id(view_styles::COL_SM_4_ID);
        $style = $cmp->get_style();
        $sty_code_id = $style->get_code_id();
        $this->assertSame(view_styles::COL_SM_4, $sty_code_id, $test_name);

        $test_name = 'the style id null removes the style';
        $cmp = new component(new user());
        $cmp->set_style_by_id(view_styles::COL_SM_4_ID);
        $cmp->set_style_by_id(null);
        $style = $cmp->get_style();
        $this->assertNull($style, $test_name);

        $test_name = 'the style set by its code id returns the id of the style';
        $cmp = new component(new user());
        $cmp->set_style(view_styles::COL_SM_4);
        $sty_id = $cmp->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'the style code id null removes the style';
        $cmp = new component(new user());
        $cmp->set_style(view_styles::COL_SM_4);
        $cmp->set_style(null);
        $sty_id = $cmp->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    public function test_type(): void
    {
        $test_name = 'the type of a component is named by the type list';
        $cmp = new component(new user());
        $cmp->type_id = component_types::CALC_SHEET_ID;
        $typ_name = $cmp->type_name();
        $this->assertSame(component_types::CALC_SHEET_NAME, $typ_name, $test_name);

        $test_name = 'a component without type has an empty type name';
        $cmp = new component(new user());
        $typ_name = $cmp->type_name();
        $this->assertSame('', $typ_name, $test_name);

        $test_name = 'the type of a component gives the code id of the type';
        $cmp = new component(new user());
        $cmp->type_id = component_types::CALC_SHEET_ID;
        $typ_code_id = $cmp->type_code_id();
        $this->assertSame(component_types::CALC_SHEET, $typ_code_id, $test_name);

        $test_name = 'a component without type has no type code id';
        $cmp = new component(new user());
        $typ_code_id = $cmp->type_code_id();
        $this->assertNull($typ_code_id, $test_name);
    }

    public function test_type_name_or_null(): void
    {
        $test_name = 'the type name of a component with a type is the name of the type';
        $cmp = new component(new user());
        $cmp->type_id = component_types::CALC_SHEET_ID;
        $typ_name = $cmp->type_name_or_null();
        $this->assertSame(component_types::CALC_SHEET_NAME, $typ_name, $test_name);

        $test_name = 'the type name of a component without type is null';
        $cmp = new component(new user());
        $typ_name = $cmp->type_name_or_null();
        $this->assertNull($typ_name, $test_name);
    }

    public function test_ui_msg_code_id(): void
    {
        $test_name = 'a system user sets the message id';
        $msg = new user_message($this->system_user());
        $cmp = new component(new user());
        $is_set = $cmp->set_ui_msg_code_id(msg_id::PLEASE_SELECT, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(msg_id::PLEASE_SELECT, $ui_msg_id, $test_name);

        $test_name = 'a normal user is told that the message id cannot be set';
        $usr = new user();
        $msg = new user_message($usr);
        $cmp = new component($usr);
        $is_set = $cmp->set_ui_msg_code_id(msg_id::PLEASE_SELECT, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id();
        $this->assertFalse($is_set, $test_name);
        $this->assertNull($ui_msg_id, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = 'a system user sets the message id of the vars';
        $msg = new user_message($this->system_user());
        $cmp = new component(new user());
        $is_set = $cmp->set_ui_msg_code_id_vars(msg_id::PLEASE_SELECT, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id_vars();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(msg_id::PLEASE_SELECT, $ui_msg_id, $test_name);

        $test_name = 'a normal user is told that the message id of the vars cannot be set';
        $usr = new user();
        $msg = new user_message($usr);
        $cmp = new component($usr);
        $is_set = $cmp->set_ui_msg_code_id_vars(msg_id::PLEASE_SELECT, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id_vars();
        $this->assertFalse($is_set, $test_name);
        $this->assertNull($ui_msg_id, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_ui_msg_exception(): void
    {
        $test_name = 'a system user sets the message id of the exception';
        $msg = new user_message($this->system_user());
        $cmp = new component(new user());
        $is_set = $cmp->set_ui_msg_code_id_exception(msg_id::PLEASE_SELECT, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id_exception();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(msg_id::PLEASE_SELECT, $ui_msg_id, $test_name);

        $test_name = 'a normal user is told that the message id of the exception cannot be set';
        $usr = new user();
        $msg = new user_message($usr);
        $cmp = new component($usr);
        $is_set = $cmp->set_ui_msg_code_id_exception(msg_id::PLEASE_SELECT, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id_exception();
        $this->assertFalse($is_set, $test_name);
        $this->assertNull($ui_msg_id, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = 'a system user sets the value of the exception';
        $msg = new user_message($this->system_user());
        $cmp = new component(new user());
        $is_set = $cmp->set_ui_msg_value_exception(self::MSG_LIMIT, $msg);
        $msg_limit = $cmp->get_ui_msg_value_exception();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(self::MSG_LIMIT, $msg_limit, $test_name);

        $test_name = 'a normal user is told that the value of the exception cannot be set';
        $usr = new user();
        $msg = new user_message($usr);
        $cmp = new component($usr);
        $is_set = $cmp->set_ui_msg_value_exception(self::MSG_LIMIT, $msg);
        $msg_limit = $cmp->get_ui_msg_value_exception();
        $this->assertFalse($is_set, $test_name);
        $this->assertNull($msg_limit, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    /**
     * @param user $usr the user of the word
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return phrase the word as a phrase
     */
    private function word_phrase(user $usr, int $id, string $name): phrase
    {
        $wrd = new word($usr);
        $wrd->set($id, $name);
        return $wrd->phrase();
    }

    /**
     * @param user $usr the user of the formula
     * @return formula the formula known by its id and name
     */
    private function formula(user $usr): formula
    {
        $frm = new formula($usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        return $frm;
    }

    /**
     * @return user the user with the system profile, who may set the message ids of a component
     */
    private function system_user(): user
    {
        $usr = new user();
        $usr->profile_id = user_profiles::SYSTEM_ID;
        return $usr;
    }

}
