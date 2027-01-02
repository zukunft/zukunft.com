<?php

/*

    model/view/term_view.php - to define the view for a word, triple, verb or formula
    ------------------------

    TODO Prio 1 rename to view_link (or all view_link to term_view)

    The main sections of this object are
    - db const:          const for the database link
    - set and get:       to capsule the vars from unexpected changes
    - fields:            the field names of this object as overwrite functions
    - load:              database access object (DAO) functions
    - sql write fields:  field list for writing to the database
    - message:           add message function that might be overwritten by a child object for a more precise message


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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\cfg\view;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_link.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_COMPONENT . 'view_style.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'view_link_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\view_style;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;

class term_view extends sandbox_link
{

    /*
     * db const
     */

    // the database and JSON object field names used only for term to view links
    // *_SQL_TYP is the sql data type used for the field
    const string TBL_COMMENT = 'to link view to a word, triple, verb or formula with an n:m relation';
    const string FLD_ID = 'term_view_id';
    const string FLD_TYPE_COM = '1 = from_term_id is link the terms table; 2=link to the term_links table;3=to term_groups';
    // the order number is called priority in the frontend and the api
    const string FLD_ORDER = fields::FLD_ORDER_NBR;
    const string FLD_ORDER_COM = 'to set the priority of the views linked to one term';
    const sql_par_type FLD_ORDER_SQL_TYP = sql_par_type::INT;
    const string FLD_STYLE_COM = 'the display style of the view if it is shown for this term';
    // the names of the linked objects as the list query joins them; the suffix is the position
    // of the join, so both must match the join order of term_view_list::load_sql_by_ids
    const string FLD_VIEW_NAME_JOINED = view_fields::FLD_NAME . '1';
    const string FLD_TERM_NAME_JOINED = term::FLD_NAME . '2';

    // the description of the link of the word mathematics to the start view that the database setup adds
    const string MATH_START_COM = 'add usage and log of a word';

    // all database field names excluding the id
    const array FLD_NAMES = array(
        term::FLD_ID,
        view_link_type::FLD_ID,
        view_fields::FLD_ID
    );
    //
    const array FLD_NAMES_USR = array(
        fields::FLD_DESCRIPTION
    );
    // list of the user-specific numeric database field names
    const array FLD_NAMES_NUM_USR = array(
        self::FLD_ORDER,
        fields::FLD_STYLE,
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );
    // all database field names, excluding the id, used to identify if there are some user-specific changes
    // TODO Prio 2 check if this is used in all relevant objects
    const array ALL_SANDBOX_FLD_NAMES = array(
        view_link_type::FLD_ID,
        self::FLD_ORDER,
        fields::FLD_STYLE,
        fields::FLD_DESCRIPTION,
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );
    // list of fields that select the objects that should be linked
    const array FLD_LST_LINK = array(
        [term::FLD_ID, sql_field_type::INT, sql_field_default::NOT_NULL, sql::INDEX, '', ''],
        [view_fields::FLD_ID, sql_field_type::INT, sql_field_default::NOT_NULL, sql::INDEX, view::class, ''],
        [view_link_type::FLD_ID, type_object::FLD_ID_SQL_TYP, sql_field_default::ONE, sql::INDEX, view_link_type::class, self::FLD_TYPE_COM],
    );
    // list of MANDATORY fields that CAN be CHANGEd by the user
    const array FLD_LST_MUST_BUT_STD_ONLY = array(
        [self::FLD_ORDER, sql_field_type::INT, sql_field_default::NULL, '', '', self::FLD_ORDER_COM],
        [fields::FLD_STYLE, type_object::FLD_ID_SQL_TYP, sql_field_default::NULL, sql::INDEX, view_style::class, self::FLD_STYLE_COM],
        [fields::FLD_DESCRIPTION, sql_db::FLD_DESCRIPTION_SQL_TYP, sql_field_default::NULL, '', '', ''],
    );
    // list of fields that CAN be CHANGEd by the user
    // the language is part of the key of the user table, so a user row can be the translation of the description
    const array FLD_LST_MUST_BUT_USER_CAN_CHANGE = array(
        [language::FLD_ID, sql_field_type::KEY_PART_INT_SMALL, sql_field_default::ONE, sql::INDEX, language::class, language::FLD_ID_USR_COM],
        [view_link_type::FLD_ID, type_object::FLD_ID_SQL_TYP, sql_field_default::NULL, sql::INDEX, view_link_type::class, ''],
        [self::FLD_ORDER, sql_field_type::INT, sql_field_default::NULL, '', '', self::FLD_ORDER_COM],
        [fields::FLD_STYLE, type_object::FLD_ID_SQL_TYP, sql_field_default::NULL, sql::INDEX, view_style::class, self::FLD_STYLE_COM],
        [fields::FLD_DESCRIPTION, sql_db::FLD_DESCRIPTION_SQL_TYP, sql_field_default::NULL, '', '', ''],
    );

    // overwrite the parent link const
    const string FLD_FROM = term::FLD_ID;
    const string FLD_PREDICATE = view_link_type::FLD_ID;
    const string FLD_TO = view_fields::FLD_ID;


    /*
     * object vars
     */

    public ?string $description = null;
    // to set the priority of the views linked to one term
    public ?int $order_nbr = null;
    // the style that overwrites the view style if the view is shown for this term
    private ?type_object $style = null;


    /*
     * construct and map
     */

    /**
     * @param user $usr the user how has requested to see his view on the object
     */
    function __construct(user $usr)
    {
        parent::__construct($usr);
        $this->reset(true);
        $this->set_predicate(view_link_types::DEFAULT);
    }

    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);
        $this->set_predicate_id(null);
        $this->description = null;
        $this->order_nbr = null;
        $this->style = null;
    }

    /**
     * map the database fields to the object fields
     * TODO Prio 2 get the related view and term object from the cache if possible
     *
     * @param array|null $db_row with the data directly from the database
     * @param bool $load_std true if only the standard user sandbox object is loaded
     * @param bool $allow_usr_protect false for using the standard protection settings for the default object used for all users
     * @param string $id_fld the name of the id field as defined in this child and given to the parent
     * @return bool true if the view component link is loaded and valid
     */
    function row_mapper_sandbox(
        ?array       $db_row,
        user_message $msg,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = self::FLD_ID): bool
    {
        $result = parent::row_mapper_sandbox($db_row, $msg, $load_std, $allow_usr_protect, self::FLD_ID);
        if ($result) {
            if (key_exists(view_fields::FLD_ID, $db_row)) {
                $msk = new view($this->get_user());
                $msk->id = $db_row[view_fields::FLD_ID];
                $this->set_view($msk);
                $trm = new term($this->get_user());
                $trm->set_id($db_row[term::FLD_ID]);
                $this->set_term($trm);
                $this->set_predicate_id($db_row[view_link_type::FLD_ID]);
                $this->description = $db_row[fields::FLD_DESCRIPTION];
                if (key_exists(self::FLD_ORDER, $db_row)) {
                    $this->order_nbr = $db_row[self::FLD_ORDER];
                }
                if (key_exists(fields::FLD_STYLE, $db_row)) {
                    $this->set_style_by_id($db_row[fields::FLD_STYLE]);
                }
                // the list query joins the names of both linked objects, so that the link can
                // name them e.g. in the change log; a load by id has no join and no names
                if (array_key_exists(self::FLD_VIEW_NAME_JOINED, $db_row)) {
                    $msg->merge($msk->set_name($db_row[self::FLD_VIEW_NAME_JOINED]));
                }
                if (array_key_exists(self::FLD_TERM_NAME_JOINED, $db_row)) {
                    $trm->set_name($db_row[self::FLD_TERM_NAME_JOINED]);
                }
            } else {
                log_warning('view id missing for ' . $this->dsp_id());
            }
        }
        return ($result and $msg->is_ok());
    }

    /**
     * fill the vars with this link type view link object based on the given api json array
     * basically use the json field type instead of predicate and
     * @param array $api_json the api array with the word values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {

        parent::api_mapper($api_json, $msg);

        if (key_exists(json_fields::VIEW_ID, $api_json)) {
            // TODO Prio 1 get from dto cache if possible
            $msk = new view($this->get_user());
            $msk->id = $api_json[json_fields::VIEW_ID];
            $this->set_view($msk);
        }
        if (key_exists(json_fields::TERM_ID, $api_json)) {
            // TODO Prio 1 get from dto cache if possible
            $msk = new term($this->get_user());
            $msk->set_id($api_json[json_fields::TERM_ID]);
            $this->set_term($msk);
        }

        if (array_key_exists(json_fields::TYPE, $api_json)) {
            $this->predicate_id = $api_json[json_fields::TYPE];
        }
        if (array_key_exists(json_fields::DESCRIPTION, $api_json)) {
            $this->description = $api_json[json_fields::DESCRIPTION];
        }
        // priority is the api name of the order_nbr db field
        if (array_key_exists(json_fields::PRIORITY, $api_json)) {
            $this->order_nbr = $api_json[json_fields::PRIORITY];
        }
        if (array_key_exists(json_fields::STYLE, $api_json)) {
            $this->set_style_by_id($api_json[json_fields::STYLE]);
        }

        return $msg->is_ok();
    }

    /**
     * set the vars of this view link object based on the given json without writing to the database
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the data object that contains the already imported formulas
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        // reset the all parameters for these formula link object but keep the user
        $this->reset(true);

        parent::import_mapper($in_ex_json, $msg, $dto);

        // import the view
        if (array_key_exists(json_fields::VIEW, $in_ex_json)) {
            $msk_json = $in_ex_json[json_fields::VIEW];
            if (is_array($msk_json)) {
                if (count($msk_json) == 1 and array_key_exists(json_fields::NAME, $msk_json)) {
                    $msk_json = $msk_json[json_fields::NAME];
                }
            }
            if (is_string($msk_json)) {
                $msk = $dto?->get_view_by_name($msk_json, $msg);
                if ($msk == null) {
                    $msg->add(msg_id::VIEW_MISSING_IMPORT, [
                        msg_id::VAR_VIEW => $msk_json,
                        msg_id::VAR_JSON_TEXT => json_encode($in_ex_json)
                    ]);
                    $msk = new view($msg->usr);
                    $msk->set_name($msk_json);
                }
                $this->set_view($msk);
            } elseif (is_array($msk_json)) {
                $msk = new view($msg->usr);
                $msk->import_mapper($msk_json, $msg, $dto);
                if ($msg->is_ok()) {
                    $this->set_view($msk);
                }
            }
        } else {
            $msg->add_info_with_vars(msg_id::VIEW_CREATED, [
                msg_id::VAR_VIEW_NAME => $in_ex_json[json_fields::NAME] ?? ''
            ]);
            $msk = new view($msg->usr);
            $msk->import_mapper($in_ex_json, $msg, $dto);
            $this->set_view($msk);
        }

        // import the term
        if (array_key_exists(json_fields::TERM, $in_ex_json)) {
            $trm_json = $in_ex_json[json_fields::TERM];
            if (is_array($trm_json)) {
                if (count($trm_json) == 1 and array_key_exists(json_fields::NAME, $trm_json)) {
                    $trm_json = $trm_json[json_fields::NAME];
                }
            }
            if (is_string($trm_json)) {
                $trm = $dto?->get_term_by_name($trm_json, $msg);
                if ($trm == null) {
                    $msg->add(msg_id::TERM_MISSING_IMPORT, [
                        msg_id::VAR_TERM => $trm_json,
                        msg_id::VAR_JSON_TEXT => json_encode($in_ex_json)
                    ]);
                    $trm = new term($msg->usr);
                    $trm->set_name($trm_json);
                }
                $this->set_term($trm);
            } elseif (is_array($trm_json)) {
                $trm = new term($msg->usr);
                $trm->import_mapper($trm_json, $msg, $dto);
                if ($msg->is_ok()) {
                    $this->set_term($trm);
                }
            }
        } else {
            $msg->add_info_with_vars(msg_id::TERM_CREATED, [
                msg_id::VAR_TERM_NAME => $in_ex_json[json_fields::NAME] ?? ''
            ]);
            $trm = new term($msg->usr);
            //$phr->import_mapper($in_ex_json, $usr_msg, $dto);
            $this->set_term($trm);
        }

        if (array_key_exists(json_fields::PREDICATE, $in_ex_json)) {
            global $sys;
            $this->predicate_id = $sys->typ_lst->msk_lnk_typ->id($in_ex_json[json_fields::PREDICATE]);
        }
        if (array_key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            $this->description = $in_ex_json[json_fields::DESCRIPTION];
        }
        // priority is the json name of the order_nbr db field
        if (array_key_exists(json_fields::PRIORITY, $in_ex_json)) {
            $this->order_nbr = $in_ex_json[json_fields::PRIORITY];
        }
        if (array_key_exists(json_fields::STYLE, $in_ex_json)) {
            $this->set_style($in_ex_json[json_fields::STYLE], $msg);
        }
        // after the view and the term, because the messages of the translations name the link
        if (array_key_exists(json_fields::TRANSLATIONS, $in_ex_json)) {
            $this->import_translations($in_ex_json[json_fields::TRANSLATIONS], $msg);
        }

        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * create an array for the api json creation
     * differs from the export array by using the internal id instead of the names
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array the filled array used to create the api json message to the frontend
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        $vars = parent::api_json_array($typ_lst, $msg, $usr);

        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        if ($this->get_view()?->id() != 0) {
            if ($typ_lst->include_views()) {
                $vars[json_fields::VIEW] = $this->get_view()->api_json_array($typ_lst, $msg, $usr);
            } else {
                $vars[json_fields::VIEW_ID] = $this->get_view()->id();
            }
        }
        if ($this->term()?->id() != 0) {
            if ($typ_lst->include_phrases()) {
                $vars[json_fields::TERM] = $this->term()->api_json_array($typ_lst, $msg, $usr);
            } else {
                $vars[json_fields::TERM_ID] = $this->term()->id();
            }
        }

        if ($this->description != null) {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }
        // priority is the api name of the order_nbr db field
        if ($this->order_nbr != null) {
            $vars[json_fields::PRIORITY] = $this->order_nbr;
        }
        if ($this->get_style_id() != null) {
            $vars[json_fields::STYLE] = $this->get_style_id();
        }

        // a page request needs the names of the linked objects for the link title subtitle
        if ($typ_lst->incl_related()) {
            $vars = $this->api_json_array_linked(
                $vars, json_fields::VIEW, json_fields::TERM, $msg, $usr);
            // the owner, changes and overwrites of the term view default page
            if (!$typ_lst->test_mode()) {
                $owner_name = $this->owner_api_name($msg);
                if ($owner_name != null) {
                    $vars[json_fields::OWNER] = $owner_name;
                }
            }
            $vars = array_merge($vars, $this->api_changes_array($typ_lst, $msg, $usr));
            $vars = array_merge($vars, $this->api_overwrites_array($typ_lst, $msg, $usr));
        }

        return $vars;
    }


    /*
     * set and get
     */

    /**
     * set the main vars with one function
     * @param int $id the database id of the link
     * @param view $msk the view that should be linked
     * @param term $trm the term to which the view should be linked
     * @return void
     */
    function set(int $id, view $msk, term $trm): void
    {
        $this->id = $id;
        $this->set_view($msk);
        $this->set_term($trm);
    }

    /**
     * set this new link to the link of the word mathematics to the start view, which the database setup adds,
     * with the shared consts only, because the setup is production code that must not use the test folder;
     * the pinned ids are right here, because the setup has just filled an empty database
     * @return void
     */
    function set_math_start(): void
    {
        $usr = $this->get_user();
        $wrd = new word($usr);
        $wrd->set(words::MATH_ID, words::MATH);
        $wrd->description = words::MATH_COM;
        $wrd->set_type(phrase_type_shared::NORMAL, new user_message($usr)); // not reported: only for the permission check
        $msk = new view($usr);
        $msk->set(views::START_ID, views::START_NAME);
        $msk->description = views::START_COM;
        $this->set_term($wrd->term());
        $this->set_predicate(view_link_types::DEFAULT);
        $this->set_view($msk);
        $this->description = self::MATH_START_COM;
    }

    /**
     * interface function to set the view always to the from object
     * @param view $msk the view that should be linked
     * @return void
     */
    function set_view(view $msk): void
    {
        $this->set_fob($msk);
    }

    /**
     * interface function to set the term always to the to object
     * @param term $trm the word, triple or formula that should be linked
     * @return void
     */
    function set_term(term $trm): void
    {
        $this->set_tob($trm);
    }

    /**
     * interface function to set the connection type from the term to the view
     * @param string $type_code_id the word, triple or formula that should be linked
     * @return void
     */
    function set_predicate(string $type_code_id): void
    {
        global $sys;
        $this->set_predicate_id($sys->typ_lst->msk_lnk_typ->id($type_code_id));
    }

    /**
     * interface function to get the view
     * @return view|sandbox_named|combine_named|null but actually the view object
     */
    function get_view(): view|sandbox_named|combine_named|null
    {
        return $this->fob();
    }

    /**
     * interface function to get the term
     * @return term|sandbox_named|combine_named|null but actually the term object
     */
    function term(): view|sandbox_named|combine_named|null
    {
        return $this->tob();
    }

    /**
     * overwrite the link type function with the view link
     * @return string|null the code id of the verb
     */
    function get_predicate_code_id(): ?string
    {
        global $sys;
        $id = $this->predicate_id();
        $typ = $sys->typ_lst->msk_lnk_typ->get($this->predicate_id());
        if ($typ != null) {
            return $typ->get_code_id();
        } else {
            // TODO Prio 2 use a translatable msg_id with log_err_msg, which needs the user_message parameter
            //      in every get_predicate_code_id (see docs/llm/pending_prio_2.md "the verb name of a triple")
            $msg = 'term view link type with id ' . $id . ' is missing';
            log_err($msg);
            return $msg;
        }
    }

    /**
     * set the style of this link by the code id, which the im- and export uses
     *
     * @param string|null $code_id the code id of the display style
     * @param user_message $msg to report a style code id that is not found
     * @return void
     */
    function set_style(?string $code_id, user_message $msg): void
    {
        global $sys;
        $this->style = null;
        if ($code_id != null) {
            if ($sys->typ_lst->msk_sty->has_code_id($code_id)) {
                $this->style = $sys->typ_lst->msk_sty->get_by_code_id($code_id);
            } else {
                $msg->add(msg_id::VIEW_STYLE_NOT_FOUND, [
                    msg_id::VAR_NAME => $code_id
                ]);
            }
        }
    }

    /**
     * set the style of this link by the database id, which the db and the api use
     *
     * @param int|null $style_id the database id of the display style
     * @return void
     */
    function set_style_by_id(?int $style_id): void
    {
        global $sys;
        if ($style_id == null) {
            $this->style = null;
        } else {
            $this->style = $sys->typ_lst->msk_sty->get($style_id);
        }
    }

    /**
     * @return int|null the database id of the style or null if the view style should be used
     */
    function get_style_id(): ?int
    {
        return $this->style?->id();
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param term_view|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param term_view|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return term_view|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        term_view|CombineObject|db_object_seq_id $std_obj,
        term_view|CombineObject|db_object_seq_id $result
    ): term_view|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->description !== $this->description) {
            $result->description = $this->description;
        }
        if ($std_obj->order_nbr !== $this->order_nbr) {
            $result->order_nbr = $this->order_nbr;
        }
        if ($std_obj->get_style_id() !== $this->get_style_id()) {
            $result->set_style_by_id($this->get_style_id());
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this view link object based on the given object
     * if the given type is not set (null) the type is not removed
     * if the given type is zero (not null) the type is removed
     *
     * @param term_view|sandbox|CombineObject|db_object_seq_id $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(term_view|sandbox|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->description === null and $obj->description !== null) {
            $this->description = $obj->description;
        }
        if ($this->order_nbr === null and $obj->order_nbr !== null) {
            $this->order_nbr = $obj->order_nbr;
        }
        if ($this->get_style_id() === null and $obj->get_style_id() !== null) {
            $this->set_style_by_id($obj->get_style_id());
        }
        return $msg;
    }

    /*
     * fields
     */

    /**
     * @return string with the field name for the view as an overwrite function
     */
    function from_field(): string
    {
        return view_fields::FLD_ID;
    }

    /**
     * @return string with the field name for the term as an overwrite function
     */
    function to_field(): string
    {
        return term::FLD_ID;
    }

    /**
     * TODO Prio 2 check if the overwrites are correct for all objects
     *      and if a to_id() function is needed
     * @return string|null with the term name
     */
    function to_value(): string|null
    {
        return $this->tob()?->name();
    }

    /**
     * @return string with the field name for the link type as an overwrite function
     */
    function type_field(): string
    {
        return view_link_type::FLD_ID;
    }

    /**
     * the term_view does not really have a name, only a description
     * @return string
     */
    function name_field(): string
    {
        return '';
    }

    /**
     * @return array with the all field names that the user can change for this object
     * TODO Prio 2 move to the highest object level
     */
    protected function all_sandbox_fields(): array
    {
        return self::ALL_SANDBOX_FLD_NAMES;
    }


    /*
     * preloaded
     */

    /**
     * @return string the name of the reference type e.g. wikidata
     */
    function predicate_name(): string
    {
        global $sys;
        return $sys->typ_lst->msk_lnk_typ->name($this->predicate_id);
    }


    /*
     * load
     */

    /**
     * load the object parameters for all users by the link id
     *
     * @param int $from_id the id of the from link object
     * @param int $to_id the id of the to link object
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return bool true if the standard object has been loaded
     */
    function load_standard_by_link(
        int          $from_id,
        int          $to_id,
        user_message $msg
    ): bool
    {
        return parent::load_standard_by_link_parent(
            view_fields::FLD_ID, $from_id,
            term::FLD_ID, $to_id, $msg
        );
    }

    /**
     * create the common part of an SQL statement to retrieve a view term link from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name, string $class = self::class): sql_par
    {
        $qp = new sql_par($class);
        $qp->name .= $query_name;

        $sc->set_class($class);
        $sc->set_name($qp->name);
        // the description in the language of the request (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $qp->name .= $sc->add_language();
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(self::FLD_NAMES);
        $sc->set_usr_fields(self::FLD_NAMES_USR);
        $sc->set_usr_num_fields(self::FLD_NAMES_NUM_USR);

        return $qp;
    }

    /**
     * TODO Prio 2 move inner part to view as "load_remaining"
     * TODO Prio 2 add a bool var "is_loaded" to db_object
     *      to indicate is the object has just been created and might be incomplete
     *      or if loaded from the db and is expected to have all vars in line with the db
     * @param user_message $msg to collect the message due to missing links
     * @return bool true if all the related objects have been loaded
     */
    function reload_objects(user_message $msg): bool
    {
        $msk = $this->get_view();
        if ($msk->id() == 0) {
            if ($msk->name() != '') {
                if (!$msk->load_by_name($msk->name(), $msg)) {
                    $msg->add(msg_id::LOAD_VIEW_BY_NAME_FAILED, [
                        msg_id::VAR_VIEW => $this->get_view()->dsp_id()
                    ]);
                }
            } else {
                log_warning('Cannot load view because neither id nor name is set');
            }
        } else {
            if ($msk->name() == '') {
                if (!$msk->load_by_id($msk->id(), $msg)) {
                    $msg->add(msg_id::LOAD_VIEW_BY_ID_FAILED, [
                        msg_id::VAR_VIEW => $this->get_view()->dsp_id()
                    ]);
                }
            }
        }

        $trm = $this->term();
        if ($trm->id() == 0) {
            if ($trm->name() != '') {
                if (!$trm->load_by_name($trm->name(), $msg)) {
                    $msg->add(msg_id::LOAD_TERM_BY_NAME_FAILED, [
                        msg_id::VAR_TERM => $this->term()->dsp_id()
                    ]);
                }
            } else {
                log_warning('Cannot load term because neither id nor name is set');
            }
        } else {
            if ($trm->name() == '') {
                if (!$trm->load_by_id($trm->id(), $msg)) {
                    $msg->add(msg_id::LOAD_TERM_BY_ID_FAILED, [
                        msg_id::VAR_TERM => $this->term()->dsp_id()
                    ]);
                }
            }
        }
        return parent::reload_objects($msg);
    }


    /*
     * im- and export
     */

    /**
     * create an array with the export json fields of this component
     * which does not include the internal database id
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load true if any missing data should be loaded while creating the array
     * @return array with the json fields
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = parent::export_json($msg, $exp_typ, $do_load);
        if ($this->get_view()?->name() != null) {
            $vars[json_fields::VIEW] = $this->get_view()->export_json($msg, $exp_typ, $do_load);
        }
        if ($this->term()?->name() != null) {
            $vars[json_fields::TERM] = $this->term()->export_json($msg, $exp_typ, $do_load);
        }

        global $sys;
        if ($this->predicate_id == $sys->typ_lst->msk_lnk_typ->id(view_link_types::DEFAULT)) {
            unset($vars[json_fields::PREDICATE]);
        }
        if ($this->description != null) {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }
        // priority is the json name of the order_nbr db field
        if ($this->order_nbr != null) {
            $vars[json_fields::PRIORITY] = $this->order_nbr;
        }
        // the export uses the code id of the style, because the database id can differ per pod
        if ($this->get_style_id() != null) {
            $vars[json_fields::STYLE] = $sys->typ_lst->msk_sty->code_id($this->get_style_id());
        }

        return $vars;
    }


    /*
     * sql write fields
     */

    /**
     * add the type fields to the list of all database fields that might be changed
     *
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge(
            parent::db_all_fields_link($sc_par_lst),
            [
                fields::FLD_DESCRIPTION,
                view_link_type::FLD_ID,
                self::FLD_ORDER,
                fields::FLD_STYLE,
            ],
            parent::db_fields_all_sandbox()
        );
    }

    /**
     * add the type field to the list of changed database fields with name, value and type
     *
     * @param term_view|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        term_view|db_object_seq_id $obj,
        user_message               $msg,
        sql_type_list              $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);

        if ($obj->description !== $this->description) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_DESCRIPTION,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_DESCRIPTION),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_DESCRIPTION,
                $this->description,
                sql_db::FLD_DESCRIPTION_SQL_TYP,
                $obj->description
            );
        }

        if ($obj->predicate_id() !== $this->predicate_id()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . view_link_type::FLD_ID,
                    $sys->typ_lst->cng_fld->id($table_id . view_link_type::FLD_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            if ($this->predicate_id() < 0) {
                $msg->add(msg_id::VIEW_LINK_TYPE_MISSING, [
                    msg_id::VAR_TYPE => $this->predicate_name(),
                    msg_id::VAR_NAME => $this->dsp_id()
                ]);
            }
            $lst->add_type_field(
                view_link_type::FLD_ID,
                type_object::FLD_NAME,
                $this->predicate_id(),
                $obj->predicate_id(),
                $sys->typ_lst->msk_lnk_typ);
        }

        if ($obj->order_nbr !== $this->order_nbr) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . self::FLD_ORDER,
                    $sys->typ_lst->cng_fld->id($table_id . self::FLD_ORDER),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                self::FLD_ORDER,
                $this->order_nbr,
                self::FLD_ORDER_SQL_TYP,
                $obj->order_nbr
            );
        }

        if ($obj->get_style_id() !== $this->get_style_id()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_STYLE,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_STYLE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_type_field(
                fields::FLD_STYLE,
                view_style::FLD_NAME,
                $this->get_style_id(),
                $obj->get_style_id(),
                $sys->typ_lst->msk_sty
            );
        }
        return $lst->merge($this->db_changed_sandbox_list($obj, $sc_par_lst));
    }


    /*
     * sql fields
     */

    /**
     * @return array with all fields names of this word object
     */
    protected function all_fields(): array
    {
        return array_merge(
            self::FLD_NAMES,
            self::FLD_NAMES_USR,
            self::FLD_NAMES_NUM_USR,
            array(user_db::FLD_ID));
    }


    /*
     * message
     */

    function message_from_invalid(user_message $msg): void
    {
        $msg->add(msg_id::MANDATORY_VIEW_IN_LINK_INVALID, [
            msg_id::VAR_VIEW_NAME => $this->get_view()?->dsp_id(),
            msg_id::VAR_NAME => $this->dsp_id(),
        ]);
    }

    function message_to_invalid(user_message $msg): void
    {
        $msg->add(msg_id::MANDATORY_TERM_IN_LINK_INVALID, [
            msg_id::VAR_TERM_NAME => $this->term()?->dsp_id(),
            msg_id::VAR_NAME => $this->dsp_id(),
        ]);
    }


    /*
     * debug
     */

    /**
     * @return string|null the name of the two linked objects e.g. for the change log
     */
    function name(): string|null
    {
        $result = null;

        if ($this->get_view() != null) {
            $result = $this->get_view()->name();
        }
        if ($this->term() != null) {
            // append, because the name of a link is the name of both linked objects
            $result .= ' to ' . $this->term()->name();
        }

        return $result;
    }

}
