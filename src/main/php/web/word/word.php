<?php

/*

    web/word/word.php - create HTML code to display a words based on the api json message
    -----------------

    $wrd is the suggested var name

    The main sections of this object are
    - object vars:       the variables of this word object
    - set and get:       to capsule the vars from unexpected changes
    - api:               set the object vars based on the api json message and create a json for the backend
    - cast:              create related frontend objects e.g. the phrase of a triple
    - load:              get an api json from the backend and
    - related:           load related objects from the backend
    - base:              html code for the single object vars
    - buttons:           html code for the buttons e.g. to add, edit, del, link or unlink
    - select:            html code to select parameter like the type
    - table:             html code for object vars within a table
    - actions:           send change messages to the backend
    - log:               show the hist changes related to this object
    - type:              link to code actions
    - views:             system view to add, change or delete the word (to be deprecated)


    This file is part of the frontend of zukunft.com - calc with words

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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\web\word;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::HTML . 'button.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'html_selector.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::REF . 'ref_list.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::LOG . 'change_log_named.php';
include_once html_paths::LOG . 'change_log_list.php';
//include_once html_paths::LOG . 'user_log_display.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
//include_once html_paths::PHRASE . 'term.php';
include_once html_paths::SANDBOX . 'sandbox_code_id.php';
include_once html_paths::SANDBOX . 'sandbox_typed.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::VERB . 'verb_list.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::VIEW . 'view_list.php';
include_once html_paths::DB . 'sql_db.php';
include_once html_paths::MODEL_WORD . 'word_db.php';
// phrase.php is loaded elsewhere (kept as a commented placeholder like cfg word_db) to avoid
// pulling the whole phrase class graph into the frontend just for the phrase_type_id field name
//include_once html_paths::MODEL_PHRASE . 'phrase.php';
include_once html_paths::MODEL_SANDBOX . 'sandbox.php';
include_once html_paths::API_OBJECT . 'api_message.php';
include_once html_paths::SHARED_CONST . 'def.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_CONST_FIELDS . 'fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'phrase_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'word_fields.php';
include_once html_paths::SHARED_ENUM . 'foaf_direction.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'phrase_types.php';
include_once html_paths::SHARED_TYPES . 'ref_types.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\button;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\main\php\web\log\user_log_display;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\phrase\term;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_code_id;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\html\html_selector;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\verb\verb_list;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\phrase_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\library;

class word extends sandbox_code_id
{

    /*
     * const
     */

    // crud views
    const string VIEW_ADD = views::WORD_ADD_DETAIL;
    const string VIEW_EDIT = views::WORD_EDIT;
    const string VIEW_DEL = views::WORD_DEL;

    // crud message id
    const msg_id MSG_ADD = msg_id::WORD_ADD;
    const msg_id MSG_EDIT = msg_id::WORD_EDIT;
    const msg_id MSG_DEL = msg_id::WORD_DEL;


    /*
     * object vars
     */

    // the language specific forms
    public ?string $plural = null;

    // the main parent phrase
    public ?phrase $parent = null;

    // the system calculated impact of this word used to sort the words by relevance
    // (highest impact first); same field name as triple, formula and verb so a term can
    // read the impact of its wrapped object without knowing the concrete class
    public float $impact = 0.0;

    // TODO Prio 2
    // cache values that should later be moved to the general data_object cache

    // the phrases connected to this word by a triple
    public ?phrase_list $phr_lst = null;

    // the values related to this word, e.g. for "Zurich" the inhabitant numbers;
    // filled from the INCL_RELATED api message and shown by the related values component
    public ?value_list $val_lst = null;
    public ?formula_list $frm_lst = null;
    // the formulas of the ancestor phrases grouped per ancestor (from the INCL_RELATED api message),
    // each entry ['phrase' => phrase, 'formulas' => formula_list] to render 'assigned to <ancestor>'
    public ?array $parent_formulas = null;
    public ?ref_list $ref_lst = null;
    // the 'is a' concepts that conceptnet suggests for a new word e.g. "city" for Hamburg (see suggestion_url)
    public array $suggested_parents = [];
    // the translated steps of the suggestions e.g. "get data from wikipedia 'https://en.wikipedia.org/wiki/Hamburg'"
    public array $suggest_steps = [];


    /*
     * construct and map
     */

    /**
     * set the vars of this word frontend object bases on the url array
     * public because it is reused e.g. by the phrase group display object
     * @param array $url_array an array based on $_GET from a form submit
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the cache as a parameter to be able to simulate test conditions
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function url_mapper(array $url_array, user_message $msg, data_object|null $dto = null): user_message
    {
        $map_msg = $msg->clone_reset(); // the problems of the parent mapping, merged into $msg right away
        parent::url_mapper($url_array, $map_msg, $dto);
        $msg->merge($map_msg);
        // the own fields depend on the parent mapping e.g. of the id, not on an unrelated earlier error
        if ($map_msg->is_ok()) {
            if (array_key_exists(url_var::PLURAL, $url_array) and !is_array($url_array[url_var::PLURAL])) {
                $this->plural = $url_array[url_var::PLURAL];
            } else {
                $this->plural = null;
            }
            if (array_key_exists(url_var::IMPACT, $url_array)) {
                if (is_numeric($url_array[url_var::IMPACT])) {
                    $this->impact = (float)$url_array[url_var::IMPACT];
                }
            }
            if (array_key_exists(url_var::VIEW, $url_array)) {
                if (is_numeric($url_array[url_var::VIEW])) {
                    $this->view_id = (int)$url_array[url_var::VIEW];
                }
            }
            // the phrase type field is posted as url_var::PHRASE_TYPE ('py'), not the generic
            // url_var::TYPE the parent reads, so capture it here to persist a phrase type change
            if (array_key_exists(url_var::PHRASE_TYPE, $url_array)) {
                if (is_numeric($url_array[url_var::PHRASE_TYPE])) {
                    $this->set_type_id((int)$url_array[url_var::PHRASE_TYPE]);
                }
            }
        }
        return $msg;
    }

    /**
     * besides the base checks a word that is still used by a value, formula or triple may not be
     * deleted; if the user confirms the deletion of an in-use word a warning is shown the usual way
     * and the deletion is not confirmed (mirrors the backend used_by_someone_else guard)
     *
     * @param user_message $msg with the requesting user and to enrich with a warning if in use
     * @param string $action the crud action of the change; the in-use check only applies to a delete
     * @param array $url_array the pending change url (unused here, kept for the common signature)
     * @return bool true if the entered data can be confirmed
     */
    function input_valid(user_message $msg, string $action = '', array $url_array = []): bool
    {
        $result = parent::input_valid($msg, $action, $url_array);
        if ($action == url_var::CRUD_DELETE) {
            if ($this->is_in_use()) {
                $msg->add_finding_with_vars(msg_id::DELETE_IN_USE, [
                    msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class),
                    msg_id::VAR_NAME => $this->name()
                ]);
                $result = false;
            }
        }
        return $result;
    }

    /**
     * TODO Prio 1 use also the field usage for detection
     * true if this word is still used by another object (a value, formula or a triple that links it),
     * so it must not be deleted; the usage is read from the INCL_RELATED api message which fills the
     * related value, formula and phrase lists. loads onto this object, which is only the throw-away
     * dbo built for the delete confirmation, so overwriting its fields here is harmless
     *
     * @return bool true if the word is still referenced by another object
     */
    function is_in_use(): bool
    {
        $result = false;
        // TODO Prio 2 make sure that the backend always updates the usage
        if ($this->usage > 0) {
            $result = true;
        } elseif ($this->id() != 0) {
            // $this->load_by_id_with_related($this->id());
            if (($this->phr_lst != null and !$this->phr_lst->is_empty())
                or ($this->val_lst != null and !$this->val_lst->is_empty())
                or ($this->frm_lst != null and !$this->frm_lst->is_empty())) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return array parent url array extended with the plural and view of this word, without empty strings
     */
    function to_url_array(user_message $msg): array
    {
        $url_arr = parent::to_url_array($msg);
        $url_arr[url_var::PLURAL] = $this->plural;
        $url_arr[url_var::VIEW] = $this->view_id;
        if ($this->impact > 0) {
            $url_arr[url_var::IMPACT] = $this->impact;
        }
        return array_filter($url_arr, fn($val) => !is_null($val) && $val !== '');
    }

    /**
     * @return array the ordered db field names of a word used for the change preview order
     */
    function sandbox_fld_order(): array
    {
        return word_fields::ALL_NAMES;
    }

    /**
     * @return array all sandbox word db field names mapped to their url var key so that the change
     *              preview can show any changed field; the keys match word_fields::ALL_NAMES
     */
    function db_fld_to_url(): array
    {
        return [
            word_fields::FLD_NAME => url_var::NAME,
            word_fields::FLD_PLURAL => url_var::PLURAL,
            fields::FLD_DESCRIPTION => url_var::DESCRIPTION,
            phrase_fields::FLD_TYPE => url_var::PHRASE_TYPE,
            fields::FLD_VIEW => url_var::VIEW,
            fields::FLD_USAGE => url_var::USAGE,
            fields::FLD_IMPACT => url_var::IMPACT,
            fields::FLD_EXCLUDED => url_var::EXCLUDED,
            fields::FLD_SHARE => url_var::SHARE,
            fields::FLD_PROTECT => url_var::PROTECTION,
        ];
    }

    /**
     * set the vars of this object bases on the api json array
     * public because it is reused e.g. by the phrase group display object
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        // get body from message
        $api_msg = new api_message();
        $json_array = $api_msg->validate($json_array);

        parent::api_mapper($json_array, $msg);
        if (array_key_exists(json_fields::PLURAL, $json_array)) {
            $this->plural = $json_array[json_fields::PLURAL];
        } else {
            $this->plural = null;
        }
        if (array_key_exists(json_fields::IMPACT, $json_array)) {
            if ($json_array[json_fields::IMPACT] != null) {
                $this->impact = $json_array[json_fields::IMPACT];
            } else {
                $this->impact = 0.0;
            }
        } else {
            $this->impact = 0.0;
        }
        if (array_key_exists(json_fields::PARENT, $json_array) and is_array($json_array[json_fields::PARENT])) {
            $phr = new phrase();
            $phr->api_mapper($json_array[json_fields::PARENT], $msg);
            $this->parent = $phr;
        } else {
            $this->parent = null;
        }
        if (array_key_exists(json_fields::VIEW, $json_array)) {
            $this->view_id = $json_array[json_fields::VIEW];
        }
        if (array_key_exists(json_fields::PHRASES_RELATED, $json_array)) {
            $value = $json_array[json_fields::PHRASES_RELATED];
            if (is_array($value)) {
                $lst = new phrase_list();
                $lst->api_mapper($value);
                $this->phr_lst = $lst;
            } else {
                $this->phr_lst = null;
            }
        } else {
            $this->phr_lst = null;
        }
        if (array_key_exists(json_fields::VALUES, $json_array)) {
            $value = $json_array[json_fields::VALUES];
            if (is_array($value)) {
                $lst = new value_list();
                $lst->api_mapper($value);
                $this->val_lst = $lst;
            } else {
                $this->val_lst = null;
            }
        } else {
            $this->val_lst = null;
        }
        if (array_key_exists(json_fields::FORMULAS, $json_array)) {
            $formula = $json_array[json_fields::FORMULAS];
            if (is_array($formula)) {
                $lst = new formula_list();
                $lst->api_mapper($formula);
                $this->frm_lst = $lst;
            } else {
                $this->frm_lst = null;
            }
        } else {
            $this->frm_lst = null;
        }
        if (array_key_exists(json_fields::PARENT_FORMULAS, $json_array)
            and is_array($json_array[json_fields::PARENT_FORMULAS])) {
            $groups = [];
            foreach ($json_array[json_fields::PARENT_FORMULAS] as $grp) {
                $phr = new phrase();
                $phr->api_mapper($grp[json_fields::PHRASE] ?? [], $msg);
                $frm = new formula_list();
                $frm->api_mapper($grp[json_fields::FORMULAS] ?? []);
                $groups[] = ['phrase' => $phr, 'formulas' => $frm];
            }
            $this->parent_formulas = $groups;
        } else {
            $this->parent_formulas = null;
        }
        if (array_key_exists(json_fields::REFERENCES, $json_array)) {
            $reference = $json_array[json_fields::REFERENCES];
            if (is_array($reference)) {
                $lst = new ref_list();
                $lst->api_mapper($reference);
                $this->ref_lst = $lst;
            } else {
                $this->ref_lst = null;
            }
        } else {
            $this->ref_lst = null;
        }
        $this->suggested_parents = $json_array[json_fields::SUGGESTED_PARENTS] ?? [];
        $this->suggest_steps = $json_array[json_fields::SUGGEST_STEPS] ?? [];
        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * create an api json array for the backend based on this frontend object
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = parent::api_array($typ_lst, $msg);

        // usage and impact are not included here because this system value is never updated by the frontend
        $vars[json_fields::PLURAL] = $this->plural;
        if ($this->has_parent()) {
            $vars[json_fields::PARENT] = $this->parent->api_array($typ_lst, $msg);
        }
        // usage and impact are included here because to allow
        // at least admin users to overwrite the impact and usage via GUI
        $vars[json_fields::IMPACT] = $this->impact;
        $vars[json_fields::VIEW] = $this->view_id;
        if ($this->phr_lst != null and !$this->phr_lst->is_empty()) {
            $vars[json_fields::PHRASES_RELATED] = $this->phr_lst->api_array($typ_lst, $msg);
        }
        return $this->api_array_set($vars);
    }


    /*
     * load
     */

    /**
     * the add view of a new word filled with the suggestions of wikipedia, conceptnet and wikidata, so that
     * the user can adjust and confirm them (the add word button of a search, see system_page::add_word_button);
     * each source is asked in its own request, so that the loading text shows each step while the user waits;
     * wikidata is asked for the groups only if conceptnet knows none
     *
     * @param array $url_array the url of the add view with the name of the new word
     * @param user_message $msg with the requesting user and to tell the user which suggestion is missing
     * @return array the url of the add view with the description, the reference rows and the triple rows
     */
    function suggestion_url(array $url_array, user_message $msg): array
    {
        $name = (string)($url_array[url_var::NAME] ?? '');
        // the wikipedia page has an underscore for each space of the name e.g. "New_York"
        $page_url = ref_types::WIKIPEDIA_PAGE_URL . str_replace(' ', '_', $name);
        $wiki_step = $this->step_text(msg_id::SUGGEST_READ_WIKIPEDIA, $page_url);
        $wiki = $this->suggestion_of(url_var::REFRESH_SUGGEST_WIKIPEDIA, $name, $wiki_step, $msg);
        $this->description = $wiki->description;
        $this->ref_lst = $wiki->ref_lst;
        $cpn_step = $this->step_text(msg_id::SUGGEST_READ_CONCEPTNET, $name);
        $cpn = $this->suggestion_of(url_var::REFRESH_SUGGEST_CONCEPTNET, $name, $cpn_step, $msg);
        $this->add_suggested_refs($cpn);
        $this->suggested_parents = $cpn->suggested_parents;
        $this->suggest_steps = array_merge($wiki->suggest_steps, $cpn->suggest_steps);
        $wd_id = $this->suggested_wikidata_id();
        if ($this->suggested_parents == [] and $wd_id != '') {
            $wd_step = $this->step_text(msg_id::SUGGEST_READ_WIKIDATA, ref_types::WIKIDATA_ITEM_URL . $wd_id);
            $wd_data = [url_var::EXTERNAL_KEY => $wd_id];
            $wd = $this->suggestion_of(url_var::REFRESH_SUGGEST_WIKIDATA, $name, $wd_step, $msg, $wd_data);
            $this->suggested_parents = $wd->suggested_parents;
            $this->suggest_steps = array_merge($this->suggest_steps, $wd->suggest_steps);
        }
        return $this->url_with_suggestions($url_array, $msg);
    }

    /**
     * ask the backend for the suggestions of one source and show the steps below the loading text
     *
     * @param string $source the source of the suggestions e.g. url_var::REFRESH_SUGGEST_WIKIPEDIA
     * @param string $name the name of the new word e.g. "Hamburg"
     * @param string $read_step the step shown while the backend reads the source
     * @param user_message $msg with the requesting user
     * @param array $data more parameters of the request e.g. the wikidata id for the groups of wikidata
     * @return word the word with the suggestions and the result steps of this source
     */
    private function suggestion_of(string $source, string $name, string $read_step, user_message $msg, array $data = []): word
    {
        rest_call::send_loading_text($read_step);
        $api = new rest_call();
        $data[url_var::REFRESH] = $source;
        $wrd = new word();
        $wrd->api_mapper($api->api_call_name($this->api_class(), $name, $msg, $data), $msg);
        foreach ($wrd->suggest_steps as $step) {
            rest_call::send_loading_text($step);
        }
        return $wrd;
    }

    /**
     * @param msg_id $msg_id the text of the step e.g. msg_id::SUGGEST_READ_WIKIPEDIA
     * @param string $name the url or the name of the step e.g. "https://en.wikipedia.org/wiki/Hamburg"
     * @return string the translated step
     */
    private function step_text(msg_id $msg_id, string $name): string
    {
        global $mtr;
        return new library()->msg_var_text([[$msg_id, [msg_id::VAR_NAME => $name]]], $mtr);
    }

    /**
     * @param word $wrd the suggestions of a later source e.g. the conceptnet reference
     * @return void
     */
    private function add_suggested_refs(word $wrd): void
    {
        foreach ($wrd->ref_lst?->lst() ?? [] as $ref) {
            $this->ref_lst ??= new ref_list();
            // the suggested references have no id yet, so they are no double of each other
            $this->ref_lst->add_obj($ref, true);
        }
    }

    /**
     * @return string the wikidata id of the suggested wikidata reference e.g. "Q1055", empty if wikipedia names none
     */
    private function suggested_wikidata_id(): string
    {
        global $ui_sys;
        $wd_type_id = $ui_sys->typ_lst_cache->ref_typ->id(ref_types::WIKIDATA);
        return $this->ref_lst?->get_by_type_id($wd_type_id)?->external_key() ?? '';
    }

    /**
     * public only so that the unit tests can check it with given suggestions (see word_ui_tests)
     *
     * @param array $url_array the url of the add view with the name of the new word
     * @param user_message $msg to tell the user what has not been found
     * @return array the add view url with the suggested description, references and 'is a' triples
     */
    function url_with_suggestions(array $url_array, user_message $msg): array
    {
        $result = $url_array;
        // the add view and not the confirm, so that the user can adjust the suggestions first
        unset($result[url_var::STEP]);
        // a description that the user has entered already is never replaced
        if (($result[url_var::DESCRIPTION] ?? '') == '' and ($this->description ?? '') != '') {
            $result[url_var::DESCRIPTION] = $this->description;
        }
        $this->add_missing_suggestions((string)($url_array[url_var::NAME] ?? ''), $msg);
        // array_merge would renumber the keys with only digits e.g. the exclusion
        $result = array_replace($result, url_var::ref_row_url_array($this->suggested_ref_rows()));
        $triple_rows = $this->suggested_triple_rows();
        return array_replace($result,url_var::ref_row_url_array($triple_rows, [], url_var::TRIPLE_ROW));
    }

    /**
     * tell the user on the add view what has not been found, because that explains an empty field, whereas
     * the steps of the collection are shown only below the loading text (see suggestion_of); as one info,
     * because the page shows one notification
     *
     * @param string $name the name of the new word e.g. "Hamburg"
     * @param user_message $msg that gets what has not been found as one info with a line each
     * @return void
     */
    private function add_missing_suggestions(string $name, user_message $msg): void
    {
        global $ui_sys;
        $html = new html_base();
        $missing = [];
        $wiki_type_id = $ui_sys->typ_lst_cache->ref_typ->id(ref_types::WIKIPEDIA);
        if ($this->ref_lst?->get_by_type_id($wiki_type_id) == null) {
            $missing[] = msg_id::SUGGEST_WIKIPEDIA_MISSING;
        }
        if ($this->suggested_parents == []) {
            $missing[] = msg_id::SUGGEST_PARENTS_MISSING;
        }
        // the backend names the result of each source, so without any step no source has been read at all
        if ($this->suggest_steps == []) {
            $missing = [msg_id::SUGGEST_NO_ANSWER];
        }
        $lines = array_map(fn($msg_id) => $html->esc($this->step_text($msg_id, $name)), $missing);
        $msg->add_info_html(implode('<' . html_base::BR . '>', $lines));
    }

    /**
     * @return array a reference row to add each suggested reference e.g. [1 => ['a' => 'a', 'lt' => 3, 'ek' => 'Hamburg']]
     */
    private function suggested_ref_rows(): array
    {
        $result = [];
        foreach ($this->ref_lst?->lst() ?? [] as $ref) {
            $result[count($result) + 1] = [
                url_var::ACTION => url_var::CRUD_CREATE,
                url_var::REF_TYPE => $ref->predicate_id(),
                url_var::EXTERNAL_KEY => $ref->external_key(),
            ];
        }
        return $result;
    }

    /**
     * @return array a triple row to add "is a" each suggested parent e.g. [1 => ['a' => 'a', 'b' => 2, 'pt' => 'city']]
     */
    private function suggested_triple_rows(): array
    {
        global $ui_sys;
        $is_a_id = $ui_sys->typ_lst_cache->vrb->id(verbs::IS);
        $result = [];
        foreach ($this->suggested_parents as $parent) {
            $result[count($result) + 1] = [
                url_var::ACTION => url_var::CRUD_CREATE,
                url_var::VERB => $is_a_id,
                url_var::PHRASE_TO => $parent,
            ];
        }
        return $result;
    }

    /**
     * load the word by id AND ask the backend to include the related-phrases view-model
     * (the connecting triples in both directions, capped by the per-verb config limit)
     * so the page-title renderer can produce the category subtitle below the heading
     * (e.g. for "CHF": "is symbol for Swiss Franc"; for "Zurich": "is a city, canton, ...")
     *
     * Overrides the no-op base implementation by attaching the ?incl_related=1 URL flag
     * to the REST GET call. The backend handler (api/word/index.php) translates that flag
     * into api_types::INCL_RELATED via api_type_list::from_url_array(), which makes
     * word::api_json_array() emit the phrases_related array (each entry carrying its
     * connecting verb_id), and the frontend api_mapper picks it up into $this->phrases_related
     *
     * @param int|string $id the word id to load
     * @param int $usr_id the id of the session user to load the word for, 0 for the default
     * @return bool true on a successful load (mirrors load_by_id)
     */
    function load_by_id_with_related(int|string $id, user_message $msg, int $usr_id = 0): bool
    {
        return $this->load_by_id($id, $msg, [url_var::INCL_RELATED => url_var::TRUE], $usr_id);
    }


    /*
     * set and get
     */

    /**
     * @param string|null $code_id the code id of the phrase type, null to reset the type
     * @param user_message $msg to report a missing type cache, without which the code id
     *                          cannot be resolved to the type id
     */
    function set_type(?string $code_id, user_message $msg): void
    {
        if ($code_id == null) {
            $this->set_type_id();
        } else {
            $phr_typ = type_lists::phrase_types($msg);
            if ($phr_typ != null) {
                $this->set_type_id($phr_typ->id($code_id));
            }
        }
    }

    /**
     * @return float the impact value as a function to overwrite the parent function
     */
    function impact(): float
    {
        return $this->impact;
    }

    /**
     * @return string|null the plural string as a function to overwrite the parent function
     */
    function get_plural(): ?string
    {
        return $this->plural;
    }


    /*
     * cast
     */

    /**
     * to have a similar cast function in word that in triple for the phrase
     * @return $this
     */
    function word(): word
    {
        return $this;
    }

    /**
     * @returns phrase the phrase display object base on this word object
     */
    function phrase(): phrase
    {
        $phr = new phrase();
        $phr->set_obj($this);
        return $phr;
    }

    /**
     * @returns term the word object cast into a term object
     */
    function term(): term
    {
        $trm = new term();
        $trm->set_obj($this);
        return $trm;
    }


    /*
     * related
     */

    /**
     * get the parent phrases of this word e.g. for Zurich the city and the canton
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @param int $levels the number of parent levels
     * @return phrase_list capped by the user-specific frontend config limit
     */
    function parents(user_message $msg, ?phrase_list $phr_lst = null, int $levels = 1): phrase_list
    {
        return $this->phrase()->parents($msg, $phr_lst, $levels);
    }

    /**
     * get all child phrases of this word e.g. for city at least Zurich, Bern and Geneva
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @param int $levels the number of child levels
     * @return phrase_list capped by the user-specific frontend config limit
     */
    function children(user_message $msg, ?phrase_list $phr_lst = null, int $levels = 1): phrase_list
    {
        return $this->phrase()->children($msg, $phr_lst, $levels);
    }

    /**
     * get the other phrases that share an "is a" parent with this word
     * e.g. for "Euro" (which is a "currency") the Swiss franc and the US dollar
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @return phrase_list the sibling phrases without this word
     */
    function similar(user_message $msg, ?phrase_list $phr_lst = null): phrase_list
    {
        return $this->phrase()->similar($msg, $phr_lst);
    }


    /*
     * base
     */

    /**
     * display a word with a link to the main page for the word
     * @param array $url_arr the url parameters of the calling page, which become the back part of the link
     * @param string $style the CSS style that should be used
     * @param int|string $msk_id database id or code id of the view that should be shown
     * @returns string the html code
     */
    function name_link(
        array  $url_arr = [],
        string $style = '',
        int|string $msk_id = views::WORD,
        string $base_url = ''
    ): string
    {
        return parent::name_link($url_arr, $style, $msk_id, $base_url);
    }

    /**
     * display a word in the plural with a link to the main page for the word
     * @param string $lan the code of the user interface language e.g. "en"
     * @returns string the html code
     */
    function name_link_plural(
        string  $lan = languages::DEFAULT,
        array   $url_arr = [],
        string  $style = '',
        int|string $msk_id = views::WORD,
        string  $base_url = ''
    ): string
    {
        return parent::name_link_plural($lan, $url_arr, $style, $msk_id, $base_url);
    }


    /*
     * buttons
     */

    /**
     * @param int $link_id the id of the triple that should be removed
     * @param array $url_arr the url vars of the calling page for the back link
     * @returns string the html code to display a bottom to edit the word link in a table cell
     */
    function btn_unlink(int $link_id, array $url_arr = []): string
    {
        // after the unlink the user returns to this word
        $url = new html_base()->url_back(views::TRIPLE_DEL, $link_id,
            [url_var::MASK => html_base::view_for_url(views::PHRASE), url_var::ID => $this->id()]);
        return new button($url, $url_arr)->del(msg_id::WORD_UNLINK);
    }


    /*
     * select
     */

    /**
     * wrapper for the word type selector
     * to prevent type changes of internal formula words
     * as a second line of defence
     * @param string $form the name of the html form
     * @param string $style the CSS style that should be used
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the phrase type
     */
    function dsp_type_selector(string $form, user_message $msg, string $style = '', ?type_lists $typ_lst = null): string
    {
        $result = '';
        $phr_typ = type_lists::phrase_types($msg);
        if ($phr_typ?->get_code_id($this->type_id($msg)) == phrase_types::FORMULA_LINK) {
            $result .= ' type: ' . $phr_typ->name($this->type_id($msg));
        } else {
            $result .= $this->phrase_type_selector($form, $msg, $typ_lst);
        }
        return $result;
    }

    /**
     * create the HTML code to select a phrase type
     * and select the phrase type of this word
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the phrase type
     */
    public function phrase_type_selector(string $form, user_message $msg, ?type_lists $typ_lst): string
    {
        global $ui_sys;
        // fall back to the frontend request cache if the caller has no type list,
        // like dsp_type_selector above which reads $ui_sys->typ_lst_cache directly
        if ($typ_lst == null) {
            log_err_msg_ui('type list cache missing, falling back to the request cache', $msg);
            $typ_lst = $ui_sys->typ_lst_cache;
        }
        // e.g. a cache that has not got the phrase types from the backend, which the user cannot fix
        if (!$typ_lst->has_phrase_types()) {
            log_err_msg_ui('the phrase types are missing in the type list cache, so the phrase type of '
                . $this->name() . ' cannot be selected', $msg);
            $result = '';
        } else {
            $result = $this->type_selector_with_pre($typ_lst->phr_typ, $form, $this->type_id($msg));
        }
        return $result;
    }


    /*
     * table
     */

    /**
     * @param array $url_arr the url vars of the calling page for the back link
     * @param string $style the CSS style that should be used
     * @returns string the word as a table cell
     */
    function th(array $url_arr = [], string $style = ''): string
    {
        return (new html_base)->th($this->name_link($url_arr, $style));
    }

    /**
     * @return string the html code for a table row with the word
     */
    function tr(): string
    {
        return new html_base()->tr($this->td());
    }

    /**
     * @param array $url_arr the url vars of the calling page for the back link
     * @param string $style the CSS style that should be used
     * @returns string the word as a table cell
     */
    function td(array $url_arr = [], string $style = '', int $intent = 0): string
    {
        $cell_text = $this->name_link($url_arr, $style);
        return (new html_base)->td($cell_text, '', $intent);
    }


    /*
     * change action
     */

    /**
     * @returns string html code to display a single word in a column and allow to delete it
     */
    function dsp_del(): string
    {
        $html = new html_base();
        $name = $this->td();
        $btn = $html->td($this->btn_del());
        return $html->tr($name . $btn);
    }

    /**
     * allow the user to unlink a word
     */
    function dsp_unlink(int $link_id): string
    {
        $html = new html_base();
        $name = $this->td();
        $btn = $html->td($this->btn_unlink($link_id));
        return $html->tr($name . $btn);
    }


    /*
     * log
     */

    /**
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string with the HTML code to show the last changes of the view of this word
     */
    function log_view(array $url_arr = []): string
    {
        $log_ui = new change_log_named();
        return '';
    }


    /*
     * type
     */

    /**
     * repeating of the backend functions in the frontend to enable filtering in the frontend and reduce the traffic
     * repeated in triple, because a triple can have it's own type
     * kind of repeated in phrase to use hierarchies
     *
     * @param string $type the ENUM string of the fixed type
     * @returns bool true if the word has the given type
     * TODO Prio 2 Switch to php 8.1 and real ENUM
     */
    function is_type(string $type, user_message $msg): bool
    {
        $result = false;
        $phr_typ = type_lists::phrase_types($msg);
        if ($this->type_id($msg) != Null and $phr_typ != null) {
            if ($this->type_id($msg) == $phr_typ->id($type)) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return bool true if the word has the type "time" e.g. "2022 (year)"
     */
    function is_time(user_message $msg): bool
    {
        return $this->is_type(phrase_types::TIME, $msg);
    }

    /**
     * @return bool true if the word says how a number has been found e.g. "assumed" or "modelled"
     */
    function is_quality(user_message $msg): bool
    {
        return $this->is_type(phrase_types::VALUE_QUALITY, $msg);
    }

    /**
     * @return bool true if the word has the type "time" e.g. "monthly"
     */
    function is_time_jump(user_message $msg): bool
    {
        return $this->is_type(phrase_types::TIME_JUMP, $msg);
    }

    /**
     * @return bool true if the word has the type "measure unit" (e.g. "metre" or "CHF")
     * in case of a division, these words are excluded from the result
     * in case of add, it is checked that the added value does not have a different measure
     */
    function is_measure(user_message $msg): bool
    {
        return $this->is_type(phrase_types::MEASURE, $msg);
    }

    /**
     * @return bool true if the word has the type "information" (e.g. "1967 (year of definition)")
     * if used for a value these phrases are shown only as a tooltip
     */
    function is_info(user_message $msg): bool
    {
        return $this->is_type(phrase_types::INFO, $msg);
    }

    /**
     * @return bool true if the word has the type "scaling" (e.g. "million", "million" or "one"; "one" is a hidden scaling type)
     */
    function is_scaling(user_message $msg): bool
    {
        $result = false;
        if ($this->is_type(phrase_types::SCALING, $msg)
            or $this->is_type(phrase_types::SCALING_HIDDEN, $msg)) {
            $result = true;
        }
        return $result;
    }

    /**
     * @return bool true if the word has the type "percent" (e.g. "percent")
     */
    function is_percent(user_message $msg): bool
    {
        return $this->is_type(phrase_types::PERCENT, $msg);
    }

    /**
     * @return bool true if the word has the type "factor" (e.g. "factor")
     */
    function is_factor(user_message $msg): bool
    {
        return $this->is_type(phrase_types::FACTOR, $msg);
    }

    /**
     * @return bool true if the word names what is measured (e.g. "GDP"), which is no unit
     */
    function is_measure_non_unit(user_message $msg): bool
    {
        return $this->is_type(phrase_types::MEASURE_NON_UNIT, $msg);
    }

    /**
     * @param user_message $msg to report a missing phrase type list
     * @return bool true if the word says how a number has been found e.g. "assumed"
     */
    function is_value_quality(user_message $msg): bool
    {
        return $this->is_type(phrase_types::VALUE_QUALITY, $msg);
    }

    /**
     * @return bool true if the word is normally not shown to the user e.g. scaling of one is assumed
     */
    function is_hidden(user_message $msg): bool
    {
        return $this->is_type(phrase_types::SCALING_HIDDEN, $msg);
    }

    /*
     * TODO Prio 2 deprecate the following functions
     */


    /*
     * views
     */

    /**
     * display a word as the view header
     * @param phrase|null $is_part_of the word group as a hint to the user
     *        e.g. city Zurich because in many cases if just the word Zurich is given the assumption is,
     *             that the Zurich (city) is the phrase to select
     * @returns string the HTML code to display a word
     */
    function header(user_message $msg, ?phrase $is_part_of = null): string
    {
        $html = new html_base();

        $result = '';

        if ($this->id() <= 0) {
            $result .= 'no word selected';
        } else {
            // load the word parameters if not yet done
            if ($this->name == "") {
                log_err('Name for word with id ' . $this->id() . ' is empty', 'word_ui->ui_header');
            }

            //$default_view_id = cl(DBL_VIEW_WORD);
            $title = '';
            if ($is_part_of != null) {
                if ($is_part_of->name() <> '' and $is_part_of->name() <> 'not set') {
                    $url = $is_part_of->phrase_page_url();
                    $title .= ' (' . $html->ref($url, $is_part_of->name()) . ')';
                }
            }
            $url = $this->url_edit($msg);
            $title .= $html->ref($url, $html->span($html->esc($this->name()), styles::STYLE_GLYPH), 'Rename word', '', true);
            $result .= $html->dsp_text_h1($title);
        }

        return $result;
    }

    /**
     * the url to open the edit (change) word view, including the '8'-prefixed baseline
     * of the current database field values so that on save only the fields the user
     * actually changed are written and a concurrent change by another user is not
     * overwritten. See docs/llm/state-and-messages.md.
     * the '9'-prefixed back params point to the word default view so the edit mask
     * can return to the word e.g. on cancel or if the pod blocks the change of an ip user
     *
     * @return string the url to the change word view e.g. /http/view.php?m=3&id=1&9m=90&9id=1&8k=USD&8o=...
     */
    private function url_edit(user_message $msg): string
    {
        $html = new html_base();
        $url = $html->url_with_back(
            $html->url_back(views::WORD_EDIT, $this->id()),
            [url_var::MASK => html_base::view_for_url(views::WORD), url_var::ID => $this->id()]
        );
        $pre = $html->pre_url_part([
            url_var::NAME => $this->name(),
            url_var::PLURAL => $this->plural,
            url_var::DESCRIPTION => $this->get_description(),
            url_var::PHRASE_TYPE => $this->type_id($msg),
        ]);
        if ($pre != '') {
            $url .= '&' . $pre;
        }
        return $url;
    }


    /*
     * to review
     */

    function dsp_graph(foaf_direction $direction, user_message $msg, verb_list $link_types, array $url_arr = []): string
    {
        return $this->phrase()->dsp_graph($direction, $msg, $link_types, $url_arr);
    }


    /*
     * selectors
     */

    /**
     * create the HTML code to select a view
     * @param string $form the name of the html form
     * @param view_list $msk_lst with the suggested views
     * @param string $name the unique html field name for the selection of the view
     * @return string the html code to select a view
     */
    public function phrase_selector(
        phrase_list $phr_lst,
        string      $name,
        string      $form,
        ?int        $selected = null,
        string      $pattern = '',
        msg_id      $label_id = msg_id::FORM_SELECT_PHRASE,
        string      $style = view_styles::COL_SM_4
    ): string
    {
        return $phr_lst->selector($form, $selected, $name, $label_id, $style, html_selector::TYPE_DATALIST);
    }

    /**
     * @param view_list $msk_lst with the suggested views
     * @param string $name the unique html field name for the selection of the view
     * @return string the html code to select a view
     */
    public function view_selector(
        string       $form,
        view_list    $msk_lst,
        user_message $msg,
        string       $name = url_var::VIEW,
        msg_id       $msg_id = msg_id::FORM_SELECT_VIEW
    ): string
    {
        $view_id = $this->view_id();
        if ($view_id == null) {
            $view_id = $msk_lst->default_id($this);
        }
        $msk_lst = $msk_lst->ex_system($msg);
        $msk_lst = $msk_lst->ex_non_phrase($msg);
        // the opening view is sent as the pre value so the confirm view can show the existing view
        $sel_html = $msk_lst->selector($form, $view_id, $name, $msg_id);
        return $this->add_pre_value($sel_html, $name, (string)$view_id);
    }


    /*
     * fixed
     */

    // TODO Prio 1 review because is it really needed?
    function math(): word
    {
        $wrd = new word();
        $wrd->id = words::MATH_ID;
        $wrd->name = words::MATH;
        return $wrd;
    }


    /*
     * internal
     */

    private function has_parent(): bool
    {
        if ($this->parent == null) {
            return false;
        } else {
            return true;
        }
    }

}
