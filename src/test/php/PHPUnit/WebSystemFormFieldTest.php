<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component_link;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\term_view;
use Zukunft\ZukunftCom\main\php\web\view\view_relation;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the input fields of the system forms, e.g. the name, the plural or the url of an object, which a user changes
 */
final class WebSystemFormFieldTest extends TestCase
{
    // the start of the value attribute, which an empty field does not have
    private const string VALUE_ATTR = html_base::VALUE . '="';
    // the type of the password field
    private const string PASSWORD_TYPE = html_base::TYPE . '="' . html_base::INPUT_PASSWORD . '"';
    // the attribute of a checked box, which html_base::dsp_form_fld_checkbox adds without a const
    private const string CHECKED = ' checked';
    // the value of the hidden step field of a confirm view and of an edit view
    private const string STEP_CONFIRMED_VALUE = html_base::VALUE . '="' . url_var::STEP_CONFIRMED . '"';
    // an order number or start position of a link and the value attribute that shows it
    private const int POSITION = 3;
    private const string POSITION_VALUE = html_base::VALUE . '="' . self::POSITION . '"';

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = null;
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_admin_form_username(): void
    {
        $test_name = 'the admin user edit shows the name of the user';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $sfm = new system_form();
        $field = $sfm->admin_form_username($usr);
        $this->assertStringContainsString(users::SYSTEM_ADMIN_NAME, $field, $test_name);

        $test_name = 'a user without name gets an empty name field';
        $field = $sfm->admin_form_username(new user());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_admin_form_user_email(): void
    {
        $test_name = 'the admin user edit shows the email of the user';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $usr->email = users::SYSTEM_ADMIN_EMAIL;
        $sfm = new system_form();
        $field = $sfm->admin_form_user_email($usr);
        $this->assertStringContainsString(users::SYSTEM_ADMIN_EMAIL, $field, $test_name);

        $test_name = 'a user without email gets an empty email field';
        $usr = WebUserFixture::admin($msg);
        $field = $sfm->admin_form_user_email($usr);
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_admin_form_user_password(): void
    {
        $test_name = 'the admin user edit has a password field';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $sfm = new system_form();
        $field = $sfm->admin_form_user_password($usr);
        $this->assertStringContainsString(self::PASSWORD_TYPE, $field, $test_name);

        $test_name = 'the password field never shows a password';
        $field = $sfm->admin_form_user_password($usr);
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_admin_form_user_uses_sandbox(): void
    {
        $test_name = 'the sandbox box of a user who uses the sandbox is checked';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $usr->uses_sandbox = true;
        $sfm = new system_form();
        $field = $sfm->admin_form_user_uses_sandbox($usr);
        $this->assertStringContainsString(self::CHECKED, $field, $test_name);

        $test_name = 'the sandbox box of a user without sandbox is not checked';
        $usr = WebUserFixture::admin($msg);
        $field = $sfm->admin_form_user_uses_sandbox($usr);
        $this->assertStringNotContainsString(self::CHECKED, $field, $test_name);
    }

    public function test_form_confirm(): void
    {
        $test_name = 'the submit of a confirm view confirms the change';
        $this->set_confirm_view_cache();
        $sfm = new system_form();
        $field = $sfm->form_confirm(views::CONFIRM_EDIT_ID);
        $this->assertStringContainsString(self::STEP_CONFIRMED_VALUE, $field, $test_name);

        $test_name = 'the submit of an edit view asks for the confirmation first';
        $field = $sfm->form_confirm(views::WORD_EDIT_ID);
        $this->assertStringNotContainsString(self::STEP_CONFIRMED_VALUE, $field, $test_name);
    }

    public function test_form_name(): void
    {
        $test_name = 'a word without name gets an empty name field';
        $sfm = new system_form();
        $field = $sfm->form_name(new word(), view_styles::COL_SM_12);
        $this->assertStringNotContainsString(word_names::MATH, $field, $test_name);
    }

    public function test_form_description(): void
    {
        $test_name = 'the description field shows the description of the word';
        $wrd = $this->math_word();
        $wrd->set_description(word_names::MATH_COM);
        $sfm = new system_form();
        $field = $sfm->form_description($wrd);
        $this->assertStringContainsString(word_names::MATH_COM, $field, $test_name);

        $test_name = 'a word without description gets an empty description field';
        $field = $sfm->form_description(new word());
        $this->assertStringNotContainsString(word_names::MATH_COM, $field, $test_name);
    }

    public function test_form_field_plural(): void
    {
        $test_name = 'the plural field shows the plural of the word';
        $wrd = $this->math_word();
        $wrd->plural = word_names::MATH_PLURAL;
        $sfm = new system_form();
        $field = $sfm->form_field_plural($wrd, view_styles::COL_SM_4);
        $this->assertStringContainsString(word_names::MATH_PLURAL, $field, $test_name);

        $test_name = 'a word without plural gets an empty plural field';
        $field = $sfm->form_field_plural(new word(), view_styles::COL_SM_4);
        $this->assertStringNotContainsString(word_names::MATH_PLURAL, $field, $test_name);
    }

    public function test_form_field_reverse(): void
    {
        $test_name = 'the reverse field shows the reverse name of the verb';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $sfm = new system_form();
        $field = $sfm->form_field_reverse($vrb, view_styles::COL_SM_4);
        $this->assertStringContainsString(verbs::MEASURE_REVERSE, $field, $test_name);

        $test_name = 'a verb without reverse name gets an empty reverse field';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $field = $sfm->form_field_reverse($vrb, view_styles::COL_SM_4);
        $this->assertStringNotContainsString(verbs::MEASURE_REVERSE, $field, $test_name);
    }

    public function test_form_field_plural_reverse(): void
    {
        $test_name = 'the plural reverse field shows the plural of the reverse name';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $sfm = new system_form();
        $field = $sfm->form_field_plural_reverse($vrb, view_styles::COL_SM_4);
        $this->assertStringContainsString(verbs::MEASURE_REV_PLURAL, $field, $test_name);

        $test_name = 'a verb without plural reverse gets an empty plural reverse field';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $field = $sfm->form_field_plural_reverse($vrb, view_styles::COL_SM_4);
        $this->assertStringNotContainsString(verbs::MEASURE_REV_PLURAL, $field, $test_name);
    }

    public function test_form_field_name_in_formulas(): void
    {
        $test_name = 'the formula name field shows the name of the verb in formulas';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $sfm = new system_form();
        $field = $sfm->form_field_name_in_formulas($vrb, view_styles::COL_SM_4);
        $this->assertStringContainsString(verbs::MEASURE_NAME_FORMULA, $field, $test_name);

        $test_name = 'a verb without formula name gets an empty formula name field';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $field = $sfm->form_field_name_in_formulas($vrb, view_styles::COL_SM_4);
        $this->assertStringNotContainsString(verbs::MEASURE_NAME_FORMULA, $field, $test_name);
    }

    public function test_form_field_ref_key(): void
    {
        $test_name = 'the key field shows the external key of the reference';
        $ref = new ref();
        $ref->set_external_key(refs::PI_KEY);
        $sfm = new system_form();
        $field = $sfm->form_field_ref_key($ref, view_styles::COL_SM_4);
        $this->assertStringContainsString(refs::PI_KEY, $field, $test_name);

        $test_name = 'a reference without key gets an empty key field';
        $field = $sfm->form_field_ref_key(new ref(), view_styles::COL_SM_4);
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_url(): void
    {
        $test_name = 'the url field shows the url of the source';
        $msg = new user_message();
        $src = $this->sib_source($msg);
        $sfm = new system_form();
        $field = $sfm->form_field_url($src);
        $this->assertStringContainsString(sources::SIB_URL, $field, $test_name);

        $test_name = 'a source without url gets an empty url field';
        $field = $sfm->form_field_url(new source());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_doi(): void
    {
        $test_name = 'the doi field shows the doi of the source';
        $msg = new user_message();
        $src = $this->sib_source($msg);
        $sfm = new system_form();
        $field = $sfm->form_field_doi($src);
        $this->assertStringContainsString(sources::TEST_DOI, $field, $test_name);

        $test_name = 'a source without doi gets an empty doi field';
        $field = $sfm->form_field_doi(new source());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_group_name(): void
    {
        $test_name = 'the group field shows the name of the object';
        $wrd = $this->math_word();
        $sfm = new system_form();
        $field = $sfm->form_field_group_name($wrd);
        $this->assertStringContainsString(word_names::MATH, $field, $test_name);

        $test_name = 'an object without name gets an empty group field';
        $field = $sfm->form_field_group_name(new word());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_source_group_name(): void
    {
        $test_name = 'the source group field shows the group the result is calculated from';
        $grp = new group();
        $grp->set_name(groups::TN_READ);
        $res = new result();
        $res->src_grp = $grp;
        $sfm = new system_form();
        $field = $sfm->form_field_source_group_name($res);
        $this->assertStringContainsString(groups::TN_READ, $field, $test_name);

        $test_name = 'a result without source group gets an empty source group field';
        $field = $sfm->form_field_source_group_name(new result());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_selection_name(): void
    {
        $test_name = 'the selection name field shows the name of the object';
        $wrd = $this->math_word();
        $sfm = new system_form();
        $field = $sfm->form_field_selection_name($wrd);
        $this->assertStringContainsString(word_names::MATH, $field, $test_name);

        $test_name = 'an empty list fills no quotes into the selection name field';
        $field = $sfm->form_field_selection_name(new phrase_list());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_selection_description(): void
    {
        $test_name = 'the selection description field shows the name of the object';
        $wrd = $this->math_word();
        $sfm = new system_form();
        $field = $sfm->form_field_selection_description($wrd);
        $this->assertStringContainsString(word_names::MATH, $field, $test_name);

        $test_name = 'an empty list fills no quotes into the selection description field';
        $field = $sfm->form_field_selection_description(new phrase_list());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_selection_text(): void
    {
        $test_name = 'the selection text field shows the name of the object';
        $wrd = $this->math_word();
        $sfm = new system_form();
        $field = $sfm->form_field_selection_text($wrd);
        $this->assertStringContainsString(word_names::MATH, $field, $test_name);

        $test_name = 'an object without name gets an empty selection text field';
        $field = $sfm->form_field_selection_text(new word());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_formula_link_priority(): void
    {
        $test_name = 'the priority field shows the order number of the formula link';
        $frm_lnk = new formula_link();
        $frm_lnk->order_nbr = self::POSITION;
        $sfm = new system_form();
        $field = $sfm->form_field_formula_link_priority($frm_lnk);
        $this->assertStringContainsString(self::POSITION_VALUE, $field, $test_name);

        $test_name = 'a formula link without order number gets an empty priority field';
        $field = $sfm->form_field_formula_link_priority(new formula_link());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_view_link_priority(): void
    {
        $test_name = 'the priority field shows the order number of the view link';
        $lnk = new term_view();
        $lnk->order_nbr = self::POSITION;
        $sfm = new system_form();
        $field = $sfm->form_field_view_link_priority($lnk);
        $this->assertStringContainsString(self::POSITION_VALUE, $field, $test_name);

        $test_name = 'a view link without order number gets an empty priority field';
        $field = $sfm->form_field_view_link_priority(new term_view());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_field_component_link_order_number(): void
    {
        $test_name = 'the position field shows the order number of the component link';
        $cmp_lnk = new component_link();
        $cmp_lnk->order_nbr = self::POSITION;
        $sfm = new system_form();
        $field = $sfm->form_field_component_link_order_number($cmp_lnk);
        $this->assertStringContainsString(self::POSITION_VALUE, $field, $test_name);

        $test_name = 'a component link without order number gets an empty position field';
        $field = $sfm->form_field_component_link_order_number(new component_link());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_view_relation_pos(): void
    {
        $test_name = 'the start position field shows the start position of the view relation';
        $mrl = new view_relation();
        $mrl->start_pos = self::POSITION;
        $sfm = new system_form();
        $field = $sfm->form_view_relation_pos($mrl);
        $this->assertStringContainsString(self::POSITION_VALUE, $field, $test_name);

        $test_name = 'a view relation without start position gets an empty start position field';
        $field = $sfm->form_view_relation_pos(new view_relation());
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_formula_all_fields(): void
    {
        $test_name = 'the box of a formula that needs all values is checked';
        $frm = new formula();
        $frm->need_all_val = true;
        $sfm = new system_form();
        $field = $sfm->form_formula_all_fields($frm, views::FORMULA_EDIT);
        $this->assertStringContainsString(self::CHECKED, $field, $test_name);

        $test_name = 'the box of a formula that calculates with some values is not checked';
        $field = $sfm->form_formula_all_fields(new formula(), views::FORMULA_EDIT);
        $this->assertStringNotContainsString(self::CHECKED, $field, $test_name);
    }

    public function test_form_formula_expression(): void
    {
        $test_name = 'the expression field shows the expression of the formula';
        $frm = new formula();
        $frm->set_usr_text(formula_names::SCALE_HOUR_EXP);
        $sfm = new system_form();
        $field = $sfm->form_formula_expression($frm, views::FORMULA_EDIT);
        $this->assertStringContainsString(formula_names::SCALE_HOUR_EXP, $field, $test_name);

        $test_name = 'a formula without expression gets an empty expression field';
        $field = $sfm->form_formula_expression(new formula(), views::FORMULA_EDIT);
        $this->assertStringNotContainsString(formula_names::SCALE_HOUR_EXP, $field, $test_name);
    }

    public function test_form_formula_latex(): void
    {
        $test_name = 'the latex field shows the latex of the formula';
        $frm = new formula();
        $frm->set_latex(formula_names::SCALE_TO_SEC_LATEX);
        $sfm = new system_form();
        $field = $sfm->form_formula_latex($frm, views::FORMULA_EDIT);
        $this->assertStringContainsString(formula_names::SCALE_TO_SEC_LATEX, $field, $test_name);

        $test_name = 'a formula without latex gets an empty latex field';
        $field = $sfm->form_formula_latex(new formula(), views::FORMULA_EDIT);
        $this->assertStringNotContainsString(formula_names::SCALE_TO_SEC_LATEX, $field, $test_name);
    }

    public function test_form_triple_add_simple(): void
    {
        $test_name = 'the simple triple add form posts to the triple add view';
        $sfm = new system_form();
        $field = $sfm->form_triple_add_simple();
        $this->assertStringContainsString(views::TRIPLE_ADD_DETAIL, $field, $test_name);

        $test_name = 'the name field of a narrow triple add form is not full width';
        $field = $sfm->form_triple_add_simple(view_styles::COL_SM_4);
        $this->assertStringNotContainsString(view_styles::COL_SM_12, $field, $test_name);
    }

    /**
     * @return word the word mathematics with its id and name
     */
    private function math_word(): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::MATH_ID);
        $wrd->set_name(word_names::MATH);
        return $wrd;
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return verb the verb "is measure type for" with its reverse, plural reverse and formula name
     */
    private function measure_verb(user_message $msg): verb
    {
        $vrb = new verb();
        $vrb->api_mapper([
            json_fields::ID => verbs::MEASURE_ID,
            json_fields::NAME => verbs::MEASURE_NAME,
            json_fields::REVERSE => verbs::MEASURE_REVERSE,
            json_fields::REV_PLURAL => verbs::MEASURE_REV_PLURAL,
            json_fields::NAME_IN_FORMULA => verbs::MEASURE_NAME_FORMULA,
        ], $msg);
        return $vrb;
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return source the source of the international system of units with its url and a doi
     */
    private function sib_source(user_message $msg): source
    {
        $src = new source();
        $src->api_mapper([
            json_fields::ID => sources::SIB_ID,
            json_fields::NAME => sources::SIB,
            json_fields::URL => sources::SIB_URL,
            json_fields::DOI => sources::TEST_DOI,
        ], $msg);
        return $src;
    }

    /**
     * the frontend cache that knows the confirm view, because the confirm field asks it for the code id of a view id
     */
    private function set_confirm_view_cache(): void
    {
        global $ui_sys;
        $ui_sys = new data_object();
        $ui_sys->typ_lst_cache = new type_lists();
        $ui_sys->typ_lst_cache->set_system_views([
            [json_fields::ID => views::CONFIRM_EDIT_ID, json_fields::CODE_ID => views::CONFIRM_EDIT],
        ]);
    }

    /**
     * a translator that shows the message id, so that no field label depends on a language
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }
}
