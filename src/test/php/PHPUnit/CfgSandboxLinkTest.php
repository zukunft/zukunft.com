<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSandboxLinkTest extends TestCase
{
    // the separator of the from, predicate and to id in the link id, which has no const
    private const string LINK_ID_SEP = '/';

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_add_link_change_refused(): void
    {
        $test_name = 'the refused change of a link is reported';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl->add_link_change_refused($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::LINK_CHANGE_REFUSED, $err_id, $test_name);

        $test_name = 'the refused change of a link without linked views stops the save';
        $msg = new user_message($usr);
        $mrl = new view_relation($usr);
        $mrl->add_link_change_refused($msg);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_from_empty(): void
    {
        $test_name = 'a link with a parent view has a from';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $this->assertFalse($mrl->from_empty(), $test_name);

        $test_name = 'a new link has no from';
        $mrl = new view_relation($usr);
        $this->assertTrue($mrl->from_empty(), $test_name);

        $test_name = 'a parent view without id and name is no from';
        $mrl->set_fob(new view($usr));
        $this->assertTrue($mrl->from_empty(), $test_name);
    }

    public function test_to_empty(): void
    {
        $test_name = 'a link with a child view has a to';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $this->assertFalse($mrl->to_empty(), $test_name);

        $test_name = 'a new link has no to';
        $mrl = new view_relation($usr);
        $this->assertTrue($mrl->to_empty(), $test_name);

        $test_name = 'a child view without id and name is no to';
        $mrl->set_tob(new view($usr));
        $this->assertTrue($mrl->to_empty(), $test_name);
    }

    public function test_from_id_or_name(): void
    {
        $test_name = 'the from of a link is the id of the parent view';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $from = $mrl->from_id_or_name();
        $this->assertSame(views::WORD_ID, $from, $test_name);

        $test_name = 'the from of a link to a parent view without id is its name';
        $msk = new view($usr);
        $msk->set_name(views::WORD_NAME);
        $mrl->set_fob($msk);
        $from = $mrl->from_id_or_name();
        $this->assertSame(views::WORD_NAME, $from, $test_name);

        $test_name = 'the from of a new link is the zero id';
        $mrl = new view_relation($usr);
        $from = $mrl->from_id_or_name();
        $this->assertSame(0, $from, $test_name);
    }

    public function test_to_id_or_name(): void
    {
        $test_name = 'the to of a link is the id of the child view';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $to = $mrl->to_id_or_name();
        $this->assertSame(views::TABLE_ID, $to, $test_name);

        $test_name = 'the to of a link to a child view without id is its name';
        $msk = new view($usr);
        $msk->set_name(views::TABLE_NAME);
        $mrl->set_tob($msk);
        $to = $mrl->to_id_or_name();
        $this->assertSame(views::TABLE_NAME, $to, $test_name);

        $test_name = 'the to of a new link is the zero id';
        $mrl = new view_relation($usr);
        $to = $mrl->to_id_or_name();
        $this->assertSame(0, $to, $test_name);
    }

    public function test_verb_empty(): void
    {
        $test_name = 'a triple without verb has no verb';
        $usr = CfgSandboxFixture::user();
        $trp = new triple($usr);
        $this->assertTrue($trp->verb_empty(), $test_name);

        $test_name = 'a triple with a verb has a verb';
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertFalse($trp->verb_empty(), $test_name);
    }

    public function test_needs_from_and_to(): void
    {
        $test_name = 'a view relation needs the parent and the child view';
        $usr = CfgSandboxFixture::user();
        $mrl = new view_relation($usr);
        $this->assertTrue($mrl->needs_from(), $test_name);
        $this->assertTrue($mrl->needs_to(), $test_name);

        $test_name = 'a triple with the verb per does not need a from e.g. per day';
        $trp = new triple($usr);
        $trp->set_verb(new verb(verbs::PER_ID, verbs::PER_NAME, verbs::PER));
        $this->assertFalse($trp->needs_from(), $test_name);

        $test_name = 'a ref has an external key instead of a to object';
        $ref = new ref($usr);
        $this->assertFalse($ref->needs_to(), $test_name);
    }

    public function test_is_link_field_changed(): void
    {
        $test_name = 'an update that writes another parent view into the link is a link change';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(view_relation_db::FLD_PARENT, null, null, null, '', views::TABLE_ID, views::WORD_ID);
        $this->assertTrue($mrl->is_link_field_changed($fvt_lst), $test_name);

        $test_name = 'an update of the description only is no link change';
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(fields::FLD_DESCRIPTION, views::TABLE_COM, null, views::WORD_COM);
        $this->assertFalse($mrl->is_link_field_changed($fvt_lst), $test_name);
    }

    public function test_is_link_obj(): void
    {
        $test_name = 'a triple links two phrases';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->is_link_obj(), $test_name);

        $test_name = 'a word links nothing';
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $this->assertFalse($wrd->is_link_obj(), $test_name);
    }

    public function test_is_link_type_obj(): void
    {
        $test_name = 'a view relation links two views with a relation type';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $this->assertTrue($mrl->is_link_type_obj(), $test_name);

        $test_name = 'a word has no link type';
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $this->assertFalse($wrd->is_link_type_obj(), $test_name);
    }

    public function test_is_to_link_key(): void
    {
        $test_name = 'the to phrase of a triple is part of what the triple links';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->is_to_link_key(), $test_name);

        $test_name = 'the external key of a ref is a value and not part of what the ref links';
        $ref = new ref($usr);
        $this->assertFalse($ref->is_to_link_key(), $test_name);
    }

    public function test_is_valid(): void
    {
        $test_name = 'a triple with id and name has been added to the database';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->is_valid(), $test_name);

        $test_name = 'a triple without id has not been added to the database';
        $trp = new triple($usr);
        $trp->set_name(triple_names::MATH_CONST);
        $this->assertFalse($trp->is_valid(), $test_name);
    }

    public function test_link_id(): void
    {
        $test_name = 'the link id of a view relation are the ids of the views and of the relation type';
        global $sys;
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $typ_id = $sys->typ_lst->mrl_typ->id(view_relation_types::DEFAULT);
        $exp = implode(self::LINK_ID_SEP, [views::WORD_ID, $typ_id, views::TABLE_ID]);
        $lnk_id = $mrl->link_id();
        $this->assertSame($exp, $lnk_id, $test_name);

        $test_name = 'a view relation without views has the zero id as from and to';
        $mrl = new view_relation(CfgSandboxFixture::user());
        $exp = implode(self::LINK_ID_SEP, [0, $typ_id, 0]);
        $lnk_id = $mrl->link_id();
        $this->assertSame($exp, $lnk_id, $test_name);
    }

    public function test_db_ready(): void
    {
        $test_name = 'a view relation of two saved views can be added to the database';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $mrl = CfgSandboxFixture::view_relation($usr);
        $this->assertTrue($mrl->db_ready($msg), $test_name);

        $test_name = 'a view relation without views cannot be added and the missing parent view is reported';
        $mrl = new view_relation($usr);
        $is_ready = $mrl->db_ready($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::FROM_MISSING, $err_id, $test_name);
    }

    public function test_msg_id_already_used(): void
    {
        $test_name = 'the text for a link that already exists names the from and the to phrase';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $txt = $trp->msg_id_already_used();
        $this->assertStringContainsString(word_names::CONST_NAME, $txt, $test_name);
        $this->assertStringContainsString(words::MATH, $txt, $test_name);

        $test_name = 'the text for a ref that already exists names the external key instead of a to object';
        $ref = new ref($usr);
        $ref->set_external_key(refs::MATH_KEY);
        $txt = $ref->msg_id_already_used();
        $this->assertStringContainsString(refs::MATH_KEY, $txt, $test_name);
    }

    public function test_id_used_msg(): void
    {
        $test_name = 'a link to the same views is reported as an existing link';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $msg = $mrl->id_used_msg($mrl);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::LINK_ALREADY_EXISTS, $err_id, $test_name);

        $test_name = 'a link without views to add is reported by the name of the existing link';
        $msg = $mrl->id_used_msg(new view_relation($usr));
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::NAME_ALREADY_EXISTS, $err_id, $test_name);
    }

    public function test_merged_info_message(): void
    {
        $test_name = 'the merge with the standard link of the same views is an info for the user';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $mrl = CfgSandboxFixture::view_relation($usr);
        $is_ok = $mrl->merged_info_message($mrl, $msg);
        $info_id = $msg->msg_var_lst[0][0];
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame(msg_id::MERGED_BY_LINK_WITH_STANDARD_OBJECT, $info_id, $test_name);

        $test_name = 'the merge info does not hide an earlier problem';
        $msg = new user_message($usr);
        $msg->add_id(msg_id::ID_AND_NAME_MISSING);
        $this->assertFalse($mrl->merged_info_message($mrl, $msg), $test_name);
    }

    public function test_set_link_objects(): void
    {
        $test_name = 'the views of a link are copied to another link';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl_new = new view_relation($usr);
        $mrl->set_link_objects($mrl_new);
        $from_id = $mrl_new->from_id();
        $to_id = $mrl_new->to_id();
        $this->assertSame(views::WORD_ID, $from_id, $test_name);
        $this->assertSame(views::TABLE_ID, $to_id, $test_name);

        $test_name = 'a link without views removes the views of the other link';
        $mrl = new view_relation($usr);
        $mrl->set_link_objects($mrl_new);
        $this->assertTrue($mrl_new->from_empty(), $test_name);
        $this->assertTrue($mrl_new->to_empty(), $test_name);
    }

    public function test_db_all_fields_link(): void
    {
        $test_name = 'the fields of a link are the id, the user and the linked views';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $fld_lst = $mrl->db_all_fields_link(new sql_type_list());
        $exp = [view_relation_db::FLD_ID, user_db::FLD_ID, view_relation_db::FLD_PARENT, view_relation_db::FLD_CHILD];
        $this->assertSame($exp, $fld_lst, $test_name);

        $test_name = 'the user row of a link never has the linked views, because they define the link';
        $fld_lst = $mrl->db_all_fields_link(new sql_type_list([sql_type::USER]));
        $this->assertSame([view_relation_db::FLD_ID, user_db::FLD_ID], $fld_lst, $test_name);
    }

    public function test_set_translation(): void
    {
        $test_name = 'the description of a link is set from the translation';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->description = views::TABLE_COM;
        $mrl->set_translation($trl);
        $this->assertSame(views::TABLE_COM, $mrl->description, $test_name);

        $test_name = 'a translation without description leaves the link without description';
        $mrl->set_translation(new translation(languages::TRANSLATE_ID));
        $this->assertNull($mrl->description, $test_name);
    }

    public function test_translation_from_row(): void
    {
        $test_name = 'the description of a link is read from the translation row';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $db_row = [language::FLD_ID => languages::TRANSLATE_ID, fields::FLD_DESCRIPTION => views::WORD_COM];
        $trl = $mrl->translation_from_row($db_row);
        $this->assertSame(languages::TRANSLATE_ID, $trl->lan_id, $test_name);
        $this->assertSame(views::WORD_COM, $trl->description, $test_name);

        $test_name = 'a translation row without description gives a translation without description';
        $db_row = [language::FLD_ID => languages::TRANSLATE_ID, fields::FLD_DESCRIPTION => null];
        $trl = $mrl->translation_from_row($db_row);
        $this->assertNull($trl->description, $test_name);
    }

    public function test_translation_db_fields(): void
    {
        $test_name = 'a link has no name, so only its description can be translated';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $fld_lst = $mrl->translation_db_fields();
        $this->assertSame([fields::FLD_DESCRIPTION], $fld_lst, $test_name);

        $test_name = 'the linked views are no text, so they are not translated';
        $fld_lst = $mrl->translation_db_fields();
        $this->assertNotContains(view_relation_db::FLD_PARENT, $fld_lst, $test_name);
    }

    public function test_is_link_changed(): void
    {
        $test_name = 'a triple with another from phrase than its database row is a link change';
        $usr = CfgSandboxFixture::user();
        $db_trp = CfgSandboxFixture::triple($usr);
        $trp = CfgSandboxFixture::triple($usr);
        $trp->set_from(CfgSandboxFixture::word($usr, word_names::PI_ID, word_names::PI)->phrase());
        $is_changed = $trp->is_link_changed($db_trp);
        $this->assertTrue($is_changed, $test_name);

        $test_name = 'a triple with the linked phrases of its database row is no link change';
        $trp = CfgSandboxFixture::triple($usr);
        $is_changed = $trp->is_link_changed($db_trp);
        $this->assertFalse($is_changed, $test_name);
    }

    public function test_db_fields_changed(): void
    {
        $test_name = 'the linked views of a new view relation are changed fields';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $mrl = CfgSandboxFixture::view_relation($usr);
        $fld_lst = $mrl->db_fields_changed(new view_relation($usr), $msg);
        $fld_names = $fld_lst->names();
        $this->assertSame([view_relation_db::FLD_PARENT, view_relation_db::FLD_CHILD], $fld_names, $test_name);

        $test_name = 'a view relation like its database row has no changed field';
        $fld_lst = $mrl->db_fields_changed(CfgSandboxFixture::view_relation($usr), $msg);
        $fld_names = $fld_lst->names();
        $this->assertSame([], $fld_names, $test_name);
    }

    public function test_load_standard_by_link(): void
    {
        $test_name = 'a reference has no standard by its linked objects and reports the missing overwrite';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $ref = new ref($usr);
        $ref->load_standard_by_link(words::MATH_ID, word_names::PI_ID, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::MISSING_OVERWRITE, $err_id, $test_name);
        $msg->reset();

        $test_name = 'a reference loads no standard by its linked objects';
        $is_loaded = $ref->load_standard_by_link(words::MATH_ID, word_names::PI_ID, $msg);
        $this->assertFalse($is_loaded, $test_name);
    }

    public function test_load_standard_by_type_link(): void
    {
        $test_name = 'a view relation has no standard by its type and views and reports the missing overwrite';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl->load_standard_by_type_link(views::WORD_ID, view_relation_types::ADD_ID, views::TABLE_ID, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::MISSING_OVERWRITE, $err_id, $test_name);
        $msg->reset();

        $test_name = 'a view relation loads no standard by its type and views';
        $is_loaded = $mrl->load_standard_by_type_link(
            views::WORD_ID, view_relation_types::ADD_ID, views::TABLE_ID, $msg);
        $this->assertFalse($is_loaded, $test_name);
    }

}
