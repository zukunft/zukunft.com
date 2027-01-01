<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;

final class CfgVerbListTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        $sys = CfgListFixture::type_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_add_by_name(): void
    {
        $test_name = 'a verb with a new name is added';
        $msg = new user_message();
        $vrb = new verb(0, verbs::IS_NAME, verbs::IS);
        $vrb_lst = new verb_list();
        $added = $vrb_lst->add_by_name($vrb, $msg);
        $this->assertTrue($added, $test_name);

        $test_name = 'a verb with a name of the list is reported as double';
        $added = $vrb_lst->add_by_name($vrb, $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($added, $test_name);
        $this->assertSame([msg_id::LIST_DOUBLE_ENTRY], $msg_ids, $test_name);
    }

    public function test_add_verb(): void
    {
        $test_name = 'a verb with an id is added';
        $vrb = new verb(verbs::PART_ID, verbs::PART_NAME, verbs::PART);
        $vrb_lst = new verb_list();
        $vrb_lst->add_verb($vrb);
        $vrb_names = $vrb_lst->names();
        $this->assertSame([verbs::PART_NAME], $vrb_names, $test_name);

        $test_name = 'a verb without id is not added but logged';
        global $sys;
        $new_vrb = new verb(0, verbs::IS_NAME, verbs::IS);
        $lst_empty = new verb_list();
        $lst_empty->add_verb($new_vrb);
        $vrb_names = $lst_empty->names();
        $dropped = $sys->log_dropped;
        $this->assertSame([], $vrb_names, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_get_verb_by_id(): void
    {
        $test_name = 'a verb of the list is found by its id';
        $vrb_lst = new verb_list();
        $vrb_lst->load_dummy();
        $vrb = $vrb_lst->get_verb_by_id(verbs::IS_ID);
        $vrb_name = $vrb->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'the id zero finds no verb';
        $vrb = $vrb_lst->get_verb_by_id(0);
        $this->assertNull($vrb, $test_name);

        $test_name = 'an id that is not in the list finds no verb';
        $vrb_is = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $lst_one = new verb_list();
        $lst_one->add_verb($vrb_is);
        $vrb = $lst_one->get_verb_by_id(verbs::PART_ID);
        $this->assertNull($vrb, $test_name);
    }

    public function test_term_lst_of_names(): void
    {
        $test_name = 'each verb is a term of the list by its name';
        $usr = new user();
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $vrb_lst = new verb_list();
        $vrb_lst->add_verb($vrb);
        $trm_lst = $vrb_lst->term_lst_of_names($usr);
        $trm_names = $trm_lst->names();
        $this->assertSame([verbs::IS_NAME], $trm_names, $test_name);

        $test_name = 'a verb without name is not a term of the list';
        $vrb_empty = new verb(verbs::PART_ID);
        $lst_one = new verb_list();
        $lst_one->add_verb($vrb_empty);
        $trm_lst = $lst_one->term_lst_of_names($usr);
        $trm_names = $trm_lst->names();
        $this->assertSame([], $trm_names, $test_name);
    }

    public function test_translator(): void
    {
        $test_name = 'the translator of a language id has the texts of the language';
        $vrb_lst = new verb_list();
        $mtr_de = $vrb_lst->translator(languages::TRANSLATE_ID);
        $mtr = new Translator(languages::TRANSLATE);
        $txt_lan = $mtr->txt(msg_id::RELOAD);
        $txt = $mtr_de->txt(msg_id::RELOAD);
        $this->assertSame($txt_lan, $txt, $test_name);

        $test_name = 'the translator of a language is read only once';
        $mtr_again = $vrb_lst->translator(languages::TRANSLATE_ID);
        $this->assertSame($mtr_de, $mtr_again, $test_name);

        $test_name = 'an unknown language id has the texts of the default language';
        $mtr_ch = $vrb_lst->translator(0);
        $mtr = new Translator(languages::DEFAULT);
        $txt_lan = $mtr->txt(msg_id::RELOAD);
        $txt = $mtr_ch->txt(msg_id::RELOAD);
        $this->assertSame($txt_lan, $txt, $test_name);
    }

    public function test_get_verb(): void
    {
        $test_name = 'a verb of the list is found by its code id';
        $vrb_lst = new verb_list();
        $vrb_lst->load_dummy();
        $vrb = $vrb_lst->get_verb(verbs::IS);
        $vrb_name = $vrb->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'the code id of a phrase type finds no verb';
        $vrb = $vrb_lst->get_verb(phrase_types::TIME, false);
        $this->assertNull($vrb, $test_name);
    }

    public function test_selector_list(): void
    {
        $test_name = 'a verb is offered with its name and its reverse name';
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $vrb->reverse = verbs::IS_REVERSE;
        $vrb_lst = new verb_list();
        $vrb_lst->add_verb($vrb);
        $rows = $vrb_lst->selector_list();
        $rows_exp = [[verbs::IS_ID, verbs::IS_NAME, null], [-verbs::IS_ID, verbs::IS_REVERSE, null]];
        $this->assertSame($rows_exp, $rows, $test_name);

        $test_name = 'an empty verb list offers no verb';
        $lst_empty = new verb_list();
        $rows = $lst_empty->selector_list();
        $this->assertSame([], $rows, $test_name);
    }

    public function test_term_list(): void
    {
        $test_name = 'each verb is a term of the term list';
        $usr = new user();
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $vrb_lst = new verb_list();
        $vrb_lst->add_verb($vrb);
        $trm_lst = $vrb_lst->term_list($usr);
        $trm_names = $trm_lst->names();
        $this->assertSame([verbs::IS_NAME], $trm_names, $test_name);

        $test_name = 'an empty verb list is an empty term list';
        $lst_empty = new verb_list();
        $trm_lst = $lst_empty->term_list($usr);
        $trm_names = $trm_lst->names();
        $this->assertSame([], $trm_names, $test_name);
    }

    public function test_fill_from_api_rows(): void
    {
        $test_name = 'the verbs of the api rows are in the list';
        $msg = new user_message();
        $lst_all = new verb_list();
        $lst_all->load_dummy();
        $rows = $lst_all->api_json_array([], $msg);
        $vrb_lst = new verb_list();
        $filled = $vrb_lst->fill_from_api_rows($rows, $msg);
        $vrb_id = $vrb_lst->id(verbs::IS);
        $this->assertTrue($filled, $test_name);
        $this->assertSame(verbs::IS_ID, $vrb_id, $test_name);

        $test_name = 'without api rows the verb list is empty';
        $vrb_lst = new verb_list();
        $filled = $vrb_lst->fill_from_api_rows([], $msg);
        $is_empty = $vrb_lst->is_empty();
        $this->assertFalse($filled, $test_name);
        $this->assertTrue($is_empty, $test_name);
    }

}
