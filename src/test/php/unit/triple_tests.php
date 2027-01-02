<?php

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once html_paths::EXECUTE . 'system_form.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once paths::SHARED_CONST . 'components.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::USER . 'user_message.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'triple_fields.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'Translator.php';
include_once paths::SHARED . 'url_var.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CREATE . 'test_phrases.php';
include_once test_paths::CREATE . 'test_users.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\helper\data_object as data_object_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple as triple_ui;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class triple_tests
{
    // the levels of the nested triple of the fill test: 2^8 fills take milliseconds, but the 4^8
    // fills of a fill that repeats the from and to fill on each level exceed the time limit
    const int FILL_DEPTH = 8;
    // the database returns the empty from phrase of a unit triple such as "m/s" as the string 0
    const string DB_NO_PHRASE = '0';

    function run(test_cleanup $t): void
    {
        global $sys;

        $msg = new user_message();


        // init
        $sc = new sql_creator();
        $t_trp = new test_triples($t);
        $msg_ui = new user_message_ui();
        $t->name = 'triple->';
        $t->resource_path = 'db/triple/';

        // start the test section (ts)
        $ts = 'unit triple ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $trp = $t_trp->triple();
        $t->assert_sql_table_create($trp);
        $t->assert_sql_index_create($trp);
        $t->assert_sql_foreign_key_create($trp);

        $t->subheader($ts . 'sql read');
        $trp = new triple($t->usr1);
        $t->assert_sql_by_id($sc, $trp);
        $t->assert_sql_by_name($sc, $trp);
        // e.g. the start view selects "global problem" by its code id in every language
        $t->assert_sql_by_code_id($sc, $trp);
        $t->assert_sql_by_link($sc, $trp);
        $this->assert_sql_by_name_generated($sc, $trp, $t);

        // the texts in the language of the request (docs/llm/dev-log/2026-12-08_language_L3b.md)
        $t->subheader($ts . 'sql read in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $lan_ext = sql_creator::SEP . sql_creator::LAN;
        $trp = new triple($t->usr1);
        $t->assert_sql_by_id($sc_lan, $trp);
        $t->assert_sql_by_name($sc_lan, $trp);
        $t->assert_sql_by_link($sc_lan, $trp);
        $test_name = 'a triple in a language has an own statement';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $trp->load_sql_by_id($sc_lan, $trp->id());
        $t->assert_text_contains($test_name, $qp->name, $lan_ext);
        $test_name = '... that says if the name has been found in the language';
        $t->assert_text_contains($test_name, $qp->sql, triple_fields::FLD_NAME . sql_creator::FLD_EXT_TRANSLATED);
        // negative: one flag per row, because only the flag of the name is read (docs/llm/dev-log/2026-12-09_language_L4d.md)
        $test_name = '... but not for the given name';
        $t->assert_text_not_contains($test_name, $qp->sql, triple_fields::FLD_NAME_GIVEN . sql_creator::FLD_EXT_TRANSLATED);
        // negative: the default language builds the statement of today
        $test_name = 'a triple in the default language reads as before';
        $sc_def = new sql_creator();
        $sc_def->set_language(languages::DEFAULT_ID);
        $qp_def = $trp->load_sql_by_id($sc_def, $trp->id());
        $sc->reset(sql_db::POSTGRES);
        $qp = $trp->load_sql_by_id($sc, $trp->id());
        $t->assert($test_name, $qp_def->sql, $qp->sql);
        $test_name = '... with the name of today';
        $t->assert($test_name, $qp_def->name, $qp->name);
        // the default name is NULL and not FALSE for a row without user row, which would run the sub-select of the
        // translations for every row of the table (docs/llm/dev-log/2026-12-09_language_L4d.md, follow-up 3)
        $test_name = 'a name in a language reads the translations of a default name only for a row with that name';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $trp->load_sql_by_name($sc_lan, triple_names::PI);
        $t->assert_text_contains($test_name, $qp->sql, sql::IS_TRUE . ' ' . sql::AND . ' ' . sql::NOT_EXISTS);
        // negative: the default language has no translations to read
        $test_name = '... but a name in the default language reads no translations';
        $sc_def->reset(sql_db::POSTGRES);
        $qp_def = $trp->load_sql_by_name($sc_def, triple_names::PI);
        $t->assert_text_not_contains($test_name, $qp_def->sql, sql::NOT_EXISTS);

        $t->subheader($ts . 'sql read standard and user changes by id');
        $trp = new triple($t->usr1);
        $trp->id = 2;
        $t->assert_sql_standard($sc, $trp);
        $t->assert_sql_user_changes($sc, $trp);
        // the same two queries for many objects at once, which the user page uses to read the
        // standard values and the other users of all changed objects of one type with one query
        $t->assert_sql_standard_by_ids($sc, $trp);
        $t->assert_sql_changing_users_by_ids($sc, $trp);

        $t->subheader($ts . 'sql read standard by name');
        $trp = new triple($t->usr1);
        $trp->set_name(triple_names::PI);
        $t->assert_sql_standard_by_name($sc, $trp);

        $t->subheader($ts . 'sql read standard by link');
        $trp = $t_trp->triple();
        $t->assert_sql_standard_by_type_link($sc, $trp);

        $t->subheader($ts . 'sql write insert');
        $trp = $t_trp->triple();
        $t->assert_sql_insert($sc, $trp);
        $t->assert_sql_insert($sc, $trp, [sql_type::USER]);
        $t->assert_sql_insert($sc, $trp, [sql_type::LOG, sql_type::USER]);
        $trp_excl = $t_trp->triple();
        $trp_excl->excluded = true;
        $t->assert_sql_insert($sc, $trp_excl);
        $trp_excl->description = '';
        $trp_excl->set_type('', new user_message($t->usr1));
        $t->assert_sql_insert($sc, $trp_excl, [sql_type::LOG, sql_type::USER]);
        // a user includes again a triple that is excluded for all users, so the user row sets only the excluded
        // field and the link is the same as in the standard row, which leaves the old link of the log empty
        $trp_std_excl = $t_trp->triple();
        $trp_std_excl->excluded = true;
        $trp_incl = $t_trp->triple();
        $trp_incl->excluded = false;
        $t->assert_sql_save_fields($sc, $trp_incl, $trp_std_excl, [sql_type::LOG, sql_type::USER]);
        $trp = $t_trp->triple_incomplete();
        $t->assert_sql_insert_fail($sc, $trp, [sql_type::LOG]);

        $t->subheader($ts . 'sql write update');
        $trp = $t_trp->triple();
        $trp_renamed = $trp->cloned_named(word_names::TEST_RENAMED);
        $t->assert_sql_update($sc, $trp_renamed, $trp);
        $t->assert_sql_update($sc, $trp_renamed, $trp, [sql_type::USER]);
        // the update with log is tested by the horizontal sql test, which writes the same sql name
        $t->assert_sql_update($sc, $trp_renamed, $trp, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_update($sc, $trp_excl, $trp, [sql_type::LOG]);
        $t->assert_sql_update($sc, $trp_excl, $trp, [sql_type::LOG, sql_type::USER]);

        // the plural is a text that a user can change like the plural of a word
        $t->subheader($ts . 'sql write of the plural');
        $trp_plural = $t_trp->triple();
        $trp_plural->plural = triple_names::MATH_CONST_PLURAL;
        $t->assert_sql_update($sc, $trp_plural, $trp, [sql_type::LOG]);
        $t->assert_sql_update($sc, $trp_plural, $trp, [sql_type::LOG, sql_type::USER]);
        $test_name = 'a new plural of a triple is saved';
        $fld_names = $trp_plural->db_fields_changed($trp, new user_message($t->usr1))->names();
        $t->assert_contains($test_name, $fld_names, [triple_fields::FLD_PLURAL]);
        $test_name = '... and is part of the user changes compared with the standard';
        $trp_delta = $trp_plural->delta($trp, new triple($t->usr1));
        $t->assert($test_name, $trp_delta->plural, triple_names::MATH_CONST_PLURAL);
        // negative: the same plural and a triple without plural are no change
        $test_name = '... but not the same plural again';
        $fld_names = $trp_plural->db_fields_changed(clone $trp_plural, new user_message($t->usr1))->names();
        $t->assert_contains_not($test_name, $fld_names, [triple_fields::FLD_PLURAL]);
        $test_name = '... and not the missing plural of two triples';
        $fld_names = $t_trp->triple()->db_fields_changed($trp, new user_message($t->usr1))->names();
        $t->assert_contains_not($test_name, $fld_names, [triple_fields::FLD_PLURAL]);
        $test_name = 'the change log has a field for the plural of the triple';
        $fld_id = $sys->typ_lst->cng_fld->id($sc->table_id(triple::class) . triple_fields::FLD_PLURAL);
        $t->assert_greater_zero($test_name, $fld_id);
        $test_name = '... and another one for the plural in the user table';
        $usr_fld_id = $sys->typ_lst->cng_fld->id(
            $sc->table_id(triple::class, new sql_type_list([sql_type::USER])) . triple_fields::FLD_PLURAL);
        $t->assert_greater_zero($test_name, $usr_fld_id);
        $t->assert_false($test_name . ' with another id', $usr_fld_id == $fld_id);

        $t->subheader($ts . 'do not update a link guard');
        $t_wrd = new test_words($t);
        $t_vrb = new test_verbs($t);
        $trp = $t_trp->triple();
        $trp_from = clone $trp;
        $trp_from->set_from($t_wrd->word_pi()->phrase());
        $trp_verb = clone $trp;
        $trp_verb->set_verb($t_vrb->verb_is());
        $trp_to = clone $trp;
        $trp_to->set_to($t_wrd->word_year()->phrase());
        $t->assert_link_guard($sc, $trp, ['from' => $trp_from, 'verb' => $trp_verb, 'to' => $trp_to]);

        $t->subheader($ts . 'sql delete');
        $t->assert_sql_delete($sc, $trp, [sql_type::USER]);
        // is covered already by the horizontal tests, also without log, because an object with translations is always
        // deleted with log (sandbox::sql_delete), so a second test object would write another version of the fixture
        //$t->assert_sql_delete($sc, $trp, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $trp, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc, $trp, [sql_type::EXCLUDE]);
        $t->assert_sql_delete($sc, $trp, [sql_type::USER, sql_type::EXCLUDE]);
        // the exclusion of a triple that is still used, which keeps the triple for the other users
        $t->assert_sql_exclude($sc, $trp);
        // a triple that is not in the database is used by no data, so the check needs no database;
        // the triples that data uses are checked in triple_write_tests
        $test_name = 'a triple without id is used by no data';
        $trp_new = $t_trp->triple_filled_add_name();
        $is_used = $trp_new->used_by_data($msg);
        $t->assert_false($test_name, $is_used);

        // a translation is the user row of its language with the language in the change log
        // an own sql creator, because a write sets the language of the creator to the one of the object
        $t->subheader($ts . 'sql write of a translation');
        $sc_trl = new sql_creator();
        $trp = $t_trp->triple();
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $trp->name() . ' ' . languages::TRANSLATE;
        $trp_de = $trp->translation_object($trl);
        $t->assert_sql_insert($sc_trl, $trp_de, [sql_type::LOG, sql_type::USER]);
        $trl_chg = clone $trl;
        $trl_chg->description = triple_names::MATH_CONST_COM . ' ' . languages::TRANSLATE;
        $trp_de_chg = $trp->translation_object($trl_chg);
        $t->assert_sql_update($sc_trl, $trp_de_chg, $trp_de, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc_trl, $trp_de, [sql_type::LOG, sql_type::USER]);
        $test_name = 'the translations of all users of a triple are loaded together';
        $sc_trl->reset(sql_db::POSTGRES);
        $t->assert_qp($trp->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $sc_trl->reset(sql_db::MYSQL);
        $t->assert_qp($trp->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $test_name = 'the translated name of a triple is its given name in the language';
        $t->assert($test_name, $trp_de->name_given(), $trl->name);
        $test_name = '... and the translation keeps the linked phrases for the change log';
        $t->assert($test_name, $trp_de->from_id(), $trp->from_id());
        // negative: a translation of only the description does not set a name
        $test_name = 'a translation of only the description has no given name';
        $trl_com = new translation(languages::TRANSLATE_ID);
        $trl_com->description = $trl_chg->description;
        $trp_de_com = $trp->translation_object($trl_com);
        $t->assert_null($test_name, $trp_de_com->name_given());
        $test_name = 'a triple has texts to translate';
        $t->assert_true($test_name, $trp->is_translatable());
        // the plural is a translated text like the one of a word
        $test_name = 'the translated plural of a triple is written to the row of the language';
        $trl_plural = clone $trl;
        $trl_plural->plural = triple_names::MATH_CONST_PLURAL . ' ' . languages::TRANSLATE;
        $trp_de_plural = $trp->translation_object($trl_plural);
        $t->assert($test_name, $trp_de_plural->plural, $trl_plural->plural);
        $t->assert_sql_insert($sc_trl, $trp_de_plural, [sql_type::LOG, sql_type::USER]);
        $test_name = '... and read from the row again';
        $sc_trl->reset(sql_db::POSTGRES);
        $t->assert_text_contains($test_name, $trp->load_sql_translations($sc_trl)->sql, triple_fields::FLD_PLURAL);
        $test_name = 'a triple in a language is read with the plural in the language';
        $sc_lan->reset(sql_db::POSTGRES);
        $sql_lan = $trp->load_sql_by_id($sc_lan, $trp->id())->sql;
        $t->assert_text_contains($test_name, $sql_lan, ' ' . sql::AS . ' ' . triple_fields::FLD_PLURAL);
        // negative: a translation without plural clears the plural of the default language
        $test_name = '... but a translation without plural has no plural';
        $t->assert_null($test_name, $trp_de->plural);

        $t->subheader($ts . 'view base object handling');
        $trp = $t_trp->triple_filled_add_name();
        $t->assert_reset($trp);

        $t->subheader($ts . 'code id in the api message');

        // the frontend reads the sort condition from the triple nested in the order triple
        $test_name = 'the api message of a triple has its code id';
        $json = $t_trp->numeric_descending()->api_json_array([api_types::TEST_MODE, api_types::INCL_PHRASES], $msg);
        $t->assert($test_name, $json[json_fields::CODE_ID] ?? '', table_orders::NUMERIC_DESC->value);
        $test_name = '... and the triple nested in another triple too';
        $json = $t_trp->numeric_desc_of_loss()->api_json_array([api_types::TEST_MODE, api_types::INCL_PHRASES], $msg);
        $t->assert($test_name, $json[json_fields::FROM_PHRASE][json_fields::CODE_ID] ?? '', table_orders::NUMERIC_DESC->value);
        // negative: a triple without a code id does not send an empty one
        $test_name = '... but a triple without a code id has none';
        $t->assert($test_name, array_key_exists(json_fields::CODE_ID, $json), false);

        $t->subheader($ts . 'code id on load');

        // the code id is read from the database for every user, because the permission
        // to set a code id is checked on the write and never on the read
        $test_name = 'a normal user reads the code id of a triple from the database';
        $db_row = [
            triple_fields::FLD_ID => triple_names::SYSTEM_TEST_ADD_ID,
            fields::FLD_CODE_ID => triple_names::SYSTEM_TEST_ADD_CODE_ID
        ];
        $trp = new triple($t->usr_normal);
        $trp->row_mapper_sandbox($db_row, $msg);
        $t->assert($test_name, $trp->get_code_id(), triple_names::SYSTEM_TEST_ADD_CODE_ID);
        $msg->reset();
        $test_name = 'a normal user still cannot set the code id of a triple';
        $trp = new triple($t->usr_normal);
        $t->assert_false($test_name, $trp->set_code_id(
            triple_names::SYSTEM_TEST_ADD_CODE_ID, new user_message($t->usr_normal)));

        $t->subheader($ts . 'code id on save');

        $old_code = triple_names::SYSTEM_TEST_ADD_CODE_ID;
        $new_code = $old_code . ' changed';
        $code_fields = function (?string $db_code, ?string $code, user $usr) use ($t_trp): array {
            $trp_db = $t_trp->triple();
            $trp_db->set_code_id_db($db_code);
            $trp_new = $t_trp->triple();
            $trp_new->set_code_id_db($code);
            return $trp_new->db_fields_changed($trp_db, new user_message($usr))->names();
        };
        $test_name = 'a new code id of a triple is saved';
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $code_fields(null, $old_code, $t->usr1)), true);
        $test_name = 'the code id is one of the fields of a triple';
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $t_trp->triple()->db_fields_all()), true);
        $test_name = 'the same code id is not saved again';
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $code_fields($old_code, $old_code, $t->usr1)), false);
        // a borrowed triple repeats the triple of its home file without the code id
        $test_name = 'a save without a code id keeps the code id of the database';
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $code_fields($old_code, null, $t->usr1)), false);
        $test_name = 'a system test user can overwrite a code id';
        // not usr1, which is a user with the normal email profile in the unit tests
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $code_fields($old_code, $new_code, test_users::user_sys_test())), true);
        $test_name = 'a system user can overwrite a code id';
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $code_fields($old_code, $new_code, $t->usr_system)), true);
        // negative: a developer can set a code id, but not overwrite one
        $usr_dev = new test_users()->user_dev(new user_message($t->usr_system));
        $test_name = 'a developer can set a missing code id';
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $code_fields(null, $old_code, $usr_dev)), true);
        $test_name = 'a developer cannot overwrite a code id';
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $code_fields($old_code, $new_code, $usr_dev)), false);
        $test_name = '... and is told so';
        $trp_db = $t_trp->triple();
        $trp_db->set_code_id_db($old_code);
        $trp_new = $t_trp->triple();
        $trp_new->set_code_id_db($new_code);
        $msg_dev = new user_message($usr_dev);
        $trp_new->db_fields_changed($trp_db, $msg_dev);
        $t->assert_false($test_name, $msg_dev->is_ok());
        $test_name = 'a normal user cannot overwrite a code id';
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $code_fields($old_code, $new_code, $t->usr_normal)), false);

        $t->subheader($ts . 'view on load');

        // the default view is read from the database, so that the views tab of the triple offers it on top
        $test_name = 'the default view of a triple is read from the database';
        $db_row = [
            triple_fields::FLD_ID => triple_names::MATH_CONST_ID,
            fields::FLD_VIEW => views::MATH_CONST_ID
        ];
        $trp = new triple($t->usr1);
        $trp->row_mapper_sandbox($db_row, $msg);
        $t->assert($test_name, $trp->get_view_id(), views::MATH_CONST_ID);
        $msg->reset();
        $test_name = '... and a triple without a default view has none';
        $db_row = [
            triple_fields::FLD_ID => triple_names::MATH_CONST_ID,
            fields::FLD_VIEW => null
        ];
        $trp = new triple($t->usr1);
        $trp->row_mapper_sandbox($db_row, $msg);
        $t->assert($test_name, $trp->get_view_id(), 0);
        $msg->reset();

        $t->subheader($ts . 'plural on load');
        $test_name = 'the plural of a triple is read from the database';
        $db_row = [
            triple_fields::FLD_ID => triple_names::MATH_CONST_ID,
            triple_fields::FLD_PLURAL => triple_names::MATH_CONST_PLURAL
        ];
        $trp = new triple($t->usr1);
        $trp->row_mapper_sandbox($db_row, $msg);
        $t->assert($test_name, $trp->plural, triple_names::MATH_CONST_PLURAL);
        $msg->reset();
        // negative: no plural is guessed if the database has none
        $test_name = '... and a triple without a plural has none';
        $db_row[triple_fields::FLD_PLURAL] = null;
        $trp = new triple($t->usr1);
        $trp->row_mapper_sandbox($db_row, $msg);
        $t->assert_null($test_name, $trp->plural);
        $msg->reset();

        $t->subheader($ts . 'unit triple on load');

        // the empty from phrase is no zero phrase id, which would be written to the system log as a warning
        $test_name = 'a unit triple without from phrase is loaded with its to phrase';
        $db_row = [
            triple_fields::FLD_ID => triple_names::M_PER_S_ID,
            triple_fields::FLD_FROM => self::DB_NO_PHRASE,
            triple_fields::FLD_TO => words::SECOND_ID
        ];
        $trp = new triple($t->usr1);
        $trp->row_mapper_sandbox($db_row, $msg);
        $to_id = $trp->to_id();
        $t->assert($test_name, $to_id, words::SECOND_ID);
        $test_name = '... but its from phrase stays empty';
        $from_id = $trp->from_id();
        $t->assert($test_name, $from_id, 0);
        $msg->reset();

        $t->subheader($ts . 'reverse check');

        // e.g. a page part that moves up is the reverse of the order triple that the move removes
        global $sys;
        $test_name = 'an order triple can be the reverse of another order triple';
        $trp = $t_trp->triple();
        $trp->set_verb_id($sys->typ_lst->vrb->id(verbs::FOLLOW));
        $t->assert_false($test_name, $trp->needs_reverse_check());
        $test_name = '... but another triple must not be the reverse of an existing one';
        $trp = $t_trp->triple();
        $t->assert_true($test_name, $trp->needs_reverse_check());

        $t->subheader($ts . 'debug id');

        // the debug id names the verb between the linked phrases
        $test_name = 'the debug id shows the verb';
        $trp = $t_trp->triple();
        $dsp = $trp->dsp_id();
        $t->assert_text_contains($test_name, $dsp, verbs::PART_NAME);

        // ... and the id of the triple
        $test_name = 'the debug id shows the triple id';
        $trp = $t_trp->triple();
        $dsp = $trp->dsp_id();
        $t->assert_text_contains($test_name, $dsp, triple_fields::FLD_ID);

        // negative: a triple without id and links shows its name, but no triple id
        $test_name = 'the debug id of a triple without id';
        $trp = $t_trp->triple_name_only();
        $dsp = $trp->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, triple_fields::FLD_ID);

        $t->subheader($ts . 'rename routing');

        // a name change of a triple is a key update (so the duplicate name check of the save
        // runs), but it never identifies the database row: only a change of the link fields
        // (from, verb, to) forces a new row, so a rename keeps the id and the related values
        // (see sandbox::save and is_id_key_updated)
        $trp_db = $t_trp->triple();
        $trp_ren = $t_trp->triple();
        $trp_ren->set_name($trp_db->name() . ' renamed');
        $test_name = 'a triple rename is a key update for the duplicate check';
        $t->assert_true($test_name, $trp_ren->is_key_updated($trp_db));
        $test_name = 'a triple rename never changes the database row identity';
        $t->assert_false($test_name, $trp_ren->is_id_key_updated($trp_db));
        $trp_lnk = $t_trp->triple();
        $trp_lnk->set_from($t_trp->triple_pi()->phrase());
        $test_name = 'a changed from phrase changes the database row identity of a triple';
        $t->assert_true($test_name, $trp_lnk->is_id_key_updated($trp_db));
        // e.g. an import by another user of a triple without a given name
        $test_name = 'a triple with another generated name does not block its own update';
        $t->assert_false($test_name, $trp_ren->is_other_row($trp_db));
        $test_name = '... but another triple does';
        $t->assert_true($test_name, $trp_ren->is_other_row($t_trp->triple_pi()));
        $test_name = '... and a word with the same id';
        $wrd = new test_words($t)->word();
        $wrd->id = $trp_ren->id();
        $t->assert_true($test_name, $trp_ren->is_other_row($wrd));

        $t->subheader($ts . 'no update diff treats an unset link end as empty');
        // under ex_def (the no_upd import mode) an unset from (id 0) is empty,
        // so filling it from the import is a fill-up, not a reported overwrite
        $trp_full = $t_trp->triple();
        $trp_empty_from = $t_trp->triple();
        $trp_empty_from->set_from(new phrase($t->usr1));
        $test_name = 'diff_msg reports no overwrite when the db from is empty and ex_def is set';
        $diff = $trp_empty_from->diff_msg($trp_full, true);
        $t->assert_true($test_name, $diff->is_ok());
        // without ex_def the same unset from is a real, reported difference
        $test_name = 'diff_msg reports the difference for an empty db from without ex_def';
        $diff = $trp_empty_from->diff_msg($trp_full, false);
        $t->assert_false($test_name, $diff->is_ok());
        // two set from ends that differ stay a reported overwrite even under ex_def
        $trp_other_from = $t_trp->triple();
        $trp_other_from->set_from($trp_other_from->get_to());
        $test_name = 'diff_msg reports an overwrite when both from ends are set but differ';
        $diff = $trp_full->diff_msg($trp_other_from, true);
        $t->assert_false($test_name, $diff->is_ok());

        $t->subheader($ts . 'fill');
        // the fill takes over only the fields that the request does not name, so a requested
        // type or name is the change and never a conflict (see update_put::fill_from_db)
        $trp_db = $t_trp->triple_filled_public();
        $trp_req = new triple($t->usr1);
        $trp_req->set_type(phrase_types::TIME, new user_message($t->usr1));
        $fill_msg = $trp_req->fill($trp_db, $t->usr1);
        $test_name = 'the fill with another requested type reports no conflict';
        $t->assert_true($test_name, $fill_msg->is_ok());
        $test_name = '... and keeps the requested type';
        $t->assert($test_name, $trp_req->type_code_id($msg), phrase_types::TIME);
        $test_name = '... but takes over the given name, because the name is not requested';
        $t->assert($test_name, $trp_req->name_given(), triple_names::MATH_CONST_GIVEN);
        // e.g. an import file that repeats the triple without the plural does not remove it
        $test_name = '... and the plural';
        $t->assert($test_name, $trp_req->plural, triple_names::MATH_CONST_PLURAL);
        // negative: a requested plural is the change and is not overwritten by the database
        $test_name = 'the fill keeps a requested plural';
        $trp_plu = new triple($t->usr1);
        $trp_plu->plural = triple_names::SYSTEM_TEST_ADD_PLURAL;
        $trp_plu->fill($trp_db, $t->usr1);
        $t->assert($test_name, $trp_plu->plural, triple_names::SYSTEM_TEST_ADD_PLURAL);
        $trp_ren = new triple($t->usr1);
        $trp_ren->set_name(triple_names::SYSTEM_TEST_RENAMED);
        $trp_ren->fill($trp_db, $t->usr1);
        $test_name = 'the fill of a renamed triple does not take over the old given name';
        $t->assert_null($test_name, $trp_ren->name_given());
        // the from and to phrases are filled once per level, so that a nested triple e.g. of an
        // XBRL import is filled in a time that grows with its triples and not with 4^depth
        $test_name = 'the fill of a nested triple reaches the deepest triple within the time limit';
        $trp_db = $t_trp->triple_nested(self::FILL_DEPTH);
        $trp_req = $t_trp->triple_nested(self::FILL_DEPTH);
        $deepest = $trp_req;
        for ($lvl = 1; $lvl < self::FILL_DEPTH; $lvl++) {
            $deepest = $deepest->get_from()->obj();
        }
        $deepest->description = null;
        $trp_req->fill($trp_db, $t->usr1);
        $t->assert($test_name, $deepest->description, triple_names::MATH_CONST_COM);

        // the no update import fills a clone of each import triple (see sandbox_list_named::update),
        // so the clone has its own from and to phrases and the fill never changes the original
        $test_name = 'the fill of a cloned triple fills the from triple of the clone';
        $trp_org = $t_trp->triple_nested(2);
        $from_org = $trp_org->get_from()->obj();
        $from_org->description = null;
        $trp_cpy = $trp_org->clone_all();
        $trp_cpy->fill($t_trp->triple_nested(2), $t->usr1);
        $t->assert($test_name, $trp_cpy->get_from()->obj()->description, triple_names::MATH_CONST_COM);
        // negative: the from triple of the original is the one of other import triples, so it keeps its empty field
        $test_name = '... but not the from triple of the original';
        $t->assert($test_name, $from_org->description ?? '', '');

        $t->subheader($ts . 'import of an excluded triple');
        // the undo import names the triple to delete only by its name (see triples_undo.json),
        // so the generated name of the missing from and to must not replace the name
        $test_name = 'the import of an excluded triple without from and to keeps the name';
        $trp = new triple($t->usr1);
        $trp->import_mapper([
            json_fields::NAME => triple_names::SYSTEM_TEST_ADD,
            json_fields::EXCLUDED => true
        ], $msg);
        $t->assert($test_name, $trp->name(true), triple_names::SYSTEM_TEST_ADD);
        // negative: the excluded triple is nevertheless hidden by the name without the excluded
        $test_name = '... but the name without the excluded is empty';
        $t->assert($test_name, $trp->name(), '');
        $msg->reset();

        // the mapping does not write to the database, so a new verb is saved by import_obj or with the data object
        $t->subheader($ts . 'import of a new verb');
        $test_name = 'the import of a triple with a new verb sets the verb';
        $trp = new triple($t->usr1);
        $vrb_dto = new data_object($t->usr1);
        $trp->import_mapper([
            json_fields::EX_FROM => word_names::MATH,
            json_fields::EX_VERB => verbs::TEST_ADD_NAME,
            json_fields::EX_TO => word_names::PI
        ], $msg, $vrb_dto);
        $trp_vrb_name = $trp->get_verb_name();
        $t->assert($test_name, $trp_vrb_name, verbs::TEST_ADD_NAME);
        $test_name = '... and adds it to the data object for the save before the triples';
        $dto_vrb_name = $vrb_dto->verb_list()->get_by_name(verbs::TEST_ADD_NAME)?->name();
        $t->assert($test_name, $dto_vrb_name, verbs::TEST_ADD_NAME);
        // negative: the mapping has not saved the verb
        $test_name = '... but does not save it';
        $trp_vrb_id = $trp->get_verb_id();
        $t->assert_null($test_name, $trp_vrb_id);
        $test_name = '... and a second triple with the same new verb shows the verb';
        $trp_2 = new triple($t->usr1);
        $trp_2->import_mapper([
            json_fields::EX_FROM => word_names::PI,
            json_fields::EX_VERB => verbs::TEST_ADD_NAME,
            json_fields::EX_TO => word_names::MATH
        ], $msg, $vrb_dto);
        $trp_vrb_name = $trp_2->get_verb_name();
        $t->assert($test_name, $trp_vrb_name, verbs::TEST_ADD_NAME);
        $test_name = '... and uses the same verb, so the data object saves it once';
        $dto_vrb_count = $vrb_dto->verb_list()->count();
        $t->assert($test_name, $dto_vrb_count, 1);
        $msg->reset();
        // negative: a verb that is not yet saved gives the triple no verb id
        $test_name = 'the verb id of a new verb is not set before the verb is saved';
        $trp->fill_new_verb();
        $trp_vrb_id = $trp->get_verb_id();
        $t->assert_null($test_name, $trp_vrb_id);
        // the save of the data object gives the verb its id, which is simulated here without database
        $test_name = '... but after the save of the verb the triple has its id';
        // without the verb in the data object the assert below reports the missing id instead of a fatal
        $dto_vrb = $vrb_dto->verb_list()->get_by_name(verbs::TEST_ADD_NAME);
        if ($dto_vrb != null) {
            $dto_vrb->id = verbs::TEST_ADD_ID;
        }
        $trp->fill_new_verb();
        $trp_vrb_id = $trp->get_verb_id();
        $t->assert($test_name, $trp_vrb_id, verbs::TEST_ADD_ID);
        $test_name = '... and finds the verb in the verb cache by its id';
        $trp_vrb_name = $trp->get_verb_name();
        $t->assert($test_name, $trp_vrb_name, verbs::TEST_ADD_NAME);
        // the verb cache is shared by all unit tests, so the verb added by fill_new_verb is removed again
        $sys->typ_lst->vrb->unset_by_id(verbs::TEST_ADD_ID);

        $t->subheader($ts . 'api');
        $trp = $t_trp->triple_filled_public();
        $t->assert_api_json($trp);
        // own file like word_full, because triple.json is the db triple of the api get test
        $t->assert_api($trp, 'triple_full');

        $t->subheader($ts . 'api mapping of an incomplete message');
        // an api message with only the id maps the id and does not fail
        $test_name = 'api_mapper with only the id keeps the id';
        $trp = new triple($t->usr1);
        $trp->api_mapper([json_fields::ID => triple_names::MATH_CONST_ID], $msg);
        $t->assert($test_name, $trp->id(), triple_names::MATH_CONST_ID);

        // an api message with only the name maps the name and leaves the id at 0
        $test_name = 'api_mapper with only the name keeps the name';
        $trp = new triple($t->usr1);
        $trp->api_mapper([json_fields::NAME => triple_names::MATH_CONST], $msg);
        $t->assert($test_name, $trp->name(), triple_names::MATH_CONST);
        $test_name = 'api_mapper with only the name leaves the id at 0';
        $t->assert($test_name, $trp->id(), 0);

        // an api message with neither the id nor the name maps nothing and leaves the id at 0
        $test_name = 'api_mapper with neither id nor name leaves the id at 0';
        $trp = new triple($t->usr1);
        $trp->api_mapper([], $msg);
        $t->assert($test_name, $trp->id(), 0);

        // an api message where the from, verb and to are present but null (an incomplete triple) maps
        // them to empty objects instead of throwing a TypeError; guards the phrase_from_api_json and
        // verb_from_api_json regression
        $test_name = 'api_mapper with a null from leaves the from phrase empty';
        $trp = new triple($t->usr1);
        $trp->api_mapper([
            json_fields::ID => triple_names::MATH_CONST_ID,
            json_fields::FROM => null,
            json_fields::VERB => null,
            json_fields::TO => null
        ], $msg);
        $t->assert($test_name, $trp->get_from()?->id() ?? 0, 0);
        $test_name = 'api_mapper with a null to leaves the to phrase empty';
        $t->assert($test_name, $trp->get_to()?->id() ?? 0, 0);
        $test_name = 'api_mapper with a null from/verb/to keeps the id';
        $t->assert($test_name, $trp->id(), triple_names::MATH_CONST_ID);
        $msg->reset();

        $t->subheader($ts . 'api mapper');

        // the to phrase of the api json is given by its id, so the mapper sets the to phrase by the id
        $test_name = 'the api mapper sets the to phrase of the triple';
        $trp_map = new triple($t->usr1);
        $trp_map->api_mapper($t_trp->triple()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $trp_map->get_to()->id(), word_names::MATH_ID);
        $msg->reset();

        // the from or the to of a triple can be a triple, which must not become the word with the same id
        $test_name = 'the api mapper keeps the negative phrase id of a triple as the to phrase';
        $trp_map = new triple($t->usr1);
        $trp_phr_id = triple_names::CANTON_ZURICH_ID * -1;
        $trp_map->api_mapper([json_fields::ID => triple_names::MATH_CONST_ID, json_fields::TO => $trp_phr_id], $msg);
        $t->assert($test_name, $trp_map->get_to()->id(), $trp_phr_id);
        $msg->reset();

        // a triple without the from phrase is incomplete, so the mapper reports the missing from phrase
        $test_name = 'the api mapper reports a missing from phrase';
        $trp_map = new triple($t->usr1);
        $api_json = [json_fields::ID => triple_names::MATH_CONST_ID, json_fields::FROM => null];
        $t->assert_false($test_name, $trp_map->api_mapper($api_json, $msg));
        $msg->reset();

        $test_name = 'the api mapper sets the plural of the triple';
        $trp_map = new triple($t->usr1);
        $api_json = [
            json_fields::ID => triple_names::MATH_CONST_ID,
            json_fields::PLURAL => triple_names::MATH_CONST_PLURAL
        ];
        $trp_map->api_mapper($api_json, $msg);
        $t->assert($test_name, $trp_map->plural, triple_names::MATH_CONST_PLURAL);
        $msg->reset();
        // negative: an empty plural is no change like for a word
        $test_name = '... but not an empty one';
        $trp_map = new triple($t->usr1);
        $api_json[json_fields::PLURAL] = '';
        $trp_map->api_mapper($api_json, $msg);
        $t->assert_null($test_name, $trp_map->plural);
        $msg->reset();

        $t->subheader($ts . 'api json array');

        // with the phrases the from phrase is sent with its name for the page title
        $test_name = 'the from phrase is sent with the phrases';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([api_types::INCL_PHRASES, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::FROM_PHRASE][json_fields::NAME], word_names::CONST_NAME);
        $msg->reset();

        // negative: without the phrases only the id of the from phrase is sent
        $test_name = 'the from phrase is not sent without the phrases';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::FROM_PHRASE, $vars);
        $msg->reset();

        // with the phrases the verb is sent with its name
        $test_name = 'the verb name is sent with the phrases';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([api_types::INCL_PHRASES, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::VERB][json_fields::NAME], verbs::PART_NAME);
        $msg->reset();

        // negative: without the phrases the verb is sent only by its id
        $test_name = 'the verb id is sent without the phrases';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::VERB], verbs::PART_ID);
        $msg->reset();

        // a triple without a given name is sent with the generated name
        $test_name = 'the generated name is sent if no name is given';
        $trp = $t_trp->triple_link_only();
        $vars = $trp->api_json_array([], $msg);
        $name = word_names::CONST_NAME . ' ' . verbs::PART_NAME . ' ' . word_names::MATH;
        $t->assert($test_name, $vars[json_fields::NAME], $name);
        $msg->reset();

        // negative: the name of a named triple is not replaced by the generated name
        $test_name = 'the name is sent if given';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::NAME], triple_names::MATH_CONST);
        $msg->reset();

        // the weight is only sent if set
        $test_name = 'the weight is sent if set';
        $trp = $t_trp->triple_impact();
        $vars = $trp->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::WEIGHT], test_const::TRIPLE_WEIGHT);
        $msg->reset();

        // negative: a triple without weight sends no weight
        $test_name = 'no weight is sent if not set';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::WEIGHT, $vars);
        $msg->reset();

        // the plural is only sent if set like the weight
        $test_name = 'the plural is sent if set';
        $trp = $t_trp->triple();
        $trp->plural = triple_names::MATH_CONST_PLURAL;
        $vars = $trp->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::PLURAL] ?? '', triple_names::MATH_CONST_PLURAL);
        $msg->reset();

        // negative: a triple without plural sends no plural
        $test_name = 'no plural is sent if not set';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PLURAL, $vars);
        $msg->reset();

        $t->subheader($ts . 'frontend');
        $trp = $t_trp->triple_pi();
        $t->assert_api_to_ui($trp, new triple_ui());

        // the weight is a float, so the edit field must keep the fraction; without float in
        // the form_field value union the coercion tries int before string and truncates
        // 0.5 to 0 (see html_base::form_field)
        $form = new system_form();
        $test_name = 'the edit form shows the fractional weight of a triple unchanged';
        $t->assert_text_contains($test_name, $form->form_field_weight($t_trp->triple_impact_ui()), 'value="0.5"');
        $test_name = 'the edit form of a triple without a weight starts with an empty weight field';
        $t->assert_false($test_name, str_contains($form->form_field_weight($t_trp->swiss_franc_ui()), 'value='));

        // the edit form shows the from phrase, the verb and the to phrase of the triple read only,
        // because a changed link would be another triple, and posts their ids unchanged
        $trp_named = test_triples::triple_add(
            test_words::word_add()->phrase(), test_verbs::verb_part(), test_words::word_add_to()->phrase());
        $trp_named_ui = new triple_ui($trp_named->api_json([api_types::INCL_RELATED, api_types::TEST_MODE]));
        $no_suggestions = new phrase_list_ui();
        $test_name = 'the triple edit form shows the from phrase read only';
        $from_html = $form->form_phrase($trp_named_ui, views::TRIPLE_EDIT, $msg_ui,
            components::FORM_PHRASE_FROM_CODE_ID, $no_suggestions, true);
        $t->assert_text_contains($test_name, $from_html, 'value="' . word_names::TEST_ADD . '" readonly');
        $test_name = '... and posts the id of the from phrase unchanged';
        $t->assert_text_contains($test_name, $from_html,
            'name="' . url_var::PHRASE_FROM . '" value="' . word_names::TEST_ADD_ID . '"');
        $test_name = '... and the to phrase';
        $to_html = $form->form_phrase($trp_named_ui, views::TRIPLE_EDIT, $msg_ui,
            components::FORM_PHRASE_TO_CODE_ID, $no_suggestions, true);
        $t->assert_text_contains($test_name, $to_html, 'value="' . word_names::TEST_ADD_TO . '" readonly');
        $test_name = '... and the verb';
        $vrb_html = $form->form_verb($trp_named_ui, views::TRIPLE_EDIT, $msg_ui, null);
        $t->assert_text_contains($test_name, $vrb_html, 'value="' . verbs::PART_NAME . '" readonly');
        $test_name = '... and posts the id of the verb unchanged';
        $t->assert_text_contains($test_name, $vrb_html, 'name="' . url_var::VERB . '" value="' . verbs::PART_ID . '"');
        // negative: a triple without its verb, e.g. a test render of a triple known only by its id,
        // offers the verb selection like the from and to phrase, so it never posts the verb 0
        global $ui_sys;
        $test_name = 'the triple edit form of a triple without verb offers the verb selection';
        $no_vrb_html = $form->form_verb(new triple_ui(), views::TRIPLE_EDIT, $msg_ui, $ui_sys->typ_lst_cache);
        $t->assert_text_not_contains($test_name, $no_vrb_html, html_base::READONLY);
        // negative: the add form of a new triple has no from phrase to preselect and offers the selection
        $test_name = 'the triple add form starts with an empty from phrase';
        $add_html = $form->form_phrase(new triple_ui(), views::TRIPLE_ADD, $msg_ui,
            components::FORM_PHRASE_FROM_CODE_ID, $no_suggestions, true);
        $t->assert_text_not_contains($test_name, (string)strstr($add_html, '<datalist', true), 'value=');
        $test_name = '... which the user can change';
        $t->assert_text_not_contains($test_name, $add_html, html_base::READONLY);
        $test_name = '... and the missing from phrase is no warning';
        $msg_from = new user_message_ui();
        $msg_from->log_test_only = true;
        $form->form_phrase(new triple_ui(), views::TRIPLE_ADD, $msg_from, components::FORM_PHRASE_FROM_CODE_ID, $no_suggestions, true);
        $t->assert($test_name, $msg_from->log_test_txt, '');
        $test_name = '... but for a saved triple it is';
        $trp_no_from = new triple_ui();
        $trp_no_from->set_id(triple_names::PI_ID);
        $t->assert_log_err($test_name, fn() => $form->form_phrase($trp_no_from, views::TRIPLE_EDIT, $msg_from,
            components::FORM_PHRASE_FROM_CODE_ID, $no_suggestions, true), 'id missing', $msg_from);

        // the url array is the inverse of url_mapper, so it carries the linked phrases, the verb and
        // the triple fields that the edit form posts; a field that is not set is left out, so that a
        // union with a posted url never masks a posted value with an empty one
        $test_name = 'the url array of a triple contains the linked phrases and the verb';
        $trp_url = test_triples::triple_add_ui()->to_url_array($msg_ui);
        $t->assert($test_name, $trp_url[url_var::PHRASE_FROM], word_names::TEST_ADD_ID);
        $t->assert($test_name . ' and the verb', $trp_url[url_var::VERB], verbs::PART_ID);
        $t->assert($test_name . ' and the to phrase', $trp_url[url_var::PHRASE_TO], word_names::TEST_ADD_TO_ID);

        // the expected weight is the same fractional one as in the edit form test above, which
        // test_triples::triple_impact sets to match the db row of units.json
        $test_name = 'the url array of a triple contains the weight, plural and impact';
        $trp_ui = $t_trp->triple_impact_ui();
        $trp_ui->plural = triple_names::MATH_CONST_PLURAL;
        $trp_url = $trp_ui->to_url_array($msg_ui);
        $t->assert($test_name, $trp_url[url_var::WEIGHT], 0.5);
        $t->assert($test_name . ' and the plural', $trp_url[url_var::PLURAL], triple_names::MATH_CONST_PLURAL);
        $t->assert($test_name . ' and the impact', $trp_url[url_var::IMPACT], impacts::MAX);

        // e.g. the undo link of an overwritten plural needs the url var of the field
        $test_name = 'the change preview of a triple knows the url var of the plural';
        $t->assert($test_name, $trp_ui->db_fld_to_url()[triple_fields::FLD_PLURAL] ?? '', url_var::PLURAL);
        $test_name = '... and the position of the plural';
        $t->assert_contains($test_name, $trp_ui->sandbox_fld_order(), [triple_fields::FLD_PLURAL]);

        // the usage and the impact are never null, so both are dropped by their value like in the
        // word url array, which leaves the id as the only field of a triple that is always sent
        $test_name = 'the url array of a new triple contains only the id';
        $trp_url = new triple_ui()->to_url_array($msg_ui);
        $t->assert($test_name, $trp_url[url_var::ID], 0);
        $t->assert_contains_not($test_name . ' and no unset field', array_keys($trp_url), [
            url_var::PHRASE_FROM, url_var::VERB, url_var::PHRASE_TO, url_var::WEIGHT,
            url_var::PLURAL, url_var::USAGE, url_var::IMPACT,
            url_var::NAME, url_var::DESCRIPTION, url_var::TYPE,
            url_var::SHARE, url_var::PROTECTION, url_var::OWNER]);

        $t->subheader($ts . 'url mapping of phrases posted by name');
        // the datalist edit fields submit the shown phrase name instead of the id, so the url
        // mapper must resolve the name (e.g. 'Zurich') via the request cache to the phrase
        $t_phr = new test_phrases($t);
        $dto_ui = new data_object_ui();
        $dto_ui->phr_lst = $t_phr->list_ui();
        $phr_name = $dto_ui->phr_lst->lst()[0]->name();
        $trp_ui = new triple_ui();
        $map_msg = new user_message_ui();
        $trp_ui->url_mapper([
            url_var::ID => 1,
            url_var::NAME => triple_names::SYSTEM_TEST_ADD,
            url_var::PHRASE_FROM => $phr_name,
            url_var::WEIGHT => ''
        ], $map_msg, $dto_ui);
        $test_name = 'a from phrase posted by name is resolved via the request cache';
        $t->assert($test_name, $trp_ui->get_from()?->name(), $phr_name);
        $test_name = 'an empty weight posted by the edit form is kept as not set';
        $t->assert_true($test_name, $trp_ui->weight === null);

        $test_name = 'an unknown phrase name is reported to the user';
        $trp_ui = new triple_ui();
        $map_msg = new user_message_ui();
        $trp_ui->url_mapper([
            url_var::ID => 1,
            url_var::NAME => triple_names::SYSTEM_TEST_ADD,
            url_var::PHRASE_FROM => test_const::PHRASE_NOT_EXISTING
        ], $map_msg, $dto_ui);
        $t->assert_true($test_name, $map_msg->has_msg_id(msg_id::PHRASE_NAME_NOT_FOUND));

        $test_name = 'a list in the url is no from phrase';
        $trp_ui = new triple_ui();
        $trp_ui->url_mapper([
            url_var::ID => 1,
            url_var::NAME => triple_names::SYSTEM_TEST_ADD,
            url_var::PHRASE_FROM => [$phr_name],
            url_var::PHRASE_TO => [$phr_name],
            url_var::PLURAL => [triple_names::MATH_CONST_PLURAL]
        ], new user_message_ui(), $dto_ui);
        $t->assert_true($test_name, $trp_ui->get_from() === null);
        $test_name = '... and no to phrase';
        $t->assert_true($test_name, $trp_ui->get_to() === null);
        $test_name = '... and no plural';
        $t->assert_true($test_name, $trp_ui->plural === null);

        $test_name = 'a triple with only one linked phrase is rejected';
        $trp_ui = new triple_ui();
        $trp_ui->set_name(triple_names::SYSTEM_TEST_ADD);
        $val_msg = new user_message_ui();
        $trp_ui->set_from_by_id(1, $val_msg, $dto_ui);
        $t->assert_false($test_name, $trp_ui->input_valid($val_msg, url_var::CRUD_UPDATE));
        $test_name = '... and the user is told that both phrases are needed';
        $t->assert_true($test_name, $val_msg->has_msg_id(msg_id::TRIPLE_PHRASES_MISSING));

        // negative: an unknown phrase name posted as the from phrase is reported to the user
        $test_name = 'an unknown from phrase name is reported to the user';
        $trp_ui = new triple_ui();
        $from_msg = new user_message_ui();
        $trp_ui->set_from_by_id(test_const::PHRASE_NOT_EXISTING, $from_msg, $dto_ui);
        $t->assert_true($test_name, $from_msg->has_msg_id(msg_id::PHRASE_NAME_NOT_FOUND));

        $t->subheader($ts . 'frontend phrases_related round-trip');
        // build a target phrase ("Pi") that should appear in the triple's related list, and
        // wrap it in a one-entry json array. The frontend phrase_list api_mapper then turns
        // it into a phrase_list whose api_array round-trips back to the same json shape.
        $target_trp = $t_trp->triple_pi_name();
        $related_json = [[
            json_fields::OBJECT_CLASS => json_fields::CLASS_TRIPLE,
            json_fields::ID => $target_trp->id(),
            json_fields::NAME => $target_trp->name(),
        ]];
        $symbol_trp = $t_trp->triple_pi();
        $trp_json = json_decode($symbol_trp->api_json(), true);
        $trp_json[json_fields::PHRASES_RELATED] = $related_json;
        $trp_ui = new triple_ui(json_encode($trp_json));
        $test_name = 'triple ui api_mapper populates phrases_related from json';
        $t->assert_true($t->name . $test_name,
            $trp_ui->phr_lst !== null and !$trp_ui->phr_lst->is_empty());
        $test_name = 'triple ui api_array re-emits phrases_related';
        $t->assert_true($t->name . $test_name,
            array_key_exists(json_fields::PHRASES_RELATED, $trp_ui->api_array([], $msg_ui)));
        // negative: a triple without phrases_related in its json keeps the field null
        $bare_trp_ui = new triple_ui($symbol_trp->api_json());
        $test_name = 'triple ui phrases_related stays null when json key is absent';
        $t->assert_true($t->name . $test_name, $bare_trp_ui->phr_lst === null);
        $test_name = 'triple ui api_array omits phrases_related when null';
        $t->assert_true($t->name . $test_name,
            !array_key_exists(json_fields::PHRASES_RELATED, $bare_trp_ui->api_array([], $msg_ui)));

        $t->subheader($ts . 'import and export');
        $t->assert_ex_and_import($t_trp->triple(), $t->usr_system);
        $t->assert_ex_and_import($t_trp->triple_filled_add_name(), $t->usr_system);
        $json_file = 'unit/triple/pi.json';
        $t->assert_json_file(new triple($t->usr1), $json_file);

        // the name of the triple is exported
        $test_name = 'export includes the name';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NAME], triple_names::MATH_CONST);
        $msg->reset();

        // negative: a triple with only the links set exports no name
        $test_name = 'export without name';
        $trp = $t_trp->triple_link_only();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME, $exp);
        $msg->reset();

        // the description of the triple is exported
        $test_name = 'export includes the description';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::DESCRIPTION], triple_names::MATH_CONST_COM);
        $msg->reset();

        // negative: a triple without description exports no description
        $test_name = 'export without description';
        $trp = $t_trp->triple_link_only();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $exp);
        $msg->reset();

        // the plural is imported and exported again
        $test_name = 'the import and export includes the plural';
        $imp_json = [
            json_fields::NAME => triple_names::MATH_CONST,
            json_fields::PLURAL => triple_names::MATH_CONST_PLURAL,
            json_fields::EX_FROM => word_names::CONST_NAME,
            json_fields::EX_VERB => verbs::PART_NAME,
            json_fields::EX_TO => word_names::MATH,
            json_fields::TRANSLATIONS => [languages::TRANSLATE => [
                json_fields::PLURAL => triple_names::MATH_CONST_PLURAL . ' ' . languages::TRANSLATE
            ]]
        ];
        $trp = new triple($t->usr1);
        $trp->import_mapper($imp_json, $msg, new data_object($t->usr1));
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::PLURAL] ?? '', triple_names::MATH_CONST_PLURAL);
        $test_name = '... and the plural in another language';
        $t->assert($test_name, json_encode($exp[json_fields::TRANSLATIONS] ?? null),
            json_encode($imp_json[json_fields::TRANSLATIONS]));
        $msg->reset();

        // negative: a triple without plural exports no plural
        $test_name = 'export without plural';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::PLURAL, $exp);
        $msg->reset();

        // a not default phrase type is exported by its name
        $test_name = 'export includes a not default type';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TYPE_NAME], phrase_types::MATH_CONST_NAME);
        $msg->reset();

        // negative: the default phrase type is left out of the export
        $test_name = 'export leaves out the default type';
        $trp = $t_trp->triple_default_type();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TYPE_NAME, $exp);
        $msg->reset();

        // the linked phrases are exported by their names
        $test_name = 'export includes the from and to name';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::EX_FROM], word_names::CONST_NAME);
        $t->assert($test_name, $exp[json_fields::EX_TO], word_names::MATH);
        $msg->reset();

        // negative: a triple without links exports no from and to
        $test_name = 'export without from and to';
        $trp = $t_trp->triple_api();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::EX_FROM, $exp);
        $t->assert_key_not_exists($test_name, json_fields::EX_TO, $exp);
        $msg->reset();

        // the verb is exported by its name instead of the predicate code id
        $test_name = 'export includes the verb name';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::EX_VERB], verbs::PART_NAME);
        $t->assert_key_not_exists($test_name, json_fields::PREDICATE, $exp);
        $msg->reset();

        // negative: a triple without verb exports no verb
        $test_name = 'export without verb';
        $trp = $t_trp->triple_api();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::EX_VERB, $exp);
        $msg->reset();

        // the view is exported by its name
        $test_name = 'export includes the view name';
        $trp = $t_trp->triple_filled();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::VIEW], views::MATH_CONST_NAME);
        $msg->reset();

        // negative: a triple without view exports no view
        $test_name = 'export without view';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::VIEW, $exp);
        $msg->reset();

        // the usage is exported to validate the consistency
        $test_name = 'export includes the usage';
        $trp = $t_trp->triple_filled();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::USAGE], triple_names::SYSTEM_TEST_ADD_USAGE);
        $msg->reset();

        // negative: a triple without usage exports no usage
        $test_name = 'export without usage';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::USAGE, $exp);
        $msg->reset();

        // the impact is part of the export so that it round-trips
        $test_name = 'export includes the impact';
        $trp = $t_trp->triple_impact();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::IMPACT], impacts::MAX);
        $msg->reset();

        // negative: a triple without impact exports no impact
        $test_name = 'export without impact';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::IMPACT, $exp);
        $msg->reset();

        // the weight is part of the export so that it round-trips
        $test_name = 'export includes the weight';
        $trp = $t_trp->triple_impact();
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::WEIGHT], test_const::TRIPLE_WEIGHT);
        $msg->reset();

        // negative: a triple without weight exports no weight
        $test_name = 'export without weight';
        $trp = $t_trp->triple();
        $exp = $trp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::WEIGHT, $exp);
        $msg->reset();

        // the impact field is part of the triple im- and export
        // even if the impact is expected to be calculated internal
        // it is included in the im- and export for an initial value
        // e.g. if the calculation definition is not yet set 
        $trp = $t_trp->triple();
        $trp->set_impact(impacts::HIGH);
        $json_ex = $trp->export_json($msg, [], false);
        // the assert follows the json export above, so a page timeout is used to avoid a false timeout
        $t->assert($ts . 'export includes the impact', $json_ex[json_fields::IMPACT] ?? null, impacts::HIGH, $t::TIMEOUT_LIMIT_PAGE);
        // re-import the exported json and check that the impact is read back
        $trp_in = new triple($t->usr_system);
        $trp_in->import_mapper($json_ex, new user_message($t->usr_system), new data_object($t->usr_system));
        $t->assert($ts . 'import reads the impact', $trp_in->impact, impacts::HIGH);

        // the translations of a triple are imported like the ones of a word (docs/llm/json_structure.md)
        $t->subheader($ts . 'import of the translations');
        $name_de = triple_names::MATH_CONST . ' ' . languages::TRANSLATE;
        $trp_json = [
            json_fields::EX_FROM => word_names::CONST_NAME,
            json_fields::EX_VERB => verbs::PART_NAME,
            json_fields::EX_TO => word_names::MATH
        ];
        $test_name = 'the import reads the translated name of a triple';
        $imp_msg = new user_message($t->usr1);
        $trp_in = new triple($t->usr1);
        $trp_json[json_fields::TRANSLATIONS] = [languages::TRANSLATE => [json_fields::NAME => $name_de]];
        $trp_in->import_mapper($trp_json, $imp_msg, new data_object($t->usr1));
        $t->assert($test_name, $trp_in->trl_lst?->get(languages::TRANSLATE_ID)?->name, $name_de);
        $test_name = '... without a message about the translation';
        $t->assert_text_not_contains($test_name, $imp_msg->text(), $name_de);
        $test_name = '... and the name of the triple stays the generated name in the default language';
        $t->assert_text_not_contains($test_name, $trp_in->name(), languages::TRANSLATE);
        // negative: an unknown language code and the default language are reported and not imported
        $test_name = 'a translation of a triple to an unknown language code is reported';
        $unknown_code = 'xx';
        $imp_msg = new user_message($t->usr1);
        $trp_in = new triple($t->usr1);
        $trp_json[json_fields::TRANSLATIONS] = [$unknown_code => [json_fields::NAME => $name_de]];
        $trp_in->import_mapper($trp_json, $imp_msg, new data_object($t->usr1));
        $t->assert_text_contains($test_name, $imp_msg->text(), $unknown_code);
        $test_name = '... and not added';
        $t->assert_true($test_name, $trp_in->trl_lst?->is_empty());
        $test_name = 'a translation of a triple to the default language is reported';
        $imp_msg = new user_message($t->usr1);
        $trp_in = new triple($t->usr1);
        $trp_json[json_fields::TRANSLATIONS] = [languages::DEFAULT => [json_fields::NAME => $name_de]];
        $trp_in->import_mapper($trp_json, $imp_msg, new data_object($t->usr1));
        $t->assert_false($test_name, $imp_msg->is_ok());

        // the generated name in a language: the from and to in the language and the verb from the translation file
        $t->subheader($ts . 'generated name in a language');
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $mtr_de = new Translator(languages::TRANSLATE);
        $from_de = word_names::CONST_NAME . ' ' . languages::TRANSLATE;
        $to_de = word_names::MATH . ' ' . languages::TRANSLATE;
        $trp = $t_trp->triple_link_only();
        $trp->get_from()->set_name($from_de);
        $trp->get_to()->set_name($to_de);
        $test_name = 'the generated German name of a triple uses the German verb';
        $vrb_de = $mtr_de->txt(msg_id::VERB_NAME_CONTAINS);
        $name_de = $from_de . ' ' . $vrb_de . ' ' . $to_de;
        $t->assert($test_name, $trp->generate_name_in_language(languages::TRANSLATE_ID, $msg_de), $name_de);
        // negative: the default language uses the name of the verb
        $test_name = '... but the default language the name of the verb';
        $t->assert($test_name, $trp->generate_name(), $from_de . ' ' . verbs::PART_NAME . ' ' . $to_de);
        $test_name = 'the verb "is a" is not part of the generated name, also not in German';
        $trp_is = $t_trp->triple_link_only();
        $trp_is->set_verb(new test_verbs($t)->verb_is());
        $trp_is->get_from()->set_name($from_de);
        $trp_is->get_to()->set_name($to_de);
        $name_is_de = $from_de . ' (' . $to_de . ')';
        $t->assert($test_name, $trp_is->generate_name_in_language(languages::TRANSLATE_ID, $msg_de), $name_is_de);
        $msg_de->reset();

        // the generated name in a language is not stored, so the search by name splits it into the from, the verb and
        // the to (docs/llm/dev-log/2026-12-09_language_L4d.md); a part is "<from>|<verb id>|<to>" for the compare
        $t->subheader($ts . 'parts of a generated name in a language');
        $test_name = 'a generated German name is split at the German name of the verb';
        $part = $from_de . '|' . verbs::PART_ID . '|' . $to_de;
        $part_lst = $this->name_parts_text($trp->generated_name_parts($name_de, languages::TRANSLATE_ID));
        $t->assert_text_contains($test_name, $part_lst, $part);
        $test_name = '... and the German name of the verb "is a" at the bracket';
        $part_is = $from_de . '|' . $sys->typ_lst->vrb->id(verbs::IS) . '|' . $to_de;
        $part_lst = $this->name_parts_text($trp->generated_name_parts($name_is_de, languages::TRANSLATE_ID));
        $t->assert_text_contains($test_name, $part_lst, $part_is);
        // negative: the name of the verb in the default language is not the verb of a German name
        $test_name = 'a German name with the verb in the default language is not split at the verb';
        $name_mixed = $from_de . ' ' . verbs::PART_NAME . ' ' . $to_de;
        $part_lst = $this->name_parts_text($trp->generated_name_parts($name_mixed, languages::TRANSLATE_ID));
        $t->assert_text_not_contains($test_name, $part_lst, $part);
        $test_name = 'a name without verb and without bracket has no parts';
        $part_lst = $this->name_parts_text($trp->generated_name_parts(word_names::MATH, languages::TRANSLATE_ID));
        $t->assert($test_name, $part_lst, '');


        $test_name = 'check if database would not be updated if only the name is given in import';
        $in_trp = $t_trp->triple_name_only();
        $db_trp = $t_trp->triple();
        $t->assert($t->name . 'needs_db_update ' . $test_name, $in_trp->needs_db_update($db_trp, $msg), false);

        $in_trp = $t_trp->triple_link_only();
        $db_trp = $t_trp->triple();
        $t->assert($t->name . 'needs_db_update ' . $test_name, $in_trp->needs_db_update($db_trp, $msg), false);

        // e.g. assigned_views.json adds the default view to the existing triple "mathematical constant"
        $test_name = 'an import that adds a default view to a triple updates the database';
        $in_trp = $t_trp->triple_name_only();
        $in_trp->set_view_id(views::MATH_CONST_ID);
        $db_trp = $t_trp->triple();
        $needs_upd = $in_trp->needs_db_update($db_trp, $msg);
        $t->assert_true($test_name, $needs_upd);
        $test_name = '... but not if the triple has this default view already';
        $db_trp->set_view_id(views::MATH_CONST_ID);
        $needs_upd = $in_trp->needs_db_update($db_trp, $msg);
        $t->assert_false($test_name, $needs_upd);

    }

    /**
     * similar to assert_load_sql of the test base but for the standard (generated) triple name
     * check the object load by name SQL statements for all allowed SQL database dialects
     *
     * @param sql_creator $sc does not need to be connected to a real database
     * @param triple $trp the user sandbox object e.g. a word
     */
    private function assert_sql_by_name_generated(sql_creator $sc, triple $trp, test_cleanup $t): void
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $trp->load_sql_by_name_generated($sc, 'System test', $trp::class);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $trp->load_sql_by_name_generated($sc, 'System test', $trp::class);
            $t->assert_qp($qp, $sc->db_type);
        }
    }

    /**
     * @param array $parts the parts of a generated name as triple::generated_name_parts returns them
     * @return string one line "<from>|<verb id>|<to>" per part, so that an assert shows all parts that have been found
     */
    private function name_parts_text(array $parts): string
    {
        $lines = [];
        foreach ($parts as $part) {
            $lines[] = implode('|', $part);
        }
        return implode("\n", $lines);
    }

}
