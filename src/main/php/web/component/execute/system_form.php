<?php

/*

    web/component/execute/system_form.php - function to execute a system form component
    -------------------------------------

    to create the HTML code to display a system form component

    The main sections of this object are
    - object vars:       the variables of this word object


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

namespace Zukunft\ZukunftCom\main\php\web\component\execute;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::DB . 'sql_db.php';
include_once html_paths::COMPONENT . 'component.php';
include_once html_paths::COMPONENT . 'component_link.php';
include_once html_paths::COMPONENT . 'component_list.php';
include_once html_paths::EXECUTE . 'ui_base.php';
include_once html_paths::EXECUTE . 'ui_list.php';
include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::FORMULA . 'formula_link.php';
include_once html_paths::HELPER . 'data_object.php';
//include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::CONST . 'icons.php';
include_once html_paths::HTML . 'html_names.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::REF . 'ref.php';
include_once html_paths::REF . 'ref_list.php';
include_once html_paths::REF . 'source.php';
include_once html_paths::REF . 'source_list.php';
include_once html_paths::RESULT . 'result.php';
include_once html_paths::RESULT . 'result_list.php';
include_once html_paths::SANDBOX . 'sandbox_value.php';
include_once html_paths::SANDBOX . 'combine_named.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::SANDBOX . 'sandbox_code_id.php';
include_once html_paths::SANDBOX . 'sandbox_link.php';
include_once html_paths::SANDBOX . 'sandbox_list.php';
include_once html_paths::SANDBOX . 'sandbox_named.php';
include_once html_paths::SYSTEM . 'language.php';
include_once html_paths::TYPES . 'type_list.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::TYPES . 'verbs.php';
include_once html_paths::TYPES . 'view_style_list.php';
include_once html_paths::USER . 'user.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::VERB . 'verb.php';
include_once html_paths::VIEW . 'term_view.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::VIEW . 'view_list.php';
include_once html_paths::VIEW . 'view_relation.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::SHARED_CONST . 'components.php';
include_once html_paths::SHARED_CONST . 'def.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_link;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_code_id;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\types\verbs;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\view\term_view;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\view_relation;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\const\words;

class system_form extends component
{

    /**
     * start an HTML form, show the title and set and set the unique form name
     * @param string $form_name the name of the view which is also used for the html form name
     * @param msg_id|null $ui_msg_code_id the message id of the text that should be shown to the user in the user-specific frontend language
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object of the form, used to name the object in the title e.g. the phrase of a reference
     * @return string the html code to start a new form and display the tile
     */
    function form_tile(
        string                                                $form_name,
        ?msg_id                                               $ui_msg_code_id = null,
        db_object|type_object|combine_named|sandbox_list|null $dbo = null
    ): string
    {
        $html = new html_base();
        $result = '';
        if ($ui_msg_code_id != null) {
            $result .= $html->text_h2($this->form_title_text($ui_msg_code_id, $dbo));
        }
        $result .= $html->form_start($form_name);
        return $result;
    }

    /**
     * the title of a system form in the user language; the title of a reference also names and links
     * the word or triple the reference belongs to, e.g. "Change reference for GDP", because the phrase
     * of a reference cannot be changed and is therefore not a field of the edit form
     *
     * @param msg_id $ui_msg_code_id the message id of the form title
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object of the form
     * @return string the form title in the user-specific frontend language
     */
    private function form_title_text(
        msg_id                                                $ui_msg_code_id,
        db_object|type_object|combine_named|sandbox_list|null $dbo
    ): string
    {
        global $mtr;

        $lib = new library();
        $result = $mtr->txt($ui_msg_code_id);
        // the api sends the phrase with the name for a page request; name_link() returns safe html,
        // so it replaces the message var unescaped; without a name (e.g. a test render that fills
        // the reference from the url values only) the plain title is used, because a link without
        // a name would be invisible
        if ($ui_msg_code_id == msg_id::FORM_TITLE_REF_EDIT and $dbo instanceof ref
            and $dbo->phrase()->name() != '') {
            $result = $lib->msg_var_replace(
                $mtr->txt(msg_id::FORM_TITLE_REF_EDIT_PHRASE),
                msg_id::VAR_PHRASE_NAME,
                $dbo->phrase()->name_link());
        } elseif ($ui_msg_code_id == msg_id::FORM_TITLE_VALUE_EDIT and $dbo instanceof value
            and $dbo->has_named_phrases()) {
            // the same for the phrases of a value e.g. "Change value for Pi (math)"; the list is cloned,
            // because the links sort the phrases and the form fields below keep the phrase order of the value
            $phr_lst = clone $dbo->phr_lst();
            $result = $lib->msg_var_replace(
                $mtr->txt(msg_id::FORM_TITLE_VALUE_EDIT_PHRASE),
                msg_id::VAR_PHRASE_NAME,
                $phr_lst->name_link_list());
        }
        return $result;
    }

    /**
     * page title of named object with explaining subtitle
     *
     * example outputs:
     * - no related loaded:   "Zurich <edit-icon>"
     * - related limit=2:     "Zurich" /n "is a <city>, <canton>, ... <edit-icon>"
     * - related limit=high:  "Zurich" /n "is a city, canton, Company <edit-icon>"
     * - related symbol:      "CHF" /n "is symbol for <Swiss Franc> <edit-icon>"
     *
     * - with a class word: 'view "Word" <edit-icon>'
     *
     * @param db_object $dbo the object whose name is shown as the page title
     * @param int $max to limit the number of related phrases shown before a "..." link
     * @param msg_id|null $ui_msg_code_id the translated class word shown in front of the name,
     *                                    null for a page where the class is obvious from the name
     * @return string the html code for the page title with the related-phrases and edit links
     */
    function title_named(
        db_object    $dbo,
        user_message $msg,
        int          $max = def::LIMIT_RELATED_PER_VERB,
        array        $url_array = [],
        ?msg_id      $ui_msg_code_id = null
    ): string
    {
        global $mtr;

        // for a named object the page title is simply its name shown big; a page whose name alone
        // does not say what is shown (a view and a component can have the name of a word) puts the
        // translated class word in front of it and quotes the name, like the verb page title
        $title = $this->esc($dbo->name());
        if ($ui_msg_code_id != null) {
            $title = $mtr->txt($ui_msg_code_id) . ' "' . $title . '"';
        }
        return $this->subtitle($dbo, $title, $msg, $max, '', $url_array);
    }

    /**
     * the page title for a triple: show the triple name big as the title (not as a link)
     * and the from, verb and to with a link to each word/triple and the verb in the
     * subtitle, with the same edit link and category subtitle as the named title
     *
     * @param triple|db_object $dbo the triple whose name is the title and whose from, verb and to are the subtitle
     * @param int $max to limit the number of related phrases shown before a "..." link
     * @return string the html code for the triple page title
     */
    function title_triple(
        triple|db_object $dbo,
        user_message     $msg,
        int              $max = def::LIMIT_RELATED_PER_VERB,
        array            $url_array = []
    ): string
    {
        // the from/verb/to links move to the subtitle; the title shows the plain triple name
        $from_verb_to = '';
        if ($dbo::class == triple::class) {
            if ($dbo->verb != null) {
                $from_verb_to = $dbo->get_from()?->name_link() . ' '
                    . $dbo->get_verb()->name_link() . ' '
                    . $dbo->get_to()?->name_link();
            } elseif ($dbo->get_from() != null or $dbo->get_to() != null) {
                $from_verb_to = $dbo->get_from()->name_link() . ' '
                    . $dbo->get_to()->name_link();
            }
        }
        return $this->subtitle($dbo, $this->esc($dbo->name()), $msg, $max, $from_verb_to, $url_array);
    }

    /**
     * the page title for a link object (formula link, term view, component link or view relation):
     * show the generated link name big as the title and the two linked objects with a link to each
     * in the subtitle, with the same edit link and share and protection subtitle as the named title
     * (like the triple title, where the from, verb and to move to the subtitle)
     *
     * @param sandbox_link|db_object $dbo the link whose name is the title and whose linked objects are the subtitle
     * @param int $max to limit the number of related entries shown before a "..." link
     * @return string the html code for the link page title
     */
    function title_link(
        sandbox_link|db_object $dbo,
        user_message           $msg,
        int                    $max = def::LIMIT_RELATED_PER_VERB,
        array                  $url_array = []
    ): string
    {
        // the links to the two linked objects move to the subtitle like the triple from/verb/to
        $from_to = '';
        if ($dbo instanceof sandbox_link) {
            $from_to = $dbo->name_linked();
        }
        return $this->subtitle($dbo, $this->esc($dbo->name()), $msg, $max, $from_to, $url_array);
    }

    /**
     * the page title for a phrase: a triple gets the triple title (name plus the from, verb and to
     * links in the subheader), a word or any other named object gets the named title (name plus the
     * related phrases in the subheader), so that one view can show a word and a triple with the same
     * title component instead of one title component per phrase type
     *
     * @param db_object $dbo the phrase whose name is shown as the page title
     * @param int $max to limit the number of related phrases shown before a "..." link
     * @return string the html code for the phrase page title with its subheader
     */
    function title_phrase(
        db_object    $dbo,
        user_message $msg,
        int          $max = def::LIMIT_RELATED_PER_VERB,
        array        $url_array = []
    ): string
    {
        // the class decides, not the phrase id, because the frontend objects of a view are
        // typed (a word view carries a word), while the phrase id is only known after a load
        if ($dbo::class == triple::class) {
            return $this->title_triple($dbo, $msg, $max, $url_array);
        } else {
            return $this->title_named($dbo, $msg, $max, $url_array);
        }
    }

    /**
     * the page title for a formula: like the named title (formula name big plus the edit link),
     * but the subtitle lists the phrases the formula is assigned to instead of parent phrases
     * (the assigned phrases are rendered by category_subtitle() from the formula's phr_lst)
     *
     * @param db_object $dbo the formula whose name is the title and whose assigned phrases are the subtitle
     * @param int $max to limit the number of assigned phrases shown before a "..." link
     * @return string the html code for the formula page title
     */
    function title_formula(
        db_object    $dbo,
        user_message $msg,
        int          $max = def::LIMIT_RELATED_PER_VERB,
        array        $url_array = []
    ): string
    {
        return $this->title_named($dbo, $msg, $max, $url_array);
    }

    /**
     * the page title for a value: unlike a named object, the heading is not a plain
     * name but the related phrases shown as links (each with the phrase description as
     * tooltip) followed by the value itself, the same way a word title shows its name;
     * the edit link and the type, share and protection subtitle are added by title_box
     *
     * @param db_object $dbo the value whose related phrases and number are the title
     * @param int $max to limit the number of related phrases shown before a "..." link
     * @return string the html code for the value page title
     */
    function title_value(
        db_object    $dbo,
        user_message $msg,
        int          $max = def::LIMIT_RELATED_PER_VERB,
        array        $url_array = []
    ): string
    {
        // the heading shows the related phrases as links with tooltip plus the number, which a
        // result shows the same way as a value (see sandbox_value::name_link)
        $heading_content = $this->esc($dbo->name());
        if ($dbo instanceof sandbox_value) {
            $heading_content = $dbo->name_link($msg);
        }
        return $this->subtitle($dbo, $heading_content, $msg, $max, '', $url_array);
    }

    /**
     * the shared page-title box with the edit link and the category, type, share and
     * protection subtitles; the big heading content is the object name, and a triple
     * additionally passes its from/verb/to links shown first in the same subtitle line
     *
     * @param db_object $dbo the object whose page title is shown
     * @param string $heading_content the html shown big in the title heading
     * @param int $max to limit the number of related phrases shown before a "..." link
     * @param string $lead_subtitle optional html prepended to the subtitle (e.g. a triple's from/verb/to links)
     * @return string the html code for the page title
     */
    private function subtitle(
        db_object    $dbo,
        string       $heading_content,
        user_message $msg,
        int          $max = def::LIMIT_RELATED_PER_VERB,
        string       $lead_subtitle = '',
        array        $url_array = []
    ): string
    {
        $html = new html_base();

        $lnk = $this->edit_link($dbo, $msg, $url_array);

        // category subtitle is created based on verbs listed in verbs::CATEGORY_VERBS
        $cat = $this->category_subtitle($dbo, $msg, $max);

        // type subtitle with a link to the type page if the object has a non-default type
        $typ = $this->type_subtitle($dbo, $msg);
        $cat_typ = $html->concat_category_text($cat, $typ, $msg);

        if ($dbo instanceof sandbox) {
            // share and protection subtitle if not default
            $shr = $this->share_subtitle($dbo);
            $ptc = $this->protection_subtitle($dbo);
            $shr_ptc = $html->concat_entry_text($shr, $ptc, $msg);
        } else {
            $shr_ptc = '';
        }

        // join all subtitle parts with the category separator " / "; a triple prepends its
        // from/verb/to links so the whole subtitle stays on one parenthesized line
        $sub_txt = $html->concat_category_text($cat_typ, $shr_ptc, $msg);
        $sub_txt = $html->concat_category_text($lead_subtitle, $sub_txt, $msg);

        $heading = '<' . html_base::H4 . ' ' . html_base::CLASS_HTML . '="' . styles::HEADING_INLINE . '">'
            . $heading_content . '</' . html_base::H4 . '>';
        $txt = $html->div($heading . $lnk, styles::HEADING_LINE);

        if ($sub_txt !== '') {
            $txt .= $html->div('(' . $sub_txt . ')', styles::SUBTITLE);
        }

        return $html->row_start() . $txt . $html->row_end();
    }

    /**
     * category subtitle for a phrase like "<verb name> <link1>, <link2>, ..."
     *
     * @param db_object $dbo the object whose name is shown as the page title
     * @param user_message $msg to report an object class that is not expected to have a page title
     * @param int $max to limit the number of related phrases shown before a "..." link
     * @return string the html code for the page title with the related-phrases and edit links
     */
    private function category_subtitle(
        db_object    $dbo,
        user_message $msg,
        int          $max = def::LIMIT_RELATED_PER_VERB
    ): string
    {
        $result = '';

        if ($dbo::class == word::class or $dbo::class == triple::class) {
            if ($dbo->phr_lst != null) {
                $result = $dbo->phr_lst->category_subtitle($dbo->phrase(), $max);
            }
        } elseif ($dbo::class == formula::class) {
            // a formula is not verb-linked to its phrases, so show the assigned phrases as a
            // plain comma-separated list of links instead of the verb-grouped category subtitle
            if ($dbo->phr_lst != null) {
                $result = $dbo->phr_lst->assigned_subtitle($max);
            }
        } elseif ($dbo instanceof sandbox) {
            // a value and a result list their related phrases already in the title heading and the other
            // objects e.g. a view, a component or a reference are not linked to a phrase by a verb, so the
            // subtitle is left to the type, share and protection parts
            $result = '';
        } else {
            $lib = new library();
            log_warning_on_msg('category_subtitle not yet defined for ' . $lib->class_to_name($dbo::class), $msg);
        }
        return $result;
    }

    /**
     * type subtitle for an object with a non-default type e.g. "measure unit" for a unit word
     * the type name is a link to the type page that shows the other phrases of the same type
     * and the fixed code rules linked to this type
     *
     * @param word|db_object $dbo the object whose name is shown as the page title
     * @return string the html link to the type page or '' if the object has the default type
     */
    private function type_subtitle(word|db_object $dbo, user_message $msg): string
    {
        global $ui_sys;
        // an object class without a type list e.g. a link has no type and therefore no type
        // subtitle; asking the type list also covers the page classes that extend the object
        // class (e.g. component_exe extends component), which an exact class match would miss
        $typ_lst = $ui_sys?->typ_lst_cache?->class_to_type_list($dbo::class);
        if ($typ_lst == null) {
            return '';
        }
        // the type name links to the type page that lists the other phrases of this type
        // and the fixed code rules linked to this phrase type
        // TODO Prio 3 point this to the dedicated phrase type page once it exists
        return $this->type_link($typ_lst, $dbo->type_id($msg));
    }

    /**
     * share subtitle for a sandbox object with a non-default share type e.g. "personal"
     *
     * @param sandbox|db_object $dbo the object whose name is shown as the page title
     * @return string the html link to the share type or '' if the object has the default share type
     */
    private function share_subtitle(sandbox|db_object $dbo): string
    {
        global $ui_sys;
        return $this->type_link($ui_sys?->typ_lst_cache?->shr_typ, $dbo->share_id());
    }

    /**
     * protection subtitle for a sandbox object with a non-default protection type e.g. "admin protection"
     *
     * @param sandbox|db_object $dbo the object whose name is shown as the page title
     * @return string the html link to the protection type or '' if the object has the default protection type
     */
    private function protection_subtitle(sandbox|db_object $dbo): string
    {
        global $ui_sys;
        return $this->type_link($ui_sys?->typ_lst_cache?->ptc_typ, $dbo->protection_id());
    }

    /**
     * the link to a type page if the given type is set and is not the default type of the list
     * common part of type_subtitle, share_subtitle and protection_subtitle
     *
     * @param type_list|null $typ_lst the cached type list e.g. the phrase, share or protection types
     * @param int|null $type_id the type id of the object e.g. its type, share or protection id
     * @return string the html link to the type or '' if the type is missing or the default type
     */
    private function type_link(?type_list $typ_lst, ?int $type_id): string
    {
        $result = '';
        if ($typ_lst !== null and $type_id !== null and $type_id != $typ_lst->default_id()) {
            $typ = $typ_lst->get($type_id);
            if ($typ !== null) {
                $result = $typ->name_link();
            }
        }
        return $result;
    }

    /**
     * create a html link to change an object e.g. a word, value or formula
     * the page-identifying url params of the calling page are added with the url_var::BACK ('9')
     * prefix so the edit mask can return to the calling page e.g. on cancel
     * or if the pod blocks the change of an ip user (see /http/view.php)
     *
     * @param db_object $dbo any database object that can be changed by the user or an admin
     * @param user_message $msg with the requesting user, because e.g. only an admin may change a verb
     * @param array $url_array the url params of the calling page used to create the back params
     * @return string for a link icon to change the object or an empty string if the user cannot open the edit page
     */
    private function edit_link(db_object $dbo, user_message $msg, array $url_array = []): string
    {
        $lnk = '';
        if ($msg->can_open_mask($dbo::VIEW_EDIT)) {
            // the icon is built by the object, because the reference name link shows the same icon
            $lnk = $dbo->edit_icon_link($url_array);
        }
        return $lnk;
    }

    /**
     * create the HTML code to select this and the previous views
     * // TODO Prio 2 review
     *
     * @param int $msk_id the database id of the view that should be shown
     * @param int|string|null $id the database id of the object that should be shown in the view (string is used for the phrase list of values)
     * @param array $url_array the url of the shown view, used to carry forward its '9'-prefixed back
     *                         targets (e.g. the object's own view a confirm view should return to)
     * @return string the html code to include the back trace into the form result
     */
    function form_back(int $msk_id, int|string|null $id, array $url_array = []): string
    {
        $result = '';
        $html = new html_base();
        $result .= $html->input(url_var::MASK, msg_id::FORM_FIELD_MASK, $msk_id, html_base::INPUT_HIDDEN);
        // e.g. the admin user edit names its user by url_var::USER_TO_EDIT, because url_var::USER is the logged-in user
        $result .= $html->input(url_var::id_var($msk_id), msg_id::FORM_FIELD_ID, $id, html_base::INPUT_HIDDEN);
        // carry the '9'-prefixed back targets so cancel and the post-action redirect return to where the
        // user came from, the '7'-prefixed vars of the link that a new object gets with the same confirm
        // (only those that a link may name, see html_base::link_vars) and the origin mask that names the
        // object type of a confirm view
        $link_url = html_base::prefixed_url_array(html_base::link_vars($url_array), url_var::LINK);
        // and the '6'-prefixed reference rows that the confirm writes with the phrase (see url_var::REF_ROW)
        // and the '5'-prefixed triple rows that it adds with a new word (see url_var::TRIPLE_ROW)
        $row_url = url_var::ref_row_url_array(url_var::ref_rows($url_array));
        $triple_rows = url_var::triple_rows($url_array);
        $row_url += url_var::ref_row_url_array($triple_rows, [], url_var::TRIPLE_ROW);
        foreach ($url_array as $key => $val) {
            $safe_key = (is_string($key) and preg_match('/^[A-Za-z0-9_]+$/D', $key) === 1);
            if ($safe_key and (is_scalar($val) or $val === null)) {
                if (str_starts_with($key, url_var::BACK)
                    or array_key_exists($key, $link_url)
                    or array_key_exists($key, $row_url)
                    or $key == url_var::ORIGIN_MASK) {
                    $result .= $html->form_hidden($key, (string)$val);
                }
            }
        }
        return $result;
    }

    /**
     * // TODO Prio 2 review
     * @return string the html code to check if the form changes has already confirmed by the user
     */
    function form_confirm(int $msk_id = 0): string
    {
        $html = new html_base();
        // on a confirm view the next submit is the confirmation that writes the change, so advance the
        // step to confirmed; on the edit / add / del view it is the save that first asks to confirm
        $is_confirm = in_array(url_var::view_code_id($msk_id), views::CONFIRM_MASKS_CODE_IDS, true);
        $step = $is_confirm ? url_var::STEP_CONFIRMED : url_var::STEP_CONFIRM;
        return $html->input(url_var::STEP, msg_id::FORM_FIELD_CONFIRM, $step, html_base::INPUT_HIDDEN);
    }

    /**
     * @return string the html code so that an admin user can overwrite the username
     */
    function admin_form_username(user|db_object $dbo): string
    {
        $html = new html_base();
        return $html->input(
            url_var::USERNAME,
            msg_id::FORM_FIELD_USERNAME,
            $dbo->name(),
            html_base::INPUT_TEXT);
    }

    /**
     * @return string the html code so that an admin user can overwrite the user email
     */
    function admin_form_user_email(user|db_object $dbo): string
    {
        $html = new html_base();
        return $html->input(
            url_var::EMAIL,
            msg_id::FORM_FIELD_USER_EMAIL,
            $dbo->email,
            html_base::INPUT_EMAIL);
    }

    /**
     * @return string the html code so that an admin user can overwrite the user password
     */
    function admin_form_user_password(user|db_object $dbo): string
    {
        global $mtr;
        $html = new html_base();
        return $html->input(
            url_var::USER_PASSWORD,
            msg_id::FORM_FIELD_USER_PASSWORD,
            $dbo->password(),
            html_base::INPUT_PASSWORD);
        /*
         * optional with show password but without auto fill
        return $html->input_password(
            url_var::USER_PASSWORD,
            msg_id::FORM_FIELD_USER_PASSWORD,
            $mtr->txt(msg_id::FORM_SHOW_PASSWORD),
            $dbo->password());
        */
    }

    /**
     * @return string the html code so that an admin user can switch if the pages
     *                for the user must be created from the user sandbox
     */
    function admin_form_user_uses_sandbox(user|db_object $dbo): string
    {
        global $mtr;
        $html = new html_base();
        return $html->dsp_form_fld_checkbox(
            url_var::USER_USES_SANDBOX,
            $dbo->uses_sandbox,
            $mtr->txt(msg_id::FORM_FIELD_USER_USES_SANDBOX));
    }

    /**
     * @return string the html code so that an admin can overwrite the language symbol
     */
    function admin_form_language_symbol(language|db_object $dbo): string
    {
        $html = new html_base();
        return $html->input(
            url_var::LANGUAGE_SYMBOL,
            msg_id::FORM_FIELD_LANGUAGE_SYMBOL,
            $dbo->wiki_code,
            html_base::INPUT_TEXT);
    }

    /**
     * @return string the html code to show the language symbol
     */
    function show_language_symbol(language|db_object $dbo): string
    {
        return $this->esc($dbo->wiki_code);
    }


    /**
     * show the name of an object to the user
     * @param db_object|type_object $dbo the object
     * @param user_message $msg to report a code id without a defined name
     * @param string $code_id e.g. to select the name in case of a link object
     * @return string the html code to show the object name to the user
     */
    function show_name(db_object|type_object $dbo, user_message $msg, string $code_id = ''): string
    {
        return $this->get_name($dbo, $msg, $code_id);
    }

    /**
     * show the name of an object as a headline in the center
     * @param db_object|type_object $dbo the object
     * @param user_message $msg to report a code id without a defined name
     * @param string $code_id e.g. to select the name in case of a link object
     * @return string the html code to show the object name to the user
     */
    function show_name_big(db_object|type_object $dbo, user_message $msg, string $code_id = ''): string
    {
        return html_base::h3($this->get_name($dbo, $msg, $code_id));
    }

    /**
     * TODO Prio 2 remove exceptions
     * get the name of an object
     * @param db_object|type_object $dbo the object
     * @param user_message $msg to report a code id without a defined name
     * @param string $code_id e.g. to select the name in case of a link object
     * @return string the html code to show the object name to the user
     */
    private function get_name(db_object|type_object $dbo, user_message $msg, string $code_id = ''): string
    {
        if ($code_id == '' or in_array($code_id, components::SHOW_OWN_NAME)) {
            $result = $dbo->name();
        } elseif ($code_id == 'show_field_formula_name') {
            $result = $dbo->formula_name();
        } elseif ($code_id == 'show_field_phrase_name') {
            $result = $dbo->phrase_name();
        } else {
            log_warning_on_msg('code id ' . $code_id . ' not yet defined in show_name', $msg);
            $result = $dbo->name();
        }
        return $this->esc($result);
    }

    /**
     * escape a user-settable string (a name, description or reference field) so it is shown
     * literally and cannot inject html into the page (stored xss); element-text context, because
     * these show_* outputs are concatenated into the page body by component_exe, not into an attribute
     * @param string|null $text the raw user text
     * @return string the text safe to place between html tags
     */
    private function esc(?string $text): string
    {
        $html = new html_base();
        return $html->esc($text);
    }

    /**
     * @param db_object|type_object $dbo the object
     * @return string the html code to show the object description to the user
     */
    function show_description(db_object|type_object $dbo): string
    {
        return $this->esc($dbo->get_description());
    }

    /**
     * @param word|db_object $dbo the word
     * @return string the plural form of the word as read-only text (empty if no plural is set)
     */
    function show_plural(word|db_object $dbo): string
    {
        return $this->show_field_labeled($dbo->plural ?? '', msg_id::FORM_FIELD_PLURAL);
    }

    /**
     * @param verb|db_object $dbo the verb
     * @return string the reverse name of the verb as read-only text (empty if no reverse name is set)
     */
    function show_reverse(verb|db_object $dbo): string
    {
        return $this->show_field_labeled($dbo->reverse ?? '', msg_id::FORM_FIELD_REVERSE);
    }

    /**
     * @param verb|db_object $dbo the verb
     * @return string the plural of the reverse name of the verb as read-only text
     *                (empty if no plural reverse name is set)
     */
    function show_plural_reverse(verb|db_object $dbo): string
    {
        return $this->show_field_labeled($dbo->rev_plural ?? '', msg_id::FORM_FIELD_PLURAL_REVERSE);
    }

    /**
     * @param verb|db_object $dbo the verb
     * @return string the short name that the verb has in a formula as read-only text, where both
     *                sides of the triple are combined (empty if no formula name is set)
     */
    function show_name_in_formulas(verb|db_object $dbo): string
    {
        return $this->show_field_labeled($dbo->frm_name ?? '', msg_id::FORM_FIELD_NAME_IN_FORMULAS);
    }

    /**
     * a read only field value with the translated label of the field in front of it, e.g.
     * 'Plural: are', because the verb page shows the plural, the reverse and the plural reverse
     * below each other and without the label the user cannot tell which value is which
     *
     * the label of the matching form field is reused, so that the read only page and the edit
     * form name the same field the same way (see form_field_plural)
     *
     * @param string $value the field value of the object
     * @param msg_id $ui_msg_code_id the message id of the field label
     * @return string the escaped value behind its label
     */
    private function show_field_labeled(string $value, msg_id $ui_msg_code_id): string
    {
        return $this->label_with_html($this->esc($value), $ui_msg_code_id);
    }

    /**
     * like show_field_labeled, but for a value that is html already, e.g. the link of a formula,
     * so the caller is responsible that the given html is safe
     *
     * an empty value keeps its label, because the view definition decides which fields a page
     * shows and the label is what tells the user that the object has this field and that it is
     * not set yet (see docs/llm/frontend.md); a field that only the system writes is the
     * exception and shows nothing when it is empty, because there the label would promise an
     * entry that the user cannot make (see show_last_update and show_impact)
     *
     * @param string $html_code the html shown behind the label
     * @param msg_id $ui_msg_code_id the message id of the field label
     * @return string the html behind its label
     */
    function label_with_html(string $html_code, msg_id $ui_msg_code_id): string
    {
        global $mtr;

        return $mtr->txt($ui_msg_code_id) . def::FALLBACK_LABEL_SEPARATOR . $html_code;
    }

    /**
     * @param view|component|component_link|term_view|db_object $dbo the object whose display style is shown
     * @return string the labeled name of the display style (the label alone if no style is set)
     */
    function show_style(view|component|component_link|term_view|db_object $dbo): string
    {
        global $ui_sys;
        $result = '';
        // guarded by class, because only a view, a component and the two links have a display
        // style (the link style overwrites the style of the linked object) and a mis-assigned
        // seed component must not stop the page with a fatal
        if ($dbo instanceof view
            or $dbo instanceof component
            or $dbo instanceof component_link
            or $dbo instanceof term_view) {
            $result = $this->show_field_labeled(
                $ui_sys?->typ_lst_cache?->msk_sty?->name($dbo->get_style_id()) ?? '',
                msg_id::FORM_SELECT_VIEW_STYLE);
        } else {
            log_err($dbo::class . ' is not expected to have a display style');
        }
        return $result;
    }

    /**
     * @param component|db_object $dbo the component whose calculation formula is shown
     * @return string the linked name of the formula behind its label
     *                (the label alone if no formula is set or known)
     */
    function show_formula(component|db_object $dbo): string
    {
        global $ui_sys;
        $result = '';
        // guarded by class, because only a component links a calculation formula and a
        // mis-assigned seed component must not stop the page with a fatal
        if ($dbo instanceof component) {
            $html_code = '';
            // resolve the name from the request cache, because the page url and the
            // api message only carry the formula id
            if ($dbo->formula_id != null) {
                $frm = $ui_sys?->frm_lst?->get($dbo->formula_id);
                // name_link() returns safe html, so it is added behind the label unescaped
                $html_code = $frm?->name_link() ?? '';
            }
            $result = $this->label_with_html($html_code, msg_id::FORM_SELECT_FORMULA);
        } else {
            log_err($dbo::class . ' is not expected to have a calculation formula');
        }
        return $result;
    }

    /**
     * the component page names the linked component together with the type of that link, because
     * the type says how the two components belong together and is meaningless without the name
     *
     * @param component|db_object $dbo the component whose linked component is shown
     * @return string the linked name of the linked component with its link type behind the label
     *                (the label alone if no component is linked or the linked one is not known)
     */
    function show_linked_component(component|db_object $dbo): string
    {
        global $ui_sys;
        $result = '';
        // guarded by class, because only a component links another component and a
        // mis-assigned seed component must not stop the page with a fatal
        if ($dbo instanceof component) {
            // resolve the name from the request cache, because the page url and the
            // api message only carry the component id
            $cmp = $ui_sys?->typ_lst_cache?->get_component_by_id($dbo->linked_component_id);
            // name_link() returns safe html, so it is added behind the label unescaped
            $html_code = $cmp?->name_link([], '', views::COMPONENT) ?? '';
            $type_name = $ui_sys?->typ_lst_cache?->cmp_lnk_typ?->name($dbo->component_link_type_id);
            // the link type says how the two components belong together, so it is only useful
            // behind the name of the linked component
            if ($html_code != '' and $type_name != '') {
                $html_code .= ' (' . $this->esc($type_name) . ')';
            }
            $result = $this->label_with_html($html_code, msg_id::SHOW_FIELD_LINKED_COMPONENT);
        } else {
            log_err($dbo::class . ' is not expected to link another component');
        }
        return $result;
    }

    /**
     * @param triple|db_object $dbo the triple whose weight is shown
     * @return string the weight behind its label as read only text (empty if no weight is set)
     */
    function show_weight(triple|db_object $dbo): string
    {
        $result = '';
        // guarded by class, because only a triple has a weight and a mis-assigned seed
        // component must not stop the page with a fatal
        if ($dbo instanceof triple) {
            $result = $this->show_field_labeled((string)($dbo->weight ?? ''), msg_id::FORM_FIELD_WEIGHT);
        } else {
            log_err($dbo::class . ' is not expected to have a weight');
        }
        return $result;
    }

    /**
     * @param triple|db_object $dbo the triple whose condition formula is shown
     * @return string the linked name of the condition formula behind its label
     *                (empty if no condition is set or the formula is not known)
     */
    function show_condition_formula(triple|db_object $dbo): string
    {
        $result = '';
        // guarded by class, because only a triple has a condition formula and a mis-assigned
        // seed component must not stop the page with a fatal
        if ($dbo instanceof triple) {
            // the api sends the formula itself for a page request, so the name needs no cache;
            // name_link() returns safe html, so it is added behind the label unescaped
            $result = $this->label_with_html(
                $dbo->condition?->name_link() ?? '', msg_id::FORM_FIELD_CONDITION_FORMULA);
        } else {
            log_err($dbo::class . ' is not expected to have a condition formula');
        }
        return $result;
    }

    /**
     * @param value|db_object $dbo the value whose source is shown
     * @param source_list|null $src_lst the frontend cache used to name a source known by id only
     * @return string the linked name of the source behind its label
     *                (empty if the value has no source or the source is not known)
     */
    function show_source(value|db_object $dbo, ?source_list $src_lst = null): string
    {
        $result = '';
        // guarded by class, because only a value links a source and a mis-assigned
        // seed component must not stop the page with a fatal
        if ($dbo instanceof value) {
            $src = $dbo->src;
            // the api sends the source itself for a page request, but a value built from a url
            // carries only the source id (see value::set_source_id), so the name of such a source
            // is taken from the frontend cache - without it the page would show no source at all
            if ($src?->name() == '' and $src?->id() != 0) {
                $src = $src_lst?->get($src->id());
            }
            // name_link() returns safe html, so it is added behind the label unescaped
            $html_code = '';
            if ($src?->name() != '') {
                $html_code = $src->name_link();
            }
            $result = $this->label_with_html($html_code, msg_id::FORM_SELECT_SOURCE);
        } else {
            log_err($dbo::class . ' is not expected to have a source');
        }
        return $result;
    }

    /**
     * @param source|db_object $dbo the source whose url is shown
     * @return string the url of the source as a link behind its label (empty if the source has no url)
     */
    function show_source_url(source|db_object $dbo): string
    {
        // the link is created by ui_base, so the url escaping lives in one place
        return $this->label_with_html(new ui_base()->source_url_link($dbo), msg_id::FORM_FIELD_URL);
    }

    /**
     * @param source|db_object $dbo the source whose doi is shown
     * @return string the doi of the source as a link to doi.org behind its label
     *                (empty if the source has no doi)
     */
    function show_source_doi(source|db_object $dbo): string
    {
        // the link is created by ui_base, so the doi escaping lives in one place
        return $this->label_with_html(new ui_base()->source_doi_link($dbo), msg_id::FORM_FIELD_DOI);
    }

    /**
     * unlike a user-settable field the last update time is written by the system, so an unset
     * time shows nothing at all instead of the lonely label: the label of an empty field tells
     * the user that the object has a field that they can still fill, which does not apply here
     *
     * @param sandbox_value|ref|formula|db_object $dbo the value, result, reference or formula
     *                                                 whose last update time is shown
     * @return string the time of the last update behind its label in the user's time format
     *                (empty if the object has never been updated e.g. a not yet saved value)
     */
    function show_last_update(sandbox_value|ref|formula|db_object $dbo): string
    {
        global $ui_sys;

        $result = '';
        // guarded by class, because only a value, a result, a reference and a formula track the
        // time of the last update and a mis-assigned seed component must not stop the page
        if ($dbo instanceof sandbox_value or $dbo instanceof formula) {
            $upd = $dbo->last_update;
        } elseif ($dbo instanceof ref) {
            // the reference keeps the api time text, so it is parsed here for the display format
            $upd = null;
            if ($dbo->last_update != null) {
                $lib = new library();
                $upd = $lib->get_datetime($dbo->last_update, $dbo->dsp_id(), 'show last update');
            }
        } else {
            $upd = null;
            log_err($dbo::class . ' is not expected to have a last update time');
        }
        if ($upd != null) {
            $result = $this->show_field_labeled(
                date_format($upd, $ui_sys->cfg->date_time_format()),
                msg_id::SYSTEM_DB_FIELD_LAST_UPDATE);
        }
        return $result;
    }

    /**
     * @param result|db_object $dbo the result whose value and phrase group is shown
     * @return string the result phrases with links followed by the calculated number,
     *                e.g. 'increase, percent = 0.79%' (empty if no number is calculated yet)
     */
    function show_result_value(result|db_object $dbo): string
    {
        $result = '';
        // guarded by class, because only a result combines a calculated number with a phrase
        // group and a mis-assigned seed component must not stop the page with a fatal
        if ($dbo instanceof result) {
            $msg = new user_message();
            if ($dbo->val_formatted($msg) != '') {
                // display_linked() returns safe html links, so it is combined unescaped
                $result = $dbo->display_linked() . ' = ' . $this->esc($dbo->val_formatted($msg));
            }
        } else {
            log_err($dbo::class . ' is not expected to have a calculated number');
        }
        return $result;
    }

    /**
     * @param result|db_object $dbo the result whose creating formula is shown
     * @return string the linked name of the formula that calculated the result behind its
     *                label (empty if the formula is not known)
     */
    function show_result_formula(result|db_object $dbo): string
    {
        $result = '';
        // guarded by class, because only a result is created by exactly one formula and a
        // mis-assigned seed component must not stop the page with a fatal
        if ($dbo instanceof result) {
            // the api sends the formula with the name for a page request; name_link() returns
            // safe html, so it is added behind the label unescaped
            $html_code = '';
            if ($dbo->frm?->name() != '') {
                $html_code = $dbo->frm->name_link();
            }
            $result = $this->label_with_html($html_code, msg_id::FORM_SELECT_FORMULA);
        } else {
            log_err($dbo::class . ' is not expected to be created by a formula');
        }
        return $result;
    }

    /**
     * @param result|db_object $dbo the result whose formula is shown with the numbers used
     * @param user_message $msg to report a component that is assigned to another object than a result
     * @param array $url_arr the url vars of the calling page for the back link of the numbers
     * @return string the right side of the formula with each number linked to its value or result,
     *                empty if the numbers used are not known
     */
    function show_result_expression(result|db_object $dbo, user_message $msg, array $url_arr = []): string
    {
        $result = '';
        // guarded by class, because only a result has the numbers used for its calculation and a
        // mis-assigned seed component must not stop the page with a fatal
        if ($dbo instanceof result) {
            $result = $dbo->expression_figures_link($msg, $url_arr);
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to be calculated by a formula', $msg);
        }
        return $result;
    }

    /**
     * @param formula|db_object $dbo the formula whose all-values-needed flag is shown
     * @return string the translated flag label, because the label alone says all for a boolean
     *                (empty if the formula calculates also with missing values, the default)
     */
    function show_all_values_needed(formula|db_object $dbo): string
    {
        global $mtr;

        $result = '';
        // guarded by class, because only a formula has the all-values-needed flag and a
        // mis-assigned seed component must not stop the page with a fatal
        if ($dbo instanceof formula) {
            if ($dbo->need_all()) {
                $result = $mtr->txt(msg_id::FORM_FIELD_FORMULA_ALL_VARS);
            }
        } else {
            log_err($dbo::class . ' is not expected to have the all values needed flag');
        }
        return $result;
    }

    /**
     * like the last update time the impact is written by the system, so a not yet ranked
     * reference shows nothing at all instead of the lonely label (see show_last_update)
     *
     * @param ref|db_object $dbo the reference whose impact is shown
     * @return string the impact number behind its label as read only text, because the impact
     *                is calculated by the system and can never be changed by the user
     *                (empty if the impact has not yet been calculated)
     */
    function show_impact(ref|db_object $dbo): string
    {
        $result = '';
        // guarded by class, because a mis-assigned seed component must not stop the page
        if ($dbo instanceof ref) {
            // strict, because zero is a calculated impact and not a missing one
            if ($dbo->impact !== null) {
                $result = $this->show_field_labeled(
                    (string)$dbo->impact, msg_id::SYSTEM_DB_FIELD_IMPACT);
            }
        } else {
            log_err($dbo::class . ' is not expected to show the impact');
        }
        return $result;
    }

    /**
     * @param component|db_object $dbo the component whose row phrase is shown
     * @param phrase_list $phr_lst the request cache with the preloaded phrases
     * @return string the labeled link of the row phrase (empty if not set or not known)
     */
    function show_row_phrase(component|db_object $dbo, phrase_list $phr_lst): string
    {
        $result = '';
        if ($dbo instanceof component) {
            $result = $this->component_phrase($dbo->row_phrase, $phr_lst, msg_id::FORM_SELECT_PHRASE_ROW);
        } else {
            log_err($dbo::class . ' is not expected to have a row phrase');
        }
        return $result;
    }

    /**
     * @param component|db_object $dbo the component whose column phrase is shown
     * @param phrase_list $phr_lst the request cache with the preloaded phrases
     * @return string the labeled link of the column phrase (empty if not set or not known)
     */
    function show_col_phrase(component|db_object $dbo, phrase_list $phr_lst): string
    {
        $result = '';
        if ($dbo instanceof component) {
            $result = $this->component_phrase($dbo->col_phrase, $phr_lst, msg_id::FORM_SELECT_PHRASE_COL);
        } else {
            log_err($dbo::class . ' is not expected to have a column phrase');
        }
        return $result;
    }

    /**
     * @param component|db_object $dbo the component whose sub column phrase is shown
     * @param phrase_list $phr_lst the request cache with the preloaded phrases
     * @return string the labeled link of the sub column phrase (empty if not set or not known)
     */
    function show_col_sub_phrase(component|db_object $dbo, phrase_list $phr_lst): string
    {
        $result = '';
        if ($dbo instanceof component) {
            $result = $this->component_phrase($dbo->col_sub_phrase, $phr_lst, msg_id::FORM_SELECT_PHRASE_COL_SUB);
        } else {
            log_err($dbo::class . ' is not expected to have a sub column phrase');
        }
        return $result;
    }

    /**
     * the labeled link of one layout phrase (row, column or sub column) of a component; the
     * shared part of show_row_phrase, show_col_phrase and show_col_sub_phrase
     * @param int|null $phr_id the id of the layout phrase or null if the field is not set
     * @param phrase_list $phr_lst the request cache with the preloaded phrases
     * @param msg_id $ui_msg_code_id the message id of the field label
     * @return string the labeled phrase link (empty if the phrase is not set or not known)
     */
    private function component_phrase(?int $phr_id, phrase_list $phr_lst, msg_id $ui_msg_code_id): string
    {
        $html_code = '';
        if ($phr_id != null) {
            // resolve the name from the request cache, because the page url and the api
            // message only carry the phrase id
            $phr = $phr_lst->get($phr_id);
            $html_code = $phr?->name_link() ?? '';
        }
        return $this->label_with_html($html_code, $ui_msg_code_id);
    }

    /**
     * @param sandbox|db_object $dbo the object whose owner is shown
     * @return string the name of the user who owns the object (empty if the owner is not known)
     */
    function show_owner(sandbox|db_object $dbo): string
    {
        $result = '';
        // guarded by class, because only a sandbox object has an owner and a mis-assigned
        // seed component must not stop the page with a fatal
        if ($dbo instanceof sandbox) {
            $result = $this->esc($dbo->owner_name());
        } else {
            log_err($dbo::class . ' is not expected to have an owner');
        }
        return $result;
    }

    /**
     * @param word|db_object $dbo the word
     * @return string the user-readable name of the word's phrase type (empty if no type is set)
     */
    function show_phrase_type(word|db_object $dbo, user_message $msg): string
    {
        $result = '';
        $type_id = $dbo->type_id($msg);
        $phr_typ = type_lists::phrase_types($msg);
        if ($type_id !== null and $phr_typ != null) {
            $result = $this->esc($phr_typ->name($type_id));
        }
        return $result;
    }

    /**
     * @param ref|db_object $dbo the object
     * @return string the html code to show the object reference type to the user
     */
    function show_ref_type(ref|db_object $dbo): string
    {
        return $this->show_field_labeled($dbo->type_name(), msg_id::FORM_SELECT_REF_TYPE);
    }

    /**
     * @param ref|db_object $dbo the object
     * @return string the external key of the reference behind its label (empty if not yet set)
     */
    function show_ref_key(ref|db_object $dbo): string
    {
        // a new reference of an add form has no external key yet
        return $this->show_field_labeled($dbo->external_key() ?? '', msg_id::FORM_FIELD_EXTERNAL_KEY);
    }

    /**
     * @param ref|db_object $dbo the object
     * @return string the linked name of the source of the reference behind its label
     *                (empty if no source is set or only the source id is known)
     */
    function show_ref_source(ref|db_object $dbo): string
    {
        // the api sends the source with the name for a page request; name_link() returns
        // safe html, so it is added behind the label unescaped
        $html_code = '';
        if ($dbo->source()?->name() != '') {
            $html_code = $dbo->source()->name_link();
        }
        return $this->label_with_html($html_code, msg_id::FORM_SELECT_SOURCE);
    }

    /**
     * @param ref|db_object $dbo the object
     * @return string the url of the reference as a link to the external page behind its label
     *                (empty if no url is set e.g. for a new reference of an add form)
     */
    function show_ref_url(ref|db_object $dbo): string
    {
        $html_code = '';
        $url = $dbo->url();
        if ($url != null and $url != '') {
            $html = new html_base();
            // the url is user-settable, but html_base::ref escapes the shown name
            // and drops the link if the scheme is not one of the allowed ones
            $html_code = $html->ref($url, $url);
        }
        return $this->label_with_html($html_code, msg_id::FORM_FIELD_URL);
    }

    /**
     * @param ref|db_object $dbo the reference whose linked phrase is shown
     * @return string the linked name of the word or triple this reference belongs to behind
     *                its label (empty if the phrase is not set or only its id is known)
     */
    function show_ref_phrase(ref|db_object $dbo): string
    {
        $result = '';
        // guarded by class, because only a reference links a single phrase and a mis-assigned
        // seed component must not stop the page with a fatal
        if ($dbo instanceof ref) {
            // the api sends the phrase with the name for a page request; name_link() returns
            // safe html, so it is added behind the label unescaped
            $html_code = '';
            if ($dbo->phrase()->name() != '') {
                $html_code = $dbo->phrase()->name_link();
            }
            $result = $this->label_with_html($html_code, msg_id::FORM_SELECT_PHRASE);
        } else {
            log_err($dbo::class . ' is not expected to link a single phrase');
        }
        return $result;
    }

    /**
     * TODO Prio 1 fill with the correct field
     * @param db_object $dbo the object
     * @return string the html code to show the object name to the user
     */
    function show_usage(db_object $dbo): string
    {
        return $this->esc($dbo->name());
    }

    /**
     * @param view_relation|db_object $dbo the object
     * @return string|null the html code to show the object name to the user
     */
    function show_parent_view(view_relation|db_object $dbo): string|null
    {
        return $this->esc($dbo->parent()?->name());
    }

    /**
     * @param view_relation|db_object $dbo the object
     * @return string|null the html code to show the object name to the user
     */
    function show_child_view(view_relation|db_object $dbo): string|null
    {
        return $this->esc($dbo->child()?->name());
    }

    /**
     * the link type, the order number and the start position stand below each other on the link
     * pages, so each carries a label; the label is not taken from a form field, because one show
     * component serves the formula link, the term view, the component link and the view relation,
     * which all name their type field differently (see show_field_labeled)
     *
     * @param sandbox_link|db_object $dbo the link whose link type is shown
     * @return string the labeled name of the link type (empty if no type is set)
     */
    function show_link_type(sandbox_link|db_object $dbo): string
    {
        $result = '';
        // guarded by class so that a mis-assigned seed component cannot fatal
        if ($dbo instanceof sandbox_link) {
            $result = $this->show_field_labeled(
                $dbo->link_type()?->name() ?? '', msg_id::SHOW_FIELD_LINK_TYPE);
        } else {
            log_err($dbo::class . ' is not expected to have a link type');
        }
        return $result;
    }

    /**
     * @param view_relation|db_object $dbo the view relation whose start position is shown
     * @return string the labeled start position (empty if no start position is set)
     */
    function show_start_pos(view_relation|db_object $dbo): string
    {
        return $this->show_field_labeled($this->start_pos($dbo), msg_id::SHOW_FIELD_START_POS);
    }

    /**
     * the plain start position, used as the current value of the view relation form field
     * @param view_relation|db_object $dbo the view relation whose start position is read
     * @return string the start position of the relation (empty if no start position is set)
     */
    private function start_pos(view_relation|db_object $dbo): string
    {
        $result = '';
        // guarded by class so that a mis-assigned seed component cannot fatal
        if ($dbo instanceof view_relation) {
            $result = (string)($dbo->start_pos ?? '');
        } else {
            log_err($dbo::class . ' is not expected to have a start position');
        }
        return $result;
    }

    /**
     * @param formula_link|component_link|term_view|db_object $dbo the link whose order number is shown
     * @return string the labeled order number (empty if no order number is set)
     */
    function show_order_nbr(formula_link|component_link|term_view|db_object $dbo): string
    {
        return $this->show_field_labeled($this->order_nbr($dbo), msg_id::SHOW_FIELD_ORDER_NBR);
    }

    /**
     * the plain order number, used as the current value of the link form field
     * @param formula_link|component_link|term_view|db_object $dbo the link whose order number is read
     * @return string the order number of the link (empty if no order number is set)
     */
    private function order_nbr(formula_link|component_link|term_view|db_object $dbo): string
    {
        $result = '';
        // guarded by class so that a mis-assigned seed component cannot fatal
        if ($dbo instanceof formula_link
            or $dbo instanceof component_link
            or $dbo instanceof term_view) {
            $result = (string)($dbo->order_nbr ?? '');
        } else {
            log_err($dbo::class . ' is not expected to have an order number');
        }
        return $result;
    }

    /**
     * TODO Prio 1 fill with the correct field
     * @param db_object $dbo the object
     * @return string the html code to show the object name to the user
     */
    function result(db_object $dbo): string
    {
        return $this->esc($dbo->name());
    }

    /**
     * TODO Prio 1 fill with the correct field
     * @param db_object $dbo the object
     * @return string the html code to show the object name to the user
     */
    function used_as_text(db_object $dbo): string
    {
        return $this->esc($dbo->name());
    }

    /**
     * TODO Prio 1 fill with the correct field
     * @param db_object $dbo the object
     * @return string the html code to show the object name to the user
     */
    function used_as_text_link(db_object $dbo): string
    {
        return $this->esc($dbo->name());
    }

    /**
     * @param db_object|type_object $dbo the object
     * @return string the html code to request the object name from the user
     */
    /**
     * an editable text field of an edit / add form that also sends the unchanged db value as the
     * '8'-prefixed pre value, so the confirm view can show the value before the change and detect which
     * fields the user actually changed (see url_var::PRE)
     *
     * TODO Prio 1 send the '8'-prefixed pre value for the remaining select fields: the share and
     *   protection selects already send it (see sandbox::share_type_selector / protection_type_selector);
     *   still missing are the phrase type, the view and the triple from / verb / to so the confirm diff
     *   is complete for every object type and field
     *
     * @param string $url_id the url var name of the field e.g. url_var::NAME
     * @param msg_id $label the field label message id
     * @param string|null $value the current db value shown in the field and kept as the pre value
     * @param string $style_text the column style of the field
     * @param db_object|type_object|null $dbo the object, used to keep the original db snapshot as the
     *                       '8' pre value on a re-render (e.g. after a save error) instead of the change
     * @return string the html code of the editable field plus the hidden pre value
     */
    private function form_field_tracked(
        string                     $url_id,
        msg_id                     $label,
        ?string                    $value,
        string                     $style_text,
        db_object|type_object|null $dbo = null
    ): string
    {
        $html = new html_base();
        $value = $value ?? '';
        // on a re-render keep the original db snapshot from the url, else the unchanged value is the snap
        $pre = ($dbo instanceof db_object) ? ($dbo->pre_value($url_id) ?? $value) : $value;
        return $html->form_field($url_id, $label, $value, html_base::INPUT_TEXT, '', $style_text)
            . $html->form_hidden(url_var::PRE . $url_id, $pre);
    }

    function form_name(db_object|type_object $dbo, string $style_text): string
    {
        // the stored name, so that a save of the form keeps e.g. the ß of "Maße" also on a Swiss German page
        $name = ($dbo instanceof sandbox_named) ? $dbo->name_to_edit() : $dbo->name();
        return $this->form_field_tracked(url_var::NAME, msg_id::FORM_FIELD_NAME, $name, $style_text, $dbo);
    }

    /**
     * the one field form that adds a word by its name without the confirm view: the hidden word add mask
     * with the confirmed step lets url_to_action write the word directly, the backend refuses a name that
     * is already used by a term and after the write the new word is shown with its default view
     *
     * @param string $style_text the formatting code of the name field
     * @return string the html code of the name field, the hidden write vars and the add button
     */
    function form_word_add_simple(string $style_text = view_styles::COL_SM_12): string
    {
        $html = new html_base();
        global $mtr;
        $result = $html->form_field(url_var::NAME, msg_id::FORM_FIELD_NAME, '', html_base::INPUT_TEXT, '', $style_text);
        $result .= $html->form_view_hidden(views::WORD_ADD_DETAIL);
        $result .= $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRMED);
        $result .= $html->form_view_hidden(views::WORD, prefix: url_var::BACK);
        $result .= $html->button_bs($mtr->txt(msg_id::SYSTEM_BUTTON_ADD), '', '', url_var::POST_SUBMIT);
        return $result;
    }

    /**
     * one field for the name of a new triple and an add button that writes the triple directly,
     * so like form_word_add_simple the hidden triple add mask with the confirmed step lets
     * url_to_action save the triple without the confirm view and show the new triple afterwards
     *
     * @param string $style_text the css style of the name field e.g. to set the width
     * @return string the html code of the name field and the add button
     */
    function form_triple_add_simple(string $style_text = view_styles::COL_SM_12): string
    {
        $html = new html_base();
        global $mtr;
        $result = $html->form_field(url_var::NAME, msg_id::FORM_FIELD_NAME, '', html_base::INPUT_TEXT, '', $style_text);
        $result .= $html->form_view_hidden(views::TRIPLE_ADD_DETAIL);
        $result .= $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRMED);
        $result .= $html->form_view_hidden(views::TRIPLE, prefix: url_var::BACK);
        $result .= $html->button_bs($mtr->txt(msg_id::SYSTEM_BUTTON_ADD), '', '', url_var::POST_SUBMIT);
        return $result;
    }

    /**
     * @param db_object|type_object $dbo
     * @return string the html code to request the description from the user
     */
    function form_description(db_object|type_object $dbo): string
    {
        // the stored description, so that a save of the form keeps the text also on the page of a regional variant
        $description = ($dbo instanceof sandbox_named) ? ($dbo->description_to_edit() ?? '') : $dbo->get_description();
        return $this->form_field_tracked(
            url_var::DESCRIPTION, msg_id::FORM_FIELD_DESCRIPTION, $description, view_styles::COL_SM_12, $dbo);
    }

    /**
     * edit field for the code id that links a database row to program code, e.g. of a source;
     * the code id is only shown to an admin or a developer (see user::can_see_code_id), and
     * only a user whose profile may also change it gets the input field, an admin sees the
     * code id as read only text
     *
     * @param sandbox_code_id|db_object $dbo the object with the code id used until now
     * @return string the html code of the code id field, '' if the user may not see it
     */
    function form_field_code_id(sandbox_code_id|db_object $dbo): string
    {
        global $ui_sys;

        $result = '';
        // guarded by class, because only a code id object has a code id and a mis-assigned
        // seed component must not stop the page with a fatal
        if ($dbo instanceof sandbox_code_id) {
            // read with ?? first, because a method call after ?-> does not guard an unset typed property
            if (($ui_sys->usr ?? null)?->can_see_code_id() ?? false) {
                if ($ui_sys->usr->can_set_code_id()) {
                    $result = $this->form_field_tracked(
                        url_var::CODE_ID,
                        msg_id::SYSTEM_DB_FIELD_CODE_ID,
                        $dbo->code_id,
                        view_styles::COL_SM_4,
                        $dbo);
                } else {
                    // an admin may see but not change the code id
                    $result = $this->show_field_labeled($dbo->code_id ?? '', msg_id::SYSTEM_DB_FIELD_CODE_ID);
                }
            }
        } else {
            log_err($dbo::class . ' is not expected to have a code id');
        }
        return $result;
    }

    /**
     * edit fields for the user interface message links of a component: the ui message code id
     * with its vars, its exception message and the exception value; like the code id the fields
     * are only shown to an admin or a developer (see user::can_see_code_id), and only a user
     * whose profile may also change them gets the input fields, an admin sees them as read
     * only text
     *
     * @param component|db_object $dbo the component with the ui message links used until now
     * @return string the html code of the ui message fields, '' if the user may not see them
     */
    function form_field_ui_msg(component|db_object $dbo): string
    {
        global $ui_sys;

        $result = '';
        // guarded by class, because only a component has ui message links and a mis-assigned
        // seed component must not stop the page with a fatal
        if ($dbo instanceof component) {
            // read with ?? first, because a method call after ?-> does not guard an unset typed property
            if (($ui_sys->usr ?? null)?->can_see_code_id() ?? false) {
                $val_exp = $dbo->ui_msg_value_exception;
                if ($ui_sys->usr->can_set_code_id()) {
                    $result = $this->form_field_tracked(
                            url_var::UI_MSG_CODE_ID,
                            msg_id::SYSTEM_DB_FIELD_UI_MSG_CODE_ID,
                            $dbo->ui_msg_code_id?->value,
                            view_styles::COL_SM_4,
                            $dbo)
                        . $this->form_field_tracked(
                            url_var::UI_MSG_CODE_ID_VARS,
                            msg_id::SYSTEM_DB_FIELD_UI_MSG_CODE_ID_VARS,
                            $dbo->ui_msg_code_id_vars?->value,
                            view_styles::COL_SM_4,
                            $dbo)
                        . $this->form_field_tracked(
                            url_var::UI_MSG_CODE_ID_EXCEPTION,
                            msg_id::SYSTEM_DB_FIELD_UI_MSG_CODE_ID_EXCEPTION,
                            $dbo->ui_msg_code_id_exception?->value,
                            view_styles::COL_SM_4,
                            $dbo)
                        . $this->form_field_tracked(
                            url_var::UI_MSG_VALUE_EXCEPTION,
                            msg_id::SYSTEM_DB_FIELD_UI_MSG_VALUE_EXCEPTION,
                            $val_exp === null ? null : strval($val_exp),
                            view_styles::COL_SM_4,
                            $dbo);
                } else {
                    // an admin may see but not change the ui message links
                    $result = $this->show_field_labeled(
                            $dbo->ui_msg_code_id?->value ?? '',
                            msg_id::SYSTEM_DB_FIELD_UI_MSG_CODE_ID)
                        . $this->show_field_labeled(
                            $dbo->ui_msg_code_id_vars?->value ?? '',
                            msg_id::SYSTEM_DB_FIELD_UI_MSG_CODE_ID_VARS)
                        . $this->show_field_labeled(
                            $dbo->ui_msg_code_id_exception?->value ?? '',
                            msg_id::SYSTEM_DB_FIELD_UI_MSG_CODE_ID_EXCEPTION)
                        . $this->show_field_labeled(
                            $val_exp === null ? '' : strval($val_exp),
                            msg_id::SYSTEM_DB_FIELD_UI_MSG_VALUE_EXCEPTION);
                }
            }
        } else {
            log_err($dbo::class . ' is not expected to have ui message links');
        }
        return $result;
    }

    /**
     * @param db_object $dbo the object
     * @return string the html code to request the object plural from the user
     */
    function form_field_plural(db_object $dbo, string $style_text): string
    {
        return $this->form_field_tracked(url_var::PLURAL, msg_id::FORM_FIELD_PLURAL, $dbo->get_plural(), $style_text, $dbo);
    }

    /**
     * request the verb name if used the other way round
     * e.g. if Zurich is part of Switzerland, Switzerland contains Zurich and "contains" is the reverse name for "ia part of"
     * with the stored value as the '8' pre value, so that the confirm view shows only a changed reverse name
     * @param db_object $dbo the object
     * @param string $style_text the column style of the field e.g. col-md-4
     * @return string the html code to request the verb name used if the triple is used the other way round
     */
    function form_field_reverse(db_object $dbo, string $style_text): string
    {
        return $this->form_field_tracked(url_var::REVERSE, msg_id::FORM_FIELD_REVERSE, $dbo->reverse(), $style_text, $dbo);
    }

    /**
     * request the verb name if used the other way round
     * e.g. if Zurich is part of Switzerland, Switzerland contains Zurich and "contains" is the reverse name for "ia part of"
     * with the stored value as the '8' pre value, so that the confirm view shows only a changed plural reverse name
     * @param db_object $dbo the object
     * @param string $style_text the column style of the field e.g. col-md-4
     * @return string the html code to request the verb name used if the triple is used the other way round
     */
    function form_field_plural_reverse(db_object $dbo, string $style_text): string
    {
        return $this->form_field_tracked(url_var::REVERSE_PLURAL, msg_id::FORM_FIELD_PLURAL_REVERSE, $dbo->plural_reverse(), $style_text, $dbo);
    }

    /**
     * request the verb name if used in a formula
     * with the stored value as the '8' pre value, so that the confirm view shows only a changed name in formulas
     * @param db_object $dbo the object
     * @param string $style_text the column style of the field e.g. col-md-4
     * @return string the html code to request the verb name used in a formula
     */
    function form_field_name_in_formulas(db_object $dbo, string $style_text): string
    {
        return $this->form_field_tracked(url_var::NAME_IN_FORMULA, msg_id::FORM_FIELD_NAME_IN_FORMULAS, $dbo->formula_name(), $style_text, $dbo);
    }

    /**
     * request the external kay of a reference
     * @param ref|db_object $dbo the reference object
     * @return string the html code to request the verb name used in a formula
     */
    function form_field_ref_key(ref|db_object $dbo, string $style_text): string
    {
        $html = new html_base();
        $ref_key = $dbo->external_key();
        if ($ref_key == null) {
            $ref_key = '';
        }
        return $html->form_field(
            url_var::EXTERNAL_KEY,
            msg_id::FORM_FIELD_EXTERNAL_KEY,
            $ref_key,
            html_base::INPUT_TEXT,
            '', $style_text
        );
    }

    /**
     * edit field for the triple weight
     * @param triple|db_object $trp the triple object
     * @return string the html code to request the triple weight from the user
     */
    function form_field_weight(triple|db_object $trp): string
    {
        $html = new html_base();
        $weight = $trp->weight;
        if ($weight == null) {
            $weight = '';
        }
        return $html->form_field(
            url_var::WEIGHT,
            msg_id::FORM_FIELD_WEIGHT,
            $weight,
            html_base::INPUT_PERCENT,
            '', view_styles::COL_SM_1
        );
    }

    /**
     * the number, text, time or geolocation field of the value form with the opening value as the
     * hidden pre value, so that the confirm view shows only a changed value (see url_var::PRE)
     *
     * @param db_object $dbo the value that the user changes
     * @param string $style_text the formatting code of the value field
     * @param user_message $msg to report a value that cannot be shown
     * @return string the html code of the value field and the hidden pre value
     */
    function form_num_value(db_object $dbo, string $style_text, user_message $msg): string
    {
        $html = new html_base();
        $result = '';
        // the value form is only opened for a value or a result, so any other object is a program error
        if ($dbo instanceof sandbox_value) {
            [$url_id, $label_id, $input, $value] = $this->value_field_by_type($dbo);
            // on a re-render keep the original db snapshot from the url, else the unchanged value is the snap
            $pre = $dbo->pre_value($url_id) ?? (string)$value;
            $result = $html->form_field($url_id, $label_id, $value, $input, '', $style_text)
                . $html->form_hidden(url_var::PRE . $url_id, $pre);
        } else {
            log_err_msg('the value form got ' . get_debug_type($dbo) . ' instead of a value or result', $msg);
        }
        return $result;
    }

    /**
     * the one field form that overwrites the number, text, time or geolocation of a value or the number of a result
     * without the confirm view: the hidden edit mask with the confirmed step lets url_to_action write the change
     * directly as the user overwrite and after the write the value or result is shown with its default view
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the value or result that the user overwrites
     * @param string $style_text the formatting code of the value field
     * @return string the html code of the value field, the hidden write vars and the save button
     */
    function form_value_overwrite(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        string                                                $style_text = view_styles::COL_SM_12
    ): string
    {
        $result = '';
        // the overwrite view is only opened for a value or a result, so any other object is a program error
        if ($dbo instanceof sandbox_value) {
            $result = $this->form_value_overwrite_fields($dbo, $style_text);
        } else {
            log_err('the value overwrite form got ' . get_debug_type($dbo) . ' instead of a value or result');
        }
        return $result;
    }

    /**
     * @param sandbox_value $dbo the value or result that the user overwrites
     * @param string $style_text the formatting code of the value field
     * @return string the html code of the value field, the hidden write vars and the save button
     */
    private function form_value_overwrite_fields(sandbox_value $dbo, string $style_text): string
    {
        $html = new html_base();
        $edit_mask = views::VALUE_EDIT;
        $back_mask = views::VALUE;
        if ($dbo instanceof result) {
            $edit_mask = views::RESULT_EDIT;
            $back_mask = views::RESULT;
        }
        $id = (string)$dbo->id();
        $result = $this->form_field_value_by_type($dbo, $style_text);
        $result .= $html->form_view_hidden($edit_mask);
        $result .= $html->form_hidden(url_var::ID, $id);
        $result .= $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRMED);
        $result .= $html->form_view_hidden($back_mask, prefix: url_var::BACK);
        $result .= $html->form_hidden(url_var::BACK . url_var::ID, $id);
        $result .= $this->button_save();
        return $result;
    }

    /**
     * @param sandbox_value $dbo the value or result that the user overwrites
     * @param string $style_text the formatting code of the value field
     * @return string the html code of the text, time, geolocation or number field that matches the type of the value
     */
    private function form_field_value_by_type(sandbox_value $dbo, string $style_text): string
    {
        $html = new html_base();
        [$url_id, $label_id, $input, $value] = $this->value_field_by_type($dbo);
        return $html->form_field($url_id, $label_id, $value, $input, '', $style_text);
    }

    /**
     * @param sandbox_value $dbo the value or result that the user changes
     * @return array the url var, the label, the input type and the shown value of the field that matches
     *               the type of the value, so that the url var is the one that url_mapper reads
     */
    private function value_field_by_type(sandbox_value $dbo): array
    {
        if ($dbo->text_value() !== null) {
            $result = [url_var::VALUE_TEXT, msg_id::FORM_FIELD_TEXT_VALUE, html_base::INPUT_TEXT, $dbo->text_value()];
        } elseif ($dbo->time_value() !== null) {
            $time = $dbo->time_value()->format(sandbox_value::TIME_FORMAT);
            $result = [url_var::VALUE_TIME, msg_id::FORM_FIELD_TIME_VALUE, html_base::INPUT_TEXT, $time];
        } elseif ($dbo->geo_value() !== null) {
            $result = [url_var::VALUE_GEO, msg_id::FORM_FIELD_GEO_VALUE, html_base::INPUT_TEXT, $dbo->geo_value()];
        } else {
            $result = [url_var::NUMERIC_VALUE, msg_id::FORM_FIELD_VALUE, html_base::INPUT_NUMBER, $dbo->number()];
        }
        return $result;
    }

    /**
     * @return string the html code to request a url from the user
     */
    function form_field_url(db_object $dbo, string $style_text = ''): string
    {
        $html = new html_base();
        $url = $dbo->url();
        if ($url == null) {
            $url = '';
        }
        if ($style_text == '') {
            $style_text = view_styles::COL_SM_12;
        }
        return $html->form_field(
            url_var::URL,
            msg_id::FORM_FIELD_URL,
            $url,
            html_base::INPUT_TEXT,
            '',
            $style_text
        );
    }

    /**
     * @return string the html code to request a doi from the user
     */
    function form_field_doi(db_object $dbo, string $style_text = ''): string
    {
        $html = new html_base();
        $doi = $dbo->doi();
        if ($doi == null) {
            $doi = '';
        }
        if ($style_text == '') {
            $style_text = view_styles::COL_SM_12;
        }
        return $html->form_field(
            url_var::DOI,
            msg_id::FORM_FIELD_DOI,
            $doi,
            html_base::INPUT_TEXT,
            '',
            $style_text
        );
    }

    /**
     * @return string the html code to request the group name
     */
    function form_field_group_name(db_object $dbo): string
    {
        $html = new html_base();
        return $html->form_field(
            url_var::GROUP_NAME,
            msg_id::FORM_FIELD_GROUP,
            $dbo->name(),
            html_base::INPUT_TEXT,
            '',
            view_styles::COL_SM_8
        );
    }

    /**
     * @return string the html code to request the source group name
     */
    function form_field_source_group_name(db_object $dbo): string
    {
        return $this->form_field_source_group_or_phrases($dbo);
    }

    /**
     * @param db_object $dbo the value or result with the group name
     * @param string $style_text the width set by the view e.g. col-md-12, '' for 2/3 to leave room for a side field
     * @return string the html code to request the group name
     */
    function form_field_group_or_phrases(db_object $dbo, string $style_text): string
    {
        $html = new html_base();
        if ($style_text == '') {
            $style_text = view_styles::COL_SM_8;
        }
        $name = $dbo->name();
        // a value shows only a name given by a user, because its phrases are shown in the title
        if ($dbo instanceof sandbox_value) {
            $name = $dbo->grp->name;
        }
        return $html->form_field(
            url_var::GROUP_NAME,
            msg_id::FORM_FIELD_GROUP,
            $name,
            html_base::INPUT_TEXT,
            '',
            $style_text
        );
    }

    /**
     * the source group has its own url var and label, because the same form shows the group of
     * the result, which would else be overwritten and share the html id with this field
     * @param db_object $dbo the result with the group of the numbers it is calculated from
     * @return string the html code to request the source group name or a list of phrases
     */
    function form_field_source_group_or_phrases(db_object $dbo): string
    {
        $html = new html_base();
        $name = '';
        if ($dbo instanceof result) {
            $name = $dbo->src_grp?->name() ?? '';
        }
        return $html->form_field(
            url_var::SOURCE_GROUP_NAME,
            msg_id::FORM_FIELD_SOURCE_GROUP_OR_PHRASE_LIST,
            $name,
            html_base::INPUT_TEXT,
            '',
            view_styles::COL_SM_8
        );
    }

    /**
     * shows the current order number, so that saving the form does not drop it
     * @param formula_link|db_object $dbo the formula link that is added or changed
     * @return string the html code to request the formula link priority
     */
    function form_field_formula_link_priority(formula_link|db_object $dbo): string
    {
        $html = new html_base();
        return $html->form_field(
            url_var::FORMULA_LINK_PRIO,
            msg_id::FORM_FIELD_FORMULA_LINK_PRIO,
            $this->order_nbr($dbo),
            html_base::INPUT_INT
        );
    }

    /**
     * shows the current order number, so that saving the form does not drop it
     * @param term_view|db_object $dbo the view link that is added or changed
     * @return string the html code to request the view link priority
     */
    function form_field_view_link_priority(term_view|db_object $dbo): string
    {
        // TODO Prio 2 add priority to view relation
        $html = new html_base();
        return $html->form_field(
            url_var::VIEW_TERM_LINK_PRIO,
            msg_id::FORM_FIELD_VIEW_TERM_LINK_PRIO,
            $this->order_nbr($dbo),
            html_base::INPUT_INT
        );
    }

    /**
     * shows the current order number, so that saving the form does not drop it
     * @param component_link|db_object $dbo the component link that is added or changed
     * @return string the html code to request the component position
     */
    function form_field_component_link_order_number(component_link|db_object $dbo): string
    {
        $html = new html_base();
        return $html->form_field(
            url_var::POSITION,
            msg_id::FORM_SELECT_COMPONENT_LINK_ORDER_NUMBER,
            $this->order_nbr($dbo),
            html_base::INPUT_INT
        );
    }

    /**
     * @param view_relation|db_object $dbo the view relation that is added or changed
     * @return string the html code to request the view modification start position
     */
    function form_view_relation_pos(view_relation|db_object $dbo): string
    {
        $html = new html_base();
        return $html->form_field(
            url_var::POSITION,
            msg_id::FORM_FIELD_VIEW_RELATION_START_POS,
            $this->start_pos($dbo),
            html_base::INPUT_INT,
            '',
            view_styles::COL_SM_1
        );
    }

    /**
     * @return string the html code to request the selection name from the user
     */
    function form_field_selection_name(db_object|sandbox_list $dbo): string
    {
        $html = new html_base();
        return $html->form_field(
            url_var::NAME,
            msg_id::FORM_FIELD_NAME,
            $this->selection_value($dbo),
            html_base::INPUT_TEXT,
            '',
            view_styles::COL_SM_8
        );
    }

    /**
     * @return string the html code to request the selection description from the user
     */
    function form_field_selection_description(db_object|sandbox_list $dbo): string
    {
        $html = new html_base();
        return $html->form_field(
            url_var::GROUP_NAME,
            msg_id::FORM_FIELD_GROUP,
            $this->selection_value($dbo),
            html_base::INPUT_TEXT,
            '',
            view_styles::COL_SM_8
        );
    }

    /**
     * @return string the html code to request the selection text from the user
     */
    function form_field_selection_text(db_object $dbo): string
    {
        $html = new html_base();
        return $html->form_field(
            url_var::DESCRIPTION,
            msg_id::FORM_FIELD_GROUP,
            $this->selection_value($dbo),
            html_base::INPUT_TEXT,
            '',
            view_styles::COL_SM_8
        );
    }

    /**
     * pick a safe pre-fill value for a selection form field
     * - sandbox_list::name() wraps the result in quotes (e.g. '""' for an empty list),
     *   which breaks the surrounding HTML value="..." attribute
     * - name_pur() returns an empty string for empty lists and avoids the outer quotes
     * @param db_object|sandbox_list $dbo the backend object whose name should pre-fill the field
     * @return string the value to put into the input
     */
    private function selection_value(db_object|sandbox_list $dbo): string
    {
        if ($dbo instanceof sandbox_list) {
            $result = $dbo->name_pur();
        } else {
            $result = $dbo->name();
        }
        return $result;
    }

    /**
     * create the HTML code to select a word or triple
     * selected by the component type form_select_phrase
     * in this case there can be more than only component with the type form_select_phrase
     * all are used to select a phrase
     * but depending on the code_id different url fields and labels are used
     *
     * TODO Prio 2 move form_select_phrase_to to a const
     * TODO Prio 2 remove fixed pattern
     *
     * @param db_object|triple $dbo the frontend phrase object with the id used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg to report a problem of the load of the preselected phrase
     * @return string the html code to request the description from the user
     */
    function form_phrase(
        db_object|triple $dbo,
        string           $form_name,
        user_message     $msg,
        string           $code_id = '',
        ?phrase_list     $phr_lst = null,
        bool             $test_mode = false
    ): string
    {
        $lib = new library();
        // TODO Prio 2 use a pattern base on user entry
        $pattern = '';
        if ($test_mode) {
            $pattern = words::MATH;
        }

        // get the selected phrase id and, for a linked phrase, the phrase itself to show it preselected
        $id = $dbo->id();
        $selected = null;
        $name = url_var::PHRASE;
        $label_id = msg_id::FORM_SELECT_PHRASE;
        if ($code_id == components::FORM_PHRASE_FROM_CODE_ID) {
            $selected = $dbo->get_from();
            $id = $selected?->id();
            $name = url_var::PHRASE_FROM;
            $label_id = msg_id::FORM_SELECT_PHRASE_FROM;
        } elseif ($code_id == components::FORM_PHRASE_TO_CODE_ID) {
            $selected = $dbo->get_to();
            $id = $selected?->id();
            $name = url_var::PHRASE_TO;
            $label_id = msg_id::FORM_SELECT_PHRASE_TO;
        } elseif ($code_id == components::FORM_PHRASE_REF_CODE_ID) {
            // the phrase of the reference e.g. the word whose page has opened the add ref view
            $selected = $dbo->phrase();
            $id = $selected->id();
            $label_id = msg_id::FORM_SELECT_PHRASE_REF;
        } elseif ($code_id == components::FORM_PHRASE_ROW) {
            // TODO Prio 1 activate
            // $id = $dbo->phr_row?->id();
            $id = 1;
            $name = url_var::PHRASE_ROW;
            $label_id = msg_id::FORM_SELECT_PHRASE_ROW;
        } elseif ($code_id == components::FORM_PHRASE_COL) {
            // TODO Prio 1 activate
            //$id = $dbo->phr_col?->id();
            $id = 1;
            $name = url_var::PHRASE_COL;
            $label_id = msg_id::FORM_SELECT_PHRASE_COL;
        } elseif ($code_id == components::FORM_PHRASE_COL_SUB) {
            // TODO Prio 1 activate
            //$id = $dbo->phr_col2?->id();
            $id = 1;
            $name = url_var::PHRASE_COL_SUB;
            $label_id = msg_id::FORM_SELECT_PHRASE_COL_SUB;
        }
        if ($id == null) {
            $id = 0;
            // the add form of a new object has no selected phrase yet
            if ($dbo->id() != 0) {
                log_warning_on_msg('id missing in ' . $dbo->dsp_id(), $msg);
            }
        }

        // the from and to phrase of an existing triple cannot be changed
        if ($form_name == views::TRIPLE_EDIT and $selected != null) {
            $shown = $selected->obj()?->name() ?? '';
            return $this->form_link_read_only($name, $form_name, $id, $shown, $label_id, view_styles::COL_SM_4);
        }

        // use an empty list if none is provided so the selector renders without crashing
        $phr_lst ??= new phrase_list();
        if ($selected != null) {
            $phr_lst = $this->with_selected_phrase($phr_lst, $selected, $msg, $test_mode);
        }
        return $phr_lst->phrase_selector($name, $form_name, $id, $pattern, $label_id);
    }

    /**
     * the suggested phrases with the preselected phrase, because the selector shows a preselected
     * phrase only if it is part of the list, e.g. the from phrase of a triple or the word of a new
     * reference, which are mostly no often used phrases of the fallback list; a copy, so that the
     * list of the view stays unchanged
     *
     * @param phrase_list $phr_lst the suggested phrases e.g. the often used phrases of the fallback list
     * @param phrase $phr the preselected phrase, with its name e.g. the from phrase of a loaded triple
     *                    or with only its id e.g. the word of the add ref url
     * @param user_message $msg to report a problem of the phrase load
     * @param bool $test_mode true for a test render, which reads no phrase from the backend, so a
     *                        phrase with only its id is then only preselected if the list contains it
     * @return phrase_list the suggested phrases including the preselected phrase if its name is known
     */
    private function with_selected_phrase(
        phrase_list  $phr_lst,
        phrase       $phr,
        user_message $msg,
        bool         $test_mode
    ): phrase_list
    {
        $result = $phr_lst;
        $id = $phr->id();
        if ($id != 0 and !in_array($id, $phr_lst->id_lst())) {
            $found = new phrase_list();
            // via obj, because a phrase known only by its id e.g. from the url may have no object name
            if (($phr->obj()?->name() ?? '') != '') {
                $found->add($phr, $msg);
            } elseif (!$test_mode) {
                $found->load_by_ids([$id], $msg);
            }
            if (!$found->is_empty()) {
                $result = clone $phr_lst;
                $result->merge($found, $msg);
            }
        }
        return $result;
    }

    /**
     * create the HTML code to select one or more words or triples
     * TODO Prio 2 review
     *
     * @param db_object|triple|sandbox_list $dbo the frontend phrase object with the id used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @return string the html code to request the description from the user
     */
    function form_phrases(
        db_object|triple|sandbox_list $dbo,
        string                        $form_name,
        string                        $code_id = '',
        ?phrase_list                  $phr_lst = null,
        bool                          $test_mode = false
    ): string
    {
        $lib = new library();
        // TODO Prio 2 use a pattern base on user entry
        $pattern = '';
        if ($test_mode) {
            $pattern = words::MATH;
        }

        // get the selected phrase id
        $id = $dbo->id();
        $name = url_var::PHRASE;
        $label_id = msg_id::FORM_SELECT_PHRASE;
        if ($code_id == components::FORM_PHRASE_FROM_CODE_ID) {
            $id = $dbo->get_from()?->id();
            $name = url_var::PHRASE_FROM;
            $label_id = msg_id::FORM_SELECT_PHRASE_FROM;
        } elseif ($code_id == components::FORM_PHRASE_TO_CODE_ID) {
            $id = $dbo->get_to()?->id();
            $name = url_var::PHRASE_TO;
            $label_id = msg_id::FORM_SELECT_PHRASE_TO;
        } elseif ($code_id == components::FORM_PHRASE_REF_CODE_ID) {
            // the phrase of the reference like in form_phrase, because a reference has no from phrase
            $id = $dbo->phrase()->id();
            $label_id = msg_id::FORM_SELECT_PHRASE_REF;
        } elseif ($code_id == components::FORM_PHRASE_ROW) {
            // TODO Prio 1 activate
            // $id = $dbo->phr_row?->id();
            $id = 1;
            $name = url_var::PHRASE_ROW;
            $label_id = msg_id::FORM_SELECT_PHRASE_ROW;
        } elseif ($code_id == components::FORM_PHRASE_COL) {
            // TODO Prio 1 activate
            //$id = $dbo->phr_col?->id();
            $id = 1;
            $name = url_var::PHRASE_COL;
            $label_id = msg_id::FORM_SELECT_PHRASE_COL;
        } elseif ($code_id == components::FORM_PHRASE_COL_SUB) {
            // TODO Prio 1 activate
            //$id = $dbo->phr_col2?->id();
            $id = 1;
            $name = url_var::PHRASE_COL_SUB;
            $label_id = msg_id::FORM_SELECT_PHRASE_COL_SUB;
        }
        if ($id == null) {
            $id = 0;
            log_warning('id missing in ' . $dbo->dsp_id());
        }

        // use an empty list if none is provided so the selector renders without crashing
        $phr_lst ??= new phrase_list();
        return $phr_lst->phrase_selector($name, $form_name, $id, $pattern, $label_id);
    }

    /**
     * create the HTML code to select a word, verb, triple or formula
     * TODO Prio 1 review
     *
     * @param db_object|triple $dbo the frontend phrase object with the id used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @return string the html code to request the description from the user
     */
    function form_term(
        db_object|triple $dbo,
        string           $form_name,
        string           $code_id = '',
        ?phrase_list     $phr_lst = null,
        bool             $test_mode = false
    ): string
    {
        $lib = new library();
        // TODO Prio 2 use a pattern base on user entry
        $pattern = '';
        if ($test_mode) {
            $pattern = words::MATH;
        }

        // get the selected phrase id
        $id = $dbo->id();
        $name = url_var::PHRASE;
        $label_id = msg_id::FORM_SELECT_PHRASE;
        if ($code_id == components::FORM_PHRASE_FROM_CODE_ID) {
            $id = $dbo->get_from()?->id();
            $name = url_var::PHRASE_FROM;
            $label_id = msg_id::FORM_SELECT_PHRASE_FROM;
        } else {
            // TODO Prio 1 activate
            //$id = $dbo->phr_col2?->id();
            $id = 1;
            $name = url_var::PHRASE_COL_SUB;
            $label_id = msg_id::FORM_SELECT_PHRASE_COL_SUB;
        }
        if ($id == null) {
            $id = 0;
            log_warning('id missing in ' . $dbo->dsp_id());
        }

        // use an empty list if none is provided so the selector renders without crashing
        $phr_lst ??= new phrase_list();
        return $phr_lst->phrase_selector($name, $form_name, $id, $pattern, $label_id);
    }

    /**
     * create the HTML code to select one or mane words, verbs, triples or formulas
     * TODO Prio 1 review
     *
     * @param db_object|triple $dbo the frontend phrase object with the id used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @return string the html code to request the description from the user
     */
    function form_terms(
        db_object|triple $dbo,
        string           $form_name,
        string           $code_id = '',
        ?phrase_list     $phr_lst = null,
        bool             $test_mode = false
    ): string
    {
        $lib = new library();
        // TODO Prio 2 use a pattern base on user entry
        $pattern = '';
        if ($test_mode) {
            $pattern = words::MATH;
        }

        // get the selected phrase id
        $id = $dbo->id();
        $name = url_var::PHRASE;
        $label_id = msg_id::FORM_SELECT_PHRASE;
        if ($code_id == components::FORM_PHRASE_FROM_CODE_ID) {
            $id = $dbo->get_from()?->id();
            $name = url_var::PHRASE_FROM;
            $label_id = msg_id::FORM_SELECT_PHRASE_FROM;
        } else {
            // TODO Prio 1 activate
            //$id = $dbo->phr_col2?->id();
            $id = 1;
            $name = url_var::PHRASE_COL_SUB;
            $label_id = msg_id::FORM_SELECT_PHRASE_COL_SUB;
        }
        if ($id == null) {
            $id = 0;
            log_warning('id missing in ' . $dbo->dsp_id());
        }

        // use an empty list if none is provided so the selector renders without crashing
        $phr_lst ??= new phrase_list();
        return $phr_lst->phrase_selector($name, $form_name, $id, $pattern, $label_id);
    }

    /**
     * create the html code for the form element to select the phrase type
     * @param db_object|triple $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg with the requesting user whose last used verb a new triple preselects
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the verb or, for an existing triple, to show it read only
     */
    function form_verb(db_object|triple $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        // the verb of an existing triple cannot be changed; a triple without its verb, e.g. a test render of
        // a triple known only by its id, shows the selector like the from and to phrase (see form_phrase)
        if ($form_name == views::TRIPLE_EDIT) {
            $vrb = $dbo->verb;
            if ($vrb?->id() > 0) {
                return $this->form_link_read_only(url_var::VERB, $form_name, $vrb->id(), $vrb->name() ?? '',
                    msg_id::FORM_SELECT_VERB, view_styles::COL_SM_3);
            }
        }
        return $dbo->verb_selector($form_name, $msg, $typ_lst);
    }

    /**
     * the from phrase, the verb or the to phrase of an existing triple shown read only, because a
     * changed link would be another triple (see docs/llm/pending_prio_2.md "change the from, verb or
     * to of a triple"); the id is posted unchanged in a hidden field, so the confirm finds no change
     *
     * @param string $name the url var of the field e.g. url_var::PHRASE_FROM
     * @param string $form_name the name of the html form
     * @param int $id the id of the linked phrase or verb that is posted unchanged
     * @param string $shown the name of the linked phrase or verb that the user sees
     * @param msg_id $label_id the label of the field, the same as of the selector
     * @param string $style the bootstrap column of the field, the same as of the selector
     * @return string the html code of the read only field with the hidden id
     */
    private function form_link_read_only(
        string $name,
        string $form_name,
        int    $id,
        string $shown,
        msg_id $label_id,
        string $style
    ): string
    {
        global $mtr;
        $html = new html_base();
        // the dom id of the selector, so that the label is linked to the field in the same way
        $dom_id = $name . '_' . strtolower($label_id->name);
        $field = '<' . html_base::INPUT . ' ' . html_base::TYPE . '="' . html_base::INPUT_TEXT . '"'
            . ' ' . html_base::CLASS_HTML . '="form-control" ' . html_base::ID . '="' . $dom_id . '"'
            . ' ' . html_base::VALUE . '="' . htmlspecialchars($shown, ENT_QUOTES) . '" ' . html_base::READONLY . '>';
        $text = $html->label($mtr->txt($label_id), $dom_id);
        $text .= $field;
        $text .= $html->form_hidden($name, (string)$id, $form_name);
        return $html->div_form($text, $style);
    }

    /**
     * create the html code for the form element to select one or more verbs
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg with the requesting user whose last used verb a new triple preselects
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the verb
     */
    function form_verbs(db_object $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        return $dbo->verb_selector($form_name, $msg, $typ_lst);
    }

    /**
     * create the html code for the form element to select the source
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg with the requesting user for whom the sources are selected
     * @param source_list|null $src_lst the frontend cache with the configuration, the preloaded source and the cached objects
     * @param string $pattern the selection pattern to filter a selection
     * @param bool $test_mode true to offer only the cached sources, because a snapshot is created without a backend call
     * @return string the html code to select the source
     */
    function form_source(
        db_object    $dbo,
        string       $form_name,
        user_message $msg,
        ?source_list $src_lst,
        string       $pattern = '',
        bool         $test_mode = false
    ): string
    {
        return $dbo->source_selector($form_name, $msg, $pattern, $src_lst, $test_mode);
    }

    /**
     * create the html code for the form element to select one or many sources
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg with the requesting user for whom the sources are selected
     * @param source_list|null $src_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @param bool $test_mode true to offer only the cached sources, because a snapshot is created without a backend call
     * @return string the html code to select the source
     */
    function form_sources(db_object $dbo, string $form_name, user_message $msg, ?source_list $src_lst, bool $test_mode = false): string
    {
        return $dbo->source_selector($form_name, $msg, '', $src_lst, $test_mode);
    }

    /**
     * create the html code for the form element to select the reference
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg with the requesting user for whom the references are selected
     * @param ref_list|null $ref_lst the references of the frontend cache to select from
     * @param string $pattern the selection pattern to filter a selection
     * @return string the html code to select the reference
     */
    function form_ref(db_object $dbo, string $form_name, user_message $msg, ?ref_list $ref_lst, string $pattern = ''): string
    {
        return $dbo->ref_selector($form_name, $msg, $pattern, $ref_lst);
    }

    /**
     * create the html code for the form element to select one or many references
     * TODO Prio 1 review
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg with the requesting user for whom the references are selected
     * @param ref_list|null $ref_lst the references of the frontend cache to select from
     * @return string the html code to select the reference
     */
    function form_refs(db_object $dbo, string $form_name, user_message $msg, ?ref_list $ref_lst): string
    {
        return $dbo->ref_selector($form_name, $msg, '', $ref_lst);
    }

    /**
     * the references of the phrase as '6'-prefixed rows of the edit form (see url_var::REF_ROW), so that the
     * confirm of the phrase change also adds, changes or deletes them: one row per reference and one add row;
     * the confirm keeps only the rows that the user has changed (url_var::ref_rows); a new phrase e.g. of the add
     * word view has only add rows, each with the include box, and the add button in the empty row (ref_row_new)
     *
     * @param db_object $dbo the frontend word or triple of the edit view
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg to report a reference or source list that cannot be loaded
     * @param data_object|null $dto the request cache with the type lists, the sources and the cached references
     * @param array $url_arr the url of the edit view, whose posted rows are shown again on a re-render after an error
     * @param bool $test_mode true to offer only the cached sources, because a snapshot is created without a backend call
     * @return string the html code of the reference rows, '' for an object that is not a phrase
     */
    function form_ref_rows(
        db_object    $dbo,
        string       $form_name,
        user_message $msg,
        ?data_object $dto,
        array        $url_arr = [],
        bool         $test_mode = false
    ): string
    {
        global $mtr;
        $result = '';
        if ($dbo instanceof word or $dbo instanceof triple) {
            $html = new html_base();
            $src_lst = $dto?->source_list() ?? new source_list();
            $src_lst->load_for_selector('', $msg, $test_mode);
            $ref_lst = new ui_list()->refs_of_phrase($dbo, $msg, $dto);
            // the same order as the tab box, so that the row number of a reference is the same on each render
            $ref_lst->sort_by_impact_and_type();
            $rows = '';
            $row = 1;
            foreach ($ref_lst->lst() as $ref) {
                $rows .= $this->ref_row_change($ref, $row, $form_name, $src_lst, $url_arr);
                $row++;
            }
            // a new phrase e.g. of the add word view shows only the type, the key and a wide url of its add rows
            // and lets the user remove a suggested reference or add another one
            $is_new = ($dbo->id() == 0);
            // the posted add rows e.g. the suggested references of a new word, so that the user can change them
            foreach ($this->posted_ref_add_rows($url_arr, $row) as $add_row) {
                if ($is_new) {
                    $rows .= $this->ref_row_new($add_row, $form_name, $dto, $url_arr, false);
                } else {
                    $rows .= $this->ref_row_add($add_row, $form_name, $dto, $src_lst, $url_arr);
                }
                $row = $add_row + 1;
            }
            if ($is_new) {
                $rows .= $this->ref_row_new($row, $form_name, $dto, $url_arr, true);
            } else {
                $rows .= $this->ref_row_add($row, $form_name, $dto, $src_lst, $url_arr);
            }
            $result = $html->form_section_title($mtr->txt(msg_id::FORM_REF_ROWS)) . $rows;
        }
        return $result;
    }

    /**
     * @param array $url_arr the url of the form e.g. the add word view with the suggested references
     * @param int $first_row the number of the first row after the stored references
     * @return array the numbers of the posted add rows from this row on in their order e.g. [1, 2]
     */
    private function posted_ref_add_rows(array $url_arr, int $first_row): array
    {
        $result = [];
        foreach (url_var::ref_rows($url_arr) as $row => $fields) {
            if ($row >= $first_row and ($fields[url_var::ACTION] ?? '') == url_var::CRUD_CREATE) {
                $result[] = $row;
            }
        }
        sort($result);
        return $result;
    }

    /**
     * the triples of a new word as '5'-prefixed rows of its add form (see url_var::TRIPLE_ROW), so that the
     * confirm of the word adds them too: one row per posted triple row e.g. the suggested "is a" "city-state"
     * and one empty add row; a triple is excluded by clearing its include box or its to phrase, because the confirm
     * keeps only the add rows with a to phrase (url_var::triple_rows), and the add button of the empty row shows the
     * form again with one more empty row
     *
     * @param db_object $dbo the frontend word of the add view
     * @param string $form_name the name of the view which is also used for the html form name
     * @param data_object|null $dto the request cache with the verbs
     * @param array $url_arr the url of the add view with the triple rows e.g. of the suggestions of a new word
     * @return string the html code of the triple rows, '' for an object that is not a word
     */
    function form_triple_rows(db_object $dbo, string $form_name, ?data_object $dto, array $url_arr = []): string
    {
        global $mtr, $ui_sys;
        $result = '';
        if ($dbo instanceof word) {
            $html = new html_base();
            $vrb_lst = ($dto?->typ_lst_cache ?? $ui_sys->typ_lst_cache)->vrb;
            $rows = '';
            $row = 1;
            foreach (url_var::triple_rows($url_arr) as $posted_row => $fields) {
                $rows .= $this->triple_row($posted_row, $form_name, $vrb_lst, $fields, false);
                $row = max($row, $posted_row + 1);
            }
            // the empty row to add an own triple, with the default verb "is a" like the suggestions
            $empty_fields = [url_var::VERB => $vrb_lst->default_id()];
            $rows .= $this->triple_row($row, $form_name, $vrb_lst, $empty_fields, true);
            $result = $html->form_section_title($mtr->txt(msg_id::FORM_TRIPLE_ROWS)) . $rows;
        }
        return $result;
    }

    /**
     * one row of the add form that adds a triple from the new word: the verb selector, the name of the to phrase,
     * which the confirm adds as a new word if the pod has none, and the action of the row (add_row_action)
     *
     * @param int $row the number of the row within the form, starting with 1
     * @param string $form_name the name of the html form
     * @param verbs $vrb_lst the verbs that can be selected
     * @param array $fields the posted fields of the row e.g. ['b' => 2, 'pt' => 'city-state'], only the verb for the empty row
     * @param bool $is_empty true for the empty row that ends the rows and gets the add button
     * @return string the html code of the row
     */
    private function triple_row(int $row, string $form_name, verbs $vrb_lst, array $fields, bool $is_empty): string
    {
        $html = new html_base();
        $vrb_id = (int)($fields[url_var::VERB] ?? 0);
        $cols = $vrb_lst->selector($form_name, $vrb_id, url_var::TRIPLE_ROW . url_var::VERB . $row, view_styles::COL_SM_3);
        $to_name = (string)($fields[url_var::PHRASE_TO] ?? '');
        $cols .= $html->form_field(url_var::TRIPLE_ROW . url_var::PHRASE_TO . $row, msg_id::FORM_SELECT_PHRASE_TO,
            $to_name, html_base::INPUT_TEXT, '', view_styles::COL_SM_4, '', '_' . $row);
        $cols .= $this->add_row_action(url_var::TRIPLE_ROW . url_var::ACTION . $row, $form_name, $is_empty);
        return $html->div_row($cols);
    }

    /**
     * the action of an add row of a new object as its last column: for a filled row e.g. a suggested reference or
     * triple of the add word view the include box below its label like a field, checked by default; for the empty
     * row the add action and the add button; the include box is a checkbox and no submit, because the enter key
     * triggers the first submit of a form and must never exclude a row
     *
     * @param string $act_var the url var of the action of the row e.g. '5a2'
     * @param string $form_name the name of the html form
     * @param bool $is_empty true for the empty row that ends the rows
     * @return string the html code of the action and of the include box or of the add button
     */
    private function add_row_action(string $act_var, string $form_name, bool $is_empty): string
    {
        global $mtr;
        $html = new html_base();
        if ($is_empty) {
            $result = $html->form_hidden($act_var, url_var::CRUD_CREATE);
            // only shows the form again, so that the filled empty row is kept and a new empty row follows
            $result .= $html->button_refresh_text($mtr->txt(msg_id::SYSTEM_BUTTON_ADD), url_var::REFRESH_ROWS);
        } else {
            // an unchecked box posts nothing, so the delete action before it stays and the row is excluded;
            // the checked box posts the add action after it, which wins, because the last posted value of a var wins
            $result = $html->form_hidden($act_var, url_var::CRUD_DELETE);
            $label = $html->label($mtr->txt(msg_id::FORM_FIELD_ROW_INCLUDE), $act_var);
            $box = $html->div($html->input_checkbox($act_var, true, $form_name, url_var::CRUD_CREATE));
            $result .= $html->div_form($label . $box, view_styles::COL_SM_2);
        }
        return $result;
    }

    /**
     * one row of the edit form that changes or deletes a stored reference: its id and the update action as
     * hidden fields, the type as read only text, because another type is another reference (ref::link_key_fields),
     * the editable fields with their stored values as '86' values and the delete box, which overwrites the
     * update action, because the last posted value of a var wins
     *
     * @param ref $ref the stored reference of the phrase
     * @param int $row the number of the row within the form, starting with 1
     * @param string $form_name the name of the html form
     * @param source_list $src_lst the sources that can be selected
     * @param array $url_arr the url of the edit view, whose posted row is shown again on a re-render
     * @return string the html code of the row
     */
    private function ref_row_change(ref $ref, int $row, string $form_name, source_list $src_lst, array $url_arr): string
    {
        global $mtr;
        $html = new html_base();
        $ref_id = (string)$ref->id();
        // a posted row is only taken if it belongs to the same reference
        $posted = ($url_arr[url_var::REF_ROW . url_var::REF . $row] ?? '') == $ref_id;
        $row_url = $posted ? $url_arr : [];
        $del_var = url_var::REF_ROW . url_var::ACTION . $row;
        $cols = $html->form_hidden($del_var, url_var::CRUD_UPDATE);
        $cols .= $html->form_hidden(url_var::REF_ROW . url_var::REF . $row, $ref_id);
        $type_text = $mtr->txt(msg_id::FORM_SELECT_REF_TYPE) . ': ' . $html->esc($ref->type_name());
        $cols .= $html->div_form($html->label_no_for($type_text), view_styles::COL_SM_2);
        $cols .= $this->ref_row_field(url_var::EXTERNAL_KEY, $row, msg_id::FORM_FIELD_EXTERNAL_KEY, $ref->external_key(), $row_url, true);
        $cols .= $this->ref_row_field(url_var::URL, $row, msg_id::FORM_FIELD_URL, $ref->url(), $row_url, true);
        $cols .= $this->ref_row_field(url_var::DESCRIPTION, $row, msg_id::FORM_FIELD_DESCRIPTION, $ref->get_description(), $row_url, true);
        $src_id = (string)($ref->source()?->id() ?? 0);
        $cols .= $this->ref_row_source($row, $form_name, $src_lst, $src_id, $row_url, true);
        $is_del = ($row_url[$del_var] ?? '') == url_var::CRUD_DELETE;
        $del_box = $html->input_checkbox($del_var, $is_del, $form_name, url_var::CRUD_DELETE);
        $cols .= $html->div_form($del_box . ' ' . $html->label($mtr->txt(msg_id::FORM_FIELD_REF_DELETE), $del_var), view_styles::COL_SM_2);
        return $html->div_row($cols);
    }

    /**
     * the empty row of the edit form that adds a reference: the add action as hidden field, the type selector
     * and the empty fields without '86' values; the confirm drops it if no external key has been entered
     *
     * @param int $row the number of the row within the form, the next after the stored references
     * @param string $form_name the name of the html form
     * @param data_object|null $dto the request cache with the reference types
     * @param source_list $src_lst the sources that can be selected
     * @param array $url_arr the url of the edit view, whose posted add row is shown again on a re-render
     * @return string the html code of the row
     */
    private function ref_row_add(int $row, string $form_name, ?data_object $dto, source_list $src_lst, array $url_arr): string
    {
        $html = new html_base();
        $act_var = url_var::REF_ROW . url_var::ACTION . $row;
        // a posted row is only taken if it is the add row
        $row_url = (($url_arr[$act_var] ?? '') == url_var::CRUD_CREATE) ? $url_arr : [];
        $cols = $html->form_hidden($act_var, url_var::CRUD_CREATE);
        $cols .= $this->ref_row_type($row, $form_name, $dto, $row_url);
        $cols .= $this->ref_row_field(url_var::EXTERNAL_KEY, $row, msg_id::FORM_FIELD_EXTERNAL_KEY, '', $row_url, false);
        $cols .= $this->ref_row_field(url_var::URL, $row, msg_id::FORM_FIELD_URL, '', $row_url, false);
        $cols .= $this->ref_row_field(url_var::DESCRIPTION, $row, msg_id::FORM_FIELD_DESCRIPTION, '', $row_url, false);
        $cols .= $this->ref_row_source($row, $form_name, $src_lst, '0', $row_url, false);
        return $html->div_row($cols);
    }

    /**
     * one add row of the references of a new phrase e.g. a suggested reference of the add word view: the type
     * selector, the external key, the url in a wide field and the action of the row (add_row_action) with the
     * include box of a posted row or the add button of the empty row; the description and the source are not shown, so a
     * suggested description or source is only posted with the hidden row of form_back
     *
     * @param int $row the number of the row within the form, starting with 1
     * @param string $form_name the name of the html form
     * @param data_object|null $dto the request cache with the reference types
     * @param array $url_arr the url of the add view with the posted add rows e.g. of the suggestions of a new word
     * @param bool $is_empty true for the empty row that ends the rows and gets the add button
     * @return string the html code of the row
     */
    private function ref_row_new(int $row, string $form_name, ?data_object $dto, array $url_arr, bool $is_empty): string
    {
        $html = new html_base();
        $act_var = url_var::REF_ROW . url_var::ACTION . $row;
        // a posted row is only taken if it is an add row, not e.g. an excluded one with the same number
        $row_url = (($url_arr[$act_var] ?? '') == url_var::CRUD_CREATE) ? $url_arr : [];
        $cols = $this->ref_row_type($row, $form_name, $dto, $row_url);
        $cols .= $this->ref_row_field(url_var::EXTERNAL_KEY, $row, msg_id::FORM_FIELD_EXTERNAL_KEY, '', $row_url, false);
        $cols .= $this->ref_row_field(url_var::URL, $row, msg_id::FORM_FIELD_URL, '', $row_url, false, view_styles::COL_SM_6);
        $cols .= $this->add_row_action($act_var, $form_name, $is_empty);
        return $html->div_row($cols);
    }

    /**
     * the type selector of an add row of the references, because the type of a stored reference cannot be changed
     *
     * @param int $row the number of the row within the form
     * @param string $form_name the name of the html form
     * @param data_object|null $dto the request cache with the reference types
     * @param array $row_url the posted url of this row, empty if the row has not been posted
     * @return string the html code of the selector with the posted or the default type
     */
    private function ref_row_type(int $row, string $form_name, ?data_object $dto, array $row_url): string
    {
        global $ui_sys;
        $ref_typ_lst = ($dto?->typ_lst_cache ?? $ui_sys->typ_lst_cache)->ref_typ;
        $typ_var = url_var::REF_ROW . url_var::REF_TYPE . $row;
        $typ_id = (int)($row_url[$typ_var] ?? $ref_typ_lst->default_id());
        return $ref_typ_lst->selector($form_name, $typ_id, $typ_var, view_styles::COL_SM_2);
    }

    /**
     * one text field of a reference row, with its stored value as the '86' value if the reference is stored
     *
     * @param string $var the url var of the field e.g. url_var::EXTERNAL_KEY
     * @param int $row the number of the row within the form
     * @param msg_id $label the label of the field
     * @param string|null $stored the stored value of the field, '' for the add row
     * @param array $row_url the posted url of this row, empty if the row has not been posted
     * @param bool $with_pre true to add the stored value as the '86' value, false for the add row
     * @param string $style the width of the field e.g. view_styles::COL_SM_6 for the url of the add row of a new phrase
     * @return string the html code of the field
     */
    private function ref_row_field(
        string  $var,
        int     $row,
        msg_id  $label,
        ?string $stored,
        array   $row_url,
        bool    $with_pre,
        string  $style = view_styles::COL_SM_2
    ): string
    {
        $html = new html_base();
        $name = url_var::REF_ROW . $var . $row;
        $value = $row_url[$name] ?? $stored ?? '';
        $result = $html->form_field($name, $label, $value, html_base::INPUT_TEXT, '', $style, '', '_' . $row);
        if ($with_pre) {
            // on a re-render keep the stored value of the edit form start, not the posted change
            $result .= $html->form_hidden(url_var::PRE . $name, $row_url[url_var::PRE . $name] ?? $stored ?? '');
        }
        return $result;
    }

    /**
     * the source selector of a reference row, with the stored source as the '86' value if the reference is stored
     *
     * @param int $row the number of the row within the form
     * @param string $form_name the name of the html form
     * @param source_list $src_lst the sources that can be selected
     * @param string $stored the id of the stored source, '0' for none
     * @param array $row_url the posted url of this row, empty if the row has not been posted
     * @param bool $with_pre true to add the stored source as the '86' value, false for the add row
     * @return string the html code of the selector
     */
    private function ref_row_source(int $row, string $form_name, source_list $src_lst, string $stored, array $row_url, bool $with_pre): string
    {
        $html = new html_base();
        $name = url_var::REF_ROW . url_var::SOURCE . $row;
        $selected = (int)($row_url[$name] ?? $stored);
        $result = $src_lst->selector($form_name, $selected, $name, msg_id::FORM_SELECT_SOURCE, view_styles::COL_SM_2);
        if ($with_pre) {
            $result .= $html->form_hidden(url_var::PRE . $name, $row_url[url_var::PRE . $name] ?? $stored);
        }
        return $result;
    }

    /**
     * create the html code for the form element to select a value
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param value_list|null $val_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view
     */
    function form_value(db_object $dbo, string $form_name, ?value_list $val_lst): string
    {
        return $dbo->value_selector($form_name, $val_lst);
    }

    /**
     * create the html code for the form element to select a value
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param value_list|null $val_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view
     */
    function form_values(db_object $dbo, string $form_name, ?value_list $val_lst): string
    {
        return $dbo->value_selector($form_name, $val_lst);
    }

    /**
     * create the html code for the form element to select a result
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param result_list|null $res_lst cached list of results for fast selection
     * @return string the html code to select the result
     */
    function form_result(db_object $dbo, string $form_name, ?result_list $res_lst): string
    {
        return $dbo->result_selector($form_name, $res_lst);
    }

    /**
     * create the html code for the form element to select results
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param result_list|null $res_lst cached list of results for fast selection
     * @return string the html code to select the results
     */
    function form_results(db_object $dbo, string $form_name, ?result_list $res_lst): string
    {
        return $dbo->result_selector($form_name, $res_lst);
    }

    /**
     * create the html code for the form element to select one formula
     * @param db_object $dbo the frontend object with the view used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param formula_list|null $frm_lst cached list of views for fast selection
     * @return string the html code to select the view
     */
    function form_formula(db_object $dbo, string $form_name, ?formula_list $frm_lst): string
    {
        return $dbo->formula_selector($form_name, $frm_lst);
    }

    /**
     * create the html code for the form element to select one formula
     * @param db_object $dbo the frontend object with the view used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param formula_list|null $frm_lst cached list of views for fast selection
     * @return string the html code to select the view
     */
    function form_formulas(db_object $dbo, string $form_name, ?formula_list $frm_lst): string
    {
        return $dbo->formula_selector($form_name, $frm_lst);
    }

    /**
     * create the html code for the form element to select the view
     * @param db_object $dbo the frontend object with the view used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param view_list|null $msk_lst cached list of views for fast selection
     * @return string the html code to select the view
     */
    function form_view(db_object $dbo, string $form_name, user_message $msg, ?view_list $msk_lst): string
    {
        return $dbo->view_selector($form_name, $msk_lst, $msg);
    }

    /**
     * create the html code for the form element to select the parent view
     * @param db_object $dbo the frontend object with the view used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param view_list|null $msk_lst cached list of views for fast selection
     * @return string the html code to select the view
     */
    function form_parent_view(db_object $dbo, string $form_name, user_message $msg, ?view_list $msk_lst): string
    {
        return $dbo->view_selector($form_name, $msk_lst, $msg,
            url_var::VIEW_PARENT, msg_id::FORM_SELECT_PARENT_VIEW);
    }

    /**
     * create the html code for the form element to select the child view
     * @param db_object $dbo the frontend object with the view used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param view_list|null $msk_lst cached list of views for fast selection
     * @return string the html code to select the view
     */
    function form_child_view(db_object $dbo, string $form_name, user_message $msg, ?view_list $msk_lst): string
    {
        return $dbo->view_selector($form_name, $msk_lst, $msg,
            url_var::VIEW_CHILD, msg_id::FORM_SELECT_CHILD_VIEW);
    }

    /**
     * create the html code for the form element to select the view
     * there are three fields / functions to select a view:
     *   form_view_default - this select default to set the default view of a sandbox object within a system form
     *   form_view         - the select view as a form field e.g. to select a view for the export
     *   select_view       - the select view as a direct save to change the view of a sandbox object without changing other fields
     *
     * @param db_object $dbo the frontend object with the view used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param view_list|null $msk_lst cached list of views for fast selection
     * @return string the html code to select the view
     */
    function form_view_default(db_object $dbo, string $form_name, user_message $msg, ?view_list $msk_lst): string
    {
        return $dbo->view_selector($form_name, $msk_lst, $msg);
    }

    /**
     * create the html code for the form element to select one or many views
     * @param db_object $dbo the frontend object with the view used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param view_list|null $msk_lst cached list of views for fast selection
     * @return string the html code to select the view
     */
    function form_views(db_object $dbo, string $form_name, user_message $msg, ?view_list $msk_lst): string
    {
        return $dbo->view_selector($form_name, $msk_lst, $msg);
    }

    /**
     * create the html code for the form element to select the component
     * @param db_object $dbo the frontend object with the component used until now
     * @param string $form_name the name of the component which is also used for the html form name
     * @param user_message $msg with the requesting user for whom the components are selected
     * @param string $pattern the pattern used to filter the components by the name
     * @param int $id the id of the component selected until now
     * @param component_list|null $cmp_lst cached list of components for fast selection
     * @return string the html code to select the component
     */
    function form_component(
        db_object       $dbo,
        string          $form_name,
        user_message    $msg,
        string          $pattern,
        int             $id,
        ?component_list $cmp_lst
    ): string
    {
        return $dbo->component_selector($form_name, $msg, $pattern, $id, $cmp_lst);
    }

    /**
     * create the html code for the form element to select one or many components
     * @param db_object $dbo the frontend object with the component used until now
     * @param string $form_name the name of the component which is also used for the html form name
     * @param user_message $msg with the requesting user for whom the components are selected
     * @param string $pattern the pattern used to filter the components by the name
     * @param int $id the id of the component selected until now
     * @param component_list|null $msk_lst cached list of components for fast selection
     * @return string the html code to select the component
     */
    function form_components(
        db_object       $dbo,
        string          $form_name,
        user_message    $msg,
        string          $pattern,
        int             $id,
        ?component_list $msk_lst
    ): string
    {
        return $dbo->component_selector($form_name, $msg, $pattern, $id, $msk_lst);
    }

    /**
     * create the html code for the form element to select the phrase type
     * @param db_object $dbo the frontend phrase object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the phrase type
     */
    function form_phrase_type(db_object $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        return $dbo->phrase_type_selector($form_name, $msg, $typ_lst);
    }

    /**
     * create the html code for the form element to select the source type
     * @param db_object $dbo the frontend source object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the source type
     */
    function form_source_type(db_object $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        return $dbo->source_type_selector($form_name, $typ_lst, $msg);
    }

    /**
     * create the html code for the form element to select the reference type
     * @param db_object $dbo the frontend reference object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the reference type
     */
    function form_ref_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->ref_type_selector($form_name, $typ_lst);
    }

    /**
     * create the html code for the form element to select the value type
     * @param db_object $dbo the frontend value object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the value type
     */
    function form_value_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->value_type_selector($form_name, $typ_lst);
    }

    /**
     * create the html code for the form element to select the formula type
     * @param db_object $dbo the frontend formula object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @return string the html code to select the formula type
     */
    function form_formula_type(db_object $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        return $dbo->formula_type_selector($form_name, $msg, $typ_lst);
    }

    /**
     * create the html code for the form element to select the view type
     * @param db_object $dbo the frontend view object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view type
     */
    function form_view_type(db_object $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        return $dbo->view_type_selector($form_name, $typ_lst, $msg);
    }

    /**
     * create the html code for the form element to select the view style
     * used by the view and the component
     *
     * @param db_object $dbo the frontend view object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view type
     */
    function form_view_style(db_object $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        return $dbo->style_selector($form_name, $typ_lst, $msg);
    }

    /**
     * create the html code for the form element to select the component type
     * @param db_object $dbo the frontend component object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the component type
     */
    function form_component_type(db_object $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        return $dbo->component_type_selector($form_name, $typ_lst, $msg);
    }

    /**
     * create the html code for the form element to select the component style
     * @param db_object $dbo the frontend component object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the component style
     */
    function form_component_style(db_object $dbo, string $form_name, user_message $msg, ?type_lists $typ_lst): string
    {
        return $dbo->component_style_selector($form_name, $typ_lst, $msg);
    }

    /**
     * create the html code for the form element to select the view relation type
     * @param db_object $dbo the frontend component object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view relation type
     */
    function form_view_relation_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->view_relation_type_selector($form_name, $typ_lst);
    }

    /**
     * create the html code for the form element to select the formula link type
     * @param db_object $dbo the frontend formula object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the formula link type
     */
    function form_formula_link_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->formula_link_type_selector($form_name, $typ_lst);
    }

    /**
     * create the html code for the form element to select the view link type
     * @param db_object $dbo the frontend view object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view link type
     */
    function form_view_link_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->view_link_type_selector($form_name, $typ_lst);
    }

    /**
     * create the html code for the form element to select the component link type
     * @param db_object $dbo the frontend component object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the component link type
     */
    function form_component_link_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->component_link_type_selector($form_name, $typ_lst);
    }

    /**
     * create the html code for the form element to select the component position type
     * @param db_object $dbo the frontend component object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the component position type
     */
    function form_component_pos_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->component_pos_type_selector($form_name, $typ_lst);
    }

    /**
     * create the html code for the form element to select the share type
     * @param db_object $dbo the frontend object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the share type
     */
    function form_share_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->share_type_selector($form_name, $typ_lst);
    }

    /**
     * create the html code for the form element to select the protection type
     * @param db_object $dbo the frontend object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the protection type
     */
    function form_protection_type(db_object $dbo, string $form_name, ?type_lists $typ_lst): string
    {
        return $dbo->protection_type_selector($form_name, $typ_lst);
    }

    /**
     * TODO Prio 1 review
     * create the html code for the form element to select a view to link the object to
     * the view to link is posted as url_var::COMPONENT_LINK and not as url_var::VIEW,
     * because the same form can show the view selector, which would give two fields with one id
     * @param db_object $dbo the frontend object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @param user_message $msg to collect the warnings of the view selection
     * @param view_list|null $msk_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view to link
     */
    function form_table_linked_view(db_object $dbo, string $form_name, user_message $msg, ?view_list $msk_lst): string
    {
        return $dbo->view_selector($form_name, $msk_lst, $msg,
            url_var::COMPONENT_LINK, msg_id::FORM_LINK_TABLE_VIEW);
    }

    /**
     * create the html code for the form element to enter the formula expression
     * @param db_object $dbo the frontend formula object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @return string the html code to select the formula type
     */
    function form_formula_expression(db_object $dbo, string $form_name): string
    {
        global $mtr;
        $html = new html_base();
        // the expression field posts the user expression (not the need-all flag, which is a
        // separate checkbox with the same key); the raw expression is passed so form_field escapes
        // the quotes exactly once - passing a pre-escaped value would double-encode the quotes.
        // form_field_tracked also sends the '8'-prefixed pre value so the confirm view can show the
        // formula text before the change (see url_var::PRE)
        // 7/12 of the width, because the validate button takes one twelfth and the expression with
        // the term links is shown in the last third
        $result = $this->form_field_tracked(
            url_var::USER_EXPRESSION,
            msg_id::FORM_FIELD_FORMULA_EXPRESSION,
            $dbo->get_usr_text(),
            view_styles::COL_SM_7,
            $dbo);
        // the validate button asks the backend to read the entered expression: it names the terms
        // in the validated expression beside the field, recreates the latex of the formula and
        // tells the user if the expression cannot be used (see formula::refresh_from_url)
        $result .= $html->button_refresh_text(
            $mtr->txt(msg_id::FORM_BUTTON_VALIDATE), url_var::REFRESH_LATEX);
        return $result;
    }

    /**
     * create the html code for the form element to enter the formula in the latex format
     * @param db_object $dbo the frontend formula object with the latex text used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @return string the html code of the latex input field
     */
    function form_formula_latex(db_object $dbo, string $form_name): string
    {
        global $mtr;
        $html = new html_base();
        // form_field_tracked also sends the '8'-prefixed pre value so the confirm view can show
        // the latex text before the change (see url_var::PRE)
        // 7/12 of the width, because the validate button takes one twelfth and the formatted latex
        // with the term links is shown in the last third
        $result = $this->form_field_tracked(
            url_var::LATEX,
            msg_id::FORM_FIELD_FORMULA_LATEX,
            $dbo->get_latex(),
            view_styles::COL_SM_7,
            $dbo);
        // the validate button asks the backend to read the entered latex: it names the terms in
        // the validated latex beside the field, takes the latex changes over into the expression
        // and tells the user if the latex cannot be used (see formula::refresh_from_url)
        $result .= $html->button_refresh_text(
            $mtr->txt(msg_id::FORM_BUTTON_VALIDATE), url_var::REFRESH_EXPRESSION);
        return $result;
    }

    /**
     * create the html code for the form flag to set that the formula needs all fields to be set
     * @param db_object $dbo the frontend formula object with the type used until now
     * @param string $form_name the name of the view which is also used for the html form name
     * @return string the html code to select the formula type
     */
    function form_formula_all_fields(db_object $dbo, string $form_name): string
    {
        $html = new html_base();
        return $html->dsp_form_fld_checkbox(
            url_var::NEED_ALL,
            $dbo->need_all(),
            "calculate only if all values used in the formula exist");
    }

    /**
     * the cancel button of an edit / add / del / confirm view that returns to the object's own view
     *
     * @param int $msk_id the database id of the view that shows the cancel button
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the shown object (the same
     *                         union as dsp_entries passes), used for the object id of the return url
     * @param array $url_array the url of the shown view; its origin mask (the edit/add/del mask a
     *                         confirm view was opened from) is used to find the base view because the
     *                         confirm mask itself does not encode the object type
     * @return string the html code for a form cancel button
     */
    function button_cancel(
        int                                                   $msk_id,
        db_object|type_object|combine_named|sandbox_list|null $dbo = null,
        array                                                 $url_array = []
    ): string
    {
        $html = new html_base();
        $base_code_id = new views()->system_to_base(url_var::view_code_id($msk_id));
        $base_id = html_base::view_for_url($base_code_id);
        $id = $dbo?->id() ?? 0;
        // a generic confirm view has no base mapping of its own, so return to the '9'-prefixed back
        // target (the object's own default view + id set when the confirm view was opened)
        if ($base_code_id == '') {
            $base_id = $url_array[url_var::BACK . url_var::MASK] ?? 0;
            $id = (int)($url_array[url_var::BACK . url_var::ID] ?? $id);
        }
        $result = '';
        $url = api::HOST_SAME . api::MAIN_SCRIPT_EXT
            . url_var::PAR . url_var::MASK . url_var::EQ . $base_id;
        if ($id != 0) {
            $url .= url_var::ADD . url_var::ID . url_var::EQ . $id;
        }
        global $mtr;
        $result .= $html->ref($url, $mtr->txt(msg_id::FORM_BUTTON_CANCEL), '', html_base::BS_BTN . ' ' . html_base::BS_BTN_CANCEL);
        return $result;
    }

    /**
     * @return string the html code for a form save button
     */
    function button_save(): string
    {
        $html = new html_base();
        global $mtr;
        // post the save as a form action so the edit view routes to the confirm view (see form_start)
        return $html->button_bs($mtr->txt(msg_id::FORM_BUTTON_SAVE), '', '', url_var::POST_SUBMIT);
    }

    /**
     * @return string the html code for a form confirm button (used by the confirm change views)
     */
    function button_confirm(): string
    {
        $html = new html_base();
        global $mtr;
        // post the confirm as a form action so url_to_action writes the change to the database
        return $html->button_bs($mtr->txt(msg_id::FORM_BUTTON_CONFIRM), '', '', url_var::POST_SUBMIT);
    }

    /**
     * @return string the html code for a form save button
     */
    function button_del(): string
    {
        $html = new html_base();
        global $mtr;
        return $html->button_bs($mtr->txt(msg_id::FORM_BUTTON_DEL), html_base::BS_BTN_DEL);
    }

    /**
     * @return string the html code for a form save button
     */
    function button_import(): string
    {
        global $mtr;
        $html = new html_base();
        return $html->button_bs($mtr->txt(msg_id::SYSTEM_BUTTON_IMPORT), html_base::BS_BTN_IMPORT);
    }

    /**
     * the export button of an export view, which shows the same view again with the request to download the export
     * of the selected phrases (see frontend::export_file)
     *
     * @param int $msk_id the id of the export view, so that the submit returns to it
     * @return string the html code of the export button with the hidden view and, for a view with a fixed format, the hidden format
     */
    function button_export(int $msk_id): string
    {
        global $mtr;
        $html = new html_base();
        $result = $html->form_hidden(url_var::MASK, (string)$msk_id);
        $msk_code_id = url_var::view_code_id($msk_id);
        if (array_key_exists($msk_code_id, views::EXPORT_FORMATS)) {
            $result .= $html->form_hidden(url_var::EXPORT_FORMAT, views::EXPORT_FORMATS[$msk_code_id]);
        }
        $txt = $mtr->txt(msg_id::SYSTEM_BUTTON_EXPORT);
        $result .= $html->button_bs($txt, html_base::BS_BTN_EXPORT, '', url_var::EXPORT_FILE, '', url_var::TRUE);
        return $result;
    }

    /**
     * TODO Prio 2 let a user who is no admin request a new language that an admin confirms
     * @param user_message $msg with the requesting user, because only an admin can add a language
     * @return string the html code of the link to the language add view for an admin, else an empty string
     */
    function button_request(user_message $msg): string
    {
        global $mtr;
        $result = '';
        $usr = $msg->usr;
        if ($usr != null and $usr->is_admin()) {
            $html = new html_base();
            $url = html_base::url(views::LANGUAGE_ADD);
            $result = $html->ref($url, $mtr->txt(msg_id::BUTTON_ADD_LANGUAGES), '', html_base::BS_BTN);
        }
        return $result;
    }

    /**
     * @return string that simply closes the form
     */
    function form_end(): string
    {
        $html = new html_base();
        return $html->form_end();
    }

    /**
     * @return string combine the next components to one row
     */
    function row_start(): string
    {
        $html = new html_base();
        return $html->row_start();
    }

    /**
     * @return string combine the next components to one row and align to the right
     */
    function row_right(): string
    {
        $html = new html_base();
        return $html->row_right();
    }

    /**
     * @return string to start a new row and center the following components (e.g. the confirm buttons)
     */
    function row_center(): string
    {
        $html = new html_base();
        return $html->row_center();
    }

    /**
     * @return string just to indicate that a row ends
     */
    function row_end(): string
    {
        $html = new html_base();
        return $html->row_end();
    }

}
