<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_db;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_code_id;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_typed;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_db;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the row_mapper_sandbox of each backend class that declares one and the user and standard share and protection mapper
 */
final class CfgRowMapperSandboxTest extends TestCase
{

    private mixed $previous_sys = null;
    private mixed $previous_mtr = null;

    protected function setUp(): void
    {
        global $sys, $mtr;
        $this->previous_sys = $sys ?? null;
        $this->previous_mtr = $mtr ?? null;
        CfgSandboxFixture::set_system_cache();
        // the message of a row without id names the class in the user language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $sys, $mtr;
        $sys = $this->previous_sys;
        $mtr = $this->previous_mtr;
    }

    public function test_row_mapper_sandbox(): void
    {
        $test_name = 'a sandbox row sets the id, the owner and the share';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $sbx = $this->sandbox($usr);
        $shr_id = $sys->typ_lst->shr_typ->id(share_types::PERSONAL);
        $db_row = [
            word_fields::FLD_ID => words::MATH_ID,
            user_db::FLD_ID => users::SYSTEM_ID,
            fields::FLD_SHARE => $shr_id,
        ];
        // the id field of a child, because the sandbox itself has no table
        $mapped = $sbx->row_mapper_sandbox($db_row, $msg, false, true, word_fields::FLD_ID);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(words::MATH_ID, $sbx->id(), $test_name);
        $this->assertSame(users::SYSTEM_ID, $sbx->owner_id(), $test_name);
        $this->assertSame($shr_id, $sbx->share_id(), $test_name);

        $test_name = 'a missing sandbox row is not mapped';
        $mapped = $sbx->row_mapper_sandbox(null, $msg, false, true, word_fields::FLD_ID);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $sbx->id(), $test_name);
    }

    public function test_row_mapper_sandbox_named(): void
    {
        $test_name = 'a named sandbox row sets the name';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $sbx = $this->sandbox_named($usr);
        $db_row = [word_fields::FLD_ID => words::MATH_ID, word_fields::FLD_NAME => words::MATH];
        $mapped = $sbx->row_mapper_sandbox($db_row, $msg, false, true, word_fields::FLD_ID, word_fields::FLD_NAME);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(words::MATH, $sbx->name(), $test_name);

        $test_name = 'a missing named sandbox row is not mapped';
        $mapped = $sbx->row_mapper_sandbox(null, $msg, false, true, word_fields::FLD_ID, word_fields::FLD_NAME);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $sbx->id(), $test_name);
    }

    public function test_row_mapper_sandbox_typed(): void
    {
        $test_name = 'a typed sandbox row sets the type';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $sbx = $this->sandbox_typed($usr);
        $db_row = [word_fields::FLD_ID => words::MATH_ID, phrase::FLD_TYPE => phrase_types::MEASURE_ID];
        $mapped = $sbx->row_mapper_sandbox($db_row, $msg, false, true, word_fields::FLD_ID, '', phrase::FLD_TYPE);
        $typ_id = $sbx->type_id($msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'a missing typed sandbox row is not mapped';
        $mapped = $sbx->row_mapper_sandbox(null, $msg, false, true, word_fields::FLD_ID, '', phrase::FLD_TYPE);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $sbx->id(), $test_name);
    }

    public function test_row_mapper_sandbox_code_id(): void
    {
        $test_name = 'a sandbox row with a code id sets the code id';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $sbx = $this->sandbox_code_id($usr);
        $db_row = [view_fields::FLD_ID => views::START_ID, fields::FLD_CODE_ID => views::START_CODE];
        $mapped = $sbx->row_mapper_sandbox($db_row, $msg, false, true, view_fields::FLD_ID);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(views::START_CODE, $sbx->get_code_id(), $test_name);

        $test_name = 'a missing sandbox row with a code id is not mapped';
        $mapped = $sbx->row_mapper_sandbox(null, $msg, false, true, view_fields::FLD_ID);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $sbx->id(), $test_name);
    }

    public function test_row_mapper_sandbox_link_named(): void
    {
        $test_name = 'a named link row sets the name';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $sbx = $this->sandbox_link_named($usr);
        $db_row = [
            triple_fields::FLD_ID => triple_names::MATH_CONST_ID,
            triple_fields::FLD_NAME => triple_names::MATH_CONST,
        ];
        $mapped = $sbx->row_mapper_sandbox($db_row, $msg, false, true, triple_fields::FLD_ID, triple_fields::FLD_NAME);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(triple_names::MATH_CONST, $sbx->name(), $test_name);

        $test_name = 'a missing named link row is not mapped';
        $mapped = $sbx->row_mapper_sandbox(null, $msg, false, true, triple_fields::FLD_ID, triple_fields::FLD_NAME);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $sbx->id(), $test_name);
    }

    public function test_row_mapper_sandbox_word(): void
    {
        $test_name = 'a word row sets the plural';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = new word($usr);
        $db_row = [
            word_fields::FLD_ID => words::MATH_ID,
            word_fields::FLD_NAME => words::MATH,
            word_fields::FLD_PLURAL => word_names::MATH_PLURAL,
        ];
        $mapped = $wrd->row_mapper_sandbox($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(word_names::MATH_PLURAL, $wrd->plural, $test_name);

        $test_name = 'a missing word row is not mapped';
        $mapped = $wrd->row_mapper_sandbox(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $wrd->id(), $test_name);
    }

    public function test_row_mapper_sandbox_element(): void
    {
        $test_name = 'an element row of the own user sets the id';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $elm = new element($usr);
        $db_row = [element_db::FLD_ID => 1, user_db::FLD_ID => users::SYSTEM_TEST_ID];
        $mapped = $elm->row_mapper_sandbox($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(1, $elm->id(), $test_name);

        $test_name = 'a missing element row is not mapped';
        $mapped = $elm->row_mapper_sandbox(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $elm->id(), $test_name);
    }

    public function test_row_mapper_sandbox_view(): void
    {
        $test_name = 'a view row sets the style';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $msk = new view($usr);
        $db_row = [
            view_fields::FLD_ID => views::WORD_ID,
            view_fields::FLD_NAME => views::WORD_NAME,
            fields::FLD_STYLE => view_styles::COL_SM_4_ID,
        ];
        $mapped = $msk->row_mapper_sandbox($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(view_styles::COL_SM_4_ID, $msk->get_style_id(), $test_name);

        $test_name = 'a missing view row is not mapped';
        $mapped = $msk->row_mapper_sandbox(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $msk->id(), $test_name);
    }

    public function test_row_mapper_sandbox_view_relation(): void
    {
        $test_name = 'a view relation row sets the child view and the type of the relation';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $mrl = new view_relation($usr);
        $db_row = [
            view_relation_db::FLD_ID => 1,
            view_relation_db::FLD_PARENT => views::WORD_ID,
            view_relation_db::FLD_CHILD => views::TABLE_ID,
            view_relation_type::FLD_ID => view_relation_types::ADD_ID,
            view_relation_db::FLD_START_POS => 1,
            fields::FLD_DESCRIPTION => null,
        ];
        $mapped = $mrl->row_mapper_sandbox($db_row, $msg);
        $cld_id = $mrl->child()->id();
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(views::TABLE_ID, $cld_id, $test_name);
        $this->assertSame(view_relation_types::ADD_ID, $mrl->predicate_id(), $test_name);

        $test_name = 'a missing view relation row is not mapped';
        $mapped = $mrl->row_mapper_sandbox(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $mrl->id(), $test_name);
    }

    public function test_row_mapper_sandbox_component_link(): void
    {
        $test_name = 'a component link row sets the view and the component';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $cmp_lnk = new component_link($usr);
        $db_row = [
            component_link::FLD_ID => 1,
            view_fields::FLD_ID => views::WORD_ID,
            component::FLD_ID => components::WORD_ID,
            component_link::FLD_ORDER_NBR => 1,
            component_link::FLD_POS_TYPE => position_types::BELOW_ID,
            fields::FLD_STYLE => null,
        ];
        $mapped = $cmp_lnk->row_mapper_sandbox($db_row, $msg);
        $msk_id = $cmp_lnk->get_view()->id();
        $cmp_id = $cmp_lnk->get_component()->id();
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(views::WORD_ID, $msk_id, $test_name);
        $this->assertSame(components::WORD_ID, $cmp_id, $test_name);

        $test_name = 'a missing component link row is not mapped';
        $mapped = $cmp_lnk->row_mapper_sandbox(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $cmp_lnk->id(), $test_name);
    }

    public function test_row_mapper_usr(): void
    {
        $test_name = 'the share and the protection of the user row of a word are set';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = new word($usr);
        $shr_id = $sys->typ_lst->shr_typ->id(share_types::PERSONAL);
        $db_row = [fields::FLD_SHARE => $shr_id, fields::FLD_PROTECT => protection_types::ADMIN_ID];
        $wrd->row_mapper_usr($db_row, $msg);
        $this->assertSame($shr_id, $wrd->share_id(), $test_name);
        $this->assertSame(protection_types::ADMIN_ID, $wrd->protection_id(), $test_name);

        $test_name = 'a user row of a word without share and protection keeps both unset';
        $wrd = new word($usr);
        $wrd->row_mapper_usr([], $msg);
        $this->assertNull($wrd->share_id(), $test_name);
        $this->assertNull($wrd->protection_id(), $test_name);
    }

    public function test_row_mapper_std(): void
    {
        $test_name = 'the standard row of a word is public and not protected';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = new word($usr);
        $wrd->row_mapper_std($msg);
        $this->assertSame(share_types::PUBLIC_ID, $wrd->share_id(), $test_name);
        $this->assertSame(protection_types::NO_PROTECT_ID, $wrd->protection_id(), $test_name);

        $test_name = 'the standard row of a word does not keep the protection of the user';
        $wrd->set_protection(protection_types::ADMIN);
        $wrd->row_mapper_std($msg);
        $this->assertSame(protection_types::NO_PROTECT_ID, $wrd->protection_id(), $test_name);

        $test_name = 'the standard row of a value is public and not protected';
        $val = new value($usr);
        $val->row_mapper_std($msg);
        $this->assertSame(share_types::PUBLIC_ID, $val->share_id(), $test_name);
        $this->assertSame(protection_types::NO_PROTECT_ID, $val->protection_id(), $test_name);

        $test_name = 'the standard row of a value does not keep the protection of the user';
        $val->set_protection_by_code_id(protection_types::ADMIN);
        $val->row_mapper_std($msg);
        $this->assertSame(protection_types::NO_PROTECT_ID, $val->protection_id(), $test_name);
    }

    /**
     * @param user $usr the user who has created the object
     * @return sandbox the base of all user sandbox objects, which only the row mapper of its child uses
     */
    private function sandbox(user $usr): sandbox
    {
        return new sandbox($usr);
    }

    /**
     * @param user $usr the user who has created the object
     * @return sandbox_named the base of the named user sandbox objects e.g. of a word
     */
    private function sandbox_named(user $usr): sandbox_named
    {
        return new sandbox_named($usr);
    }

    /**
     * @param user $usr the user who has created the object
     * @return sandbox_typed the base of the named user sandbox objects with a type e.g. of a word
     */
    private function sandbox_typed(user $usr): sandbox_typed
    {
        return new sandbox_typed($usr);
    }

    /**
     * @param user $usr the user who has created the object
     * @return sandbox_code_id the base of the typed user sandbox objects with a code id e.g. of a view
     */
    private function sandbox_code_id(user $usr): sandbox_code_id
    {
        return new sandbox_code_id($usr);
    }

    /**
     * @param user $usr the user who has created the object
     * @return sandbox_link_named the base of the named links e.g. of a triple
     */
    private function sandbox_link_named(user $usr): sandbox_link_named
    {
        return new sandbox_link_named($usr);
    }

}
