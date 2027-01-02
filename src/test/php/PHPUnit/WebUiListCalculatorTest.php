<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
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

final class WebUiListCalculatorTest extends TestCase
{
    // the id of the first source of the calculator test page, because its sources exist in no database
    private const int CALC_SOURCE_FIRST_ID = 1;
    // the summary of the collapsed notes of the page
    private const string NOTES_LABEL = 'Notes';
    // the title of the diagram of the inhabitants of the cities
    private const string DIAGRAM_TITLE = 'Inhabitants by city';
    // the numbers of the page: the inhabitants of the page phrase and of two cities, and a result without an excess
    private const float INHABITANTS = 1500.0;
    private const float INHABITANTS_BE = 140000.0;
    private const float INHABITANTS_GE = 200000.0;
    private const float NO_EXCESS = 0.0;
    // a name that would run a script if it is not escaped
    private const string NAME_SCRIPT = '<script>';

    // the id of the next triple, counted down like the calculator triples of test_triples
    private int $trp_id = triple_names::CALC_FIRST_ID;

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

    public function test_calculator_fields(): void
    {
        $test_name = 'an input of the page is a number field with the label of the item';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = $this->calculator_cache();
        $calc = new calculator($this->zh(), $phr_lst);
        $items = $calc->items(triples::CALCULATOR_INPUT);
        $dto = $this->request_cache($phr_lst);
        $dto->val_lst->add($this->value([$this->zh(), $this->inhabitants()], self::INHABITANTS), $msg);
        $fld_html = $list->calculator_fields($calc, $items, $this->word(), $msg, $dto, views::CALCULATOR, []);
        $this->assertStringContainsString(triple_names::CALC_INHABITANTS_LABEL_COM, $fld_html, $test_name);

        $test_name = '... but a list without items has no field';
        $fld_html = $list->calculator_fields($calc, [], $this->word(), $msg, $dto, views::CALCULATOR, []);
        $this->assertSame('', $fld_html, $test_name);

        $test_name = 'a unit with html code in the name is shown as text';
        $dto = $this->request_cache($phr_lst);
        $phrases = [$this->zh(), $this->inhabitants(), $this->unit(self::NAME_SCRIPT)];
        $dto->val_lst->add($this->value($phrases, self::INHABITANTS), $msg);
        $fld_html = $list->calculator_fields($calc, $items, $this->word(), $msg, $dto, views::CALCULATOR, []);
        $unit_html = new html_base()->span(htmlspecialchars(self::NAME_SCRIPT), styles::INPUT_UNIT);
        $this->assertStringContainsString($unit_html, $fld_html, $test_name);
        $this->assertStringNotContainsString(self::NAME_SCRIPT, $fld_html, $test_name);
    }

    public function test_assumption_field(): void
    {
        $test_name = 'the label, the unit and the source of an assumption with html code in the name are shown as text';
        $msg = new user_message();
        $html = new html_base();
        $name = htmlspecialchars(self::NAME_SCRIPT);
        $val = $this->value([$this->inhabitants(), $this->unit(self::NAME_SCRIPT)], self::INHABITANTS);
        $val->src = new source();
        $val->src->set_id(sources::SIB_ID);
        $val->src->set_name(self::NAME_SCRIPT);
        $field = new ReflectionMethod(ui_list::class, 'assumption_field');
        $dto = $this->request_cache(new phrase_list());
        $fld_html = $field->invoke(new ui_list(), $val, self::NAME_SCRIPT, $dto, views::CALCULATOR, [], $msg);
        $this->assertStringContainsString('>' . $name . ' <', $fld_html, $test_name);
        $this->assertStringContainsString($html->span($name, styles::INPUT_UNIT), $fld_html, $test_name);
        $this->assertStringContainsString($html->span($name, styles::INPUT_HINT), $fld_html, $test_name);
        $this->assertStringNotContainsString(self::NAME_SCRIPT, $fld_html, $test_name);

        $test_name = '... and a name without html code is not changed';
        $val->src->set_name(sources::SIB);
        $fld_html = $field->invoke(new ui_list(), $val, word_names::INHABITANTS, $dto, views::CALCULATOR, [], $msg);
        $this->assertStringContainsString('>' . word_names::INHABITANTS . ' <', $fld_html, $test_name);
        $this->assertStringContainsString($html->span(sources::SIB, styles::INPUT_HINT), $fld_html, $test_name);
    }

    public function test_number_field(): void
    {
        $test_name = 'the unit of a number field with html code in the name is shown as text';
        $msg = new user_message();
        $html = new html_base();
        $field = new ReflectionMethod(ui_list::class, 'number_field');
        $dto = $this->request_cache(new phrase_list());
        $phr = $this->inhabitants();
        $val = $this->value([$this->zh(), $phr, $this->unit(self::NAME_SCRIPT)], self::INHABITANTS);
        $fld_html = $field->invoke(new ui_list(), $phr, $val, $dto, views::CALCULATOR, [], $msg);
        $unit_html = $html->span(htmlspecialchars(self::NAME_SCRIPT), styles::INPUT_UNIT);
        $this->assertStringContainsString($unit_html, $fld_html, $test_name);
        $this->assertStringNotContainsString(self::NAME_SCRIPT, $fld_html, $test_name);

        $test_name = '... and a unit without html code is not changed';
        $val = $this->value([$this->zh(), $phr, $this->unit(words::CHF)], self::INHABITANTS);
        $fld_html = $field->invoke(new ui_list(), $phr, $val, $dto, views::CALCULATOR, [], $msg);
        $this->assertStringContainsString($html->span(words::CHF, styles::INPUT_UNIT), $fld_html, $test_name);
    }

    public function test_calculator_more(): void
    {
        $test_name = 'the lead text of the page is shown';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = $this->calculator_cache();
        $calc = new calculator($this->zh(), $phr_lst);
        $dto = $this->request_cache($phr_lst);
        $more_html = $list->calculator_more($calc, $this->word(), $dto, $msg);
        $this->assertStringContainsString(triple_names::CALC_MORE_COM, $more_html, $test_name);

        $test_name = '... but a page without the lead text has none';
        $calc_no = new calculator($this->canton(), $phr_lst);
        $more_html = $list->calculator_more($calc_no, $this->word(), $dto, $msg);
        $this->assertSame('', $more_html, $test_name);
    }

    public function test_calculator_warnings(): void
    {
        $test_name = 'a result of the page above zero shows its warning';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = $this->calculator_cache();
        $calc = new calculator($this->zh(), $phr_lst);
        $dto = $this->request_cache($phr_lst);
        $dto->res_lst->add($this->page_result(self::INHABITANTS), $msg);
        $wrn_html = $list->calculator_warnings($calc, $this->word(), $dto, $msg);
        $this->assertStringContainsString(triple_names::CALC_WARNING_COM, $wrn_html, $test_name);

        $test_name = '... but a result of zero does not';
        $dto = $this->request_cache($phr_lst);
        $dto->res_lst->add($this->page_result(self::NO_EXCESS), $msg);
        $wrn_html = $list->calculator_warnings($calc, $this->word(), $dto, $msg);
        $this->assertStringNotContainsString(triple_names::CALC_WARNING_COM, $wrn_html, $test_name);
    }

    public function test_simple_arguments(): void
    {
        $test_name = 'the simple page shows the short label of an argument';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = $this->calculator_cache();
        $calc = new calculator($this->zh(), $phr_lst);
        $dto = $this->request_cache($phr_lst);
        $arg_html = $list->simple_arguments($calc, $this->word(), $dto, $msg);
        $this->assertStringContainsString(triple_names::CALC_SIMPLE_LABEL, $arg_html, $test_name);

        $test_name = '... but a page without arguments shows none';
        $calc_no = new calculator($this->canton(), $phr_lst);
        $arg_html = $list->simple_arguments($calc_no, $this->word(), $dto, $msg);
        $this->assertSame('', $arg_html, $test_name);
    }

    public function test_calculator_sensitivity_filled(): void
    {
        $test_name = 'a page without the sensitivity table has none';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = $this->calculator_cache();
        $calc_no = new calculator($this->canton(), $phr_lst);
        $dto = $this->request_cache($phr_lst);
        $sens_html = $list->calculator_sensitivity_filled($calc_no, $this->word(), $dto, new value_list(), $msg);
        $this->assertSame('', $sens_html, $test_name);
    }

    public function test_calculator_arguments(): void
    {
        $test_name = 'an argument in favour is shown with its text';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = $this->calculator_cache();
        $calc = new calculator($this->zh(), $phr_lst);
        $dto = $this->request_cache($phr_lst);
        $arg_html = $list->calculator_arguments($calc, $this->word(), $dto, $msg);
        $this->assertStringContainsString(triple_names::CALC_PRO_FIRST_COM, $arg_html, $test_name);
    }

    public function test_calculator_diagrams(): void
    {
        $test_name = 'a column with a diagram shows the numbers of its rows as a diagram with its title';
        $msg = new user_message();
        $list = new ui_list();
        $calc = new calculator($this->zh(), $this->calculator_cache());
        $lst = new value_list();
        $lst->add($this->value([$this->be(), $this->inhabitants()], self::INHABITANTS_BE), $msg);
        $lst->add($this->value([$this->ge(), $this->inhabitants()], self::INHABITANTS_GE), $msg);
        $dia_html = $list->calculator_diagrams($calc, $lst, $msg);
        $this->assertStringContainsString(self::DIAGRAM_TITLE, $dia_html, $test_name);
    }

    public function test_calculator_notes(): void
    {
        $test_name = 'the notes of the page are collapsed with the text of each note';
        $list = new ui_list();
        $calc = new calculator($this->zh(), $this->calculator_cache());
        $note_html = $list->calculator_notes($calc);
        $this->assertStringContainsString(triple_names::CALC_INHABITANTS_NOTE_COM, $note_html, $test_name);
    }

    public function test_calculator_sensitivity(): void
    {
        $test_name = 'the sensitivity table shows the label of a row';
        $list = new ui_list();
        $calc = new calculator($this->zh(), $this->calculator_cache());
        $sens_html = $list->calculator_sensitivity($calc);
        $this->assertStringContainsString(triple_names::CALC_LEVEL_ROW_LABEL, $sens_html, $test_name);
    }

    public function test_calculator_sources(): void
    {
        $test_name = 'the sources of the page are listed in the order of the source order';
        $msg = new user_message();
        $list = new ui_list();
        $phr_lst = $this->calculator_cache();
        $calc = new calculator($this->zh(), $phr_lst);
        $src = new source();
        $src->set_id(self::CALC_SOURCE_FIRST_ID);
        $src->set_name(triple_names::CALC_SOURCE_FIRST);
        $dto = $this->request_cache($phr_lst);
        $dto->src_lst->add($src, $msg);
        $src_html = $list->calculator_sources($calc, $this->word(), $msg, $dto);
        $this->assertStringContainsString(triple_names::CALC_SOURCE_FIRST, $src_html, $test_name);
    }

    /**
     * the calculator triples of the page Zurich: the lead text, an argument with its short label, the notes, the
     * sensitivity table, a warning, a detail table of the cities with a diagram, the inputs and the source order
     *
     * @return phrase_list the request cache that the calculator reads
     */
    private function calculator_cache(): phrase_list
    {
        $phr_lst = new phrase_list();
        $zh = $this->zh();
        $lbl = $this->keyword(triples::CALCULATOR_LABEL);
        $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_MORE), triple_names::CALC_MORE_COM);
        $args = $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_ARGUMENT));
        $vrb = WebPhraseFixture::named_verb(verbs::SUPPORTS_ID, verbs::SUPPORTS, verbs::SUPPORTS_NAME);
        $pro = $this->link($phr_lst, $this->be(), $vrb, $zh, triple_names::CALC_PRO_FIRST_COM);
        $arg = $this->has($phr_lst, $args, $pro);
        $this->has($phr_lst, $arg, $this->keyword(triples::CALCULATOR_SIMPLE), triple_names::CALC_SIMPLE_LABEL);
        $notes = $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_NOTE));
        $this->has($phr_lst, $notes, $lbl, self::NOTES_LABEL);
        $this->has($phr_lst, $notes, $this->inhabitants(), triple_names::CALC_INHABITANTS_NOTE_COM);
        $this->add_sensitivity($phr_lst, $lbl);
        $wrn = $this->keyword(triples::CALCULATOR_WARNING);
        $this->has($phr_lst, $this->inhabitants(), $wrn, triple_names::CALC_WARNING_COM);
        $this->add_detail_table($phr_lst);
        $inputs = $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_INPUT));
        $input = $this->has($phr_lst, $inputs, $this->inhabitants());
        $this->has($phr_lst, $input, $lbl, triple_names::CALC_INHABITANTS_LABEL_COM);
        $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_SOURCES), triple_names::CALC_SOURCES_COM);
        return $phr_lst;
    }

    /**
     * add the sensitivity table with the inhabitants as rows and the year as columns, each with one labelled level
     *
     * @param phrase_list $phr_lst the request cache that the calculator reads
     * @param phrase $lbl the keyword of the labels
     */
    private function add_sensitivity(phrase_list $phr_lst, phrase $lbl): void
    {
        $sens = $this->has($phr_lst, $this->zh(), $this->keyword(triples::CALCULATOR_SENSITIVITY));
        $rows = $this->has($phr_lst, $sens, $this->inhabitants());
        $y19 = WebPhraseFixture::word_phrase(word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $cols = $this->has($phr_lst, $sens, $y19);
        $vrb = WebPhraseFixture::named_verb(verbs::FOLLOW_ID, verbs::FOLLOW, verbs::FOLLOW_NAME);
        $this->link($phr_lst, $cols, $vrb, $rows);
        $row_lvl = $this->has($phr_lst, $rows, $this->be());
        $col_lvl = $this->has($phr_lst, $cols, $this->ge());
        $this->has($phr_lst, $row_lvl, $lbl, triple_names::CALC_LEVEL_ROW_LABEL);
        $this->has($phr_lst, $col_lvl, $lbl, triple_names::CALC_LEVEL_COLUMN_LABEL);
    }

    /**
     * add the detail table of the cities Bern and Geneva with the column of the inhabitants, which has a diagram
     *
     * @param phrase_list $phr_lst the request cache that the calculator reads
     */
    private function add_detail_table(phrase_list $phr_lst): void
    {
        $cty = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $this->link($phr_lst, $this->be(), $vrb, $cty);
        $this->link($phr_lst, $this->ge(), $vrb, $cty);
        $tbls = $this->has($phr_lst, $this->zh(), $this->keyword(triples::CALCULATOR_DETAIL_TABLE));
        $tbl = $this->has($phr_lst, $tbls, $cty);
        $col = $this->has($phr_lst, $tbl, $this->inhabitants());
        $this->has($phr_lst, $col, $this->keyword(triples::CALCULATOR_DIAGRAM), self::DIAGRAM_TITLE);
    }

    /**
     * @param phrase_list $phr_lst the phrases and triples of the page
     * @return data_object the request cache of the page without a backend call
     */
    private function request_cache(phrase_list $phr_lst): data_object
    {
        $dto = new data_object();
        $dto->online = false;
        $dto->phr_lst = $phr_lst;
        return $dto;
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
     * @param float $number the number of the result
     * @return result the result of the inhabitants of the page phrase, which the warning of the page checks
     */
    private function page_result(float $number): result
    {
        $res = new result();
        $res->grp->add($this->zh());
        $res->grp->add($this->inhabitants());
        $res->number = $number;
        return $res;
    }

    /**
     * @return word the word of the page, which the functions of a page get instead of its phrase
     */
    private function word(): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::ZH_ID);
        $wrd->set_name(word_names::ZH);
        return $wrd;
    }

    private function zh(): phrase
    {
        return $this->word()->phrase();
    }

    private function be(): phrase
    {
        return WebPhraseFixture::word_phrase(word_names::BE_ID, word_names::BE);
    }

    private function ge(): phrase
    {
        return WebPhraseFixture::word_phrase(word_names::GE_ID, word_names::GE);
    }

    private function inhabitants(): phrase
    {
        return WebPhraseFixture::word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
    }

    /**
     * @param string $name the name of the unit
     * @return phrase a measure word, which a number field shows as the unit of the number
     */
    private function unit(string $name): phrase
    {
        return WebPhraseFixture::word_phrase(words::CHF_ID, $name, phrase_types::MEASURE_ID);
    }

    /**
     * @return phrase a page without calculator triples
     */
    private function canton(): phrase
    {
        return WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON);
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
     * @param string $com the text of a property e.g. the lead text, empty for a list, an item or a flag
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
