<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_related;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;

final class CfgSandboxRelatedTest extends TestCase
{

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

    public function test_views_array(): void
    {
        $test_name = 'a public related view is offered in the edit menu of the object';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $rel = new sandbox_related();
        $exp = [json_fields::VIEWS => [$this->view_word_json()]];
        $msk_lst = $this->view_list_word();
        $vars = $rel->views_array($msk_lst, $msg, $usr);
        $this->assertSame($exp, $vars, $test_name);

        $test_name = 'without related views the edit menu entry is missing';
        $vars = $rel->views_array(null, $msg, $usr);
        $this->assertSame([], $vars, $test_name);

        $test_name = 'the private view of another user is not offered';
        $msk_lst = $this->view_list_private();
        $vars = $rel->views_array($msk_lst, $msg, CfgSandboxFixture::user_ip_only());
        $this->assertSame([], $vars, $test_name);
    }

    public function test_views_assigned_array(): void
    {
        $test_name = 'a view assigned by the import is offered first in the edit menu';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $rel = new sandbox_related();
        $exp = [json_fields::VIEWS_ASSIGNED => [$this->view_word_json()]];
        $msk_lst = $this->view_list_word();
        $vars = $rel->views_assigned_array($msk_lst, $msg, $usr);
        $this->assertSame($exp, $vars, $test_name);

        $test_name = 'without assigned views the edit menu entry is missing';
        $vars = $rel->views_assigned_array(new view_list($usr), $msg, $usr);
        $this->assertSame([], $vars, $test_name);
    }

    public function test_changes_array(): void
    {
        $test_name = 'the change of the object is shown in the changes tab';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $rel = new sandbox_related();
        $typ_lst = new api_type_list([api_types::TEST_MODE]);
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $wrd->changes_related = $this->change_list_word_added($usr, $msg);
        $vars = $rel->changes_array($wrd, $typ_lst, $msg, $usr);
        $chg_cnt = count($vars[json_fields::CHANGES] ?? []);
        $this->assertSame(1, $chg_cnt, $test_name);

        $test_name = 'without changes the changes tab entry is missing and in test mode nothing is loaded';
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $vars = $rel->changes_array($wrd, $typ_lst, $msg, $usr);
        $this->assertSame([], $vars, $test_name);
    }

    /**
     * @return array the expected api json of the word view as an entry of the edit menu
     */
    private function view_word_json(): array
    {
        return [json_fields::ID => views::WORD_ID, json_fields::NAME => views::WORD_NAME];
    }

    /**
     * @return view_list the list with only the public word view
     */
    private function view_list_word(): view_list
    {
        $usr = CfgSandboxFixture::user();
        $msk_lst = new view_list($usr);
        $msk_lst->add(CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME));
        return $msk_lst;
    }

    /**
     * @return view_list the list with only the word view, which the system test user has made private
     */
    private function view_list_private(): view_list
    {
        $usr = CfgSandboxFixture::user();
        $msk = CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME);
        $msk->set_share(share_types::PRIVATE);
        $msk->set_owner_id($usr->id());
        $msk_lst = new view_list($usr);
        $msk_lst->add($msk);
        return $msk_lst;
    }

    /**
     * @param user $usr the user who has added the word
     * @param user_message $msg to collect the problems of setting the change log entry
     * @return change_log_list the list with the change log entry of adding the word mathematics
     */
    private function change_list_word_added(user $usr, user_message $msg): change_log_list
    {
        $chg = new change($usr);
        $chg->set_action(change_actions::ADD, $msg);
        $chg->set_table(change_tables::WORD, $msg);
        $chg->set_field(change_fields::FLD_WORD_NAME, $msg);
        $chg->new_value = words::MATH;
        $chg->row_id = words::MATH_ID;
        $chg_lst = new change_log_list();
        $chg_lst->add($chg);
        return $chg_lst;
    }

}
