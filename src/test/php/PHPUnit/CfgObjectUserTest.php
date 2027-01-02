<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\export\xml;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_sys_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the user of the backend objects and the functions that depend on the owner, tested once per declaring class
 */
final class CfgObjectUserTest extends TestCase
{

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

    public function test_user_of_system_objects(): void
    {
        $test_name = 'the user set is the user of the system log list';
        $usr = CfgSandboxFixture::user_dev();
        $log_lst = new sys_log_list();
        $log_lst->set_user($usr);
        $usr_id = $log_lst->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a system log list without user has no user';
        $log_lst->set_user(null);
        $this->assertNull($log_lst->get_user(), $test_name);

        $test_name = 'the user set is the user of the ip range';
        $ipr = new ip_range();
        $ipr->set_user($usr);
        $usr_id = $ipr->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'an ip range without user has no user';
        $ipr->set_user(null);
        $this->assertNull($ipr->get_user(), $test_name);

        $test_name = 'the user set is the user of the system log entry';
        $slg = new sys_log();
        $slg->set_user($usr);
        $usr_id = $slg->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a system log entry without user has no user';
        $slg->set_user(null);
        $this->assertNull($slg->get_user(), $test_name);

        $test_name = 'the user set is the user of the verb';
        $vrb = $this->verb_is();
        $vrb->set_user($usr);
        $usr_id = $vrb->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a verb without user has no user';
        $vrb->set_user(null);
        $this->assertNull($vrb->get_user(), $test_name);

        $test_name = 'the user set is the user of the verb list';
        $vrb_lst = new verb_list();
        $vrb_lst->set_user($usr);
        $usr_id = $vrb_lst->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a verb list without user has no user';
        $vrb_lst->set_user(null);
        $this->assertNull($vrb_lst->get_user(), $test_name);
    }

    public function test_user_of_lists(): void
    {
        $test_name = 'the user set is the user of the user list';
        $usr = CfgSandboxFixture::user_dev();
        $usr_lst = new user_list(CfgSandboxFixture::user());
        $usr_lst->set_user($usr);
        $usr_id = $usr_lst->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a user list of a user who has not yet signed up has no user id';
        $usr_lst->set_user(new user());
        $usr_id = $usr_lst->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user set is the user of the system view list';
        $sys_msk_lst = new view_sys_list(CfgSandboxFixture::user());
        $sys_msk_lst->set_user($usr);
        $usr_id = $sys_msk_lst->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a system view list of a user who has not yet signed up has no user id';
        $sys_msk_lst->set_user(new user());
        $usr_id = $sys_msk_lst->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user set is the user of the view list';
        $msk_lst = new view_list(CfgSandboxFixture::user());
        $msk_lst->set_user($usr);
        $usr_id = $msk_lst->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a view list of a user who has not yet signed up has no user id';
        $msk_lst->set_user(new user());
        $usr_id = $msk_lst->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user set is the user of the word list';
        $wrd_lst = new word_list(CfgSandboxFixture::user());
        $wrd_lst->set_user($usr);
        $usr_id = $wrd_lst->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a word list of a user who has not yet signed up has no user id';
        $wrd_lst->set_user(new user());
        $usr_id = $wrd_lst->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user set is the user of the data object';
        $dto = new data_object(CfgSandboxFixture::user());
        $dto->set_user($usr);
        $usr_id = $dto->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a data object of a user who has not yet signed up has no user id';
        $dto->set_user(new user());
        $usr_id = $dto->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user set is the user of the xml export';
        $xml_exp = new xml(CfgSandboxFixture::user());
        $xml_exp->set_user($usr);
        $usr_id = $xml_exp->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'an xml export of a user who has not yet signed up has no user id';
        $xml_exp->set_user(new user());
        $usr_id = $xml_exp->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);
    }

    public function test_user_of_sandbox_objects(): void
    {
        $test_name = 'the user set is the user of the word';
        $usr = CfgSandboxFixture::user_dev();
        $wrd = $this->word_math();
        $wrd->set_user($usr);
        $usr_id = $wrd->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a word of a user who has not yet signed up has no user id';
        $wrd->set_user(new user());
        $usr_id = $wrd->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user set is the user of the group';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID]);
        $grp->set_user($usr);
        $usr_id = $grp->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a group of a user who has not yet signed up has no user id';
        $grp->set_user(new user());
        $usr_id = $grp->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user set is the user of the word of the term';
        $trm = $this->word_math()->term();
        $trm->set_user($usr);
        $usr_id = $trm->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a term of a user who has not yet signed up has no user id';
        $trm->set_user(new user());
        $usr_id = $trm->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user set is the user of the word of the phrase';
        $phr = $this->word_math()->phrase();
        $phr->set_user($usr);
        $usr_id = $phr->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a phrase of a user who has not yet signed up has no user id';
        $phr->set_user(new user());
        $usr_id = $phr->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = 'the user of a figure is the user of its value';
        $fig = new figure($usr);
        $usr_id = $fig->get_user()->id();
        $this->assertSame(users::DEV_ID, $usr_id, $test_name);

        $test_name = 'a figure of a user who has not yet signed up has no user id';
        $fig = new figure(new user());
        $usr_id = $fig->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);
    }

    public function test_get_user_id(): void
    {
        $test_name = 'the user id of a word is the id of its user';
        $wrd = $this->word_math();
        $this->assertSame(users::SYSTEM_TEST_ID, $wrd->get_user_id(), $test_name);

        $test_name = 'a word of a user who has not yet signed up has the user id zero';
        $wrd = new word(new user());
        $this->assertSame(0, $wrd->get_user_id(), $test_name);

        $test_name = 'the user id of a group is the id of its user';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID]);
        $this->assertSame(users::SYSTEM_TEST_ID, $grp->get_user_id(), $test_name);

        $test_name = 'a group of a user who has not yet signed up has the user id zero';
        $grp = new group(new user());
        $this->assertSame(0, $grp->get_user_id(), $test_name);

        $test_name = 'the user id of a term is the id of the user of its word';
        $trm = $this->word_math()->term();
        $this->assertSame(users::SYSTEM_TEST_ID, $trm->get_user_id(), $test_name);

        $test_name = 'the term of a verb without user has the user id zero';
        $trm = $this->verb_is()->term();
        $this->assertSame(0, $trm->get_user_id(), $test_name);

        $test_name = 'the user id of a phrase is the id of the user of its word';
        $phr = $this->word_math()->phrase();
        $this->assertSame(users::SYSTEM_TEST_ID, $phr->get_user_id(), $test_name);

        $test_name = 'the phrase of a word of a user who has not yet signed up has the user id zero';
        $wrd = new word(new user());
        $phr = $wrd->phrase();
        $this->assertSame(0, $phr->get_user_id(), $test_name);
    }

    public function test_set_user_id(): void
    {
        $test_name = 'the user id set is the id of the user of the system log entry';
        $slg = new sys_log();
        $slg->set_user_id(users::SYSTEM_TEST_ID);
        $usr_id = $slg->get_user()->id();
        $this->assertSame(users::SYSTEM_TEST_ID, $usr_id, $test_name);

        $test_name = 'a system log entry of the user id zero has a user without id';
        $slg->set_user_id(0);
        $usr_id = $slg->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);
    }

    public function test_can_change(): void
    {
        $test_name = 'a user can change its own parameters';
        $usr = CfgSandboxFixture::user();
        $this->assertTrue($usr->can_change($usr), $test_name);

        $test_name = 'a user without admin profile cannot change another user';
        $chg_usr = CfgSandboxFixture::user_dev();
        $this->assertFalse($usr->can_change($chg_usr), $test_name);

        $test_name = 'an unused verb can be changed';
        $vrb = $this->verb_is();
        $this->assertTrue($vrb->can_change(), $test_name);

        $test_name = 'a used verb cannot be changed';
        $vrb->usage = 1;
        $this->assertFalse($vrb->can_change(), $test_name);
    }

    public function test_cloned(): void
    {
        $test_name = 'the clone of a link keeps its views';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $mrl_new = $mrl->cloned();
        $msk_id = $mrl_new->fob()->id();
        $this->assertSame(views::WORD_ID, $msk_id, $test_name);

        $test_name = 'the clone of an excluded link is not excluded';
        $mrl->exclude();
        $mrl_new = $mrl->cloned();
        $this->assertFalse($mrl_new->is_excluded(), $test_name);

        $test_name = 'the clone of a word keeps the id with the new name';
        $wrd = $this->word_math();
        $wrd_renamed = $wrd->cloned(word_names::PI);
        $wrd_id = $wrd_renamed->id();
        $name = $wrd_renamed->name();
        $this->assertSame(words::MATH_ID, $wrd_id, $test_name);
        $this->assertSame(word_names::PI, $name, $test_name);

        $test_name = 'the clone of a word has no description';
        $wrd->set_description(words::MATH_COM);
        $wrd_renamed = $wrd->cloned(word_names::PI);
        $this->assertNull($wrd_renamed->get_description(), $test_name);

        $test_name = 'the clone of a user keeps the id with the new name';
        $usr = CfgSandboxFixture::user();
        $usr_chk = $usr->cloned(users::SYSTEM_TEST_PARTNER_NAME);
        $usr_id = $usr_chk->id();
        $this->assertSame(users::SYSTEM_TEST_ID, $usr_id, $test_name);
        $this->assertSame(users::SYSTEM_TEST_PARTNER_NAME, $usr_chk->name, $test_name);

        $test_name = 'the clone of a user has no email';
        $usr_chk = $usr->cloned(users::SYSTEM_TEST_PARTNER_NAME);
        $this->assertNull($usr_chk->email, $test_name);

        $test_name = 'the clone of a value has the given number';
        $val = $this->value_pi();
        $val_db = $val->cloned(values::SAMPLE_FLOAT);
        $this->assertSame(values::SAMPLE_FLOAT, $val_db->number(), $test_name);

        $test_name = 'the clone of a value without number has no number';
        $val_db = $val->cloned(null);
        $this->assertNull($val_db->number(), $test_name);
    }

    public function test_set_description(): void
    {
        $test_name = 'the description set is the description of the word of the phrase';
        $phr = $this->word_math()->phrase();
        $phr->set_description(words::MATH_COM);
        $this->assertSame(words::MATH_COM, $phr->get_description(), $test_name);

        $test_name = 'the description of a phrase can be removed';
        $phr->set_description(null);
        $this->assertNull($phr->get_description(), $test_name);

        $test_name = 'the description set is the description of the ref';
        $ref = new ref(CfgSandboxFixture::user());
        $ref->set_description(refs::MATH_COM);
        $this->assertSame(refs::MATH_COM, $ref->get_description(), $test_name);

        $test_name = 'the description of a ref can be removed';
        $ref->set_description(null);
        $this->assertNull($ref->get_description(), $test_name);

        $test_name = 'the description set is the description of the triple';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $trp->set_description(triple_names::MATH_CONST_COM);
        $this->assertSame(triple_names::MATH_CONST_COM, $trp->get_description(), $test_name);

        $test_name = 'the description of a triple can be removed';
        $trp->set_description(null);
        $this->assertNull($trp->get_description(), $test_name);

        $test_name = 'the description set is the description of the type';
        $typ = new type_object(phrase_types::NORMAL, phrase_types::NORMAL_NAME, null, phrase_types::NORMAL_ID);
        $typ->set_description(words::MATH_COM);
        $this->assertSame(words::MATH_COM, $typ->get_description(), $test_name);

        $test_name = 'the description of a type can be removed';
        $typ->set_description(null);
        $this->assertNull($typ->get_description(), $test_name);

        $test_name = 'the description set is the description of the word';
        $wrd = $this->word_math();
        $wrd->set_description(words::MATH_COM);
        $this->assertSame(words::MATH_COM, $wrd->get_description(), $test_name);

        $test_name = 'the description of a word can be removed';
        $wrd->set_description(null);
        $this->assertNull($wrd->get_description(), $test_name);
    }

    public function test_set_description_of_group(): void
    {
        $test_name = 'the description set is the description of the group';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID]);
        $grp->set_description(groups::ZH_CITY_INHABITANTS_COM);
        $this->assertSame(groups::ZH_CITY_INHABITANTS_COM, $grp->get_description(), $test_name);

        $test_name = 'the description of a group can be cleared';
        $grp->set_description('');
        $this->assertSame('', $grp->get_description(), $test_name);

        $test_name = 'the description set is the description of the group of the value';
        $val = $this->value_pi();
        $val->set_description(groups::ZH_CITY_INHABITANTS_COM);
        $this->assertSame(groups::ZH_CITY_INHABITANTS_COM, $val->get_description(), $test_name);

        $test_name = 'the description of the group of a value can be cleared';
        $val->set_description('');
        $this->assertSame('', $val->get_description(), $test_name);
    }

    /**
     * @return word the word mathematics of the system test user
     */
    private function word_math(): word
    {
        return CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, words::MATH);
    }

    /**
     * @return verb the verb "is a" without user, because a verb is the same for all users
     */
    private function verb_is(): verb
    {
        return new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
    }

    /**
     * @return value pi for the group of the words mathematics and pi of the system test user
     */
    private function value_pi(): value
    {
        $usr = CfgSandboxFixture::user();
        $val = new value($usr);
        $val->set_grp(CfgSandboxFixture::group($usr, [words::MATH_ID, word_names::PI_ID]));
        $val->set_number(values::PI_SHORT);
        return $val;
    }

}
