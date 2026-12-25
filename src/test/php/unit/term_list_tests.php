<?php

/*

    test/php/unit/term_list.php - unit tests related to a term list
    ---------------------------


    zukunft.com - calc with words

    copyright 1995-2021 by zukunft.com AG, Blumentalstrasse 15, 8707 Uetikon am See, Switzerland

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation; either version 2 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA

*/

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'formulas.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\trm_ids;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\phrase\term_list as term_list_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class term_list_tests
{

    /**
     * execute all term list unit tests and add the test result to the given testing object
     * @param test_cleanup $t the testing object to cumulate the testing results
     */
    function run(test_cleanup $t): void
    {
        $msg = new user_message(); // a test is an entry point, so it creates the message the list add reports into

        // init
        $sc = new sql_creator();
        $t_trm = new test_terms($t);
        $t->name = 'term_list->';
        $t->resource_path = 'db/term/';

        // start the test section (ts)
        $ts = 'unit term list ';
        $t->header($ts);

        $t->subheader($ts . 'term list display');

        // the debug id shows the names of the terms
        $test_name = 'the debug id shows the term names';
        $trm_lst = $t_trm->term_list();
        $dsp = $trm_lst->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::MATH);

        // negative: an empty list has no debug text
        $test_name = 'the debug id of an empty list';
        $trm_lst = $t_trm->list_empty();
        $dsp = $trm_lst->dsp_id();
        $t->assert_empty($test_name, $dsp);

        // the terms of a list selected by their ids e.g. the terms of a formula from the loaded terms
        $test_name = 'get the terms of a list by their ids';
        $trm_lst = $t_trm->term_list();
        $sel_lst = $trm_lst->get_by_ids(new trm_ids([$t_trm->term()->id()]));
        $t->assert($test_name, $sel_lst->names(), [word_names::MATH]);
        // negative: an id that is not in the list selects nothing
        $test_name = '... but not a term that is not in the list';
        $sel_lst = $trm_lst->get_by_ids(new trm_ids([$t_trm->term_triple()->id()]));
        $t->assert($test_name, $sel_lst->names(), []);


        $t->subheader($ts . 'sql statement creation');

        // load only the names
        $phr_lst = new term_list($t->usr1);
        $t->assert_sql_names($sc, $phr_lst, new term($t->usr1));
        $t->assert_sql_names($sc, $phr_lst, new term($t->usr1), verbs::IS_NAME);

        $test_name = 'load terms by ids';
        $trm_lst = new term_list($t->usr1);
        $trm_ids = new trm_ids(array(3, -2, 4, -7));
        $t->assert_sql_by_ids($test_name, $sc, $trm_lst, $trm_ids);
        $lst = $t_trm->term_list();
        $t->assert_sql_like($sc, $lst);
        $test_name = 'the terms are read with the changes of the user of the list';
        $sc->reset(sql_db::POSTGRES);
        $trm_lst = new term_list($t->usr2);
        $qp = $trm_lst->load_sql_by_ids($sc, $trm_ids);
        $usr_id = intval(reset($qp->par));
        $t->assert($test_name, $usr_id, $t->usr2->id());
        // negative: not with the changes of a fixed user, e.g. the default user of the sql creator
        $test_name = '... and not with the changes of another user';
        $other_qp = new term_list($t->usr1)->load_sql_by_ids($sc, $trm_ids);
        $other_usr_id = intval(reset($other_qp->par));
        $t->assert_not($test_name, $other_usr_id, $t->usr2->id());

        /*
         * TODO Prio 2 activate
        $test_name = 'like speed test';
        $lst = $t_trm->list_huge($t, 1000);
        $t->assert_sql_like($sc, $lst);
        */

        $t->subheader($ts . 'api');

        $trm_lst = $t_trm->term_list_short();
        $t->assert_api($trm_lst);


        $t->subheader($ts . 'html frontend');

        $trm_lst = $t_trm->term_list_short();
        $t->assert_api_to_ui($trm_lst, new term_list_ui());


        $t->subheader($ts . 'sort by impact');

        // build a frontend term list with two words of different impact
        $wrd_low = new word_ui();
        $wrd_low->set_id(1);
        $wrd_low->set_name('low impact term');
        $wrd_low->impact = 1.0;
        $wrd_high = new word_ui();
        $wrd_high->set_id(2);
        $wrd_high->set_name('high impact term');
        $wrd_high->impact = 9.0;
        $trm_lst = new term_list_ui();
        $trm_lst->add($wrd_low->term(), $msg);
        $trm_lst->add($wrd_high->term(), $msg);

        // positive: term->impact returns the impact of the wrapped word
        $test_name = 'term->impact returns the impact of the wrapped word';
        $t->assert($test_name, $wrd_high->term()->get_impact() == 9.0, true);

        // positive: sort_by_impact orders the list with the highest impact term first
        $test_name = 'term_list->sort_by_impact shows the highest impact term first';
        $trm_lst->sort_by_impact();
        $t->assert($test_name, $trm_lst->names(), ['high impact term', 'low impact term']);

        // positive: name_link_by_impact lists the highest impact term before the lower one
        $test_name = 'term_list->name_link_by_impact lists the highest impact term first';
        $links = $trm_lst->name_link_by_impact();
        $t->assert($test_name, strpos($links, 'high impact term') < strpos($links, 'low impact term'), true);

        // negative: an empty term list renders no impact links
        $test_name = 'term_list->name_link_by_impact of an empty list is empty';
        $empty_lst = new term_list_ui();
        $t->assert($test_name, $empty_lst->name_link_by_impact(), '');


        $t->subheader($ts . 'links in three columns');

        // build a frontend term list with five words of descending impact
        $col_lst = new term_list_ui();
        for ($i = 1; $i <= 5; $i++) {
            $wrd = new word_ui();
            $wrd->set_id($i);
            $wrd->set_name('term ' . $i);
            $wrd->impact = 6.0 - $i;
            $col_lst->add($wrd->term(), $msg);
        }
        $cols_html = $col_lst->links_with_context($msg);

        // positive: the result is spread over exactly three balanced columns (col-md-4)
        $test_name = 'term_list->links_with_context shows three columns';
        $t->assert($test_name, substr_count($cols_html, 'col-md-4') == 3, true);

        // positive: the terms keep the impact order across the columns (highest impact term first)
        $test_name = 'term_list->links_with_context lists the highest impact term first';
        $t->assert($test_name, strpos($cols_html, 'term 1') < strpos($cols_html, 'term 5'), true);

        // positive: each of the five entries has a "fas fa-edit" link to its word edit page (m=3)
        $test_name = 'term_list->links_with_context adds a fas fa-edit link per entry';
        $t->assert($test_name, substr_count($cols_html, 'fas fa-edit') == 5, true);

        // positive: the edit link points to the word edit view (views::WORD_EDIT_ID = 3) of the term
        $test_name = 'term_list->links_with_context edit link points to the term edit page';
        $t->assert($test_name, str_contains($cols_html, 'm=' . views::WORD_EDIT_ID . '&amp;id=1'), true);

        // positive: the page-identifying url params of the calling page are added to the edit link
        // with the url_var::BACK ('9') prefix so the edit mask can return to the calling page
        // e.g. if the pod blocks the change of an ip user (see /http/view.php)
        $test_name = 'term_list->links_with_context edit link carries the back params of the calling page';
        $back_html = $col_lst->links_with_context($msg, [url_var::MASK => views::WORD_FIND_ID, url_var::PATTERN => 'term']);
        $t->assert_text_contains($test_name, $back_html,
            url_var::BACK . url_var::MASK . '=' . views::WORD_FIND_ID);
        $test_name = 'term_list->links_with_context edit link keeps the search pattern for the back';
        $t->assert_text_contains($test_name, $back_html, url_var::BACK . url_var::PATTERN . '=term');

        // negative: form state and already prefixed params of the calling page are not repeated
        // in the back part, so the url stays short and no '99m' or '98k' compounds are created
        $test_name = 'term_list->links_with_context back part skips an already prefixed param';
        $dirty_url = [
            url_var::MASK => views::WORD_FIND_ID,
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::PRE . url_var::NAME => 'old name'
        ];
        $back_html = $col_lst->links_with_context($msg, $dirty_url);
        $t->assert_text_not_contains($test_name, $back_html,
            url_var::BACK . url_var::BACK . url_var::MASK . '=');
        $test_name = 'term_list->links_with_context back part skips a form state param';
        $t->assert_text_not_contains($test_name, $back_html,
            url_var::BACK . url_var::PRE . url_var::NAME . '=');

        // negative: an empty term list renders no columns
        $test_name = 'term_list->links_with_context of an empty list is empty';
        $t->assert($test_name, (new term_list_ui())->links_with_context($msg), '');

        // the verbs are changed only by an admin (views::ADMIN_MASK_CODE_IDS), so only an admin gets the edit link
        $test_name = 'term_list->links_with_context offers an admin the edit link of a verb';
        $vrb_lst = new term_list_ui();
        $vrb_lst->add(test_verbs::verb_ui()->term(), $msg);
        $msg_admin = new user_message(new user_ui($t->usr_admin->api_json()));
        $vrb_html = $vrb_lst->links_with_context($msg_admin);
        $t->assert_text_contains($test_name, $vrb_html, icons::EDIT);
        // negative: e.g. the search page of a normal user
        $test_name = '... but not a normal user';
        $msg_normal = new user_message(new user_ui($t->usr_normal->api_json()));
        $vrb_html = $vrb_lst->links_with_context($msg_normal);
        $t->assert_text_not_contains($test_name, $vrb_html, icons::EDIT);

    }

    /**
     * create a term list test object without using a database connection
     * that matches the all members of word with id 1 (math const)
     */
    function get_term_list_related(test_cleanup $t): term_list
    {
        $t_wrd = new test_words($t);
        $t_trp = new test_triples($t);
        $trm_lst = new term_list($t->usr1);
        $trm_lst->add($t_trp->triple_pi()->term());
        $trm_lst->add($t_wrd->word()->term());
        return $trm_lst;
    }

    /**
     * create the standard filled term object
     */
    private function get_term(test_cleanup $t, int $id, string $name, int $type): term
    {
        $result = null;
        if ($type == 1) {
            $wrd = new word($t->usr1);
            $wrd->set($id, $name);
            $result = $wrd->term();
        } elseif ($type == 2)  {
            $trp = new triple($t->usr1);
            $trp->set($id, $name);
            $result = $trp->term();
        } elseif ($type == 3)  {
            $frm = new formula($t->usr1);
            $frm->set($id, $name);
            $result = $frm->term();
        } elseif ($type == 4)  {
            $vrb = new verb();
            $vrb->set($id, $name);
            $result = $vrb->term();
        }
        return $result;
    }

}