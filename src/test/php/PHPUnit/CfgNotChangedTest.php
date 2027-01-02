<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\formula_names;

/**
 * the check if another user has changed an object, with the answers of the database from CfgDbFixture
 */
final class CfgNotChangedTest extends TestCase
{
    // the missing id is reported once as an internal error
    private const int ERRORS_ONE = 1;

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_not_changed_formula_map(): void
    {
        $test_name = 'a formula without id cannot be checked for changes';
        global $sys;
        $msg = new user_message();
        $frm = new formula($this->usr);
        $frm->not_changed($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

    public function test_not_changed_source(): void
    {
        $test_name = 'a source without id cannot be checked for changes';
        global $sys;
        $msg = new user_message();
        $src = new source($this->usr);
        $src->not_changed($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

    public function test_not_changed_triple(): void
    {
        $test_name = 'a triple without id cannot be checked for changes';
        global $sys;
        $msg = new user_message();
        $trp = new triple($this->usr);
        $trp->not_changed($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

    public function test_not_changed_value_base(): void
    {
        $test_name = 'a value without id cannot be checked for changes';
        global $sys;
        $msg = new user_message();
        $val = new value($this->usr);
        $val->not_changed($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

    public function test_not_changed_word(): void
    {
        $test_name = 'a word without id cannot be checked for changes';
        global $sys;
        $msg = new user_message();
        $wrd = new word($this->usr);
        $wrd->not_changed($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

    public function test_not_changed_read(): void
    {
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm_lnk = new formula_link($this->usr);
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $trp = CfgSandboxFixture::triple($this->usr);
        $val = new value($this->usr, null, CfgSandboxFixture::group($this->usr, [words::MATH_ID]));
        foreach ([$src, $frm, $frm_lnk, $wrd, $trp, $val] as $obj) {
            $test_name = 'after a failed read it is not assumed that nobody has changed the ' . $obj::class;
            $this->assertFalse($this->not_changed($obj, false), $test_name);

            $test_name = 'without a row of another user nobody has changed the ' . $obj::class;
            $this->assertTrue($this->not_changed($obj, []), $test_name);

            $test_name = 'with a row of another user somebody has changed the ' . $obj::class;
            $usr_row = [user_db::FLD_ID => users::SYSTEM_TEST_NORMAL_ID];
            $this->assertFalse($this->not_changed($obj, $usr_row), $test_name);
        }
    }

    /**
     * @param sandbox|sandbox_value|formula_link $obj the object to check
     * @param array|false $row the answer of the database: false for a failed read and [] for no row
     * @return bool true if no other user has changed the object
     */
    private function not_changed(sandbox|sandbox_value|formula_link $obj, array|false $row): bool
    {
        global $db_con;
        $db_keep = $db_con ?? null;
        $db_con = new CfgDbFixture([$row]);
        $result = $obj->not_changed(new user_message()); // not reported, only the result is tested
        $db_con = $db_keep;
        return $result;
    }

}
