<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebRestCallTest extends TestCase
{
    // the api message of a list with one source
    private const array SOURCE_JSON = [[json_fields::ID => sources::SIB_ID, json_fields::NAME => sources::SIB]];
    // the start of a page long before the test, so that each step of the page is due
    private const float STARTED = 1.0;
    // the start time of a page that has not been started, which sends no step
    private const float NOT_STARTED = 0.0;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_json_of_message(): void
    {
        $test_name = 'the api message of a list is the list as an array';
        $msg = new user_message();
        $api_json = json_encode(self::SOURCE_JSON);
        $json = rest_call::json_of_message($api_json, source_list::class, $msg);
        $this->assertSame(self::SOURCE_JSON, $json, $test_name);

        $test_name = 'an empty api message is reported';
        rest_call::json_of_message('', source_list::class, $msg);
        $has_msg = $msg->has_msg_id(msg_id::API_MESSAGE_EMPTY);
        $this->assertTrue($has_msg, $test_name);
    }

    public function test_send_loading_text(): void
    {
        $test_name = 'a started page shows the step below the loading text';
        $this->set_id_translator();
        $this->set_page(self::STARTED);
        ob_start();
        rest_call::send_loading_text(word_names::MATH);
        $sent = ob_get_clean();
        $this->assertStringContainsString(word_names::MATH, $sent, $test_name);

        $test_name = 'a page that has not been started shows no step';
        $this->set_page(self::NOT_STARTED);
        ob_start();
        rest_call::send_loading_text(word_names::MATH);
        $sent = ob_get_clean();
        $this->assertSame('', $sent, $test_name);
    }

    public function test_send_build_step(): void
    {
        $test_name = 'a started page shows the step of the html creation';
        $this->set_id_translator();
        $this->set_page(self::STARTED);
        ob_start();
        rest_call::send_build_step(word_names::MATH);
        $sent = ob_get_clean();
        $this->assertStringContainsString(word_names::MATH, $sent, $test_name);

        $test_name = 'a page that has not been started shows no step of the html creation';
        $this->set_page(self::NOT_STARTED);
        ob_start();
        rest_call::send_build_step(word_names::MATH);
        $sent = ob_get_clean();
        $this->assertSame('', $sent, $test_name);
    }

    /**
     * set the cache of a request whose page has been sent with the loading text since the given time
     * @param float $loading_since the start of the page or 0 if the page has not been started
     */
    private function set_page(float $loading_since): void
    {
        global $ui_sys;
        $ui_sys = new data_object();
        $ui_sys->loading_since = $loading_since;
    }

    /**
     * a translator that shows the message id, so that no step depends on a language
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
