<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;

final class ViewsTest extends TestCase
{

    // the system object of the request, which a test replaces by a stub with a busy log writer
    private mixed $sys_before = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_before = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_before;
    }

    public function test_code_id_to_id(): void
    {
        $test_name = 'the code id of a test view has the id of the view';
        $msk_id = new views()->code_id_to_id(views::WORD_EDIT);
        $this->assertSame(views::WORD_EDIT_ID, $msk_id, $test_name);

        // a busy log writer only counts the warning, so that the warning needs no database (see log_msg)
        $test_name = 'an empty code id has no id and is reported';
        global $sys;
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $msk_id = new views()->code_id_to_id('');
        $this->assertSame(0, $msk_id, $test_name);
        $this->assertSame(1, $sys->log_dropped, $test_name);
    }

}
