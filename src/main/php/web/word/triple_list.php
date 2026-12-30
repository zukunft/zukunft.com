<?php

/*

    web/word/triple_list.php - a list function to create the HTML code to display a triple list
    ------------------------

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

include_once html_paths::SANDBOX . 'ListBase.php';
// only used by instanceof, which needs no loaded class
//include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::SANDBOX . 'ListBase.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VERB . 'verb.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'triple_list.php';
include_once html_paths::SHARED_ENUM . 'foaf_direction.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'phrase_types.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';

use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\ListBase;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\word\triple as triple_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple_list as triple_list_ui;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;

class triple_list extends ListBase
{

    // the loops over many triples e.g. of the verb page, which the test log names while they run (step_progress)
    const string STEP_BY_VERB = 'triples of a verb';
    const string STEP_NAMES = 'triple names';


    /*
     * set and get
     */

    /**
     * set the triples based on the given json
     * @param array $json_array an api single object json message
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function api_mapper(array $json_array): user_message
    {
        return parent::api_mapper_list($json_array, new triple_ui());
    }


    /*
     * filter
     */

    /**
     * select the references that are linked to the given phrase
     * @param verb|null $vrb
     * @return triple_list
     */
    function get_by_verb(verb|null $vrb, user_message $msg): triple_list
    {
        $trp_lst = new triple_list();
        if ($vrb != null) {
            foreach ($this->lst() as $trp) {
                $this->step_progress(self::STEP_BY_VERB);
                if ($trp->has_verb($vrb)) {
                    $trp_lst->add($trp, $msg);
                }
            }
        }
        return $trp_lst;
    }


    /*
     * display
     */

    /**
     * the names are separated by a blank and not by a comma, because each name is already a link
     * and so stands out on its own, whereas a comma between two links adds a line to the page
     *
     * @param array $url_arr the url parameters of the calling page, which become the back part of the links
     * @param int|null $limit the max number of triples to show, null for all of them
     * @return string with a list of the triple names with html links
     * ex. names_linked
     */
    function display(user_message $msg, array $url_arr = [], ?int $limit = null): string
    {
        $names = $this->names_linked($msg, $url_arr);
        $result = implode(' ', array_slice($names, 0, $limit ?? count($names)));
        // never cut silently: tell the user that the list continues, but without a number, because
        // the list itself is already cut by the read limit (see cfg/verb/verb::triples_read_limit)
        // and so the true number of the remaining triples is not known here
        if ($limit != null and count($names) > $limit) {
            $result .= ' ' . msg_id::THREE_POINTS->text();
        }
        return $result;
    }

    /**
     * @param array $url_arr the url vars of the calling page for the back link
     * @return array with a list of the triple names with html links
     */
    function names_linked(user_message $msg, array $url_arr = []): array
    {
        $result = array();
        foreach ($this->lst() as $trp) {
            $this->step_progress(self::STEP_NAMES);
            if (!$trp->is_hidden($msg)) {
                $result[] = $trp->name_link($url_arr);
            }
        }
        return $result;
    }

    /**
     * name the loop that runs, so that the test log gets a line while a long list is looped (data_object::progress)
     *
     * @param string $step the name of the loop e.g. self::STEP_NAMES
     * @return void
     */
    private function step_progress(string $step): void
    {
        global $ui_sys;
        if ($ui_sys instanceof data_object) {
            $ui_sys->progress($step);
        }
    }

    /**
     * show all triples of the list as table row (ex display)
     * @param array $url_arr the url vars of the calling page for the back link
     * @param bool $add_btn set to true for eas allow of similar triples
     * @return string the html code with all triples of the list
     */
    function tbl(user_message $msg, array $url_arr = [], bool $add_btn = false): string
    {
        $html = new html_base();
        $cols = '';
        $last_trp = null;
        // TODO Prio 2 check if and why the next line makes sense
        // $cols = $html->td('');
        foreach ($this->lst() as $trp) {
            $lnk = $trp->name_link($url_arr);
            $cols .= $html->td($lnk);
            $last_trp = $trp;
        }
        if ($add_btn) {
            $add_trp = $this->suggested($msg);
            $add_url = $add_trp->btn_add($url_arr);
            $cols .= $html->td($add_url);
        }
        return $html->tbl($html->tr($cols), styles::STYLE_BORDERLESS);
    }


    /*
     * select
     */

    /**
     * diff as a function, because the array_diff does not seem to work for an object list
     *
     * e.g. for "2014", "2015", "2016", "2017"
     * and delete list of "2016", "2017","2018"
     * the result is "2014", "2015"
     *
     * @param triple_list_ui $del_lst is the list of phrases that should be removed from this list object
     */
    private function remove(triple_list_ui $del_lst): void
    {
        if (!$this->is_empty() and !$del_lst->is_empty()) {
            $result = array();
            $del_ids = array_flip($del_lst->id_lst());
            foreach ($this->lst() as $wrd) {
                if (!isset($del_ids[$wrd->id()])) {
                    $result[] = $wrd;
                }
            }
            $this->set_lst($result);
        }
    }

    /**
     * @param string $type the ENUM string of the fixed type
     * @return triple_list_ui with the all triples of the give type
     */
    private function filter(string $type, user_message $msg): triple_list_ui
    {
        $result = new triple_list_ui();
        foreach ($this->lst() as $wrd) {
            if ($wrd->is_type($type, $msg)) {
                $result->add($wrd, $msg);
            }
        }
        return $result;
    }

    /**
     * get all time triples from this list of triples
     */
    function time_lst(user_message $msg): triple_list_ui
    {
        return $this->filter(phrase_type_shared::TIME, $msg);
    }

    /**
     * get all measure triples from this list of triples
     */
    function measure_lst(user_message $msg): triple_list_ui
    {
        return $this->filter(phrase_type_shared::MEASURE, $msg);
    }

    /**
     * get all scaling triples from this list of triples
     */
    function scaling_lst(user_message $msg): triple_list_ui
    {
        $result = new triple_list_ui();
        foreach ($this->lst() as $wrd) {
            if ($wrd->is_scaling($msg)) {
                $result->add($wrd, $msg);
            }
        }
        return $result;
    }

    /**
     * get all measure and scaling triples from this list of triples
     * @returns triple_list_ui triples that are usually shown after a number
     */
    function measure_scale_lst(user_message $msg): triple_list_ui
    {
        $scale_lst = $this->scaling_lst($msg);
        $measure_lst = $this->measure_lst($msg);
        $measure_lst->merge($scale_lst, $msg);
        return $measure_lst;
    }

    /**
     * get all measure triples from this list of triples
     */
    function percent_lst(user_message $msg): triple_list_ui
    {
        return $this->filter(phrase_type_shared::PERCENT, $msg);
    }

    /**
     * like names_linked, but without measure and time triples
     * because measure triples are usually shown after the number
     * TODO Prio 2 call this from the display object t o avoid casting again
     * @returns triple_list_ui a triple
     */
    function ex_measure_and_time_lst(user_message $msg): triple_list_ui
    {
        $wrd_lst_ex = new triple_list_ui();
        foreach ($this->lst() as $trp) {
            if (!$trp->is_type(phrase_type_shared::TIME, $msg)
                and !$trp->is_type(phrase_type_shared::MEASURE, $msg)
                and !$trp->is_scaling($msg)
                and !$trp->is_type(phrase_type_shared::PERCENT, $msg)) {
                $wrd_lst_ex->add($trp, $msg);
            }
        }
        return $wrd_lst_ex;
    }

    /**
     * Exclude all time triples from this triple list
     */
    function ex_time(user_message $msg): void
    {
        $this->remove($this->time_lst($msg));
    }

    /**
     * Exclude all measure triples from this triple list
     */
    function ex_measure(user_message $msg): void
    {
        $this->remove($this->measure_lst($msg));
    }

    /**
     * Exclude all measure triples from this triple list
     */
    function ex_scaling(user_message $msg): void
    {
        $this->remove($this->scaling_lst($msg));
    }

    /**
     * Exclude all measure triples from this triple list
     */
    function ex_percent(user_message $msg): void
    {
        $this->remove($this->percent_lst($msg));
    }

    /**
     * @return phrase_list_ui with all from phrases
     */
    function phrase_list(user_message $msg): phrase_list_ui
    {
        $lst = new phrase_list_ui();
        foreach ($this->lst() as $trp) {
            $lst->add($trp->phrase(), $msg);
        }
        return $lst;
    }

    /**
     * @return phrase_list_ui with all from phrases
     */
    function from_phrase_list(user_message $msg): phrase_list_ui
    {
        $lst = new phrase_list_ui();
        foreach ($this->lst() as $trp) {
            $lst->add($trp->get_from(), $msg);
        }
        return $lst;
    }

    /**
     * @return phrase_list_ui with all from phrases
     */
    function to_phrase_list(user_message $msg): phrase_list_ui
    {
        $lst = new phrase_list_ui();
        foreach ($this->lst() as $trp) {
            $lst->add($trp->get_to(), $msg);
        }
        return $lst;
    }

    function suggested(user_message $msg): triple_ui
    {
        $trp = new triple_ui();
        $from_lst = $this->from_phrase_list($msg);
        $from_phr = $from_lst->mainly();
        if ($from_phr != null) {
            $trp->set_from($from_phr);
        }
        // TODO Prio 3 preset verb
        $to_lst = $this->to_phrase_list($msg);
        $to_phr = $to_lst->mainly();
        if ($to_phr != null) {
            $trp->set_to($to_phr);
        }
        return $trp;
    }

    /**
     * @return array with all triple names in alphabetic order
     * this function is called from dsp_id, so no call of another function is allowed
     * TODO Prio 2 move to a parent object for triple list and term list
     */
    function names(): array
    {
        $name_lst = array();
        foreach ($this->lst() as $phr) {
            if ($phr != null) {
                $name = $phr->name();
                if ($name != '') {
                    $name_lst[] = $name;
                }
            }
        }
        // TODO Prio 3 allow to fix the order
        // asort($name_lst);
        return $name_lst;
    }

}
