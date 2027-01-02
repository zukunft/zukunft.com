<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgFillMissingVerbsTest extends TestCase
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

    public function test_fill_missing_verbs_phrase_list(): void
    {
        $test_name = 'a new triple of the phrases without verb gets the verb not set';
        $phr_lst = new phrase_list($this->usr);
        $phr_lst->add_by_key($this->triple_without_verb()->phrase());
        $msg = $phr_lst->fill_missing_verbs();
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame([msg_id::TRIPLE_VERB_SET], $msg_ids, $test_name);

        $test_name = 'a triple of the phrases with a verb keeps its verb without a message';
        $phr_lst = new phrase_list($this->usr);
        $phr_lst->add(CfgSandboxFixture::triple($this->usr)->phrase());
        $msg = $phr_lst->fill_missing_verbs();
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame([], $msg_ids, $test_name);
    }

    public function test_fill_missing_verbs_triple_list(): void
    {
        $test_name = 'a new triple without verb gets the verb not set';
        $trp_lst = new triple_list($this->usr);
        $trp_lst->add_by_key($this->triple_without_verb());
        $msg = $trp_lst->fill_missing_verbs();
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame([msg_id::TRIPLE_VERB_SET], $msg_ids, $test_name);

        $test_name = 'a triple with a verb keeps its verb without a message';
        $trp_lst = new triple_list($this->usr);
        $trp_lst->add(CfgSandboxFixture::triple($this->usr));
        $msg = $trp_lst->fill_missing_verbs();
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame([], $msg_ids, $test_name);
    }

    /**
     * @return triple "Zurich (city)" without database id and without verb, as an import may create it
     */
    private function triple_without_verb(): triple
    {
        $trp = new triple($this->usr);
        $trp->set_name(triple_names::CITY_ZH);
        $trp->set_from(CfgSandboxFixture::word($this->usr, word_names::ZH_ID, word_names::ZH)->phrase());
        $trp->set_to(CfgSandboxFixture::word($this->usr, word_names::CITY_ID, word_names::CITY)->phrase());
        return $trp;
    }

}
