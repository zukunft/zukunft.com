<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;

final class CfgExportTypeListTest extends TestCase
{

    public function test_ignore_from(): void
    {
        $test_name = 'the export ignores the from phrase if the list has the type';
        $exp_typ_lst = new export_type_list([export_type::IGNORE_FROM]);
        $ignore = $exp_typ_lst->ignore_from();
        $this->assertTrue($ignore, $test_name);

        $test_name = 'without the type the from phrase is not ignored';
        $exp_typ_lst = new export_type_list([export_type::EXCL_TRANSLATIONS]);
        $ignore = $exp_typ_lst->ignore_from();
        $this->assertFalse($ignore, $test_name);
    }

    public function test_excl_translations(): void
    {
        $test_name = 'the export excludes the translations if the list has the type';
        $exp_typ_lst = new export_type_list([export_type::EXCL_TRANSLATIONS]);
        $exclude = $exp_typ_lst->excl_translations();
        $this->assertTrue($exclude, $test_name);

        $test_name = 'without the type the translations are exported';
        $exp_typ_lst = new export_type_list([export_type::IGNORE_FROM]);
        $exclude = $exp_typ_lst->excl_translations();
        $this->assertFalse($exclude, $test_name);
    }

    public function test_remove(): void
    {
        $test_name = 'a type of the list is removed';
        $exp_typ_lst = new export_type_list([export_type::IGNORE_FROM]);
        $removed = $exp_typ_lst->remove(export_type::IGNORE_FROM);
        $types = $exp_typ_lst->lst;
        $this->assertTrue($removed, $test_name);
        $this->assertSame([], $types, $test_name);

        $test_name = 'a type that is not in the list is not removed';
        $exp_typ_lst = new export_type_list([export_type::IGNORE_FROM]);
        $removed = $exp_typ_lst->remove(export_type::EXCL_TRANSLATIONS);
        $types = $exp_typ_lst->lst;
        $this->assertFalse($removed, $test_name);
        $this->assertSame([export_type::IGNORE_FROM], $types, $test_name);
    }

}
