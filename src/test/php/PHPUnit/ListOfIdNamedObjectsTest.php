<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOfIdNamedCodeObjects;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOfIdNamedObjects;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;

final class ListOfIdNamedObjectsTest extends TestCase
{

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

    /**
     * @return IdObject an entry with an id, a code id and a name like a language of the type list
     */
    private function named_item(int $id, string $code_id, string $name): IdObject
    {
        return new class ($id, $code_id, $name) extends IdObject {
            public function __construct(int $id, public string $code_id, public string $name)
            {
                parent::__construct();
                $this->id = $id;
            }

            public function name(): string
            {
                return $this->name;
            }
        };
    }

    public function test_named_list_id_by_name(): void
    {
        $test_name = 'the id of a named entry is found by its name';
        $eng = $this->named_item(languages::DEFAULT_ID, languages::DEFAULT, languages::DEFAULT_NAME);
        $ger = $this->named_item(languages::TRANSLATE_ID, languages::TRANSLATE, languages::TRANSLATE_NAME);
        $lst = new ListOfIdNamedObjects([$eng, $ger]);
        $this->assertSame(languages::TRANSLATE_ID, $lst->id_by_name(languages::TRANSLATE_NAME), $test_name);

        $test_name = 'a name that is not in the list has the id zero';
        global $sys;
        // the miss is logged, which needs the db consts of env.php, so a busy log writer drops it
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $this->assertSame(0, $lst->id_by_name(languages::NICE_NAME), $test_name);
    }

    public function test_named_list_set_lst(): void
    {
        $test_name = 'the name of an entry in a set named list is found';
        $eng = $this->named_item(languages::DEFAULT_ID, languages::DEFAULT, languages::DEFAULT_NAME);
        $ger = $this->named_item(languages::TRANSLATE_ID, languages::TRANSLATE, languages::TRANSLATE_NAME);
        $lst = new ListOfIdNamedObjects();
        $lst->set_lst([$eng, $ger]);
        $this->assertTrue($lst->has_name(languages::TRANSLATE_NAME), $test_name);

        $test_name = 'the name of an entry replaced by a set named list is not found';
        $lst->set_lst([$eng]);
        $this->assertFalse($lst->has_name(languages::TRANSLATE_NAME), $test_name);
    }

    public function test_named_list_clone_reset(): void
    {
        $test_name = 'an entry with a name of the original named list can be added to the reset clone';
        $eng = $this->named_item(languages::DEFAULT_ID, languages::DEFAULT, languages::DEFAULT_NAME);
        $ger = $this->named_item(languages::TRANSLATE_ID, languages::TRANSLATE, languages::TRANSLATE_NAME);
        $lst = new ListOfIdNamedObjects([$eng, $ger]);
        $msg = new Message();
        $cpy_lst = $lst->clone_reset();
        $this->assertTrue($cpy_lst->add_obj_by_name($eng, $msg), $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a reset clone of a named list has no names and the original keeps its names';
        $cpy_lst = $lst->clone_reset();
        $this->assertSame([], $cpy_lst->names(), $test_name);
        $this->assertSame([languages::DEFAULT_NAME, languages::TRANSLATE_NAME], $lst->names(), $test_name);
    }

    public function test_code_id_list_set_lst(): void
    {
        $test_name = 'the code id of an entry in a set code id list is found';
        $eng = $this->named_item(languages::DEFAULT_ID, languages::DEFAULT, languages::DEFAULT_NAME);
        $ger = $this->named_item(languages::TRANSLATE_ID, languages::TRANSLATE, languages::TRANSLATE_NAME);
        $lst = new ListOfIdNamedCodeObjects();
        $lst->set_lst([$eng, $ger]);
        $this->assertTrue($lst->has_code_id(languages::TRANSLATE), $test_name);

        $test_name = 'the code id of an entry replaced by a set code id list is not found';
        $lst->set_lst([$eng]);
        $this->assertFalse($lst->has_code_id(languages::TRANSLATE), $test_name);
    }

    public function test_code_id_list_clone_reset(): void
    {
        $test_name = 'an entry with a code id of the original code id list can be added to the reset clone';
        $eng = $this->named_item(languages::DEFAULT_ID, languages::DEFAULT, languages::DEFAULT_NAME);
        $ger = $this->named_item(languages::TRANSLATE_ID, languages::TRANSLATE, languages::TRANSLATE_NAME);
        $lst = new ListOfIdNamedCodeObjects([$eng, $ger]);
        $msg = new Message();
        $cpy_lst = $lst->clone_reset();
        $this->assertTrue($cpy_lst->add_obj_by_code_id($eng, $msg), $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a reset clone of a code id list has no code ids and the original keeps its code ids';
        $cpy_lst = $lst->clone_reset();
        $this->assertSame([], $cpy_lst->code_ids(), $test_name);
        $this->assertSame([languages::DEFAULT, languages::TRANSLATE], $lst->code_ids(), $test_name);
    }

}
