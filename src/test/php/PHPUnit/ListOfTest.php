<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOf;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOfIdObjects;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;

final class ListOfTest extends TestCase
{
    private function makeItem(int $id, string $label = ''): IdObject
    {
        return new class ($id, $label) extends IdObject {
            public function __construct(int $id, public string $label)
            {
                parent::__construct();
                $this->id = $id;
            }

            public function dsp_id(): string
            {
                return 'item #' . $this->id;
            }
        };
    }

    public function test_list_of_basics_and_missing_key(): void
    {
        $lst = new ListOf();
        $this->assertTrue($lst->is_empty());
        $this->assertSame(0, $lst->count());
        $this->assertSame(0, $lst->changes());

        $a = $this->makeItem(1, 'a');
        $lst->set_lst([$a]);
        $this->assertFalse($lst->is_empty());
        $this->assertSame(1, $lst->count());
        $this->assertSame(1, $lst->changes());

        $msg = new Message();
        $this->assertSame($a, $lst->get_by_key(0, $msg));
        $this->assertTrue($msg->is_ok());

        $this->assertNull($lst->get_by_key(99, $msg));
        $this->assertFalse($msg->is_ok());

        $lst->reset();
        $this->assertTrue($lst->is_empty());
        $this->assertSame(2, $lst->changes());
    }

    public function test_list_of_add_obj_duplicate_handling(): void
    {
        $lst = new ListOf();
        $a = $this->makeItem(1, 'a');
        $msg = new Message();

        $this->assertTrue($lst->add_obj($a, false, $msg));
        $this->assertFalse($lst->add_obj($a, false, $msg));
        $this->assertFalse($msg->is_ok());
        $this->assertSame(1, $lst->count());

        $allowMsg = new Message();
        $this->assertTrue($lst->add_obj($a, true, $allowMsg));
        $this->assertTrue($allowMsg->is_ok());
        $this->assertSame(2, $lst->count());
    }

    public function test_list_of_id_objects_crud(): void
    {
        $lst = new ListOfIdObjects();
        $one = $this->makeItem(10, 'one');
        $two = $this->makeItem(20, 'two');
        $dupOne = $this->makeItem(10, 'one-updated');

        $msg = new Message();
        $this->assertTrue($lst->add_obj($one, false, $msg));
        $this->assertTrue($lst->add_obj($two, false, $msg));
        $this->assertFalse($lst->add_obj($dupOne, false, $msg));
        $this->assertFalse($msg->is_ok());

        $this->assertTrue($lst->has_id('10'));
        $this->assertFalse($lst->has_id('99'));
        $this->assertSame([10, 20], $lst->ids());
        $this->assertSame($one, $lst->get_first_object());
        $this->assertSame($two, $lst->get_second_object());

        $this->assertTrue($lst->update_object($dupOne));
        $this->assertSame('one-updated', $lst->get(10)->label);

        $this->assertTrue($lst->unset_by_id(10));
        $this->assertFalse($lst->has_id('10'));
        $this->assertSame([20], $lst->ids());
    }
}
