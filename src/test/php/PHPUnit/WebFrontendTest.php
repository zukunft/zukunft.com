<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the links and the confirmations of the frontend that name the pod or link a page of this pod
 */
final class WebFrontendTest extends TestCase
{
    // a dummy activation key of the length that frontend::new_activation_key creates
    private const string ACTIVATION_KEY = 'a1b2c3d4e5f6a7b8c9d0';
    private const string ACTIVATION_URL = POD_NAME . api::LOGIN_ACTIVATE_FORWARD
        . url_var::PAR . url_var::USER_TO_EDIT . url_var::EQ . users::SYSTEM_TEST_ID
        . url_var::ADD . url_var::POST_KEY . url_var::EQ . self::ACTIVATION_KEY;
    private const string KEY_EMPTY = url_var::ADD . url_var::POST_KEY . url_var::EQ;
    // the field of a calculator number and the number as the form submits it
    private const string FIELD_MATH = '' . word_names::MATH_ID;
    private const string NUMBER = '30';
    private const string NUMBER_KG = self::NUMBER . sandbox_value::UNIT_SEPARATOR . word_names::KG;
    private const string MASK_VALUE = url_var::MASK . url_var::EQ . views::VALUE;

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without the frontend cache the views are named by their code id
        $ui_sys = null;
        $sys = null;
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_activation_url(): void
    {
        $test_name = 'the activation link of the mail opens the activation page of the pod for the user and the key';
        $url = frontend::activation_url(users::SYSTEM_TEST_ID, self::ACTIVATION_KEY);
        $this->assertSame(self::ACTIVATION_URL, $url, $test_name);

        $test_name = 'the activation link without key names no key';
        $url = frontend::activation_url(users::SYSTEM_TEST_ID, '');
        $this->assertStringEndsWith(self::KEY_EMPTY, $url, $test_name);
    }

    public function test_calculator_saved_new_text(): void
    {
        $test_name = 'the confirmation of a new number links the number with its unit to the view of the value';
        $ui = new frontend();
        $val = new value();
        $val->set_id(groups::CH_2019_MIO);
        $url_arr = [
            url_var::NUMERIC_VALUE . self::FIELD_MATH => self::NUMBER,
            url_var::PHRASE . self::FIELD_MATH => word_names::KG,
            url_var::NAME . self::FIELD_MATH => word_names::MATH,
        ];
        [, $vars] = $ui->calculator_saved_new_text($url_arr, self::FIELD_MATH, $val);
        $val_html = $vars[msg_id::VAR_VALUE];
        $this->assertStringContainsString(self::NUMBER_KG, $val_html, $test_name);
        $this->assertStringContainsString(self::MASK_VALUE, $val_html, $test_name);

        $test_name = 'the confirmation of a new number without label names no label';
        $url_arr = [url_var::NUMERIC_VALUE . self::FIELD_MATH => self::NUMBER];
        [, $vars] = $ui->calculator_saved_new_text($url_arr, self::FIELD_MATH, $val);
        $name = $vars[msg_id::VAR_NAME];
        $this->assertSame('', $name, $test_name);
    }

    /**
     * a translator that shows the message id, so that no confirmation depends on a language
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
