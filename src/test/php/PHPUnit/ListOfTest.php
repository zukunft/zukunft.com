<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOf;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOfIdObjects;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class ListOfTest extends TestCase
{
    // a key that the list does not have
    private const int KEY_MISSING = 99;
    // the number of changes after a set and a reset of the list
    private const int CHANGES_SET_AND_RESET = 2;
    // the number of entries after an object and its duplicate have been added
    private const int CNT_WITH_DUPLICATE = 2;

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    private function makeItem(int $id, string $label = ''): IdObject
    {
        return new class ($id, $label) extends IdObject {
            // the text before the id that names the item e.g. in a message
            private const string DSP_ID_PREFIX = 'item #';

            public function __construct(int $id, public string $label)
            {
                parent::__construct();
                $this->id = $id;
            }

            public function dsp_id(): string
            {
                return self::DSP_ID_PREFIX . $this->id;
            }
        };
    }

    public function test_list_of_basics_and_missing_key(): void
    {
        $test_name = 'a new list is empty without changes';
        $lst = new ListOf();
        $this->assertTrue($lst->is_empty(), $test_name);
        $this->assertSame(0, $lst->count(), $test_name);
        $this->assertSame(0, $lst->changes(), $test_name);

        $test_name = 'a set list has one entry and one change';
        $a = $this->makeItem(word_names::PI_ID, word_names::PI);
        $lst->set_lst([$a]);
        $this->assertFalse($lst->is_empty(), $test_name);
        $this->assertSame(1, $lst->count(), $test_name);
        $this->assertSame(1, $lst->changes(), $test_name);

        $test_name = 'an entry is found by its key';
        $msg = new Message();
        $this->assertSame($a, $lst->get_by_key(0, $msg), $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a missing key returns null and sets the message not ok';
        $this->assertNull($lst->get_by_key(self::KEY_MISSING, $msg), $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = 'a reset list is empty and counts the change';
        $lst->reset();
        $this->assertTrue($lst->is_empty(), $test_name);
        $this->assertSame(self::CHANGES_SET_AND_RESET, $lst->changes(), $test_name);
    }

    public function test_list_of_add_obj_duplicate_handling(): void
    {
        $test_name = 'a new object is added';
        $lst = new ListOf();
        $a = $this->makeItem(word_names::PI_ID, word_names::PI);
        $msg = new Message();
        $this->assertTrue($lst->add_obj($a, false, $msg), $test_name);

        $test_name = 'a duplicate is refused if not allowed';
        $this->assertFalse($lst->add_obj($a, false, $msg), $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
        $this->assertSame(1, $lst->count(), $test_name);

        $test_name = 'a duplicate is added if allowed';
        $allowMsg = new Message();
        $this->assertTrue($lst->add_obj($a, true, $allowMsg), $test_name);
        $this->assertTrue($allowMsg->is_ok(), $test_name);
        $this->assertSame(self::CNT_WITH_DUPLICATE, $lst->count(), $test_name);
    }

    public function test_list_of_id_objects_crud(): void
    {
        $test_name = 'objects with a new id are added to the id list';
        $lst = new ListOfIdObjects();
        $one = $this->makeItem(word_names::PI_ID, word_names::PI);
        $two = $this->makeItem(word_names::ZH_ID, word_names::ZH);
        $dupOne = $this->makeItem(word_names::PI_ID, word_names::PI_SYMBOL);
        $msg = new Message();
        $this->assertTrue($lst->add_obj($one, false, $msg), $test_name);
        $this->assertTrue($lst->add_obj($two, false, $msg), $test_name);

        $test_name = 'an object with an existing id is refused';
        $this->assertFalse($lst->add_obj($dupOne, false, $msg), $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = 'an added id is found';
        $this->assertTrue($lst->has_id((string)word_names::PI_ID), $test_name);

        $test_name = 'a not added id is not found';
        $this->assertFalse($lst->has_id((string)word_names::BE_ID), $test_name);

        $test_name = 'the ids and the first and second object are in the added order';
        $this->assertSame([word_names::PI_ID, word_names::ZH_ID], $lst->ids(), $test_name);
        $this->assertSame($one, $lst->get_first_object(), $test_name);
        $this->assertSame($two, $lst->get_second_object(), $test_name);

        $test_name = 'an object with an existing id is updated';
        $this->assertTrue($lst->update_object($dupOne), $test_name);
        $this->assertSame(word_names::PI_SYMBOL, $lst->get(word_names::PI_ID)->label, $test_name);

        $test_name = 'an object is removed by its id';
        $this->assertTrue($lst->unset_by_id(word_names::PI_ID), $test_name);
        $this->assertFalse($lst->has_id((string)word_names::PI_ID), $test_name);
        $this->assertSame([word_names::ZH_ID], $lst->ids(), $test_name);
    }

    public function test_list_of_set_lst_replaces_the_entries(): void
    {
        $test_name = 'a set list replaces the previous entries';
        $lst = new ListOf();
        $one = $this->makeItem(word_names::PI_ID, word_names::PI);
        $two = $this->makeItem(word_names::ZH_ID, word_names::ZH);
        $lst->set_lst([$one]);
        $lst->set_lst([$two]);
        $this->assertSame([$two], $lst->lst(), $test_name);

        $test_name = 'a list set to an empty array has no entries';
        $lst->set_lst([]);
        $this->assertSame([], $lst->lst(), $test_name);
        $this->assertTrue($lst->is_empty(), $test_name);
    }

    public function test_list_of_id_objects_set_lst_and_clone_reset(): void
    {
        $test_name = 'the id of an object in a set id list is found';
        $lst = new ListOfIdObjects();
        $one = $this->makeItem(word_names::PI_ID, word_names::PI);
        $two = $this->makeItem(word_names::ZH_ID, word_names::ZH);
        $msg = new Message();
        $lst->add_obj($one, false, $msg);
        $lst->set_lst([$two]);
        $this->assertTrue($lst->has_id((string)word_names::ZH_ID), $test_name);

        $test_name = 'the id of an object replaced by a set list is not found';
        $lst->set_lst([$one]);
        $this->assertFalse($lst->has_id((string)word_names::ZH_ID), $test_name);

        $test_name = 'an object with an id of the original list can be added to the reset clone';
        $cpy_lst = $lst->clone_reset();
        $this->assertTrue($cpy_lst->add_obj($one, false, $msg), $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a reset clone has no entries and the original keeps its entries';
        $cpy_lst = $lst->clone_reset();
        $this->assertSame([], $cpy_lst->ids(), $test_name);
        $this->assertSame([word_names::PI_ID], $lst->ids(), $test_name);
    }

    public function test_list_of_id_objects_diff(): void
    {
        $test_name = 'the diff has the objects that are only in this list';
        global $sys;
        // the miss in the other list is logged, which needs the db consts of env.php, so a busy log writer drops it
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $one = $this->makeItem(word_names::PI_ID, word_names::PI);
        $two = $this->makeItem(word_names::ZH_ID, word_names::ZH);
        $lst = new ListOfIdObjects([$one, $two]);
        $dif_lst = $lst->diff(new ListOfIdObjects([$two]));
        $this->assertSame([word_names::PI_ID], $dif_lst->ids(), $test_name);

        $test_name = 'the diff with the same list is empty';
        $dif_lst = $lst->diff($lst);
        $this->assertSame([], $dif_lst->ids(), $test_name);
    }

    public function test_list_of_id_objects_second_object_and_update_negative(): void
    {
        $test_name = 'a list with one object has no second object';
        $one = $this->makeItem(word_names::PI_ID, word_names::PI);
        $lst = new ListOfIdObjects([$one]);
        $this->assertNull($lst->get_second_object(), $test_name);

        $test_name = 'the object replaced by an update is no longer in the list';
        $two = $this->makeItem(word_names::ZH_ID, word_names::ZH);
        $upd = $this->makeItem(word_names::PI_ID, word_names::PI_SYMBOL);
        $lst = new ListOfIdObjects([$one, $two]);
        $lst->update_object($upd);
        $has_old = in_array($one, $lst->lst(), true);
        $this->assertFalse($has_old, $test_name);
        $this->assertSame([word_names::ZH_ID, word_names::PI_ID], $lst->ids(), $test_name);
    }

    public function test_list_of_id_objects_add_by_key_and_link_not_overwritten(): void
    {
        $test_name = 'the base id list reports that add by key is not overwritten';
        $lst = new ListOfIdObjects();
        $obj = new TextIdObject();
        // the missing overwrite is the expected error of this test and no error of the run
        $msg = new Message();
        $msg->log_test_only = true;
        $lst->add_by_key($obj, false, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::MISSING_FUNCTION_OVERWRITE, $err_id, $test_name);

        $test_name = 'the base id list adds no object by its key';
        $this->assertFalse($lst->add_by_key($obj, false, $msg), $test_name);
        $this->assertTrue($lst->is_empty(), $test_name);

        $test_name = 'the base id list reports that add by link is not overwritten';
        $msg->reset();
        $lst->add_by_link(new db_object_seq_id(), $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::MISSING_FUNCTION_OVERWRITE, $err_id, $test_name);

        $test_name = 'the base id list adds no object by its link';
        $this->assertFalse($lst->add_by_link(new db_object_seq_id(), $msg), $test_name);
        $this->assertTrue($lst->is_empty(), $test_name);
    }
}
