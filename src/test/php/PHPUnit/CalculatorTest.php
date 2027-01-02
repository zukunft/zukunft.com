<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CalculatorTest extends TestCase
{
    // the title of the diagram of a column, because the calculator test data has no diagram title
    private const string DIAGRAM_TITLE = 'Inhabitants by year';

    // the id of the next triple, counted down like the calculator triples of test_triples
    private int $trp_id = triple_names::CALC_FIRST_ID;

    public function test_page_label(): void
    {
        $test_name = 'the page label is the label of the page phrase';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_LABEL), triple_names::CALC_ZH_LABEL_COM);
        $zh_cty = $this->link($phr_lst, $zh, $this->verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME), $cty);
        $calc = new calculator($zh, $phr_lst);
        $page_lbl = $calc->page_label();
        $this->assertSame(triple_names::CALC_ZH_LABEL_COM, $page_lbl, $test_name);

        $test_name = '... else the label of the phrase that the page phrase is built from';
        $calc = new calculator($zh_cty, $phr_lst);
        $page_lbl = $calc->page_label();
        $this->assertSame(triple_names::CALC_ZH_LABEL_COM, $page_lbl, $test_name);

        $test_name = '... but a page without a label has none';
        $calc = new calculator($cty, $phr_lst);
        $page_lbl = $calc->page_label();
        $this->assertSame('', $page_lbl, $test_name);
    }

    public function test_simple_page(): void
    {
        $test_name = 'the page phrase with the simple keyword is shown on the simple page';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_SIMPLE), triple_names::CALC_SIMPLE_LABEL);
        $calc = new calculator($zh, $phr_lst);
        $smp = $calc->simple_page();
        $this->assertSame($zh, $smp, $test_name);

        $test_name = '... but a page without the simple keyword is not';
        $calc = new calculator($cty, $phr_lst);
        $smp = $calc->simple_page();
        $this->assertNull($smp, $test_name);
    }

    public function test_simple_items(): void
    {
        $test_name = 'the simple page shows only the items with the simple keyword';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $itm_inh = $this->has($phr_lst, $zh, $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS));
        $itm_ctn = $this->has($phr_lst, $zh, $this->word_phrase(word_names::CANTON_ID, word_names::CANTON));
        $this->has($phr_lst, $itm_inh, $this->keyword(triples::CALCULATOR_SIMPLE), triple_names::CALC_SIMPLE_LABEL);
        $calc = new calculator($zh, $phr_lst);
        $smp_itm = $calc->simple_items([$itm_inh, $itm_ctn]);
        $this->assertSame([$itm_inh], $smp_itm, $test_name);

        $test_name = '... and none of the items without it';
        $smp_itm = $calc->simple_items([$itm_ctn]);
        $this->assertSame([], $smp_itm, $test_name);
    }

    public function test_simple_label(): void
    {
        $test_name = 'an item with the simple keyword shows its short label on the simple page';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $itm = $this->has($phr_lst, $zh, $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS));
        $this->has($phr_lst, $itm, $this->keyword(triples::CALCULATOR_SIMPLE), triple_names::CALC_SIMPLE_LABEL);
        $calc = new calculator($zh, $phr_lst);
        $smp_lbl = $calc->simple_label($itm);
        $this->assertSame(triple_names::CALC_SIMPLE_LABEL, $smp_lbl, $test_name);

        $test_name = '... but a phrase without the simple keyword has none';
        $smp_lbl = $calc->simple_label($zh);
        $this->assertSame('', $smp_lbl, $test_name);

        $test_name = '... and neither has a missing item';
        $smp_lbl = $calc->simple_label(null);
        $this->assertSame('', $smp_lbl, $test_name);
    }

    public function test_simple_hint(): void
    {
        $test_name = 'the hint of the simple triple of an item is its short text on the simple page';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $itm = $this->has($phr_lst, $zh, $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS));
        $smp = $this->has($phr_lst, $itm, $this->keyword(triples::CALCULATOR_SIMPLE), triple_names::CALC_SIMPLE_LABEL);
        $this->has($phr_lst, $smp, $this->keyword(triples::CALCULATOR_HINT), triple_names::CALC_INHABITANTS_HINT_COM);
        $calc = new calculator($zh, $phr_lst);
        $smp_hint = $calc->simple_hint($itm);
        $this->assertSame(triple_names::CALC_INHABITANTS_HINT_COM, $smp_hint, $test_name);

        $test_name = '... but a phrase without the simple keyword has none';
        $smp_hint = $calc->simple_hint($zh);
        $this->assertSame('', $smp_hint, $test_name);
    }

    public function test_more(): void
    {
        $test_name = 'the collapsed lead text is the more text of the page phrase';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_MORE), triple_names::CALC_MORE_COM);
        $calc = new calculator($zh, $phr_lst);
        $more = $calc->more();
        $this->assertSame(triple_names::CALC_MORE_COM, $more, $test_name);

        $test_name = '... but a page without a more text has none';
        $calc = new calculator($cty, $phr_lst);
        $more = $calc->more();
        $this->assertSame('', $more, $test_name);
    }

    public function test_tag(): void
    {
        $test_name = 'an item with the tag keyword has the configured tag';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $itm = $this->has($phr_lst, $zh, $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS));
        $this->has($phr_lst, $itm, $this->keyword(triples::CALCULATOR_TAG), triple_names::CALC_READ_ONLY_TAG);
        $calc = new calculator($zh, $phr_lst);
        $tag = $calc->tag($itm);
        $this->assertSame(triple_names::CALC_READ_ONLY_TAG, $tag, $test_name);

        $test_name = '... but a phrase without it the generated tag';
        $tag = $calc->tag($zh);
        $this->assertSame('', $tag, $test_name);
    }

    public function test_arguments(): void
    {
        $test_name = 'the arguments for the page are the items whose triple supports it';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $be = $this->word_phrase(word_names::BE_ID, word_names::BE);
        $grp = $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_ARGUMENT));
        $pro = $this->link($phr_lst, $be, $this->verb(verbs::SUPPORTS_ID, verbs::SUPPORTS, verbs::SUPPORTS_NAME), $zh);
        $con = $this->link($phr_lst, $be, $this->verb(verbs::LIMITS_ID, verbs::LIMITS, verbs::LIMITS_NAME), $zh);
        $itm_pro = $this->has($phr_lst, $grp, $pro);
        $itm_con = $this->has($phr_lst, $grp, $con);
        $calc = new calculator($zh, $phr_lst);
        $args = $calc->arguments(true);
        $this->assertSame([$itm_pro], $args, $test_name);

        $test_name = '... and the arguments against it the items whose triple limits it';
        $args = $calc->arguments(false);
        $this->assertSame([$itm_con], $args, $test_name);

        $test_name = '... but a page without arguments has none';
        $calc = new calculator($be, $phr_lst);
        $args = $calc->arguments(true);
        $this->assertSame([], $args, $test_name);
    }

    public function test_source_order(): void
    {
        $test_name = 'the source order is the sources text of the page phrase';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_SOURCES), triple_names::CALC_SOURCES_COM);
        $calc = new calculator($zh, $phr_lst);
        $src_ord = $calc->source_order();
        $this->assertSame(triple_names::CALC_SOURCES_COM, $src_ord, $test_name);

        $test_name = '... but a page without a sources text has none';
        $calc = new calculator($cty, $phr_lst);
        $src_ord = $calc->source_order();
        $this->assertSame('', $src_ord, $test_name);
    }

    public function test_table_column_phrases(): void
    {
        $test_name = 'the own columns of the table of the page are the phrases of its table column items';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $grp = $this->has($phr_lst, $zh, $this->keyword(triples::TABLE_COLUMN));
        $this->has($phr_lst, $grp, $inh);
        $calc = new calculator($zh, $phr_lst);
        $cols = $calc->table_column_phrases();
        $this->assertSame([$inh], $cols, $test_name);

        $test_name = '... but a page without own columns has none';
        $calc = new calculator($cty, $phr_lst);
        $cols = $calc->table_column_phrases();
        $this->assertSame([], $cols, $test_name);
    }

    public function test_number_note(): void
    {
        $test_name = 'a row with the number note keyword has the note behind the unit of its number';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $row = $this->has($phr_lst, $zh, $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS));
        $kwd = $this->keyword(triples::CALCULATOR_NUMBER_NOTE);
        $this->has($phr_lst, $row, $kwd, triple_names::CALC_INHABITANTS_NOTE_COM);
        $calc = new calculator($zh, $phr_lst);
        $note = $calc->number_note($row);
        $this->assertSame(triple_names::CALC_INHABITANTS_NOTE_COM, $note, $test_name);

        $test_name = '... but a phrase without it has none';
        $note = $calc->number_note($zh);
        $this->assertSame('', $note, $test_name);
    }

    public function test_button_label(): void
    {
        $test_name = 'the label of a button is the label of the triple from the list to the button keyword';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $grp = $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_INPUT));
        $btn = $this->has($phr_lst, $grp, $this->keyword(triples::CALCULATOR_DOWNLOAD));
        $this->has($phr_lst, $btn, $this->keyword(triples::CALCULATOR_LABEL), triple_names::CALC_BUTTON_COM);
        $calc = new calculator($zh, $phr_lst);
        $btn_lbl = $calc->button_label($grp, triples::CALCULATOR_DOWNLOAD);
        $this->assertSame(triple_names::CALC_BUTTON_COM, $btn_lbl, $test_name);

        $test_name = '... but a button that the list does not have has none';
        $btn_lbl = $calc->button_label($grp, triples::CALCULATOR_REPORT);
        $this->assertSame('', $btn_lbl, $test_name);

        $test_name = '... and neither has a missing list';
        $btn_lbl = $calc->button_label(null, triples::CALCULATOR_DOWNLOAD);
        $this->assertSame('', $btn_lbl, $test_name);
    }

    public function test_diagram_title(): void
    {
        $test_name = 'a column with the diagram keyword has the title of its diagram';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $col = $this->has($phr_lst, $zh, $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS));
        $this->has($phr_lst, $col, $this->keyword(triples::CALCULATOR_DIAGRAM), self::DIAGRAM_TITLE);
        $calc = new calculator($zh, $phr_lst);
        $dia_title = $calc->diagram_title($col);
        $this->assertSame(self::DIAGRAM_TITLE, $dia_title, $test_name);

        $test_name = '... but a column without a diagram has none';
        $dia_title = $calc->diagram_title($zh);
        $this->assertSame('', $dia_title, $test_name);
    }

    public function test_repeat_label(): void
    {
        $test_name = 'a repeated input item has the text of the button that adds an instance';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $itm = $this->has($phr_lst, $zh, $this->word_phrase(word_names::CANTON_ID, word_names::CANTON));
        $this->has($phr_lst, $itm, $this->keyword(triples::CALCULATOR_REPEAT), triple_names::CALC_ADD_LABEL);
        $calc = new calculator($zh, $phr_lst);
        $rep_lbl = $calc->repeat_label($itm);
        $this->assertSame(triple_names::CALC_ADD_LABEL, $rep_lbl, $test_name);

        $test_name = '... but an item that is not repeated has none';
        $rep_lbl = $calc->repeat_label($zh);
        $this->assertSame('', $rep_lbl, $test_name);
    }

    public function test_own_hint(): void
    {
        $test_name = 'the own hint of a phrase is the hint of its triple to the hint keyword';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $this->has($phr_lst, $inh, $this->keyword(triples::CALCULATOR_HINT), triple_names::CALC_INHABITANTS_HINT_COM);
        $calc = new calculator($zh, $phr_lst);
        $own_hint = $calc->own_hint($inh);
        $this->assertSame(triple_names::CALC_INHABITANTS_HINT_COM, $own_hint, $test_name);

        $test_name = '... but a phrase without a hint has none';
        $own_hint = $calc->own_hint($zh);
        $this->assertSame('', $own_hint, $test_name);

        $test_name = '... and neither has a missing phrase';
        $own_hint = $calc->own_hint(null);
        $this->assertSame('', $own_hint, $test_name);
    }

    public function test_own_text(): void
    {
        $test_name = 'the own text of a phrase is the description of its triple to the keyword';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $this->has($phr_lst, $inh, $this->keyword(triples::CALCULATOR_LABEL), triple_names::CALC_INHABITANTS_LABEL_COM);
        $this->has($phr_lst, $inh, $this->keyword(triples::CALCULATOR_HIGHLIGHT));
        $calc = new calculator($zh, $phr_lst);
        $own_txt = $calc->own_text($inh, triples::CALCULATOR_LABEL);
        $this->assertSame(triple_names::CALC_INHABITANTS_LABEL_COM, $own_txt, $test_name);

        $test_name = '... but a phrase without a triple to the keyword has none';
        $own_txt = $calc->own_text($inh, triples::CALCULATOR_HINT);
        $this->assertNull($own_txt, $test_name);

        $test_name = '... and neither has a triple to the keyword without a description';
        $own_txt = $calc->own_text($inh, triples::CALCULATOR_HIGHLIGHT);
        $this->assertNull($own_txt, $test_name);
    }

    public function test_property(): void
    {
        $test_name = 'the property of a phrase is its triple to the keyword';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $flg = $this->has($phr_lst, $inh, $this->keyword(triples::CALCULATOR_HIGHLIGHT));
        $calc = new calculator($zh, $phr_lst);
        $prop = $calc->property($inh, triples::CALCULATOR_HIGHLIGHT);
        $this->assertSame($flg, $prop, $test_name);

        $test_name = '... but a phrase without a triple to the keyword has none';
        $prop = $calc->property($inh, triples::CALCULATOR_SIGNED);
        $this->assertNull($prop, $test_name);

        $test_name = '... and neither has a missing phrase';
        $prop = $calc->property(null, triples::CALCULATOR_HIGHLIGHT);
        $this->assertNull($prop, $test_name);
    }

    public function test_phrase_label(): void
    {
        $test_name = 'the label of a phrase that is no item is its own label';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $this->has($phr_lst, $inh, $this->keyword(triples::CALCULATOR_LABEL), triple_names::CALC_INHABITANTS_LABEL_COM);
        $calc = new calculator($zh, $phr_lst);
        $phr_lbl = $calc->phrase_label($inh);
        $this->assertSame(triple_names::CALC_INHABITANTS_LABEL_COM, $phr_lbl, $test_name);

        $test_name = '... but a phrase without a label and an acronym shows its name';
        $phr_lbl = $calc->phrase_label($zh);
        $this->assertSame(word_names::ZH, $phr_lbl, $test_name);
    }

    public function test_options(): void
    {
        $test_name = 'the options of a field with has a triples are their phrases with their label';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $ctn = $this->word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $y20 = $this->word_phrase(word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $this->has($phr_lst, $ctn, $y20);
        $this->link($phr_lst, $zh, $this->verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME), $cty);
        $calc = new calculator($zh, $phr_lst);
        $opts = $calc->options($ctn);
        $this->assertSame([[$y20, word_names::YEAR_2020]], $opts, $test_name);

        $test_name = '... else the phrases that are the field phrase';
        $opts = $calc->options($cty);
        $this->assertSame([[$zh, word_names::ZH]], $opts, $test_name);

        $test_name = '... but a phrase without both has no options';
        $opts = $calc->options($inh);
        $this->assertSame([], $opts, $test_name);
    }

    public function test_options_are_kinds(): void
    {
        $test_name = 'the options of a field without has a triples are the phrases that are the field';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $ctn = $this->word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $this->has($phr_lst, $ctn, $this->word_phrase(word_names::YEAR_2020_ID, word_names::YEAR_2020));
        $this->link($phr_lst, $zh, $this->verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME), $cty);
        $calc = new calculator($zh, $phr_lst);
        $are_kinds = $calc->options_are_kinds($cty);
        $this->assertTrue($are_kinds, $test_name);

        $test_name = '... but not of a field with has a triples';
        $are_kinds = $calc->options_are_kinds($ctn);
        $this->assertFalse($are_kinds, $test_name);
    }

    public function test_warnings(): void
    {
        $test_name = 'a warning of the page is its phrase and its text';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $this->has($phr_lst, $inh, $this->keyword(triples::CALCULATOR_WARNING), triple_names::CALC_WARNING_COM);
        $calc = new calculator($zh, $phr_lst);
        $wrn = $calc->warnings();
        $this->assertSame([[$inh, triple_names::CALC_WARNING_COM]], $wrn, $test_name);

        $test_name = '... but a page without a warning has none';
        $phr_lst = new phrase_list();
        $this->has($phr_lst, $inh, $this->keyword(triples::CALCULATOR_LABEL), triple_names::CALC_INHABITANTS_LABEL_COM);
        $calc = new calculator($zh, $phr_lst);
        $wrn = $calc->warnings();
        $this->assertSame([], $wrn, $test_name);
    }

    public function test_repeated_phrases(): void
    {
        $test_name = 'an input item with the repeat keyword repeats its phrase';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $be = $this->word_phrase(word_names::BE_ID, word_names::BE);
        $ctn = $this->word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $grp = $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_INPUT));
        $itm = $this->has($phr_lst, $grp, $ctn);
        $this->has($phr_lst, $itm, $this->keyword(triples::CALCULATOR_REPEAT), triple_names::CALC_ADD_LABEL);
        $grp_be = $this->has($phr_lst, $be, $this->keyword(triples::CALCULATOR_INPUT));
        $this->has($phr_lst, $grp_be, $ctn);
        $calc = new calculator($zh, $phr_lst);
        $rep = $calc->repeated_phrases();
        $this->assertSame([$ctn], $rep, $test_name);

        $test_name = '... but an input item without it does not';
        $calc = new calculator($be, $phr_lst);
        $rep = $calc->repeated_phrases();
        $this->assertSame([], $rep, $test_name);
    }

    public function test_filter(): void
    {
        $test_name = 'the filter of a row is the phrase of its with triple';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $ctn = $this->word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $row = $this->has($phr_lst, $zh, $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS));
        $row_y20 = $this->has($phr_lst, $zh, $this->word_phrase(word_names::YEAR_2020_ID, word_names::YEAR_2020));
        $this->link($phr_lst, $row, $this->verb(verbs::WITH_ID, verbs::WITH, verbs::WITH_NAME), $ctn);
        $calc = new calculator($zh, $phr_lst);
        $flt = $calc->filter($row);
        $this->assertSame($ctn, $flt, $test_name);

        $test_name = '... but a row without a with triple has none';
        $flt = $calc->filter($row_y20);
        $this->assertNull($flt, $test_name);
    }

    public function test_item_phrase(): void
    {
        $test_name = 'the phrase of an item is the phrase that it lists';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $itm = $this->has($phr_lst, $zh, $inh);
        $calc = new calculator($zh, $phr_lst);
        $itm_phr = $calc->item_phrase($itm);
        $this->assertSame($inh, $itm_phr, $test_name);

        $test_name = '... but a word lists no phrase';
        $itm_phr = $calc->item_phrase($zh);
        $this->assertNull($itm_phr, $test_name);

        $test_name = '... and neither does a missing item';
        $itm_phr = $calc->item_phrase(null);
        $this->assertNull($itm_phr, $test_name);
    }

    public function test_kinds(): void
    {
        $test_name = 'the kinds of a phrase are the phrases that are it';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $ctn = $this->word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $this->link($phr_lst, $zh, $this->verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME), $cty);
        $calc = new calculator($zh, $phr_lst);
        $kinds = $calc->kinds($cty);
        $this->assertSame([$zh], $kinds, $test_name);

        $test_name = '... but a phrase that no phrase is has none';
        $kinds = $calc->kinds($ctn);
        $this->assertSame([], $kinds, $test_name);
    }

    public function test_phrase_id(): void
    {
        $test_name = 'the phrase id of a page of a word is the id of the word';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $calc = new calculator($zh, $phr_lst);
        $phr_id = $calc->phrase_id();
        $this->assertSame(word_names::ZH_ID, $phr_id, $test_name);

        $test_name = '... but a page of a phrase that is not saved yet has none';
        $calc = new calculator($this->word_phrase(0, word_names::ZH), $phr_lst);
        $phr_id = $calc->phrase_id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_phrases(): void
    {
        $test_name = 'the phrases of the general triples of the page are the phrases of its items';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $inh = $this->word_phrase(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $grp = $this->has($phr_lst, $zh, $this->keyword(triples::CALCULATOR_INPUT));
        $this->has($phr_lst, $grp, $inh);
        $calc = new calculator($zh, $phr_lst);
        $phrs = $calc->phrases();
        $this->assertSame([$inh], $phrs, $test_name);

        $test_name = '... but a page without a calculator list has none';
        $calc = new calculator($cty, $phr_lst);
        $phrs = $calc->phrases();
        $this->assertSame([], $phrs, $test_name);
    }

    public function test_row_kinds(): void
    {
        $test_name = 'the kinds of a row are the phrases that the row is';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $cty = $this->word_phrase(word_names::CITY_ID, word_names::CITY);
        $this->link($phr_lst, $zh, $this->verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME), $cty);
        $calc = new calculator($zh, $phr_lst);
        $row_knd = $calc->row_kinds($zh);
        $this->assertSame([$cty], $row_knd, $test_name);

        $test_name = '... but a row that is no other phrase has none';
        $row_knd = $calc->row_kinds($cty);
        $this->assertSame([], $row_knd, $test_name);
    }

    public function test_used(): void
    {
        $test_name = 'the used option is the one that the page phrase uses';
        $phr_lst = new phrase_list();
        $zh = $this->word_phrase(word_names::ZH_ID, word_names::ZH);
        $y19 = $this->word_phrase(word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $y20 = $this->word_phrase(word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $this->link($phr_lst, $zh, $this->verb(verbs::USES_ID, verbs::USES, verbs::USES_NAME), $y20);
        $calc = new calculator($zh, $phr_lst);
        $used = $calc->used([$y19, $y20]);
        $this->assertSame($y20, $used, $test_name);

        $test_name = '... but of options that the page phrase does not use none';
        $used = $calc->used([$y19]);
        $this->assertNull($used, $test_name);
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return phrase the word as a phrase
     */
    private function word_phrase(int $id, string $name): phrase
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        return $wrd->phrase();
    }

    /**
     * @param string $name the name of the calculator keyword e.g. triples::CALCULATOR_LABEL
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
     * @param int $id the database id of the verb
     * @param string $code_id the code id that the calculator selects the verb by
     * @param string $name the name of the verb that is shown to the user
     * @return verb the verb of a triple
     */
    private function verb(int $id, string $code_id, string $name): verb
    {
        $vrb = new verb();
        $vrb->set_id($id);
        $vrb->set_code_id($code_id);
        $vrb->set_name($name);
        return $vrb;
    }

    /**
     * add the "has a" triple that links a list, an item or a property to the request cache
     *
     * @param phrase_list $phr_lst the request cache that the calculator reads
     * @param phrase $from e.g. the page phrase
     * @param phrase $to e.g. a calculator keyword or the phrase of an item
     * @param string $com the text of a property e.g. the label, empty for a list, an item or a flag
     * @return phrase the added triple
     */
    private function has(phrase_list $phr_lst, phrase $from, phrase $to, string $com = ''): phrase
    {
        return $this->link($phr_lst, $from, $this->verb(verbs::HAS_ID, verbs::HAS, verbs::HAS_NAME), $to, $com);
    }

    /**
     * add a triple to the request cache, named like the generated name of a triple
     *
     * @param phrase_list $phr_lst the request cache that the calculator reads
     * @param phrase $from the phrase that the triple starts from
     * @param verb $vrb the verb that the calculator selects the triple by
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
