<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\config_tree;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;

final class WebConfigTreeTest extends TestCase
{
    // the css class of one column of the tree
    private const string COLUMN_CLASS = html_base::CLASS_HTML . '="' . styles::CONFIG_COLUMN . '"';
    // the hidden field of the action that clears the cache of all users
    private const string CLEAR_CACHE_FIELD = html_base::NAME . '="' . url_var::ACTION . '" '
        . html_base::VALUE . '="' . url_var::ACTION_CLEAR_CACHE . '"';
    // a font of config.yaml that is not in the font selection
    private const string FONT_UNKNOWN = 'Arial';
    private const string FONT_UNKNOWN_OPTION = html_base::VALUE . '="' . self::FONT_UNKNOWN . '"';
    private const string FONT_SERIF_OPTION = html_base::VALUE . '="' . config_tree::FONT_SERIF . '"';
    // a colour mode of config.yaml that is neither the browser, the light nor the dark mode
    private const string MODE_UNKNOWN = '3';
    private const string MODE_UNKNOWN_OPTION = html_base::VALUE . '="' . self::MODE_UNKNOWN . '"';
    private const string MODE_DARK_OPTION = html_base::VALUE . '="' . def::MODE_DARK . '"';
    // a key whose name matches the search
    private const string SELECT_MARKED = '<' . html_base::MARK . '>' . words::SELECT . '</' . html_base::MARK . '>';
    // the hidden field of the shown scope and the links to show another top level key only
    private const string SCOPE_USER_FIELD = html_base::NAME . '="' . url_var::CONFIG_PART . '" '
        . html_base::VALUE . '="' . words::USER . '"';
    private const string SCOPE_USER_LINK = url_var::CONFIG_PART . url_var::EQ . words::USER . '"';
    private const string SCOPE_SYSTEM_LINK = url_var::CONFIG_PART . url_var::EQ . words::SYSTEM . '"';

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_key_names(): void
    {
        $test_name = 'the names of all keys of the tree are listed once and sorted';
        $cft = new config_tree([
            [
                json_fields::NAME => words::USER,
                json_fields::CONFIG_CHILDREN => [[json_fields::NAME => words::SELECT]],
            ],
            [
                json_fields::NAME => words::SELECT,
                json_fields::CONFIG_CHILDREN => [
                    [
                        json_fields::NAME => words::ENTRIES,
                        json_fields::CONFIG_CHILDREN => [[json_fields::NAME => words::INITIAL]],
                    ],
                    [json_fields::NAME => words::MORE],
                ],
            ],
        ]);
        $names = $cft->key_names($cft->nodes);
        $exp = [words::ENTRIES, words::INITIAL, words::MORE, words::SELECT, words::USER];
        $this->assertSame($exp, $names, $test_name);

        $test_name = 'a tree without keys has no names';
        $cft = new config_tree();
        $names = $cft->key_names($cft->nodes);
        $this->assertSame([], $names, $test_name);
    }

    public function test_columns_html(): void
    {
        $test_name = 'a top level key is shown in a column';
        $cft = new config_tree([[json_fields::NAME => words::USER]]);
        $cols_html = $cft->columns_html($cft->nodes);
        $this->assertStringContainsString(self::COLUMN_CLASS, $cols_html, $test_name);

        $test_name = 'a scope without top level keys leaves out the empty columns';
        $cols_html = $cft->columns_html([]);
        $this->assertStringNotContainsString(self::COLUMN_CLASS, $cols_html, $test_name);
    }

    public function test_clear_cache_form(): void
    {
        $test_name = 'an admin can clear the cache of all users';
        $this->set_id_translator();
        $cft = new config_tree();
        $cft->is_admin = true;
        $form_html = $cft->clear_cache_form();
        $this->assertStringContainsString(self::CLEAR_CACHE_FIELD, $form_html, $test_name);

        $test_name = 'a user who is no admin cannot';
        $cft->is_admin = false;
        $form_html = $cft->clear_cache_form();
        $this->assertSame('', $form_html, $test_name);
    }

    public function test_font_select(): void
    {
        $test_name = 'a font of config.yaml that is not in the list is offered too';
        $this->set_id_translator();
        $cft = new config_tree();
        $sel_html = $cft->font_select(self::FONT_UNKNOWN);
        $this->assertStringContainsString(self::FONT_UNKNOWN_OPTION, $sel_html, $test_name);

        $test_name = 'a font of the list is not offered a second time';
        $sel_html = $cft->font_select(config_tree::FONT_SERIF);
        $cnt = substr_count($sel_html, self::FONT_SERIF_OPTION);
        $this->assertSame(1, $cnt, $test_name);
    }

    public function test_mode_select(): void
    {
        $test_name = 'a colour mode of config.yaml that is not in the list is offered too';
        $this->set_id_translator();
        $cft = new config_tree();
        $sel_html = $cft->mode_select(self::MODE_UNKNOWN);
        $this->assertStringContainsString(self::MODE_UNKNOWN_OPTION, $sel_html, $test_name);

        $test_name = 'a colour mode of the list is not offered a second time';
        $sel_html = $cft->mode_select((string)def::MODE_DARK);
        $cnt = substr_count($sel_html, self::MODE_DARK_OPTION);
        $this->assertSame(1, $cnt, $test_name);
    }

    public function test_hit_list(): void
    {
        $test_name = 'a key that matches the search is marked in the hit list';
        $this->set_id_translator();
        $cft = $this->user_system_tree();
        $hit_html = $cft->hit_list($cft->nodes, words::SELECT);
        $this->assertStringContainsString(self::SELECT_MARKED, $hit_html, $test_name);

        $test_name = 'a search without matching key says that nothing matches';
        $hit_html = $cft->hit_list($cft->nodes, words::INITIAL);
        $this->assertStringContainsString(msg_id::CONFIG_TREE_NO_MATCH->value, $hit_html, $test_name);
    }

    public function test_search_form(): void
    {
        $test_name = 'the search of a scope keeps the scope and links the other top level keys';
        $this->set_id_translator();
        $cft = $this->user_system_tree();
        $form_html = $cft->search_form('', words::USER);
        $this->assertStringContainsString(self::SCOPE_USER_FIELD, $form_html, $test_name);
        $this->assertStringContainsString(self::SCOPE_SYSTEM_LINK, $form_html, $test_name);

        $test_name = 'the shown scope is no link';
        $form_html = $cft->search_form('', words::USER);
        $this->assertStringNotContainsString(self::SCOPE_USER_LINK, $form_html, $test_name);
    }

    /**
     * @return config_tree the tree with the user settings, which have a select key, and the system settings
     */
    private function user_system_tree(): config_tree
    {
        return new config_tree([
            [
                json_fields::NAME => words::USER,
                json_fields::CONFIG_CHILDREN => [[json_fields::NAME => words::SELECT]],
            ],
            [json_fields::NAME => words::SYSTEM],
        ]);
    }

    /**
     * a translator that shows the message id, so that no text of the tree depends on a language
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
