<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\element\element;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\term;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_code_id;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_typed;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\term_view;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_relation;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the api arrays of the frontend sandbox base classes, the combined, named and linked objects, which the frontend
 * sends to the backend
 */
final class WebApiArrayTest extends TestCase
{
    // the term id of a word is twice the word id minus one (see term::id)
    private const int MATH_TERM_ID = words::MATH_ID * 2 - 1;

    // the frontend cache of the request, which a test replaces by one with the user profiles
    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_db_object_and_sandbox(): void
    {
        $test_name = 'a db object sends its id';
        $msg = new user_message();
        $dbo = new db_object();
        $dbo->set_id(words::MATH_ID);
        $api_arr = $dbo->api_array([], $msg);
        $this->assertSame([json_fields::ID => words::MATH_ID], $api_arr, $test_name);

        $test_name = 'a db object without id sends the id zero';
        $dbo = new db_object();
        $api_arr = $dbo->api_array([], $msg);
        $this->assertSame([json_fields::ID => 0], $api_arr, $test_name);

        $test_name = 'a sandbox object sends its share, protection and exclusion';
        $dbo = $this->sandbox_shared();
        $api_arr = $dbo->api_array([], $msg);
        $shr_id = $api_arr[json_fields::SHARE];
        $prt_id = $api_arr[json_fields::PROTECTION];
        $excluded = $api_arr[json_fields::EXCLUDED];
        $this->assertSame(share_types::PUBLIC_ID, $shr_id, $test_name);
        $this->assertSame(protection_types::ADMIN_ID, $prt_id, $test_name);
        $this->assertTrue($excluded, $test_name);

        $test_name = 'a sandbox object without share, protection and exclusion sends none of them';
        $dbo = $this->sandbox();
        $api_arr = $dbo->api_array([], $msg);
        $this->assertSame([json_fields::ID => 0], $api_arr, $test_name);
    }

    public function test_named_typed_and_code_id(): void
    {
        $test_name = 'a named sandbox object sends its name and description';
        $msg = new user_message();
        $dbo = $this->sandbox_named();
        $api_arr = $dbo->api_array([], $msg);
        $name = $api_arr[json_fields::NAME];
        $dsc = $api_arr[json_fields::DESCRIPTION];
        $this->assertSame(words::MATH, $name, $test_name);
        $this->assertSame(words::MATH_COM, $dsc, $test_name);

        $test_name = 'a named sandbox object without description sends null to keep the description';
        $dbo = $this->sandbox_named_empty();
        $api_arr = $dbo->api_array([], $msg);
        $dsc = $api_arr[json_fields::DESCRIPTION];
        $this->assertNull($dsc, $test_name);

        $test_name = 'a typed sandbox object sends its type';
        $dbo = $this->sandbox_typed();
        $api_arr = $dbo->api_array([], $msg);
        $typ_id = $api_arr[json_fields::TYPE];
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'a typed sandbox object without type sends no type id';
        $dbo = $this->sandbox_typed_empty();
        $api_arr = $dbo->api_array([], $msg);
        $typ_id = $api_arr[json_fields::TYPE];
        $this->assertNull($typ_id, $test_name);

        $test_name = 'a sandbox object with code id sends its code id';
        $dbo = $this->sandbox_code_id();
        $api_arr = $dbo->api_array([], $msg);
        $code_id = $api_arr[json_fields::CODE_ID];
        $this->assertSame(words::MATH, $code_id, $test_name);

        $test_name = 'a sandbox object without code id sends no code id';
        $dbo = $this->sandbox_code_id_empty();
        $api_arr = $dbo->api_array([], $msg);
        $code_id = $api_arr[json_fields::CODE_ID];
        $this->assertNull($code_id, $test_name);

        $test_name = 'a sandbox link sends its predicate';
        $dbo = $this->sandbox_link($msg);
        $api_arr = $dbo->api_array([], $msg);
        $prd_id = $api_arr[json_fields::PREDICATE_ID];
        $this->assertSame(verbs::IS_ID, $prd_id, $test_name);

        $test_name = 'a sandbox link without predicate sends no predicate id';
        $dbo = $this->sandbox_link_empty();
        $api_arr = $dbo->api_array([], $msg);
        $prd_id = $api_arr[json_fields::PREDICATE_ID];
        $this->assertNull($prd_id, $test_name);
    }

    public function test_combine_phrase_and_term(): void
    {
        $test_name = 'a combined object sends the id and the name of its object';
        $msg = new user_message();
        $combined = $this->combine_named(words::MATH_ID, words::MATH);
        $api_arr = $combined->api_array([], $msg);
        $obj_id = $api_arr[json_fields::ID];
        $name = $api_arr[json_fields::NAME];
        $this->assertSame(words::MATH_ID, $obj_id, $test_name);
        $this->assertSame(words::MATH, $name, $test_name);

        $test_name = 'a combined object without object id sends the id zero';
        $combined = $this->combine_named(0, '');
        $api_arr = $combined->api_array([], $msg);
        $obj_id = $api_arr[json_fields::ID];
        $this->assertSame(0, $obj_id, $test_name);

        $test_name = 'a phrase of a word sends the word class and the name';
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $api_arr = $phr->api_array([], $msg);
        $cls = $api_arr[json_fields::OBJECT_CLASS];
        $name = $api_arr[json_fields::NAME];
        $this->assertSame(json_fields::CLASS_WORD, $cls, $test_name);
        $this->assertSame(word_names::ZH, $name, $test_name);

        $test_name = 'a phrase of a triple known only by its id sends no from phrase';
        $phr = $this->triple_phrase_without_link();
        $api_arr = $phr->api_array([], $msg);
        $cls = $api_arr[json_fields::OBJECT_CLASS];
        $this->assertSame(json_fields::CLASS_TRIPLE, $cls, $test_name);
        $this->assertArrayNotHasKey(json_fields::FROM, $api_arr, $test_name);

        $test_name = 'a term of a triple sends the id of the from phrase';
        $trm = $this->triple_term();
        $api_arr = $trm->api_array([], $msg);
        $from_id = $api_arr[json_fields::FROM];
        $this->assertSame(word_names::ZH_ID, $from_id, $test_name);

        $test_name = 'a term of a triple known only by its id sends no from phrase';
        $trm = $this->triple_term_without_link();
        $api_arr = $trm->api_array([], $msg);
        $cls = $api_arr[json_fields::OBJECT_CLASS];
        $this->assertSame(json_fields::CLASS_TRIPLE, $cls, $test_name);
        $this->assertArrayNotHasKey(json_fields::FROM, $api_arr, $test_name);
    }

    public function test_group_verb_and_type(): void
    {
        $test_name = 'a group sends the name and the description that the user has given';
        $msg = new user_message();
        $grp = new group();
        $grp->set_id(values::PI_ID);
        $grp->set_name(groups::TN_READ);
        $grp->set_description(groups::TN_READ_COM);
        $api_arr = $grp->api_array([], $msg);
        $name = $api_arr[json_fields::NAME];
        $dsc = $api_arr[json_fields::DESCRIPTION];
        $this->assertSame(groups::TN_READ, $name, $test_name);
        $this->assertSame(groups::TN_READ_COM, $dsc, $test_name);

        $test_name = 'a group without name and description sends neither';
        $grp = new group();
        $api_arr = $grp->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::NAME, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::DESCRIPTION, $api_arr, $test_name);

        $test_name = 'a verb sends its code id and its reverse name';
        $vrb = WebPhraseFixture::named_verb(verbs::MEASURE_ID, verbs::MEASURE, verbs::MEASURE_NAME);
        $vrb->reverse = verbs::MEASURE_REVERSE;
        $api_arr = $vrb->api_array([], $msg);
        $code_id = $api_arr[json_fields::CODE_ID];
        $reverse = $api_arr[json_fields::REVERSE];
        $this->assertSame(verbs::MEASURE, $code_id, $test_name);
        $this->assertSame(verbs::MEASURE_REVERSE, $reverse, $test_name);

        $test_name = 'a verb without code id and reverse name sends null for both';
        $vrb = new verb();
        $api_arr = $vrb->api_array([], $msg);
        $code_id = $api_arr[json_fields::CODE_ID];
        $reverse = $api_arr[json_fields::REVERSE];
        $this->assertNull($code_id, $test_name);
        $this->assertNull($reverse, $test_name);

        $test_name = 'a type sends its code id, name and description';
        $typ = new type_object(
            job_types::VALUE_UPDATE_ID,
            job_types::VALUE_UPDATE,
            job_types::VALUE_UPDATE_NAME,
            job_types::VALUE_UPDATE_COM
        );
        $api_arr = $typ->api_array([], $msg);
        $code_id = $api_arr[json_fields::CODE_ID];
        $dsc = $api_arr[json_fields::DESCRIPTION];
        $this->assertSame(job_types::VALUE_UPDATE, $code_id, $test_name);
        $this->assertSame(job_types::VALUE_UPDATE_COM, $dsc, $test_name);

        $test_name = 'a type without description sends no description';
        $typ = new type_object(phrase_types::MEASURE_ID, phrase_types::MEASURE, phrase_types::MEASURE_NAME);
        $api_arr = $typ->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::DESCRIPTION, $api_arr, $test_name);
    }

    public function test_user_and_message(): void
    {
        global $ui_sys;
        // a user sends its profile only if the profile is known by the frontend cache (user::is_profile_valid)
        $ui_sys = (object)['typ_lst_cache' => WebUserFixture::type_cache()];

        $test_name = 'a user sends its name and profile';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $api_arr = $usr->api_array([], $msg);
        $name = $api_arr[json_fields::NAME];
        $prf_id = $api_arr[json_fields::PROFILE_ID];
        $this->assertSame(users::SYSTEM_ADMIN_NAME, $name, $test_name);
        $this->assertSame(user_profiles::ADMIN_ID, $prf_id, $test_name);

        $test_name = 'a user without name and profile sends neither';
        $usr = new user();
        $api_arr = $usr->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::NAME, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::PROFILE_ID, $api_arr, $test_name);

        $test_name = 'a user message sends its message ids and its status';
        $msg = new user_message();
        $msg->add_id(msg_id::API_MESSAGE_EMPTY);
        $api_arr = $msg->api_array([], $msg);
        $msg_ids = $api_arr[json_fields::USER_MESSAGES];
        $msg_status = $api_arr[json_fields::USER_MESSAGES_STATUS];
        $this->assertSame([msg_id::API_MESSAGE_EMPTY], $msg_ids, $test_name);
        $this->assertSame(msg_id::NOK, $msg_status, $test_name);

        $test_name = 'a user message without messages and user sends the ok status and no user';
        $msg = new user_message();
        $api_arr = $msg->api_array([], $msg);
        $msg_status = $api_arr[json_fields::USER_MESSAGES_STATUS];
        $this->assertSame(msg_id::OK, $msg_status, $test_name);
        $this->assertArrayNotHasKey(json_fields::USER, $api_arr, $test_name);
    }

    public function test_element_formula_link_and_result(): void
    {
        $test_name = 'a formula element of a word sends the word class and the term';
        $msg = new user_message();
        $elm = $this->element();
        $elm->obj = $this->word_math();
        $api_arr = $elm->api_array([], $msg);
        $cls = $api_arr[json_fields::OBJECT_CLASS];
        $this->assertSame(json_fields::CLASS_WORD, $cls, $test_name);
        $this->assertArrayHasKey(json_fields::TERM, $api_arr, $test_name);

        $test_name = 'a formula element without object sends no class and no term';
        $elm = $this->element();
        $api_arr = $elm->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::OBJECT_CLASS, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::TERM, $api_arr, $test_name);

        $test_name = 'a formula link sends the id of the formula and of the phrase';
        $frm_lnk = new formula_link();
        $frm_lnk->set_formula($this->formula_scale());
        $frm_lnk->set_phrase(WebPhraseFixture::word_phrase(word_names::MINUTE_ID, word_names::MINUTE));
        $api_arr = $frm_lnk->api_array([], $msg);
        $frm_id = $api_arr[json_fields::FORMULA_ID];
        $phr_id = $api_arr[json_fields::PHRASE_ID];
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);
        $this->assertSame(word_names::MINUTE_ID, $phr_id, $test_name);

        $test_name = 'a formula link without phrase sends no phrase id';
        $frm_lnk = new formula_link();
        $frm_lnk->set_formula($this->formula_scale());
        $api_arr = $frm_lnk->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::PHRASE_ID, $api_arr, $test_name);

        $test_name = 'a result sends the id of its formula and its number';
        $res = new result();
        $res->frm = $this->formula_scale();
        $res->number = values::E_CONST;
        $api_arr = $res->api_array([], $msg);
        $frm_id = $api_arr[json_fields::FORMULA_ID];
        $nbr = $api_arr[json_fields::NUMBER];
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);
        $this->assertSame(values::E_CONST, $nbr, $test_name);

        $test_name = 'a result without formula and number sends neither';
        $res = new result();
        $api_arr = $res->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::FORMULA_ID, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::NUMBER, $api_arr, $test_name);
    }

    public function test_value_and_view_links(): void
    {
        $test_name = 'a value sends its number and the id of its source';
        $msg = new user_message();
        $val = new value();
        $val->number = values::E_CONST;
        $val->set_source_id(sources::SIB_ID);
        $api_arr = $val->api_array([], $msg);
        $nbr = $api_arr[json_fields::NUMBER];
        $src_id = $api_arr[json_fields::SOURCE_ID];
        $this->assertSame(values::E_CONST, $nbr, $test_name);
        $this->assertSame(sources::SIB_ID, $src_id, $test_name);

        $test_name = 'a value without number and source sends neither';
        $val = new value();
        $api_arr = $val->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::NUMBER, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::SOURCE_ID, $api_arr, $test_name);

        $test_name = 'a term view link sends the id of the view and of the term';
        $trm_msk = new term_view();
        $trm_msk->set_view($this->view(views::WORD_ID, views::WORD_NAME));
        $trm_msk->set_term($this->word_math()->term());
        $api_arr = $trm_msk->api_array([], $msg);
        $msk_id = $api_arr[json_fields::VIEW_ID];
        $trm_id = $api_arr[json_fields::TERM_ID];
        $this->assertSame(views::WORD_ID, $msk_id, $test_name);
        $this->assertSame(self::MATH_TERM_ID, $trm_id, $test_name);

        $test_name = 'a term view link without view and term sends neither';
        $trm_msk = new term_view();
        $api_arr = $trm_msk->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::VIEW_ID, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::TERM_ID, $api_arr, $test_name);

        $test_name = 'a view relation sends the id of the parent and of the child view';
        $mrl = new view_relation();
        $mrl->set_parent_view($this->view(views::WORD_ID, views::WORD_NAME));
        $mrl->set_child_view($this->view(views::TABLE_ID, views::TABLE_NAME));
        $api_arr = $mrl->api_array([], $msg);
        $par_id = $api_arr[json_fields::PARENT_ID];
        $cld_id = $api_arr[json_fields::CHILD_ID];
        $this->assertSame(views::WORD_ID, $par_id, $test_name);
        $this->assertSame(views::TABLE_ID, $cld_id, $test_name);

        $test_name = 'a view relation without views sends no parent and no child';
        $mrl = new view_relation();
        $api_arr = $mrl->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::PARENT_ID, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::CHILD_ID, $api_arr, $test_name);
    }

    /**
     * @return sandbox shared to the public, protected for the admin and excluded
     */
    private function sandbox_shared(): sandbox
    {
        $dbo = $this->sandbox();
        $dbo->share_id = share_types::PUBLIC_ID;
        $dbo->protection_id = protection_types::ADMIN_ID;
        $dbo->excluded = true;
        return $dbo;
    }

    /**
     * @return sandbox the frontend sandbox base object without id and user settings
     */
    private function sandbox(): sandbox
    {
        return new sandbox();
    }

    /**
     * @return sandbox_named with the name and the description of mathematics
     */
    private function sandbox_named(): sandbox_named
    {
        $dbo = $this->sandbox_named_empty();
        $dbo->set_id(words::MATH_ID);
        $dbo->set_name(words::MATH);
        $dbo->set_description(words::MATH_COM);
        return $dbo;
    }

    /**
     * @return sandbox_named the frontend named base object without name and description
     */
    private function sandbox_named_empty(): sandbox_named
    {
        return new sandbox_named();
    }

    /**
     * @return sandbox_typed of the phrase type measure
     */
    private function sandbox_typed(): sandbox_typed
    {
        $dbo = $this->sandbox_typed_empty();
        $dbo->set_type_id(phrase_types::MEASURE_ID);
        return $dbo;
    }

    /**
     * @return sandbox_typed the frontend typed base object without type
     */
    private function sandbox_typed_empty(): sandbox_typed
    {
        return new sandbox_typed();
    }

    /**
     * @return sandbox_code_id with the code id of mathematics
     */
    private function sandbox_code_id(): sandbox_code_id
    {
        $dbo = $this->sandbox_code_id_empty();
        $dbo->code_id = words::MATH;
        return $dbo;
    }

    /**
     * @return sandbox_code_id the frontend code id base object without code id
     */
    private function sandbox_code_id_empty(): sandbox_code_id
    {
        return new sandbox_code_id();
    }

    /**
     * @param user_message $msg to report a problem of the api mapping
     * @return sandbox_link with the verb is as predicate, as the backend sends it
     */
    private function sandbox_link(user_message $msg): sandbox_link
    {
        $dbo = $this->sandbox_link_empty();
        $api_json = [json_fields::ID => triple_names::CITY_ZH_ID, json_fields::PREDICATE_ID => verbs::IS_ID];
        $dbo->api_mapper($api_json, $msg);
        return $dbo;
    }

    /**
     * @return sandbox_link the frontend link base object without predicate
     */
    private function sandbox_link_empty(): sandbox_link
    {
        return new sandbox_link();
    }

    /**
     * @param int $id the id of the word of the combined object, 0 for a word without id
     * @param string $name the name of the word
     * @return combine_named with a word as object
     */
    private function combine_named(int $id, string $name): combine_named
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $combined = $this->combine_named_empty();
        $combined->set_obj($wrd);
        return $combined;
    }

    /**
     * @return combine_named the frontend combined base object with an empty word
     */
    private function combine_named_empty(): combine_named
    {
        return new combine_named();
    }

    /**
     * @return phrase of the triple Zurich (city) without from, verb and to
     */
    private function triple_phrase_without_link(): phrase
    {
        return WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH)->phrase();
    }

    /**
     * @return term of the triple Zurich (city) with its from, verb and to
     */
    private function triple_term(): term
    {
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city);
        return $trp->term();
    }

    /**
     * @return term of the triple Zurich (city) without from, verb and to
     */
    private function triple_term_without_link(): term
    {
        return WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH)->term();
    }

    /**
     * @return word mathematics with its id and name
     */
    private function word_math(): word
    {
        $wrd = new word();
        $wrd->set_id(words::MATH_ID);
        $wrd->set_name(words::MATH);
        return $wrd;
    }

    /**
     * @return formula the formula that scales minutes to seconds with its id and name
     */
    private function formula_scale(): formula
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        return $frm;
    }

    /**
     * @return element of the scale formula without object
     */
    private function element(): element
    {
        $elm = new element();
        $elm->frm = $this->formula_scale();
        return $elm;
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @return view with the given id and name
     */
    private function view(int $id, string $name): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        return $msk;
    }
}
