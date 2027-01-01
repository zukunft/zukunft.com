<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgIsVerbTest extends TestCase
{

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

    public function test_is_verb_element(): void
    {
        $test_name = 'an element of a verb is a verb';
        $elm = new element($this->usr);
        $elm->obj = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $is_vrb = $elm->is_verb();
        $this->assertTrue($is_vrb, $test_name);

        $test_name = 'an element of a word is no verb';
        $elm = new element($this->usr);
        $elm->obj = CfgSandboxFixture::word($this->usr, word_names::PI_ID, word_names::PI);
        $is_vrb = $elm->is_verb();
        $this->assertFalse($is_vrb, $test_name);
    }

}
