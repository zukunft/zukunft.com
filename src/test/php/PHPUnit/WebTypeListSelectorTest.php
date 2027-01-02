<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\types\component_link_type_list;
use Zukunft\ZukunftCom\main\php\web\types\component_type_list;
use Zukunft\ZukunftCom\main\php\web\types\formula_link_type_list;
use Zukunft\ZukunftCom\main\php\web\types\formula_type_list;
use Zukunft\ZukunftCom\main\php\web\types\job_type_list;
use Zukunft\ZukunftCom\main\php\web\types\language_form_list;
use Zukunft\ZukunftCom\main\php\web\types\language_list;
use Zukunft\ZukunftCom\main\php\web\types\phrase_type_list;
use Zukunft\ZukunftCom\main\php\web\types\position_type_list;
use Zukunft\ZukunftCom\main\php\web\types\protection;
use Zukunft\ZukunftCom\main\php\web\types\ref_type_list;
use Zukunft\ZukunftCom\main\php\web\types\share;
use Zukunft\ZukunftCom\main\php\web\types\source_type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\types\user_profile;
use Zukunft\ZukunftCom\main\php\web\types\view_link_type_list;
use Zukunft\ZukunftCom\main\php\web\types\view_relation_type_list;
use Zukunft\ZukunftCom\main\php\web\types\view_style_list;
use Zukunft\ZukunftCom\main\php\web\types\view_type_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\user\user_type_list;

/**
 * the selector of each frontend type list, which differs from the others only by its field name and its label
 */
final class WebTypeListSelectorTest extends TestCase
{
    // the html form of the selectors
    private const string FORM = 'type_form';
    // the option of the measure type, which each list of this test holds, if it is preselected
    private const string TYPE_SELECTED = '<option value="' . phrase_types::MEASURE_ID . '"  selected >'
        . phrase_types::MEASURE_NAME . '</option>';
    // the dummy option that asks the user to select a type, shown by the test translator as its message id
    private const string NOTHING_SELECTED = '<option value="0" selected>' . msg_id::PLEASE_SELECT->value . '</option>';

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
        // a translator that shows the message id, so that the label of each list does not depend on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_type_selector(): void
    {
        $test_name = 'the used type is preselected in the field of the given name';
        $typ_lst = $this->with_type(new type_list());
        $sel_html = $typ_lst->type_selector(self::FORM, phrase_types::MEASURE_ID, url_var::PHRASE_TYPE);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::PHRASE_TYPE . '"', $sel_html, $test_name);

        $test_name = 'a type that is not in the list is not preselected';
        $sel_html = $typ_lst->type_selector(self::FORM, phrase_types::NORMAL_ID, url_var::PHRASE_TYPE);
        $this->assertStringNotContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
    }

    public function test_type_list(): void
    {
        $test_name = 'a plain type list preselects the used type with the type label';
        $typ_lst = $this->with_type(new type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_FIELD_TYPE->value, $sel_html, $test_name);

        $test_name = 'a plain type list without the used type asks to select one';
        $sel_html = new type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_component_link_type_list(): void
    {
        $test_name = 'the component link type selector preselects the used type';
        $typ_lst = $this->with_type(new component_link_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::COMPONENT_LINK_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_COMPONENT_LINK_TYPE->value, $sel_html, $test_name);

        $test_name = 'a component link type selector without the used type asks to select one';
        $sel_html = new component_link_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_component_type_list(): void
    {
        $test_name = 'the component type selector preselects the used type';
        $typ_lst = $this->with_type(new component_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::COMPONENT_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_COMPONENT_TYPE->value, $sel_html, $test_name);

        $test_name = 'a component type selector without the used type asks to select one';
        $sel_html = new component_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_formula_link_type_list(): void
    {
        $test_name = 'the formula link type selector preselects the used type';
        $typ_lst = $this->with_type(new formula_link_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::FORMULA_LINK_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_FORMULA_LINK_TYPE->value, $sel_html, $test_name);

        $test_name = 'a formula link type selector without the used type asks to select one';
        $sel_html = new formula_link_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_formula_type_list(): void
    {
        $test_name = 'the formula type selector preselects the used type';
        $typ_lst = $this->with_type(new formula_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::FORMULA_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_FORMULA_TYPE->value, $sel_html, $test_name);

        $test_name = 'a formula type selector without the used type asks to select one';
        $sel_html = new formula_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_job_type_list(): void
    {
        $test_name = 'the job type selector preselects the used type';
        $typ_lst = $this->with_type(new job_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::JOB_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_JOB_TYPE->value, $sel_html, $test_name);

        $test_name = 'a job type selector without the used type asks to select one';
        $sel_html = new job_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_language_form_list(): void
    {
        $test_name = 'the language form selector preselects the used form';
        $typ_lst = $this->with_type(new language_form_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::LANGUAGE_FORM . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_LANGUAGE_FORM->value, $sel_html, $test_name);

        $test_name = 'a language form selector without the used form asks to select one';
        $sel_html = new language_form_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_language_list(): void
    {
        $test_name = 'the language selector preselects the used language';
        $typ_lst = $this->with_type(new language_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::LANGUAGE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_LANGUAGE->value, $sel_html, $test_name);

        $test_name = 'a language selector without the used language asks to select one';
        $sel_html = new language_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_phrase_type_list(): void
    {
        $test_name = 'the phrase type selector preselects the used type';
        $typ_lst = $this->with_type(new phrase_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::PHRASE_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_PHRASE_TYPE->value, $sel_html, $test_name);

        $test_name = 'a phrase type selector without the used type asks to select one';
        $sel_html = new phrase_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_position_type_list(): void
    {
        $test_name = 'the position type selector preselects the used type';
        $typ_lst = $this->with_type(new position_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::POSITION_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_COMPONENT_POS_TYPE->value, $sel_html, $test_name);

        $test_name = 'a position type selector without the used type asks to select one';
        $sel_html = new position_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_protection(): void
    {
        $test_name = 'the protection selector preselects the used protection';
        $typ_lst = $this->with_type(new protection());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::PROTECTION . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_PROTECTION_TYPE->value, $sel_html, $test_name);

        $test_name = 'a protection selector without the used protection asks to select one';
        $sel_html = new protection()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_ref_type_list(): void
    {
        $test_name = 'the reference type selector preselects the used type';
        $typ_lst = $this->with_type(new ref_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::REF_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_REF_TYPE->value, $sel_html, $test_name);

        $test_name = 'a reference type selector without the used type asks to select one';
        $sel_html = new ref_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_share(): void
    {
        $test_name = 'the share selector preselects the used share type';
        $typ_lst = $this->with_type(new share());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::SHARE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_SHARE_TYPE->value, $sel_html, $test_name);

        $test_name = 'a share selector without the used share type asks to select one';
        $sel_html = new share()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_source_type_list(): void
    {
        $test_name = 'the source type selector preselects the used type';
        $typ_lst = $this->with_type(new source_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::SOURCE_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_SOURCE_TYPE->value, $sel_html, $test_name);

        $test_name = 'a source type selector without the used type asks to select one';
        $sel_html = new source_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_user_profile(): void
    {
        $test_name = 'the user profile selector preselects the used profile';
        $typ_lst = $this->with_type(new user_profile());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::USER_PROFILE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_USER_PROFILE->value, $sel_html, $test_name);

        $test_name = 'a user profile selector without the used profile asks to select one';
        $sel_html = new user_profile()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_user_type_list(): void
    {
        $test_name = 'the user type selector preselects the used type with the type label';
        $typ_lst = $this->with_type(new user_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::USER_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_FIELD_TYPE->value, $sel_html, $test_name);

        $test_name = 'a user type selector without the used type asks to select one';
        $sel_html = new user_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_view_link_type_list(): void
    {
        $test_name = 'the view link type selector preselects the used type';
        $typ_lst = $this->with_type(new view_link_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::VIEW_LINK_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_VIEW_LINK_TYPE->value, $sel_html, $test_name);

        $test_name = 'a view link type selector without the used type asks to select one';
        $sel_html = new view_link_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_view_relation_type_list(): void
    {
        $test_name = 'the view relation type selector preselects the used type';
        $typ_lst = $this->with_type(new view_relation_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::VIEW_RELATION_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_VIEW_RELATION_TYPE->value, $sel_html, $test_name);

        $test_name = 'a view relation type selector without the used type asks to select one';
        $sel_html = new view_relation_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_view_style_list(): void
    {
        $test_name = 'the view style selector preselects the used style';
        $typ_lst = $this->with_type(new view_style_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::STYLE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_VIEW_STYLE->value, $sel_html, $test_name);

        $test_name = 'a view style selector without the used style asks to select one';
        $sel_html = new view_style_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    public function test_view_type_list(): void
    {
        $test_name = 'the view type selector preselects the used type';
        $typ_lst = $this->with_type(new view_type_list());
        $sel_html = $typ_lst->selector(self::FORM, phrase_types::MEASURE_ID);
        $this->assertStringContainsString(self::TYPE_SELECTED, $sel_html, $test_name);
        $this->assertStringContainsString('name="' . url_var::VIEW_TYPE . '"', $sel_html, $test_name);
        $this->assertStringContainsString(msg_id::FORM_SELECT_VIEW_TYPE->value, $sel_html, $test_name);

        $test_name = 'a view type selector without the used type asks to select one';
        $sel_html = new view_type_list()->selector(self::FORM, null);
        $this->assertStringContainsString(self::NOTHING_SELECTED, $sel_html, $test_name);
    }

    /**
     * @param type_list $typ_lst an empty list of the type list class under test
     * @return type_list the given list with the measure type, because each list shows its types the same way
     */
    private function with_type(type_list $typ_lst): type_list
    {
        $msg = new user_message(); // not reported: a fixture, whose type the asserts of the selector read
        $typ_lst->set_from_json_array([
            WebSmallFixture::type_json(phrase_types::MEASURE_ID, phrase_types::MEASURE, phrase_types::MEASURE_NAME),
        ], $msg);
        return $typ_lst;
    }
}
