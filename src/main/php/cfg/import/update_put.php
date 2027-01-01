<?php

/*

    model/import/update_put.php - save the changes of an update put message with the database ids
    ----------------------------

    $upd is the suggested var name

    the backend of api/updatePut e.g. for the save of the calculator editor; the message has the
    api header and in the body the format of an import file, but every object may carry its
    database id, which is used as the prime key if given
    (src/test/resources/api/calculator_editor/ has samples)

    the body of a message
    - words, triples and values: the objects that are added or changed, each with the fields that
      the client manages; an object, its phrases, its verb and its type are named by their id and
      by their name only if they have no id yet, e.g. a word that the same message adds
    - formulas: the formulas that are changed, each with its id and the expression in the user
      format e.g. the formula of a calculator row that the user has changed in the editor
    - sources: the sources that are changed, each with its id and the changed fields e.g. the url
    - delete: the class and id of the words, triples and values that the user removes; the del()
      of the object decides if the object is deleted or only excluded for the user
    a message whose header names another user than the requesting one is refused; the sections
    are saved in this order and the save stops at the first problem; then the cached
    pages and api answers are dropped, so that e.g. the editor reads the saved data
    a message from a page in another language than the default (e.g. q=de) saves the texts that
    the user has changed as the translation of the user in that language, and the standard row
    keeps its texts in the default language and gets the other fields; a phrase without id is
    found first by its name in that language

    The main sections of this object are
    - put:               save the changes of a message
    - internal:          the object save, the object delete, the cache drop and the id of a name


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

namespace Zukunft\ZukunftCom\main\php\cfg\import;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::API_OBJECT . 'api_message.php';
include_once paths::EXPORT . 'export_type.php';
include_once paths::EXPORT . 'phrase_data.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;

class update_put
{

    // the class of the objects of each body section in the order of the save,
    // so that e.g. a triple can use a word that is added by the same message
    // and a formula a phrase that is added by the same message; a source is only changed, like a formula
    const array SECTION_CLASSES = [
        json_fields::WORDS => word::class,
        json_fields::TRIPLES => triple::class,
        json_fields::FORMULAS => formula::class,
        json_fields::SOURCES => source::class,
        json_fields::VALUES => value::class,
    ];

    // the classes whose objects a message may delete; a formula is only changed, because the
    // editor that sends the message shows the formulas of a page but does not manage them
    const array DELETE_CLASSES = [
        word::class,
        triple::class,
        value::class,
    ];

    // the id field of a phrase of an object and the name field that is used if the id is missing
    const array PHRASE_NAME_FIELDS = [
        json_fields::FROM => json_fields::EX_FROM,
        json_fields::TO => json_fields::EX_TO,
    ];

    // what the save has done with an object of the message, confirmed by the reload of the saved row
    const string ADDED = 'added';
    const string CHANGED = 'changed';
    const string UNCHANGED = 'unchanged';
    const string REMOVED = 'removed';


    /*
     * put
     */

    /**
     * save the changes of an update put message and create the answer for the api
     *
     * @param array $json the update put message with the api header
     * @param user_message $msg with the requesting user, to report e.g. a phrase that does not exist
     * @return string the answer with the api header and the message body with the database id of each saved object
     */
    function api_json(array $json, user_message $msg): string
    {
        global $db_con;
        $lib = new library();
        $api_msg = new api_message();
        $body = $this->put($json, $msg);
        $vars = $api_msg->api_header_array(
            $api_msg->api_site_name($db_con),
            $lib->class_to_api_route(self::class),
            $msg->usr,
            $body
        );
        return json_encode($vars);
    }

    /**
     * save the changes of an update put message
     *
     * @param array $json the update put message with or without the api header
     * @param user_message $msg with the requesting user, to report e.g. a phrase that does not exist
     * @return array the body of the message with the database id of each saved object, what the save has done and the warnings of the put
     */
    function put(array $json, user_message $msg): array
    {
        $api_msg = new api_message();
        $body = $api_msg->validate($json);
        $put_msg = $msg->clone_reset(); // the problems of this put in the language of the request, merged into $msg below, so that only a problem of the put stops it
        $this->check_user($json, $put_msg);
        $skipped = 0;
        $changed_any = false;
        $result = [];
        foreach (self::SECTION_CLASSES as $section => $class) {
            $result[$section] = [];
            foreach ($body[$section] ?? [] as $obj_json) {
                if ($put_msg->is_ok()) {
                    $result[$section][] = $this->save_object($class, $obj_json, $put_msg);
                    $changed_any = true;
                } else {
                    $skipped++;
                }
            }
        }
        $result[json_fields::DELETE] = [];
        foreach ($body[json_fields::DELETE] ?? [] as $del_json) {
            if ($put_msg->is_ok()) {
                $result[json_fields::DELETE][] = $this->delete_object($del_json, $put_msg);
                $changed_any = true;
            } else {
                $skipped++;
            }
        }
        if ($skipped > 0) {
            $put_msg->add(msg_id::UPDATE_PUT_SKIPPED, [msg_id::VAR_COUNTER => (string)$skipped]);
        }
        // only drop cached answers if at least one save or delete actually ran
        if ($changed_any) {
            $this->drop_cached_answers();
        }
        // the api sends the messages only for a refused put, so the warnings of a done put are part
        // of the body, and only the ones of this put, not the messages of the request before it
        $warnings = $put_msg->all_message_text();
        if ($put_msg->is_ok() and $warnings != '') {
            $result[json_fields::WARNINGS] = $warnings;
        }
        $msg->merge($put_msg);
        return $result;
    }


    /*
     * internal
     */

    /**
     * refuse a message that names another user than the requesting user in its header, e.g. the
     * edits of a page that has been loaded before a login as another user; the session decides
     * who saves, so a message without a user in the header is saved for the requesting user
     *
     * @param array $json the update put message with or without the api header
     * @param user_message $msg with the requesting user, to report the other user
     * @return void
     */
    private function check_user(array $json, user_message $msg): void
    {
        $msg_usr_id = (int)($json[json_fields::USER_ID] ?? 0);
        if ($msg_usr_id != 0 and $msg_usr_id != $msg->usr->id()) {
            $msg->add(msg_id::UPDATE_PUT_OTHER_USER, [
                msg_id::VAR_ID => (string)$msg_usr_id,
                msg_id::VAR_USER_NAME => $msg->usr->name()
            ]);
        }
    }

    /**
     * add or update one object of the message
     *
     * @param string $class the class of the object e.g. triple::class
     * @param array $obj_json the object of the message with the database ids and the names
     * @param user_message $msg with the requesting user
     * @return array the object of the message with the database id of the saved object and what the save has done
     */
    private function save_object(string $class, array $obj_json, user_message $msg): array
    {
        $dbo = new $class($msg->usr);
        $api_json = $this->with_ids($obj_json, $msg);
        // the texts in the language of the request are the translation of the user, which the save writes after the standard row
        $trl_lst = new translation_list();
        if ($msg->is_ok()) {
            $api_json = $this->texts_in_language($dbo, $api_json[json_fields::ID] ?? 0, $api_json, $trl_lst, $msg);
        }
        // the standard row in the default language, also if the page is in another language
        $sav_msg = $this->in_default_language($msg); // the problems of the save, merged into $msg below
        if ($msg->is_ok()) {
            $dbo->api_mapper($api_json, $sav_msg);
            $this->expression_in_language($dbo, $msg);
        }
        // only for an id of the message, because e.g. a new value has the id of its phrase group
        $db_obj = null;
        if ($msg->is_ok() and $sav_msg->is_ok() and key_exists(json_fields::ID, $obj_json)) {
            $db_obj = $this->fill_from_db($dbo, $sav_msg);
        } elseif ($msg->is_ok() and $sav_msg->is_ok()) {
            // the row that the save changes instead of adding one, so that the answer never confirms it as added
            $db_obj = $this->existing($dbo, $sav_msg);
        }
        if ($msg->is_ok() and $sav_msg->is_ok()) {
            // set after the mapper and the fill, because they start from an object without translation
            if (!$trl_lst->is_empty()) {
                $dbo->trl_lst = $trl_lst;
            }
            // the answer compares with the object as the user has seen it in the language of the page
            $db_obj = $this->seen($db_obj, $msg);
            $dbo->save($sav_msg);
        }
        $msg->merge($sav_msg);
        $result = $obj_json;
        if ($msg->is_ok()) {
            $result = $this->confirmed($obj_json, $dbo, $db_obj, $msg);
        }
        $result[json_fields::ID] = $dbo->id();
        return $result;
    }

    /**
     * the texts of an object that the user has sent from a page in another language than the default: a text that
     * differs from the text that the user has seen in that language becomes the translation of the user, which
     * sandbox::save writes after the standard row (save_translations), and the api json gets the text of the
     * standard row instead, so that the save leaves the texts in the default language as they are; the other
     * fields are the same in every language and stay in the api json for the standard row
     * nothing for the default language, an object without id and an object without texts in a language
     * public, because the api put of a single object (controller::put_json) splits the texts the same way
     *
     * @param object $dbo the object of the class that the api json is for e.g. a word
     * @param int|string $id the database id of the object or zero for a new object
     * @param array $api_json the fields that the user has sent with the texts in the language of the request
     * @param translation_list $trl_lst gets the changed texts as the translation of the user in the language
     * @param user_message $msg with the user and the language of the request
     * @return array the api json with the texts of the standard row in the default language
     */
    function texts_in_language(
        object           $dbo,
        int|string       $id,
        array            $api_json,
        translation_list $trl_lst,
        user_message     $msg
    ): array
    {
        $result = $api_json;
        $in_language = ($msg->lan_id != languages::DEFAULT_ID and $id != 0);
        if ($in_language and $dbo instanceof sandbox and $dbo->is_translatable()) {
            $std_msg = $this->in_default_language($msg); // the reads of the standard row, merged into $msg below
            $class = $dbo::class;
            $std = new $class($msg->usr);
            $std_found = $std->load_by_id($id, $std_msg) != 0;
            $seen = new $class($msg->usr);
            $seen_found = $seen->load_by_id($id, $msg) != 0;
            if ($std_found and $seen_found and $std->is_readable_by($msg->usr) and $seen->is_readable_by($msg->usr)) {
                // without the translations, because the standard row has only the texts in the default language
                $std_json = $std->export_json($std_msg, [export_type::EXCL_TRANSLATIONS], false);
                $seen_json = $seen->api_json_array([api_types::WITH_EXCLUDED], $msg);
                $changed = [];
                foreach ($dbo->translation_fields() as $fld) {
                    if (array_key_exists($fld, $api_json)) {
                        $txt = $api_json[$fld];
                        if (is_string($txt) and $txt !== ($seen_json[$fld] ?? '')) {
                            $changed[$fld] = $txt;
                        }
                        // a text that the standard row does not have stays unset, so that the save does not add it
                        if (array_key_exists($fld, $std_json)) {
                            $result[$fld] = $std_json[$fld];
                        } else {
                            unset($result[$fld]);
                        }
                    }
                }
                // a missing object is reported by the save
                if ($changed != [] and $seen->id() != 0) {
                    $trl_lst->add($this->changed_translation($seen, $changed, $msg->lan_id, $std_msg));
                }
            }
            $msg->merge($std_msg);
        }
        return $result;
    }

    /**
     * @param sandbox $seen the object as the user has seen it
     * @param array $changed the changed texts by the json field, where an empty text removes the text of the language
     * @param int $lan_id the language of the request
     * @param user_message $msg to report a text that cannot be used
     * @return translation the texts that the user has seen in the language with the changes
     */
    private function changed_translation(sandbox $seen, array $changed, int $lan_id, user_message $msg): translation
    {
        global $sys;
        $texts = array_filter($changed, fn(string $txt) => $txt != '');
        $result = $seen->seen_translation($lan_id, $msg);
        $code_id = $sys->typ_lst->lan->code_id($lan_id) ?? '';
        $result->import_mapper($texts, $seen->translation_fields(), $seen->name() ?? '', $code_id, $msg);
        // a cleared text shows the text in the default language again
        foreach (array_keys(array_diff_key($changed, $texts)) as $fld) {
            $result->clear_text($fld);
        }
        return $result;
    }

    /**
     * convert the expression of a formula before the save, because the names of the terms are typed in the
     * language of the request, but the save runs in the default language
     * nothing for the default language and for an object that is no formula
     * public, because every save of a page in another language needs it (controller::put_json, MapObject)
     *
     * @param object $dbo the object filled with the api json e.g. a formula
     * @param user_message $msg with the user and the language of the request
     */
    function expression_in_language(object $dbo, user_message $msg): void
    {
        if ($msg->lan_id != languages::DEFAULT_ID and $dbo instanceof formula) {
            $exp_msg = $msg->clone_reset(); // not reported, because the save repeats and reports a failed conversion
            $dbo->get_ref_text($exp_msg);
        }
    }

    /**
     * @param user_message $msg with the user and the language of the request
     * @return user_message an empty message of the same user in the default language e.g. for the save of the
     *                      standard row, whose texts are in the default language also if the page is not
     */
    function in_default_language(user_message $msg): user_message
    {
        $result = $msg->clone_reset();
        $result->lan_id = languages::DEFAULT_ID;
        return $result;
    }

    /**
     * the database row before the save as the user has seen it, which differs from the standard row only in the
     * texts of a page in another language than the default
     *
     * @param word|triple|formula|source|value|null $db_obj the database row before the save in the default language
     * @param user_message $msg with the user and the language of the request
     * @return word|triple|formula|source|value|null the row in the language of the request or null for an added object
     */
    private function seen(word|triple|formula|source|value|null $db_obj, user_message $msg): word|triple|formula|source|value|null
    {
        $result = $db_obj;
        $in_language = ($db_obj !== null and $msg->lan_id != languages::DEFAULT_ID);
        if ($in_language and $db_obj instanceof sandbox and $db_obj->is_translatable()) {
            $class = $db_obj::class;
            $result = new $class($msg->usr);
            $result->load_by_id($db_obj->id(), $msg);
        }
        return $result;
    }

    /**
     * reload the saved row and compare it with the row before the save, so that the answer
     * confirms only what is in the database and a change that has not been written is reported
     *
     * @param array $obj_json the object of the message
     * @param word|triple|formula|source|value $dbo the saved object
     * @param word|triple|formula|source|value|null $db_obj the database row before the save or null for an added object
     * @param user_message $msg with the requesting user, to warn about an object that the save has not changed
     * @return array the object of the message with the action, the changed fields and if the user has an own version after the save
     */
    private function confirmed(
        array                                 $obj_json,
        word|triple|formula|source|value      $dbo,
        word|triple|formula|source|value|null $db_obj,
        user_message                          $msg
    ): array
    {
        $lib = new library();
        $class = $dbo::class;
        $saved = new $class($msg->usr);
        $saved->load_by_id($dbo->id(), $msg);
        // before the api json, because of the private value of another user only the own number is shown
        $readable = $this->is_shown($saved, $msg);
        // with the excluded objects, because the api json of an excluded object is empty
        $typ_lst = [api_types::WITH_EXCLUDED];
        $after = $saved->api_json_array($typ_lst, $msg);
        // a row that existing has hidden is not shown after the save either, because the save has filled the
        // fields that the message does not set e.g. the description from the private row of another user
        if ($db_obj === null and !$readable) {
            $after = [];
        }
        $before = $db_obj?->api_json_array($typ_lst, $msg) ?? [];
        $changes = [];
        foreach (array_keys($obj_json) as $fld) {
            $old = $before[$fld] ?? null;
            $new = $after[$fld] ?? null;
            if ($fld != json_fields::ID and $old !== $new) {
                $changes[] = [
                    json_fields::FIELD => $fld,
                    json_fields::OLD_VALUE => $old,
                    json_fields::NEW_VALUE => $new
                ];
            }
        }
        if ($db_obj === null) {
            $action = self::ADDED;
        } elseif ($changes == []) {
            $action = self::UNCHANGED;
            // an object without id e.g. a column word is sent only to make sure that it exists, so finding it is no warning
            if (array_key_exists(json_fields::ID, $obj_json)) {
                $msg->add_finding_with_vars(msg_id::UPDATE_PUT_UNCHANGED, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($class),
                    msg_id::VAR_ID => (string)$dbo->id()
                ]);
            }
        } else {
            $action = self::CHANGED;
        }
        $result = $obj_json;
        $result[json_fields::ACTION] = $action;
        $result[json_fields::CHANGES] = $changes;
        $result[json_fields::USER_OVERWRITE] = $saved->has_usr_cfg();
        return $result;
    }

    /**
     * @param sandbox|sandbox_multi $obj the object as loaded from the database, which is reduced to the own
     *                                   number of the user if it is the private value of another user
     * @param user_message $msg with the requesting user, to report a problem of the database read
     * @return bool true if the object can be shown to the requesting user
     */
    private function is_shown(sandbox|sandbox_multi $obj, user_message $msg): bool
    {
        return ($obj instanceof sandbox_multi)
            ? $obj->reduce_to_readable($msg->usr, $msg)
            : $obj->is_readable_by($msg->usr);
    }

    /**
     * the row that the save of an object without id in the message changes, because the save finds
     * an existing row by the name or the linked phrases (get_similar) or a value by its phrase group
     *
     * @param word|triple|formula|source|value $dbo the object of the message without database id
     * @param user_message $msg with the requesting user, to report a problem of the database read
     * @return word|triple|formula|source|value|null the existing row or null if the save adds the object
     */
    private function existing(word|triple|formula|source|value $dbo, user_message $msg): word|triple|formula|source|value|null
    {
        $result = null;
        if ($dbo instanceof value) {
            $db_val = new value($msg->usr);
            // the id of a value is the id of its phrase group, which the load keeps also if no row is found
            if ($dbo->id() != 0 and $dbo->id() != '' and $db_val->load_by_id($dbo->id(), $msg) != 0 and $this->is_shown($db_val, $msg)) {
                $result = $db_val;
            }
        } else {
            $sim_msg = new user_message($msg->usr); // not reported, because a duplicate message only decides here if the row exists and the save reports it with its own check
            $sim = $dbo->get_similar($sim_msg);
            // e.g. a formula with the name of the word is not the row that the save of the word changes
            if ($sim instanceof $dbo and $sim->is_readable_by($msg->usr)) {
                $result = $sim;
            }
        }
        return $result;
    }

    /**
     * take over the fields that the message does not name from the database row of the object,
     * so that e.g. the type of a triple stays if the message changes only its description
     *
     * @param word|triple|formula|source|value $dbo the object of the message with its database id
     * @param user_message $msg with the requesting user, to report an id that does not exist
     * @return word|triple|formula|source|value|null the database row before the save or null if the id does not exist
     */
    private function fill_from_db(word|triple|formula|source|value $dbo, user_message $msg): word|triple|formula|source|value|null
    {
        $result = null;
        $lib = new library();
        $class = $dbo::class;
        $db_obj = new $class($msg->usr);
        // the returned id, because a value keeps its id, which is the id of its group, also if no row is found
        $found = ($db_obj->load_by_id($dbo->id(), $msg) != 0 and $this->is_shown($db_obj, $msg));
        // only if the load has not reported another reason
        if (!$found and $msg->is_ok()) {
            $msg->add(msg_id::OBJECT_NOT_FOUND, [
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($class),
                msg_id::VAR_ID => (string)$dbo->id()
            ]);
        } elseif ($found) {
            $msg->merge($dbo->fill($db_obj, $msg->usr));
            $result = $db_obj;
        }
        return $result;
    }

    /**
     * delete an object of the message or exclude it for the user, which the del() of the object decides
     *
     * @param array $del_json the class name and the database id e.g. "class": "triple", "id": 1
     * @param user_message $msg with the requesting user
     * @return array the delete entry of the message with the action, which the reload confirms
     */
    private function delete_object(array $del_json, user_message $msg): array
    {
        $result = $del_json;
        $lib = new library();
        $cls_name = $del_json[json_fields::OBJECT_CLASS] ?? '';
        $id = $this->db_id($del_json[json_fields::ID] ?? 0);
        $dbo = null;
        // the class is kept for the reload, because the object may stay null
        $dbo_class = '';
        foreach (self::DELETE_CLASSES as $class) {
            if ($lib->class_to_name($class) == $cls_name) {
                $dbo_class = $class;
                $dbo = new $class($msg->usr);
            }
        }
        $found = false;
        if ($dbo != null and $id != 0) {
            // the returned id, see fill_from_db
            $found = ($dbo->load_by_id($id, $msg) != 0 and $this->is_shown($dbo, $msg));
        }
        // only if the load has not reported another reason
        if (!$found and $msg->is_ok()) {
            $msg->add(msg_id::OBJECT_NOT_FOUND, [
                msg_id::VAR_CLASS_NAME => $cls_name,
                msg_id::VAR_ID => (string)$id
            ]);
        } elseif ($found) {
            $dbo->del($msg);
        }
        if ($found and $msg->is_ok()) {
            // an excluded row is removed for the user even if the load still finds it
            $chk = new $dbo_class($msg->usr);
            $removed = ($chk->load_by_id($id, $msg) == 0 or $chk->is_excluded() === true);
            $result[json_fields::ACTION] = $removed ? self::REMOVED : self::UNCHANGED;
            if (!$removed) {
                $msg->add_finding_with_vars(msg_id::UPDATE_PUT_UNCHANGED, [
                    msg_id::VAR_CLASS_NAME => $cls_name,
                    msg_id::VAR_ID => (string)$id
                ]);
            }
        }
        return $result;
    }

    /**
     * remove the cached html pages and api answers of all users, because a change of the standard
     * data is shown to every user; done as the system user and a failure is only logged, because a
     * page that is cleared too late is a stale page, not a lost change
     *
     * @return void
     */
    private function drop_cached_answers(): void
    {
        $cac_page = new db_cache_page();
        $del_msg = new user_message(user::system()); // not reported, see above
        $cac_page->del_data_answers($del_msg);
        if (!$del_msg->is_ok()) {
            log_warning('removing the cached pages after an update put failed because ' . $del_msg->get_message());
        }
    }

    /**
     * the object of the message with the database id of each phrase, verb and type that is given by name only
     *
     * @param array $obj_json the object of the message
     * @param user_message $msg with the requesting user, to report a name that does not exist
     * @return array the object in the api format, where the phrases of a triple include their names
     */
    private function with_ids(array $obj_json, user_message $msg): array
    {
        global $sys;
        $result = $obj_json;
        if (key_exists(json_fields::ID, $obj_json)) {
            $result[json_fields::ID] = $this->db_id($obj_json[json_fields::ID]);
        }
        foreach (self::PHRASE_NAME_FIELDS as $id_fld => $name_fld) {
            if (key_exists($id_fld, $obj_json) or key_exists($name_fld, $obj_json)) {
                $phr = $this->phrase($obj_json[$id_fld] ?? 0, $obj_json[$name_fld] ?? '', $msg);
                // with the name, because a triple without a given name generates it from the phrase names
                $result[$id_fld] = [json_fields::ID => $phr->id(), json_fields::NAME => $phr->name()];
            }
        }
        if (!key_exists(json_fields::VERB, $obj_json) and key_exists(json_fields::EX_VERB, $obj_json)) {
            $vrb = $sys->typ_lst->vrb->get_by_name($obj_json[json_fields::EX_VERB]);
            if ($vrb == null) {
                $msg->add(msg_id::TRIPLE_VERB_NOT_FOUND, [msg_id::VAR_NAME => $obj_json[json_fields::EX_VERB]]);
            } else {
                $result[json_fields::VERB] = $vrb->id();
            }
        }
        if (!key_exists(json_fields::TYPE, $obj_json) and key_exists(json_fields::TYPE_NAME, $obj_json)) {
            $typ_id = $sys->typ_lst->phr_typ->id($obj_json[json_fields::TYPE_NAME], false);
            if ($typ_id <= 0) {
                $msg->add(msg_id::PHRASE_TYPE_NOT_FOUND, [msg_id::VAR_NAME => $obj_json[json_fields::TYPE_NAME]]);
            } else {
                $result[json_fields::TYPE] = $typ_id;
            }
        }
        // the phrases of a value by their id and the phrases without id yet by their name, only if the
        // value is not given by its id, which is the id of its phrase group
        if (!key_exists(json_fields::ID, $obj_json) and key_exists(json_fields::WORDS, $obj_json)) {
            $result[json_fields::PHRASES] = $obj_json[json_fields::PHRASES] ?? [];
            foreach ($obj_json[json_fields::WORDS] as $phr_name) {
                $phr = $this->phrase(0, $phr_name, $msg);
                $result[json_fields::PHRASES][] = [json_fields::ID => $phr->id()];
            }
        }
        return $result;
    }

    /**
     * @param int|string $id the database id of the message e.g. "81495585085949938" for the group id
     *                       of a value, which the editor sends as text, because it is beyond the safe
     *                       integer of javascript, or the text id of a value with more than four phrases
     * @return int|string the id as a number if it is a number, else the text id
     * public only so that the conversion can be checked by a unit test (see import_tests)
     */
    function db_id(int|string $id): int|string
    {
        $result = $id;
        if (is_string($id) and ctype_digit($id)) {
            $result = (int)$id;
        }
        return $result;
    }

    /**
     * @param int $id the phrase id, which is used if given e.g. -2757 for a triple
     * @param string $name the phrase name, which is used if the id is missing
     * @param user_message $msg with the requesting user, to report a phrase that does not exist
     * @return phrase the loaded phrase or an empty phrase if it does not exist
     */
    private function phrase(int $id, string $name, user_message $msg): phrase
    {
        $lib = new library();
        $phr = new phrase($msg->usr);
        if ($id != 0) {
            $phr->load_by_id($id, $msg);
            if ($phr->id() != 0 and !$phr->is_readable_by($msg->usr)) {
                $phr = new phrase($msg->usr);
            }
            if ($phr->id() == 0) {
                $msg->add(msg_id::OBJECT_NOT_FOUND, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name(phrase::class),
                    msg_id::VAR_ID => (string)$id
                ]);
            }
        } else {
            // first by the name that the page in the language of the request has shown
            $phr_id = $this->phrase_id_in_language($name, $msg);
            if ($phr_id != 0) {
                $phr->load_by_id($phr_id, $msg);
            } else {
                $phr->load_by_name($name, $msg);
            }
            if ($phr->id() != 0 and !$phr->is_readable_by($msg->usr)) {
                $phr = new phrase($msg->usr);
            }
            if ($phr->id() == 0) {
                $msg->add(msg_id::PHRASE_NAME_NOT_FOUND, [msg_id::VAR_NAME => $name]);
            }
        }
        return $phr;
    }

    /**
     * the phrase id of a name in the language of a page in another language than the default, because e.g. the
     * calculator editor on a page in German names a phrase without id by its German name; the phrase is then read
     * by its id, which reads the default language, so that e.g. the generated name of a triple that the message
     * adds is built from the names in the default language
     *
     * @param string $name the name of the phrase as the page has shown it
     * @param user_message $msg with the user and the language of the request
     * @return int the phrase id of the word or triple with the name in the language or zero if none has it
     */
    private function phrase_id_in_language(string $name, user_message $msg): int
    {
        $result = 0;
        if ($msg->lan_id != languages::DEFAULT_ID and $name != '') {
            $phr = new phrase($msg->usr);
            $result = $phr->load_by_name_in_language($name, $msg);
        }
        return $result;
    }

}
