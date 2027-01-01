<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;

final class WebSourceTest extends TestCase
{
    // the option of the source sib, as the selector writes it if the source is preselected
    private const string SIB_SELECTED = '<' . html_base::OPTION . ' value="' . sources::SIB_ID . '"  selected >';
    // the hidden field with the opening source type, which the confirm view compares with the selected type
    private const string PRE_PDF = 'name="' . url_var::PRE . url_var::SOURCE_TYPE
        . '" value="' . source_types::PDF_ID . '"';
    // the ids of view_types.csv, for which view_types has only the code id
    private const int VIEW_TYPE_WORD_ID = 11;
    private const int VIEW_TYPE_SOURCE_ID = 14;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        global $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $this->previousSys = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        global $sys;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
        $sys = $this->previousSys;
    }

    public function test_doi(): void
    {
        $test_name = 'the doi of a source is the doi that the api sends';
        $msg = new user_message();
        $src = $this->source_of([json_fields::DOI => sources::TEST_DOI], $msg);
        $doi = $src->doi();
        $this->assertSame(sources::TEST_DOI, $doi, $test_name);

        $test_name = 'a source without doi has no doi';
        $src = $this->source_of([json_fields::URL => sources::SIB_URL], $msg);
        $doi = $src->doi();
        $this->assertNull($doi, $test_name);
    }

    public function test_url_or_doi(): void
    {
        $test_name = 'the url of a source is used before its doi';
        $msg = new user_message();
        $src = $this->source_of([json_fields::URL => sources::SIB_URL, json_fields::DOI => sources::TEST_DOI], $msg);
        $url = $src->url_or_doi();
        $this->assertSame(sources::SIB_URL, $url, $test_name);

        $test_name = 'a source without url links to the doi.org page of its doi';
        $src = $this->source_of([json_fields::DOI => sources::TEST_DOI], $msg);
        $url = $src->url_or_doi();
        $this->assertSame(def::LINK_DOI . sources::TEST_DOI, $url, $test_name);

        $test_name = 'a source without url and without doi has no link';
        $src = $this->source_of([], $msg);
        $url = $src->url_or_doi();
        $this->assertSame('', $url, $test_name);
    }

    public function test_sandbox_fld_order(): void
    {
        $test_name = 'the change preview shows the fields of a source in the order of all source fields';
        $src = new source();
        $fld_lst = $src->sandbox_fld_order();
        $this->assertSame(source_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the field order of a source has no field of a reference';
        $fld_lst = $src->sandbox_fld_order();
        $this->assertNotContains(ref_fields::FLD_EX_KEY, $fld_lst, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the doi field of a source is posted as the doi url var';
        $src = new source();
        $fld_map = $src->db_fld_to_url();
        $doi_var = $fld_map[fields::FLD_DOI];
        $this->assertSame(url_var::DOI, $doi_var, $test_name);

        $test_name = 'the id of a source is no editable field';
        $fld_map = $src->db_fld_to_url();
        $this->assertArrayNotHasKey(source_fields::FLD_ID, $fld_map, $test_name);
    }

    public function test_url(): void
    {
        $test_name = 'the url of a source is the url that the api sends';
        $msg = new user_message();
        $src = $this->source_of([json_fields::URL => sources::SIB_URL], $msg);
        $url = $src->url();
        $this->assertSame(sources::SIB_URL, $url, $test_name);

        $test_name = 'a source without url has no url';
        $src = $this->source_of([json_fields::DOI => sources::TEST_DOI], $msg);
        $url = $src->url();
        $this->assertNull($url, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the tip of a source is its name';
        $msg = new user_message();
        $src = $this->source_of([], $msg);
        $tip = $src->name_tip();
        $this->assertSame(sources::SIB, $tip, $test_name);

        $test_name = 'the tip of a new source is empty';
        $src = new source();
        $tip = $src->name_tip();
        $this->assertSame('', $tip, $test_name);
    }

    public function test_source_selector(): void
    {
        $test_name = 'the source selector preselects the source itself';
        global $mtr;
        $mtr = new Translator();
        $msg = new user_message();
        $src = $this->source_of([], $msg);
        $sel_html = $src->source_selector(views::SOURCE_EDIT, $msg, '', $this->sources($msg), true);
        $this->assertStringContainsString(self::SIB_SELECTED, $sel_html, $test_name);

        $test_name = 'the source selector of a new source preselects no source';
        $src = new source();
        $sel_html = $src->source_selector(views::SOURCE_EDIT, $msg, '', $this->sources($msg), true);
        $this->assertStringNotContainsString(self::SIB_SELECTED, $sel_html, $test_name);
    }

    public function test_source_type_selector(): void
    {
        $test_name = 'the type selector sends the type of the source as the opening value';
        global $mtr;
        global $ui_sys;
        $mtr = new Translator();
        $msg = new user_message();
        $typ_lst = $this->type_cache($msg);
        $src = $this->source_of([], $msg);
        $src->set_type_id(source_types::PDF_ID);
        $sel_html = $src->source_type_selector(views::SOURCE_EDIT, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_PDF, $sel_html, $test_name);

        // a busy log writer only counts the error, so that it needs no database (see log_msg)
        $test_name = 'a missing type list is reported as an internal error';
        global $sys;
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $ui_sys = (object)['typ_lst_cache' => $typ_lst];
        $src->source_type_selector(views::SOURCE_EDIT, null, $msg);
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_view_selector(): void
    {
        $test_name = 'the view selector of a source offers the views for sources';
        global $mtr;
        global $ui_sys;
        $mtr = new Translator();
        $msg = new user_message();
        $ui_sys = (object)['typ_lst_cache' => $this->type_cache($msg)];
        $msk_lst = $this->source_and_word_views($msg);
        $src = $this->source_of([], $msg);
        $sel_html = $src->view_selector(views::SOURCE_EDIT, $msk_lst, $msg);
        $this->assertStringContainsString(views::SOURCE_NAME, $sel_html, $test_name);

        $test_name = 'the view selector of a source does not offer the views for words';
        $sel_html = $src->view_selector(views::SOURCE_EDIT, $msk_lst, $msg);
        $this->assertStringNotContainsString(views::WORD_NAME, $sel_html, $test_name);
    }

    /**
     * @param array $json_fld the api json fields of the source beside its id and name e.g. the url or the doi
     * @param user_message $msg to collect the problems of the api mapping
     * @return source the source sib with the given fields, as the api sends it
     */
    private function source_of(array $json_fld, user_message $msg): source
    {
        $src = new source();
        $src->api_mapper([json_fields::ID => sources::SIB_ID, json_fields::NAME => sources::SIB] + $json_fld, $msg);
        return $src;
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return source_list the cached sources of a selector, which contain only the source sib
     */
    private function sources(user_message $msg): source_list
    {
        $src_lst = new source_list();
        $src_lst->add($this->source_of([], $msg), $msg);
        return $src_lst;
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return type_lists the type cache with the source types pdf and csv and the view types of sources and words
     */
    private function type_cache(user_message $msg): type_lists
    {
        $typ_lst = new type_lists();
        $typ_lst->set_source_types([
            WebSmallFixture::type_json(source_types::PDF_ID, source_types::PDF, source_types::PDF),
            WebSmallFixture::type_json(source_types::CSV_ID, source_types::CSV, source_types::CSV),
        ], $msg);
        // the code id as the name of the view types, which have no name const
        $typ_lst->set_view_types([
            WebSmallFixture::type_json(self::VIEW_TYPE_SOURCE_ID, view_types::SOURCE, view_types::SOURCE),
            WebSmallFixture::type_json(self::VIEW_TYPE_WORD_ID, view_types::WORD, view_types::WORD),
        ], $msg);
        return $typ_lst;
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return view_list the view for sources and the word view
     */
    private function source_and_word_views(user_message $msg): view_list
    {
        $msk_lst = new view_list();
        $msk_lst->add($this->view(views::SOURCE_ID, views::SOURCE_NAME, self::VIEW_TYPE_SOURCE_ID), $msg);
        $msk_lst->add($this->view(views::WORD_ID, views::WORD_NAME, self::VIEW_TYPE_WORD_ID), $msg);
        return $msk_lst;
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @param int $type_id the id of the view type
     * @return view the view with the id, the name and the type
     */
    private function view(int $id, string $name, int $type_id): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        $msk->set_type_id($type_id);
        return $msk;
    }
}
