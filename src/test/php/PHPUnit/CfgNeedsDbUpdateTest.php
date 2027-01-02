<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\ip_ranges;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgNeedsDbUpdateTest extends TestCase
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

    public function test_sandbox_needs_db_update(): void
    {
        $test_name = 'a source with another share type than the db row needs an update';
        $msg = new user_message($this->usr);
        $src = $this->source_sib();
        $src->set_share(share_types::PERSONAL);
        $src_db = $this->source_sib();
        $this->assertTrue($src->needs_db_update($src_db, $msg), $test_name);

        $test_name = 'a source with the share type of the db row needs no update';
        $src_db->set_share(share_types::PERSONAL);
        $this->assertFalse($src->needs_db_update($src_db, $msg), $test_name);
    }

    public function test_sandbox_named_needs_db_update(): void
    {
        $test_name = 'a source with another description than the db row needs an update';
        $msg = new user_message($this->usr);
        $src = $this->source_sib();
        $src->set_description(sources::SIB_COM);
        $src_db = $this->source_sib();
        $this->assertTrue($src->needs_db_update($src_db, $msg), $test_name);

        $test_name = 'a source with the description of the db row needs no update';
        $src_db->set_description(sources::SIB_COM);
        $this->assertFalse($src->needs_db_update($src_db, $msg), $test_name);
    }

    public function test_sandbox_typed_needs_db_update(): void
    {
        $test_name = 'a view with another type than the db row needs an update';
        $msg = new user_message($this->usr);
        $msk = $this->view_word();
        $msk->set_type(view_types::DEFAULT, $msg);
        $msk_db = $this->view_word();
        $this->assertTrue($msk->needs_db_update($msk_db, $msg), $test_name);

        $test_name = 'a view with the type of the db row needs no update';
        $msk_db->set_type(view_types::DEFAULT, $msg);
        $this->assertFalse($msk->needs_db_update($msk_db, $msg), $test_name);
    }

    public function test_sandbox_code_id_needs_db_update(): void
    {
        $test_name = 'a view with another code id than the db row needs an update';
        $msg = new user_message($this->usr);
        $msk = $this->view_word();
        $msk->set_code_id_db(views::WORD);
        $msk_db = $this->view_word();
        $this->assertTrue($msk->needs_db_update($msk_db, $msg), $test_name);

        $test_name = 'a view with the code id of the db row needs no update';
        $msk_db->set_code_id_db(views::WORD);
        $this->assertFalse($msk->needs_db_update($msk_db, $msg), $test_name);
    }

    public function test_sandbox_link_needs_db_update(): void
    {
        $test_name = 'a view relation to another view than the db row needs an update';
        $msg = new user_message($this->usr);
        $mrl = CfgSandboxFixture::view_relation($this->usr);
        $mrl_new = CfgSandboxFixture::view_relation($this->usr);
        $mrl_new->set_tob(CfgSandboxFixture::view($this->usr, views::START_ID, views::START_NAME));
        $this->assertTrue($mrl_new->needs_db_update($mrl, $msg), $test_name);

        $test_name = 'a view relation of the views of the db row needs no update';
        $mrl_in = CfgSandboxFixture::view_relation($this->usr);
        $this->assertFalse($mrl_in->needs_db_update($mrl, $msg), $test_name);
    }

    public function test_sandbox_link_named_needs_db_update(): void
    {
        $test_name = 'a triple with another description than the db row needs an update';
        $msg = new user_message($this->usr);
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->set_description(triple_names::MATH_CONST_COM);
        $db_trp = CfgSandboxFixture::triple($this->usr);
        $this->assertTrue($trp->needs_db_update($db_trp, $msg), $test_name);

        $test_name = 'a triple with the description of the db row needs no update';
        $db_trp->set_description(triple_names::MATH_CONST_COM);
        $this->assertFalse($trp->needs_db_update($db_trp, $msg), $test_name);
    }

    public function test_source_needs_db_update(): void
    {
        $test_name = 'a source with another doi than the db row needs an update';
        $msg = new user_message($this->usr);
        $src = $this->source_sib();
        $src->doi = sources::TEST_DOI;
        $src_db = $this->source_sib();
        $this->assertTrue($src->needs_db_update($src_db, $msg), $test_name);

        $test_name = 'a source with the doi of the db row needs no update';
        $src_db->doi = sources::TEST_DOI;
        $this->assertFalse($src->needs_db_update($src_db, $msg), $test_name);
    }

    public function test_view_needs_db_update(): void
    {
        $test_name = 'a view with another style than the db row needs an update';
        $msg = new user_message($this->usr);
        $msk = $this->view_word();
        $msk->set_style_by_id(view_styles::COL_SM_4_ID);
        $msk_db = $this->view_word();
        $this->assertTrue($msk->needs_db_update($msk_db, $msg), $test_name);

        $test_name = 'a view with the style of the db row needs no update';
        $msk_db->set_style_by_id(view_styles::COL_SM_4_ID);
        $this->assertFalse($msk->needs_db_update($msk_db, $msg), $test_name);
    }

    public function test_component_needs_db_update(): void
    {
        $test_name = 'a component with another formula than the db row needs an update';
        $msg = new user_message($this->usr);
        $cmp = $this->component_word();
        $cmp->set_formula($this->formula_scale());
        $cmp_in = $this->component_word();
        $this->assertTrue($cmp->needs_db_update($cmp_in, $msg), $test_name);

        $test_name = 'a component with the formula of the db row needs no update';
        $cmp_in->set_formula($this->formula_scale());
        $this->assertFalse($cmp->needs_db_update($cmp_in, $msg), $test_name);
    }

    public function test_formula_map_needs_db_update(): void
    {
        $test_name = 'a formula with another latex than the db row needs an update';
        $msg = new user_message($this->usr);
        $frm = $this->formula_scale();
        $frm->latex = formula_names::SCALE_TO_SEC_LATEX;
        $frm_in = $this->formula_scale();
        $this->assertTrue($frm->needs_db_update($frm_in, $msg), $test_name);

        $test_name = 'a formula with the latex of the db row needs no update';
        $frm_in->latex = formula_names::SCALE_TO_SEC_LATEX;
        $this->assertFalse($frm->needs_db_update($frm_in, $msg), $test_name);
    }

    public function test_ip_range_needs_db_update(): void
    {
        $test_name = 'an ip range with another start than the db row needs an update';
        $msg = new user_message($this->usr);
        $ipr = new ip_range();
        $ipr->from = ip_ranges::TEST_START;
        $ip_range = new ip_range();
        $ip_range->from = ip_ranges::TEST_IMPORT;
        $this->assertTrue($ipr->needs_db_update($ip_range, $msg), $test_name);

        $test_name = 'an ip range with the start of the db row needs no update';
        $ip_range->from = ip_ranges::TEST_START;
        $this->assertFalse($ipr->needs_db_update($ip_range, $msg), $test_name);
    }

    public function test_phrase_needs_db_update(): void
    {
        $test_name = 'a word phrase with another plural than the db row needs an update';
        $msg = new user_message($this->usr);
        $wrd = $this->word_math();
        $wrd->plural = word_names::MATH_PLURAL;
        $phr = $wrd->phrase();
        $wrd_db = $this->word_math();
        $this->assertTrue($phr->needs_db_update($wrd_db->phrase(), $msg), $test_name);

        $test_name = 'a word phrase with the plural of the db row needs no update';
        $wrd_db->plural = word_names::MATH_PLURAL;
        $this->assertFalse($phr->needs_db_update($wrd_db->phrase(), $msg), $test_name);
    }

    public function test_term_needs_db_update(): void
    {
        $test_name = 'a word term with another plural than the db row needs an update';
        $msg = new user_message($this->usr);
        $wrd = $this->word_math();
        $wrd->plural = word_names::MATH_PLURAL;
        $trm = new term($wrd);
        $wrd_db = $this->word_math();
        $db_trm = new term($wrd_db);
        $this->assertTrue($trm->needs_db_update($db_trm, $msg), $test_name);

        $test_name = 'a word term with the plural of the db row needs no update';
        $wrd_db->plural = word_names::MATH_PLURAL;
        $this->assertFalse($trm->needs_db_update($db_trm, $msg), $test_name);
    }

    /**
     * @return word the word mathematics of the system test user without plural
     */
    private function word_math(): word
    {
        return CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
    }

    /**
     * @return source the source of the SI units of the system test user without share type, description and doi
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
     * @return component the word component of the system test user without formula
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

}
