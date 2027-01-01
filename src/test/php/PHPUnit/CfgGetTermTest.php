<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\object_mapper;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgGetTermTest extends TestCase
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

    public function test_get_term_object_mapper(): void
    {
        $test_name = 'the term named in the json is taken from the import cache';
        $msg = new user_message($this->usr);
        $dto = new data_object($this->usr);
        $dto->add_word(CfgSandboxFixture::word($this->usr, word_names::MATH_ID, word_names::MATH), $msg);
        $map = new object_mapper();
        $trm = $map->get_term([json_fields::TERM => word_names::MATH], $msg, $dto);
        $trm_name = $trm->name();
        $this->assertSame(word_names::MATH, $trm_name, $test_name);

        $test_name = 'a term that is not in the import cache is reported as missing';
        $map->get_term([json_fields::TERM => word_names::PI], $msg, $dto);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame([msg_id::TERM_MISSING_IMPORT], $msg_ids, $test_name);
    }

}
