<?php

/*

    web/sandbox/sandbox_value.php - the superclass for the html frontend of value sandbox objects
    -----------------------------

    This superclass should be used by the classes value_dsp, result_dsp, ...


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

namespace Zukunft\ZukunftCom\main\php\web\sandbox;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::GROUP . 'group.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'html_selector.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_ENUM . 'value_types.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';

use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\html_selector;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use DateTime;
use DateTimeInterface;

class sandbox_value extends sandbox
{

    // put before the group id in the html id of a number (see html_id), a result has its own
    const string HTML_ID_PREFIX = 'val-';
    // the format of a time value in a form field and in the api message to the backend
    const string TIME_FORMAT = DateTimeInterface::ATOM;
    // the key of the date text in the json of a DateTime object
    const string JSON_DATETIME_DATE = 'date';
    // between a number and its unit symbol e.g. "49 %"
    const string UNIT_SEPARATOR = ' ';
    // the unit of a number field that shows a stored ratio in percent e.g. 35 for 0.35
    const string UNIT_PERCENT = '%';
    // the grey superscript behind a number that shows how the number has been found
    // TODO Prio 3 move the config.yaml
    const string QUALITY_MARK_ASSUMED = 'a';
    const string QUALITY_MARK_NO_SOURCE = '-';
    const string QUALITY_MARK_PEER_REVIEWED = '+';
    // the note behind a converted number, whose description names the conversion (see note_mark)
    const string QUALITY_MARK_CONVERTED = 'n';

    /*
     * object vars
     */

    public group $grp {
        get {
            return $this->grp;
        }
        set(group $value) {
            $this->grp = $value;
        }
    } // the phrase group with the list of words and triples (not the source words and triples)
    public ?float $number = null {
        set {
            $this->number = $value;
        }
    } // the number calculated by the system

    // the time when this value or result has been updated by the user or a calculation job,
    // sent by the api for a page request so that the default page can show it
    public ?DateTime $last_update = null;
    private ?string $text_value = null {
        set {
            $this->text_value = $value;
        }
    } // a text value that is not expected to be included in selections
    private ?DateTime $time_value = null {
        set {
            $this->time_value = $value;
        }
    } // a time value
    public ?string $geo_value = null {
        set {
            $this->geo_value = $value;
        }
    } // a geolocation value e.g. '47.263179, 8.684730'

    // true if the user has done no personal overwrites which is the default case
    private bool $is_std = true;
    // true if an admin saves the value as the default of all users and not as the own overwrite
    public bool $set_default = false;


    /*
     * construct and map
     */

    /**
     * the html display object are always filled base on the api message
     * @param string|null $api_json the api message to set all object vars
     */
    function __construct(?string $api_json = null)
    {
        $this->grp = new group();
        parent::__construct($api_json);
    }

    /**
     * set the vars of this value frontend object bases on the url array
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
        // even if the value is added set already the id if possible because if might contain the phrase list
        if ($this->url_is_add_action($url_array)) {
            if (array_key_exists(url_var::ID, $url_array)) {
                $this->set_id($url_array[url_var::ID]);
            }
        }
        // the other normal fields, which depend on the parent mapping, not on an unrelated earlier error
        if ($map_msg->is_ok()) {
            if (array_key_exists(url_var::PHRASE_LIST, $url_array)) {
                $id_lst = explode(',', $url_array[url_var::PHRASE_LIST]);
                if (count($id_lst) > 0) {
                    $this->set_phrases_by_is_list($id_lst, $msg, $dto);
                }
            }
            // the name that the user has given to the group of the value
            if (array_key_exists(url_var::GROUP_NAME, $url_array)) {
                $this->grp->set_name($url_array[url_var::GROUP_NAME]);
            }
            // the description of the value, which is the description of its group
            if (array_key_exists(url_var::DESCRIPTION, $url_array)) {
                $this->grp->set_description($url_array[url_var::DESCRIPTION]);
            }
            if (array_key_exists(url_var::NUMERIC_VALUE, $url_array)) {
                $number = $url_array[url_var::NUMERIC_VALUE];
                // a typed text would fatal on the float property, so it is reported instead
                if (is_numeric($number)) {
                    $this->number = (float)$number;
                } elseif ($number != null) {
                    $msg->add(msg_id::URL_VALUE_NOT_NUMERIC, [msg_id::VAR_VALUE => $number]);
                }
            }
            if (array_key_exists(url_var::VALUE_TEXT, $url_array)) {
                $this->text_value = $url_array[url_var::VALUE_TEXT];
            }
            if (array_key_exists(url_var::VALUE_TIME, $url_array)) {
                $this->time_value = $this->time_from_text($url_array[url_var::VALUE_TIME]);
            }
            if (array_key_exists(url_var::VALUE_GEO, $url_array)) {
                $this->geo_value = $url_array[url_var::VALUE_GEO];
            }
            // only the request, the backend save checks if the user is an admin
            $this->set_default = (($url_array[url_var::SET_DEFAULT] ?? '') == url_var::TRUE);
        }
        return $msg;
    }


    /*
     * set and get
     */

    function set_is_std(bool $is_std = true): void
    {
        $this->is_std = $is_std;
    }

    function number(): ?float
    {
        return $this->number;
    }

    function text_value(): ?string
    {
        return $this->text_value;
    }

    function time_value(): ?DateTime
    {
        return $this->time_value;
    }

    function geo_value(): ?string
    {
        return $this->geo_value;
    }

    /**
     * @param string|array|null $time the time as text or as the json of a DateTime object of the backend
     * @return DateTime|null the time or null if no time is given
     */
    private function time_from_text(string|array|null $time): ?DateTime
    {
        $result = null;
        $text = $time;
        if (is_array($time)) {
            $text = $time[self::JSON_DATETIME_DATE] ?? null;
        }
        if ($text != null and $text != '') {
            $lib = new library();
            $result = $lib->get_datetime($text, $this->dsp_id(), 'value time mapper');
        }
        return $result;
    }

    /**
     * @return bool false if the loaded value is user-specific
     */
    function is_std(): bool
    {
        return $this->is_std;
    }

    /**
     * set the phrase list based on the given id list
     * @param array $id_lst with the all phrase ids for the unique identification of this value
     * @param user_message $msg to report an id that is not a number e.g. from a changed url
     * @param data_object|null $dto the request cache with the names of the phrases, which the url does not carry
     * @return void
     */
    function set_phrases_by_is_list(array $id_lst, user_message $msg, ?data_object $dto = null): void
    {
        foreach ($id_lst as $id) {
            // a text would fatal on the int id, so it is reported and skipped; an empty list is normal
            if (filter_var($id, FILTER_VALIDATE_INT) !== false) {
                $phr = new phrase();
                $phr->set_id((int)$id);
                // a phrase of the cache has the name, so that e.g. the form title can show it
                if ($dto != null) {
                    $phr = $dto->phr_lst->cached_phrase($phr);
                }
                $this->grp->add($phr);
            } elseif ($id != '') {
                $msg->add(msg_id::URL_VALUE_NOT_NUMERIC, [msg_id::VAR_VALUE => $id]);
            }
        }
    }

    /**
     * @return bool true if the phrases of the value are loaded with their names, so they can be shown as links
     *              e.g. in the form title; a value filled from the url only carries the phrase ids
     */
    function has_named_phrases(): bool
    {
        $result = !$this->phr_lst()->is_empty();
        foreach ($this->phr_lst()->lst() as $phr) {
            if ($phr->name() == '') {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * @returns phrase_list the list of phrases as an object
     */
    function phr_lst(): phrase_list
    {
        return $this->grp->phr_lst();
    }


    /**
     * set the phrases of this value that a list answer names only once (see ListBase::api_mapper_with_phrases)
     * @param array $phr_of_fld the phrase objects by json field e.g. json_fields::PHRASES, which are shared with other values
     * @return void
     */
    function set_phrases_of_fields(array $phr_of_fld): void
    {
        if (array_key_exists(json_fields::PHRASES, $phr_of_fld)) {
            $this->grp->set_lst($phr_of_fld[json_fields::PHRASES]);
        }
    }

    /**
     * set the vars of this base object on the api json array
     * @param array $json_array an api json message
     * @param user_message $msg OK or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        parent::api_mapper($json_array, $msg);

        if (array_key_exists(json_fields::ID, $json_array)) {
            $this->set_id($json_array[json_fields::ID]);
        } else {
            $this->set_id(0);
            $msg->add_error_text('Mandatory field id missing in API JSON ' . json_encode($json_array));
        }
        if (array_key_exists(json_fields::NUMBER, $json_array)) {
            $this->number = $json_array[json_fields::NUMBER];
        } elseif (array_key_exists(json_fields::TEXT_VALUE, $json_array)) {
            $this->text_value = $json_array[json_fields::TEXT_VALUE];
        } elseif (array_key_exists(json_fields::TIME_VALUE, $json_array)) {
            $this->time_value = $this->time_from_text($json_array[json_fields::TIME_VALUE]);
        } elseif (array_key_exists(json_fields::GEO_VALUE, $json_array)) {
            $this->geo_value = $json_array[json_fields::GEO_VALUE];
        } else {
            $this->number = null;
        }
        if (array_key_exists(json_fields::IS_STD, $json_array)) {
            $this->set_is_std($json_array[json_fields::IS_STD]);
        } else {
            $this->set_is_std();
        }
        $this->grp = new group();
        if (array_key_exists(json_fields::PHRASES, $json_array)) {
            $this->grp->api_mapper($json_array[json_fields::PHRASES], $msg);
        } else {
            $msg->add_error_text('Mandatory field phrase group missing in API JSON ' . json_encode($json_array));
        }
        if (array_key_exists(json_fields::LAST_UPDATE, $json_array)) {
            $lib = new library();
            $this->last_update = $lib->get_datetime(
                $json_array[json_fields::LAST_UPDATE], $this->dsp_id(), 'value api mapping');
        }
        return $msg->is_ok();
    }


    /*
     * load
     */

    /**
     * load the names of the phrases that the url gives only by their id e.g. the preset phrase of the add value view,
     * so that the title and the tooltips of the page name the value like its form (see ui_select::phrases_by_ids)
     *
     * @param user_message $msg with the requesting user and to report an id that names no phrase
     * @return void
     */
    function load_missing_phrase_names(user_message $msg): void
    {
        $phr_lst = $this->phr_lst();
        if (!$phr_lst->is_empty() and !$this->has_named_phrases()) {
            $found = new phrase_list();
            $found->load_by_ids($phr_lst->id_lst(), $msg);
            $lst = [];
            foreach ($phr_lst->lst() as $phr) {
                $named = $found->cached_phrase($phr);
                // like the load of a single object, e.g. for a phrase that has been deleted since the url was created
                if ($named->name() == '') {
                    $msg->add_finding_with_vars(msg_id::OBJECT_NOT_FOUND, [
                        msg_id::VAR_CLASS_NAME => library::class_to_name_translated(phrase::class),
                        msg_id::VAR_ID => $phr->id(),
                    ]);
                }
                $lst[] = $named;
            }
            $this->grp->set_lst($lst);
        }
    }


    /*
     * select
     */

    /**
     * create the html code to select the value type (number, text, time, geo)
     * overrides db_object::value_type_selector so that form_value_type returns a real selector for value and result objects
     * the value class itself has no type_id; the choices come from the shared value_types enum
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache (unused for values; kept for signature compatibility)
     * @return string the html code to select the value type
     */
    public function value_type_selector(string $form, ?type_lists $typ_lst): string
    {
        $sel = new html_selector();
        $sel->lst = value_types::selector_list();
        $sel->name = url_var::TYPE;
        $sel->form = $form;
        $sel->selected = value_types::NUMBER->value;
        $sel->label_id = msg_id::FORM_SELECT_VALUE_TYPE;
        $sel->style = view_styles::COL_SM_4;
        $sel->type = html_selector::TYPE_SELECT;
        return $sel->display();
    }


    /*
     * display
     */

    /**
     * the impact of a value or a result is the highest impact of the phrases it is assigned to
     * so that the most relevant numbers (e.g. of the highest ranked phrase) are shown first
     * @return float the system calculated impact used to sort the numbers
     */
    function impact(): float
    {
        return $this->grp->phr_lst()->max_impact();
    }

    /**
     * @return string the html id of the number e.g. "val-5-0M-06+", so that a calculator page names
     *                the value of a cell or a field by its group id and a value and a result with
     *                the same group id stay apart
     */
    function html_id(): string
    {
        return static::HTML_ID_PREFIX . $this->id();
    }

    /**
     * the values or results in the preferred order (docs/llm/frontend.md): the bigger impact
     * first, then within the same unit the bigger number, then by name; the unit is part of the
     * order, so that two numbers are only compared if they have the same unit and the order stays
     * the same for every compare; the name is never the group id, which shifts between database rebuilds
     *
     * @param sandbox_value[] $lst the values or results to sort
     * @param user_message $msg to report a problem of the phrase types that name the unit
     * @return sandbox_value[] the values or results sorted
     */
    static function sorted(array $lst, user_message $msg): array
    {
        // the keys of each number are created once and not in each compare
        $impact = [];
        $unit = [];
        $name = [];
        foreach ($lst as $val) {
            $impact[spl_object_id($val)] = $val->impact();
            $unit[spl_object_id($val)] = $val->unit_key($msg);
            $name[spl_object_id($val)] = $val->name_key();
        }
        usort($lst, fn(sandbox_value $a, sandbox_value $b) => $impact[spl_object_id($b)] <=> $impact[spl_object_id($a)]
            ?: strcmp($unit[spl_object_id($a)], $unit[spl_object_id($b)])
                ?: $b->number() <=> $a->number()
                    ?: strcmp($name[spl_object_id($a)], $name[spl_object_id($b)]));
        return $lst;
    }

    /**
     * @param user_message $msg to report a problem of the phrase types
     * @return string the names of the unit, scaling and percent phrases of the number in alphabetic order
     */
    function unit_key(user_message $msg): string
    {
        $names = [];
        foreach ($this->grp->phr_lst()->lst() as $phr) {
            if ($phr->is_measure($msg) or $phr->is_scaling($msg) or $phr->is_percent($msg)) {
                $names[] = $phr->name();
            }
        }
        sort($names, SORT_STRING);
        return implode(', ', $names);
    }

    /**
     * @return string the phrase names of the number in alphabetic order, because the order of the
     *                phrases in a group follows their database id
     */
    function name_key(): string
    {
        $names = $this->grp->phr_lst()->names();
        sort($names, SORT_STRING);
        return implode(', ', $names);
    }

    /**
     * to select a value or a result by a phrase
     * @param phrase $phr the phrase to select the number
     * @param user_message $msg to report a problem of reading a phrase type
     * @return bool true if the number is related to the given phrase or to a phrase of its type
     */
    function has_phrase(phrase $phr, user_message $msg): bool
    {
        $result = false;
        foreach ($this->grp->phr_lst()->lst() as $val_phr) {
            if ($val_phr->is_same($phr)) {
                $result = true;
            } elseif ($val_phr->is_type_phrase($phr, $msg)) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * the number of a value or of a result as display-ready html, so that a table cell shows
     * a calculated number in the same format as a measured one e.g. "-32%" for a percent result
     *
     * a text, a time or a geo value is escaped here, because the callers emit the result
     * without escaping it again (see value_edit)
     *
     * @param user_message $msg to report a problem while formatting the number
     * @return string the html code of the number, the text, the time or the geo value
     */
    function value(user_message $msg): string
    {
        global $ui_sys;
        $html = new html_base();
        if ($this->number() !== null) {
            $result = $this->val_formatted($msg);
        } elseif ($this->text_value() !== null) {
            $result = $html->esc($this->text_value());
        } elseif ($this->time_value() !== null) {
            // a DateTime cannot be escaped, so it is formatted before, which also applies the
            // date format that the user has configured
            $result = $html->esc(date_format($this->time_value(), $ui_sys->cfg->date_time_format()));
        } elseif ($this->geo_value() !== null) {
            $result = $html->esc($this->geo_value());
        } else {
            $result = '';
        }
        return $result;
    }

    /**
     * the number as a link to the page of the value or of the result followed by its quality
     * mark, so that a table cell leads to the number itself and a result to the formula that
     * has calculated it, unless a calculator explains the number
     *
     * @param user_message $msg to report a problem while formatting the number
     * @param array $url_arr with the url vars of the calling page for the back link
     * @param array $calc_refines per phrase id of a calculator its view and the phrases that it refines (phrase_list::calculator_refines), [] for the page of the number
     * @return string the html code of the linked number with its quality mark
     */
    function value_edit(user_message $msg, array $url_arr = [], array $calc_refines = []): string
    {
        return $this->value_edit_link($msg, $url_arr, $calc_refines, $this->quality_mark());
    }

    /**
     * the number as a link to the calculator that explains it or else to its page, without the
     * quality mark e.g. for a variance bound,
     * which has the quality of its centre value, so that the mark is shown only once behind
     * the centre value (see value_list::cell); not named value_link, because value::value_link
     * links the class name page and would overwrite it
     *
     * @param user_message $msg to report a problem while formatting the number
     * @param array $url_arr with the url vars of the calling page for the back link
     * @param array $calc_refines per phrase id of a calculator its view and the phrases that it refines (phrase_list::calculator_refines), so that the number opens the calculator that explains it best, [] for the page of the number
     * @param string $mark_html the quality mark behind the number, '' for none
     * @return string the html code of the linked number
     */
    function value_edit_link(user_message $msg, array $url_arr = [], array $calc_refines = [], string $mark_html = ''): string
    {
        $html = new html_base();
        $txt = $this->value($msg);
        $behind = $mark_html;
        $url = $this->phr_lst()->calculator_url($calc_refines, $url_arr);
        if ($url == '') {
            $url = $html->url_back($this->default_view_code_id(), $this->id(), $url_arr);
        } else {
            // the mark is inside the link, so that a click on any part of the number opens the calculator
            $txt .= $mark_html;
            $behind = '';
        }
        // value() already returns escaped/safe html and the mark is html, so ref() must not escape it again
        return $html->ref($url, $txt, $this->link_title(), '', true) . $behind;
    }

    /**
     * the tooltip of the link to the number, so that each number of a table cell explains itself:
     * the value overwrites it with its source and the result with the formula that has calculated it;
     * a number without one shows the title of the table cell e.g. "assumed, confidence 20 %"
     *
     * @return string the tooltip of the link to the number, empty for no tooltip
     */
    protected function link_title(): string
    {
        return '';
    }

    /**
     * the grey superscript behind the number that shows how the number has been found, with the
     * explanation as the tooltip, so that the value quality phrase is not named before the number
     * (see phrase_link_list): "a" for an assumed number, "-" for a number without its source and
     * "+" for a number taken from a peer reviewed study; an assumed number has no source on
     * purpose, so its "a" says more than the "-", and a missing source makes a peer review claim
     * unverifiable, so the "-" wins over the "+"
     *
     * @return string the html code of the mark, empty if the number has none of the three marks
     */
    function quality_mark(): string
    {
        // TODO Prio 2 check by code_id (see docs/llm/pending_prio_2.md)
        $names = $this->grp->phr_lst()->names();
        $result = '';
        if (in_array(words::ASSUMED, $names)) {
            $result = $this->quality_sup(self::QUALITY_MARK_ASSUMED, msg_id::QUALITY_MARK_ASSUMED);
        } elseif ($this->is_source_missing()) {
            $result = $this->quality_sup(self::QUALITY_MARK_NO_SOURCE, msg_id::QUALITY_MARK_NO_SOURCE);
        } elseif (in_array(triples::PEER_REVIEWED, $names)) {
            $result = $this->quality_sup(self::QUALITY_MARK_PEER_REVIEWED, msg_id::QUALITY_MARK_PEER_REVIEWED);
        }
        // the note is added to the quality, because e.g. an assumed number can also be converted
        return $result . $this->note_mark();
    }

    /**
     * a number in another unit, currency or price base than the other numbers of the page e.g. the value of a
     * statistical life in USD of 2022 at purchasing power parities, has the word "converted" and its description
     * names the conversion
     *
     * @return string the html code of the note "n" as a grey superscript with the description as the tooltip or an
     *                empty text if the number is not converted
     */
    function note_mark(): string
    {
        $html = new html_base();
        $result = '';
        if (in_array(words::CONVERTED, $this->grp->phr_lst()->names())) {
            $result = $html->sup($html->span(self::QUALITY_MARK_CONVERTED, styles::STYLE_GREY, $this->note_tooltip()));
        }
        return $result;
    }

    /**
     * @return string the description of the number, which names the conversion, or the general explanation of the
     *                note if the number has no description
     */
    private function note_tooltip(): string
    {
        // the description of a value is the description of its group, also for a result
        $result = $this->grp->get_description();
        if ($result == '') {
            $result = msg_id::QUALITY_MARK_CONVERTED->text();
        }
        return $result;
    }

    /**
     * @param string $mark the mark char e.g. "a" for assumed
     * @param msg_id $tooltip the explanation of the mark shown as the tooltip
     * @return string the html code of the mark as a grey superscript with the tooltip
     */
    private function quality_sup(string $mark, msg_id $tooltip): string
    {
        $html = new html_base();
        return $html->sup($html->span($mark, styles::STYLE_GREY, $tooltip->text()));
    }

    /**
     * a result is calculated by a formula, so it has no source to miss; the value overwrites it
     *
     * @return bool true if the number should name a source, but does not
     */
    protected function is_source_missing(): bool
    {
        return false;
    }

    /**
     * the page that shows the number on its own, overwritten by the result, which has its own
     * page; the class to view map of view_list::default_id cannot be used here, because
     * including the view list would close the circle value -> sandbox_value -> view_list -> value
     *
     * @return string the code id of the default page of a value
     */
    protected function default_view_code_id(): string
    {
        return views::VALUE;
    }

    /**
     * the phrases of this number as links followed by the number itself, which is the page title
     * of a value and of a result (see system_form::title_value); the value overwrites it, because
     * it can also show a text, a time or a geo value and marks a user value
     *
     * @param user_message $msg to report a problem while formatting the number
     * @param phrase_list|null $phr_lst_exclude the phrases already shown in the context e.g. a table header
     * @param string $sep the separator between the phrase links and the number
     * @return string the html code of the phrase links with the number
     */
    function name_link(user_message $msg, ?phrase_list $phr_lst_exclude = null, string $sep = ' '): string
    {
        $html = new html_base();
        $num_grey = $html->span($this->val_formatted($msg), styles::STYLE_GREY) . $this->quality_mark();
        return $this->phrase_link_list($msg, $phr_lst_exclude) . $sep . $num_grey . $this->number_symbols($msg);
    }

    /**
     * the phrases of this number as links, without the phrases already shown in the context,
     * without the phrases that are shown as a symbol behind the number (see number_symbols) and
     * without the value quality phrases, which are shown as a mark behind it (see quality_mark)
     *
     * @param phrase_list|null $phr_lst_exclude the phrases already shown in the context e.g. a table header
     * @return string the html code of the phrase links
     */
    function phrase_link_list(user_message $msg, ?phrase_list $phr_lst_exclude = null): string
    {
        $exclude = new phrase_list();
        if ($phr_lst_exclude != null) {
            $exclude->merge($phr_lst_exclude, $msg);
        }
        $exclude->merge($this->grp->phr_lst()->symbol_phrases($msg), $msg);
        $exclude->merge($this->grp->phr_lst()->value_quality_phrases($msg), $msg);
        return $this->grp->phrase_link_list($exclude);
    }

    /**
     * the time phrase (e.g. "2022 (year)") of this number used by the "most relevant" list to
     * group and to sort the numbers with a time newest first; a number has at most one time phrase
     *
     * @return phrase|null the first time phrase of the group or null if the number has no time
     */
    function time_phrase(user_message $msg): ?phrase
    {
        $result = null;
        foreach ($this->grp->phr_lst()->lst() as $phr) {
            if ($result == null and $phr->is_time($msg)) {
                $result = $phr;
            }
        }
        return $result;
    }

    /**
     * the name of this number in the browser tab title: only the phrase that the page heading
     * names first (see phrase_link_list), because a tab title must stay short, while the heading
     * links all phrases
     *
     * @param user_message $msg to report a problem of reading the symbol of a phrase
     * @return string the name of the most relevant phrase, or the name of the number if no phrase has a name
     */
    function title_name(user_message $msg): string
    {
        $result = '';
        // a copy, because the sort must not change the phrase order of the number
        $phr_lst = clone $this->grp->phr_lst();
        $phr_lst->remove($phr_lst->symbol_phrases($msg));
        $phr_lst->sort_by_impact();
        foreach ($phr_lst->lst() as $phr) {
            if ($result == '' and $phr->name() != '') {
                $result = $phr->name();
            }
        }
        if ($result == '') {
            $result = $this->name() ?? '';
        }
        return $result;
    }

    /**
     * the symbol of every phrase of this number that is shown behind the number instead of being
     * named with the other phrases, e.g. the "x" of a factor (see phrase::number_symbol)
     *
     * @return string the html code of the symbol links, empty if no phrase of the number has one
     */
    function number_symbols(user_message $msg): string
    {
        return $this->grp->phr_lst()->symbol_links($msg);
    }

    /**
     * @returns string the html code to display the value with reference links
     * TODO Prio 3 create a popup with the details e.g. the values of other users
     */
    function value_linked(): string
    {
        return (string)($this->number ?? '');
    }

    /**
     * depending on the word list format the numeric value
     * format the value for on screen display
     * similar to the corresponding function in the "result" class
     * @returns string the html text with the formatted value
     */
    function val_formatted(user_message $msg): string
    {
        global $ui_sys;
        $cfg = $ui_sys->cfg;
        $result = '';

        // TODO Prio 1 check that the phrases are set

        if (!$this->is_null()) {
            if ($this->is_percent($msg)) {
                $result = (string)round($this->number() * 100, $cfg->percent_decimals());
                $symbol = $this->percent_symbol($msg);
                // the symbol is a unit, so it is shown with a blank like any other unit e.g. "49 %"
                if ($symbol != '') {
                    $result .= self::UNIT_SEPARATOR . $symbol;
                }
            } else {
                if ($this->number() >= 1000 or $this->number() <= -1000) {
                    $result .= number_format($this->number(), 0, $cfg->dec_point(), $cfg->thousand_sep());
                } else {
                    $result = round($this->number(), 2);
                }
            }
        }
        return $result;
    }


    /*
     * info
     */

    /**
     * @return bool true if one of the phrases that classify this value is of type percent
     */
    function is_percent(user_message $msg): bool
    {
        if ($this->grp->has_percent($msg)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * the symbol that is shown behind a percent number, e.g. "%"
     *
     * the symbol is not coded but given by a triple e.g. "% is symbol for percent", so it is shown
     * only if the request cache knows that triple (see phrase::symbol_name)
     *
     * @return string the symbol name, empty if the cache knows no symbol of the percent phrase
     */
    function percent_symbol(user_message $msg): string
    {
        $pct_phr = $this->grp->phr_lst()->percent_phrase($msg);
        $result = '';
        // the symbol of a ratio unit e.g. "share" is not for the number times 100
        if ($pct_phr != null and !$pct_phr->is_ratio_unit($msg)) {
            $result = $pct_phr->symbol_name($msg);
        }
        return $result;
    }

    /**
     * a number of zero is a number like any other, so only a missing number is null
     * @return bool true if the value is not available
     */
    function is_null(): bool
    {
        if ($this->number() === null) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @return bool if the id of the group is valid
     */
    function is_id_set(): bool
    {
        $id = $this->id();
        return is_string($id) ? ($id !== '' and $id !== '0') : $id != 0;
    }

}


