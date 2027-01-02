<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_relation;

/**
 * the functions of the frontend link base class, called on a view relation, which does not overwrite them
 */
final class WebSandboxLinkTest extends TestCase
{
    // the child view extends the parent view, in the words of the translator of this test, which shows the message id
    private const string SOURCE_EXTENDS_WORD = views::SOURCE_NAME . ' ' . msg_id::LINK_EXTENDS->value . ' '
        . views::WORD_NAME;

    private mixed $previousMtr = null;
    private mixed $previousUiSys = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $mtr, $ui_sys, $sys;
        $this->previousMtr = $mtr ?? null;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $ui_sys = null;
        $sys = null;
        // a translator that shows the message id, so that no text depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $mtr, $ui_sys, $sys;
        $mtr = $this->previousMtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
    }

    public function test_display(): void
    {
        $test_name = 'a link is described by the to object that extends the from object';
        $mrl = $this->source_of_word();
        $mrl_txt = $mrl->display();
        $this->assertSame(self::SOURCE_EXTENDS_WORD, $mrl_txt, $test_name);

        $test_name = 'a link without linked objects names no object';
        $mrl = new view_relation();
        $mrl_txt = $mrl->display();
        $this->assertStringNotContainsString(views::WORD_NAME, $mrl_txt, $test_name);
    }

    public function test_link_preview(): void
    {
        $test_name = 'a new link without own wording has no preview line';
        $msg = new user_message();
        $mrl = new view_relation();
        $preview = $mrl->link_preview($msg);
        $this->assertSame('', $preview, $test_name);

        $test_name = 'a link with both objects but without own wording shows no generic preview line';
        $mrl = $this->source_of_word();
        $preview = $mrl->link_preview($msg);
        $this->assertSame('', $preview, $test_name);
    }

    public function test_name_linked(): void
    {
        // only without linked objects, because a plain link cannot set them and each child overwrites the function
        $test_name = 'a plain link without linked objects links nothing';
        $sbx_lnk = new sandbox_link();
        $lnk_html = $sbx_lnk->name_linked();
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the type of the url is the link type';
        $msg = new user_message();
        $sbx_lnk = new sandbox_link();
        $sbx_lnk->url_mapper([
            url_var::ACTION => url_var::CRUD_CREATE,
            url_var::TYPE => formula_link_types::TIME_PERIOD_ID,
        ], $msg);
        $vars = $sbx_lnk->api_array([], $msg);
        $lnk_typ_id = $vars[json_fields::PREDICATE_ID];
        $this->assertSame(formula_link_types::TIME_PERIOD_ID, $lnk_typ_id, $test_name);

        $test_name = 'a change url without id is reported and sets no link type';
        $sbx_lnk = new sandbox_link();
        $sbx_lnk->url_mapper([
            url_var::ACTION => url_var::CRUD_UPDATE,
            url_var::TYPE => formula_link_types::TIME_PERIOD_ID,
        ], $msg);
        $vars = $sbx_lnk->api_array([], $msg);
        $lnk_typ_id = $vars[json_fields::PREDICATE_ID];
        $is_ok = $msg->is_ok();
        $this->assertNull($lnk_typ_id, $test_name);
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();
    }

    /**
     * @return view_relation the source view as the child of the word view
     */
    private function source_of_word(): view_relation
    {
        $mrl = new view_relation();
        $mrl->set_parent_view($this->view_of(views::WORD_ID, views::WORD_NAME));
        $mrl->set_child_view($this->view_of(views::SOURCE_ID, views::SOURCE_NAME));
        return $mrl;
    }

    /**
     * @param int $id the database id of the view
     * @param string $name the name of the view
     * @return view the view with its id and name, as the api sends it
     */
    private function view_of(int $id, string $name): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        return $msk;
    }
}
