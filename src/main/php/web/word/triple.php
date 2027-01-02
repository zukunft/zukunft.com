<?php

/*

    web/word/triple.php - create the HTML code to display a triple (two linked words or triples)
    -------------------

    $trp is the suggested var name

    The main sections of this object are
    - object vars:       the variables of this triple object
    - api:               set the object vars based on the api json message and create a json for the backend
    - set and get:       to capsule the vars from unexpected changes
    - base:              html code for the single object vars
    - buttons:           html code for the buttons e.g. to add, edit, del, link or unlink
    - select:            html code to select parameter like the type
    - type:              link to code actions
    - views:             system view to add, change or delete the word (to be deprecated)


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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\web\word;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HTML . 'button.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'html_names.php';
include_once html_paths::HTML . 'html_selector.php';
include_once html_paths::LOG . 'change_log_list.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
//include_once html_paths::PHRASE . 'term.php';
include_once html_paths::REF . 'ref_list.php';
include_once html_paths::SANDBOX . 'sandbox_code_id.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value_list.php';
//include_once html_paths::VERB . 'verb.php';
include_once html_paths::VIEW . 'view_list.php';
//include_once html_paths::WORD . 'word.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'foaf_direction.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'phrase_types.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::DB . 'sql_db.php';
include_once html_paths::MODEL_WORD . 'triple_db.php';
include_once html_paths::SHARED_CONST_FIELDS . 'fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'phrase_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'triple_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_db;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\html_selector;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\phrase\term;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_code_id;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\phrase_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\library;

class triple extends sandbox_code_id
{

    /*
     * const
     */

    // crud views
    const string VIEW_ADD = views::TRIPLE_ADD_DETAIL;
    const string VIEW_EDIT = views::TRIPLE_EDIT;
    const string VIEW_DEL = views::TRIPLE_DEL;

    // crud message id
    const msg_id MSG_ADD = msg_id::TRIPLE_ADD;
    const msg_id MSG_EDIT = msg_id::TRIPLE_EDIT;
    const msg_id MSG_DEL = msg_id::TRIPLE_DEL;


    /*
     * object vars
     */

    // the triple components
    // they can be null to allow front end error messages to the user
    private ?phrase $from = null;
    public ?verb $verb = null;
    private ?phrase $to = null;
    public ?float $weight = null;
    // the id of a formula with a boolean result; the triple is only used if the result is true
    public ?int $condition_id = null;
    // the condition formula itself, sent by the api for a page request so that it can be linked
    public ?formula $condition = null;
    public ?string $plural = null {
        get {
            return $this->plural;
        }
        set {
            $this->plural = $value;
        }
    }
    // the impact used to sort the triples
    public float $impact = 0.0;

    // TODO Prio 2
    // cache values that should later be moved to the general data_object cache, so that the
    // related values/formulas live in exactly one place (DRY) instead of on each frontend object

    // the phrases connected to this triple by another triple
    public ?phrase_list $phr_lst = null;

    // the values where this triple is used, e.g. for "Zurich (canton)" the population and GDP;
    // filled from the INCL_RELATED api message and shown by the "values by triple" component
    public ?value_list $val_lst = null;

    // the formulas related to this triple; filled from the INCL_RELATED api message and
    // shown by the formula list component
    public ?formula_list $frm_lst = null;

    // the external references of this triple; filled from the INCL_RELATED api message and
    // shown by the "ref list word" component
    public ?ref_list $ref_lst = null;


    /*
     * construct and map
     */

    /**
     * TODO Prio 2 add the cache object and use it to get linked objects
     * set the vars of this word frontend object bases on the url array
     * public because it is reused e.g. by the phrase group display object
     *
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
            if (array_key_exists(url_var::PHRASE_FROM, $url_array)) {
                if (!is_array($url_array[url_var::PHRASE_FROM]) and $url_array[url_var::PHRASE_FROM] != null) {
                    $this->set_from_by_id($url_array[url_var::PHRASE_FROM], $msg, $dto);
                }
            }
            if (array_key_exists(url_var::VERB, $url_array)) {
                if (is_numeric($url_array[url_var::VERB])) {
                    $this->set_verb_by_id((int)$url_array[url_var::VERB]);
                }
            }
            if (array_key_exists(url_var::PHRASE_TO, $url_array)) {
                if (!is_array($url_array[url_var::PHRASE_TO]) and $url_array[url_var::PHRASE_TO] != null) {
                    $this->set_to_by_id($url_array[url_var::PHRASE_TO], $msg, $dto);
                }
            }
            if (array_key_exists(url_var::WEIGHT, $url_array)) {
                // an edit form without a weight entry posts an empty string, which is no weight
                if (is_numeric($url_array[url_var::WEIGHT])) {
                    $this->weight = $url_array[url_var::WEIGHT];
                } else {
                    $this->weight = null;
                }
            }
            // TODO Prio 2 use the languages forms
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
            // the phrase type field is posted as url_var::PHRASE_TYPE ('py'); url_var::TYPE ('y') is the
            // triple predicate, so capture the phrase type here to persist a phrase type change
            if (array_key_exists(url_var::PHRASE_TYPE, $url_array)) {
                if (is_numeric($url_array[url_var::PHRASE_TYPE])) {
                    $this->set_type_id((int)$url_array[url_var::PHRASE_TYPE]);
                }
            }
        }
        return $msg;
    }

    /**
     * besides the base checks a triple links a from phrase to a to phrase, so it cannot be added or
     * changed without them; if both the from and the to phrase are missing a warning is shown the usual
     * way instead of confirming the invalid triple (a delete needs no from or to phrase)
     *
     * @param user_message $msg to enrich with a warning if the from and to phrase are both missing
     * @param string $action the crud action of the change; the check does not apply to a delete
     * @param array $url_array the pending change url (unused here, kept for the common signature)
     * @return bool true if the entered data can be confirmed
     */
    function input_valid(user_message $msg, string $action = '', array $url_array = []): bool
    {
        $result = parent::input_valid($msg, $action, $url_array);
        if ($action != url_var::CRUD_DELETE) {
            $from = $this->get_from();
            $to = $this->get_to();
            // a triple needs both linked phrases, so the save is also rejected if only one side is
            // missing e.g. because a phrase name posted by the edit form could not be resolved
            if (($from == null or $from->id() == 0) or ($to == null or $to->id() == 0)) {
                $msg->add_finding_with_vars(msg_id::TRIPLE_PHRASES_MISSING, [
                    msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class)
                ]);
                $result = false;
            }
        } elseif ($this->is_in_use()) {
            // a triple still linked to by a value, formula or another triple must not be deleted
            // (mirrors word::input_valid); the frontend reads the usage posted with the delete url
            $msg->add_finding_with_vars(msg_id::DELETE_IN_USE, [
                msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class),
                msg_id::VAR_NAME => $this->name()
            ]);
            $result = false;
        }
        return $result;
    }

    /**
     * true if this triple is still used by another object (a value, formula or a triple that links it),
     * so it must not be deleted; the usage is read from the INCL_RELATED api message which fills the
     * related value, formula and phrase lists (mirrors word::is_in_use)
     *
     * @return bool true if the triple is still referenced by another object
     */
    function is_in_use(): bool
    {
        $result = false;
        // TODO Prio 2 make sure that the backend always updates the usage
        if ($this->usage > 0) {
            $result = true;
        } elseif ($this->id() != 0) {
            if (($this->phr_lst != null and !$this->phr_lst->is_empty())
                or ($this->val_lst != null and !$this->val_lst->is_empty())
                or ($this->frm_lst != null and !$this->frm_lst->is_empty())) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return array the ordered db field names of a triple used for the change preview order
     */
    function sandbox_fld_order(): array
    {
        return triple_fields::ALL_NAMES;
    }

    /**
     * @return array the user-editable triple db field names mapped to their url var key
     */
    function db_fld_to_url(): array
    {
        return [
            triple_fields::FLD_NAME_GIVEN => url_var::NAME,
            triple_fields::FLD_PLURAL => url_var::PLURAL,
            fields::FLD_DESCRIPTION => url_var::DESCRIPTION,
            phrase_fields::FLD_TYPE => url_var::PHRASE_TYPE,
            triple_fields::FLD_WIGHT => url_var::WEIGHT,
        ];
    }

    /**
     * load the triple for its page including the related data, in particular the from, verb
     * and to phrases with their names so the page title can link each part (like the word,
     * the INCL_RELATED flag triggers the backend to add the phrase names)
     * @param int|string $id the database id of the triple to load
     * @param int $usr_id the id of the session user to load the object for, 0 for the default
     * @return bool true if the triple has been loaded
     */
    function load_by_id_with_related(int|string $id, user_message $msg, int $usr_id = 0): bool
    {
        return $this->load_by_id($id, $msg, [url_var::INCL_RELATED => url_var::TRUE], $usr_id);
    }

    /**
     * set the vars of this object bases on the api json array
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        parent::api_mapper($json_array, $msg);
        if (array_key_exists(json_fields::FROM_PHRASE, $json_array)) {
            $value = $json_array[json_fields::FROM_PHRASE];
            if (is_array($value)) {
                $phr = new phrase();
                $phr->api_mapper($value, $msg);
                $this->set_from($phr);
            } else {
                $this->set_from_by_id($value, $msg);
            }
        } elseif (array_key_exists(json_fields::FROM, $json_array)) {
            $value = $json_array[json_fields::FROM];
            if (is_array($value)) {
                $phr = new phrase();
                $phr->api_mapper($value, $msg);
                $this->set_from($phr);
            } else {
                $this->set_from_by_id($value, $msg);
            }
        } else {
            $this->set_from(new phrase());
        }
        if (array_key_exists(json_fields::VERB, $json_array)) {
            $value = $json_array[json_fields::VERB];
            if (is_array($value)) {
                $vrb = new verb();
                $vrb->api_mapper($value, $msg);
                $this->set_verb($vrb);
            } else {
                $this->set_verb_by_id($value);
            }
        } else {
            $this->set_verb(new verb());
        }
        if (array_key_exists(json_fields::TO_PHRASE, $json_array)) {
            $value = $json_array[json_fields::TO_PHRASE];
            if (is_array($value)) {
                $phr = new phrase();
                $phr->api_mapper($value, $msg);
                $this->set_to($phr);
            } else {
                $this->set_to_by_id($value, $msg);
            }
        } elseif (array_key_exists(json_fields::TO, $json_array)) {
            $value = $json_array[json_fields::TO];
            if (is_array($value)) {
                $phr = new phrase();
                $phr->api_mapper($value, $msg);
                $this->set_to($phr);
            } else {
                $this->set_to_by_id($value, $msg);
            }
        } else {
            $this->set_to(new phrase());
        }
        if (array_key_exists(json_fields::WEIGHT, $json_array)) {
            $this->weight = $json_array[json_fields::WEIGHT];
        }
        if (array_key_exists(json_fields::CONDITION_ID, $json_array)) {
            $this->condition_id = $json_array[json_fields::CONDITION_ID];
        }
        if (array_key_exists(json_fields::VIEW, $json_array)) {
            $this->view_id = $json_array[json_fields::VIEW];
        }
        if (array_key_exists(json_fields::CONDITION, $json_array) and is_array($json_array[json_fields::CONDITION])) {
            $frm = new formula();
            $frm->api_mapper($json_array[json_fields::CONDITION], $msg);
            $this->condition = $frm;
        } else {
            $this->condition = null;
        }
        if (array_key_exists(json_fields::PLURAL, $json_array)) {
            $this->plural = $json_array[json_fields::PLURAL];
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
        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = parent::api_array($typ_lst, $msg);
        $vars[json_fields::FROM] = $this->get_from()?->id();
        $vars[json_fields::VERB] = $this->get_verb()->id();
        $vars[json_fields::TO] = $this->get_to()?->id();
        $vars[json_fields::WEIGHT] = $this->weight;
        $vars[json_fields::PLURAL] = $this->plural;
        // usage and impact are included here because to allow
        // at least admin users to overwrite the impact and usage via GUI
        $vars[json_fields::IMPACT] = $this->impact;
        if ($this->view_id != null) {
            $vars[json_fields::VIEW] = $this->view_id;
        }
        if ($this->phr_lst != null and !$this->phr_lst->is_empty()) {
            $vars[json_fields::PHRASES_RELATED] = $this->phr_lst->api_array($typ_lst, $msg);
        }
        return $vars;
    }

    /**
     * @return array parent url array extended with the triple fields, without empty values (like the
     *               word url array), so that an unset field never masks a posted value in a url union
     */
    function to_url_array(user_message $msg): array
    {
        $url_array = parent::to_url_array($msg);
        $url_array[url_var::PHRASE_FROM] = $this->get_from()?->id();
        // the verb is read from the field, not via get_verb(), because a triple of an add form has
        // no verb yet, which is not the data error that get_verb() reports; an unset verb is simply
        // left out of the url like the unset from and to phrase
        $url_array[url_var::VERB] = $this->verb?->id();
        $url_array[url_var::PHRASE_TO] = $this->get_to()?->id();
        $url_array[url_var::WEIGHT] = $this->weight;
        $url_array[url_var::PLURAL] = $this->plural;
        // the impact is never null, so an unset impact is left out by its value like in the word
        // url array, because a zero impact is the default that the edit form never needs to post;
        // the usage is left to the parent, which drops it the same way
        if ($this->impact > 0) {
            $url_array[url_var::IMPACT] = $this->impact;
        }
        return array_filter($url_array, fn($val) => !is_null($val) && $val !== '');
    }


    /*
     * set and get
     */

    function set(string $from, string $verb, string $to): void
    {
        $this->set_from(new word($from)->phrase());
        $this->set_verb(new verb($verb));
        $this->set_to(new word($to)->phrase());
    }

    function set_from(phrase $from): void
    {
        $this->from = $from;
    }

    function set_from_by_id(
        int|string       $id,
        user_message     $msg,
        data_object|null $dto = null
    ): void
    {
        if (!$this->is_named($this->from, $id)) {
            $this->from = $this->set_phrase_by_id($id, $msg, $dto);
        }
    }

    function set_verb(verb $vrb): void
    {
        $this->verb = $vrb;
    }

    function set_verb_by_id(int $id): void
    {
        global $ui_sys;
        // the name of the verb comes from the verb cache, because a link to a verb without its
        // name would show no text; a copy, so that a change of this triple never changes the cache
        $cac_vrb = $ui_sys?->typ_lst_cache?->vrb?->get($id);
        if ($cac_vrb instanceof verb) {
            $vrb = clone $cac_vrb;
        } else {
            $vrb = new verb();
            $vrb->set_id($id);
        }
        $this->verb = $vrb;
    }

    function set_to(phrase $to): void
    {
        $this->to = $to;
    }

    function set_to_by_id(
        int|string       $id,
        user_message     $msg,
        data_object|null $dto = null
    ): void
    {
        if (!$this->is_named($this->to, $id)) {
            $this->to = $this->set_phrase_by_id($id, $msg, $dto);
        }
    }

    /**
     * true if the given phrase is already the one of the id and carries its name, e.g. the from
     * phrase loaded with the page, which an id-only phrase of the url must not replace, else the
     * link to it would show no text
     *
     * @param phrase|null $phr the phrase set so far
     * @param int|string $id the phrase id or the phrase name that should be set
     * @return bool true if the phrase can be kept
     */
    private function is_named(?phrase $phr, int|string $id): bool
    {
        $result = false;
        if ($phr != null and $phr->name() != '') {
            $result = ((string)$phr->id() === (string)$id or $phr->name() === (string)$id);
        }
        return $result;
    }

    /**
     * the phrase of a value posted by the edit form: a numeric value is the phrase id (negative
     * for a triple); the datalist edit fields submit the shown phrase name instead of the id, so
     * a non-numeric value is resolved as the phrase name via the request cache or the backend
     *
     * @param int|string $id the phrase id or the phrase name posted by the edit form
     * @param user_message $msg to report a phrase name that the user needs to correct
     * @param data_object|null $dto the request cache used to resolve the phrase without a backend call
     * @return phrase|null the resolved phrase or null if the name is unknown
     */
    private function set_phrase_by_id(
        int|string       $id,
        user_message     $msg,
        data_object|null $dto = null
    ): phrase|null
    {
        $phr = null;
        if (!is_numeric($id)) {
            // resolve the phrase name from the request cache first to avoid a backend call
            $phr = ($dto?->phr_lst ?? new phrase_list())->load_or_get_by_name($id, $msg);
        } else {
            if ($dto != null) {
                $phr_lst = $dto->phr_lst;
                $phr = $phr_lst->get($id);
            }
            if ($phr == null) {
                if ($id > 0) {
                    $wrd = new word();
                    $wrd->set_id($id);
                    $phr = $wrd->phrase();
                } elseif ($id < 0) {
                    $trp = new triple();
                    $trp->set_id($id * -1);
                    $phr = $trp->phrase();
                } else {
                    $wrd = new word();
                    $wrd->set_id(0);
                    $phr = $wrd->phrase();
                }
            }
        }
        return $phr;
    }

    function get_from(): ?phrase
    {
        return $this->from;
    }

    function get_verb(): verb
    {
        $vrb = $this->verb;
        // a triple without a verb is a data error; log it (with the triple id) and fall back to an
        // empty verb so the from/verb/to renderers and the api array do not crash on a null verb
        if ($vrb == null) {
            $vrb = new verb();
            log_err('verb missing for triple ' . $this->dsp_id(), 'triple->get_verb');
        }
        return $vrb;
    }

    function get_to(): ?phrase
    {
        return $this->to;
    }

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
     * TODO Prio 2 use ENUM instead of string in php version 8.1
     * @return phrase_types|null the phrase type of this word
     */
    function type(user_message $msg): ?object
    {
        if ($this->type_id($msg) == null) {
            return null;
        }
        $result = null;
        $phr_typ = type_lists::phrase_types($msg);
        if ($phr_typ != null) {
            $result = $phr_typ->get($this->type_id($msg));
        }
        return $result;
    }

    function get_plural(): ?string
    {
        return $this->plural;
    }

    function impact(): float
    {
        return $this->impact;
    }

    function has_verb(verb $vrb): bool
    {
        return $this->verb != null and $this->verb->id() == $vrb->id();
    }

    /*
     * cast
     */

    /**
     * @returns phrase the phrase display object base on this triple object
     */
    function phrase(): phrase
    {
        $phr = new phrase();
        $phr->set_obj($this);
        return $phr;
    }

    function term(): term
    {
        $trm = new term();
        $trm->set_obj($this);
        return $trm;
    }

    /**
     * recursive function to include the foaf words for this triple
     */
    function wrd_lst(user_message $msg): word_list
    {
        log_debug('triple->wrd_lst ' . $this->dsp_id());
        $wrd_lst = new word_list();

        // add the "from" side
        if ($this->get_from() != null) {
            if ($this->get_from()->id() > 0) {
                $wrd_lst->add($this->get_from()->obj()->word(), $msg);
            } elseif ($this->get_from()->id() < 0) {
                $sub_wrd_lst = $this->get_from()->wrd_lst($msg);
                foreach ($sub_wrd_lst->lst() as $wrd) {
                    $wrd_lst->add($wrd, $msg);
                }
            } else {
                log_err('The from phrase ' . $this->get_from()->dsp_id() . ' should not have the id 0', 'triple->wrd_lst');
            }
        }

        // add the "to" side
        if ($this->get_to() != null) {
            if ($this->get_to()->id() > 0) {
                $wrd_lst->add($this->get_to()->obj()->word(), $msg);
            } elseif ($this->get_to()->id() < 0) {
                $sub_wrd_lst = $this->get_to()->wrd_lst($msg);
                foreach ($sub_wrd_lst->lst() as $wrd) {
                    $wrd_lst->add($wrd, $msg);
                }
            } else {
                log_err('The to phrase ' . $this->get_to()->dsp_id() . ' should not have the id 0', 'triple->wrd_lst');
            }
        }

        log_debug($wrd_lst->name_tip());
        return $wrd_lst;
    }

    /**
     * @return bool true if the triple is normally not shown to the user e.g. scaling of one is assumed
     */
    function is_hidden(user_message $msg): bool
    {
        return $this->is_type(phrase_types::SCALING_HIDDEN, $msg);
    }


    /*
     * related
     */

    /**
     * get the parent phrases of this triple e.g. for "Zurich (city)" the city
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @param int $levels the number of parent levels
     * @return phrase_list capped by the user-specific frontend config limit
     */
    function parents(user_message $msg, ?phrase_list $phr_lst = null, int $levels = 1): phrase_list
    {
        return $this->phrase()->parents($msg, $phr_lst, $levels);
    }

    /**
     * get all child phrases of this triple
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @param int $levels the number of child levels
     * @return phrase_list capped by the user-specific frontend config limit
     */
    function children(user_message $msg, ?phrase_list $phr_lst = null, int $levels = 1): phrase_list
    {
        return $this->phrase()->children($msg, $phr_lst, $levels);
    }

    /**
     * get the other phrases that share an "is a" parent with this triple
     * e.g. for "Swiss franc" (which is a "currency") the Euro and the US dollar
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @return phrase_list the sibling phrases without this triple
     */
    function similar(user_message $msg, ?phrase_list $phr_lst = null): phrase_list
    {
        return $this->phrase()->similar($msg, $phr_lst);
    }


    /*
     * base
     */

    /**
     * display a triple with a link to the main page for the triple
     * @param array $url_arr the url parameters of the calling page, which become the back part of the link
     * @param string $style the CSS style that should be used
     * @returns string the html code
     */
    function name_link(
        array  $url_arr = [],
        string $style = '',
        int|string $msk_id = views::TRIPLE,
        string $base_url = ''
    ): string
    {
        return parent::name_link($url_arr, $style, $msk_id, $base_url);
    }

    /**
     * display a triple in the plural with a link to the main page for the triple
     * @param string $lan the code of the user interface language e.g. "en"
     * @returns string the html code
     */
    function name_link_plural(
        string  $lan = languages::DEFAULT,
        array   $url_arr = [],
        string  $style = '',
        int|string $msk_id = views::TRIPLE,
        string  $base_url = ''
    ): string
    {
        return parent::name_link_plural($lan, $url_arr, $style, $msk_id, $base_url);
    }


    /*
     * select
     */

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
        // like dsp_type_selector which reads $ui_sys->typ_lst_cache directly
        if ($typ_lst == null) {
            log_err('type list cache missing, falling back to the request cache');
            $typ_lst = $ui_sys->typ_lst_cache;
        }
        return $this->type_selector_with_pre($typ_lst->phr_typ, $form, $this->type_id($msg));
    }

    /**
     * to select the word or triple
     * @param phrase_list $phr_lst a preloaded list of suggested phrases for the selection if no additional input is given from the user
     * @param string $name the unique name within the html form for this selector
     * @param string $form the name of the html form
     * @param int|null $selected the row id of the suggested phrase or the already selected phrase
     * @param string $pattern the pattern to filter the phrases
     * @param msg_id $label_id the translation id for the text show to the user
     * @param string $style the style code e.g. to define the target width
     * @return string the html code to select the phrase
     */
    function phrase_selector(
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
     * create the html code to select the verb; a triple without a verb, which is a new triple, preselects
     * the last used verb of the user (see user::save_last_used in the backend)
     * @param string $form the name of the html form
     * @param user_message $msg with the requesting user whose last used verb a triple without verb preselects
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @param string $style the formatting code e.g. to fix the width with the default value to leave space for the triple weight
     * @return string the html code to select a verb
     */
    public function verb_selector(
        string       $form,
        user_message $msg,
        ?type_lists  $typ_lst,
        string       $style = view_styles::COL_SM_3
    ): string
    {
        global $ui_sys;
        // fall back to the frontend request cache if the caller has no type list
        if ($typ_lst == null) {
            log_err('type list cache missing, falling back to the request cache');
            $typ_lst = $ui_sys->typ_lst_cache;
        }
        if ($this->verb != null) {
            $id = $this->get_verb()->id();
        } else {
            $id = $msg->usr?->vrb?->id() ?? 0;
        }
        return $typ_lst->vrb->selector($form, $id, url_var::VERB, $style);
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
        if ($this->type($msg) != Null) {
            if ($this->type($msg)->code_id == $type) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return bool true if the triple has the type "percent" (e.g. "impact factor on HTP")
     */
    function is_percent(user_message $msg): bool
    {
        return $this->is_type(phrase_types::PERCENT, $msg);
    }

    /**
     * @return bool true if the triple has the type "factor" (e.g. "factor")
     */
    function is_factor(user_message $msg): bool
    {
        return $this->is_type(phrase_types::FACTOR, $msg);
    }

    /**
     * @return bool true if the triple names what is measured (e.g. "gross domestic product"), which is no unit
     */
    function is_measure_non_unit(user_message $msg): bool
    {
        return $this->is_type(phrase_types::MEASURE_NON_UNIT, $msg);
    }

    /**
     * @param user_message $msg to report a missing phrase type list
     * @return bool true if the triple says how a number has been found e.g. "peer reviewed by quality journal"
     */
    function is_value_quality(user_message $msg): bool
    {
        return $this->is_type(phrase_types::VALUE_QUALITY, $msg);
    }

    function is_measure(user_message $msg): bool
    {
        return $this->is_type(phrase_types::MEASURE, $msg);
    }

    /**
     * @return bool true if the triple has the type "scaling" or the hidden scaling type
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
     * @return bool true if the triple has the type "time" (e.g. a named period triple)
     */
    function is_time(user_message $msg): bool
    {
        return $this->is_type(phrase_types::TIME, $msg);
    }

    /**
     * @return bool true if the triple says how a number has been found e.g. a named survey method
     */
    function is_quality(user_message $msg): bool
    {
        return $this->is_type(phrase_types::VALUE_QUALITY, $msg);
    }

    /**
     * @return bool true if the word has the type "information" (e.g. "1967 (year of definition)")
     * if used for a value these phrases are shown only as a tooltip
     */
    function is_info(user_message $msg): bool
    {
        return $this->is_type(phrase_types::INFO, $msg);
    }


    /*
     * table
     */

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

    /**
     * simply to display a single triple in a table
     */
    function dsp_tbl($intent): string
    {
        log_debug('triple->dsp_tbl');
        $result = '    <td>' . "\n";
        while ($intent > 0) {
            $result .= '&nbsp;';
            $intent = $intent - 1;
        }
        $result .= '      ' . $this->name_link() . "\n";
        $result .= '    </td>' . "\n";
        return $result;
    }

    /*
     * select
     */

    /**
     * create the HTML code to select a view
     * @param string $form the name of the html form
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
        return $msk_lst->selector($form, $view_id, $name, $msg_id);
    }

    /**
     * if this triple links a phrase with the given verb and direction
     * create a html link to this triple, labelled with the linked phrase name and using
     * this triple's description as the tooltip (falling back to the linked phrase
     * description); e.g. the triple "Zurich (city)" shown as "city" in Zurich's subtitle
     *
     * @param phrase $phr the staring phrase to select the link
     * @param verb $vrb use only triples with this verb
     * @param foaf_direction $dir to select either only parents or children
     * @return string|null the html link to this triple, labelled with the linked phrase name
     */
    function get_link_by_verb(
        phrase         $phr,
        verb           $vrb,
        foaf_direction $dir
    ): string|null
    {
        $result = null;

        $html = new html_base();
        $lnk_phr = null;

        // only act when this triple actually uses the requested verb and side
        if ($this->get_verb()?->id() === $vrb->id()) {
            if ($dir == foaf_direction::DOWN) {
                if ($this->get_from()?->id() == $phr->id()) {
                    $lnk_phr = $this->get_to();
                }
            } else {
                if ($this->get_to()?->id() == $phr->id()) {
                    $lnk_phr = $this->get_from();
                }
            }
        }

        // build the link to this qualifying triple (e.g. "Zurich (city)"), not to the bare
        // category phrase, so the user reaches the specific triple; the visible text stays
        // the short category name (e.g. "city"). the tooltip prefers this triple's own
        // description (e.g. "Zurich is the largest city ...") and only falls back to the
        // linked phrase description when the triple has none (e.g. the "Swiss franc"
        // description for "CHF is symbol for Swiss franc")
        if ($lnk_phr != null) {
            $url = $html->url_back(views::TRIPLE, $this->id());
            $title = $this->get_description();
            if ($title == '') {
                $title = $lnk_phr->get_description() ?? '';
            }
            if ($title == '') {
                $title = $this->name();
            }
            $result = $html->ref($url, $lnk_phr->name(), $title);
        }
        return $result;
    }

    /*
     * to review
     */

    /**
     * display one link to the user by returning the HTML code for the link to the calling function
     * TODO Prio 2 include the user sandbox in the selection
     */
    function display(): string
    {
        log_debug("triple->dsp " . $this->id() . ".");

        $result = ''; // reset the html code var

        // prepare to show the triple
        $result .= $this->get_from()->name() . ' ';   // e.g. Australia
        $result .= $this->get_verb()->name() . ' ';   // e.g. is a
        $result .= $this->get_to()->name();           // e.g. country

        return $result;
    }

    /**
     * similar to dsp, but display the reverse expression
     */
    private
    function dsp_r(): string
    {
        log_debug("triple->dsp_r " . $this->id() . ".");

        $result = ''; // reset the html code var

        // prepare to show the triple in the reverse direction
        // TODO Prio 2 use the reverse name of the verb e.g. "are" instead of "is a"
        $result .= $this->get_to()->name() . ' ';     // e.g. Countries
        $result .= $this->get_verb()->name() . ' ';   // e.g. are
        $result .= $this->get_from()->name();         // e.g. Australia (and others)

        return $result;
    }

    /**
     * display a form to adjust the link between too words or triples
     */
    function dsp_del(array $url_arr = []): string
    {
        log_debug("triple->dsp_del " . $this->id() . ".");
        $result = ''; // reset the html code var

        //$btn = new button();
        //$result .= $btn->yes_no('Is "' . $this->display() . '" wrong?', new html_base()->url_back(views::TRIPLE_DEL, $this->id(), $url_arr));
        $result .= '<br><br>... and "' . $this->dsp_r() . '" is also wrong.<br><br>If you press Yes, both rules will be removed.';

        return $result;
    }

    /**
     * simply to display a single triple in a table
     */
    function display_linked(): string
    {
        $html = new html_base();
        return $html->ref(api::MAIN_SCRIPT . '?link=' . $this->id(), $this->name());
    }

}
