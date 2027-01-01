<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_preview;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the overwrite tables of the my and the others tab, which link each row to the confirm page of the undo or the apply
 */
final class WebUiPreviewTest extends TestCase
{
    // the description of Zurich that the user has set, where the standard word has none
    private const array DESCRIPTION_OF_USER = [
        json_fields::FIELD => fields::FLD_DESCRIPTION,
        json_fields::USR_VALUE => triple_names::CITY_ZH_COM,
        json_fields::STD_VALUE => '',
    ];
    // the same description set by another user
    private const array DESCRIPTION_OF_PARTNER = [
        json_fields::FIELD => fields::FLD_DESCRIPTION,
        json_fields::USER_NAME => users::SYSTEM_TEST_PARTNER_NAME,
        json_fields::USR_VALUE => triple_names::CITY_ZH_COM,
        json_fields::STD_VALUE => '',
    ];

    private mixed $prev_ui_sys = null;
    // a url key that would end the html attribute and add a script
    private const string KEY_QUOTE = '"><script>';
    private mixed $prev_sys = null;
    private mixed $prev_mtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->prev_ui_sys = $ui_sys ?? null;
        $this->prev_sys = $sys ?? null;
        $this->prev_mtr = $mtr ?? null;
        // a request cache without a user, which is a user who is not logged in
        $ui_sys = WebPhraseFixture::request_cache();
        // a log entry would open the database, so it is only counted
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->prev_ui_sys;
        $sys = $this->prev_sys;
        $mtr = $this->prev_mtr;
    }

    public function test_popup_changes(): void
    {
        $test_name = 'the confirm form keeps the exclusion, whose url key is a number for php';
        $msg = new user_message();
        $html = new html_base();
        $url = [
            url_var::MASK => views::WORD_EDIT_ID,
            url_var::NAME => word_names::ZH,
            url_var::EXCLUDED => url_var::TRUE,
            self::KEY_QUOTE => '',
            url_var::DESCRIPTION => [triple_names::CITY_ZH_COM],
        ];
        $pop_html = new ui_preview()->popup_changes($msg, $url, null, true);
        $field = $html->form_hidden(url_var::EXCLUDED, url_var::TRUE);
        $this->assertStringContainsString($field, $pop_html, $test_name);

        $test_name = '... and a field with a text as url key';
        $field = $html->form_hidden(url_var::NAME, word_names::ZH);
        $this->assertStringContainsString($field, $pop_html, $test_name);

        $test_name = '... but not a list';
        $list_name = html_base::NAME . '="' . url_var::DESCRIPTION . '"';
        $this->assertStringNotContainsString($list_name, $pop_html, $test_name);

        $test_name = '... but not a key that is no url var';
        $this->assertStringNotContainsString(htmlspecialchars(self::KEY_QUOTE), $pop_html, $test_name);
        $this->assertStringNotContainsString(self::KEY_QUOTE, $pop_html, $test_name);
    }

    public function test_user_overwrites_table(): void
    {
        $test_name = 'a user who is not logged in has no overwrites';
        $msg = new user_message();
        $preview = new ui_preview();
        $wrd = $this->word();
        $wrd->user_overwrites = [self::DESCRIPTION_OF_USER];
        $ovr_html = $preview->user_overwrites_table($wrd, $msg);
        $this->assertSame('', $ovr_html, $test_name);

        $test_name = 'a user sees the own description with the undo icon';
        $this->set_user($msg);
        $ovr_html = $preview->user_overwrites_table($wrd, $msg);
        $this->assertStringContainsString(triple_names::CITY_ZH_COM, $ovr_html, $test_name);
        $this->assertStringContainsString(icons::UNDO, $ovr_html, $test_name);
    }

    public function test_other_overwrites_table(): void
    {
        $test_name = 'a user who is not logged in sees no overwrites of other users';
        $msg = new user_message();
        $preview = new ui_preview();
        $wrd = $this->word();
        $wrd->other_overwrites = [self::DESCRIPTION_OF_PARTNER];
        $ovr_html = $preview->other_overwrites_table($wrd, $msg);
        $this->assertSame('', $ovr_html, $test_name);

        $test_name = 'a user sees the description of another user with the apply icon';
        $this->set_user($msg);
        $ovr_html = $preview->other_overwrites_table($wrd, $msg);
        $this->assertStringContainsString(users::SYSTEM_TEST_PARTNER_NAME, $ovr_html, $test_name);
        $this->assertStringContainsString(icons::APPLY, $ovr_html, $test_name);
    }

    /**
     * @return word the word Zurich, which is the object of the page
     */
    private function word(): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::ZH_ID);
        $wrd->set_name(word_names::ZH);
        return $wrd;
    }

    /**
     * a user with an id as the user of the request, whose profile decides which fields are shown
     * @param user_message $msg to collect the problems of the api mapping of the user
     */
    private function set_user(user_message $msg): void
    {
        global $ui_sys;
        $ui_sys->typ_lst_cache = WebUserFixture::type_cache();
        $ui_sys->usr = WebUserFixture::ip_only($msg);
    }
}
