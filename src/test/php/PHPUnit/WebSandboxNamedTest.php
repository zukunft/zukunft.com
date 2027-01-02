<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebSandboxNamedTest extends TestCase
{
    // a German text with the sharp s and the same text as it is written in Swiss German
    private const string TEXT_SHARP_S = 'Straße';
    private const string TEXT_SWISS = 'Strasse';
    // the name pi with its description as tooltip
    private const string PI_WITH_TIP = '<span title="' . word_names::PI_COM . '" ' . html_base::TOGGLE_TOOLTIP . '>'
        . word_names::PI . '</span>';
    // the link to the edit view of the group of pi, which is named by its code id without the view cache
    private const string LINK_GROUP_PI = url_var::MASK . url_var::EQ . views::GROUP_EDIT . '&amp;'
        . url_var::ID . url_var::EQ . values::PI_ID . '"';
    // the plural of the measure verb as the body of its link and its name with the english plural suffix
    private const string MEASURE_PLURAL_BODY = '>' . verbs::MEASURE_PLURAL . '</' . html_base::A . '>';
    private const string MEASURE_PLURAL_EN = verbs::MEASURE_NAME . languages::DEFAULT_PLURAL_SUFFIX;

    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previousSys = $sys ?? null;
        $sys = null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previousSys;
    }

    public function test_display(): void
    {
        $test_name = 'a named object is described by its name';
        $wrd = new word();
        $wrd->set_name(word_names::PI);
        $wrd_txt = $wrd->display();
        $this->assertSame(word_names::PI, $wrd_txt, $test_name);

        $test_name = 'a new named object is described by an empty text';
        $wrd = new word();
        $wrd_txt = $wrd->display();
        $this->assertSame('', $wrd_txt, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the name is shown with the description as tooltip';
        $wrd = new word();
        $wrd->set_name(word_names::PI);
        $wrd->set_description(word_names::PI_COM);
        $tip_html = $wrd->name_tip();
        $this->assertSame(self::PI_WITH_TIP, $tip_html, $test_name);

        $test_name = 'a name without description is shown without tooltip';
        $wrd->set_description(null);
        $tip_html = $wrd->name_tip();
        $this->assertStringNotContainsString(html_base::TOGGLE_TOOLTIP, $tip_html, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the name of a group links to the edit view of the group';
        $grp = new group();
        $grp->set_id(values::PI_ID);
        $grp->set_name(groups::TN_READ);
        $lnk_html = $grp->name_link();
        $this->assertStringContainsString(self::LINK_GROUP_PI, $lnk_html, $test_name);

        $test_name = 'a group without description gets no tooltip';
        $lnk_html = $grp->name_link();
        $this->assertStringNotContainsString(html_base::TITLE_HTML, $lnk_html, $test_name);
    }

    public function test_name_link_plural(): void
    {
        $test_name = 'the plural of a verb is linked';
        $vrb = WebPhraseFixture::named_verb(verbs::MEASURE_ID, verbs::MEASURE, verbs::MEASURE_NAME);
        $vrb->plural = verbs::MEASURE_PLURAL;
        $lnk_html = $vrb->name_link_plural();
        $this->assertStringContainsString(self::MEASURE_PLURAL_BODY, $lnk_html, $test_name);

        $test_name = 'a verb without plural gets no english plural suffix in another language';
        $vrb = WebPhraseFixture::named_verb(verbs::MEASURE_ID, verbs::MEASURE, verbs::MEASURE_NAME);
        $lnk_html = $vrb->name_link_plural(languages::TRANSLATE);
        $this->assertStringNotContainsString(self::MEASURE_PLURAL_EN, $lnk_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the name of the url is the name of the object';
        $msg = new user_message();
        $vrb = new verb();
        $vrb->url_mapper([url_var::ID => verbs::IS_ID, url_var::NAME => verbs::IS_NAME], $msg);
        $vrb_name = $vrb->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'a url without name and id clears the name and logs the missing name';
        global $sys;
        $sys = $this->busy_log_writer();
        $vrb->url_mapper([url_var::DESCRIPTION => verbs::IS_COM], $msg);
        $vrb_name = $vrb->name();
        $dropped = $sys->log_dropped;
        $this->assertSame('', $vrb_name, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_get_usage(): void
    {
        $test_name = 'the usage of a triple is the usage that the backend has counted';
        $trp = new triple();
        $trp->usage = triple_names::SYSTEM_TEST_ADD_USAGE;
        $usage = $trp->get_usage();
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_USAGE, $usage, $test_name);

        $test_name = 'a new triple is not used';
        $trp = new triple();
        $usage = $trp->get_usage();
        $this->assertSame(0, $usage, $test_name);
    }

    public function test_set_description(): void
    {
        $test_name = 'the description that is set is the description of the triple';
        $trp = new triple();
        $trp->set_description(triple_names::SYSTEM_TEST_ADD_COM);
        $trp_com = $trp->get_description();
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_COM, $trp_com, $test_name);

        $test_name = 'a description set to null removes the description';
        $trp->set_description(null);
        $trp_com = $trp->get_description();
        $this->assertSame('', $trp_com, $test_name);
    }

    public function test_description_to_edit(): void
    {
        $test_name = 'the edit form of a Swiss German page keeps the stored description with the sharp s';
        $msg = new user_message();
        $msg->lan = languages::SWISS_GERMAN;
        $wrd = $this->pi_word_with_description($msg);
        $wrd_com = $wrd->description_to_edit();
        $this->assertSame(self::TEXT_SHARP_S, $wrd_com, $test_name);

        $test_name = 'a description changed by the user is edited as written';
        $wrd->set_description(self::TEXT_SWISS);
        $wrd_com = $wrd->description_to_edit();
        $this->assertSame(self::TEXT_SWISS, $wrd_com, $test_name);
    }

    public function test_calc_view_id(): void
    {
        $test_name = 'a word without view has no calculated view';
        $wrd = new word();
        $msk_id = $wrd->calc_view_id();
        $this->assertSame(0, $msk_id, $test_name);

        $test_name = 'the own view of a word is not the calculated view';
        $wrd->view_id = views::WORD_ID;
        $msk_id = $wrd->calc_view_id();
        $this->assertSame(0, $msk_id, $test_name);
    }

    public function test_owner_name(): void
    {
        $test_name = 'the owner name is the name of the user who owns the word';
        $wrd = new word();
        $wrd->set_owner_name(users::TEST_USER_NAME);
        $own_name = $wrd->owner_name();
        $this->assertSame(users::TEST_USER_NAME, $own_name, $test_name);

        $test_name = 'a word without owner has an empty owner name';
        $wrd->set_owner_name(null);
        $own_name = $wrd->owner_name();
        $this->assertSame('', $own_name, $test_name);
    }

    public function test_set_type_id(): void
    {
        $test_name = 'the type that is set is the type of the formula';
        $msg = new user_message();
        $frm = new formula();
        $frm->set_type_id(formula_types::CALC_ID);
        $typ_id = $frm->type_id($msg);
        $this->assertSame(formula_types::CALC_ID, $typ_id, $test_name);

        $test_name = 'a type set without id removes the type of the formula';
        $frm->set_type_id();
        $typ_id = $frm->type_id($msg);
        $this->assertNull($typ_id, $test_name);
    }

    /**
     * @param user_message $msg with the language of the page, which decides how the description is shown
     * @return word the word pi with a German description with the sharp s, as the api sends it
     */
    private function pi_word_with_description(user_message $msg): word
    {
        $wrd = new word();
        $wrd->api_mapper([
            json_fields::ID => word_names::PI_ID,
            json_fields::NAME => word_names::PI,
            json_fields::DESCRIPTION => self::TEXT_SHARP_S,
        ], $msg);
        return $wrd;
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so that a logged warning is only counted; without the backend types, which a url mapper asks for the views
     * @return object the system object with only the vars that the log functions and the url mapper read and write
     */
    private function busy_log_writer(): object
    {
        return (object)[
            'typ_lst' => null,
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
        ];
    }
}
