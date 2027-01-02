<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;

final class CfgSandboxTranslationTest extends TestCase
{
    // the German name of the word mathematics, which no const class has
    private const string MATH_DE = 'Mathematik';

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_export_list(): void
    {
        $test_name = 'without database the translations in memory are exported';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $sbx_trl = new sandbox_translation();
        $wrd = $this->word_math_with_german_name();
        $trl_lst = $sbx_trl->export_list($wrd, $msg, [], false);
        $trl_de = $trl_lst->get(languages::TRANSLATE_ID);
        $name_de = $trl_de?->name;
        $this->assertSame(self::MATH_DE, $name_de, $test_name);

        $test_name = 'an export without translations has no translation';
        $trl_lst = $sbx_trl->export_list($wrd, $msg, [export_type::EXCL_TRANSLATIONS], false);
        $is_empty = $trl_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_owner_id_loaded(): void
    {
        $test_name = 'the owner of an object that has its owner is taken without database';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $sbx_trl = new sandbox_translation();
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $wrd->set_owner_id(users::SYSTEM_TEST_ID);
        $owner_id = $sbx_trl->owner_id_loaded($wrd, $msg);
        $this->assertSame(users::SYSTEM_TEST_ID, $owner_id, $test_name);

        $test_name = 'an object without id and owner has no owner, because the standard row cannot be read';
        $wrd = new word($usr);
        $owner_id = $sbx_trl->owner_id_loaded($wrd, $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame(0, $owner_id, $test_name);
        $this->assertSame([msg_id::LOAD_STANDARD_ID_MISSING], $msg_ids, $test_name);
    }

    /**
     * @return word the word mathematics with its German name in the translations in memory
     */
    private function word_math_with_german_name(): word
    {
        $wrd = CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, words::MATH);
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = self::MATH_DE;
        $wrd->trl_lst = new translation_list();
        $wrd->trl_lst->add($trl);
        return $wrd;
    }

}
