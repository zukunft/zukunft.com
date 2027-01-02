<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgRefTest extends TestCase
{
    // a type id that no ref type can have, as the incomplete ref of test_refs uses
    private const int INVALID_TYPE_ID = -1;
    // a code id of a ref, because refs has no code id const
    private const string REF_CODE_ID = 'math_wikidata';

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgViewFixture::system_with_types();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_url(): void
    {
        $test_name = 'a set url is returned';
        $ref = new ref(new user());
        $ref->set_url(refs::PI_URL);
        $url = $ref->get_url();
        $this->assertSame(refs::PI_URL, $url, $test_name);

        $test_name = 'a removed url is null';
        $ref = new ref(new user());
        $ref->set_url(refs::PI_URL);
        $ref->set_url(null);
        $url = $ref->get_url();
        $this->assertNull($url, $test_name);
    }

    public function test_has_type(): void
    {
        $test_name = 'a ref of the type wikidata has a type';
        $ref = new ref(new user());
        $ref->set_predicate_id(ref_types::WIKIDATA_ID);
        $has_typ = $ref->has_type();
        $this->assertTrue($has_typ, $test_name);

        $test_name = 'a ref with an invalid type id has no type';
        $ref = new ref(new user());
        $ref->set_predicate_id(self::INVALID_TYPE_ID);
        $has_typ = $ref->has_type();
        $this->assertFalse($has_typ, $test_name);

        $test_name = 'a ref without a type id has no type';
        $ref = new ref(new user());
        $has_typ = $ref->has_type();
        $this->assertFalse($has_typ, $test_name);
    }

    public function test_name(): void
    {
        $test_name = 'the name of a ref without type is only the phrase';
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $ref = new ref(new user());
        $ref->set_phrase($wrd->phrase());
        $name = $ref->name();
        $this->assertSame('ref of "' . word_names::MATH . '"', $name, $test_name);

        $test_name = '... and with a type also the type name';
        $ref->set_predicate_id(ref_types::WIKIDATA_ID);
        $name = $ref->name();
        $this->assertStringContainsString(ref_types::WIKIDATA_NAME, $name, $test_name);
    }

    public function test_type_name(): void
    {
        $test_name = 'the type name of a wikidata ref is the code id of the type';
        $ref = new ref(new user());
        $ref->set_predicate_id(ref_types::WIKIDATA_ID);
        $typ_name = $ref->type_name();
        $this->assertSame(ref_types::WIKIDATA, $typ_name, $test_name);

        $test_name = 'a ref without type has an empty type name';
        $ref = new ref(new user());
        $typ_name = $ref->type_name();
        $this->assertSame('', $typ_name, $test_name);

        $test_name = 'the predicate name of a wikidata ref is the name of the type';
        $ref = new ref(new user());
        $ref->set_predicate_id(ref_types::WIKIDATA_ID);
        $prd_name = $ref->predicate_name();
        $this->assertSame(ref_types::WIKIDATA_NAME, $prd_name, $test_name);

        $test_name = 'a ref without type has an empty predicate name';
        $ref = new ref(new user());
        $prd_name = $ref->predicate_name();
        $this->assertSame('', $prd_name, $test_name);
    }

    public function test_external_key(): void
    {
        $test_name = 'the external key set as the to id is the to id';
        $ref = new ref(new user());
        $ref->set_to_id(refs::MATH_KEY);
        $key = $ref->to_id();
        $this->assertSame(refs::MATH_KEY, $key, $test_name);

        $test_name = 'an empty to id is kept as an empty external key';
        $ref = new ref(new user());
        $ref->set_to_id('');
        $key = $ref->to_id();
        $this->assertSame('', $key, $test_name);

        $test_name = 'the set external key is the to value';
        $ref = new ref(new user());
        $ref->set_external_key(refs::MATH_KEY);
        $key = $ref->to_value();
        $this->assertSame(refs::MATH_KEY, $key, $test_name);

        $test_name = 'a removed external key leaves no to value';
        $ref = new ref(new user());
        $ref->set_external_key(refs::MATH_KEY);
        $ref->set_external_key(null);
        $key = $ref->to_value();
        $this->assertNull($key, $test_name);
    }

    public function test_cloned_linked(): void
    {
        $test_name = 'the clone links the new external key with the same type';
        $ref = new ref(new user());
        $ref->set(0, null, ref_types::WIKIDATA_ID, refs::CHANGE_OLD_KEY);
        $ref_new = $ref->cloned_linked(refs::CHANGE_NEW_KEY);
        $key = $ref_new->to_value();
        $typ_id = $ref_new->predicate_id();
        $this->assertSame(refs::CHANGE_NEW_KEY, $key, $test_name);
        $this->assertSame(ref_types::WIKIDATA_ID, $typ_id, $test_name);

        $test_name = 'the original keeps its external key';
        $ref = new ref(new user());
        $ref->set(0, null, ref_types::WIKIDATA_ID, refs::CHANGE_OLD_KEY);
        $ref->cloned_linked(refs::CHANGE_NEW_KEY);
        $key = $ref->to_value();
        $this->assertSame(refs::CHANGE_OLD_KEY, $key, $test_name);
    }

    public function test_phrase(): void
    {
        $test_name = 'the set phrase is the phrase of the ref';
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $ref = new ref(new user());
        $ref->set_phrase($wrd->phrase());
        $phr_id = $ref->phrase_id();
        $this->assertSame(word_names::MATH_ID, $phr_id, $test_name);

        $test_name = 'a phrase without id leaves the ref without phrase id';
        $ref = new ref(new user());
        $ref->set_phrase(new phrase(new user()));
        $phr_id = $ref->phrase_id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_source_name(): void
    {
        $test_name = 'the source name is the name of the set source';
        $src = new source(new user());
        $src->set(sources::SIB_ID, sources::SIB);
        $ref = new ref(new user());
        $ref->set_source($src);
        $src_name = $ref->source_name();
        $this->assertSame(sources::SIB, $src_name, $test_name);

        $test_name = 'a ref without source has an empty source name';
        $ref = new ref(new user());
        $src_name = $ref->source_name();
        $this->assertSame('', $src_name, $test_name);
    }

    public function test_last_update(): void
    {
        $test_name = 'the set update time is the last update';
        $now = new DateTime();
        $ref = new ref(new user());
        $ref->set_last_update($now);
        $upd = $ref->last_update();
        $this->assertSame($now, $upd, $test_name);

        $test_name = 'a ref that has never been updated has no last update';
        $ref = new ref(new user());
        $upd = $ref->last_update();
        $this->assertNull($upd, $test_name);
    }

    public function test_code_id(): void
    {
        global $sys;
        $test_name = 'a system user can set the code id of a ref';
        $sys_usr = new user();
        $sys_usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::SYSTEM);
        $msg = new user_message($sys_usr);
        $ref = new ref($sys_usr);
        $is_set = $ref->set_code_id(self::REF_CODE_ID, $msg);
        $code_id = $ref->get_code_id();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(self::REF_CODE_ID, $code_id, $test_name);

        $test_name = 'a normal user cannot set the code id and is told why';
        $msg = new user_message(new user());
        $ref = new ref(new user());
        $is_set = $ref->set_code_id(self::REF_CODE_ID, $msg);
        $txt = $msg->text();
        $this->assertFalse($is_set, $test_name);
        $this->assertStringContainsString(fields::FLD_CODE_ID, $txt, $test_name);
    }

    public function test_needs_to(): void
    {
        $test_name = 'a ref with an external key needs no linked object as to';
        $ref = new ref(new user());
        $ref->set_external_key(refs::MATH_KEY);
        $needs_to = $ref->needs_to();
        $this->assertFalse($needs_to, $test_name);

        $test_name = 'a ref without external key needs no linked object as to either';
        $ref = new ref(new user());
        $needs_to = $ref->needs_to();
        $this->assertFalse($needs_to, $test_name);
    }

    public function test_fields(): void
    {
        $test_name = 'the phrase is the from field of a ref';
        $ref = new ref(new user());
        $fld = $ref->from_field();
        $this->assertSame(phrase::FLD_ID, $fld, $test_name);

        $test_name = 'the external key is not the from field';
        $ref = new ref(new user());
        $fld = $ref->from_field();
        $this->assertNotSame(ref_fields::FLD_EX_KEY, $fld, $test_name);

        $test_name = 'the external key is the to field of a ref';
        $ref = new ref(new user());
        $fld = $ref->to_field();
        $this->assertSame(ref_fields::FLD_EX_KEY, $fld, $test_name);

        $test_name = 'the phrase is not the to field';
        $ref = new ref(new user());
        $fld = $ref->to_field();
        $this->assertNotSame(phrase::FLD_ID, $fld, $test_name);

        $test_name = 'the ref type is the type field of a ref';
        $ref = new ref(new user());
        $fld = $ref->type_field();
        $this->assertSame(ref_type::FLD_ID, $fld, $test_name);

        $test_name = 'the phrase is not the type field';
        $ref = new ref(new user());
        $fld = $ref->type_field();
        $this->assertNotSame(phrase::FLD_ID, $fld, $test_name);
    }

    public function test_link_key_fields(): void
    {
        $test_name = 'only the phrase is the key of the user overlay row of a ref';
        $ref = new ref(new user());
        $fld_lst = $ref->link_key_fields();
        $this->assertSame([phrase::FLD_ID], $fld_lst, $test_name);

        $test_name = 'the external key is not a key field, because a user can overwrite it';
        $ref = new ref(new user());
        $fld_lst = $ref->link_key_fields();
        $this->assertNotContains(ref_fields::FLD_EX_KEY, $fld_lst, $test_name);
    }

    public function test_all_sandbox_fields(): void
    {
        $test_name = 'the sandbox fields of a ref are the fields a user can change';
        $ref = new ref(new user());
        $fld_lst = $ref->all_sandbox_fields();
        $this->assertSame(ref_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the phrase is no sandbox field, because it is the link of the ref';
        $ref = new ref(new user());
        $fld_lst = $ref->all_sandbox_fields();
        $this->assertNotContains(phrase::FLD_ID, $fld_lst, $test_name);
    }

}
