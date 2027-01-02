<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\xbrl;
use Zukunft\ZukunftCom\main\php\cfg\import\import_convert_xbrl;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class ImportConvertXbrlTest extends TestCase
{
    // the ABB instance document of 2013 and its calculation linkbase as the fileset names them
    private const string INSTANCE_FILE = 'abb-' . word_names::YEAR_2013 . '1231.xml';
    private const string CALCULATION_FILE = 'abb-' . word_names::YEAR_2013 . '1231_cal.xml';
    // a folder in front of the instance file, which the calculation file name does not contain
    private const string FOLDER = 'xbrl/';
    // the concept of the sales without namespace and the context of the full year 2013 as the instance names them
    private const string REVENUES = 'Revenues';
    private const string CONTEXT_2013 = 'D' . word_names::YEAR_2013;
    // a context of a year that the instance does not report
    private const string CONTEXT_2012 = 'D2012';
    // the member core of a sector and its context in the instance
    private const string SECTOR_CORE = 'DiscreteAutomationAndMotion';
    private const string CONTEXT_SECTOR = self::CONTEXT_2013 . '_OperatingSegmentsMember_'
        . self::SECTOR_CORE . xbrl::MEMBER_SUFFIX;
    // the reported total sales and the sales of the sector
    private const string SALES_TOTAL = '41848000000';
    private const string SALES_SECTOR = '10035000000';
    // the measure of the currency and the unit of the earnings per share
    private const string MEASURE_USD = 'iso4217:' . word_names::USD;
    private const string UNIT_PER_SHARE = word_names::USD . 'PerShare';
    // the tag of the sales fact
    private const string TAG_REVENUES = triple_names::US_GAAP_XBRL . ':' . self::REVENUES;
    // a small instance with the two units and the total and the sector sales of 2013
    private const string INSTANCE_XML = '<xbrli:unit id="' . word_names::USD . '">'
        . '<xbrli:measure>' . self::MEASURE_USD . '</xbrli:measure></xbrli:unit>'
        . '<xbrli:unit id="' . self::UNIT_PER_SHARE . '"><xbrli:divide><xbrli:unitNumerator>'
        . '<xbrli:measure>' . self::MEASURE_USD . '</xbrli:measure></xbrli:unitNumerator><xbrli:unitDenominator>'
        . '<xbrli:measure>' . xbrl::MEASURE_SHARES . '</xbrli:measure></xbrli:unitDenominator></xbrli:divide>'
        . '</xbrli:unit>'
        . '<' . self::TAG_REVENUES . ' contextRef="' . self::CONTEXT_2013 . '" unitRef="' . word_names::USD . '">'
        . self::SALES_TOTAL . '</' . self::TAG_REVENUES . '>'
        . '<' . self::TAG_REVENUES . ' contextRef="' . self::CONTEXT_SECTOR . '" unitRef="' . word_names::USD . '">'
        . self::SALES_SECTOR . '</' . self::TAG_REVENUES . '>';
    // the weights of a summation item that is added and of one that is subtracted
    private const float WEIGHT_ADD = 1.0;
    private const float WEIGHT_SUBTRACT = -1.0;
    // a small calculation linkbase with the gross profit as the sales minus the cost of revenue
    private const string CALCULATION_XML = '<link:calculationArc xlink:type="arc"'
        . ' xlink:from="' . xbrl::CONCEPT_GROSS_PROFIT . '" xlink:to="' . xbrl::CONCEPT_REVENUES . '"'
        . ' order="1" weight="' . self::WEIGHT_ADD . '"/>'
        . '<link:calculationArc xlink:type="arc"'
        . ' xlink:from="' . xbrl::CONCEPT_GROSS_PROFIT . '" xlink:to="' . xbrl::CONCEPT_COST_OF_REVENUE . '"'
        . ' order="2" weight="' . self::WEIGHT_SUBTRACT . '"/>';
    // the tokens of the gross profit concept
    private const array GROSS_PROFIT_TOKENS = ['us', 'gaap', 'gross', 'profit'];

    public function test_instance_file_name(): void
    {
        $test_name = 'the instance file is named by the year';
        $conv_xbrl = new import_convert_xbrl;
        $fil_name = $conv_xbrl->instance_file_name(word_names::YEAR_2013);
        $this->assertSame(self::INSTANCE_FILE, $fil_name, $test_name);

        $test_name = 'the instance file name of an empty year has no year';
        $conv_xbrl = new import_convert_xbrl;
        $fil_name = $conv_xbrl->instance_file_name('');
        $year = $conv_xbrl->year_of_file_name($fil_name);
        $this->assertSame('', $year, $test_name);
    }

    public function test_year_of_file_name(): void
    {
        $test_name = 'the year is read from the instance file name';
        $conv_xbrl = new import_convert_xbrl;
        $year = $conv_xbrl->year_of_file_name(self::INSTANCE_FILE);
        $this->assertSame(word_names::YEAR_2013, $year, $test_name);

        $test_name = 'a file name without year end gives no year';
        $conv_xbrl = new import_convert_xbrl;
        $year = $conv_xbrl->year_of_file_name(word_names::YEAR_2013);
        $this->assertSame('', $year, $test_name);
    }

    public function test_calculation_file_name(): void
    {
        $test_name = 'the calculation linkbase is named after the instance';
        $conv_xbrl = new import_convert_xbrl;
        $cal_name = $conv_xbrl->calculation_file_name(self::INSTANCE_FILE);
        $this->assertSame(self::CALCULATION_FILE, $cal_name, $test_name);

        $test_name = 'the calculation linkbase name does not contain the folder of the instance';
        $conv_xbrl = new import_convert_xbrl;
        $cal_name = $conv_xbrl->calculation_file_name(self::FOLDER . self::INSTANCE_FILE);
        $this->assertSame(self::CALCULATION_FILE, $cal_name, $test_name);
    }

    public function test_extract_segment_sales(): void
    {
        $test_name = 'the sales of the sector of the year are extracted';
        $conv_xbrl = new import_convert_xbrl;
        $seg_lst = $conv_xbrl->extract_segment_sales(self::INSTANCE_XML, self::INSTANCE_FILE);
        $exp_lst = [[xbrl::SEG_SECTOR => self::SECTOR_CORE, xbrl::SEG_VALUE => self::SALES_SECTOR]];
        $this->assertSame($exp_lst, $seg_lst, $test_name);

        $test_name = 'an instance without sector sales has no segments';
        $conv_xbrl = new import_convert_xbrl;
        $seg_lst = $conv_xbrl->extract_segment_sales(self::CALCULATION_XML, self::INSTANCE_FILE);
        $this->assertSame([], $seg_lst, $test_name);
    }

    public function test_extract_fact(): void
    {
        $test_name = 'the total sales of the year are extracted';
        $conv_xbrl = new import_convert_xbrl;
        $fact = $conv_xbrl->extract_fact(self::INSTANCE_XML, xbrl::CONCEPT_REVENUES, self::CONTEXT_2013);
        $this->assertSame(self::SALES_TOTAL, $fact, $test_name);

        $test_name = 'a year that is not reported has no fact';
        $conv_xbrl = new import_convert_xbrl;
        $fact = $conv_xbrl->extract_fact(self::INSTANCE_XML, xbrl::CONCEPT_REVENUES, self::CONTEXT_2012);
        $this->assertSame('', $fact, $test_name);
    }

    public function test_extract_fact_currency(): void
    {
        $test_name = 'the currency of the total sales is the measure of its unit';
        $conv_xbrl = new import_convert_xbrl;
        $cur = $conv_xbrl->extract_fact_currency(self::INSTANCE_XML, xbrl::CONCEPT_REVENUES, self::CONTEXT_2013);
        $this->assertSame(word_names::USD, $cur, $test_name);

        $test_name = 'a year that is not reported has no currency';
        $conv_xbrl = new import_convert_xbrl;
        $cur = $conv_xbrl->extract_fact_currency(self::INSTANCE_XML, xbrl::CONCEPT_REVENUES, self::CONTEXT_2012);
        $this->assertSame('', $cur, $test_name);
    }

    public function test_extract_calculation_arcs(): void
    {
        $test_name = 'the summation items of the gross profit are extracted with their weight';
        $conv_xbrl = new import_convert_xbrl;
        $arc_lst = $conv_xbrl->extract_calculation_arcs(self::CALCULATION_XML, xbrl::CONCEPT_GROSS_PROFIT);
        $exp_lst = [
            xbrl::CONCEPT_REVENUES => self::WEIGHT_ADD,
            xbrl::CONCEPT_COST_OF_REVENUE => self::WEIGHT_SUBTRACT,
        ];
        $this->assertSame($exp_lst, $arc_lst, $test_name);

        $test_name = 'a concept that is no parent has no summation items';
        $conv_xbrl = new import_convert_xbrl;
        $arc_lst = $conv_xbrl->extract_calculation_arcs(self::CALCULATION_XML, xbrl::CONCEPT_REVENUES);
        $this->assertSame([], $arc_lst, $test_name);
    }

    public function test_extract_concepts(): void
    {
        $test_name = 'each concept of the calculation linkbase is named once';
        $conv_xbrl = new import_convert_xbrl;
        $cpt_lst = $conv_xbrl->extract_concepts(self::CALCULATION_XML);
        $exp_lst = [xbrl::CONCEPT_GROSS_PROFIT, xbrl::CONCEPT_REVENUES, xbrl::CONCEPT_COST_OF_REVENUE];
        $this->assertSame($exp_lst, $cpt_lst, $test_name);

        $test_name = 'an instance without calculation arcs has no concepts';
        $conv_xbrl = new import_convert_xbrl;
        $cpt_lst = $conv_xbrl->extract_concepts(self::INSTANCE_XML);
        $this->assertSame([], $cpt_lst, $test_name);
    }

    public function test_concept_tokens(): void
    {
        $test_name = 'a concept is split into lowercase tokens';
        $conv_xbrl = new import_convert_xbrl;
        $tokens = $conv_xbrl->concept_tokens(xbrl::CONCEPT_GROSS_PROFIT);
        $this->assertSame(self::GROSS_PROFIT_TOKENS, $tokens, $test_name);

        $test_name = 'an empty concept has no tokens';
        $conv_xbrl = new import_convert_xbrl;
        $tokens = $conv_xbrl->concept_tokens('');
        $this->assertSame([], $tokens, $test_name);
    }

    public function test_extract_facts(): void
    {
        $test_name = 'each fact is extracted with its prefix, concept, context, unit and value';
        $conv_xbrl = new import_convert_xbrl;
        $fct_lst = $conv_xbrl->extract_facts(self::INSTANCE_XML);
        $exp_lst = [
            [
                xbrl::FACT_PREFIX => triple_names::US_GAAP_XBRL,
                xbrl::FACT_CONCEPT => self::REVENUES,
                xbrl::FACT_CONTEXT => self::CONTEXT_2013,
                xbrl::FACT_UNIT => word_names::USD,
                xbrl::FACT_VALUE => self::SALES_TOTAL,
            ],
            [
                xbrl::FACT_PREFIX => triple_names::US_GAAP_XBRL,
                xbrl::FACT_CONCEPT => self::REVENUES,
                xbrl::FACT_CONTEXT => self::CONTEXT_SECTOR,
                xbrl::FACT_UNIT => word_names::USD,
                xbrl::FACT_VALUE => self::SALES_SECTOR,
            ],
        ];
        $this->assertSame($exp_lst, $fct_lst, $test_name);

        $test_name = 'a calculation linkbase has no facts';
        $conv_xbrl = new import_convert_xbrl;
        $fct_lst = $conv_xbrl->extract_facts(self::CALCULATION_XML);
        $this->assertSame([], $fct_lst, $test_name);
    }

    public function test_extract_units(): void
    {
        $test_name = 'each unit is extracted with its numerator and denominator measures';
        $conv_xbrl = new import_convert_xbrl;
        $unit_lst = $conv_xbrl->extract_units(self::INSTANCE_XML);
        $exp_lst = [
            word_names::USD => [[self::MEASURE_USD], []],
            self::UNIT_PER_SHARE => [[self::MEASURE_USD], [xbrl::MEASURE_SHARES]],
        ];
        $this->assertSame($exp_lst, $unit_lst, $test_name);

        $test_name = 'a calculation linkbase has no units';
        $conv_xbrl = new import_convert_xbrl;
        $unit_lst = $conv_xbrl->extract_units(self::CALCULATION_XML);
        $this->assertSame([], $unit_lst, $test_name);
    }

}
