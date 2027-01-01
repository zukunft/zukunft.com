<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebListBaseTest extends TestCase
{
    // the names of the two sources of the list on their database id
    private const array SOURCE_NAMES = [sources::SIB_ID => sources::SIB, sources::WIKIDATA_ID => sources::WIKIDATA];
    // the end of the link to the word mathematics
    private const string LINK_MATH = '>' . word_names::MATH . '</' . html_base::A . '>';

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

    public function test_lst_key(): void
    {
        $test_name = 'the names of the list are on their database id';
        $src_lst = $this->two_sources();
        $names = $src_lst->lst_key();
        $this->assertSame(self::SOURCE_NAMES, $names, $test_name);

        $test_name = 'a list without objects has no names';
        $src_lst = new source_list();
        $names = $src_lst->lst_key();
        $this->assertSame([], $names, $test_name);
    }

    public function test_selector(): void
    {
        $test_name = 'the selector offers the names of the list';
        $this->set_id_translator();
        $src_lst = $this->two_sources();
        $sel_html = $src_lst->selector(views::VALUE_EDIT, null, url_var::SOURCE, msg_id::FORM_SELECT_SOURCE);
        $this->assertStringContainsString(sources::WIKIDATA, $sel_html, $test_name);

        $test_name = 'the selector of a list without objects offers no name';
        $src_lst = new source_list();
        $sel_html = $src_lst->selector(views::VALUE_EDIT, null, url_var::SOURCE, msg_id::FORM_SELECT_SOURCE);
        $this->assertStringNotContainsString(sources::WIKIDATA, $sel_html, $test_name);
    }

    public function test_list(): void
    {
        $test_name = 'the list shows each phrase as a link to its page';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $lst_html = $phr_lst->list($msg);
        $this->assertStringContainsString(self::LINK_MATH, $lst_html, $test_name);

        $test_name = 'a list without objects shows nothing';
        $phr_lst = new phrase_list();
        $lst_html = $phr_lst->list($msg);
        $this->assertSame('', $lst_html, $test_name);
    }

    public function test_file_selector(): void
    {
        $test_name = 'the file field of the file selector suggests the given file name';
        $this->set_id_translator();
        $src_lst = new source_list();
        $form_html = $src_lst->file_selector(views::IMPORT, files::BASE_VIEWS_FILE);
        $this->assertStringContainsString(files::BASE_VIEWS_FILE, $form_html, $test_name);

        $test_name = 'the file field without a given file name suggests no file';
        $form_html = $src_lst->file_selector(views::IMPORT);
        $this->assertStringNotContainsString(files::BASE_VIEWS_FILE, $form_html, $test_name);
    }

    /**
     * @return source_list the two sources as the api sends them
     */
    private function two_sources(): source_list
    {
        $src_lst = new source_list();
        $src_lst->api_mapper_list([
            [json_fields::ID => sources::SIB_ID, json_fields::NAME => sources::SIB],
            [json_fields::ID => sources::WIKIDATA_ID, json_fields::NAME => sources::WIKIDATA],
        ], new source());
        return $src_lst;
    }

    /**
     * a translator that shows the message id, so that no label depends on a language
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
