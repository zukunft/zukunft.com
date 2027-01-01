<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\web\html\html_names;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\word;

final class WebViewListTest extends TestCase
{
    // the ids of view_types.csv, for which view_types has only the code id
    private const int TYPE_ENTRY_ID = 2;
    private const int TYPE_WORD_ID = 11;
    private const int TYPE_SOURCE_ID = 14;
    // the name of the word view as tooltip text and as the preselected option of the view selector
    private const string SPAN_WORD = '<' . html_names::SPAN . '>' . views::WORD_NAME;
    private const string SELECTED_WORD = ' selected >' . views::WORD_NAME;
    // the names of the start and the word view in the order of their names
    private const string NAMES_START_WORD = views::START_NAME . ', ' . views::WORD_NAME;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // the selector labels its field in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_default_code_id(): void
    {
        $test_name = 'a word is shown with the word view';
        $msk_lst = new view_list();
        $wrd = new word();
        $code_id = $msk_lst->default_code_id($wrd);
        $this->assertSame(views::WORD, $code_id, $test_name);

        $test_name = 'a source is shown with the source view';
        $src = new source();
        $code_id = $msk_lst->default_code_id($src);
        $this->assertSame(views::SOURCE, $code_id, $test_name);

        $test_name = 'an object without own default view is shown with the start view';
        $msk = new view();
        $code_id = $msk_lst->default_code_id($msk);
        $this->assertSame(views::START_CODE, $code_id, $test_name);
    }

    public function test_ex_system(): void
    {
        $test_name = 'the system views are excluded';
        $msg = new user_message();
        $this->set_view_types();
        $msk_lst = $this->view_list();
        $sel_lst = $msk_lst->ex_system($msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([views::WORD_ID, views::SOURCE_ID, views::CALCULATOR_ID], $ids, $test_name);

        $test_name = 'a list of system views only is empty without them';
        $sys_msk_lst = $this->view_list_of($this->view(views::START_ID, views::START_NAME, self::TYPE_ENTRY_ID));
        $sel_lst = $sys_msk_lst->ex_system($msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_ex_non_phrase(): void
    {
        $test_name = 'the views of other objects than phrases are excluded';
        $msg = new user_message();
        $this->set_view_types();
        $msk_lst = $this->view_list();
        $sel_lst = $msk_lst->ex_non_phrase($msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([views::START_ID, views::WORD_ID, views::CALCULATOR_ID], $ids, $test_name);

        $test_name = 'a list of source views only is empty without them';
        $src_msk_lst = $this->view_list_of($this->view(views::SOURCE_ID, views::SOURCE_NAME, self::TYPE_SOURCE_ID));
        $sel_lst = $src_msk_lst->ex_non_phrase($msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_only_type(): void
    {
        $test_name = 'only the views of the type are selected';
        $msg = new user_message();
        $this->set_view_types();
        $msk_lst = $this->view_list();
        $sel_lst = $msk_lst->only_type(view_types::WORD, $msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([views::WORD_ID], $ids, $test_name);

        $test_name = 'no view is selected for a type without view';
        $sel_lst = $msk_lst->only_type(view_types::EXPORT, $msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'each view of the list is shown by its name';
        $msk_lst = $this->view_list();
        $tip_txt = $msk_lst->name_tip();
        $this->assertStringContainsString(self::SPAN_WORD, $tip_txt, $test_name);

        $test_name = 'an empty view list shows no name';
        $msk_lst = new view_list();
        $tip_txt = $msk_lst->name_tip();
        $this->assertSame('', $tip_txt, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the views of the list are linked in the order of their names';
        $msk_lst = $this->view_list_of(
            $this->view(views::WORD_ID, views::WORD_NAME, self::TYPE_WORD_ID),
            $this->view(views::START_ID, views::START_NAME, self::TYPE_ENTRY_ID),
        );
        $lnk_html = $msk_lst->name_link();
        $lnk_txt = strip_tags($lnk_html);
        $this->assertSame(self::NAMES_START_WORD, $lnk_txt, $test_name);

        $test_name = 'an empty view list links no name';
        $msk_lst = new view_list();
        $lnk_html = $msk_lst->name_link();
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_selector(): void
    {
        $test_name = 'the selected view of the list is preselected';
        $msk_lst = $this->view_list();
        $sel_html = $msk_lst->selector(views::COMPONENT_EDIT, views::WORD_ID);
        $this->assertStringContainsString(self::SELECTED_WORD, $sel_html, $test_name);

        $test_name = 'an empty view list offers no view';
        $msk_lst = new view_list();
        $sel_html = $msk_lst->selector(views::COMPONENT_EDIT, views::WORD_ID);
        $this->assertStringNotContainsString(views::WORD_NAME, $sel_html, $test_name);
    }

    /**
     * @return view_list the start view of the entry type, the word view, the source view and the calculator
     *                   of the default type
     */
    private function view_list(): view_list
    {
        return $this->view_list_of(
            $this->view(views::START_ID, views::START_NAME, self::TYPE_ENTRY_ID),
            $this->view(views::WORD_ID, views::WORD_NAME, self::TYPE_WORD_ID),
            $this->view(views::SOURCE_ID, views::SOURCE_NAME, self::TYPE_SOURCE_ID),
            $this->view(views::CALCULATOR_ID, views::CALCULATOR_NAME, view_types::DEFAULT_ID),
        );
    }

    /**
     * @param view ...$views the views of the list
     * @return view_list a list of the given views
     */
    private function view_list_of(view ...$views): view_list
    {
        $msg = new user_message();
        $msk_lst = new view_list();
        foreach ($views as $msk) {
            $msk_lst->add($msk, $msg);
        }
        return $msk_lst;
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @param int $type_id the id of the view type
     * @return view the view with the id, the name and the type
     */
    private function view(int $id, string $name, int $type_id): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        $msk->set_type_id($type_id);
        return $msk;
    }

    /**
     * the view types of the frontend cache, because a view names its type only by the id
     */
    private function set_view_types(): void
    {
        global $ui_sys;
        $msg = new user_message();
        $typ_lst = new type_list();
        // the code id as the name of the types without a name const, because only the code id is checked
        $typ_lst->set_from_json_array([
            [
                json_fields::ID => view_types::DEFAULT_ID,
                json_fields::CODE_ID => view_types::DEFAULT,
                json_fields::NAME => view_types::DEFAULT_NAME,
            ],
            [
                json_fields::ID => self::TYPE_ENTRY_ID,
                json_fields::CODE_ID => view_types::ENTRY,
                json_fields::NAME => view_types::ENTRY,
            ],
            [
                json_fields::ID => self::TYPE_WORD_ID,
                json_fields::CODE_ID => view_types::WORD,
                json_fields::NAME => view_types::WORD,
            ],
            [
                json_fields::ID => self::TYPE_SOURCE_ID,
                json_fields::CODE_ID => view_types::SOURCE,
                json_fields::NAME => view_types::SOURCE,
            ],
        ], $msg);
        $ui_sys = (object)['typ_lst_cache' => (object)['msk_typ' => $typ_lst]];
    }
}
