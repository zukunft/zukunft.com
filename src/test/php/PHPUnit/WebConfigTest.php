<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebConfigTest extends TestCase
{

    public function test_number_format_defaults(): void
    {
        $test_name = 'the decimals of a percent are the default';
        $cfg = $this->config();
        $dec = $cfg->percent_decimals();
        $this->assertSame(shared_config::DEFAULT_PERCENT_DECIMALS, $dec, $test_name);

        $test_name = 'a percent has fewer decimals than the digits of a default number';
        $dec = $cfg->percent_decimals();
        $this->assertLessThan(shared_config::DEFAULT_DIGITS, $dec, $test_name);

        $test_name = 'the decimal point is the default';
        $dec_pnt = $cfg->dec_point();
        $this->assertSame(shared_config::DEFAULT_DEC_POINT, $dec_pnt, $test_name);

        $test_name = 'the decimal point is not the thousand separator';
        $dec_pnt = $cfg->dec_point();
        $this->assertNotSame(shared_config::DEFAULT_THOUSAND_SEP, $dec_pnt, $test_name);

        $test_name = 'the thousand separator is the default';
        $sep = $cfg->thousand_sep();
        $this->assertSame(shared_config::DEFAULT_THOUSAND_SEP, $sep, $test_name);

        $test_name = 'the thousand separator is not the decimal point';
        $sep = $cfg->thousand_sep();
        $this->assertNotSame(shared_config::DEFAULT_DEC_POINT, $sep, $test_name);
    }

    public function test_text_by(): void
    {
        $test_name = 'the text of the config value with the names and the fewest other phrases';
        $cfg = $this->config();
        $txt = $cfg->text_by([word_names::DEFAULT]);
        $this->assertSame(words::PLAIN, $txt, $test_name);

        $test_name = '... and of a more specific config value';
        $txt = $cfg->text_by([word_names::DEFAULT, word_names::MAJOR]);
        $this->assertSame(words::BORDERED, $txt, $test_name);

        $test_name = 'no text if no config value has the names';
        $txt = $cfg->text_by([word_names::MINOR]);
        $this->assertNull($txt, $test_name);

        $test_name = 'no text if each config value with the names has an excluded phrase';
        $txt = $cfg->text_by([word_names::MAJOR], [word_names::DEFAULT]);
        $this->assertNull($txt, $test_name);

        $test_name = 'no text of a number';
        $txt = $cfg->text_by([word_names::LOW]);
        $this->assertNull($txt, $test_name);
    }

    public function test_value_by(): void
    {
        $test_name = 'the config value with the names';
        $cfg = $this->config();
        $val = $cfg->value_by([word_names::MAJOR]);
        $txt = $val?->text_value();
        $this->assertSame(words::BORDERED, $txt, $test_name);

        $test_name = '... also of a number';
        $val = $cfg->value_by([word_names::LOW]);
        $num = $val?->number();
        $this->assertSame(values::E_CONST, $num, $test_name);

        $test_name = 'no config value if no config value has the names';
        $val = $cfg->value_by([word_names::MINOR]);
        $this->assertNull($val, $test_name);

        $test_name = 'no config value if each config value with the names has an excluded phrase';
        $val = $cfg->value_by([word_names::DEFAULT], [word_names::DEFAULT]);
        $this->assertNull($val, $test_name);
    }

    /**
     * @return config a config with the default and the major table design and a number,
     *                the more specific design first, so that the first match is not the most specific one
     */
    private function config(): config
    {
        $msg = new user_message();
        $cfg = new config();
        $maj_lst = [word_names::DEFAULT_ID => word_names::DEFAULT, word_names::MAJOR_ID => word_names::MAJOR];
        $cfg->add($this->value([json_fields::TEXT_VALUE => words::BORDERED], $maj_lst), $msg);
        $def_lst = [word_names::DEFAULT_ID => word_names::DEFAULT];
        $cfg->add($this->value([json_fields::TEXT_VALUE => words::PLAIN], $def_lst), $msg);
        $low_lst = [word_names::LOW_ID => word_names::LOW];
        $cfg->add($this->value([json_fields::NUMBER => values::E_CONST], $low_lst), $msg);
        return $cfg;
    }

    /**
     * @param array $json the number or the text of the value as the api sends it
     * @param array $names the names of the phrases of the value by their id
     * @return value a config value without id like the api sends it
     */
    private function value(array $json, array $names): value
    {
        $msg = new user_message();
        $val = new value();
        $phr_json = [];
        foreach ($names as $id => $name) {
            $phr_json[] = [json_fields::ID => $id, json_fields::NAME => $name];
        }
        $val->api_mapper([json_fields::ID => 0, json_fields::PHRASES => $phr_json] + $json, $msg);
        return $val;
    }
}
