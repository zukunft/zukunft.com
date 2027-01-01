<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\view\view_list;

/**
 * the selectors of the frontend base object, which a child class overwrites if its form offers the selection; the
 * base object shows instead of the selector the text that its class has none and logs it as a warning
 */
final class WebDbObjectSelectorTest extends TestCase
{
    // the form of the selectors, which the base object does not use
    private const string FORM = views::WORD_EDIT;
    // the file name that the file selector suggests
    private const string FILE_NAME = files::BASE_VIEWS_FILE;

    private mixed $previousSys = null;
    private mixed $previousMtr = null;
    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $sys, $mtr, $ui_sys;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $this->previousUiSys = $ui_sys ?? null;
        // a logged warning would open the database, so it is only counted
        $sys = $this->busy_log_writer();
        // a translator that shows the message id, so that no text depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
        // without the request cache no user is logged in
        $ui_sys = null;
    }

    protected function tearDown(): void
    {
        global $sys, $mtr, $ui_sys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
        $ui_sys = $this->previousUiSys;
    }

    public function test_phrase_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a phrase type selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->phrase_type_selector(self::FORM, $msg, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing phrase type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->phrase_type_selector(self::FORM, $msg, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_source_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a source type selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->source_type_selector(self::FORM, null, $msg);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing source type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->source_type_selector(self::FORM, null, $msg);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_ref_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a reference type selector';
        $dbo = new db_object();
        $html = $dbo->ref_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing reference type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->ref_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_value_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a value type selector';
        $dbo = new db_object();
        $html = $dbo->value_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing value type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->value_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_formula_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a formula type selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->formula_type_selector(self::FORM, $msg, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing formula type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->formula_type_selector(self::FORM, $msg, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_view_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a view type selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->view_type_selector(self::FORM, null, $msg);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing view type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->view_type_selector(self::FORM, null, $msg);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_style_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a style selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->style_selector(self::FORM, null, $msg);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing style selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->style_selector(self::FORM, null, $msg);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_component_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a component type selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->component_type_selector(self::FORM, null, $msg);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing component type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->component_type_selector(self::FORM, null, $msg);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_component_style_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a component style selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->component_style_selector(self::FORM, null, $msg);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing component style selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->component_style_selector(self::FORM, null, $msg);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_view_relation_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a view relation type selector';
        $dbo = new db_object();
        $html = $dbo->view_relation_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing view relation type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->view_relation_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_formula_link_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a formula link type selector';
        $dbo = new db_object();
        $html = $dbo->formula_link_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing formula link type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->formula_link_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_view_link_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a view link type selector';
        $dbo = new db_object();
        $html = $dbo->view_link_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing view link type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->view_link_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_component_link_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a component link type selector';
        $dbo = new db_object();
        $html = $dbo->component_link_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing component link type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->component_link_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_component_pos_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a component position type selector';
        $dbo = new db_object();
        $html = $dbo->component_pos_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing component position type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->component_pos_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_share_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a share type selector';
        $dbo = new db_object();
        $html = $dbo->share_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing share type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->share_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_protection_type_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a protection type selector';
        $dbo = new db_object();
        $html = $dbo->protection_type_selector(self::FORM, null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing protection type selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->protection_type_selector(self::FORM, null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_phrase_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a phrase selector';
        $dbo = new db_object();
        $html = $dbo->phrase_selector(new phrase_list(), url_var::PHRASE, self::FORM);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing phrase selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->phrase_selector(new phrase_list(), url_var::PHRASE, self::FORM);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_value_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a value selector';
        $dbo = new db_object();
        $html = $dbo->value_selector(self::FORM, new value_list());
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing value selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->value_selector(self::FORM, new value_list());
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_formula_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a formula selector';
        $dbo = new db_object();
        $html = $dbo->formula_selector(self::FORM, new formula_list());
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing formula selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->formula_selector(self::FORM, new formula_list());
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_result_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a result selector';
        $dbo = new db_object();
        $html = $dbo->result_selector(self::FORM);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing result selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->result_selector(self::FORM);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_view_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a view selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->view_selector(self::FORM, new view_list(), $msg);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing view selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->view_selector(self::FORM, new view_list(), $msg);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_component_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a component selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->component_selector(self::FORM, $msg, '', 0, new component_list());
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing component selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->component_selector(self::FORM, $msg, '', 0, new component_list());
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_source_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a source selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->source_selector(self::FORM, $msg, '', null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing source selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->source_selector(self::FORM, $msg, '', null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_ref_selector(): void
    {
        global $sys;

        $test_name = 'the base object names its class instead of a reference selector';
        $msg = new user_message();
        $dbo = new db_object();
        $html = $dbo->ref_selector(self::FORM, $msg, '', null);
        $this->assertStringContainsString(db_object::class, $html, $test_name);

        $test_name = 'the missing reference selector is logged as a warning';
        $sys = $this->busy_log_writer();
        $dbo->ref_selector(self::FORM, $msg, '', null);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_file_selector(): void
    {
        $test_name = 'the file field of the file selector suggests the given file name';
        $dbo = new db_object();
        $html = $dbo->file_selector(self::FORM, self::FILE_NAME);
        $this->assertStringContainsString(self::FILE_NAME, $html, $test_name);

        $test_name = 'the file field without a given file name suggests no file';
        $html = $dbo->file_selector(self::FORM);
        $this->assertStringNotContainsString(self::FILE_NAME, $html, $test_name);
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so that a logged warning is only counted
     * @return object the system object with only the vars that log_warning reads and writes
     */
    private function busy_log_writer(): object
    {
        return (object)[
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
        ];
    }
}
