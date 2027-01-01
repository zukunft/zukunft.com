<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

/**
 * import of the translations of a sandbox object from the json "translations" object
 */
final class CfgImportSandboxTranslationTest extends TestCase
{
    // the German name of the word mathematics, which no const class has
    private const string MATH_DE = 'Mathematik';

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_import_sandbox_translation(): void
    {
        $test_name = 'the German name of a word is imported as its translation';
        $msg = new user_message($this->usr);
        $sbx_trl = new sandbox_translation();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $trl_json = [languages::TRANSLATE => [json_fields::NAME => self::MATH_DE]];
        $sbx_trl->import($wrd, $trl_json, $msg);
        $trl_name = $wrd->trl_lst->get(languages::TRANSLATE_ID)->name;
        $this->assertSame(self::MATH_DE, $trl_name, $test_name);

        $test_name = 'a translation to the default language is reported';
        $trl_json = [languages::DEFAULT => [json_fields::NAME => self::MATH_DE]];
        $sbx_trl->import($wrd, $trl_json, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::IMPORT_TRANSLATION_DEFAULT_LANGUAGE, $err_id, $test_name);
    }

}
