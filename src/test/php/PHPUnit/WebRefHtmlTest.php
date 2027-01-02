<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebRefHtmlTest extends TestCase
{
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
        $ui_sys = (object)['typ_lst_cache' => $this->ref_type_cache()];
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_ref_list(): void
    {
        $test_name = 'the reference list shows the external key of each reference';
        $msg = new user_message();
        $ref_lst = new ref_list();
        $ref_lst->add($this->pi_ref($msg), $msg);
        $lst_html = $ref_lst->list($msg);
        $this->assertStringContainsString(refs::PI_KEY, $lst_html, $test_name);

        $test_name = 'an empty reference list shows no reference';
        $ref_lst = new ref_list();
        $lst_html = $ref_lst->list($msg);
        $this->assertSame('', $lst_html, $test_name);
    }

    public function test_source_name_link(): void
    {
        $test_name = 'the link of a source shows its name';
        $msg = new user_message();
        $src = new source();
        $src->api_mapper([json_fields::ID => sources::SIB_ID, json_fields::NAME => sources::SIB], $msg);
        $lnk_html = $src->name_link();
        $this->assertStringContainsString(sources::SIB, $lnk_html, $test_name);

        $test_name = 'the link of a source without description has no tooltip';
        $lnk_html = $src->name_link();
        $this->assertStringNotContainsString(self::TITLE_ATTR, $lnk_html, $test_name);
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return ref the wikidata reference of the word pi, as the api sends it
     */
    private function pi_ref(user_message $msg): ref
    {
        $ref = new ref();
        $ref->api_mapper([
            json_fields::ID => refs::PI_ID,
            json_fields::PREDICATE_ID => ref_types::WIKIDATA_ID,
            json_fields::EXTERNAL_KEY => refs::PI_KEY,
        ], $msg);
        $ref->set_phrase(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        return $ref;
    }

    /**
     * @return type_lists the type cache with the wikidata reference type and its url
     */
    private function ref_type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose url the asserts of the reference list read
        $typ_json = WebSmallFixture::type_json(ref_types::WIKIDATA_ID, ref_types::WIKIDATA, ref_types::WIKIDATA_NAME);
        $typ_json[json_fields::DESCRIPTION] = ref_types::WIKIDATA_COM;
        $typ_json[json_fields::URL] = ref_types::WIKIDATA_ITEM_URL;
        $typ_lst = new type_lists();
        $typ_lst->set_ref_types([$typ_json], $msg);
        return $typ_lst;
    }
}
