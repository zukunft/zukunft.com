<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class UiListTest extends TestCase
{
    // the id of the first source of the calculator test page, because its sources exist in no database
    private const int CALC_SOURCE_FIRST_ID = 1;

    // the id of the next triple, counted down like the calculator triples of test_triples
    private int $trp_id = triple_names::CALC_FIRST_ID;

    private mixed $prev_ui_sys = null;
    private mixed $prev_sys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        $this->prev_ui_sys = $ui_sys ?? null;
        $this->prev_sys = $sys ?? null;
        // without the caches a url names the view by its code id and a step sends no progress line
        $ui_sys = null;
        $sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        $ui_sys = $this->prev_ui_sys;
        $sys = $this->prev_sys;
    }

    public function test_copies_progress(): void
    {
        $test_name = 'the progress line of a copy names the copy in quotes';
        $zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $res = new result();
        $res->grp->add($zh);
        $prg_txt = ui_list::copies_progress(1, $res, 1);
        $name_txt = chars::TERM_DELIMITER . word_names::ZH . chars::TERM_DELIMITER;
        $this->assertStringContainsString($name_txt, $prg_txt, $test_name);

        $test_name = '... and a copy without phrases by empty quotes';
        $res = new result();
        $prg_txt = ui_list::copies_progress(1, $res, 1);
        $name_txt = chars::TERM_DELIMITER . chars::TERM_DELIMITER;
        $this->assertStringContainsString($name_txt, $prg_txt, $test_name);
    }

    public function test_html_step(): void
    {
        $test_name = 'without a request cache a step returns the result of its work';
        $list = new ui_list();
        $step_txt = $list->html_step(ui_list::STEP_CALC_NOTES, fn() => word_names::ZH);
        $this->assertSame(word_names::ZH, $step_txt, $test_name);

        $test_name = '... and a step without a result returns nothing';
        $step_txt = $list->html_step(ui_list::STEP_CALC_NOTES, fn() => null);
        $this->assertNull($step_txt, $test_name);
    }

    public function test_calculator_report_url(): void
    {
        $test_name = 'the report url of a page names the calculator view, the page phrase and the report';
        $list = new ui_list();
        $rpt_url = $list->calculator_report_url(word_names::ZH_ID);
        $msk_par = url_var::MASK . url_var::EQ . views::CALCULATOR;
        $id_par = url_var::ID . url_var::EQ . word_names::ZH_ID;
        $rpt_par = url_var::REPORT . url_var::EQ . url_var::TRUE;
        $exp_url = api::MAIN_SCRIPT . url_var::PAR . $msk_par . url_var::ADD . $id_par . url_var::ADD . $rpt_par;
        $this->assertSame($exp_url, $rpt_url, $test_name);

        $test_name = '... but without the page phrase if it is not saved yet';
        $rpt_url = $list->calculator_report_url(0);
        $exp_url = api::MAIN_SCRIPT . url_var::PAR . $msk_par . url_var::ADD . $rpt_par;
        $this->assertSame($exp_url, $rpt_url, $test_name);
    }

    public function test_prior_names(): void
    {
        $test_name = 'the prior of a phrase is the phrase that it follows';
        $list = new ui_list();
        $dto = new data_object();
        $be = WebPhraseFixture::word_phrase(word_names::BE_ID, word_names::BE);
        $zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $vrb = WebPhraseFixture::named_verb(verbs::FOLLOW_ID, verbs::FOLLOW, verbs::FOLLOW_NAME);
        $this->link($dto->phr_lst, $be, $vrb, $zh);
        $pri_names = $list->prior_names($dto);
        $this->assertSame([word_names::BE => word_names::ZH], $pri_names, $test_name);

        $test_name = '... but a phrase that is only a kind of another has none';
        $dto = new data_object();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $this->link($dto->phr_lst, $be, $vrb, $zh);
        $pri_names = $list->prior_names($dto);
        $this->assertSame([], $pri_names, $test_name);
    }

    public function test_result_width(): void
    {
        $test_name = 'a page sets the width of its result panel by the value of the result width keyword';
        $msg = new user_message();
        $list = new ui_list();
        $zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $be = WebPhraseFixture::word_phrase(word_names::BE_ID, word_names::BE);
        $kwd = $this->keyword(triples::CALCULATOR_RESULT_WIDTH);
        $val_lst = new value_list();
        $val_lst->add($this->value([$zh, $kwd], triple_names::CALC_RESULT_WIDTH), $msg);
        $width = $list->result_width($zh, $val_lst);
        $this->assertSame(triple_names::CALC_RESULT_WIDTH, $width, $test_name);

        $test_name = '... but another page keeps the standard width';
        $width = $list->result_width($be, $val_lst);
        $this->assertNull($width, $test_name);
    }

    public function test_refs_of_phrase(): void
    {
        $test_name = 'the references of a phrase loaded for its page are its own references';
        $msg = new user_message();
        $list = new ui_list();
        $wrd = $this->word(word_names::ZH_ID, word_names::ZH);
        $ref_lst = new ref_list();
        $wrd->ref_lst = $ref_lst;
        $lst = $list->refs_of_phrase($wrd, $msg, null);
        $this->assertSame($ref_lst, $lst, $test_name);

        $test_name = '... but a phrase that is not saved yet has none';
        $wrd = $this->word(0, word_names::ZH);
        $lst = $list->refs_of_phrase($wrd, $msg, null);
        $is_empty = $lst->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_calculation_context(): void
    {
        $test_name = 'a side result is selected by the page phrase and the phrase of the row';
        $list = new ui_list();
        $phr_lst = new phrase_list();
        $wrd = $this->word(word_names::ZH_ID, word_names::ZH);
        $zh = $wrd->phrase();
        $inh = WebPhraseFixture::word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $ctn = WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $y20 = WebPhraseFixture::word_phrase(word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $row = $this->has($phr_lst, $zh, $inh);
        $row_y20 = $this->has($phr_lst, $zh, $y20);
        $vrb = WebPhraseFixture::named_verb(verbs::WITH_ID, verbs::WITH, verbs::WITH_NAME);
        $this->link($phr_lst, $row, $vrb, $ctn);
        $calc = new calculator($zh, $phr_lst);
        $ctx = $list->calculation_side_context($calc, $wrd, $row);
        $ctx_names = array_map(fn(phrase $phr) => $phr->name(), $ctx);
        $this->assertSame([word_names::ZH, word_names::INHABITANTS], $ctx_names, $test_name);

        $test_name = '... but a phrase that is no row has no row phrase';
        $ctx = $list->calculation_side_context($calc, $wrd, $inh);
        $row_phr = $ctx[1];
        $this->assertNull($row_phr, $test_name);

        $test_name = 'a cell of a row is selected by the page phrase, the phrase of the row and its filter';
        $ctx = $list->calculation_row_context($calc, $wrd, $row);
        $ctx_names = array_map(fn(phrase $phr) => $phr->name(), $ctx);
        $this->assertSame([word_names::ZH, word_names::INHABITANTS, word_names::CANTON], $ctx_names, $test_name);

        $test_name = '... but a row without a filter has no filter phrase';
        $ctx = $list->calculation_row_context($calc, $wrd, $row_y20);
        $flt = $ctx[2];
        $this->assertNull($flt, $test_name);
    }

    public function test_calculator_number_names(): void
    {
        $test_name = 'the phrase of a number field names a value that no assumption repeats';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = new phrase_list();
        $zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $inh = WebPhraseFixture::word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $ctn = WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $grp = $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_INPUT));
        $itm_inh = $this->has($phr_lst, $grp, $inh);
        $itm_ctn = $this->has($phr_lst, $grp, $ctn);
        $this->has($phr_lst, $ctn, $this->keyword(triples::FIELD_PHRASE_SELECTOR_TYPE));
        $calc = new calculator($zh, $phr_lst);
        $dto = new data_object();
        $dto->phr_lst = $phr_lst;
        $num_names = $list->calculator_number_names($calc, [$itm_inh, $itm_ctn], $dto, $msg);
        $this->assertSame([word_names::INHABITANTS], $num_names, $test_name);

        $test_name = '... but not the phrase of a phrase selector';
        $num_names = $list->calculator_number_names($calc, [$itm_ctn], $dto, $msg);
        $this->assertSame([], $num_names, $test_name);
    }

    public function test_calculator_phrase_cells(): void
    {
        $test_name = 'a phrase column shows the phrase of a stored number with a source of the row';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = new phrase_list();
        $zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $be = WebPhraseFixture::word_phrase(word_names::BE_ID, word_names::BE);
        $cur = WebPhraseFixture::word_phrase(word_names::CURRENCY_ID, word_names::CURRENCY);
        $eur = WebPhraseFixture::word_phrase(word_names::EUR_ID, word_names::EUR);
        $col = $this->has($phr_lst, $zh, $cur);
        $this->has($phr_lst, $col, $this->keyword(triples::CALCULATOR_PHRASE_COLUMN));
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $this->link($phr_lst, $eur, $vrb, $cur);
        $calc = new calculator($zh, $phr_lst);
        $cols = $calc->columns([$col]);
        $val = $this->value([$be, $eur], values::SAMPLE_FLOAT);
        $val->set_source_id(sources::BFS_ID);
        $val_lst = new value_list();
        $val_lst->add($val, $msg);
        $cells = $list->calculator_phrase_cells($calc, $be, $cols, $val_lst, $msg);
        $this->assertSame([word_names::EUR], $cells, $test_name);

        $test_name = '... but not the phrase of a number without a source';
        $val_lst = new value_list();
        $val_lst->add($this->value([$be, $eur], values::SAMPLE_FLOAT), $msg);
        $cells = $list->calculator_phrase_cells($calc, $be, $cols, $val_lst, $msg);
        $this->assertSame([''], $cells, $test_name);
    }

    public function test_ranked_rows(): void
    {
        $test_name = 'the rows of a table are ranked by the biggest number of the phrase of the ranking';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = new phrase_list();
        $ctn = WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $cty = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $be = WebPhraseFixture::word_phrase(word_names::BE_ID, word_names::BE);
        $inh = WebPhraseFixture::word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $this->link($phr_lst, $zh, $vrb, $cty);
        $this->link($phr_lst, $be, $vrb, $cty);
        $tbl = $this->has($phr_lst, $ctn, $cty);
        $vrb = WebPhraseFixture::named_verb(verbs::RANK_ID, verbs::RANK, verbs::RANK_NAME);
        $this->link($phr_lst, $tbl, $vrb, $inh);
        $calc = new calculator($ctn, $phr_lst);
        $val_lst = new value_list();
        $val_lst->add($this->value([$be, $inh], values::SAMPLE_FLOAT), $msg);
        $val_lst->add($this->value([$zh, $inh], values::CITY_ZH_INHABITANTS_2019), $msg);
        $rows = $list->ranked_rows($calc, $tbl, $cty, $val_lst, $msg);
        $row_names = array_map(fn(phrase $phr) => $phr->name(), $rows);
        $this->assertSame([word_names::ZH, word_names::BE], $row_names, $test_name);

        $test_name = '... but a phrase without a number of the page is no row';
        $val_lst = new value_list();
        $rows = $list->ranked_rows($calc, $tbl, $cty, $val_lst, $msg);
        $this->assertSame([], $rows, $test_name);
    }

    public function test_calculator_source_ids(): void
    {
        $test_name = 'the sources of a page are first the sources that its source order names';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = new phrase_list();
        $wrd = $this->word(word_names::ZH_ID, word_names::ZH);
        $zh = $wrd->phrase();
        $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_SOURCES), triple_names::CALC_SOURCES_COM);
        $calc = new calculator($zh, $phr_lst);
        $src = new source();
        $src->set_id(self::CALC_SOURCE_FIRST_ID);
        $src->set_name(triple_names::CALC_SOURCE_FIRST);
        $dto = new data_object();
        $dto->online = false;
        $dto->phr_lst = $phr_lst;
        $dto->src_lst->add($src, $msg);
        $src_ids = $list->calculator_source_ids($calc, $wrd, $dto, $msg);
        $this->assertSame([self::CALC_SOURCE_FIRST_ID => $src], $src_ids, $test_name);

        $test_name = '... but a page without a source order and without values has none';
        $wrd = $this->word(word_names::CITY_ID, word_names::CITY);
        $calc = new calculator($wrd->phrase(), $phr_lst);
        $src_ids = $list->calculator_source_ids($calc, $wrd, $dto, $msg);
        $this->assertSame([], $src_ids, $test_name);
    }

    public function test_add_start_page_data(): void
    {
        $test_name = 'the start view takes the page phrase from the request cache';
        $msg = new user_message();
        $list = new ui_list();
        $trp = WebPhraseFixture::named_triple(triple_names::GLOBAL_PROBLEM_ID, triple_names::GLOBAL_PROBLEM);
        $trp->code_id = triples::GLOBAL_PROBLEM_CODE_ID;
        $phr = $trp->phrase();
        $dto = new data_object();
        $dto->online = false;
        $dto->phr_lst->add_phrase($phr);
        $page_phr = $list->add_start_page_data($dto, $msg);
        $this->assertSame($phr, $page_phr, $test_name);

        $test_name = '... but an offline cache gets no children of the start view';
        $dto = new data_object();
        $dto->online = false;
        $dto->phr_lst->add_phrase($phr);
        $list->add_start_page_data($dto, $msg);
        $children = $dto->start_lst_children;
        $this->assertNull($children, $test_name);
    }

    /**
     * @param int $id the database id of the word, 0 for a word that is not saved yet
     * @param string $name the name of the word
     * @return word the word of a page, which the functions of a page get instead of its phrase
     */
    private function word(int $id, string $name): word
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        return $wrd;
    }

    /**
     * @param phrase[] $phrases the phrases of the value
     * @param float $number the number of the value
     * @return value the value of the page without a database id
     */
    private function value(array $phrases, float $number): value
    {
        $val = new value();
        foreach ($phrases as $phr) {
            $val->grp->add($phr);
        }
        $val->number = $number;
        return $val;
    }

    /**
     * @param string $name the name of the calculator keyword e.g. triples::CALCULATOR_INPUT
     * @return phrase the keyword as a triple of the system data, which the calculator finds by its name
     */
    private function keyword(string $name): phrase
    {
        $trp = new triple();
        $trp->set_id($this->trp_id--);
        $trp->set_name($name);
        return $trp->phrase();
    }

    /**
     * add the "has a" triple that links a list, an item or a property to the request cache
     *
     * @param phrase_list $phr_lst the request cache that the calculator reads
     * @param phrase $from e.g. the page phrase
     * @param phrase $to e.g. a calculator keyword or the phrase of an item
     * @param string $com the text of a property e.g. the source order, empty for a list, an item or a flag
     * @return phrase the added triple
     */
    private function has(phrase_list $phr_lst, phrase $from, phrase $to, string $com = ''): phrase
    {
        $vrb = WebPhraseFixture::named_verb(verbs::HAS_ID, verbs::HAS, verbs::HAS_NAME);
        return $this->link($phr_lst, $from, $vrb, $to, $com);
    }

    /**
     * add a triple to the request cache, named like the generated name of a triple
     *
     * @param phrase_list $phr_lst the request cache that the calculator reads
     * @param phrase $from the phrase that the triple starts from
     * @param verb $vrb the verb that the triple is selected by
     * @param phrase $to the phrase that the triple points to
     * @param string $com the description of the triple, which is the text of a property
     * @return phrase the added triple
     */
    private function link(phrase_list $phr_lst, phrase $from, verb $vrb, phrase $to, string $com = ''): phrase
    {
        $trp = new triple();
        $trp->set_id($this->trp_id--);
        $trp->set_name($from->name() . ' ' . $vrb->name() . ' ' . $to->name());
        $trp->set_from($from);
        $trp->set_verb($vrb);
        $trp->set_to($to);
        $trp->set_description($com);
        $phr = $trp->phrase();
        $phr_lst->add_phrase($phr);
        return $phr;
    }
}
