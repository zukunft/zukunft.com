<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_link;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\types\component_type_list;
use Zukunft\ZukunftCom\main\php\web\types\formula_link_type_list;
use Zukunft\ZukunftCom\main\php\web\types\formula_type_list;
use Zukunft\ZukunftCom\main\php\web\types\protection;
use Zukunft\ZukunftCom\main\php\web\types\ref_type_list;
use Zukunft\ZukunftCom\main\php\web\types\share;
use Zukunft\ZukunftCom\main\php\web\types\source_type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\verbs as verb_types;
use Zukunft\ZukunftCom\main\php\web\types\view_link_type_list;
use Zukunft\ZukunftCom\main\php\web\types\view_relation_type_list;
use Zukunft\ZukunftCom\main\php\web\types\view_style_list;
use Zukunft\ZukunftCom\main\php\web\types\view_type_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\view\term_view;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\view\view_relation;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the selectors of the system forms, e.g. of the view or the type of an object, which a system form gets from the
 * object it shows
 */
final class WebSystemFormSelectTest extends TestCase
{
    // the reference selector and the link to the view that adds a reference
    private const string REF_FIELD = html_base::NAME . '="' . url_var::REF . '"';
    private const string REF_ADD_LINK = url_var::MASK . url_var::EQ . views::REF_ADD . '"';

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without the system cache a view is named by its code id
        $sys = null;
        // the request cache without types and with a user who owns nothing, which the view and share selectors read
        $ui_sys = new data_object();
        $ui_sys->typ_lst_cache = new type_lists();
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_form_view_default(): void
    {
        $test_name = 'the default view selector offers the views of the list';
        $msg = new user_message();
        $wrd = $this->math_word();
        $wrd->view_id = views::WORD_ID;
        $msk_lst = $this->word_view_list($msg);
        $sfm = new system_form();
        $selector = $sfm->form_view_default($wrd, views::WORD_EDIT, $msg, $msk_lst);
        $this->assertStringContainsString(views::WORD_NAME, $selector, $test_name);

        $test_name = 'the default view selector without views offers no view';
        $selector = $sfm->form_view_default($wrd, views::WORD_EDIT, $msg, new view_list());
        $this->assertStringNotContainsString(views::WORD_NAME, $selector, $test_name);
    }

    public function test_form_views(): void
    {
        $test_name = 'the views selector offers the views of the list';
        $msg = new user_message();
        $wrd = $this->math_word();
        $wrd->view_id = views::WORD_ID;
        $msk_lst = $this->word_view_list($msg);
        $sfm = new system_form();
        $selector = $sfm->form_views($wrd, views::WORD_EDIT, $msg, $msk_lst);
        $this->assertStringContainsString(views::WORD_NAME, $selector, $test_name);

        $test_name = 'the views selector without views offers no view';
        $selector = $sfm->form_views($wrd, views::WORD_EDIT, $msg, new view_list());
        $this->assertStringNotContainsString(views::WORD_NAME, $selector, $test_name);
    }

    public function test_form_component(): void
    {
        $test_name = 'the component selector offers the components of the list';
        $msg = new user_message();
        $cmp_lst = $this->word_component_list($msg);
        $sfm = new system_form();
        $selector = $sfm->form_component(new view(), views::VIEW_EDIT, $msg, '', components::WORD_ID, $cmp_lst);
        $this->assertStringContainsString(components::WORD_NAME, $selector, $test_name);

        $test_name = 'the component selector without components offers no component';
        $cmp_lst = new component_list();
        $selector = $sfm->form_component(new view(), views::VIEW_EDIT, $msg, '', components::WORD_ID, $cmp_lst);
        $this->assertStringNotContainsString(components::WORD_NAME, $selector, $test_name);
    }

    public function test_form_components(): void
    {
        $test_name = 'the components selector offers the components of the list';
        $msg = new user_message();
        $cmp_lst = $this->word_component_list($msg);
        $sfm = new system_form();
        $selector = $sfm->form_components(new view(), views::VIEW_EDIT, $msg, '', components::WORD_ID, $cmp_lst);
        $this->assertStringContainsString(components::WORD_NAME, $selector, $test_name);

        $test_name = 'the components selector without components offers no component';
        $cmp_lst = new component_list();
        $selector = $sfm->form_components(new view(), views::VIEW_EDIT, $msg, '', components::WORD_ID, $cmp_lst);
        $this->assertStringNotContainsString(components::WORD_NAME, $selector, $test_name);
    }

    public function test_form_formula(): void
    {
        $test_name = 'the formula selector of a formula link offers the formulas of the list';
        $msg = new user_message();
        $frm_lst = $this->scale_formula_list($msg);
        $sfm = new system_form();
        $selector = $sfm->form_formula(new formula_link(), views::FORMULA_LINK_EDIT, $frm_lst);
        $this->assertStringContainsString(formula_names::SCALE_TO_SEC, $selector, $test_name);

        $test_name = 'the formula selector without formulas offers no formula';
        $selector = $sfm->form_formula(new formula_link(), views::FORMULA_LINK_EDIT, new formula_list());
        $this->assertStringNotContainsString(formula_names::SCALE_TO_SEC, $selector, $test_name);
    }

    public function test_form_formulas(): void
    {
        $test_name = 'the formulas selector of a component offers the formulas of the list';
        $msg = new user_message();
        $frm_lst = $this->scale_formula_list($msg);
        $sfm = new system_form();
        $selector = $sfm->form_formulas(new component(), views::COMPONENT_EDIT, $frm_lst);
        $this->assertStringContainsString(formula_names::SCALE_TO_SEC, $selector, $test_name);

        $test_name = 'the formulas selector without formulas offers no formula';
        $selector = $sfm->form_formulas(new component(), views::COMPONENT_EDIT, new formula_list());
        $this->assertStringNotContainsString(formula_names::SCALE_TO_SEC, $selector, $test_name);
    }

    public function test_form_source(): void
    {
        $test_name = 'the source selector of a reference offers the cached sources';
        $msg = new user_message();
        $src_lst = $this->sib_source_list($msg);
        $sfm = new system_form();
        $selector = $sfm->form_source(new ref(), views::REF_EDIT, $msg, $src_lst, '', true);
        $this->assertStringContainsString(sources::SIB, $selector, $test_name);

        $test_name = 'the source selector without cached sources offers no source';
        $selector = $sfm->form_source(new ref(), views::REF_EDIT, $msg, new source_list(), '', true);
        $this->assertStringNotContainsString(sources::SIB, $selector, $test_name);
    }

    public function test_form_sources(): void
    {
        $test_name = 'the sources selector of a reference offers the cached sources';
        $msg = new user_message();
        $src_lst = $this->sib_source_list($msg);
        $sfm = new system_form();
        $selector = $sfm->form_sources(new ref(), views::REF_EDIT, $msg, $src_lst, true);
        $this->assertStringContainsString(sources::SIB, $selector, $test_name);

        $test_name = 'the sources selector without cached sources offers no source';
        $selector = $sfm->form_sources(new ref(), views::REF_EDIT, $msg, new source_list(), true);
        $this->assertStringNotContainsString(sources::SIB, $selector, $test_name);
    }

    public function test_form_phrases(): void
    {
        $test_name = 'the phrases selector offers the phrases of the list';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $wrd = $this->math_word();
        $sfm = new system_form();
        $selector = $sfm->form_phrases($wrd, views::WORD_EDIT, '', $phr_lst, true);
        $this->assertStringContainsString(word_names::MATH, $selector, $test_name);

        $test_name = 'the phrases selector without phrases offers no phrase';
        $selector = $sfm->form_phrases($wrd, views::WORD_EDIT, '', new phrase_list(), true);
        $this->assertStringNotContainsString(word_names::MATH, $selector, $test_name);
    }

    public function test_form_verbs(): void
    {
        $test_name = 'the verb selector of a triple offers the cached verbs';
        $msg = new user_message();
        $trp = WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI);
        $typ_lst = WebPhraseFixture::phrase_type_cache();
        $sfm = new system_form();
        $selector = $sfm->form_verbs($trp, views::TRIPLE_ADD, $msg, $typ_lst);
        $this->assertStringContainsString(verbs::IS_NAME, $selector, $test_name);

        $test_name = 'the verb selector without cached verbs offers no verb';
        $typ_lst = new type_lists();
        $typ_lst->vrb = new verb_types();
        $selector = $sfm->form_verbs($trp, views::TRIPLE_ADD, $msg, $typ_lst);
        $this->assertStringNotContainsString(verbs::IS_NAME, $selector, $test_name);
    }

    public function test_form_phrase_type(): void
    {
        $test_name = 'the phrase type selector shows the type of the word';
        $msg = new user_message();
        $wrd = $this->math_word();
        $wrd->set_type_id(WebPhraseFixture::PERCENT_TYPE_ID);
        $typ_lst = WebPhraseFixture::phrase_type_cache();
        $sfm = new system_form();
        $selector = $sfm->form_phrase_type($wrd, views::WORD_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(phrase_types::PERCENT_NAME, $selector, $test_name);

        $test_name = 'a cache without phrase types is reported instead of the selector';
        $msg->log_test_only = true;
        $selector = $sfm->form_phrase_type($wrd, views::WORD_EDIT, $msg, new type_lists());
        $is_reported = $msg->has_msg_id(msg_id::INTERNAL);
        $this->assertSame('', $selector, $test_name);
        $this->assertTrue($is_reported, $test_name);
    }

    public function test_form_source_type(): void
    {
        $test_name = 'the source type selector shows the type of the source';
        $msg = new user_message();
        $src = new source();
        $src->set_type_id(source_types::XBRL_ID);
        $typ_lst = new type_lists();
        $typ_lst->src_typ = $this->with_type(
            new source_type_list(), source_types::XBRL_ID, source_types::XBRL, source_types::XBRL_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_source_type($src, views::SOURCE_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(source_types::XBRL_NAME, $selector, $test_name);

        $test_name = 'the source type selector without source types offers no type';
        $typ_lst->src_typ = new source_type_list();
        $selector = $sfm->form_source_type($src, views::SOURCE_EDIT, $msg, $typ_lst);
        $this->assertStringNotContainsString(source_types::XBRL_NAME, $selector, $test_name);
    }

    public function test_form_ref(): void
    {
        $test_name = 'the reference selector of a value offers to add a reference';
        $msg = new user_message();
        $sfm = new system_form();
        $selector = $sfm->form_ref(new value(), views::VALUE_EDIT, $msg, new ref_list());
        $this->assertStringContainsString(self::REF_FIELD, $selector, $test_name);
        $this->assertStringContainsString(self::REF_ADD_LINK, $selector, $test_name);

        $test_name = 'a word has no reference selector, which a busy log writer drops as missing overwrite';
        global $sys;
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $sfm->form_ref($this->math_word(), views::WORD_EDIT, $msg, new ref_list());
        $dropped = $sys->log_dropped;
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_form_refs(): void
    {
        $test_name = 'the reference selector of a value without cached references offers to add one';
        $msg = new user_message();
        $sfm = new system_form();
        $selector = $sfm->form_refs(new value(), views::VALUE_EDIT, $msg, null);
        $this->assertStringContainsString(self::REF_FIELD, $selector, $test_name);
        $this->assertStringContainsString(self::REF_ADD_LINK, $selector, $test_name);

        $test_name = 'a word has no selector of references, which a busy log writer drops as missing overwrite';
        global $sys;
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $sfm->form_refs($this->math_word(), views::WORD_EDIT, $msg, null);
        $dropped = $sys->log_dropped;
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_form_ref_type(): void
    {
        $test_name = 'the reference type selector shows the type of the reference';
        $ref = new ref();
        $ref->set_predicate_id(ref_types::WIKIDATA_ID);
        $typ_lst = new type_lists();
        $typ_lst->ref_typ = $this->with_type(
            new ref_type_list(), ref_types::WIKIDATA_ID, ref_types::WIKIDATA, ref_types::WIKIDATA_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_ref_type($ref, views::REF_EDIT, $typ_lst);
        $this->assertStringContainsString(ref_types::WIKIDATA_NAME, $selector, $test_name);

        $test_name = 'the reference type selector without reference types offers no type';
        $typ_lst->ref_typ = new ref_type_list();
        $selector = $sfm->form_ref_type($ref, views::REF_EDIT, $typ_lst);
        $this->assertStringNotContainsString(ref_types::WIKIDATA_NAME, $selector, $test_name);
    }

    public function test_form_formula_type(): void
    {
        $test_name = 'the formula type selector shows the type of the formula';
        $msg = new user_message();
        $frm = new formula();
        $frm->set_type_id(formula_types::CALC_ID);
        $typ_lst = new type_lists();
        $typ_lst->frm_typ = $this->with_type(
            new formula_type_list(), formula_types::CALC_ID, formula_types::CALC, formula_types::CALC_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_formula_type($frm, views::FORMULA_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(formula_types::CALC_NAME, $selector, $test_name);

        $test_name = 'the formula type selector without formula types offers no type';
        $typ_lst->frm_typ = new formula_type_list();
        $selector = $sfm->form_formula_type($frm, views::FORMULA_EDIT, $msg, $typ_lst);
        $this->assertStringNotContainsString(formula_types::CALC_NAME, $selector, $test_name);
    }

    public function test_form_view_type(): void
    {
        $test_name = 'the view type selector shows the type of the view';
        $msg = new user_message();
        $msk = new view();
        $msk->set_type_id(view_types::DEFAULT_ID);
        $typ_lst = new type_lists();
        $typ_lst->msk_typ = $this->with_type(
            new view_type_list(), view_types::DEFAULT_ID, view_types::DEFAULT, view_types::DEFAULT_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_view_type($msk, views::VIEW_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(view_types::DEFAULT_NAME, $selector, $test_name);

        $test_name = 'the view type selector without view types offers no type';
        $typ_lst->msk_typ = new view_type_list();
        $selector = $sfm->form_view_type($msk, views::VIEW_EDIT, $msg, $typ_lst);
        $this->assertStringNotContainsString(view_types::DEFAULT_NAME, $selector, $test_name);
    }

    public function test_form_view_style(): void
    {
        $test_name = 'the view style selector shows the style of the view';
        $msg = new user_message();
        $msk = new view();
        $msk->set_style_id(view_styles::COL_SM_4_ID);
        $typ_lst = new type_lists();
        $typ_lst->msk_sty = $this->narrow_style_list();
        $sfm = new system_form();
        $selector = $sfm->form_view_style($msk, views::VIEW_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(view_styles::COL_SM_4_NAME, $selector, $test_name);

        $test_name = 'the view style selector without styles offers no style';
        $typ_lst->msk_sty = new view_style_list();
        $selector = $sfm->form_view_style($msk, views::VIEW_EDIT, $msg, $typ_lst);
        $this->assertStringNotContainsString(view_styles::COL_SM_4_NAME, $selector, $test_name);
    }

    public function test_form_component_type(): void
    {
        $test_name = 'the component type selector shows the type of the component';
        $msg = new user_message();
        $cmp = new component();
        $cmp->set_type_id(component_types::CALC_SHEET_ID);
        $typ_lst = new type_lists();
        $typ_lst->cmp_typ = $this->with_type(new component_type_list(),
            component_types::CALC_SHEET_ID, component_types::CALC_SHEET, component_types::CALC_SHEET_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_component_type($cmp, views::COMPONENT_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(component_types::CALC_SHEET_NAME, $selector, $test_name);

        $test_name = 'the component type selector without component types offers no type';
        $typ_lst->cmp_typ = new component_type_list();
        $selector = $sfm->form_component_type($cmp, views::COMPONENT_EDIT, $msg, $typ_lst);
        $this->assertStringNotContainsString(component_types::CALC_SHEET_NAME, $selector, $test_name);
    }

    public function test_form_component_style(): void
    {
        $test_name = 'the component style selector shows the style of the component link';
        $msg = new user_message();
        $cmp_lnk = new component_link();
        $cmp_lnk->api_mapper([json_fields::STYLE => view_styles::COL_SM_4_ID], $msg);
        $typ_lst = new type_lists();
        $typ_lst->msk_sty = $this->narrow_style_list();
        $sfm = new system_form();
        $selector = $sfm->form_component_style($cmp_lnk, views::COMPONENT_LINK_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(view_styles::COL_SM_4_NAME, $selector, $test_name);

        $test_name = 'the component style selector without styles offers no style';
        $typ_lst->msk_sty = new view_style_list();
        $selector = $sfm->form_component_style($cmp_lnk, views::COMPONENT_LINK_EDIT, $msg, $typ_lst);
        $this->assertStringNotContainsString(view_styles::COL_SM_4_NAME, $selector, $test_name);
    }

    public function test_form_view_relation_type(): void
    {
        $test_name = 'the view relation type selector offers the relation types';
        $msg = new user_message();
        $mrl = new view_relation();
        $mrl->api_mapper([json_fields::PREDICATE_ID => view_relation_types::ADD_ID], $msg);
        $typ_lst = new type_lists();
        $typ_lst->mrl_typ = $this->with_type(new view_relation_type_list(),
            view_relation_types::ADD_ID, view_relation_types::ADD, view_relation_types::ADD_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_view_relation_type($mrl, views::VIEW_RELATION_EDIT, $typ_lst);
        $this->assertStringContainsString(view_relation_types::ADD_NAME, $selector, $test_name);

        $test_name = 'the view relation type selector without relation types offers no type';
        $typ_lst->mrl_typ = new view_relation_type_list();
        $selector = $sfm->form_view_relation_type($mrl, views::VIEW_RELATION_EDIT, $typ_lst);
        $this->assertStringNotContainsString(view_relation_types::ADD_NAME, $selector, $test_name);
    }

    public function test_form_formula_link_type(): void
    {
        $test_name = 'the formula link type selector offers the link types';
        $typ_lst = new type_lists();
        $typ_lst->frm_lnk_typ = $this->with_type(new formula_link_type_list(), formula_link_types::TIME_PERIOD_ID,
            formula_link_types::TIME_PERIOD, formula_link_types::TIME_PERIOD_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_formula_link_type(new formula_link(), views::FORMULA_LINK_EDIT, $typ_lst);
        $this->assertStringContainsString(formula_link_types::TIME_PERIOD_NAME, $selector, $test_name);

        $test_name = 'the formula link type selector without link types offers no type';
        $typ_lst->frm_lnk_typ = new formula_link_type_list();
        $selector = $sfm->form_formula_link_type(new formula_link(), views::FORMULA_LINK_EDIT, $typ_lst);
        $this->assertStringNotContainsString(formula_link_types::TIME_PERIOD_NAME, $selector, $test_name);
    }

    public function test_form_view_link_type(): void
    {
        $test_name = 'the view link type selector offers the link types';
        $typ_lst = new type_lists();
        $typ_lst->msk_lnk_typ = $this->with_type(new view_link_type_list(),
            view_link_types::MAIN_WORD_ID, view_link_types::MAIN_WORD, view_link_types::MAIN_WORD_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_view_link_type(new term_view(), views::VIEW_LINK_EDIT, $typ_lst);
        $this->assertStringContainsString(view_link_types::MAIN_WORD_NAME, $selector, $test_name);

        $test_name = 'the view link type selector without link types offers no type';
        $typ_lst->msk_lnk_typ = new view_link_type_list();
        $selector = $sfm->form_view_link_type(new term_view(), views::VIEW_LINK_EDIT, $typ_lst);
        $this->assertStringNotContainsString(view_link_types::MAIN_WORD_NAME, $selector, $test_name);
    }

    public function test_form_share_type(): void
    {
        $test_name = 'the share type of a word without owner can be selected';
        $wrd = $this->math_word();
        $typ_lst = new type_lists();
        $typ_lst->shr_typ = $this->with_type(
            new share(), share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_share_type($wrd, views::WORD_EDIT, $typ_lst);
        $this->assertStringContainsString(share_types::PUBLIC_NAME, $selector, $test_name);

        $test_name = 'the share type of a word of another user cannot be selected';
        $wrd->set_owner_name(users::TEST_USER_NAME);
        $selector = $sfm->form_share_type($wrd, views::WORD_EDIT, $typ_lst);
        $this->assertSame('', $selector, $test_name);
    }

    public function test_form_protection_type(): void
    {
        $test_name = 'the protection type of a word without owner can be selected';
        $wrd = $this->math_word();
        $typ_lst = new type_lists();
        $typ_lst->ptc_typ = $this->with_type(new protection(),
            protection_types::NO_PROTECT_ID, protection_types::NO_PROTECT, protection_types::NO_PROTECT_NAME);
        $sfm = new system_form();
        $selector = $sfm->form_protection_type($wrd, views::WORD_EDIT, $typ_lst);
        $this->assertStringContainsString(protection_types::NO_PROTECT_NAME, $selector, $test_name);

        $test_name = 'the protection type of a word of another user cannot be selected';
        $wrd->set_owner_name(users::TEST_USER_NAME);
        $selector = $sfm->form_protection_type($wrd, views::WORD_EDIT, $typ_lst);
        $this->assertSame('', $selector, $test_name);
    }

    /**
     * @return word the word mathematics with its id and name
     */
    private function math_word(): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::MATH_ID);
        $wrd->set_name(word_names::MATH);
        return $wrd;
    }

    /**
     * @param user_message $msg to report a double entry of the list
     * @return view_list the list with the system view of a word
     */
    private function word_view_list(user_message $msg): view_list
    {
        $msk = new view();
        $msk->set_id(views::WORD_ID);
        $msk->set_name(views::WORD_NAME);
        $msk_lst = new view_list();
        $msk_lst->add($msk, $msg);
        return $msk_lst;
    }

    /**
     * @param user_message $msg to report a double entry of the list
     * @return component_list the list with the component that shows the word name
     */
    private function word_component_list(user_message $msg): component_list
    {
        $cmp = new component();
        $cmp->set_id(components::WORD_ID);
        $cmp->set_name(components::WORD_NAME);
        $cmp_lst = new component_list();
        $cmp_lst->add($cmp, $msg);
        return $cmp_lst;
    }

    /**
     * @param user_message $msg to report a double entry of the list
     * @return formula_list the list with the formula that scales minutes to seconds
     */
    private function scale_formula_list(user_message $msg): formula_list
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        $frm_lst = new formula_list();
        $frm_lst->add($frm, $msg);
        return $frm_lst;
    }

    /**
     * @param user_message $msg to report a double entry of the list
     * @return source_list the cached sources with the source of the international system of units
     */
    private function sib_source_list(user_message $msg): source_list
    {
        $src = new source();
        $src->set_id(sources::SIB_ID);
        $src->set_name(sources::SIB);
        $src_lst = new source_list();
        $src_lst->add($src, $msg);
        return $src_lst;
    }

    /**
     * @return view_style_list the view styles with the style that uses a third of the width
     */
    private function narrow_style_list(): view_style_list
    {
        return $this->with_type(
            new view_style_list(), view_styles::COL_SM_4_ID, view_styles::COL_SM_4, view_styles::COL_SM_4_NAME);
    }

    /**
     * @param type_list $typ_lst an empty type list of the class that the selector reads
     * @param int $id the database id of the type
     * @param string $code_id the code id of the type
     * @param string $name the name of the type, which the selector offers
     * @return type_list the given list with the one type
     */
    private function with_type(type_list $typ_lst, int $id, string $code_id, string $name): type_list
    {
        $msg = new user_message(); // not reported: a helper, whose type the asserts of the selector tests read
        $typ_lst->set_from_json_array([WebSmallFixture::type_json($id, $code_id, $name)], $msg);
        return $typ_lst;
    }

    /**
     * a translator that shows the message id, so that no label depends on a language
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }
}
