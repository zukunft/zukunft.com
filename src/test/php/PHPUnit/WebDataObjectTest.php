<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\log\change_log;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\system\sys_log;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebDataObjectTest extends TestCase
{
    // the csv of a value table and of a second table on the same page
    private const string CSV_FIRST = 'year;mass';
    private const string CSV_SECOND = 'year;price';
    // the csv of the two tables of a page, which are separated by an empty line
    private const string CSV_BOTH = self::CSV_FIRST . "\n" . self::CSV_SECOND;
    // the id of a formula link of the cache, which the cache never checks against the database
    private const int FORMULA_LINK_ID = 1;

    public function test_add_table_csv(): void
    {
        $test_name = 'the csv of two tables is joined and the first table names the file';
        $dto = new data_object();
        $dto->add_table_csv(self::CSV_FIRST, word_names::KG);
        $dto->add_table_csv(self::CSV_SECOND, word_names::TONNE);
        $this->assertSame(self::CSV_BOTH, $dto->table_csv, $test_name);
        $this->assertSame(word_names::KG, $dto->table_csv_name, $test_name);

        $test_name = 'an empty csv adds neither a table nor a file name';
        $dto = new data_object();
        $dto->add_table_csv('', word_names::KG);
        $this->assertSame('', $dto->table_csv, $test_name);
        $this->assertSame('', $dto->table_csv_name, $test_name);
    }

    public function test_add_tier_names(): void
    {
        $test_name = 'the column names of two tables are kept once per tier selection';
        $dto = new data_object();
        $dto->add_tier_names([value_list::COLUMN_TIERS_ALL => [word_names::KG]]);
        $dto->add_tier_names([value_list::COLUMN_TIERS_ALL => [word_names::KG, word_names::TONNE]]);
        $exp_lst = [value_list::COLUMN_TIERS_ALL => [word_names::KG, word_names::TONNE]];
        $this->assertSame($exp_lst, $dto->tier_names, $test_name);

        $test_name = 'a table without column names adds no tier selection';
        $dto = new data_object();
        $dto->add_tier_names([]);
        $this->assertSame([], $dto->tier_names, $test_name);
    }

    public function test_add_id_to_views(): void
    {
        $test_name = 'a view known by its code id gets the id of the view';
        $msg = new user_message();
        $msk = new view();
        $msk->code_id = views::START_CODE;
        $msk_lst = new view_list();
        $msk_lst->add($msk, $msg);
        $dto = new data_object();
        $dto->set_view_list($msk_lst);
        $dto->add_id_to_views();
        $this->assertSame(views::START_ID, $msk->id, $test_name);

        $test_name = 'a view without a code id keeps the empty id';
        $msg = new user_message();
        $msk = new view();
        $msk_lst = new view_list();
        $msk_lst->add($msk, $msg);
        $dto = new data_object();
        $dto->set_view_list($msk_lst);
        $dto->add_id_to_views();
        $this->assertSame(0, $msk->id, $test_name);
    }

    public function test_add_components_to_views(): void
    {
        $test_name = 'a component known only by its name gets the id of the cached component';
        $msg = new user_message();
        $cmp_filled = new component();
        $cmp_filled->set_id(components::WORD_ID);
        $cmp_filled->set_name(components::WORD_NAME);
        $cmp_lst = new component_list();
        $cmp_lst->add($cmp_filled, $msg);
        $cmp = new component();
        $cmp->set_name(components::WORD_NAME);
        $msk = $this->view_with_component($cmp, $msg);
        $dto = new data_object();
        $dto->set_component_list($cmp_lst);
        $dto->set_view_list($this->view_list_of($msk, $msg));
        $dto->add_components_to_views($msg);
        $this->assertSame(components::WORD_ID, $cmp->id, $test_name);

        $test_name = 'a component that the cache does not know keeps the empty id';
        $msg = new user_message();
        $cmp = new component();
        $cmp->set_name(components::WORD_NAME);
        $msk = $this->view_with_component($cmp, $msg);
        $dto = new data_object();
        $dto->set_view_list($this->view_list_of($msk, $msg));
        $dto->add_components_to_views($msg);
        $this->assertSame(0, $cmp->id, $test_name);
    }

    public function test_view_list(): void
    {
        $test_name = 'a merged view list adds its views to the cache';
        $msg = new user_message();
        $msk = new view();
        $msk->set_id(views::START_ID);
        $msk->set_name(views::START_NAME);
        $dto = new data_object();
        $dto->merge_view_list($this->view_list_of($msk, $msg), $msg);
        $msk_cnt = $dto->view_list()->count();
        $this->assertSame(1, $msk_cnt, $test_name);

        $test_name = 'a merged empty view list adds no view';
        $msg = new user_message();
        $msk_lst = new view_list();
        $dto = new data_object();
        $dto->merge_view_list($msk_lst, $msg);
        $msk_cnt = $dto->view_list()->count();
        $this->assertSame(0, $msk_cnt, $test_name);

        $test_name = 'a cache with a set view list has a view list';
        $msg = new user_message();
        $msk = new view();
        $msk->set_id(views::START_ID);
        $dto = new data_object();
        $dto->set_view_list($this->view_list_of($msk, $msg));
        $has_msk = $dto->has_view_list();
        $this->assertTrue($has_msk, $test_name);

        $test_name = 'a new cache has no view list';
        $dto = new data_object();
        $has_msk = $dto->has_view_list();
        $this->assertFalse($has_msk, $test_name);
    }

    public function test_file_list(): void
    {
        $test_name = 'a new cache suggests no file names';
        $dto = new data_object();
        $fil_lst = $dto->file_list();
        $this->assertSame([], $fil_lst, $test_name);

        $test_name = 'a new cache has no file list';
        $dto = new data_object();
        $has_fil = $dto->has_file_list();
        $this->assertFalse($has_fil, $test_name);
    }

    public function test_has_phrases(): void
    {
        $test_name = 'a cache with a phrase has phrases';
        $msg = new user_message();
        $phr = new phrase();
        $phr->set_id(word_names::KG_ID);
        $phr->set_name(word_names::KG);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr, $msg);
        $dto = new data_object();
        $dto->phr_lst = $phr_lst;
        $has_phr = $dto->has_phrases();
        $this->assertTrue($has_phr, $test_name);

        $test_name = 'a new cache has no phrases';
        $dto = new data_object();
        $has_phr = $dto->has_phrases();
        $this->assertFalse($has_phr, $test_name);
    }

    public function test_change_log(): void
    {
        $test_name = 'the added changes are in the change log of the cache';
        $msg = new user_message();
        $chg_lst = $this->change_log_list($msg);
        $dto = new data_object();
        $dto->add_changes($chg_lst, $msg);
        $dto_cng_lst = $dto->change_log();
        $cng_cnt = $dto_cng_lst->count();
        $this->assertSame(1, $cng_cnt, $test_name);

        $test_name = 'a new cache has an empty change log';
        $dto = new data_object();
        $dto_cng_lst = $dto->change_log();
        $is_empty = $dto_cng_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);

        $test_name = 'a cache with an added change has changes';
        $msg = new user_message();
        $chg_lst = $this->change_log_list($msg);
        $dto = new data_object();
        $dto->add_changes($chg_lst, $msg);
        $has_cng = $dto->has_changes();
        $this->assertTrue($has_cng, $test_name);

        $test_name = 'a new cache has no changes';
        $dto = new data_object();
        $has_cng = $dto->has_changes();
        $this->assertFalse($has_cng, $test_name);
    }

    public function test_sys_log(): void
    {
        $test_name = 'the system log list of the cache is the given one';
        $slg_lst = $this->sys_log_list();
        $dto = new data_object();
        $dto->sys_log = $slg_lst;
        $dto_slg_lst = $dto->sys_log_list();
        $this->assertSame($slg_lst, $dto_slg_lst, $test_name);

        $test_name = 'a new cache has an empty system log list';
        $dto = new data_object();
        $dto_slg_lst = $dto->sys_log_list();
        $is_empty = $dto_slg_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);

        $test_name = 'a cache with a system log entry has a system log';
        $dto = new data_object();
        $dto->sys_log = $this->sys_log_list();
        $has_slg = $dto->has_sys_log();
        $this->assertTrue($has_slg, $test_name);

        $test_name = 'a new cache has no system log';
        $dto = new data_object();
        $has_slg = $dto->has_sys_log();
        $this->assertFalse($has_slg, $test_name);
    }

    public function test_ref_list(): void
    {
        $test_name = 'the ref list of the cache is the set one';
        $msg = new user_message();
        $ref_lst = $this->ref_list_of(refs::PI_ID, $msg);
        $dto = new data_object();
        $dto->set_ref_list($ref_lst);
        $dto_ref_lst = $dto->ref_list();
        $this->assertSame($ref_lst, $dto_ref_lst, $test_name);

        $test_name = 'a new cache has an empty ref list';
        $dto = new data_object();
        $dto_ref_lst = $dto->ref_list();
        $is_empty = $dto_ref_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);

        $test_name = 'a set ref list replaces the refs of the cache';
        $msg = new user_message();
        $ref_lst = new ref_list();
        $dto = new data_object();
        $dto->set_ref_list($this->ref_list_of(refs::PI_ID, $msg));
        $dto->set_ref_list($ref_lst);
        $ref_cnt = $dto->ref_list()->count();
        $this->assertSame(0, $ref_cnt, $test_name);
    }

    public function test_ref_list_cloned(): void
    {
        $test_name = 'the cloned ref list has the refs of the cache in another list';
        $msg = new user_message();
        $ref_lst = $this->ref_list_of(refs::PI_ID, $msg);
        $dto = new data_object();
        $dto->set_ref_list($ref_lst);
        $cln_lst = $dto->ref_list_cloned();
        $cln_cnt = $cln_lst->count();
        $this->assertNotSame($ref_lst, $cln_lst, $test_name);
        $this->assertSame(1, $cln_cnt, $test_name);

        $test_name = 'a ref added to the cloned list is not added to the cache';
        $msg = new user_message();
        $ref = new ref();
        $ref->set_id(refs::MATH_ID);
        $dto = new data_object();
        $dto->set_ref_list($this->ref_list_of(refs::PI_ID, $msg));
        $cln_lst = $dto->ref_list_cloned();
        $cln_lst->add($ref, $msg);
        $ref_cnt = $dto->ref_list()->count();
        $this->assertSame(1, $ref_cnt, $test_name);
    }

    public function test_set_source_list(): void
    {
        $test_name = 'the source list of the cache is the set one';
        $msg = new user_message();
        $src_lst = $this->source_list_of(sources::SIB_ID, $msg);
        $dto = new data_object();
        $dto->set_source_list($src_lst);
        $dto_src_lst = $dto->source_list();
        $this->assertSame($src_lst, $dto_src_lst, $test_name);

        $test_name = 'a set source list replaces the sources of the cache';
        $msg = new user_message();
        $src_lst = new source_list();
        $dto = new data_object();
        $dto->set_source_list($this->source_list_of(sources::SIB_ID, $msg));
        $dto->set_source_list($src_lst);
        $src_cnt = $dto->source_list()->count();
        $this->assertSame(0, $src_cnt, $test_name);
    }

    public function test_set_component_list(): void
    {
        $test_name = 'the component list of the cache is the set one';
        $msg = new user_message();
        $cmp = new component();
        $cmp->set_id(components::WORD_ID);
        $cmp_lst = new component_list();
        $cmp_lst->add($cmp, $msg);
        $dto = new data_object();
        $dto->set_component_list($cmp_lst);
        $dto_cmp_lst = $dto->component_list();
        $this->assertSame($cmp_lst, $dto_cmp_lst, $test_name);

        $test_name = 'a set component list replaces the components of the cache';
        $msg = new user_message();
        $cmp = new component();
        $cmp->set_id(components::WORD_ID);
        $cmp_lst = new component_list();
        $cmp_lst->add($cmp, $msg);
        $dto = new data_object();
        $dto->set_component_list($cmp_lst);
        $dto->set_component_list(new component_list());
        $cmp_cnt = $dto->component_list()->count();
        $this->assertSame(0, $cmp_cnt, $test_name);
    }

    public function test_formula_link_list(): void
    {
        $test_name = 'the formula link list of the cache is the set one';
        $frm_lnk_lst = new formula_link_list();
        $dto = new data_object();
        $dto->set_formula_link_list($frm_lnk_lst);
        $dto_lnk_lst = $dto->formula_link_list();
        $this->assertSame($frm_lnk_lst, $dto_lnk_lst, $test_name);

        $test_name = 'a new cache has an empty formula link list';
        $dto = new data_object();
        $dto_lnk_lst = $dto->formula_link_list();
        $is_empty = $dto_lnk_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);

        $test_name = 'a set empty formula link list replaces the links of the cache';
        $msg = new user_message();
        $frm_lnk = new formula_link();
        $frm_lnk->set_id(self::FORMULA_LINK_ID);
        $frm_lnk_lst = new formula_link_list();
        $frm_lnk_lst->add($frm_lnk, $msg);
        $dto = new data_object();
        $dto->set_formula_link_list($frm_lnk_lst);
        $dto->set_formula_link_list(new formula_link_list());
        $lnk_cnt = $dto->formula_link_list()->count();
        $this->assertSame(0, $lnk_cnt, $test_name);
    }

    public function test_set_value_list(): void
    {
        $test_name = 'the value list of the cache is the set one';
        $val_lst = new value_list();
        $dto = new data_object();
        $dto->set_value_list($val_lst);
        $dto_val_lst = $dto->value_list();
        $this->assertSame($val_lst, $dto_val_lst, $test_name);

        $test_name = 'a set empty value list replaces the values of the cache';
        $msg = new user_message();
        $val = new value();
        $val->set_id(groups::CH_2019_MIO);
        $val_lst = new value_list();
        $val_lst->add($val, $msg);
        $dto = new data_object();
        $dto->set_value_list($val_lst);
        $dto->set_value_list(new value_list());
        $val_cnt = $dto->value_list()->count();
        $this->assertSame(0, $val_cnt, $test_name);
    }

    public function test_add_results_within(): void
    {
        $test_name = 'the results of a phrase within a context are loaded for this context';
        $res_lst = new result_list();
        $dto = new data_object();
        $dto->add_results_within([word_names::KG_ID], [word_names::TONNE_ID], $res_lst);
        $has_res = $dto->has_results_within(word_names::KG_ID, [word_names::TONNE_ID]);
        $this->assertTrue($has_res, $test_name);

        $test_name = 'the results within a context are not loaded for a wider context';
        $res_lst = new result_list();
        $dto = new data_object();
        $dto->add_results_within([word_names::KG_ID], [word_names::TONNE_ID], $res_lst);
        $has_res = $dto->has_results_within(word_names::KG_ID, [word_names::TONNE_ID, word_names::MATH_ID]);
        $this->assertFalse($has_res, $test_name);
    }

    /**
     * @param component $cmp the component that the view shows
     * @param user_message $msg to collect the problems of the list add
     * @return view the start view with the given component
     */
    private function view_with_component(component $cmp, user_message $msg): view
    {
        $msk = new view();
        $msk->set_id(views::START_ID);
        $msk->set_name(views::START_NAME);
        $msk->get_component_list()->add($cmp, $msg);
        return $msk;
    }

    /**
     * @param view $msk the view of the list
     * @param user_message $msg to collect the problems of the list add
     * @return view_list a list with only the given view
     */
    private function view_list_of(view $msk, user_message $msg): view_list
    {
        $msk_lst = new view_list();
        $msk_lst->add($msk, $msg);
        return $msk_lst;
    }

    /**
     * @param user_message $msg to collect the problems of the list add
     * @return change_log_list a change log with one change
     */
    private function change_log_list(user_message $msg): change_log_list
    {
        $cng = new change_log();
        $chg_lst = new change_log_list();
        $chg_lst->add($cng, $msg);
        return $chg_lst;
    }

    /**
     * @return sys_log_list a system log list with one entry
     */
    private function sys_log_list(): sys_log_list
    {
        $slg = new sys_log();
        $slg_lst = new sys_log_list();
        $slg_lst->add($slg);
        return $slg_lst;
    }

    /**
     * @param int $id the database id of the only ref of the list
     * @param user_message $msg to collect the problems of the list add
     * @return ref_list a list with one ref
     */
    private function ref_list_of(int $id, user_message $msg): ref_list
    {
        $ref = new ref();
        $ref->set_id($id);
        $ref_lst = new ref_list();
        $ref_lst->add($ref, $msg);
        return $ref_lst;
    }

    /**
     * @param int $id the database id of the only source of the list
     * @param user_message $msg to collect the problems of the list add
     * @return source_list a list with one source
     */
    private function source_list_of(int $id, user_message $msg): source_list
    {
        $src = new source();
        $src->set_id($id);
        $src_lst = new source_list();
        $src_lst->add($src, $msg);
        return $src_lst;
    }
}
