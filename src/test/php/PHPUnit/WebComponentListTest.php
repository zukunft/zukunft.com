<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component_exe;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebComponentListTest extends TestCase
{
    // the position of the two columns in the view
    private const int POS_FIRST = 1;
    private const int POS_SECOND = 2;
    // the names of the two columns in the order of their position
    private const string COLUMNS_BY_POSITION = components::COL_FIRST_NAME . ', ' . components::COL_SECOND_NAME;
    // the link to the page of the first column, which is named by its code id without the view cache
    private const string LINK_FIRST = url_var::MASK . url_var::EQ . views::COMPONENT . '&amp;'
        . url_var::ID . url_var::EQ . components::COL_FIRST_ID . '"';

    private mixed $ui_sys_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->ui_sys_keep = $ui_sys ?? null;
        $ui_sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->ui_sys_keep;
    }

    public function test_name_link(): void
    {
        $test_name = 'the names of the components link their page in the order of their position in the view';
        $cmp_lst = $this->columns();
        $lnk_html = $cmp_lst->name_link();
        $lnk_txt = strip_tags($lnk_html);
        $this->assertStringContainsString(self::LINK_FIRST, $lnk_html, $test_name);
        $this->assertSame(self::COLUMNS_BY_POSITION, $lnk_txt, $test_name);

        $test_name = 'a list without components links no name';
        $cmp_lst = new component_list();
        $lnk_html = $cmp_lst->name_link();
        $this->assertSame('', $lnk_html, $test_name);
    }

    /**
     * @return component_list the second and the first column in this order, which is not the order of their position
     */
    private function columns(): component_list
    {
        $msg = new user_message(); // not reported: a fixture, whose components the asserts of test_name_link read
        $cmp_lst = new component_list();
        $cmp_lst->add($this->column(components::COL_SECOND_ID, components::COL_SECOND_NAME, self::POS_SECOND), $msg);
        $cmp_lst->add($this->column(components::COL_FIRST_ID, components::COL_FIRST_NAME, self::POS_FIRST), $msg);
        return $cmp_lst;
    }

    /**
     * @param int $id the database id of the component
     * @param string $name the name of the component
     * @param int $pos the position of the component in the view
     * @return component_exe the component as the api sends it within a view
     */
    private function column(int $id, string $name, int $pos): component_exe
    {
        $cmp = new component_exe();
        $cmp->set_id($id);
        $cmp->set_name($name);
        $cmp->position = $pos;
        return $cmp;
    }
}
