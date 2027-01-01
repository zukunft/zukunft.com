<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebLanguageTest extends TestCase
{
    // the menu entry of German by its local name with the English name as tooltip and by the English name only
    private const string ITEM_DE_LOCAL = '<li><a href="' . api::START_PAGE . url_var::PAR . url_var::LANGUAGE
        . url_var::EQ . languages::TRANSLATE . '" title="' . languages::TRANSLATE_NAME . '">'
        . languages::TRANSLATE_LOCAL_NAME . '</a></li>';
    private const string ITEM_DE = '<li><a href="' . api::START_PAGE . url_var::PAR . url_var::LANGUAGE
        . url_var::EQ . languages::TRANSLATE . '">' . languages::TRANSLATE_NAME . '</a></li>';
    // a user-settable language name with html and its escaped tooltip text
    private const string NAME_HTML = '<b>' . languages::TRANSLATE_NAME . '</b>';
    private const string NAME_ESCAPED = '&lt;b&gt;' . languages::TRANSLATE_NAME . '&lt;/b&gt;';
    // the link to the page of German, which is named by its code id without the view cache
    private const string LINK_DE = url_var::MASK . url_var::EQ . views::LANGUAGE . '&amp;'
        . url_var::ID . url_var::EQ . languages::TRANSLATE_ID . '"';

    public function test_name_link(): void
    {
        $test_name = 'the name of a language links to the page of the language';
        $lan = $this->german();
        $lnk_html = $lan->name_link();
        $this->assertStringContainsString(self::LINK_DE, $lnk_html, $test_name);

        $test_name = 'a language name with html is shown as text and not as html';
        $lan->set_name(self::NAME_HTML);
        $lnk_html = $lan->name_link();
        $this->assertStringNotContainsString(self::NAME_HTML, $lnk_html, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the name tip of a language is its English name';
        $lan = $this->german();
        $tip = $lan->name_tip();
        $this->assertSame(languages::TRANSLATE_NAME, $tip, $test_name);

        $test_name = 'the html of a language name is escaped';
        $lan->set_name(self::NAME_HTML);
        $tip = $lan->name_tip();
        $this->assertSame(self::NAME_ESCAPED, $tip, $test_name);
    }

    public function test_select_list_item(): void
    {
        $test_name = 'the menu entry shows the local name with the English name as tooltip';
        $lan = $this->german();
        $lan->local_name = languages::TRANSLATE_LOCAL_NAME;
        $item = $lan->select_list_item(api::START_PAGE);
        $this->assertSame(self::ITEM_DE_LOCAL, $item, $test_name);

        $test_name = 'a language without local name is shown by its English name';
        $lan = $this->german();
        $item = $lan->select_list_item(api::START_PAGE);
        $this->assertSame(self::ITEM_DE, $item, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the url sets the wiki code and the usage of the language';
        $msg = new user_message();
        $lan = $this->german();
        $lan->url_mapper([
            url_var::ID => languages::TRANSLATE_ID,
            url_var::NAME => languages::TRANSLATE_NAME,
            url_var::LANGUAGE_SYMBOL => languages::TRANSLATE_WIKI,
            url_var::USAGE => languages::TRANSLATE_USAGE,
        ], $msg);
        $wiki_code = $lan->wiki_code;
        $usage = $lan->usage;
        $this->assertSame(languages::TRANSLATE_WIKI, $wiki_code, $test_name);
        $this->assertSame(languages::TRANSLATE_USAGE, $usage, $test_name);

        $test_name = 'a url without the wiki code leaves the language without wiki code';
        $lan = $this->german();
        $lan->url_mapper([url_var::ID => languages::TRANSLATE_ID, url_var::NAME => languages::TRANSLATE_NAME], $msg);
        $wiki_code = $lan->wiki_code;
        $this->assertNull($wiki_code, $test_name);
    }

    /**
     * @return language German with its English name, but without local name, wiki code and usage
     */
    private function german(): language
    {
        return new language(languages::TRANSLATE_ID, languages::TRANSLATE, languages::TRANSLATE_NAME);
    }
}
