<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgFillTest extends TestCase
{
    // the ip range and the job have no id const, because only the write tests add them
    private const int IP_RANGE_ID = 1;
    private const int JOB_ID = 1;

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_db_object_seq_id_fill(): void
    {
        $test_name = 'an ip range without id takes the id of the db row';
        $ipr = new ip_range();
        $ip_range = new ip_range();
        $ip_range->id = self::IP_RANGE_ID;
        $ipr->fill($ip_range, $this->usr);
        $this->assertSame(self::IP_RANGE_ID, $ipr->id(), $test_name);

        $test_name = 'an ip range keeps its id if the source has none';
        $ipr->fill(new ip_range(), $this->usr);
        $this->assertSame(self::IP_RANGE_ID, $ipr->id(), $test_name);
    }

    public function test_db_object_seq_id_user_fill(): void
    {
        $test_name = 'a job without id takes the id of the job of another user';
        $job = new job($this->usr);
        $job_db = new job(CfgSandboxFixture::user_dev());
        $job_db->id = self::JOB_ID;
        $job->fill($job_db, $this->usr);
        $this->assertSame(self::JOB_ID, $job->id(), $test_name);

        $test_name = 'a job keeps its user if filled from the job of another user';
        $job = new job($this->usr);
        $job->fill($job_db, $this->usr);
        $this->assertSame(users::SYSTEM_TEST_ID, $job->get_user_id(), $test_name);
    }

    public function test_sandbox_fill(): void
    {
        $test_name = 'a word without share type takes the share type of the db row';
        $wrd = $this->word_math();
        $wrd_db = $this->word_math();
        $wrd_db->set_share(share_types::PERSONAL);
        $wrd->fill($wrd_db, $this->usr);
        $this->assertSame(share_types::PERSONAL, $wrd->share_type_code_id(), $test_name);

        $test_name = 'a word keeps its share type if the source has none';
        $wrd->fill($this->word_math(), $this->usr);
        $this->assertSame(share_types::PERSONAL, $wrd->share_type_code_id(), $test_name);
    }

    public function test_sandbox_named_fill(): void
    {
        $test_name = 'a source without description takes the description of the db row';
        $src = $this->source_sib();
        $src_db = $this->source_sib();
        $src_db->set_description(sources::SIB_COM);
        $src->fill($src_db, $this->usr);
        $this->assertSame(sources::SIB_COM, $src->get_description(), $test_name);

        $test_name = 'a source keeps its description if the source has none';
        $src->fill($this->source_sib(), $this->usr);
        $this->assertSame(sources::SIB_COM, $src->get_description(), $test_name);
    }

    public function test_sandbox_typed_fill(): void
    {
        $test_name = 'a view without type takes the type of the db row';
        $msg = new user_message($this->usr);
        $msk = $this->view_word();
        $msk_db = $this->view_word();
        $msk_db->set_type(view_types::DEFAULT, $msg);
        $msk->fill($msk_db, $this->usr);
        $this->assertSame(view_types::DEFAULT, $msk->type_code_id(), $test_name);

        $test_name = 'a view keeps its type if the source has none';
        $msk->fill($this->view_word(), $this->usr);
        $this->assertSame(view_types::DEFAULT, $msk->type_code_id(), $test_name);
    }

    public function test_sandbox_code_id_fill(): void
    {
        $test_name = 'a view without code id takes the code id of the db row';
        $msk = $this->view_word();
        $msk_db = $this->view_word();
        $msk_db->set_code_id_db(views::WORD);
        $msk->fill($msk_db, $this->usr);
        $this->assertSame(views::WORD, $msk->get_code_id(), $test_name);

        $test_name = 'a view keeps its code id if the source has none';
        $msk->fill($this->view_word(), $this->usr);
        $this->assertSame(views::WORD, $msk->get_code_id(), $test_name);
    }

    public function test_sandbox_link_fill(): void
    {
        $test_name = 'a view relation without views takes the views of the db row';
        $mrl = new view_relation($this->usr);
        $mrl->fill(CfgSandboxFixture::view_relation($this->usr), $this->usr);
        $this->assertSame(views::WORD_ID, $mrl->from_id(), $test_name);

        $test_name = 'a view relation keeps its views if the source has none';
        $mrl = CfgSandboxFixture::view_relation($this->usr);
        $mrl->fill(new view_relation($this->usr), $this->usr);
        $this->assertSame(views::WORD_ID, $mrl->from_id(), $test_name);
    }

    public function test_sandbox_link_named_fill(): void
    {
        $test_name = 'a triple without description takes the description of the db row';
        $trp = CfgSandboxFixture::triple($this->usr);
        $db_trp = CfgSandboxFixture::triple($this->usr);
        $db_trp->set_description(triple_names::MATH_CONST_COM);
        $trp->fill($db_trp, $this->usr);
        $this->assertSame(triple_names::MATH_CONST_COM, $trp->get_description(), $test_name);

        $test_name = 'a triple keeps its description if the source has none';
        $trp->fill(CfgSandboxFixture::triple($this->usr), $this->usr);
        $this->assertSame(triple_names::MATH_CONST_COM, $trp->get_description(), $test_name);
    }

    public function test_source_fill(): void
    {
        $test_name = 'a source without url takes the url of the db row';
        $src = $this->source_sib();
        $src_db = $this->source_sib();
        $src_db->url = sources::SIB_URL;
        $src->fill($src_db, $this->usr);
        $this->assertSame(sources::SIB_URL, $src->url, $test_name);

        $test_name = 'a source keeps its url if the source has none';
        $src->fill($this->source_sib(), $this->usr);
        $this->assertSame(sources::SIB_URL, $src->url, $test_name);
    }

    public function test_view_fill(): void
    {
        $test_name = 'a view without style takes the style of the db row';
        $msk = $this->view_word();
        $msk_db = $this->view_word();
        $msk_db->set_style_by_id(view_styles::COL_SM_4_ID);
        $msk->fill($msk_db, $this->usr);
        $this->assertSame(view_styles::COL_SM_4_ID, $msk->get_style_id(), $test_name);

        $test_name = 'a view keeps its style if the source has none';
        $msk->fill($this->view_word(), $this->usr);
        $this->assertSame(view_styles::COL_SM_4_ID, $msk->get_style_id(), $test_name);
    }

    public function test_ref_fill(): void
    {
        $test_name = 'a ref without external key takes the key of the db row';
        $ref = new ref($this->usr);
        $ref_in = new ref($this->usr);
        $ref_in->set_external_key(refs::PI_KEY);
        $ref->fill($ref_in, $this->usr);
        $this->assertSame(refs::PI_KEY, $ref->get_external_key(), $test_name);

        $test_name = 'a ref keeps its external key if the source has none';
        $ref->fill(new ref($this->usr), $this->usr);
        $this->assertSame(refs::PI_KEY, $ref->get_external_key(), $test_name);
    }

    public function test_verb_fill(): void
    {
        $test_name = 'a verb without reverse takes the reverse of the db row';
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $vrb_filled = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $vrb_filled->reverse = verbs::IS_REVERSE;
        $vrb->fill($vrb_filled, $this->usr);
        $this->assertSame(verbs::IS_REVERSE, $vrb->reverse, $test_name);

        $test_name = 'a verb keeps its reverse if the source has none';
        $vrb->fill(new verb(), $this->usr);
        $this->assertSame(verbs::IS_REVERSE, $vrb->reverse, $test_name);
    }

    public function test_type_object_fill(): void
    {
        $test_name = 'a type without description takes the description of the db row';
        $typ = new type_object(view_types::DEFAULT, view_types::DEFAULT_NAME);
        $typ_obj = new type_object(view_types::DEFAULT, view_types::DEFAULT_NAME, view_types::DEFAULT_COM);
        $typ->fill($typ_obj, $this->usr);
        $this->assertSame(view_types::DEFAULT_COM, $typ->description, $test_name);

        $test_name = 'a type keeps its description if the source has none';
        $typ->fill(new type_object(), $this->usr);
        $this->assertSame(view_types::DEFAULT_COM, $typ->description, $test_name);
    }

    public function test_formula_link_fill(): void
    {
        $test_name = 'a formula link without order takes the order of the db row';
        $lnk = new formula_link($this->usr);
        $lnk_in = new formula_link($this->usr);
        $lnk_in->order_nbr = 1;
        $lnk->fill($lnk_in, $this->usr);
        $this->assertSame(1, $lnk->order_nbr, $test_name);

        $test_name = 'a formula link keeps its order if the source has none';
        $lnk->fill(new formula_link($this->usr), $this->usr);
        $this->assertSame(1, $lnk->order_nbr, $test_name);
    }

    public function test_component_link_fill(): void
    {
        $test_name = 'a component link without order takes the order of the db row';
        $lnk = new component_link($this->usr);
        $lnk_new = new component_link($this->usr);
        $lnk_new->order_nbr = 1;
        $lnk->fill($lnk_new, $this->usr);
        $this->assertSame(1, $lnk->order_nbr, $test_name);

        $test_name = 'a component link keeps its order if the source has none';
        $lnk->fill(new component_link($this->usr), $this->usr);
        $this->assertSame(1, $lnk->order_nbr, $test_name);
    }

    public function test_term_view_fill(): void
    {
        $test_name = 'a term view without description takes the description of the db row';
        $lnk = new term_view($this->usr);
        $lnk_in = new term_view($this->usr);
        $lnk_in->description = views::WORD_COM;
        $lnk->fill($lnk_in, $this->usr);
        $this->assertSame(views::WORD_COM, $lnk->description, $test_name);

        $test_name = 'a term view keeps its description if the source has none';
        $lnk->fill(new term_view($this->usr), $this->usr);
        $this->assertSame(views::WORD_COM, $lnk->description, $test_name);
    }

    public function test_view_relation_fill(): void
    {
        $test_name = 'a view relation without start position takes the position of the db row';
        $mrl = new view_relation($this->usr);
        $mrl_new = CfgSandboxFixture::view_relation($this->usr);
        $mrl_new->start_pos = 1;
        $mrl->fill($mrl_new, $this->usr);
        $this->assertSame(1, $mrl->start_pos, $test_name);

        $test_name = 'a view relation keeps its start position if the source has none';
        $mrl->fill(new view_relation($this->usr), $this->usr);
        $this->assertSame(1, $mrl->start_pos, $test_name);
    }

    public function test_component_fill(): void
    {
        $test_name = 'a component without row phrase takes the row phrase of the db row';
        $cmp = new component($this->usr);
        $cmp_in = new component($this->usr);
        $cmp_in->row_phrase = $this->word_math()->phrase();
        $cmp->fill($cmp_in, $this->usr);
        $this->assertSame(words::MATH_ID, $cmp->get_row_phrase_id(), $test_name);

        $test_name = 'a component keeps its row phrase if the source has none';
        $cmp->fill(new component($this->usr), $this->usr);
        $this->assertSame(words::MATH_ID, $cmp->get_row_phrase_id(), $test_name);
    }

    public function test_formula_map_fill(): void
    {
        $test_name = 'a formula without latex takes the latex of the db row';
        $frm = $this->formula_scale();
        $frm_in = $this->formula_scale();
        $frm_in->latex = formula_names::SCALE_TO_SEC_LATEX;
        $frm->fill($frm_in, $this->usr);
        $this->assertSame(formula_names::SCALE_TO_SEC_LATEX, $frm->latex, $test_name);

        $test_name = 'a formula keeps its latex if the source has none';
        $frm->fill($this->formula_scale(), $this->usr);
        $this->assertSame(formula_names::SCALE_TO_SEC_LATEX, $frm->latex, $test_name);
    }

    public function test_phrase_fill(): void
    {
        $test_name = 'the word of a phrase takes the plural of the word of the db row';
        $wrd = $this->word_math();
        $wrd_db = $this->word_math();
        $wrd_db->plural = word_names::MATH_PLURAL;
        $phr = $wrd->phrase();
        $phr->fill($wrd_db->phrase(), $this->usr);
        $this->assertSame(word_names::MATH_PLURAL, $wrd->plural, $test_name);

        $test_name = 'a word phrase cannot be filled with a triple phrase';
        $trp = CfgSandboxFixture::triple($this->usr);
        $msg = $phr->fill($trp->phrase(), $this->usr);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_term_fill(): void
    {
        $test_name = 'the word of a term takes the plural of the word of the db row';
        $wrd = $this->word_math();
        $wrd_db = $this->word_math();
        $wrd_db->plural = word_names::MATH_PLURAL;
        $trm = new term($wrd);
        $trm->fill($wrd_db);
        $this->assertSame(word_names::MATH_PLURAL, $wrd->plural, $test_name);

        $test_name = 'the word of a term is not filled with a triple';
        $wrd = $this->word_math();
        $trm = new term($wrd);
        $trm->fill(CfgSandboxFixture::triple($this->usr));
        $this->assertNull($wrd->plural, $test_name);
    }

    public function test_data_object_fill(): void
    {
        $test_name = 'a data object takes the words of the other data object';
        $msg = new user_message($this->usr);
        $dto = new data_object($this->usr);
        $dto_in = new data_object($this->usr);
        $dto_in->add_word($this->word_math(), $msg);
        $dto->fill($dto_in, $this->usr);
        $cnt = $dto->word_list()->count();
        $this->assertSame(1, $cnt, $test_name);

        $test_name = 'a data object keeps its words if the other data object is empty';
        $dto->fill(new data_object($this->usr), $this->usr);
        $cnt = $dto->word_list()->count();
        $this->assertSame(1, $cnt, $test_name);
    }

    public function test_db_object_multi_fill(): void
    {
        $test_name = 'a group without id takes the id of the db row';
        $grp = new group($this->usr);
        $grp->fill(new group($this->usr, values::PI_ID), $this->usr);
        $this->assertSame(values::PI_ID, $grp->id(), $test_name);

        $test_name = 'a group keeps its id if the source has none';
        $grp->fill(new group($this->usr), $this->usr);
        $this->assertSame(values::PI_ID, $grp->id(), $test_name);
    }

    public function test_db_object_multi_user_fill(): void
    {
        $test_name = 'a group without id takes the id of the group of another user';
        $grp = new group($this->usr);
        $grp_in = new group(CfgSandboxFixture::user_dev(), values::PI_ID);
        $grp->fill($grp_in, $this->usr);
        $this->assertSame(values::PI_ID, $grp->id(), $test_name);

        $test_name = 'a group keeps its user if filled from the group of another user';
        $grp = new group($this->usr);
        $grp->fill($grp_in, $this->usr);
        $this->assertSame(users::SYSTEM_TEST_ID, $grp->get_user_id(), $test_name);
    }

    public function test_sandbox_multi_fill(): void
    {
        $test_name = 'a group without protection takes the protection of the db row';
        $grp = new group($this->usr, values::PI_ID);
        $db_grp = new group($this->usr, values::PI_ID);
        $db_grp->set_protection_by_code_id(protection_types::ADMIN);
        $grp->fill($db_grp, $this->usr);
        $this->assertSame(protection_types::ADMIN, $grp->protection_type_code_id(), $test_name);

        $test_name = 'a group keeps its protection if the source has none';
        $grp->fill(new group($this->usr, values::PI_ID), $this->usr);
        $this->assertSame(protection_types::ADMIN, $grp->protection_type_code_id(), $test_name);
    }

    public function test_sandbox_value_fill(): void
    {
        $test_name = 'a value without last update takes the last update of the db row';
        $time = new DateTime(values::TIME);
        $val = new value($this->usr);
        $val_db = new value($this->usr);
        $val_db->set_last_update($time);
        $val->fill($val_db, $this->usr);
        $this->assertSame($time, $val->last_update(), $test_name);

        $test_name = 'a value keeps its last update if the source has none';
        $val->fill(new value($this->usr), $this->usr);
        $this->assertSame($time, $val->last_update(), $test_name);
    }

    public function test_value_base_fill(): void
    {
        $test_name = 'a value without source takes the source of the db row';
        $val = new value($this->usr);
        $val_db = new value($this->usr);
        $val_db->set_source($this->source_sib());
        $val->fill($val_db, $this->usr);
        $this->assertSame(sources::SIB_ID, $val->source_id(), $test_name);

        $test_name = 'a value keeps its source if the source has none';
        $val->fill(new value($this->usr), $this->usr);
        $this->assertSame(sources::SIB_ID, $val->source_id(), $test_name);
    }

    public function test_value_text_fill(): void
    {
        $test_name = 'a text value without text takes the text of the db row';
        $val = new value_text($this->usr);
        $val->fill(new value_text($this->usr, values::DB_TEXT), $this->usr);
        $this->assertSame(values::DB_TEXT, $val->get_value(), $test_name);

        $test_name = 'a text value keeps its text if the source has none';
        $val->fill(new value_text($this->usr), $this->usr);
        $this->assertSame(values::DB_TEXT, $val->get_value(), $test_name);
    }

    public function test_value_geo_fill(): void
    {
        $test_name = 'a geo value without location takes the location of the db row';
        $val = new value_geo($this->usr);
        $val->fill(new value_geo($this->usr, values::GEO), $this->usr);
        $this->assertSame(values::GEO, $val->get_value(), $test_name);

        $test_name = 'a geo value keeps its location if the source has none';
        $val->fill(new value_geo($this->usr), $this->usr);
        $this->assertSame(values::GEO, $val->get_value(), $test_name);
    }

    public function test_value_time_fill(): void
    {
        $test_name = 'a time value without time takes the time of the db row';
        $time = new DateTime(values::TIME);
        $val = new value_time($this->usr);
        $val->fill(new value_time($this->usr, $time), $this->usr);
        $this->assertSame($time, $val->get_value(), $test_name);

        $test_name = 'a time value keeps its time if the source has none';
        $val->fill(new value_time($this->usr), $this->usr);
        $this->assertSame($time, $val->get_value(), $test_name);
    }

    public function test_result_fill(): void
    {
        $test_name = 'a result without number takes the number of the db row';
        $res = new result($this->usr);
        $res_db = new result($this->usr);
        $res_db->set_value(values::SPEED_OF_LIGHT);
        $res->fill($res_db, $this->usr);
        $this->assertEquals(values::SPEED_OF_LIGHT, $res->get_value(), $test_name);

        $test_name = 'a result keeps its number if the source has none';
        $res->fill(new result($this->usr), $this->usr);
        $this->assertEquals(values::SPEED_OF_LIGHT, $res->get_value(), $test_name);
    }

    public function test_group_fill(): void
    {
        $test_name = 'a group without given name takes the name of the db row';
        $grp = new group($this->usr, values::PI_ID);
        $db_grp = new group($this->usr, values::PI_ID);
        $db_grp->set_name(groups::TN_READ);
        $grp->fill($db_grp, $this->usr);
        $this->assertSame(groups::TN_READ, $grp->name_given(), $test_name);

        $test_name = 'a group keeps its given name if the source has none';
        $grp->fill(new group($this->usr, values::PI_ID), $this->usr);
        $this->assertSame(groups::TN_READ, $grp->name_given(), $test_name);
    }

    /**
     * @return word the word mathematics of the system test user
     */
    private function word_math(): word
    {
        return CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
    }

    /**
     * @return source the source of the SI units of the system test user without url and description
     */
    private function source_sib(): source
    {
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        return $src;
    }

    /**
     * @return view the word view of the system test user without type, style and code id
     */
    private function view_word(): view
    {
        return CfgSandboxFixture::view($this->usr, views::WORD_ID, views::WORD_NAME);
    }

    /**
     * @return formula the formula that scales minutes to seconds without expression
     */
    private function formula_scale(): formula
    {
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        return $frm;
    }

}
