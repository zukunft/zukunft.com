<?php

/*

    test/php/unit_write/export_write_tests.php - the export of a phrase selection with test objects of the database
    ------------------------------------------


    This file is part of zukunft.com - calc with words

    zukunft.com is free software: you can redistribute it and/or modify it
    under the terms of the GNU General Public License as
    published by the Free Software Foundation, either version 3 of
    the License, or (at your option) any later version.
    zukunft.com is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with zukunft.com. If not, see <http://www.gnu.org/licenses/agpl.html>.

    To contact the authors write to:
    Timon Zielonka <timon@zukunft.com>

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::EXPORT . 'export.php';
include_once paths::EXPORT . 'export_type.php';
include_once paths::MODEL_IMPORT . 'import_file.php';
include_once paths::SHARED_CONST . 'components.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once test_paths::CONST . 'files.php';

use Zukunft\ZukunftCom\main\php\cfg\export\export;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class export_write_tests
{

    /**
     * the export of a private word is only for its owner and the csv of a formula without results is the head only;
     * both need own test rows, which are removed again through the logged delete
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    function run(test_cleanup $t): void
    {
        // init
        $t_db = new test_db_load($t);
        $exp = new export();
        $msg = new user_message($t->usr1);
        // a user without admin or test profile, because these may read every object (see sandbox::is_readable_by)
        $msg_normal = new user_message($t->usr_normal);

        // start the test section (ts)
        $ts = 'db write export ';
        $t->header($ts);

        $t->subheader($ts . 'private phrase');
        $test_name = 'the owner exports the own private word';
        $wrd = $t_db->add_word($msg, word_names::TEST_ADD);
        $wrd->set_share(share_types::PRIVATE);
        $wrd->save($msg);
        $result = $exp->file_text([word_names::TEST_ADD], [], url_var::EXPORT_FORMAT_JSON, $msg);
        $t->assert_text_contains($test_name, $result, word_names::TEST_ADD, $t::TIMEOUT_LIMIT_DB_MULTI);
        $msg->reset();

        $test_name = '... but another user gets no export of it';
        $result = $exp->file_text([word_names::TEST_ADD], [], url_var::EXPORT_FORMAT_JSON, $msg_normal);
        $t->assert($test_name, $result, '', $t::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = '... and the message that nothing is selected';
        $t->assert_text_contains($test_name, $msg_normal->text(), msg_id::EXPORT_PHRASE_MISSING->text());
        $msg_normal->reset();

        $t->subheader($ts . 'formula results');
        $test_name = 'a formula without results gives the csv head only';
        $wrd_to = $t_db->add_word($msg, word_names::TEST_ADD_TO);
        $frm = $t_db->add_formula(formula_names::SYSTEM_TEST_NO_RESULT, formula_names::SYSTEM_TEST_NO_RESULT_EXP, $msg);
        $result = $exp->formula_result_csv([formula_names::SYSTEM_TEST_NO_RESULT], $msg);
        $quoted_name = library::CSV_ENCLOSURE . formula_names::SYSTEM_TEST_NO_RESULT . library::CSV_ENCLOSURE;
        $target = library::CSV_DELIMITER . $quoted_name . "\n";
        $t->assert($test_name, $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);
        $msg->reset();

        $test_name = '... but a word is no formula';
        $result = $exp->formula_result_csv([word_names::TEST_ADD_TO], $msg);
        $t->assert($test_name, $result, '');

        $test_name = '... which the message names';
        $t->assert_text_contains($test_name, $msg->text(), word_names::TEST_ADD_TO);
        $msg->reset();

        // cleanup through the logged delete; the change log rows go with the cleanup of the reserved test names
        $test_name = 'the test formula and the test words are removed again';
        $frm->del($msg);
        $wrd_to->del($msg);
        $wrd->del($msg);
        $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
        $msg->reset();

        $this->assert_translations($t, $ts);
    }

    /**
     * the round trip of the translations through the database: the file is imported, exported and compared, and
     * each user exports per language the own translation, else the standard translation of the owner
     *
     * @param test_cleanup $t the test environment with the test users
     * @param string $ts the name of the test section
     * @return void
     */
    private function assert_translations(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'translations');
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);
        $msg2 = new user_message($t->usr2);
        $file_json = json_decode(file_get_contents(test_files::IMPORT_TRANSLATIONS), true);
        $file_trl = array_column($file_json[json_fields::WORDS], json_fields::TRANSLATIONS, json_fields::NAME);
        $own_name = word_names::TEST_ADD . ' ' . languages::TRANSLATE;
        $own_json = [languages::TRANSLATE => [json_fields::NAME => $own_name]];

        $test_name = 'the file with translations is imported';
        new import_file()->json_file(test_files::IMPORT_TRANSLATIONS, $t->usr1, $msg, false);
        $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
        $msg->reset();

        // including the word whose only setting is a translation, which the export must not drop
        $test_name = 'the export of the imported words has the translations of the file';
        $names = [word_names::TEST_ADD, word_names::TEST_ADD_TO, word_names::TEST_ONLY_TRANSLATED];
        $exp_trl = $this->exported_translations($names, $msg);
        $t->assert($test_name, $exp_trl, $file_trl, $t::TIMEOUT_LIMIT_DB_MULTI, $msg->text());
        $msg->reset();

        $test_name = 'another user exports the own translation';
        $own_trl = [word_names::TEST_ADD => $own_json];
        $wrd2 = $t_db->load_word($msg2, word_names::TEST_ADD);
        $wrd2->trl_lst = new translation_list();
        $wrd2->trl_lst->import_mapper($own_json, $wrd2->translation_fields(), $wrd2->name(), $msg2);
        $wrd2->save_translations($msg2);
        $exp_trl = $this->exported_translations([word_names::TEST_ADD], $msg2);
        $t->assert($test_name, $exp_trl, $own_trl, $t::TIMEOUT_LIMIT_DB_MULTI, $msg2->text());
        $msg2->reset();

        // negative: the own translation of the other user is not the standard of the owner
        $test_name = '... but the owner still exports the standard translation of the file';
        $std_trl = [word_names::TEST_ADD => $file_trl[word_names::TEST_ADD]];
        $exp_trl = $this->exported_translations([word_names::TEST_ADD], $msg);
        $t->assert($test_name, $exp_trl, $std_trl, $t::TIMEOUT_LIMIT_DB_MULTI, $msg->text());
        $msg->reset();

        // a triple, a source and a view export their translations with the same code as a word
        // (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $trp = $t_db->load_triple($msg, word_names::TEST_ADD, verbs::IS, word_names::TEST_ADD_TO);
        $src = $t_db->load_source(sources::SYSTEM_TEST_ADD);
        $msk = $t_db->load_view(views::TEST_ADD_NAME);
        $test_name = 'the export of the imported triple has the translation of its description of the file';
        $target = $file_json[json_fields::TRIPLES][0][json_fields::TRANSLATIONS];
        $t->assert($test_name, $this->object_translations($trp, $msg), $target, $t::TIMEOUT_LIMIT_DB, $msg->text());
        $test_name = '... and the export of the source the translation of the file';
        $target = $file_json[json_fields::SOURCES][0][json_fields::TRANSLATIONS];
        $t->assert($test_name, $this->object_translations($src, $msg), $target, $t::TIMEOUT_LIMIT_DB, $msg->text());
        $test_name = '... and the export of the view the translation of the file';
        $target = $file_json[json_fields::VIEWS][0][json_fields::TRANSLATIONS];
        $t->assert($test_name, $this->object_translations($msk, $msg), $target, $t::TIMEOUT_LIMIT_DB, $msg->text());
        // the import saves the sources and the components block-wise, which saves their translations once after
        // the objects (docs/llm/dev-log/2026-12-09_language_L4d.md, follow-up 2)
        $cmp = $t_db->load_component(components::TEST_ADD_NAME, $msg);
        $test_name = '... and the export of the component the translation of the file';
        $target = $file_json[json_fields::COMPONENTS][0][json_fields::TRANSLATIONS];
        $t->assert($test_name, $this->object_translations($cmp, $msg), $target, $t::TIMEOUT_LIMIT_DB, $msg->text());
        // negative: the phrase data of a page has no translations, also not of a triple
        $test_name = 'the export of the triple without translations has none';
        $exp = $trp->export_json($msg, [export_type::EXCL_TRANSLATIONS]);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $msg->reset();

        // cleanup through the logged delete, which removes the translations of every user with their change log;
        // the triple before its words
        $test_name = 'the test triple, source, component and view with translations are removed again';
        $trp->del($msg);
        $src->del($msg);
        $cmp->del($msg);
        $t_db->del_view(views::TEST_ADD_NAME, $t->usr1, $msg);
        $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
        $msg->reset();
        $test_name = 'the test words with translations are removed again';
        $t_db->load_word($msg, word_names::TEST_ONLY_TRANSLATED)->del($msg);
        $t_db->load_word($msg, word_names::TEST_ADD_TO)->del($msg);
        $t_db->load_word($msg, word_names::TEST_ADD)->del($msg);
        $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
        $msg->reset();
    }

    /**
     * @param array $names the names of the words to export with the related phrases
     * @param user_message $msg with the user whose data is exported and to collect the problems of the export
     * @return array the "translations" of the given words in the export by the word name; a word without is left out
     */
    private function exported_translations(array $names, user_message $msg): array
    {
        $exp_txt = new export()->file_text($names, [], url_var::EXPORT_FORMAT_JSON, $msg);
        $exp_json = json_decode($exp_txt, true) ?? [];
        $wrd_lst_json = $exp_json[json_fields::WORDS] ?? [];
        $trl_by_name = array_column($wrd_lst_json, json_fields::TRANSLATIONS, json_fields::NAME);
        // without the related phrases of the export, which another test may have linked to the given words
        return array_intersect_key($trl_by_name, array_flip($names));
    }

    /**
     * @param sandbox $sbx the object as loaded from the database
     * @param user_message $msg with the user whose data is exported and to collect the problems of the export
     * @return array the "translations" of the export of the object with the translations of the database
     */
    private function object_translations(sandbox $sbx, user_message $msg): array
    {
        return $sbx->export_json($msg)[json_fields::TRANSLATIONS] ?? [];
    }

}
