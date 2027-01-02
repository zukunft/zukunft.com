<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the parts of a page of html_base that depend on the request: the change rights of the user, the language, the
 * font, colours and logo of the config, the static pages, the frames, the links to a stylesheet, a refresh and a view
 */
final class WebHtmlBasePageTest extends TestCase
{
    // the style and the tooltip of an edit icon for a user who can save the change
    private const array STYLE_TIP_EDIT = [styles::HEADING_ICON_INLINE, msg_id::EDIT->value];
    private const string HREF_GITHUB = html_base::HREF . '="' . def::LINK_GITHUB . '"';
    private const string REFRESH_GITHUB = 'url=' . def::LINK_GITHUB;
    // a url with a scheme that a link must not have
    private const string URL_SCRIPT = 'javascript:void(0)';
    // a font that would end the css rule, so that css could misread it
    private const string FONT_INVALID = 'Arial;} p {';
    private const string THEME_STYLE = html_base::THEME_BEGIN . '<' . html_base::STYLE . '>';
    private const string PAGE_WITH_MARKERS = html_base::THEME_BEGIN . html_base::THEME_END;
    private const string PAGE_WITHOUT_MARKERS = '<' . html_base::HTML . '></' . html_base::HTML . '>';
    private const string BOLD_START = '<' . html_base::B . '>';
    private const string BOLD_MATH = self::BOLD_START . word_names::MATH . '</' . html_base::B . '>';
    // the url of the local pod, from which a html test snapshot gets the styles
    private const string BASE_HOST = 'http://localhost';
    private const string BASE_URL = self::BASE_HOST . '/';
    private const string STYLE_URL = self::BASE_HOST . files::STYLE_HTML;
    // a line of a diagram with its numbers, its colour style and the tooltip of each number
    private const array LINE_GREY = [[1.0, -2.0], styles::STYLE_GREY, [word_names::MATH, word_names::PI]];
    private const array LINE_PLAIN = [[1.0, -2.0], '', [word_names::MATH, word_names::PI]];
    private const string MAX_TEXT = '2';
    private const string SVG_START = '<' . html_base::SVG;
    private const string ID_MATH = url_var::ADD . url_var::ID . url_var::EQ . word_names::MATH_ID;
    private const string ID_VAR = url_var::ADD . url_var::ID . url_var::EQ;
    // the calling page of a link, which is the page of the word pi
    private const array URL_PI = [url_var::MASK => views::WORD, url_var::ID => word_names::PI_ID];
    private const string BACK_PI = url_var::BACK . url_var::ID . url_var::EQ . word_names::PI_ID;
    private const string BACK_VIEW = url_var::BACK . url_var::MASK . url_var::EQ;
    private const string ALT_POD = html_base::ALT . '="' . POD_NAME . '"';

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without the request cache the user is not blocked and the views are named by their code id
        $ui_sys = null;
        $sys = null;
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_change_blocked(): void
    {
        $test_name = 'a user of whom only the ip is known cannot change';
        $this->set_blocked_user();
        $blocked = html_base::change_blocked();
        $this->assertTrue($blocked, $test_name);

        $test_name = 'without the request cache the user is not blocked';
        global $ui_sys;
        $ui_sys = null;
        $blocked = html_base::change_blocked();
        $this->assertFalse($blocked, $test_name);
    }

    public function test_change_style_and_tip(): void
    {
        $test_name = 'a user who can change gets the style and the tooltip unchanged';
        $html = new html_base();
        $style_tip = $html->change_style_and_tip(styles::HEADING_ICON_INLINE, msg_id::EDIT->value);
        $this->assertSame(self::STYLE_TIP_EDIT, $style_tip, $test_name);

        $test_name = 'a user who cannot change gets the style grey and the request to log in';
        $this->set_blocked_user();
        [$style, $tooltip] = $html->change_style_and_tip(styles::HEADING_ICON_INLINE, msg_id::EDIT->value);
        $this->assertStringContainsString(styles::STYLE_GREY, $style, $test_name);
        $this->assertStringContainsString(msg_id::CHANGE_LOGIN_REQUIRED->value, $tooltip, $test_name);
    }

    public function test_change_icon(): void
    {
        $test_name = 'the change icon links to the url with the icon and the tooltip';
        $html = new html_base();
        $icon_html = $html->change_icon(def::LINK_GITHUB, icons::EDIT, msg_id::EDIT->value);
        $this->assertStringContainsString(self::HREF_GITHUB, $icon_html, $test_name);
        $this->assertStringContainsString(icons::EDIT, $icon_html, $test_name);
        $this->assertStringNotContainsString(styles::STYLE_GREY, $icon_html, $test_name);

        $test_name = 'the change icon of a user who cannot change is grey';
        $this->set_blocked_user();
        $icon_html = $html->change_icon(def::LINK_GITHUB, icons::EDIT, msg_id::EDIT->value);
        $this->assertStringContainsString(styles::STYLE_GREY, $icon_html, $test_name);
    }

    public function test_page_language(): void
    {
        $test_name = 'the language of the page is the language of the request cache';
        global $ui_sys;
        $ui_sys = (object)['lan' => languages::TRANSLATE];
        $lan = html_base::page_language();
        $this->assertSame(languages::TRANSLATE, $lan, $test_name);

        $test_name = 'without the request cache the page is in the default language';
        $ui_sys = null;
        $lan = html_base::page_language();
        $this->assertSame(languages::DEFAULT, $lan, $test_name);
    }

    public function test_theme_style(): void
    {
        $test_name = 'without config the page gets the fallback font';
        $html = new html_base();
        $msg = new user_message();
        $theme = $html->theme_style($msg);
        $is_ok = $msg->is_ok();
        $this->assertStringContainsString(def::FALLBACK_FONT, $theme, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        $test_name = 'a configured font that css could misread is reported and replaced by the fallback';
        $this->set_text_config(self::FONT_INVALID);
        $theme = $html->theme_style($msg);
        $has_msg = $msg->has_msg_id(msg_id::CONFIG_FONT_INVALID);
        $this->assertTrue($has_msg, $test_name);
        $this->assertStringNotContainsString(self::FONT_INVALID, $theme, $test_name);
    }

    public function test_static_page(): void
    {
        $test_name = 'the font and colours are written between the markers of a static page';
        $html = new html_base();
        $msg = new user_message();
        $page = $html->static_page(self::PAGE_WITH_MARKERS, $msg);
        $this->assertStringContainsString(self::THEME_STYLE, $page, $test_name);

        // a busy log writer only counts the error, so that it needs no database (see log_msg)
        $test_name = 'a static page without markers stays unchanged and is reported as an internal error';
        global $sys;
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $page = $html->static_page(self::PAGE_WITHOUT_MARKERS, $msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::PAGE_WITHOUT_MARKERS, $page, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_frame_start(): void
    {
        $test_name = 'the frame of a long running job shows only the last step';
        $html = new html_base();
        $msg = new user_message();
        $frame = $html->frame_start($msg);
        $this->assertStringStartsWith(html_base::DOC_HTML, $frame, $test_name);
        $this->assertStringContainsString(html_base::CLASS_FRAME_STEP, $frame, $test_name);

        $test_name = 'the frame reports a configured font that css could misread';
        $this->set_text_config(self::FONT_INVALID);
        $html->frame_start($msg);
        $has_msg = $msg->has_msg_id(msg_id::CONFIG_FONT_INVALID);
        $this->assertTrue($has_msg, $test_name);
    }

    public function test_frame_step(): void
    {
        $test_name = 'the step of a long running job is shown in the frame step style';
        $html = new html_base();
        $step = $html->frame_step(word_names::MATH);
        $this->assertStringContainsString(html_base::CLASS_FRAME_STEP, $step, $test_name);
        $this->assertStringContainsString(word_names::MATH, $step, $test_name);

        $test_name = 'the html of a step is shown as text';
        $step = $html->frame_step(self::BOLD_MATH);
        $this->assertStringNotContainsString(self::BOLD_START, $step, $test_name);
    }

    public function test_refresh(): void
    {
        $test_name = 'the refresh loads the url at once';
        $html = new html_base();
        $refresh = $html->refresh(def::LINK_GITHUB);
        $this->assertStringContainsString(self::REFRESH_GITHUB, $refresh, $test_name);

        // a busy log writer only counts the warning, so that it needs no database (see log_msg)
        $test_name = 'a refresh to a script url is not written and reported';
        global $sys;
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $refresh = $html->refresh(self::URL_SCRIPT);
        $dropped = $sys->log_dropped;
        $this->assertSame('', $refresh, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_link_style(): void
    {
        $test_name = 'the stylesheet of a page outside the pod is linked with the pod url';
        $html = new html_base();
        $link = $html->link_style(files::STYLE_HTML, self::BASE_URL);
        $this->assertStringContainsString(self::STYLE_URL, $link, $test_name);

        $test_name = 'the stylesheet of a page of the pod is linked without host';
        $link = $html->link_style(files::STYLE_HTML);
        $this->assertStringNotContainsString(self::BASE_HOST, $link, $test_name);
    }

    public function test_line_diagram(): void
    {
        $test_name = 'the line diagram shows the line in its colour with the text below the first and last number';
        $html = new html_base();
        $svg = $html->line_diagram([self::LINE_GREY], word_names::MATH, word_names::PI, self::MAX_TEXT);
        $this->assertStringStartsWith(self::SVG_START, $svg, $test_name);
        $this->assertStringContainsString(styles::STYLE_GREY, $svg, $test_name);
        $this->assertStringContainsString(word_names::PI, $svg, $test_name);

        $test_name = 'a line without colour style has no class';
        $svg = $html->line_diagram([self::LINE_PLAIN], word_names::MATH, word_names::PI, self::MAX_TEXT);
        $this->assertStringNotContainsString(html_base::CLASS_HTML, $svg, $test_name);
    }

    public function test_url(): void
    {
        $test_name = 'the url of a view names the object';
        $url = html_base::url(views::WORD, word_names::MATH_ID);
        $this->assertStringContainsString(self::ID_MATH, $url, $test_name);

        $test_name = 'the url of a view without object has no id';
        $url = html_base::url(views::WORD);
        $this->assertStringNotContainsString(self::ID_VAR, $url, $test_name);
    }

    public function test_url_back_as_named(): void
    {
        $test_name = 'the url of a named view names the object';
        $html = new html_base();
        $url = $html->url_back_as_named(views::WORD, word_names::MATH_ID);
        $this->assertStringContainsString(self::ID_MATH, $url, $test_name);

        $test_name = 'the url of a named view without object has no id';
        $url = $html->url_back_as_named(views::WORD);
        $this->assertStringNotContainsString(self::ID_VAR, $url, $test_name);
    }

    public function test_icon_link(): void
    {
        $test_name = 'the icon link opens the view of the object and returns to the calling page';
        $html = new html_base();
        $icon_html = $html->icon_link(views::WORD, word_names::MATH_ID, icons::EDIT, msg_id::EDIT->value, self::URL_PI);
        $this->assertStringContainsString(icons::EDIT, $icon_html, $test_name);
        $this->assertStringContainsString(self::BACK_PI, $icon_html, $test_name);

        $test_name = 'the icon link without calling page has no way back';
        $icon_html = $html->icon_link(views::WORD, word_names::MATH_ID, icons::EDIT, msg_id::EDIT->value);
        $this->assertStringNotContainsString(self::BACK_VIEW, $icon_html, $test_name);
    }

    public function test_list(): void
    {
        $test_name = 'the list links each entry to its edit view and ends with the add button';
        $html = new html_base();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $lst_html = $html->list([$vrb], verb::class, self::URL_PI);
        $this->assertStringContainsString(views::VERB_EDIT, $lst_html, $test_name);
        $this->assertStringContainsString(views::VERB_ADD, $lst_html, $test_name);

        $test_name = 'an entry without id is not listed';
        $vrb = WebPhraseFixture::named_verb(0, verbs::IS, verbs::IS_NAME);
        $lst_html = $html->list([$vrb], verb::class);
        $this->assertStringNotContainsString(verbs::IS_NAME, $lst_html, $test_name);
    }

    public function test_logo_big(): void
    {
        $test_name = 'the big logo shows the pod name and links the start page';
        $html = new html_base();
        $logo = $html->logo_big();
        $this->assertStringContainsString(html_base::CLASS_LOGO_BIG, $logo, $test_name);
        $this->assertStringContainsString(self::ALT_POD, $logo, $test_name);

        $test_name = 'the big logo links the configured page instead of the start page';
        $this->set_text_config(def::LINK_GITHUB);
        $logo = $html->logo_big();
        $this->assertStringContainsString(self::HREF_GITHUB, $logo, $test_name);
    }

    public function test_logo_flex(): void
    {
        $test_name = 'the flexible logo shows the pod name in the logo section';
        $html = new html_base();
        $logo = $html->logo_flex();
        $this->assertStringContainsString(html_base::CLASS_LOGO_SECTION, $logo, $test_name);
        $this->assertStringContainsString(self::ALT_POD, $logo, $test_name);

        $test_name = 'the flexible logo links the configured page instead of the start page';
        $this->set_text_config(def::LINK_GITHUB);
        $logo = $html->logo_flex();
        $this->assertStringContainsString(self::HREF_GITHUB, $logo, $test_name);
    }

    /**
     * a translator that shows the message id, so that the test needs no translation file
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

    /**
     * a user of whom only the ip is known as the user of the request, who may not change anything
     */
    private function set_blocked_user(): void
    {
        global $ui_sys;
        $msg = new user_message(); // not reported: a helper, whose user the asserts of the change rights read
        $typ_lst = new type_list();
        $typ_lst->set_from_json_array([
            [
                json_fields::ID => user_profiles::NORMAL_ID,
                json_fields::CODE_ID => user_profiles::IP_ONLY,
                json_fields::NAME => user_profiles::NORMAL_NAME,
            ],
        ], $msg);
        $usr = new user();
        $usr->api_mapper([json_fields::ID => 0, json_fields::PROFILE_ID => user_profiles::NORMAL_ID], $msg);
        $ui_sys = (object)['usr' => $usr, 'typ_lst_cache' => (object)['usr_pro' => $typ_lst]];
    }

    /**
     * a config of the request cache that has the given text for every name, e.g. a text that would end the css rule,
     * so that each font and colour is invalid
     * @param string $text the configured text of every name
     */
    private function set_text_config(string $text): void
    {
        global $ui_sys;
        $cfg = new class ($text) {
            public function __construct(private string $text)
            {
            }

            public function text_by(array $names, array $without = []): ?string
            {
                return $this->text;
            }

            public function value_by(array $names): ?object
            {
                return null;
            }
        };
        $ui_sys = (object)['cfg' => $cfg];
    }
}
