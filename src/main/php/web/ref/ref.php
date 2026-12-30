<?php

/*

    web/ref/ref.php - the extension of the reference API objects to create ref base html code
    ---------------

    $ref is the suggested var name

    extends db_object because this is the only display object that does not have an explicit name but has a type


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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\web\ref;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::CONST . 'icons.php';
include_once html_paths::HTML . 'html_selector.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::TYPES . 'ref_type.php';
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::VIEW . 'view_list.php';
include_once html_paths::REF . 'source.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST_FIELDS . 'fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'ref_fields.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'ref_types.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED_TYPES . 'view_types.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\html_selector;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use DateTime;
use DateTimeInterface;
use DateTimeZone;

class ref extends sandbox
{

    /*
     * const
     */

    // crud views
    const string VIEW_ADD = views::REF_ADD;
    const string VIEW_EDIT = views::REF_EDIT;
    const string VIEW_DEL = views::REF_DEL;

    // curl message id
    const msg_id MSG_ADD = msg_id::REF_ADD;
    const msg_id MSG_EDIT = msg_id::REF_EDIT;
    const msg_id MSG_DEL = msg_id::REF_DEL;


    /*
     * object vars
     */

    private ?phrase $phr;
    private ?source $source = null;
    private ?string $url = null {
        set {
            $this->url = $value;
        }
    }
    private ?string $external_key = null {
        set {
            $this->external_key = $value;
        }
    } // maybe use field name instead
    private ?int $predicate_id;
    // the mouse over tooltip for the named object e.g. word, triple, formula, verb, view or component
    public ?string $description = null {
        set {
            $this->description = $value;
        }
    }
    // a cached number used for the default sorting and as an importance indicator of the reference
    public ?float $impact = null;
    // timestamp of the last successful update of the reference (as the api formatted text)
    public ?string $last_update = null;
    // the time of the last change of the external page that a refresh has read (as the api formatted text)
    public ?string $page_time = null;


    /*
     * construct and map
     */

    /**
     * the html display object are always filled base on the api message
     * @param string|null $api_json the api message to set all object vars
     */
    function __construct(?string $api_json = null)
    {
        $this->set_phrase();
        $this->set_predicate_id();
        parent::__construct($api_json);
    }

    /**
     * set the vars of this reference frontend object bases on the url array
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
            if (array_key_exists(url_var::PHRASE, $url_array) and is_numeric($url_array[url_var::PHRASE])) {
                $this->set_phrase_by_id((int)$url_array[url_var::PHRASE]);
            } else {
                $this->phr = null;
            }
            if (array_key_exists(url_var::SOURCE, $url_array) and is_numeric($url_array[url_var::SOURCE])) {
                $this->set_source_by_id((int)$url_array[url_var::SOURCE]);
            } else {
                $this->source = null;
            }
            if (array_key_exists(url_var::EXTERNAL_KEY, $url_array) and is_string($url_array[url_var::EXTERNAL_KEY])) {
                $this->external_key = $url_array[url_var::EXTERNAL_KEY];
            } else {
                $this->external_key = '';
            }
            if (array_key_exists(url_var::URL, $url_array) and is_string($url_array[url_var::URL])) {
                $this->url = $url_array[url_var::URL];
            } else {
                $this->url = null;
            }
            // the reference type has an own url var, because the generic url_var::TYPE cannot
            // be told apart from the type of the other objects (see type_lists::url_key_to_type_list)
            if (array_key_exists(url_var::REF_TYPE, $url_array) and is_numeric($url_array[url_var::REF_TYPE])) {
                $this->set_predicate_id((int)$url_array[url_var::REF_TYPE]);
            } else {
                $this->set_predicate_id();
            }
            if (array_key_exists(url_var::DESCRIPTION, $url_array) and is_string($url_array[url_var::DESCRIPTION])) {
                $this->description = $url_array[url_var::DESCRIPTION];
            } else {
                $this->description = null;
            }
        }
        return $msg;
    }

    /**
     * the url vars that url_mapper reads back for the user-editable fields of a reference;
     * the reference type is the predicate of this link, which has its own url var
     *
     * @return array db field name => url var key
     */
    function db_fld_to_url(): array
    {
        return [
            ref_fields::FLD_EX_KEY => url_var::EXTERNAL_KEY,
            // the type selector of the ref form posts the reference type url var, not the
            // generic type var, so the change preview and the undo link must use it too
            ref_fields::FLD_TYPE => url_var::REF_TYPE,
            ref_fields::FLD_SOURCE => url_var::SOURCE,
            fields::FLD_URL => url_var::URL,
            fields::FLD_DESCRIPTION => url_var::DESCRIPTION,
            fields::FLD_EXCLUDED => url_var::EXCLUDED,
            fields::FLD_SHARE => url_var::SHARE,
            fields::FLD_PROTECT => url_var::PROTECTION,
        ];
    }


    /*
     * set and get
     */

    /**
     * set the vars of this source frontend object bases on the api json array
     * because called from the constructor the null value must be set if the parameter is missing
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        parent::api_mapper($json_array, $msg);
        if (array_key_exists(json_fields::PHRASE_ID, $json_array) and is_numeric($json_array[json_fields::PHRASE_ID])) {
            $phr = new phrase();
            $wrd = new word();
            $phr->set_obj($wrd);
            $phr->set_id((int)$json_array[json_fields::PHRASE_ID]);
            $this->phr = $phr;
        } elseif (array_key_exists(json_fields::PHRASES, $json_array) and is_array($json_array[json_fields::PHRASES])) {
            $phr = new phrase();
            $phr_lst_json = $json_array[json_fields::PHRASES];
            if (count($phr_lst_json) > 1) {
                log_warning('reference ' . json_encode($json_array) . 'is not expected to have more than on phrase');
            } elseif (count($phr_lst_json) < 1) {
                log_warning('reference ' . json_encode($json_array) . 'is not expected to have no phrase');
            } elseif (is_array($phr_lst_json[0] ?? null)) {
                $phr = new phrase();
                $phr_json = $phr_lst_json[0];
                $phr->api_mapper($phr_json, $msg);
            }
            $this->phr = $phr;
        } else {
            $this->phr = null;
        }
        if (array_key_exists(json_fields::SOURCE, $json_array) and is_array($json_array[json_fields::SOURCE])) {
            // the nested source with the name is sent for a page request,
            // so the ref default page can link the source
            $src = new source();
            $src->api_mapper($json_array[json_fields::SOURCE], $msg);
            $this->source = $src;
        } elseif (array_key_exists(json_fields::SOURCE_ID, $json_array) and is_numeric($json_array[json_fields::SOURCE_ID])) {
            $this->set_source_by_id((int)$json_array[json_fields::SOURCE_ID]);
        } else {
            $this->source = null;
        }
        if (array_key_exists(json_fields::EXTERNAL_KEY, $json_array)) {
            $this->external_key = $json_array[json_fields::EXTERNAL_KEY];
        } else {
            $this->external_key = null;
        }
        if (array_key_exists(json_fields::URL, $json_array)) {
            $this->url = $json_array[json_fields::URL];
        } else {
            $this->url = null;
        }
        if (array_key_exists(json_fields::PREDICATE_ID, $json_array)) {
            $this->set_predicate_id($json_array[json_fields::PREDICATE_ID]);
        } else {
            $this->set_predicate_id();
        }
        if (array_key_exists(json_fields::DESCRIPTION, $json_array)) {
            $this->description = $json_array[json_fields::DESCRIPTION];
        } else {
            $this->description = null;
        }
        if (array_key_exists(json_fields::IMPACT, $json_array)) {
            $this->impact = $json_array[json_fields::IMPACT];
        } else {
            $this->impact = null;
        }
        if (array_key_exists(json_fields::LAST_UPDATE, $json_array)) {
            $this->last_update = $json_array[json_fields::LAST_UPDATE];
        } else {
            $this->last_update = null;
        }
        if (array_key_exists(json_fields::PAGE_TIME, $json_array)) {
            $this->page_time = $json_array[json_fields::PAGE_TIME];
        } else {
            $this->page_time = null;
        }
        return $msg->is_ok();
    }

    function name(): string|null
    {
        return $this->source_name() . ' ' . $this->external_key();
    }

    function set_phrase(?phrase $phr = null): void
    {
        $this->phr = $phr;
    }

    /**
     * @return phrase the phrase this external reference is linked to, or an empty phrase if it is
     *                not yet set e.g. for a new reference of an add form or a reference only known
     *                by its id like a back link in a test render (like db_object::phrase); a stored
     *                reference without a phrase is reported by api_mapper, not here
     */
    function phrase(): phrase
    {
        return $this->phr ?? new phrase();
    }

    private function set_phrase_by_id(int $id): void
    {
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
        $this->phr = $phr;
    }

    function source(): ?source
    {
        return $this->source;
    }

    function source_name(): ?string
    {
        return $this->source?->name();
    }

    private function set_source_by_id(int $id): void
    {
        $src = new source();
        $src->set_id($id);
        $this->source = $src;
    }

    /**
     * @return string the name of the reference type e.g. wikidata
     */
    function type_name(): string
    {
        global $ui_sys;
        return $ui_sys->typ_lst_cache->ref_typ->name($this->predicate_id());
    }

    /**
     * @return string the url of the reference type e.g. https://www.wikidata.org/wiki/
     */
    function type_url(): string
    {
        global $ui_sys;
        $ref_typ_lst = $ui_sys->typ_lst_cache->ref_typ;
        return $ref_typ_lst->url($this->predicate_id());
    }

    /**
     * TODO Prio 2 either this or predicate_id should be deprecated
     * @return int|null the database id of the type
     */
    function type_id(user_message $msg): ?int
    {
        return $this->predicate_id;
    }

    function used_url(): string
    {
        if ($this->url() != null) {
            return $this->url();
        } else {
            return $this->type_url();
        }
    }

    function external_key(): ?string
    {
        return $this->external_key;
    }

    /**
     * @param string|null $key the id of the referenced object in the external system e.g. "Q72" for wikidata
     */
    function set_external_key(?string $key): void
    {
        $this->external_key = $key;
    }

    function url(): ?string
    {
        return $this->url;
    }

    /**
     * @param user_message $msg to report a page time that the backend has not sent in the api format
     * @return string the time of the external page in the time zone of the pod and the format of the frontend config, empty if not known
     */
    function page_time_text(user_message $msg): string
    {
        global $ui_sys;
        $result = '';
        if ($this->page_time != null) {
            $time = DateTime::createFromFormat(DateTimeInterface::ATOM, $this->page_time);
            if ($time === false) {
                log_err_msg_ui('the page time "' . $this->page_time . '" of ' . $this->dsp_id()
                    . ' is not in the api format ' . DateTimeInterface::ATOM, $msg);
            } else {
                $time->setTimezone(new DateTimeZone(date_default_timezone_get()));
                $result = $time->format($ui_sys->cfg->date_time_format());
            }
        }
        return $result;
    }

    function set_predicate_id(?int $type_id = null): void
    {
        $this->predicate_id = $type_id;
    }

    function predicate_id(): ?int
    {
        return $this->predicate_id;
    }

    /**
     * @return string the display value of the tooltip where null is an empty string
     */
    function get_description(): string
    {
        if ($this->description == null) {
            return '';
        } else {
            return $this->description;
        }
    }


    /*
     * api
     */

    /**
     * load the reference by id AND ask the backend to include the names of the linked phrase
     * and of the source, which the ref default page shows as links (see the incl_related
     * emit of the backend cfg/ref/ref::api_json_array)
     *
     * @param int|string $id the database id of the reference to load
     * @param int $usr_id the id of the session user to load the object for, 0 for the default
     * @return bool true on a successful load (mirrors load_by_id)
     */
    function load_by_id_with_related(int|string $id, user_message $msg, int $usr_id = 0): bool
    {
        return $this->load_by_id($id, $msg, [url_var::INCL_RELATED => url_var::TRUE], $usr_id);
    }

    /**
     * @return array parent url array extended with the fields of this reference that url_mapper reads
     *               back (see db_fld_to_url), e.g. to open the edit form of the reference
     */
    function to_url_array(user_message $msg): array
    {
        $url_array = parent::to_url_array($msg);
        $url_array[url_var::PHRASE] = $this->phr?->id();
        $url_array[url_var::EXTERNAL_KEY] = $this->external_key();
        // the reference type url var, because that is what the ref form posts and what
        // db_fld_to_url names, so a page url and a form submit carry the type under one key
        $url_array[url_var::REF_TYPE] = $this->predicate_id();
        $url_array[url_var::SOURCE] = $this->source?->id();
        $url_array[url_var::URL] = $this->url();
        $url_array[url_var::DESCRIPTION] = $this->get_description();
        return array_filter($url_array, fn($val) => !is_null($val) && $val !== '');
    }

    /**
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = parent::api_array($typ_lst, $msg);
        $vars[json_fields::PHRASE_ID] = $this->phr?->id();
        $vars[json_fields::SOURCE_ID] = $this->source?->id();
        $vars[json_fields::URL] = $this->url();
        $vars[json_fields::EXTERNAL_KEY] = $this->external_key();
        $vars[json_fields::PREDICATE_ID] = $this->predicate_id();
        // the stored description, because get_description() shows null as an empty description
        $vars[json_fields::DESCRIPTION] = $this->description;
        return $this->api_array_set($vars);
    }


    /*
     * base
     */

    /**
     * @returns string simply the ref name, but later with mouse over that shows the description
     */
    function name_tip(): string
    {
        // escape the user-controlled external key and the type name: the name_tip base contract
        // returns html-safe output, so a generic caller rendering it would be stored xss otherwise
        $result = htmlspecialchars($this->type_name(), ENT_QUOTES) . ' '
            . htmlspecialchars($this->external_key() ?? '', ENT_QUOTES);
        if ($this->last_update != null) {
            $result .= ', last update ' . htmlspecialchars($this->last_update, ENT_QUOTES);
        }
        if ($this->impact != null) {
            $result .= ', impact ' . $this->impact;
        }
        return $result;
    }

    /**
     * @returns string simply the ref name, but later with mouse over that shows the description
     */
    function name_link(): string
    {
        $html = new html_base();
        $url = $this->used_url();
        if ($url != null) {
            $name = $html->url_ex(
                $url,
                $this->external_key() ?? '',
                $this->type_name(),
                $this->get_description()
            );
            // the edit icon follows the refresh icon so the user can correct e.g. the external key
            return $name . ' ' . $this->refresh_link($html) . ' ' . $this->edit_icon_link();
        } else {
            return 'ERROR: url is null';
        }
    }

    /**
     * @param html_base $html the html creator passed in to avoid creating it twice
     * @returns string the html code of the refresh icon behind the reference name
     */
    private function refresh_link(html_base $html): string
    {
        if ($this->is_type(ref_types::WIKIPEDIA)) {
            $result = $this->wikipedia_refresh_link($html);
        } elseif ($this->is_type(ref_types::WIKIDATA)) {
            $result = $this->wikidata_refresh_link($html);
        } else {
            $result = $this->refresh_job_link($html);
        }
        return $result;
    }

    /**
     * the refresh icon of a wikipedia reference opens one confirm page of the description and of the
     * added or changed wikidata reference of the wikipedia page (see phrase::confirm_url_of_refresh)
     * @param html_base $html the html creator passed in to avoid creating it twice
     * @returns string the html code of the refresh icon, grey for a user without login
     */
    private function wikipedia_refresh_link(html_base $html): string
    {
        global $mtr;
        $phr = $this->phrase();
        $refresh = url_var::REFRESH . '=' . url_var::REFRESH_WIKIPEDIA;
        $url = $html->url_back($phr->edit_view_id(), $phr->obj_id() ?? 0, [], $refresh);
        return $html->change_icon($url, icons::REFRESH, $mtr->txt(msg_id::WIKIPEDIA_REFRESH));
    }

    /**
     * the refresh icon of a wikidata reference opens the preview of the values that wikidata would add to the
     * phrase, which writes nothing before the user has confirmed it (see frontend::url_with_wikidata_refresh)
     * @param html_base $html the html creator passed in to avoid creating it twice
     * @returns string the html code of the refresh icon, grey for a user without login
     */
    private function wikidata_refresh_link(html_base $html): string
    {
        global $mtr;
        $phr = $this->phrase();
        $refresh = url_var::REFRESH . '=' . url_var::REFRESH_WIKIDATA;
        $url = $html->url_back($phr->edit_view_id(), $phr->obj_id() ?? 0, [], $refresh);
        return $html->change_icon($url, icons::REFRESH, $mtr->txt(msg_id::WIKIDATA_REFRESH));
    }

    /**
     * a refresh icon shown behind every reference name (e.g. in the reference list of the
     * default word view) that links to a job which reloads the referenced data from the source
     * @param html_base $html the html creator passed in to avoid creating it twice
     * @returns string the html code of the refresh icon with the link to the job creation
     */
    private function refresh_job_link(html_base $html): string
    {
        global $mtr;
        // TODO Prio 2 point to the dedicated refresh-job creation once that job and its view exist;
        //      for now the link only opens the async job view and does not yet create a real job
        $url = $html->url_back(views::JOB_ASYNC, $this->id());
        $icon = '<' . html_base::I . ' ' . html_base::CLASS_HTML . '="' . icons::REFRESH . '"></' . html_base::I . '>';
        // reuse the small inline icon style of the page title edit icon so the refresh icon
        // is shown in a reduced size on the same line as the reference name
        return $html->ref($url, $icon, $mtr->txt(msg_id::RELOAD), styles::HEADING_ICON_INLINE, true);
    }


    /*
     * info
     */

    function has_phrase(phrase $phr): bool
    {
        $result = false;
        if ($this->phr != null and $this->phr->id() == $phr->id()) {
            $result = true;
        }
        return $result;
    }

    /**
     * @param string $code_id the code id of a reference type e.g. ref_types::WIKIPEDIA
     * @return bool true if this reference has the given type
     */
    function is_type(string $code_id): bool
    {
        global $ui_sys;
        $type_id = $ui_sys->typ_lst_cache->ref_typ->id($code_id);
        return $this->predicate_id() == $type_id;
    }


    /*
     * select
     */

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
        if ($phr_lst == null) {
            $phr_lst = new phrase_list();
        }
        return $phr_lst->selector($form, $selected, $name, $label_id, $style, html_selector::TYPE_DATALIST);
    }

    /**
     * @param string $form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string
     */
    public function ref_type_selector(string $form, ?type_lists $typ_lst): string
    {
        global $ui_sys;
        // fall back to the frontend request cache if the caller has no type list
        if ($typ_lst == null) {
            log_err('type list cache missing, falling back to the request cache');
            $typ_lst = $ui_sys->typ_lst_cache;
        }
        return $this->type_selector_with_pre($typ_lst->ref_typ, $form, $this->predicate_id());
    }

    /**
     * @param string $form
     * @param user_message $msg with the requesting user for whom the sources are selected
     * @param string $pattern
     * @param source_list|null $src_lst the frontend cache with the configuration, the preloaded source and the cached objects
     * @param bool $test_mode true to offer only the cached sources, because a snapshot is created without a backend call
     * @return string
     */
    function source_selector(string $form, user_message $msg, string $pattern, ?source_list $src_lst, bool $test_mode = false): string
    {
        $src_lst = $src_lst ?? new source_list();
        $src_lst->load_for_selector($pattern, $msg, $test_mode);
        // the selected entry is the source of this reference, not the reference itself
        $selected = $this->source?->id() ?? 0;
        $sel_html = $src_lst->selector($form, $selected, url_var::SOURCE, msg_id::FORM_SELECT_SOURCE);
        // the source is part of db_fld_to_url, so the confirm view needs the opening source as pre value
        return $this->add_pre_value($sel_html, url_var::SOURCE, (string)$selected);
    }


    /*
     * select
     */

    /**
     * create the HTML code to select a view usable for a source
     * @param string $form the name of the html form
     * @param view_list $msk_lst with all suggested views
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
        $msk_lst = $msk_lst->only_type(view_types::REF, $msg);
        return $msk_lst->selector($form, $view_id, $name, $msg_id);
    }

    /**
     * @return string that best describes this object
     */
    function display(): string
    {
        return $this->name();
    }

}
