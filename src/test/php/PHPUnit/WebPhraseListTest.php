<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\types\view_type_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebPhraseListTest extends TestCase
{
    // the first chars of city in another case than the name, because the filter ignores the case
    private const string CITY_START = 'CI';
    // both triples of Zurich, which are the children of Zurich
    private const array NAMES_ZURICH = [triple_names::CITY_ZH, triple_names::CANTON_ZURICH];
    // math with an impact before Pi, which is the first by name
    private const array NAMES_BY_IMPACT = [word_names::MATH, word_names::PI];
    private const array NAMES_BY_NAME = [word_names::PI, word_names::MATH];
    // the context url var of the word Zurich and the triple Zurich (city), whose phrase id is negative
    private const string CONTEXT_ZH_AND_CITY_ZH = word_names::ZH_ID . ',-' . triple_names::CITY_ZH_ID;
    private const array IDS_ZH_AND_CITY_ZH = [word_names::ZH_ID, -triple_names::CITY_ZH_ID];
    // the old long url form of the phrases Zurich and city
    private const string ID_URL_ZH_AND_CITY = '&phrase1=' . word_names::ZH_ID . '&phrase2=' . word_names::CITY_ID;
    // the cost calculator by its phrase id, which is negative for a triple, with its view and the phrases it refines
    private const array CALC_REFINES = [
        -triple_names::GLOBAL_CLIMATE_CHANGE_COST_ID => [
            phrase_list::CALC_VIEW => views::CALCULATOR_ID,
            phrase_list::CALC_REFINED => [-triple_names::GLOBAL_WARMING_ID, -triple_names::POTENTIAL_LOSS_ID],
        ],
    ];
    // the view url var of the calculator, which opens the cost calculator
    private const string CALCULATOR_MASK = url_var::MASK . '=' . views::CALCULATOR_ID;
    // the id of the entry view type of view_types.csv, for which view_types has only the code id
    private const int VIEW_TYPE_ENTRY_ID = 2;
    // the link of the word math as the body of a table cell and the start of a table
    private const string MATH_CELL = '>' . word_names::MATH . '</' . html_base::A . '></' . html_base::TD . '>';
    private const string TABLE_START = '<' . html_base::TABLE;

    private mixed $ui_sys_keep = null;
    private mixed $sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys, $sys, $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->sys_keep = $sys ?? null;
        $this->mtr_keep = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys, $sys, $mtr;
        $ui_sys = $this->ui_sys_keep;
        $sys = $this->sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_filter_by_name_start(): void
    {
        $test_name = 'the phrases whose name starts with the typed chars are found ignoring the case';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON), $msg);
        $sel_lst = $phr_lst->filter_by_name_start(self::CITY_START, $msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::CITY], $phr_names, $test_name);

        $test_name = 'no phrase is found if no name starts with the typed chars';
        $sel_lst = $phr_lst->filter_by_name_start(word_names::ZH, $msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_mainly(): void
    {
        $test_name = 'a list of four phrases that are each used once has no dominant phrase';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $phr = $phr_lst->mainly();
        $this->assertNull($phr, $test_name);
    }

    public function test_measure_list_and_ex_measure_list(): void
    {
        $test_name = 'the measure list has only the measure phrases';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr_kwh = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_kwh, $msg);
        $phr_lst->add($phr_math, $msg);
        $sel_lst = $phr_lst->measure_list($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::KWH], $phr_names, $test_name);

        $test_name = 'the list without the measures has only the other phrases';
        $sel_lst = $phr_lst->ex_measure_list($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::MATH], $phr_names, $test_name);

        $test_name = 'a list without a measure phrase has an empty measure list';
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_math, $msg);
        $sel_lst = $phr_lst->measure_list($msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);

        $test_name = 'a list of measure phrases only is empty without the measures';
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_kwh, $msg);
        $sel_lst = $phr_lst->ex_measure_list($msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_scaling_list_and_ex_scaling_list(): void
    {
        $test_name = 'the scaling list has only the scaling phrases';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr_mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_mio, $msg);
        $phr_lst->add($phr_math, $msg);
        $sel_lst = $phr_lst->scaling_list($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::MIO], $phr_names, $test_name);

        $test_name = 'the list without the scalings has only the other phrases';
        $sel_lst = $phr_lst->ex_scaling_list($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::MATH], $phr_names, $test_name);

        $test_name = 'a list without a scaling phrase has an empty scaling list';
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_math, $msg);
        $sel_lst = $phr_lst->scaling_list($msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);

        $test_name = 'a list of scaling phrases only is empty without the scalings';
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_mio, $msg);
        $sel_lst = $phr_lst->ex_scaling_list($msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_info_list_and_ex_info_list(): void
    {
        $test_name = 'the info list has only the information phrases';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $trp = WebPhraseFixture::named_triple(
            triple_names::DEFINITION_YEAR_1967_ID,
            triple_names::DEFINITION_YEAR_1967,
            null,
            null,
            null,
            WebPhraseFixture::INFO_TYPE_ID
        );
        $phr_info = $trp->phrase();
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_info, $msg);
        $phr_lst->add($phr_math, $msg);
        $sel_lst = $phr_lst->info_list($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([triple_names::DEFINITION_YEAR_1967], $phr_names, $test_name);

        $test_name = 'the list without the information phrases has only the other phrases';
        $sel_lst = $phr_lst->ex_info_list($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::MATH], $phr_names, $test_name);

        $test_name = 'a list without an information phrase has an empty info list';
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_math, $msg);
        $sel_lst = $phr_lst->info_list($msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);

        $test_name = 'a list of information phrases only is empty without the information phrases';
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_info, $msg);
        $sel_lst = $phr_lst->ex_info_list($msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_value_quality_phrases(): void
    {
        $test_name = 'the value quality phrases are the phrases that say how a number has been found';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $typ_id = WebPhraseFixture::VALUE_QUALITY_TYPE_ID;
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ASSUMED_ID, word_names::ASSUMED, $typ_id), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $sel_lst = $phr_lst->value_quality_phrases($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::ASSUMED], $phr_names, $test_name);

        $test_name = 'a list without a value quality phrase has no value quality phrases';
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $sel_lst = $phr_lst->value_quality_phrases($msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_chemical_formula_names(): void
    {
        $test_name = 'the names of the chemical formulas of the list are found';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $typ_id = WebPhraseFixture::CHEMICAL_FORMULA_TYPE_ID;
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CO2_ID, word_names::CO2, $typ_id), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $phr_names = $phr_lst->chemical_formula_names($msg);
        $this->assertSame([word_names::CO2], $phr_names, $test_name);

        $test_name = 'a list without a chemical formula has no chemical formula names';
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $phr_names = $phr_lst->chemical_formula_names($msg);
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_symbol_of(): void
    {
        $test_name = 'the symbol of a phrase is the from side of its symbol triple';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr_lst = $this->mio_symbol_cache($msg);
        $phr_mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $phr_sym = $phr_lst->symbol_of($phr_mio, $msg);
        $sym_name = $phr_sym->name();
        $this->assertSame(word_names::MIO_SHORT, $sym_name, $test_name);

        $test_name = 'a phrase without a symbol triple has no symbol';
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_sym = $phr_lst->symbol_of($phr_math, $msg);
        $this->assertNull($phr_sym, $test_name);
    }

    public function test_symbol_phrases(): void
    {
        $test_name = 'a list whose phrases have no known symbol has no symbol phrases';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr_mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_mio, $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $sel_lst = $phr_lst->symbol_phrases($msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_sort_definitions_of(): void
    {
        $test_name = 'an order triple gives the condition of its from side and the column of its to side';
        $msg = new user_message();
        $trp_cond = WebPhraseFixture::named_triple(
            triple_names::NUMERIC_DESCENDING_ID, triple_names::NUMERIC_DESCENDING);
        $trp_cond->code_id = table_orders::NUMERIC_DESC->value;
        $trp_loss = WebPhraseFixture::named_triple(triple_names::POTENTIAL_LOSS_ID, triple_names::POTENTIAL_LOSS);
        $vrb = WebPhraseFixture::named_verb(verbs::OF_ID, verbs::OF, verbs::OF_NAME);
        $trp_order = WebPhraseFixture::named_triple(
            triple_names::NUMERIC_DESC_OF_LOSS_ID,
            triple_names::NUMERIC_DESC_OF_LOSS,
            $trp_cond->phrase(),
            $vrb,
            $trp_loss->phrase()
        );
        $phr_lst = new phrase_list();
        $ord_lst = $phr_lst->sort_definitions_of([$trp_order->phrase()], $msg);
        $cnt = count($ord_lst);
        [$ord_cond, $phr_col] = $ord_lst[0];
        $col_name = $phr_col->name();
        $this->assertSame(1, $cnt, $test_name);
        $this->assertSame(table_orders::NUMERIC_DESC, $ord_cond, $test_name);
        $this->assertSame(triple_names::POTENTIAL_LOSS, $col_name, $test_name);
    }

    public function test_column_and_unit(): void
    {
        $test_name = 'a column defined in a unit gives the column phrase and the unit';
        $trp_gain = WebPhraseFixture::named_triple(triple_names::POTENTIAL_GAIN_ID, triple_names::POTENTIAL_GAIN);
        $phr_eur = WebPhraseFixture::word_phrase(word_names::EUR_ID, word_names::EUR);
        $vrb = WebPhraseFixture::named_verb(verbs::IN_ID, verbs::IN, verbs::IN_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::POTENTIAL_GAIN_IN_EUR_ID,
            triple_names::POTENTIAL_GAIN_IN_EUR,
            $trp_gain->phrase(),
            $vrb,
            $phr_eur
        );
        $phr_lst = new phrase_list();
        [$phr_col, $phr_unit] = $phr_lst->column_and_unit($trp->phrase());
        $col_name = $phr_col->name();
        $unit_name = $phr_unit->name();
        $this->assertSame(triple_names::POTENTIAL_GAIN, $col_name, $test_name);
        $this->assertSame(word_names::EUR, $unit_name, $test_name);

        $test_name = 'a column defined by a word is the word in any unit';
        $phr_loss = WebPhraseFixture::word_phrase(word_names::LOSS_ID, word_names::LOSS);
        [$phr_col, $phr_unit] = $phr_lst->column_and_unit($phr_loss);
        $col_name = $phr_col->name();
        $this->assertSame(word_names::LOSS, $col_name, $test_name);
        $this->assertNull($phr_unit, $test_name);

        $test_name = 'without a column definition there is neither a column nor a unit';
        [$phr_col, $phr_unit] = $phr_lst->column_and_unit(null);
        $this->assertNull($phr_col, $test_name);
        $this->assertNull($phr_unit, $test_name);
    }

    public function test_parent_triples(): void
    {
        $test_name = 'the parent triples of a phrase are the triples with the phrase as the to side';
        $msg = new user_message();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $phr_lst = $this->zurich_triples($vrb, $msg);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $sel_lst = $phr_lst->parent_triples($phr_city, $msg, $vrb);
        $phr_names = $sel_lst->names();
        $this->assertSame([triple_names::CITY_ZH], $phr_names, $test_name);

        $test_name = 'a phrase that is only the from side of the triples has no parent triples';
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $sel_lst = $phr_lst->parent_triples($phr_zh, $msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);

        $test_name = 'a triple with another verb is no parent triple of the verb';
        $vrb_sym = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $sel_lst = $phr_lst->parent_triples($phr_city, $msg, $vrb_sym);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_parent_triples_ex_verbs(): void
    {
        $test_name = 'the triples to a phrase are kept if their verb is not excluded';
        $msg = new user_message();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $phr_lst = $this->zurich_triples($vrb, $msg);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $sel_lst = $phr_lst->parent_triples_ex_verbs($phr_city, [verbs::SYMBOL_ID], $msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([triple_names::CITY_ZH], $phr_names, $test_name);

        $test_name = 'the triples to a phrase with an excluded verb are removed';
        $sel_lst = $phr_lst->parent_triples_ex_verbs($phr_city, [verbs::IS_ID], $msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_children(): void
    {
        $test_name = 'the children of a phrase are the triples with the phrase as the from side';
        $msg = new user_message();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $phr_lst = $this->zurich_triples($vrb, $msg);
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $sel_lst = $phr_lst->children($phr_zh, $msg, $vrb);
        $phr_names = $sel_lst->names();
        $this->assertSame(self::NAMES_ZURICH, $phr_names, $test_name);

        $test_name = 'a phrase that is only the to side of the triples has no children';
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $sel_lst = $phr_lst->children($phr_city, $msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_stands_for(): void
    {
        $test_name = 'a symbol stands for the to side of its symbol triple';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr_lst = $this->mio_symbol_cache($msg);
        $phr_sym = WebPhraseFixture::word_phrase(word_names::MIO_SHORT_ID, word_names::MIO_SHORT);
        $phr = $phr_lst->stands_for($phr_sym);
        $phr_name = $phr?->name();
        $this->assertSame(word_names::MIO, $phr_name, $test_name);

        $test_name = 'a phrase that is no symbol stands for no other phrase';
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr = $phr_lst->stands_for($phr_math);
        $this->assertNull($phr, $test_name);
    }

    public function test_common(): void
    {
        $test_name = 'the phrases of the list that are also in the filter are kept';
        $msg = new user_message();
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_zh, $msg);
        $phr_lst->add($phr_city, $msg);
        $found = $phr_lst->common([$phr_city]);
        $this->assertSame([$phr_city], $found, $test_name);

        $test_name = 'no phrase is kept if the filter has none of the phrases';
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $found = $phr_lst->common([$phr_math]);
        $this->assertSame([], $found, $test_name);
    }

    public function test_intersect(): void
    {
        $test_name = 'the intersection has only the phrases of both lists';
        $msg = new user_message();
        $phr_lst = $this->zurich_and_city($msg);
        $phr_lst->intersect($this->city_and_canton($msg));
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::CITY], $phr_names, $test_name);

        $test_name = 'the intersection of lists without a common phrase is empty';
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $phr_lst->intersect($this->city_and_canton($msg));
        $cnt = $phr_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_remove(): void
    {
        $test_name = 'the phrases of the given list are removed';
        $msg = new user_message();
        $phr_lst = $this->zurich_and_city($msg);
        $phr_lst->remove($this->city_and_canton($msg));
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);

        $test_name = 'a list without the phrases to remove keeps its phrases';
        $phr_lst = $this->zurich_and_city($msg);
        $rm_lst = new phrase_list();
        $rm_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $phr_lst->remove($rm_lst);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH, word_names::CITY], $phr_names, $test_name);
    }

    public function test_sort_by_name(): void
    {
        $test_name = 'the phrases are sorted by name ignoring the case';
        $msg = new user_message();
        $phr_lst = $this->zurich_and_city($msg);
        $phr_lst->sort_by_name();
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::CITY, word_names::ZH], $phr_names, $test_name);

        $test_name = 'an empty list sorted by name has no phrase';
        $phr_lst = new phrase_list();
        $phr_lst->sort_by_name();
        $phr_names = $phr_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_sort_by_impact_and_max_impact(): void
    {
        $test_name = 'the phrase with the higher impact is first';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add($this->phrase_with_impact(word_names::PI_ID, word_names::PI, 0.0), $msg);
        $phr_lst->add($this->phrase_with_impact(word_names::MATH_ID, word_names::MATH, 1.0), $msg);
        $phr_lst->sort_by_impact();
        $phr_names = $phr_lst->names();
        $this->assertSame(self::NAMES_BY_IMPACT, $phr_names, $test_name);

        $test_name = 'phrases without impact are ordered by their name';
        $phr_lst = new phrase_list();
        $phr_lst->add($this->phrase_with_impact(word_names::MATH_ID, word_names::MATH, 0.0), $msg);
        $phr_lst->add($this->phrase_with_impact(word_names::PI_ID, word_names::PI, 0.0), $msg);
        $phr_lst->sort_by_impact();
        $phr_names = $phr_lst->names();
        $this->assertSame(self::NAMES_BY_NAME, $phr_names, $test_name);

        $test_name = 'the max impact is the impact of the most relevant phrase';
        $phr_lst = new phrase_list();
        $phr_lst->add($this->phrase_with_impact(word_names::MATH_ID, word_names::MATH, 1.0), $msg);
        $phr_lst->add($this->phrase_with_impact(word_names::PI_ID, word_names::PI, 0.0), $msg);
        $impact = $phr_lst->max_impact();
        $this->assertSame(1.0, $impact, $test_name);

        $test_name = 'an empty list has no impact';
        $impact = new phrase_list()->max_impact();
        $this->assertSame(0.0, $impact, $test_name);
    }

    public function test_ex_time_and_has_percent(): void
    {
        $test_name = 'the list without the time phrases has only the other phrases';
        global $ui_sys;
        $ui_sys = $this->time_cache();
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(
            word_names::YEAR_2020_ID, word_names::YEAR_2020, phrase_types::TIME_ID), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(
            words::PCT_ID, words::PCT, WebPhraseFixture::PERCENT_TYPE_ID), $msg);
        $sel_lst = $phr_lst->ex_time($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([words::PCT], $phr_names, $test_name);

        $test_name = 'a list without a time phrase keeps its phrases without the time phrases';
        $sel_lst = $sel_lst->ex_time($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([words::PCT], $phr_names, $test_name);

        $test_name = 'a list with the percent phrase has a percent phrase';
        $has_pct = $phr_lst->has_percent($msg);
        $this->assertTrue($has_pct, $test_name);

        $test_name = 'a list without the percent phrase has no percent phrase';
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $has_pct = $phr_lst->has_percent($msg);
        $this->assertFalse($has_pct, $test_name);
    }

    public function test_sort_definitions_of_unknown_condition(): void
    {
        $test_name = 'an order triple whose condition has no code id gives no sort definition but a finding';
        global $sys;
        // a finding is logged, which needs the db consts of env.php, so a busy log writer drops it
        $sys = $this->busy_log_writer();
        $msg = new user_message();
        $trp_loss = WebPhraseFixture::named_triple(triple_names::POTENTIAL_LOSS_ID, triple_names::POTENTIAL_LOSS);
        $vrb = WebPhraseFixture::named_verb(verbs::OF_ID, verbs::OF, verbs::OF_NAME);
        $trp_order = WebPhraseFixture::named_triple(
            triple_names::NUMERIC_DESC_OF_LOSS_ID,
            triple_names::NUMERIC_DESC_OF_LOSS,
            WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH),
            $vrb,
            $trp_loss->phrase()
        );
        $phr_lst = new phrase_list();
        $ord_lst = $phr_lst->sort_definitions_of([$trp_order->phrase()], $msg);
        $has_msg = $msg->has_msg_id(msg_id::SORT_CONDITION_UNKNOWN);
        $this->assertSame([], $ord_lst, $test_name);
        $this->assertTrue($has_msg, $test_name);
    }

    public function test_fill_by_id(): void
    {
        $test_name = 'a phrase with an id that is not in the list is added';
        global $ui_sys, $sys;
        $ui_sys = WebPhraseFixture::request_cache();
        // a phrase that is not yet in the list is logged, which needs the db consts of env.php
        $sys = $this->busy_log_writer();
        $phr_lst = $this->words_of([word_names::ZH_ID => word_names::ZH]);
        $msg = $phr_lst->fill_by_id($this->words_of([word_names::CITY_ID => word_names::CITY]));
        $is_ok = $msg->is_ok();
        $phr_names = $phr_lst->names();
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame([word_names::ZH, word_names::CITY], $phr_names, $test_name);

        $test_name = 'a phrase without id and name is not added but reported';
        $msg = $phr_lst->fill_by_id($this->words_of([0 => '']));
        $has_msg = $msg->has_msg_id(msg_id::ID_AND_NAME_MISSING);
        $phr_names = $phr_lst->names();
        $this->assertTrue($has_msg, $test_name);
        $this->assertSame([word_names::ZH, word_names::CITY], $phr_names, $test_name);
    }

    public function test_fill_by_name(): void
    {
        $test_name = 'only the phrase with a name that is not in the list is added';
        $phr_lst = $this->words_of([word_names::ZH_ID => word_names::ZH]);
        $msg = $phr_lst->fill_by_name(
            $this->words_of([word_names::ZH_ID => word_names::ZH, word_names::CITY_ID => word_names::CITY]));
        $is_ok = $msg->is_ok();
        $phr_names = $phr_lst->names();
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame([word_names::ZH, word_names::CITY], $phr_names, $test_name);

        $test_name = 'a phrase without id is not added but reported';
        $msg = $phr_lst->fill_by_name($this->words_of([0 => word_names::CANTON]));
        $has_msg = $msg->has_msg_id(msg_id::ID_AND_NAME_MISSING);
        $phr_names = $phr_lst->names();
        $this->assertTrue($has_msg, $test_name);
        $this->assertSame([word_names::ZH, word_names::CITY], $phr_names, $test_name);
    }

    public function test_wrd_lst_all(): void
    {
        $test_name = 'the words of the list include both words of a triple';
        $msg = new user_message();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $phr_lst = $this->zurich_triples($vrb, $msg);
        $wrd_lst = $phr_lst->wrd_lst_all($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame([word_names::ZH_ID, word_names::CITY_ID, word_names::CANTON_ID], $ids, $test_name);

        $test_name = 'a phrase without id is not added and reported as an error';
        global $sys;
        $sys = $this->busy_log_writer();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(0, word_names::MATH), $msg);
        $wrd_lst = $phr_lst->wrd_lst_all($msg);
        $cnt = $wrd_lst->count();
        $err_cnt = $sys->errors;
        $this->assertSame(0, $cnt, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the context url var names a word by a positive and a triple by a negative phrase id';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->url_mapper([url_var::CONTEXT => self::CONTEXT_ZH_AND_CITY_ZH], $msg);
        $ids = $phr_lst->ids();
        $this->assertSame(self::IDS_ZH_AND_CITY_ZH, $ids, $test_name);

        $test_name = 'a url without the context url var adds no phrase';
        $phr_lst = new phrase_list();
        $phr_lst->url_mapper([url_var::ID => word_names::ZH_ID], $msg);
        $cnt = $phr_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_load_fallback(): void
    {
        $test_name = 'an empty list is filled with the phrases that the system uses most often';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $ui_sys->typ_lst_cache->phr_sys = $this->words_of([word_names::MATH_ID => word_names::MATH]);
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->load_fallback($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::MATH], $phr_names, $test_name);

        $test_name = 'a list with phrases is not filled';
        $phr_lst = $this->words_of([word_names::ZH_ID => word_names::ZH]);
        $is_filled = $phr_lst->load_fallback($msg);
        $this->assertFalse($is_filled, $test_name);
    }

    public function test_child_links(): void
    {
        $test_name = 'the child links of a phrase are the triples with the phrase as the to side';
        $msg = new user_message();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $phr_lst = $this->zurich_triples($vrb, $msg);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $lnk_lst = $phr_lst->child_links($phr_city);
        $phr_names = $lnk_lst->names();
        $this->assertSame([triple_names::CITY_ZH], $phr_names, $test_name);

        $test_name = 'a triple with the verb "of" is no child link, because it attributes instead of classifies';
        $trp_cond = WebPhraseFixture::named_triple(
            triple_names::NUMERIC_DESCENDING_ID, triple_names::NUMERIC_DESCENDING);
        $trp_loss = WebPhraseFixture::named_triple(triple_names::POTENTIAL_LOSS_ID, triple_names::POTENTIAL_LOSS);
        $vrb = WebPhraseFixture::named_verb(verbs::OF_ID, verbs::OF, verbs::OF_NAME);
        $trp_order = WebPhraseFixture::named_triple(
            triple_names::NUMERIC_DESC_OF_LOSS_ID,
            triple_names::NUMERIC_DESC_OF_LOSS,
            $trp_cond->phrase(),
            $vrb,
            $trp_loss->phrase()
        );
        $phr_lst = new phrase_list();
        $phr_lst->add($trp_order->phrase(), $msg);
        $lnk_lst = $phr_lst->child_links($trp_loss->phrase());
        $cnt = $lnk_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_parents(): void
    {
        $test_name = 'the phrases linked by the verb to a phrase are the from sides of the triples to the phrase';
        $msg = new user_message();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $phr_lst = $this->zurich_triples($vrb, $msg);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $sel_lst = $phr_lst->parents($phr_city, $msg, $vrb);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);

        $test_name = 'a triple with another verb links no phrase';
        $vrb_sym = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $sel_lst = $phr_lst->parents($phr_city, $msg, $vrb_sym);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_tooltip(): void
    {
        $test_name = 'the tooltip of a phrase is its description in the cache';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr_lst = $this->mio_symbol_cache($msg);
        $phr_mio = $phr_lst->get(word_names::MIO_ID);
        $phr_mio->obj()->set_description(word_names::MIO_COM);
        $phr_tip = $phr_lst->tooltip($phr_mio, $msg);
        $this->assertSame(word_names::MIO_COM, $phr_tip, $test_name);

        $test_name = 'the tooltip of a symbol without description is the description of the phrase it stands for';
        $phr_sym = WebPhraseFixture::word_phrase(word_names::MIO_SHORT_ID, word_names::MIO_SHORT);
        $phr_tip = $phr_lst->tooltip($phr_sym, $msg);
        $this->assertSame(word_names::MIO_COM, $phr_tip, $test_name);

        $test_name = 'a phrase that the cache does not know has no tooltip';
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_tip = $phr_lst->tooltip($phr_math, $msg);
        $this->assertSame('', $phr_tip, $test_name);
    }

    public function test_calculator_url(): void
    {
        $test_name = 'a number is explained by the calculator that refines all phrases of the number';
        $msg = new user_message();
        $trp_gw = WebPhraseFixture::named_triple(triple_names::GLOBAL_WARMING_ID, triple_names::GLOBAL_WARMING);
        $trp_loss = WebPhraseFixture::named_triple(triple_names::POTENTIAL_LOSS_ID, triple_names::POTENTIAL_LOSS);
        $phr_lst = new phrase_list();
        $phr_lst->add($trp_gw->phrase(), $msg);
        $phr_lst->add($trp_loss->phrase(), $msg);
        $url = $phr_lst->calculator_url(self::CALC_REFINES);
        $this->assertStringContainsString(self::CALCULATOR_MASK, $url, $test_name);

        $test_name = 'no calculator explains a number without all the phrases that the calculator refines';
        $phr_lst = new phrase_list();
        $phr_lst->add($trp_gw->phrase(), $msg);
        $url = $phr_lst->calculator_url(self::CALC_REFINES);
        $this->assertSame('', $url, $test_name);
    }

    public function test_id_url_long(): void
    {
        $test_name = 'the long url form numbers the phrase ids';
        $msg = new user_message();
        $phr_lst = $this->zurich_and_city($msg);
        $url = $phr_lst->id_url_long();
        $this->assertSame(self::ID_URL_ZH_AND_CITY, $url, $test_name);

        $test_name = 'an empty list has no long url form';
        $empty_lst = new phrase_list();
        $url = $empty_lst->id_url_long();
        $this->assertSame('', $url, $test_name);
    }

    public function test_phrase_selector(): void
    {
        $test_name = 'the phrases of the list are offered to select one';
        global $mtr;
        $mtr = new Translator();
        $msg = new user_message();
        $phr_lst = $this->zurich_and_city($msg);
        $sel_html = $phr_lst->phrase_selector(url_var::PHRASE, views::VALUE_ADD_DETAIL, word_names::CITY_ID);
        $this->assertStringContainsString(word_names::CITY, $sel_html, $test_name);

        $test_name = 'an empty list offers no phrase';
        $empty_lst = new phrase_list();
        $sel_html = $empty_lst->phrase_selector(url_var::PHRASE, views::VALUE_ADD_DETAIL, word_names::CITY_ID);
        $this->assertStringNotContainsString(word_names::CITY, $sel_html, $test_name);
    }

    public function test_view_selector(): void
    {
        $test_name = 'the views of the list are offered for a phrase';
        global $ui_sys, $mtr;
        $ui_sys = $this->view_type_cache();
        $mtr = new Translator();
        $msg = new user_message();
        $msk_lst = $this->view_list_of(views::WORD_ID, views::WORD_NAME, view_types::DEFAULT_ID);
        $phr_lst = new phrase_list();
        $sel_html = $phr_lst->view_selector(views::WORD_EDIT, $msk_lst, $msg);
        $this->assertStringContainsString(views::WORD_NAME, $sel_html, $test_name);

        $test_name = 'the system views are not offered for a phrase';
        $msk_lst = $this->view_list_of(views::START_ID, views::START_NAME, self::VIEW_TYPE_ENTRY_ID);
        $sel_html = $phr_lst->view_selector(views::WORD_EDIT, $msk_lst, $msg);
        $this->assertStringNotContainsString(views::START_NAME, $sel_html, $test_name);
    }

    public function test_assume_time(): void
    {
        $test_name = 'the time phrase of the list is the assumed time';
        global $ui_sys;
        $ui_sys = $this->time_cache();
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(
            word_names::YEAR_2020_ID, word_names::YEAR_2020, phrase_types::TIME_ID), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $phr = $phr_lst->assume_time($msg);
        $phr_name = $phr->name();
        $this->assertSame(word_names::YEAR_2020, $phr_name, $test_name);
    }

    public function test_dsp_graph(): void
    {
        $test_name = 'the graph of the phrases linked to Zurich is the table of their words';
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $graph_html = $phr_lst->dsp_graph($phr, $msg);
        $this->assertStringContainsString(self::MATH_CELL, $graph_html, $test_name);

        $test_name = 'the graph of a phrase without linked phrases shows no table';
        $phr_lst = new phrase_list();
        $graph_html = $phr_lst->dsp_graph($phr, $msg);
        $this->assertStringNotContainsString(self::TABLE_START, $graph_html, $test_name);
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the cache with the scaling million, its symbol mio and the triple that links them
     */
    private function mio_symbol_cache(user_message $msg): phrase_list
    {
        $phr_mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $phr_sym = WebPhraseFixture::word_phrase(
            word_names::MIO_SHORT_ID, word_names::MIO_SHORT, phrase_types::SCALING_ID);
        $vrb = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL, $phr_sym, $vrb, $phr_mio);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_mio, $msg);
        $phr_lst->add($phr_sym, $msg);
        $phr_lst->add($trp->phrase(), $msg);
        return $phr_lst;
    }

    /**
     * @param verb $vrb the verb "is a" of the triples
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the triples Zurich (city) and Zurich (canton)
     */
    private function zurich_triples(verb $vrb, user_message $msg): phrase_list
    {
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $phr_canton = WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $trp_city = WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city);
        $trp_canton = WebPhraseFixture::named_triple(
            triple_names::CANTON_ZURICH_ID, triple_names::CANTON_ZURICH, $phr_zh, $vrb, $phr_canton);
        $phr_lst = new phrase_list();
        $phr_lst->add($trp_city->phrase(), $msg);
        $phr_lst->add($trp_canton->phrase(), $msg);
        return $phr_lst;
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the words Zurich and city in this order, which is not the order of their names
     */
    private function zurich_and_city(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        return $phr_lst;
    }

    /**
     * @param string[] $names_by_id the names of the words by their database id
     * @return phrase_list the words as phrases in the given order
     */
    private function words_of(array $names_by_id): phrase_list
    {
        $msg = new user_message(); // not reported: a fixture, whose phrases the asserts read
        $phr_lst = new phrase_list();
        foreach ($names_by_id as $id => $name) {
            $phr_lst->add(WebPhraseFixture::word_phrase($id, $name), $msg);
        }
        return $phr_lst;
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the words city and canton
     */
    private function city_and_canton(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON), $msg);
        return $phr_lst;
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @param float $impact the system calculated relevance of the word
     * @return phrase the word with the impact as a phrase
     */
    private function phrase_with_impact(int $id, string $name, float $impact): phrase
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $wrd->impact = $impact;
        return $wrd->phrase();
    }

    /**
     * @return data_object the request cache of the phrase fixture with the time type, which the fixture has not
     */
    private function time_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the type filters read
        $dto = WebPhraseFixture::request_cache();
        $dto->typ_lst_cache->phr_typ->set_from_json_array([
            WebSmallFixture::type_json(phrase_types::TIME_ID, phrase_types::TIME, phrase_types::TIME_NAME),
        ], $msg);
        return $dto;
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so it drops the log entry but counts the error
     * @return object the system object with only the vars that log_err reads and writes
     */
    private function busy_log_writer(): object
    {
        return (object)[
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => false,
            'api_answer' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
        ];
    }

    /**
     * @return data_object the request cache of the phrase fixture with the default and the system entry view type
     */
    private function view_type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the view selector read
        $dto = WebPhraseFixture::request_cache();
        $dto->typ_lst_cache->msk_typ = new view_type_list();
        $dto->typ_lst_cache->msk_typ->set_from_json_array([
            WebSmallFixture::type_json(view_types::DEFAULT_ID, view_types::DEFAULT, view_types::DEFAULT_NAME),
            // the code id as the name, because view_types has no name const for the entry type
            WebSmallFixture::type_json(self::VIEW_TYPE_ENTRY_ID, view_types::ENTRY, view_types::ENTRY),
        ], $msg);
        return $dto;
    }

    /**
     * @param int $id the database id of the view
     * @param string $name the name of the view
     * @param int $type_id the id of the view type in the cache of view_type_cache
     * @return view_list a list with only this view
     */
    private function view_list_of(int $id, string $name, int $type_id): view_list
    {
        $msg = new user_message(); // not reported: a fixture, whose views the asserts of the view selector read
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        $msk->set_type_id($type_id);
        $msk_lst = new view_list();
        $msk_lst->add($msk, $msg);
        return $msk_lst;
    }
}
