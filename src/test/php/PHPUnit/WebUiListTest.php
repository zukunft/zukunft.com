<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebUiListTest extends TestCase
{
    // the number of inhabitants of the page phrase, which the value list shows
    private const float INHABITANTS = 1500.0;
    // the result of the page phrase and how the result list shows it
    private const float RESULT_VALUE = 0.5;
    private const string RESULT_NUMBER = '0.5';

    private mixed $prev_ui_sys = null;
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
        // the phrase types, because a number is formatted as a percent if one of its phrases is a percent
        $ui_sys = WebPhraseFixture::request_cache();
        // a log entry would open the database, so it is only counted
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        // a translator that shows the message id, so that no text depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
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

    public function test_value_input_fields(): void
    {
        $test_name = 'a value of the page is a number field labelled by its other phrases';
        $msg = new user_message();
        $list = new ui_list();
        $wrd = $this->word_with_inhabitants(null, $msg);
        $fld_html = $list->value_input_fields($wrd, $msg, $this->request_cache());
        $this->assertStringContainsString(word_names::INHABITANTS, $fld_html, $test_name);

        $test_name = '... but a page without values has no field';
        $fld_html = $list->value_input_fields($this->word(), $msg, $this->request_cache());
        $this->assertSame('', $fld_html, $test_name);

        $test_name = 'a phrase name with html code is shown as text in the label';
        $name = '<script>';
        $val = new value();
        $val->grp->add($wrd->phrase());
        $val->grp->add(WebPhraseFixture::word_phrase(word_names::INHABITANT_ID, $name));
        $val->number = self::INHABITANTS;
        $wrd->val_lst = new value_list();
        $wrd->val_lst->add($val, $msg);
        $fld_html = $list->value_input_fields($wrd, $msg, $this->request_cache());
        $this->assertStringContainsString(htmlspecialchars($name), $fld_html, $test_name);
        $this->assertStringNotContainsString($name, $fld_html, $test_name);
    }

    public function test_sources_used(): void
    {
        $test_name = 'the source of a value of the page is listed';
        $msg = new user_message();
        $list = new ui_list();
        $src = new source();
        $src->set_id(sources::BFS_ID);
        $src->set_name(sources::BFS);
        $wrd = $this->word_with_inhabitants($src, $msg);
        $src_html = $list->sources_used($wrd, $msg, $this->request_cache());
        $this->assertStringContainsString(sources::BFS, $src_html, $test_name);

        $test_name = '... but a value without a source lists none';
        $wrd = $this->word_with_inhabitants(null, $msg);
        $src_html = $list->sources_used($wrd, $msg, $this->request_cache());
        $this->assertSame('', $src_html, $test_name);
    }

    public function test_value_chart(): void
    {
        $test_name = 'a word with a value gets a chart';
        $msg = new user_message();
        $list = new ui_list();
        $wrd = $this->word_with_inhabitants(null, $msg);
        $chart_html = $list->value_chart($wrd, $msg, $this->request_cache());
        $this->assertNotSame('', $chart_html, $test_name);

        $test_name = '... but a word without a value gets none';
        $chart_html = $list->value_chart($this->word(), $msg, $this->request_cache());
        $this->assertSame('', $chart_html, $test_name);
    }

    public function test_formula_notes(): void
    {
        $test_name = 'the description of the formula of a result of the page is a note';
        $msg = new user_message();
        $list = new ui_list();
        $dto = $this->request_cache_with_result(formula_names::SCALE_TO_SEC_COM, $msg);
        $note_html = $list->formula_notes($this->word(), $msg, $dto);
        $this->assertStringContainsString(formula_names::SCALE_TO_SEC_COM, $note_html, $test_name);

        $test_name = '... but a formula without a description is no note';
        $dto = $this->request_cache_with_result('', $msg);
        $note_html = $list->formula_notes($this->word(), $msg, $dto);
        $this->assertSame('', $note_html, $test_name);
    }

    public function test_values_similar(): void
    {
        $test_name = 'a value without similar values says so';
        $msg = new user_message();
        $list = new ui_list();
        $val = $this->value($this->word()->phrase(), null);
        $val->values_similar = new value_list();
        $sim_html = $list->values_similar($val, $msg);
        $this->assertSame(msg_id::INFO_NO_SIMILAR_VALUES->value, $sim_html, $test_name);

        $test_name = '... but a missing value is reported';
        $msg->log_test_only = true;
        $list->values_similar(null, $msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

    // the field definitions of a page are triples and values of the request cache, which only the page test fills:
    // only the page without a request cache is tested

    public function test_input_fields(): void
    {
        $test_name = 'without the request cache the page has no input field';
        $msg = new user_message();
        $list = new ui_list();
        $fld_html = $list->input_fields($this->word(), $msg, null, views::CALCULATOR, []);
        $this->assertSame('', $fld_html, $test_name);
    }

    public function test_assumption_fields(): void
    {
        $test_name = 'without the request cache the page has no assumption';
        $msg = new user_message();
        $list = new ui_list();
        $fld_html = $list->assumption_fields($this->word(), $msg, null, views::CALCULATOR, []);
        $this->assertSame('', $fld_html, $test_name);
    }

    public function test_formulas_of_parents(): void
    {
        $test_name = 'the formulas of a parent are listed below the parent';
        $msg = new user_message();
        $list = new ui_list();
        $wrd = $this->word_with_parent_formula($msg);
        $frm_html = $list->formulas_of_parents($wrd);
        $this->assertStringContainsString(word_names::CITY, $frm_html, $test_name);
        $this->assertStringContainsString(formula_names::SCALE_TO_SEC, $frm_html, $test_name);

        $test_name = 'a word without parent formulas lists none';
        $frm_html = $list->formulas_of_parents($this->word());
        $this->assertSame('', $frm_html, $test_name);
    }

    public function test_views_related(): void
    {
        $test_name = 'the views of a word are listed';
        $msg = new user_message();
        $list = new ui_list();
        $msk = new view();
        $msk->set_id(views::WORD_ID);
        $msk->set_name(views::WORD_NAME);
        $msk_lst = new view_list();
        $msk_lst->add($msk, $msg);
        $wrd = $this->word();
        $wrd->view_lst = $msk_lst;
        $msk_html = $list->views_related($wrd);
        $this->assertStringContainsString(views::WORD_NAME, $msk_html, $test_name);

        $test_name = 'a word without related views lists none';
        $msk_html = $list->views_related($this->word());
        $this->assertSame('', $msk_html, $test_name);
    }

    public function test_ref_list_word(): void
    {
        $test_name = 'a word without references gets the icon to add one';
        $msg = new user_message();
        $list = new ui_list();
        $wrd = $this->word();
        $wrd->ref_lst = new ref_list();
        $ref_html = $list->ref_list_word($wrd, $msg, $this->request_cache());
        $this->assertStringContainsString(icons::ADD, $ref_html, $test_name);

        $test_name = 'a formula has no reference list';
        $ref_html = $list->ref_list_word(new formula(), $msg, $this->request_cache());
        $this->assertSame('', $ref_html, $test_name);
    }

    public function test_phrases_related(): void
    {
        $test_name = 'the triples that point to a phrase are listed';
        $msg = new user_message();
        $list = new ui_list();
        $wrd = $this->city_with_zurich($msg);
        $phr_html = $list->phrases_related($msg, $wrd);
        $this->assertStringContainsString(triple_names::CITY_ZH, $phr_html, $test_name);

        $test_name = 'without a phrase no related phrases are listed';
        $phr_html = $list->phrases_related($msg);
        $this->assertSame('', $phr_html, $test_name);
    }

    public function test_results_related(): void
    {
        $test_name = 'a result of the page is listed';
        $msg = new user_message();
        $list = new ui_list();
        $dto = $this->request_cache_with_result(formula_names::SCALE_TO_SEC_COM, $msg);
        $res_html = $list->results_related($this->word(), $msg, $dto);
        $this->assertStringContainsString(self::RESULT_NUMBER, $res_html, $test_name);

        $test_name = 'a page without results lists none';
        $res_html = $list->results_related($this->word(), $msg, $this->request_cache());
        $this->assertSame('', $res_html, $test_name);
    }

    public function test_phrases_of_formula(): void
    {
        $test_name = 'the phrases assigned to a formula are listed';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = new phrase_list();
        $phr_lst->add($this->word()->phrase(), $msg);
        $frm = new formula();
        $frm->phr_lst = $phr_lst;
        $phr_html = $list->phrases_of_formula($frm, $msg, $this->request_cache(), true);
        $this->assertStringContainsString(word_names::ZH, $phr_html, $test_name);

        $test_name = '... but a formula without assigned phrases lists none';
        $phr_html = $list->phrases_of_formula(new formula(), $msg, $this->request_cache(), true);
        $this->assertStringNotContainsString(word_names::ZH, $phr_html, $test_name);
    }

    public function test_values_most_relevant(): void
    {
        $test_name = 'the values of a word are listed';
        $msg = new user_message();
        $list = new ui_list();
        $this->set_number_format();
        $wrd = $this->word_with_inhabitants(null, $msg);
        $val_html = $list->values_most_relevant($wrd, $msg, $this->request_cache());
        $this->assertStringContainsString(word_names::INHABITANTS, $val_html, $test_name);

        $test_name = '... but a word without values lists none';
        $val_html = $list->values_most_relevant($this->word(), $msg, $this->request_cache());
        $this->assertSame('', $val_html, $test_name);
    }

    public function test_values_by_triple(): void
    {
        $test_name = 'the values of a triple are listed';
        $msg = new user_message();
        $list = new ui_list();
        $this->set_number_format();
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $val_lst = new value_list();
        $val_lst->add($this->value($trp->phrase(), null), $msg);
        $trp->val_lst = $val_lst;
        $val_html = $list->values_by_triple($trp, $msg, $this->request_cache());
        $this->assertStringContainsString(word_names::INHABITANTS, $val_html, $test_name);

        $test_name = '... but a triple without values lists none';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $val_html = $list->values_by_triple($trp, $msg, $this->request_cache());
        $this->assertSame('', $val_html, $test_name);
    }

    /**
     * @return word the word Zurich, which is the phrase of the page
     */
    private function word(): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::ZH_ID);
        $wrd->set_name(word_names::ZH);
        return $wrd;
    }

    /**
     * @param user_message $msg to collect the problems of adding the formula
     * @return word the word Zurich with a formula of its parent city, as it is loaded for its page
     */
    private function word_with_parent_formula(user_message $msg): word
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        $frm_lst = new formula_list();
        $frm_lst->add($frm, $msg);
        $wrd = $this->word();
        $phr = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $wrd->parent_formulas = [['phrase' => $phr, 'formulas' => $frm_lst]];
        return $wrd;
    }

    /**
     * @param user_message $msg to collect the problems of adding the triple
     * @return word the word city with the triple Zurich (city) as its related phrase, as it is loaded for its page
     */
    private function city_with_zurich(user_message $msg): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::CITY_ID);
        $wrd->set_name(word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $from = $this->word()->phrase();
        $to = $wrd->phrase();
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $from, $vrb, $to);
        $phr_lst = new phrase_list();
        $phr_lst->add($trp->phrase(), $msg);
        $wrd->phr_lst = $phr_lst;
        return $wrd;
    }

    /**
     * @param source|null $src the source of the number of inhabitants, null for a number without a source
     * @param user_message $msg to collect the problems of adding the value
     * @return word the word Zurich with its number of inhabitants as it is loaded for its page
     */
    private function word_with_inhabitants(?source $src, user_message $msg): word
    {
        $wrd = $this->word();
        $val_lst = new value_list();
        $val_lst->add($this->value($wrd->phrase(), $src), $msg);
        $wrd->val_lst = $val_lst;
        return $wrd;
    }

    /**
     * @param phrase $phr the phrase of the page
     * @param source|null $src the source of the number, null for a number without a source
     * @return value the number of inhabitants of the page phrase
     */
    private function value(phrase $phr, ?source $src): value
    {
        $val = new value();
        $val->grp->add($phr);
        $val->grp->add(WebPhraseFixture::word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS));
        $val->number = self::INHABITANTS;
        $val->src = $src;
        return $val;
    }

    /**
     * the config of the request cache, because a number from 1000 on is shown with its thousand separator
     */
    private function set_number_format(): void
    {
        global $ui_sys;
        $ui_sys->cfg = new config();
    }

    /**
     * @return data_object the request cache of a page without a backend call
     */
    private function request_cache(): data_object
    {
        $dto = new data_object();
        $dto->online = false;
        return $dto;
    }

    /**
     * @param string $com the description of the formula of the result
     * @param user_message $msg to collect the problems of adding the result and the formula
     * @return data_object the request cache with a result of the page phrase and its formula
     */
    private function request_cache_with_result(string $com, user_message $msg): data_object
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        $frm->set_description($com);
        $res = new result();
        $res->grp->add($this->word()->phrase());
        $res->frm = $frm;
        $res->number = self::RESULT_VALUE;
        $dto = $this->request_cache();
        $dto->res_lst->add($res, $msg);
        $dto->frm_lst->add($frm, $msg);
        return $dto;
    }
}
