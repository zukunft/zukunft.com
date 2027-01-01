<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\verb\verb_list;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebTermHtmlTest extends TestCase
{
    // the start of a link to the word view
    private const string WORD_VIEW_URL = url_var::MASK . '=' . views::WORD;
    // the start of a link to the edit view of a verb
    private const string VERB_EDIT_URL = url_var::MASK . '=' . views::VERB_EDIT;
    // the start of the tooltip of a link
    private const string TITLE_ATTR = html_base::TITLE_HTML . '="';

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = (object)['typ_lst_cache' => WebUserFixture::type_cache()];
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_term_name_link(): void
    {
        $test_name = 'the link of a word term shows the name of the word';
        $phr = WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI);
        $trm = $phr->obj()->term();
        $lnk_html = $trm->name_link();
        $this->assertStringContainsString(word_names::PI, $lnk_html, $test_name);

        $test_name = 'the link of a verb term does not open the word view';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trm = $vrb->term();
        $lnk_html = $trm->name_link();
        $this->assertStringNotContainsString(self::WORD_VIEW_URL, $lnk_html, $test_name);
    }

    public function test_dsp_tbl_cell(): void
    {
        $test_name = 'the table cell of a word term shows the name of the word';
        $phr = WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI);
        $trm = $phr->obj()->term();
        $cell_html = $trm->dsp_tbl_cell(0);
        $this->assertStringContainsString(word_names::PI, $cell_html, $test_name);

        $test_name = 'a verb term has no table cell';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trm = $vrb->term();
        $cell_html = $trm->dsp_tbl_cell(0);
        $this->assertSame('', $cell_html, $test_name);
    }

    public function test_edit_link(): void
    {
        $test_name = 'an admin gets the link to the edit view of a verb';
        $msg = new user_message();
        $msg->usr = WebUserFixture::admin($msg);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trm = $vrb->term();
        $lnk_html = $trm->edit_link($msg);
        $this->assertStringContainsString(self::VERB_EDIT_URL, $lnk_html, $test_name);

        $test_name = 'a user who is not an admin gets no link to the edit view of a verb';
        $msg->usr = WebUserFixture::ip_only($msg);
        $lnk_html = $trm->edit_link($msg);
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_verb_name_link(): void
    {
        $test_name = 'the link of a verb shows its name';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $lnk_html = $vrb->name_link();
        $this->assertStringContainsString(verbs::IS_NAME, $lnk_html, $test_name);

        $test_name = 'the link of a verb without description has no tooltip';
        $lnk_html = $vrb->name_link();
        $this->assertStringNotContainsString(self::TITLE_ATTR, $lnk_html, $test_name);
    }

    public function test_verb_list(): void
    {
        $test_name = 'each verb of the list links to its edit view';
        $msg = new user_message();
        $vrb_lst = new verb_list();
        $vrb_lst->set_from_json_array([[
            json_fields::ID => verbs::IS_ID,
            json_fields::NAME => verbs::IS_NAME,
            json_fields::CODE_ID => verbs::IS,
        ]], $msg);
        $lst_html = $vrb_lst->list(verb::class);
        $this->assertStringContainsString(self::VERB_EDIT_URL, $lst_html, $test_name);

        $test_name = 'an empty verb list links to no edit view';
        $vrb_lst = new verb_list();
        $lst_html = $vrb_lst->list(verb::class);
        $this->assertStringNotContainsString(self::VERB_EDIT_URL, $lst_html, $test_name);
    }
}
