<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\element\element_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\language_form;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\language_forms;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\element_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;

/**
 * the row_mapper_typ_obj of each type class that declares one and the row and json mapper of the verb
 */
final class CfgRowMapperTypeTest extends TestCase
{

    // the id field of the language forms as sql_db::get_id_field_name names it, which has no const in the main code
    private const string LANGUAGE_FORM_ID = 'language_form_id';

    // the id field of each type table as sql_db::get_id_field_name names it for the stub of the database connection
    private const array ID_FIELDS = [
        change_field::class => change_field::FLD_ID,
        element_type::class => element_type::FLD_ID,
        formula_link_type::class => formula_link_type::FLD_ID,
        job_status::class => job_status::FLD_ID,
        language::class => language::FLD_ID,
        language_form::class => self::LANGUAGE_FORM_ID,
        ref_type::class => ref_type::FLD_ID,
        source_type::class => source_type_list::FLD_ID,
        user_profile::class => user_profile::FLD_ID,
    ];

    private mixed $previous_sys = null;
    private mixed $previous_mtr = null;
    private mixed $previous_db_con = null;

    protected function setUp(): void
    {
        global $sys, $mtr, $db_con;
        $this->previous_sys = $sys ?? null;
        $this->previous_mtr = $mtr ?? null;
        $this->previous_db_con = $db_con ?? null;
        CfgSandboxFixture::set_system_cache();
        // the message of a row without id names the class in the user language
        $mtr = new Translator();
        $db_con = $this->db_con_id_fields();
    }

    protected function tearDown(): void
    {
        global $sys, $mtr, $db_con;
        $sys = $this->previous_sys;
        $mtr = $this->previous_mtr;
        $db_con = $this->previous_db_con;
    }

    public function test_row_mapper_typ_obj(): void
    {
        $test_name = 'a code link row sets the id and the code id of the type';
        $msg = new user_message(CfgSandboxFixture::user());
        $elm_typ = new element_type('');
        $db_row = [
            element_type::FLD_ID => element_types::WORD_SELECTOR_ID,
            type_object::FLD_NAME => element_types::WORD_SELECTOR_NAME,
            fields::FLD_CODE_ID => element_types::WORD_SELECTOR,
        ];
        $mapped = $elm_typ->row_mapper_typ_obj($db_row, $msg, element_type::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(element_types::WORD_SELECTOR_ID, $elm_typ->id(), $test_name);
        $this->assertSame(element_types::WORD_SELECTOR, $elm_typ->code_id, $test_name);

        $test_name = 'a code link row with neither a name nor a code id is reported';
        $elm_typ = new element_type('');
        $db_row = [element_type::FLD_ID => element_types::WORD_SELECTOR_ID];
        $mapped = $elm_typ->row_mapper_typ_obj($db_row, $msg, element_type::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_row_mapper_typ_obj_change_field(): void
    {
        $test_name = 'a change field row sets the table of the field';
        $msg = new user_message(CfgSandboxFixture::user());
        $fld = new change_field('');
        $db_row = [
            change_field::FLD_ID => change_fields::FLD_WORD_NAME_ID,
            change_field::FLD_NAME => change_fields::FLD_WORD_NAME,
            change_field::FLD_TABLE => change_tables::WORD_ID,
        ];
        $mapped = $fld->row_mapper_typ_obj($db_row, $msg, change_field::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(change_tables::WORD_ID, $fld->tbl_id, $test_name);

        $test_name = 'a change field row without the id is reported and does not set the table';
        $fld = new change_field('');
        unset($db_row[change_field::FLD_ID]);
        $mapped = $fld->row_mapper_typ_obj($db_row, $msg, change_field::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertNull($fld->tbl_id, $test_name);
    }

    public function test_row_mapper_typ_obj_formula_link_type(): void
    {
        $test_name = 'a formula link type row sets the formula';
        $msg = new user_message(CfgSandboxFixture::user());
        $frm_lnk_typ = new formula_link_type('');
        $db_row = [
            formula_link_type::FLD_ID => formula_link_types::DEFAULT_ID,
            type_object::FLD_NAME => formula_link_types::DEFAULT_NAME,
            formula_fields::FLD_ID => formula_names::INCREASE_ID,
        ];
        $mapped = $frm_lnk_typ->row_mapper_typ_obj($db_row, $msg, formula_link_type::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(formula_names::INCREASE_ID, $frm_lnk_typ->frm_id, $test_name);

        $test_name = 'a formula link type row without the id is reported and does not set the formula';
        $frm_lnk_typ = new formula_link_type('');
        unset($db_row[formula_link_type::FLD_ID]);
        $mapped = $frm_lnk_typ->row_mapper_typ_obj($db_row, $msg, formula_link_type::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertNull($frm_lnk_typ->frm_id, $test_name);
    }

    public function test_row_mapper_typ_obj_job_status(): void
    {
        $test_name = 'a job status row sets the priority';
        $msg = new user_message(CfgSandboxFixture::user());
        $job_sta = new job_status('');
        $db_row = [
            job_status::FLD_ID => job_statuum::STATUS_NEW_ID,
            job_status::FLD_NAME => job_statuum::STATUS_NEW_NAME,
            job_status::FLD_PRIO => job_statuum::PRIO_HIGHEST,
        ];
        $mapped = $job_sta->row_mapper_typ_obj($db_row, $msg, job_status::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(job_statuum::PRIO_HIGHEST, $job_sta->prio, $test_name);

        $test_name = 'a job status row without the id is reported and does not set the priority';
        $job_sta = new job_status('');
        unset($db_row[job_status::FLD_ID]);
        $mapped = $job_sta->row_mapper_typ_obj($db_row, $msg, job_status::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $job_sta->prio, $test_name);
    }

    public function test_row_mapper_typ_obj_language(): void
    {
        $test_name = 'a language row sets the id and the local name';
        $msg = new user_message(CfgSandboxFixture::user());
        $lan = new language('');
        $db_row = [
            language::FLD_ID => languages::TRANSLATE_ID,
            language::FLD_NAME => languages::TRANSLATE_NAME,
            language::FLD_LOCAL_NAME => languages::TRANSLATE_LOCAL_NAME,
        ];
        $mapped = $lan->row_mapper_typ_obj($db_row, $msg, language::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(languages::TRANSLATE_ID, $lan->id(), $test_name);
        $this->assertSame(languages::TRANSLATE_LOCAL_NAME, $lan->local_name, $test_name);

        $test_name = 'a language row without the id is reported and does not set the local name';
        $lan = new language('');
        unset($db_row[language::FLD_ID]);
        $mapped = $lan->row_mapper_typ_obj($db_row, $msg, language::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertNull($lan->local_name, $test_name);
    }

    public function test_row_mapper_typ_obj_language_form(): void
    {
        $test_name = 'a language form row sets the language';
        $msg = new user_message(CfgSandboxFixture::user());
        $lan_for = new language_form('');
        $db_row = [
            self::LANGUAGE_FORM_ID => language_forms::PLURAL_ID,
            language_form::FLD_NAME => language_forms::PLURAL_NAME,
            language::FLD_ID => languages::TRANSLATE_ID,
        ];
        $mapped = $lan_for->row_mapper_typ_obj($db_row, $msg, language_form::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(languages::TRANSLATE_ID, $lan_for->lng_id, $test_name);

        $test_name = 'a language form row without the id is reported and does not set the language';
        $lan_for = new language_form('');
        unset($db_row[self::LANGUAGE_FORM_ID]);
        $mapped = $lan_for->row_mapper_typ_obj($db_row, $msg, language_form::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertNull($lan_for->lng_id, $test_name);
    }

    public function test_row_mapper_typ_obj_ref_type(): void
    {
        $test_name = 'a reference type row sets the base url';
        $msg = new user_message(CfgSandboxFixture::user());
        $ref_typ = new ref_type('');
        $db_row = [
            ref_type::FLD_ID => ref_types::WIKIDATA_ID,
            type_object::FLD_NAME => ref_types::WIKIDATA_NAME,
            ref_type::FLD_URL => ref_types::WIKIDATA_ITEM_URL,
        ];
        $mapped = $ref_typ->row_mapper_typ_obj($db_row, $msg, ref_type::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(ref_types::WIKIDATA_ITEM_URL, $ref_typ->url, $test_name);

        $test_name = 'a reference type row without the id is reported and does not set the base url';
        $ref_typ = new ref_type('');
        unset($db_row[ref_type::FLD_ID]);
        $mapped = $ref_typ->row_mapper_typ_obj($db_row, $msg, ref_type::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertNull($ref_typ->url, $test_name);
    }

    public function test_row_mapper_typ_obj_source_type(): void
    {
        $test_name = 'a source type row sets the wikipedia page';
        $msg = new user_message(CfgSandboxFixture::user());
        $src_typ = new source_type('');
        $db_row = [
            source_type_list::FLD_ID => source_types::XBRL_ID,
            type_object::FLD_NAME => source_types::XBRL_NAME,
            source_type::FLD_WIKIPEDIA => ref_types::WIKIPEDIA_PAGE_URL,
        ];
        $mapped = $src_typ->row_mapper_typ_obj($db_row, $msg, source_type::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(ref_types::WIKIPEDIA_PAGE_URL, $src_typ->wikipedia, $test_name);

        $test_name = 'a source type row without the id is reported and does not set the wikipedia page';
        $src_typ = new source_type('');
        unset($db_row[source_type_list::FLD_ID]);
        $mapped = $src_typ->row_mapper_typ_obj($db_row, $msg, source_type::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertNull($src_typ->wikipedia, $test_name);
    }

    public function test_row_mapper_typ_obj_user_profile(): void
    {
        $test_name = 'a user profile row sets the right level';
        $msg = new user_message(CfgSandboxFixture::user());
        $usr_prf = new user_profile('');
        $db_row = [
            user_profile::FLD_ID => user_profiles::NORMAL_ID,
            user_profile::FLD_NAME => user_profiles::NORMAL_NAME,
            user_profile::FLD_LEVEL => user_profiles::NORMAL_LEVEL,
        ];
        $mapped = $usr_prf->row_mapper_typ_obj($db_row, $msg, user_profile::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(user_profiles::NORMAL_LEVEL, $usr_prf->right_level, $test_name);

        $test_name = 'a user profile row without the id is reported and does not set the right level';
        $usr_prf = new user_profile('');
        unset($db_row[user_profile::FLD_ID]);
        $mapped = $usr_prf->row_mapper_typ_obj($db_row, $msg, user_profile::class);
        $this->assertFalse($mapped, $test_name);
        $this->assertNull($usr_prf->right_level, $test_name);
    }

    public function test_row_mapper_typ_obj_verb(): void
    {
        $test_name = 'a verb row of the code links sets the name and the code id of the verb';
        $msg = new user_message(CfgSandboxFixture::user());
        $vrb = new verb();
        $db_row = [
            verb_db::FLD_ID => verbs::IS_ID,
            verb_db::FLD_NAME => verbs::IS_NAME,
            fields::FLD_CODE_ID => verbs::IS,
        ];
        $mapped = $vrb->row_mapper_typ_obj($db_row, $msg, verb::class);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(verbs::IS_NAME, $vrb->name(), $test_name);
        $this->assertSame(verbs::IS, $vrb->code_id, $test_name);

        $test_name = 'an empty verb row of the code links is reported with the id field';
        $vrb = new verb();
        $mapped = $vrb->row_mapper_typ_obj([], $msg, verb::class);
        $txt = $msg->text();
        $this->assertFalse($mapped, $test_name);
        $this->assertStringContainsString(verb_db::FLD_ID, $txt, $test_name);
    }

    public function test_row_mapper_verb(): void
    {
        $test_name = 'a verb row sets the reverse name';
        $msg = new user_message(CfgSandboxFixture::user());
        $vrb = new verb();
        $db_row = [
            verb_db::FLD_ID => verbs::IS_ID,
            verb_db::FLD_NAME => verbs::IS_NAME,
            verb_db::FLD_REVERSE => verbs::IS_REVERSE,
        ];
        $mapped = $vrb->row_mapper_verb($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(verbs::IS_REVERSE, $vrb->reverse, $test_name);

        $test_name = 'a missing verb row is not mapped';
        $vrb = new verb();
        $mapped = $vrb->row_mapper_verb(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $vrb->id(), $test_name);
    }

    public function test_common_mapper(): void
    {
        $test_name = 'the json of a verb sets the reverse name';
        $msg = new user_message(CfgSandboxFixture::user());
        $vrb = new verb();
        $mapped = $vrb->common_mapper([json_fields::REVERSE => verbs::IS_REVERSE], $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(verbs::IS_REVERSE, $vrb->reverse, $test_name);

        $test_name = 'an empty reverse name in the json of a verb leaves the reverse name unset';
        $vrb = new verb();
        $vrb->common_mapper([json_fields::REVERSE => ''], $msg);
        $this->assertNull($vrb->reverse, $test_name);
    }

    /**
     * @return object a stub of the database connection with the id field names of the type tables, because a real
     *                sql_db needs the environment of a pod
     */
    private function db_con_id_fields(): object
    {
        return new class (self::ID_FIELDS) {
            public function __construct(private readonly array $id_fields)
            {
            }

            public function get_id_field_name(string $class): string
            {
                return $this->id_fields[$class];
            }
        };
    }

}
