<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\ip_ranges;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgDiffMsgTest extends TestCase
{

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

    public function test_db_object_seq_id_diff_msg(): void
    {
        $test_name = 'the difference of two types names the id of the other type';
        $typ = new type_object(phrase_types::MEASURE, phrase_types::MEASURE_NAME);
        $typ_obj = new type_object(phrase_types::MEASURE, phrase_types::MEASURE_NAME, null, phrase_types::MEASURE_ID);
        $msg = $typ->diff_msg($typ_obj);
        $this->assertStringContainsString((string)phrase_types::MEASURE_ID, $msg->text(), $test_name);

        $test_name = 'two types with the same id have no difference';
        $msg = $typ_obj->diff_msg($typ_obj);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_db_object_seq_id_user_diff_msg(): void
    {
        $test_name = 'the difference of two jobs names the user of the other job';
        $job = new job($this->usr);
        $job_db = new job(CfgSandboxFixture::user_dev());
        $msg = $job->diff_msg($job_db);
        $this->assertStringContainsString(users::DEV_NAME, $msg->text(), $test_name);

        $test_name = 'two jobs of the same user have no difference';
        $msg = $job->diff_msg(new job($this->usr));
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_diff_msg(): void
    {
        $test_name = 'the difference of two words names the share type of the other word';
        $wrd = $this->word_math();
        $wrd_db = $this->word_math();
        $wrd_db->set_share(share_types::PERSONAL);
        $msg = $wrd->diff_msg($wrd_db);
        $this->assertStringContainsString(share_types::PERSONAL_NAME, $msg->text(), $test_name);

        $test_name = 'two words with the same share type have no difference';
        $wrd = $this->word_math();
        $msg = $wrd->diff_msg($this->word_math());
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_named_diff_msg(): void
    {
        $test_name = 'the difference of two sources names the description of the other source';
        $src = $this->source_sib();
        $src->set_description(sources::BFS_COM);
        $src_db = $this->source_sib();
        $src_db->set_description(sources::SIB_COM);
        $msg = $src->diff_msg($src_db);
        $this->assertStringContainsString(sources::SIB_COM, $msg->text(), $test_name);

        $test_name = 'two sources with the same name and description have no difference';
        $msg = $src_db->diff_msg($src_db);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_typed_diff_msg(): void
    {
        $test_name = 'the difference of two views names the type of the other view';
        $typ_msg = new user_message($this->usr);
        $msk = $this->view_word();
        $msk_db = $this->view_word();
        $msk_db->set_type(view_types::DEFAULT, $typ_msg);
        $msg = $msk->diff_msg($msk_db);
        $this->assertStringContainsString(view_types::DEFAULT_NAME, $msg->text(), $test_name);

        $test_name = 'two views of the same type have no difference';
        $msg = $msk_db->diff_msg($msk_db);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_code_id_diff_msg(): void
    {
        $test_name = 'the difference of two views names the code id of the other view';
        $msk = $this->view_word();
        $msk->set_code_id_db(views::TABLE);
        $msk_db = $this->view_word();
        $msk_db->set_code_id_db(views::WORD);
        $msg = $msk->diff_msg($msk_db);
        $this->assertStringContainsString(views::WORD, $msg->text(), $test_name);

        $test_name = 'two views with the same code id have no difference';
        $msg = $msk_db->diff_msg($msk_db);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_link_diff_msg(): void
    {
        $test_name = 'the difference of two view relations names the to field';
        $mrl = CfgSandboxFixture::view_relation($this->usr);
        $mrl_new = CfgSandboxFixture::view_relation($this->usr);
        $mrl_new->set_tob(CfgSandboxFixture::view($this->usr, views::START_ID, views::START_NAME));
        $msg = $mrl->diff_msg($mrl_new);
        $this->assertStringContainsString(sandbox_link::FLD_TO, $msg->text(), $test_name);

        $test_name = 'two view relations of the same views have no difference';
        $msg = $mrl->diff_msg(CfgSandboxFixture::view_relation($this->usr));
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_link_named_diff_msg(): void
    {
        $test_name = 'the difference of two triples names the description of the other triple';
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->set_description(triple_names::PI_COM);
        $db_trp = CfgSandboxFixture::triple($this->usr);
        $db_trp->set_description(triple_names::MATH_CONST_COM);
        $msg = $trp->diff_msg($db_trp);
        $this->assertStringContainsString(triple_names::MATH_CONST_COM, $msg->text(), $test_name);

        $test_name = 'two triples with the same name and description have no difference';
        $msg = $db_trp->diff_msg($db_trp);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_word_diff_msg(): void
    {
        $test_name = 'the difference of two words names the plural of the other word';
        $wrd = CfgSandboxFixture::word($this->usr, word_names::TEST_ADD_ID, word_names::TEST_ADD);
        $wrd->plural = word_names::TEST_ADD;
        $wrd_db = CfgSandboxFixture::word($this->usr, word_names::TEST_ADD_ID, word_names::TEST_ADD);
        $wrd_db->plural = word_names::TEST_ADD_PLURAL;
        $msg = $wrd->diff_msg($wrd_db);
        $this->assertStringContainsString(word_names::TEST_ADD_PLURAL, $msg->text(), $test_name);

        $test_name = 'two words with the same plural have no difference';
        $msg = $wrd_db->diff_msg($wrd_db);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_ref_diff_msg(): void
    {
        $test_name = 'the difference of two refs names the external key of the other ref';
        $ref = new ref($this->usr);
        $ref->set_external_key(refs::MATH_KEY);
        $ref_in = new ref($this->usr);
        $ref_in->set_external_key(refs::PI_KEY);
        $msg = $ref->diff_msg($ref_in);
        $this->assertStringContainsString(refs::PI_KEY, $msg->text(), $test_name);

        $test_name = 'two refs with the same external key have no difference';
        $msg = $ref_in->diff_msg($ref_in);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_source_diff_msg(): void
    {
        $test_name = 'the difference of two sources names the url of the other source';
        $src = $this->source_sib();
        $src->url = sources::BFS_ULR;
        $src_db = $this->source_sib();
        $src_db->url = sources::SIB_URL;
        $msg = $src->diff_msg($src_db);
        $this->assertStringContainsString(sources::SIB_URL, $msg->text(), $test_name);

        $test_name = 'two sources with the same url have no difference';
        $msg = $src_db->diff_msg($src_db);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_view_diff_msg(): void
    {
        $test_name = 'the difference of two views names the style field';
        $msk = $this->view_word();
        $msk->set_style_by_id(view_styles::COL_SM_8_ID);
        $msk_db = $this->view_word();
        $msk_db->set_style_by_id(view_styles::COL_SM_4_ID);
        $msg = $msk->diff_msg($msk_db);
        $this->assertStringContainsString(fields::FLD_STYLE, $msg->text(), $test_name);

        $test_name = 'two views with the same style have no difference';
        $msg = $msk_db->diff_msg($msk_db);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_component_diff_msg(): void
    {
        $test_name = 'the difference of two components names the row phrase field';
        $cmp = $this->component_word();
        $cmp_in = $this->component_word();
        $cmp_in->row_phrase = $this->word_math()->phrase();
        $msg = $cmp->diff_msg($cmp_in);
        $this->assertStringContainsString(component_fields::FLD_ROW_PHRASE, $msg->text(), $test_name);

        $test_name = 'two components with the same row phrase have no difference';
        $msg = $cmp_in->diff_msg($cmp_in);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_formula_map_diff_msg(): void
    {
        $test_name = 'the difference of two formulas names the latex of the other formula';
        $frm = $this->formula_scale();
        $frm->latex = formula_names::SCALE_TO_SEC_LATEX_NUMBER;
        $frm_in = $this->formula_scale();
        $frm_in->latex = formula_names::SCALE_TO_SEC_LATEX;
        $msg = $frm->diff_msg($frm_in);
        $this->assertStringContainsString(formula_names::SCALE_TO_SEC_LATEX, $msg->text(), $test_name);

        $test_name = 'two formulas with the same latex have no difference';
        $msg = $frm_in->diff_msg($frm_in);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_ip_range_diff_msg(): void
    {
        $test_name = 'the difference of two ip ranges names the start of the other range';
        $ipr = new ip_range();
        $ipr->from = ip_ranges::TEST_START;
        $ip_range = new ip_range();
        $ip_range->from = ip_ranges::TEST_IMPORT;
        $msg = $ipr->diff_msg($ip_range);
        $this->assertStringContainsString(ip_ranges::TEST_IMPORT, $msg->text(), $test_name);

        $test_name = 'two ip ranges with the same start have no difference';
        $msg = $ipr->diff_msg($ipr);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_data_object_diff_msg(): void
    {
        $test_name = 'the difference of two data objects names the missing word';
        $dto_msg = new user_message($this->usr);
        $dto = new data_object($this->usr);
        $dto->add_word($this->word_math(), $dto_msg);
        $msg = $dto->diff_msg(new data_object($this->usr));
        $this->assertStringContainsString(words::MATH, $msg->text(), $test_name);

        $test_name = 'two data objects with the same words have no difference';
        $msg = $dto->diff_msg($dto);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_list_named_diff_msg(): void
    {
        $test_name = 'the difference of two word lists names the missing word';
        $wrd_lst = new word_list($this->usr);
        $wrd_lst->add($this->word_math());
        $msg = $wrd_lst->diff_msg(new word_list($this->usr));
        $this->assertStringContainsString(words::MATH, $msg->text(), $test_name);

        $test_name = 'two word lists with the same words have no difference';
        $msg = $wrd_lst->diff_msg($wrd_lst);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_triple_list_diff_msg(): void
    {
        $test_name = 'the difference of two triple lists names the missing triple';
        $trp_lst = new triple_list($this->usr);
        $trp_lst->add(CfgSandboxFixture::triple($this->usr));
        $msg = $trp_lst->diff_msg(new triple_list($this->usr));
        $this->assertStringContainsString(verbs::PART_NAME, $msg->text(), $test_name);

        $test_name = 'two triple lists with the same triples have no difference';
        $msg = $trp_lst->diff_msg($trp_lst);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_value_list_diff_msg(): void
    {
        $test_name = 'the difference of two value lists names the missing value';
        $val_lst = new value_list($this->usr);
        $val_lst->add($this->value_pi(values::SPEED_OF_LIGHT));
        $msg = $val_lst->diff_msg(new value_list($this->usr));
        $this->assertStringContainsString((string)values::SPEED_OF_LIGHT, $msg->text(), $test_name);

        $test_name = 'two value lists with the same values have no difference';
        $msg = $val_lst->diff_msg($val_lst);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_result_list_diff_msg(): void
    {
        $test_name = 'the difference of two result lists names the missing result';
        $res_lst = new result_list($this->usr);
        $res_lst->add($this->result_pi(values::SPEED_OF_LIGHT));
        $msg = $res_lst->diff_msg(new result_list($this->usr));
        $this->assertStringContainsString((string)values::SPEED_OF_LIGHT, $msg->text(), $test_name);

        $test_name = 'two result lists with the same results have no difference';
        $msg = $res_lst->diff_msg($res_lst);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_db_object_multi_diff_msg(): void
    {
        $test_name = 'the difference of two groups names the id of the other group';
        $grp = new group($this->usr, values::PI_ID);
        $msg = $grp->diff_msg(new group($this->usr, values::E_ID));
        $this->assertStringContainsString((string)values::E_ID, $msg->text(), $test_name);

        $test_name = 'two groups with the same id have no difference';
        $msg = $grp->diff_msg(new group($this->usr, values::PI_ID));
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_db_object_multi_user_diff_msg(): void
    {
        $test_name = 'the difference of two groups names the user of the other group';
        $grp = new group($this->usr, values::PI_ID);
        $msg = $grp->diff_msg(new group(CfgSandboxFixture::user_dev(), values::PI_ID));
        $this->assertStringContainsString(users::DEV_NAME, $msg->text(), $test_name);

        $test_name = 'two groups of the same user have no difference';
        $msg = $grp->diff_msg($grp);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_multi_diff_msg(): void
    {
        $test_name = 'the difference of two groups names the protection of the other group';
        $grp = new group($this->usr, values::PI_ID);
        $db_grp = new group($this->usr, values::PI_ID);
        $db_grp->set_protection_by_code_id(protection_types::ADMIN);
        $msg = $grp->diff_msg($db_grp);
        $this->assertStringContainsString(protection_types::ADMIN_NAME, $msg->text(), $test_name);

        $test_name = 'two groups with the same protection have no difference';
        $msg = $db_grp->diff_msg($db_grp);
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_sandbox_value_diff_msg(): void
    {
        $test_name = 'the difference of two results names the number of the other result';
        $res = $this->result_pi(values::SPEED_OF_LIGHT);
        $msg = $res->diff_msg($this->result_pi(values::TRANSITION_OF_CS));
        $this->assertStringContainsString((string)values::TRANSITION_OF_CS, $msg->text(), $test_name);

        $test_name = 'two results with the same number have no difference';
        $msg = $res->diff_msg($this->result_pi(values::SPEED_OF_LIGHT));
        $this->assertSame('', $msg->text(), $test_name);
    }

    public function test_value_base_diff_msg(): void
    {
        $test_name = 'the difference of two values names the source of the other value';
        $val = $this->value_pi(values::SPEED_OF_LIGHT);
        $val->set_source($this->source_sib());
        $val_db = $this->value_pi(values::SPEED_OF_LIGHT);
        $val_db->set_source($this->source_bfs());
        $msg = $val->diff_msg($val_db);
        $this->assertStringContainsString(sources::BFS, $msg->text(), $test_name);

        $test_name = 'two values with the same source have no difference';
        $msg = $val_db->diff_msg($val_db);
        $this->assertSame('', $msg->text(), $test_name);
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
     * @return source the Swiss statistical office as a source of the system test user
     */
    private function source_bfs(): source
    {
        $src = new source($this->usr);
        $src->set(sources::BFS_ID, sources::BFS);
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
     * @return component the word component of the system test user without row phrase
     */
    private function component_word(): component
    {
        $cmp = new component($this->usr);
        $cmp->set(components::WORD_ID, components::WORD_NAME);
        return $cmp;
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

    /**
     * @param float $number the number of the value
     * @return value the value of the group of the pi value with the given number
     */
    private function value_pi(float $number): value
    {
        return new value($this->usr, $number, new group($this->usr, values::PI_ID));
    }

    /**
     * @param float $number the number of the result
     * @return result the result of the group of the pi value with the given number
     */
    private function result_pi(float $number): result
    {
        $res = new result($this->usr);
        $res->set_grp(new group($this->usr, values::PI_ID));
        $res->set_value($number);
        return $res;
    }

}
