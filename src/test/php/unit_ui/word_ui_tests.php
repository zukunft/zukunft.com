<?php

/*

    test/unit_ui/word.php - testing of the html frontend functions for words
    ---------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit_ui;

use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_page;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_preview;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_rank;
use Zukunft\ZukunftCom\main\php\web\group\group as group_ui;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_refs;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_types;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class word_ui_tests
{
    function run(test_cleanup $t, type_lists $cfg): void
    {
        global $mtr;
        $msg = new user_message();

        // init
        $lib = new library();
        $html = new html_base();
        $t_wrd = new test_words($t);
        $t_msk = new test_views($t);
        $t_phr = new test_phrases($t);
        $t_trp = new test_triples($t);

        $base_url = THIS_URL;
        $lan = languages::DEFAULT;
        $url_arr = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::ZH_ID];

        // start the test section (ts)
        $ts = 'unit ui html word ';
        $t->header($ts);

        // a database change is only executed for a known requesting user on the message
        // (docs/llm/state-and-messages.md); the positive twins that save with a message user
        // are the rename and delete tests in unit_write_workflow/*_write_url_tests.php
        $t->subheader($ts . 'url mapper');
        // the own fields of a word depend on the mapping of its parent fields e.g. the id,
        // not on an unrelated earlier error of the request (see docs/llm/dependent-errors.md)
        $test_name = 'the plural of the url is mapped even after an unrelated earlier error of the request';
        $map_err_msg = new user_message();
        $map_err_msg->add_message(msg_id::RESET_MAIL_SENT->value);
        $wrd_map = new word();
        $wrd_map->url_mapper([url_var::ID => word_names::MATH_ID, url_var::PLURAL => word_names::TEST_ADD_PLURAL], $map_err_msg);
        $t->assert($test_name, $wrd_map->plural, word_names::TEST_ADD_PLURAL);
        // only a change or a delete needs the id (see db_object::url_is_change_action)
        $test_name = '... but not if the mapping of the word itself fails e.g. because the id of its change is missing';
        $no_id_url = [url_var::ACTION => url_var::CRUD_UPDATE, url_var::PLURAL => word_names::TEST_ADD_PLURAL];
        $wrd_no_id = new word();
        $wrd_no_id->url_mapper($no_id_url, new user_message());
        $t->assert_true($test_name, $wrd_no_id->plural === null);
        // an existing word is named by its id, so only its change or delete needs the id
        $test_name = 'the update of a word is a change';
        $wrd = $t_wrd->word_dsp();
        $chg_url = [url_var::ACTION => url_var::CRUD_UPDATE];
        $t->assert_true($test_name, $wrd->url_is_change_action($chg_url));
        $test_name = '... like the delete';
        $chg_url = [url_var::ACTION => url_var::CRUD_DELETE];
        $t->assert_true($test_name, $wrd->url_is_change_action($chg_url));
        $test_name = '... and the edit view without a crud action';
        $chg_url = [url_var::MASK => views::WORD_EDIT_ID];
        $t->assert_true($test_name, $wrd->url_is_change_action($chg_url));
        // negative: the page of a word shows it and an add creates a word that has no id yet
        $test_name = 'the page of a word is no change';
        $chg_url = [url_var::MASK => views::WORD_ID];
        $t->assert_false($test_name, $wrd->url_is_change_action($chg_url));
        $test_name = '... and the crud action overrules the view e.g. the create posted with the edit view';
        $chg_url = [url_var::ACTION => url_var::CRUD_CREATE, url_var::MASK => views::WORD_EDIT_ID];
        $t->assert_false($test_name, $wrd->url_is_change_action($chg_url));

        $t->subheader($ts . 'crud guard');
        $test_name = 'add without a message user reports the missing user';
        $no_usr_msg = new user_message();
        $wrd_crud = new word($t_wrd->word()->api_json());
        $result = $wrd_crud->add_via_api($no_usr_msg);
        $t->assert_true($test_name, $result->has_msg_id(msg_id::USER_MISSING));
        $test_name = 'update without a message user reports the missing user';
        $result = $wrd_crud->update($no_usr_msg);
        $t->assert_true($test_name, $result->has_msg_id(msg_id::USER_MISSING));
        $test_name = 'del without a message user reports the missing user';
        $result = $wrd_crud->del($no_usr_msg);
        $t->assert_true($test_name, $result->has_msg_id(msg_id::USER_MISSING));

        $t->subheader($ts . 'debug id');

        // the named sandbox debug text shows the name and the id of the word
        $test_name = 'shows the name of the word';
        $wrd_dsp = new word($t_wrd->word()->api_json());
        $dsp = $wrd_dsp->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::MATH);
        $test_name = '... and its id';
        $id_txt = (string)word_names::MATH_ID;
        $t->assert_text_contains($test_name, $dsp, $id_txt);

        // negative: a word known only by its id e.g. from a url has no name to show
        $test_name = 'shows no name for a word without a name';
        $wrd_dsp = new word();
        $wrd_dsp->set_id(word_names::MATH_ID);
        $dsp = $wrd_dsp->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, word_names::MATH);

        // TODO Prio 2 add a list of differences between the user word and the standard word
        //      with an undo button to change back to the standard
        // TODO Prio 2 add this ui test for all main sandbox objects

        $wrd = new word($t_wrd->word()->api_json());
        $wrd_pi = new word($t_wrd->word_pi()->api_json());
        $wrd_zh = new word($t_wrd->word_zh()->api_json());
        $wrd_city = new word($t_wrd->word_city()->api_json());
        $trp_chf = $t_trp->swiss_franc_ui();
        $test_page = $html->text_h1('Word display test');
        $test_page .= $html->text_h2('names');
        $test_page .= 'with tooltip: ' . $wrd->name_tip() . '<br>';
        $test_page .= 'with link: ' . $wrd->name_link() . '<br>';
        $test_page .= $html->text_h2('buttons');
        $test_page .= 'add button: ' . $wrd->btn_add($url_arr, $base_url) . '<br>';
        $test_page .= 'edit button: ' . $wrd->btn_edit($url_arr, $base_url) . '<br>';
        $test_page .= 'del button: ' . $wrd->btn_del($url_arr, $base_url) . '<br>';
        $test_page .= 'unlink button: ' . $wrd->btn_unlink(1) . '<br>';

        // the same field with the long view list is checked apart from the page,
        // because one page must not hold two fields with the same id
        $test_name = 'the view selector with the long view list keeps the view url var as field name';
        $long_sel = $wrd->view_selector(views::WORD_EDIT, $t_msk->view_list_long_dsp(), $msg);
        $t->assert_text_contains($test_name, $long_sel, 'name="' . url_var::VIEW . '"');

        $test_page .= $html->text_h2('select');
        // e.g. a frontend cache that has not got the phrase types from the backend
        // the selector checks this before it uses the phrase types and else reports an internal error
        $test_name = 'the frontend cache has the phrase types to select the type of a word';
        $t->assert_true($test_name, $cfg->has_phrase_types());
        $test_name = '... but not a cache that has got no phrase types from the backend';
        $t_typ = new test_types($t);
        $t->assert_false($test_name, $t_typ->type_lists_empty_ui()->has_phrase_types());
        $from_rows = $wrd->dsp_type_selector(views::WORD_EDIT, $msg, '', $cfg) . '<br>';
        $from_rows .= $wrd->view_selector(views::WORD_EDIT, $t_msk->view_list_ui(), $msg) . '<br>';
        $test_page .= $html->form(views::WORD_EDIT, $from_rows);
        $test_page .= $html->text_h2('table');
        $test_page .= $html->tbl($html->tr($wrd->th()) . $wrd_pi->tr());
        $test_page .= 'del in columns: ' . $html->tbl($wrd->dsp_del()) . '<br>';
        $test_page .= 'unlink in columns: ' . $html->tbl($wrd_pi->dsp_unlink($wrd->id)) . '<br>';
        $test_page .= $html->text_h2('view header');
        $test_page .= $wrd->header($msg) . '<br>';
        $test_page .= $html->text_h2('parents of ' . $wrd_zh->name());
        $test_page .= 'all: ' . $wrd_zh->parents($msg)->name_link_list() . '<br>';
        $test_page .= 'filtered by a phrase list: '
            . $wrd_zh->parents($msg, $t_phr->list_zh_ui())->name_link_list() . '<br>';
        $test_page .= 'two levels up: '
            . $wrd_zh->parents($msg, null, 2)->name_link_list() . '<br>';
        $test_page .= $html->text_h2('children of ' . $wrd_city->name());
        $test_page .= $wrd_city->children($msg, $t_phr->list_zh_ui())->name_link_list() . '<br>';
        $test_page .= $html->text_h2('similar to ' . $trp_chf->name());
        $test_page .= $trp_chf->similar($msg, $t_phr->list_currency_ui())->name_link_list() . '<br>';
        $test_page .= $t->dsp_title_named_edit($wrd, $msg);

        // show the phrases related to a word as on the default word page
        $list = new ui_list();
        $trp_chf_rel = $t_trp->swiss_franc_related_ui();
        $test_page .= $html->text_h2('phrases related to ' . $trp_chf_rel->name());
        $test_page .= 'symbols and aliases: ' . $list->parents_of_word($trp_chf_rel, $msg) . '<br>';
        $test_page .= 'children without categories: ' . $list->children_of_word($trp_chf_rel, $msg) . '<br>';

        // the children of a word are its subclasses; with several children the component starts
        // with a header of the word plural and the verb plural, e.g. "currencies are", followed
        // by the child phrases "Euro", "Swiss franc" and "US Dollar"
        $wrd_currency_rel = $t_wrd->currency_related_ui();
        $test_page .= $html->text_h2('children of ' . $wrd_currency_rel->name());
        $test_page .= 'children: ' . $list->children_of_word($wrd_currency_rel, $msg) . '<br>';
        // the related words and the related triples split the children by their class
        $test_page .= 'child words: ' . $list->child_words($wrd_currency_rel, $msg) . '<br>';
        $test_page .= 'child triples: ' . $list->child_triples($wrd_currency_rel, $msg) . '<br>';

        // with a single child the component reads as the full statement "Euro is a currency"
        $wrd_currency_single = $t_wrd->single_currency_related_ui();
        $test_page .= $html->text_h2('single child of ' . $wrd_currency_single->name());
        $test_page .= 'child: ' . $list->children_of_word($wrd_currency_single, $msg) . '<br>';

        // show the alias and symbol phrases as on the default word page
        $wrd_eur_rel = $t_wrd->euro_related_ui();
        $test_page .= $html->text_h2('aliases and symbols of ' . $wrd_eur_rel->name());
        $test_page .= $list->phrase_aliases($wrd_eur_rel, $msg) . '<br>';
        $test_page .= $list->phrase_symbols($wrd_eur_rel, $msg) . '<br>';

        // the views that the edit menu of the navbar suggests for a word
        $wrd_menu = $t_wrd->menu_views_ui();
        $test_page .= $html->text_h2('edit menu of ' . $wrd_menu->name());
        $wrd_menu_lst = $wrd_menu->menu_views_ui($cfg, $msg);
        $test_page .= $html->list_unsorted($wrd_menu->menu_view_items_ui($wrd_menu_lst)) . '<br>';
        $test_page .= 'other related phrases: ' . $list->phrases_related_ex_symbols($wrd_eur_rel, $msg) . '<br>';
        // the "related phrases without subtitles" component groups the related phrases by verb
        $test_page .= 'related phrases without subtitles: ' . $list->phrases_related_ex_subtitle($wrd_eur_rel, $msg) . '<br>';

        // show the related stocks sorted by the market capitalisation as on the default company page
        $wrd_company_rel = $t_wrd->company_related_ui();
        $test_page .= $html->text_h2('stocks related to ' . $wrd_company_rel->name());
        $test_page .= 'stocks by impact: ' . $list->phrases_related_ex_symbols($wrd_company_rel, $msg) . '<br>';

        // show the phrase type as read only text e.g. for a word detail view
        $form = new system_form();
        $wrd_measure = new word($t_wrd->hz()->api_json());
        $test_page .= $html->text_h2('phrase type of ' . $wrd_measure->name());
        $test_page .= 'phrase type: ' . $form->show_phrase_type($wrd_measure, $msg) . '<br>';

        // show the formulas assigned to a word as on the default word page
        $t_frm = new test_formulas($t);
        $dto = new data_object();
        // the cache has no column definitions and a unit test has no api to load them from
        $dto->online = false;
        $dto->frm_lnk_lst = $t_frm->formula_link_list_ui();
        $dto->frm_lst = $t_frm->formula_list_ui();
        $wrd_minute = new word($t_wrd->word_minute()->api_json());
        $test_page .= $html->text_h2('formulas assigned to ' . $wrd_minute->name());
        $test_page .= 'formulas: ' . $list->formulas($wrd_minute, $msg, $dto) . '<br>';
        // the formulas of a second word are checked apart from the page, because each list
        // has the form to assign a formula and one page must not hold two forms with the same id
        $test_name = 'the formulas assigned to a second word are listed';
        $frm_html = $list->formulas($wrd, $msg, $dto);
        $t->assert_text_contains($test_name, $frm_html, formula_names::INCREASE);

        // show the values related to a word sorted by impact as on the default word page
        $t_val = new test_values($t);
        $dto->val_lst = $t_val->value_list_zh_impact_ui();
        $test_page .= $html->text_h2('values related to ' . $wrd_zh->name());
        $test_page .= 'values by impact: ' . $list->values_by_word($wrd_zh, $msg, $dto) . '<br>';
        $test_page .= 'most relevant: ' . $list->values_most_relevant($wrd_zh, $msg, $dto) . '<br>';
        // the phrase values view shows the same values in up to four wrapping columns
        $test_page .= 'in columns: ' . $list->values_in_columns($wrd_zh, $msg, $dto) . '<br>';
        // the table view shows the same values with one column per related phrase
        $test_page .= 'as table: ' . $list->table_with_related_columns($wrd_zh, $msg, $dto) . '<br>';

        // the phrase title of the table view: for a word the same title as the default word view
        $test_page .= $html->text_h2('phrase title of ' . $wrd_zh->name());
        $test_page .= $form->title_phrase($wrd_zh, $msg) . '<br>';
        $t->html_page_test($test_page, 'word html components', 'word', $msg, $base_url, $lan);

        $t->subheader($ts . 'values in columns');
        $test_name = 'the values are shown in a wrapping column row';
        $col_html = $list->values_in_columns($wrd_zh, $msg, $dto);
        $t->assert_text_contains($test_name, $col_html, 'class="row');
        $test_name = 'the phrase of the page is not repeated as a column headline';
        $t->assert_text_not_contains($test_name, $col_html, styles::VALUE_GROUP_TITLE . '">' . word_names::ZH);
        $test_name = 'without a word no column is shown';
        $t->assert($test_name, $list->values_in_columns(null, $msg, $dto), '');

        $t->subheader($ts . 'table with related columns');
        $tbl_html = $list->table_with_related_columns($wrd_zh, $msg, $dto);
        $test_name = 'the values are shown as a table';
        $t->assert_text_contains($test_name, $tbl_html, '<table');
        $test_name = 'the top left header cell is empty, because the row phrases differ per row';
        $t->assert_text_contains($test_name, $tbl_html, '<th></th>');
        // both values of the page word are related to a different triple, so no triple is used by
        // enough values to head a column and both values are shown in the "Values" column
        $test_name = 'the high impact triple of a value is shown as a row name';
        $t->assert_text_contains($test_name, $tbl_html, triple_names::COMPANY_ZURICH);
        $test_name = 'the low impact triple of a value is shown as a row name';
        $t->assert_text_contains($test_name, $tbl_html, triple_names::CITY_ZH_NAME);
        $test_name = 'the high impact row is shown before the low impact row';
        $t->assert_text_order($test_name, $tbl_html,
            triple_names::COMPANY_ZURICH, triple_names::CITY_ZH_NAME);
        $test_name = 'without a word no table is shown';
        $t->assert($test_name, $list->table_with_related_columns(null, $msg, $dto), '');

        $t->subheader($ts . 'phrase title');
        // the table view uses one title component for a word and a triple, so for a word it must
        // show the same title as the default word view
        $test_name = 'the phrase title of a word is the named title';
        $t->assert($test_name, $form->title_phrase($wrd_zh, $msg), $form->title_named($wrd_zh, $msg));
        $test_name = 'the phrase title names the word';
        $t->assert_text_contains($test_name, $form->title_phrase($wrd_zh, $msg), word_names::ZH);

        $t->subheader($ts . 'related phrases');
        $test_name = 'the symbol triple of the word is shown';
        $t->assert_text_contains($test_name, $list->parents_of_word($trp_chf_rel, $msg), words::CHF);
        $test_name = 'a word category is not shown among its children, which are its subclasses';
        $t->assert_text_not_contains($test_name, $list->children_of_word($trp_chf_rel, $msg), word_names::CURRENCY);
        // the children of a word are its subclasses (the phrases that "are a" the word)
        $currency_children = $list->children_of_word($wrd_currency_rel, $msg);
        $test_name = 'the subclasses of currency include Euro';
        $t->assert_text_contains($test_name, $currency_children, word_names::EURO);
        $test_name = 'the subclasses of currency include Swiss franc';
        $t->assert_text_contains($test_name, $currency_children, triple_names::SWISS_FRANC);
        $test_name = 'with several children the header uses the word plural "currencies"';
        $t->assert_text_contains($test_name, $currency_children, word_names::CURRENCIES);
        // the related words show only the children that are words
        $child_words = $list->child_words($wrd_currency_rel, $msg);
        $test_name = 'the child words of currency include the word Euro';
        $t->assert_text_contains($test_name, $child_words, word_names::EURO);
        $test_name = '... but not the triple Swiss franc';
        $t->assert_text_not_contains($test_name, $child_words, triple_names::SWISS_FRANC);
        // the related triples show only the children that are triples
        $child_triples = $list->child_triples($wrd_currency_rel, $msg);
        $test_name = 'the child triples of currency include the triple Swiss franc';
        $t->assert_text_contains($test_name, $child_triples, triple_names::SWISS_FRANC);
        $test_name = '... but not the word Euro';
        $t->assert_text_not_contains($test_name, $child_triples, word_names::EURO);
        // with Euro as the only child the related words read as the full statement "Euro is a currency"
        $test_name = 'a single child word is shown as the statement with its parent currency';
        $single_words = $list->child_words($wrd_currency_single, $msg);
        $t->assert_text_contains($test_name, $single_words, word_names::CURRENCY);
        // negative: without a child triple the related triples stay empty
        $test_name = 'the related triples of a word with only a child word are empty';
        $single_triples = $list->child_triples($wrd_currency_single, $msg);
        $t->assert($test_name, $single_triples, '');
        // a single child is shown as the full statement, e.g. "Euro is a currency"
        $currency_single = $list->children_of_word($wrd_currency_single, $msg);
        $test_name = 'a single child statement names the child Euro';
        $t->assert_text_contains($test_name, $currency_single, word_names::EURO);
        $test_name = 'a single child statement names the parent currency';
        $t->assert_text_contains($test_name, $currency_single, word_names::CURRENCY);
        $test_name = 'without related phrases the section stays empty';
        $t->assert($test_name, $list->parents_of_word($trp_chf, $msg, new phrase_list()), '');

        $msg->reset();
        $t->subheader($ts . 'edit menu');
        // first the views directly linked to the word, then the views of the parents sorted by name
        $test_name = 'the edit menu offers the own view, the assigned view and then the parent views';
        $menu_ids = $wrd_menu->menu_views_ui($cfg, $msg)->ids();
        $top_ids = array_slice($menu_ids, 0, 4);
        $t->assert($test_name, $top_ids, [views::MATH_CONST_ID, views::SCIENCE_ID, views::EDUCATION_ID, views::HISTORIC_ID]);
        $test_name = '... and then the general word views';
        $menu_ids = $wrd_menu->menu_views_ui($cfg, $msg)->ids();
        $t->assert_contains($test_name, $menu_ids, views::WORD_ID);
        // negative: science is assigned and a parent view, but offered only once
        $test_name = '... and each view only once';
        $id_counts = array_count_values($menu_ids);
        $science_count = $id_counts[views::SCIENCE_ID] ?? 0;
        $t->assert($test_name, $science_count, 1);
        // a repeated view is normal in the menu, so it must not leave a message, which would e.g. stop
        // the confirmed save of an edit form that is shown with this menu
        $test_name = '... without a message about the repeated views';
        $msg_txt = $msg->text();
        $t->assert($test_name, $msg_txt, '');
        $test_name = 'each view of the edit menu has the switch icon';
        $menu_items = $wrd_menu->menu_view_items_ui($wrd_menu_lst);
        $t->assert_text_contains($test_name, $menu_items, icons::VIEW_SWITCH);
        $test_name = '... behind the view name in the same row';
        $t->assert_text_contains($test_name, $menu_items, styles::FLEX_ROW);
        // negative: the view itself is changed by the "change this view" entry of the menu
        $test_name = '... but no edit icon';
        $t->assert_text_not_contains($test_name, $menu_items, icons::EDIT);
        // the own view of the word has no switch icon, because the word is always shown with it
        $test_name = 'the own view of a word in the edit menu has no switch icon';
        $own_lst = $t_msk->menu_view_list_ui($t_msk->view_math());
        $own_items = $wrd_menu->menu_view_items_ui($own_lst);
        $t->assert_text_not_contains($test_name, $own_items, icons::VIEW_SWITCH);
        // negative: another view e.g. the assigned view science keeps the switch icon
        $test_name = '... but another view has the switch icon';
        $sci_lst = $t_msk->menu_view_list_ui($t_msk->view_science());
        $sci_items = $wrd_menu->menu_view_items_ui($sci_lst);
        $t->assert_text_contains($test_name, $sci_items, icons::VIEW_SWITCH);
        // a word without a name e.g. a new word still gets the view entries
        $test_name = 'a word without a name still gets the view entries of the edit menu';
        $new_items = new word()->menu_view_items_ui($sci_lst);
        $t->assert_text_contains($test_name, $new_items, views::SCIENCE);
        // the tooltip of the view entry names the word by an empty name, because it has none yet
        $test_name = '... with an empty word name in the tooltip';
        $empty_tip = $lib->msg_var_replace($mtr->txt(msg_id::BUTTON_VIEW_SHOW_TIP), msg_id::VAR_NAME, '');
        $empty_tip = $lib->msg_var_replace($empty_tip, msg_id::VAR_VIEW_NAME, views::SCIENCE);
        $empty_title = htmlspecialchars($empty_tip, ENT_QUOTES);
        $t->assert_text_contains($test_name, $new_items, $empty_title);
        // negative: a word with a name e.g. mathematics is named in the tooltip
        $test_name = '... but a word with a name has no empty name in the tooltip';
        $t->assert_text_not_contains($test_name, $sci_items, $empty_title);
        // an object without an edit view of its own e.g. a group gets no switch icon, because
        // the inherited edit view is the one of a word
        $test_name = 'an object without its own edit view has no switch icon in the edit menu';
        $grp_items = new group_ui()->menu_view_items_ui($sci_lst);
        $t->assert_text_not_contains($test_name, $grp_items, icons::VIEW_SWITCH);
        // the edit menu is the only place that offers the views of the object, so the tab box of
        // the page has no views tab and does not repeat the view links
        $test_name = 'a word with related views has no views tab on its page';
        $wrd_views = new word();
        $wrd_views->view_lst = $sci_lst;
        $views_tab = $list->view_tab_box($wrd_views, $msg, true);
        $views_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_VIEWS)) . '"';
        $t->assert_text_not_contains($test_name, $views_tab, $views_tab_ref);
        $test_name = '... and no link to its related views';
        $t->assert_text_not_contains($test_name, $views_tab, views::SCIENCE);
        // positive: the same views are still offered by the edit menu of the navbar
        $test_name = '... but the edit menu offers them';
        $views_menu = $wrd_views->menu_view_items_ui($sci_lst);
        $t->assert_text_contains($test_name, $views_menu, views::SCIENCE);
        // the view that shows the page is grey with a tooltip that names the shown word
        $test_name = 'the view that shows the page is grey in the edit menu';
        $used_items = $wrd_menu->menu_view_items_ui($own_lst, views::MATH_CONST_ID);
        $grey_class = 'class="' . styles::STYLE_GREY . '"';
        $t->assert_text_contains($test_name, $used_items, $grey_class);
        $test_name = '... with the tooltip that the view has been used to show the word';
        $used_tip = $lib->msg_var_replace($mtr->txt(msg_id::BUTTON_VIEW_USED_TIP), msg_id::VAR_NAME, word_names::MATH);
        $used_title = htmlspecialchars($used_tip, ENT_QUOTES);
        $t->assert_text_contains($test_name, $used_items, $used_title);
        // negative: a view that does not show the page is not grey
        $test_name = '... but a view that does not show the page is not grey';
        $t->assert_text_not_contains($test_name, $own_items, $grey_class);
        // negative: a word without own, assigned or parent views in a cache without system views has no entries
        $test_name = '... but a word without any suggested view has no entries';
        $t_typ = new test_types($t);
        $chf_ui = $t_wrd->chf_ui();
        $empty_typ_lst = $t_typ->type_lists_empty_ui();
        $chf_menu_lst = $chf_ui->menu_views_ui($empty_typ_lst, $msg);
        $menu_items = $chf_ui->menu_view_items_ui($chf_menu_lst);
        $t->assert($test_name, $menu_items, '');
        // the tooltip of "... more" names some views that the menu does not offer
        $test_name = 'the more views of a word are views that the edit menu does not offer';
        $more_names = $wrd_menu->menu_more_names_ui($cfg, $wrd_menu_lst);
        $menu_names = $wrd_menu_lst->names();
        $t->assert_contains_not($test_name, $more_names, $menu_names);
        // the cache has many more system views, so the tooltip names the configured number
        $test_name = '... and only a few of them';
        $more_count = count($more_names);
        $t->assert($test_name, $more_count, word::MENU_MORE_NAMES);
        // negative: a cache without system views has no more views
        $test_name = '... but a cache without system views has none';
        $no_names = $chf_ui->menu_more_names_ui($empty_typ_lst, $chf_menu_lst);
        $t->assert($test_name, $no_names, []);
        // the navbar shows the suggested views below the sub header alternative views
        $alt_header = 'class="' . styles::MENU_HEADER . '">' . $mtr->txt(msg_id::NAVBAR_ALTERNATIVE_VIEW);
        $test_name = 'the edit menu of the navbar shows the suggested views below the sub header alternative views';
        $menu_items = $wrd_menu->menu_view_items_ui($wrd_menu_lst);
        $nav_html = $html->navbar(views::WORD_ID, [], null, null, false, $t_msk->menu_items_ui($menu_items));
        $t->assert_text_order($test_name, $nav_html, $alt_header, views::SCIENCE);
        // the entries of the page e.g. the table columns come first, above the sub header alternative views
        $test_name = 'the entries of the page are above the sub header alternative views';
        $page_items = $html->list_item(msg_id::TABLE_MENU_COLUMNS->text(), styles::MENU_HEADER);
        $page_mnu = $t_msk->menu_items_ui($menu_items, $page_items);
        $nav_html = $html->navbar(views::WORD_ID, [], null, null, false, $page_mnu);
        $t->assert_text_order($test_name, $nav_html, msg_id::TABLE_MENU_COLUMNS->text(), $alt_header);
        // negative: a page without suggested views has neither the sub header alternative views nor a link with that name
        $test_name = 'a page without suggested views has no sub header alternative views';
        $nav_html = $html->navbar(views::WORD_ID);
        $t->assert_text_not_contains($test_name, $nav_html, $alt_header);
        $test_name = '... and no link to a placeholder page';
        $t->assert_text_not_contains($test_name, $nav_html, url_var::MASK . '=view_change');
        $msg->reset();

        $t->subheader($ts . 'aliases and symbols');
        $test_name = 'one alias is shown with the singular text';
        $alias_html = $list->phrase_aliases($wrd_eur_rel, $msg);
        $t->assert_text_contains($test_name, $alias_html, $mtr->txt(msg_id::PHRASE_ALIAS));
        $test_name = 'the alias line is not broken across lines';
        $t->assert_text_contains($test_name, $alias_html, styles::TEXT_NOWRAP);
        $test_name = 'the euro sign is linked as alias';
        $t->assert_text_contains($test_name, $alias_html, word_names::EURO_SIGN);
        $symbol_html = $list->phrase_symbols($wrd_eur_rel, $msg);
        $test_name = 'one symbol is shown with the singular text';
        $t->assert_text_not_contains($test_name, $symbol_html, $mtr->txt(msg_id::PHRASE_SYMBOLS));
        $test_name = 'the currency code is linked as symbol';
        $t->assert_text_contains($test_name, $symbol_html, word_names::EUR);
        $ex_html = $list->phrases_related_ex_symbols($wrd_eur_rel, $msg);
        $test_name = 'the other related phrases are listed';
        $t->assert_text_contains($test_name, $ex_html, triple_names::IN_EUR);
        $test_name = 'the alias triples are excluded from the related phrases';
        $t->assert_text_not_contains($test_name, $ex_html, triple_names::EURO_SIGN_ALIAS);
        // the "related phrases without subtitles" component groups the related triples by verb,
        // showing the verb (linked to its page) followed by the linked phrases instead of the
        // full triple name (e.g. the "in" group with "EUR" instead of "in EUR")
        $sub_html = $list->phrases_related_ex_subtitle($wrd_eur_rel, $msg);
        $test_name = 'the linked phrase is shown in its verb group';
        $t->assert_text_contains($test_name, $sub_html, word_names::EUR);
        $test_name = 'the full triple name is replaced by the verb group';
        $t->assert_text_not_contains($test_name, $sub_html, triple_names::IN_EUR);

        // a word without an "is a" parent gets the form to define it as one of the categories, which
        // opens the triple add view with the word, the verb "is a" and the selected category
        $test_name = 'a word without an is a parent offers to define it as a category';
        $ctg_dto = new data_object();
        $ctg_dto->ctg_lst = $t_phr->list_zh_ui();
        $cur_phr = $wrd_currency_rel->phrase();
        $define_html = $list->phrases_related_ex_subtitle($wrd_currency_rel, $msg, null, $ctg_dto, true, $url_arr);
        $mask_field = $html->form_hidden(url_var::MASK, (string)views::TRIPLE_ADD_DETAIL_ID);
        $t->assert_text_contains($test_name, $define_html, $mask_field);
        $test_name = '... with the word as from side of the new triple';
        $from_field = $html->form_hidden(url_var::PHRASE_FROM, (string)$cur_phr->id());
        $t->assert_text_contains($test_name, $define_html, $from_field);
        $test_name = '... with the verb is a';
        $verb_field = $html->form_hidden(url_var::VERB, (string)verbs::IS_ID);
        $t->assert_text_contains($test_name, $define_html, $verb_field);
        $test_name = '... with the categories to select';
        $t->assert_text_contains($test_name, $define_html, $t_wrd->word_city()->name());
        $test_name = '... with the add button';
        $t->assert_text_contains($test_name, $define_html, $mtr->txt(msg_id::SYSTEM_BUTTON_ADD));
        $test_name = 'a word with an is a parent is not offered to be defined';
        $eur_html = $list->phrases_related_ex_subtitle($wrd_eur_rel, $msg, null, $ctg_dto, true, $url_arr);
        $t->assert_text_not_contains($test_name, $eur_html, url_var::PHRASE_FROM);
        $test_name = 'a word is not offered to be defined without a category to select';
        $no_ctg_html = $list->phrases_related_ex_subtitle($wrd_currency_rel, $msg, null, new data_object(), true);
        $t->assert_text_not_contains($test_name, $no_ctg_html, url_var::PHRASE_FROM);
        $test_name = '... but told that no category can be selected';
        $t->assert_text_contains($test_name, $no_ctg_html, $mtr->txt(msg_id::INFO_NO_CATEGORY_TO_SELECT));
        // like the formula link form the define form is hidden until the plus icon is pressed
        $test_name = 'the define form is hidden until the plus icon is pressed';
        $t->assert_text_contains($test_name, $define_html, '#' . styles::DEFINE_PHRASE_PANE);
        $test_name = '... in a pane that the url fragment opens';
        $t->assert_text_contains($test_name, $define_html, styles::TOGGLE_PANE);
        $test_name = '... next to the plus icon';
        $t->assert_text_contains($test_name, $define_html, icons::ADD);
        $test_name = 'a word with an is a parent gets no define icon';
        $t->assert_text_not_contains($test_name, $eur_html, styles::DEFINE_PHRASE_PANE);
        $test_name = 'without an alias nothing is shown';
        $t->assert($test_name, $list->phrase_aliases($trp_chf_rel, $msg), '');
        // negative: the symbol line and the related phrases of a phrase without relations stay empty
        $test_name = 'without a symbol nothing is shown';
        $t->assert($test_name, $list->phrase_symbols($wrd_zh, $msg, new phrase_list()), '');
        $test_name = 'without related phrases no other related phrase is shown';
        $t->assert($test_name, $list->phrases_related_ex_symbols($wrd_zh, $msg, new phrase_list()), '');

        $t->subheader($ts . 'phrase type');
        $test_name = 'the phrase type name is shown';
        $t->assert($test_name, $form->show_phrase_type($wrd_measure, $msg), phrase_types::MEASURE_NAME);
        $test_name = 'a word without a type shows an empty text';
        $t->assert($test_name, $form->show_phrase_type($wrd_zh, $msg), '');

        $t->subheader($ts . 'assigned formulas');
        $test_name = 'the formula assigned to the word is listed';
        $t->assert_text_contains($test_name, $list->formulas($wrd_minute, $msg, $dto), formula_names::SCALE_TO_SEC);
        $test_name = 'the sample formula of the default test word is listed';
        $t->assert_text_contains($test_name, $list->formulas($wrd, $msg, $dto), formula_names::INCREASE);
        // the link form below the list offers every cached formula, so a word without an assigned
        // formula is proven by the missing link to a formula page, not by the missing name
        $test_name = 'a word without assigned formulas links no formula';
        $zh_html = $list->formulas($wrd_zh, $msg, $dto);
        $t->assert_text_not_contains($test_name, $zh_html,
            url_var::MASK . url_var::EQ . views::FORMULA_ID);

        // below the formula list the link icon opens the form that assigns an existing formula
        // to the shown phrase; it is also shown for a word that has no formula yet
        $test_name = 'the formula list offers the link icon';
        $t->assert_text_contains($test_name, $zh_html, icons::LINK);
        $test_name = 'the link icon opens the hidden formula link form';
        $t->assert_text_contains($test_name, $zh_html, '#' . styles::FORMULA_LINK_PANE);
        $test_name = 'the formula link form posts the formula link add mask';
        $frm_html = $list->formulas($wrd, $msg, $dto);
        $t->assert_text_contains($test_name, $frm_html,
            $html->form_hidden(url_var::MASK, (string)views::FORMULA_LINK_ADD_ID));
        $test_name = 'the formula link form asks to confirm the new link';
        $t->assert_text_contains($test_name, $frm_html,
            $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRM));
        $test_name = 'the formula link form assigns the formula to the shown phrase';
        $t->assert_text_contains($test_name, $frm_html,
            $html->form_hidden(url_var::PHRASE, (string)$wrd->phrase()->id()));
        // the word without an assigned formula shows the name only in the selector of the form
        $test_name = 'the formula link form offers a formula to select';
        $t->assert_text_contains($test_name, $zh_html, formula_names::INCREASE);
        // the icon does not depend on the cache, so that a page looks the same whether the
        // formulas come from the request cache or from the backend; with nothing to select the
        // pane says so instead of offering a form that can only fail on save
        $test_name = 'a page without cached formulas still shows the link icon';
        $empty_html = $list->formulas($wrd, $msg, new data_object(), true);
        $t->assert_text_contains($test_name, $empty_html, icons::LINK);
        $test_name = 'a page without a formula to link says so';
        $t->assert_text_contains($test_name, $empty_html, $mtr->txt(msg_id::INFO_NO_FORMULA_TO_LINK));
        $test_name = 'a page without a formula to link offers no link button';
        $link_button = $html->form_submit($mtr->txt(msg_id::SYSTEM_BUTTON_LINK));
        $t->assert_text_not_contains($test_name, $empty_html, $link_button);
        $test_name = 'a page with a formula to link offers the link button';
        $t->assert_text_contains($test_name, $frm_html, $link_button);
        // after the save the user returns to the page with the form, not to the page of the new link
        $test_name = 'the formula link form returns to the shown page';
        $page_url = [url_var::MASK => views::WORD_ID, url_var::ID => $wrd->id()];
        $back_html = $list->formulas($wrd, $msg, $dto, false, $page_url);
        $back_field = $html->form_hidden(url_var::BACK . url_var::MASK, (string)views::WORD_ID);
        $t->assert_text_contains($test_name, $back_html, $back_field);
        $test_name = 'the formula link form without a page url sets no back target';
        $t->assert_text_not_contains($test_name, $frm_html, url_var::BACK . url_var::MASK);

        // the formulas subtitle of a word or triple page offers the boxed plus icon that adds a formula
        // already linked to the shown phrase, which travels as '7'-prefixed link var
        $page = new system_page();
        $test_name = 'the formulas subtitle offers to add a formula';
        $sub_html = $page->system_sub_tile($msg, msg_id::FORM_SUB_TITLE_FORMULAS, $wrd, $page_url, views::WORD_ID);
        $t->assert_text_contains($test_name, $sub_html, icons::ADD);
        $test_name = 'the add formula icon opens the formula add view';
        $add_par = url_var::MASK . url_var::EQ . views::FORMULA_ADD_ID;
        $t->assert_text_contains($test_name, $sub_html, $add_par);
        $test_name = 'the add formula icon links the new formula to the shown word';
        $wrd_link = html_base::link_url_part([url_var::PHRASE => $wrd->phrase()->id()]);
        $t->assert_text_contains($test_name, $sub_html, $wrd_link);
        $test_name = 'the add formula icon returns to the shown page';
        $back_par = url_var::BACK . url_var::MASK . url_var::EQ . views::WORD_ID;
        $t->assert_text_contains($test_name, $sub_html, $back_par);
        $test_name = 'the add formula icon links the new formula to the shown triple';
        $trp_html = $page->system_sub_tile($msg,
            msg_id::FORM_SUB_TITLE_FORMULAS, $trp_chf, $page_url, views::TRIPLE_ID);
        $trp_link = html_base::link_url_part([url_var::PHRASE => $trp_chf->phrase()->id()]);
        $t->assert_text_contains($test_name, $trp_html, $trp_link);
        $test_name = 'another subtitle offers no add formula icon';
        $other_html = $page->system_sub_tile($msg,
            msg_id::FORM_SUB_TITLE_ASSIGNED_PHRASES, $wrd, $page_url, views::WORD_ID);
        $t->assert_text_not_contains($test_name, $other_html, icons::ADD);
        // on the default view, so that only the missing phrase prevents the icon
        $test_name = 'the formulas subtitle without a shown phrase offers no add formula icon';
        $no_phr_html = $page->system_sub_tile($msg, msg_id::FORM_SUB_TITLE_FORMULAS, null, $page_url, views::WORD_ID);
        $t->assert_text_not_contains($test_name, $no_phr_html, icons::ADD);

        // the values subtitle offers the plus icon that opens the value add view with the shown phrase preset
        $test_name = 'the values subtitle offers to add a value';
        $val_sub_html = $page->system_sub_tile($msg, msg_id::FORM_SUB_TITLE_VALUES, $wrd, $page_url, views::WORD_ID);
        $t->assert_text_contains($test_name, $val_sub_html, icons::ADD);
        // the default frontend type is pure html, which adds a value by selecting its phrases step by step
        $test_name = 'the add value icon opens the view that selects the phrases step by step';
        $val_add_par = url_var::MASK . url_var::EQ . views::VALUE_ADD_NO_JS_ID;
        $t->assert_text_contains($test_name, $val_sub_html, $val_add_par);
        $test_name = 'the add value icon presets the shown word';
        $wrd_preset = url_var::PHRASE_LIST . url_var::EQ . $wrd->phrase()->id();
        $t->assert_text_contains($test_name, $val_sub_html, $wrd_preset);
        $test_name = 'the add value icon presets the shown triple';
        $trp_val_html = $page->system_sub_tile($msg,
            msg_id::FORM_SUB_TITLE_VALUES, $trp_chf, $page_url, views::TRIPLE_ID);
        $trp_preset = url_var::PHRASE_LIST . url_var::EQ . $trp_chf->phrase()->id();
        $t->assert_text_contains($test_name, $trp_val_html, $trp_preset);
        // on the default view, so that only the missing phrase prevents the icon
        $test_name = 'the values subtitle without a shown phrase offers no add value icon';
        $no_phr_val_html = $page->system_sub_tile($msg, msg_id::FORM_SUB_TITLE_VALUES, null, $page_url, views::WORD_ID);
        $t->assert_text_not_contains($test_name, $no_phr_val_html, icons::ADD);
        // only the default view offers to add a value, not the change forms of the word
        $test_name = 'the values subtitle of the word delete view offers no add value icon';
        $del_val_html = $page->system_sub_tile($msg,
            msg_id::FORM_SUB_TITLE_VALUES, $wrd, $page_url, views::WORD_DEL_ID);
        $t->assert_text_not_contains($test_name, $del_val_html, icons::ADD);
        $test_name = 'the values subtitle of the word edit view offers no add value icon';
        $edit_val_html = $page->system_sub_tile($msg,
            msg_id::FORM_SUB_TITLE_VALUES, $wrd, $page_url, views::WORD_EDIT_ID);
        $t->assert_text_not_contains($test_name, $edit_val_html, icons::ADD);

        // the add form and the confirm view carry the link vars to the confirm submit (see form_back)
        $test_name = 'the hidden back fields carry the link vars of a new object';
        $link_url = [
            url_var::LINK . url_var::PHRASE => $wrd->phrase()->id(),
            url_var::LINK . url_var::ID => $wrd->id()
        ];
        $hidden_html = $form->form_back(views::FORMULA_ADD_ID, 0, $link_url);
        $phr_field = 'name="' . url_var::LINK . url_var::PHRASE . '"';
        $t->assert_text_contains($test_name, $hidden_html, $phr_field);
        $test_name = 'the hidden back fields drop a link var that a link may not name';
        $id_field = 'name="' . url_var::LINK . url_var::ID . '"';
        $t->assert_text_not_contains($test_name, $hidden_html, $id_field);

        // a user without login cannot save the link, so the icon is greyed out and the pane
        // names the reason instead of a form that the backend would only reject
        global $ui_sys;
        $usr_known = $ui_sys->usr;
        $ip_ui = new user_ui();
        $ip_id = $ui_sys->typ_lst_cache->usr_pro->id(user_profiles::IP_ONLY);
        $ip_ui->api_mapper([
            json_fields::ID => users::TEST_USER_ID,
            json_fields::PROFILE_ID => $ip_id], $msg);
        $test_name = 'a user with the ip only profile cannot save a change';
        $t->assert_true($test_name, $ip_ui->is_blocked());
        // unlike is_ip_only an unknown profile is not blocked (see user::is_blocked)
        $test_name = 'a user whose profile is not known can save a change';
        $t->assert_false($test_name, $usr_known->is_blocked());
        $ui_sys->usr = $ip_ui;
        $icon_grey = styles::HEADING_ICON_INLINE . ' ' . styles::STYLE_GREY;
        $test_name = 'the formula link icon of a user without login is grey';
        $ip_html = $list->formulas($wrd, $msg, $dto);
        $t->assert_text_contains($test_name, $ip_html, $icon_grey);
        $test_name = 'the formula link icon of a user without login asks for a login';
        $t->assert_text_contains($test_name, $ip_html, $mtr->txt(msg_id::FORMULA_LINK_BLOCKED));
        $test_name = 'the formula link pane of a user without login says why nothing is linked';
        $t->assert_text_contains($test_name, $ip_html, $mtr->txt(msg_id::CHANGE_BLOCKED_FOR_IP_USER));
        $test_name = 'the formula link pane of a user without login offers no link button';
        $t->assert_text_not_contains($test_name, $ip_html, $link_button);
        $test_name = 'the formula add icon of a user without login is grey';
        $ip_add_html = $list->formula_add_link($wrd->phrase(), $page_url);
        $t->assert_text_contains($test_name, $ip_add_html, $icon_grey);
        $test_name = 'the formula add icon of a user without login asks for a login';
        $t->assert_text_contains($test_name, $ip_add_html, $mtr->txt(msg_id::FORMULA_ADD_BLOCKED));
        $test_name = 'the value add icon of a user without login is grey';
        $ip_val_html = $list->value_add_link($wrd->phrase(), $msg, $page_url);
        $t->assert_text_contains($test_name, $ip_val_html, $icon_grey);
        $test_name = 'the value add icon of a user without login asks for a login';
        $t->assert_text_contains($test_name, $ip_val_html, $mtr->txt(msg_id::VALUE_ADD_BLOCKED));
        // negative: a phrase without a db id cannot be linked or preset, so it gets no add icon
        $test_name = 'a phrase that is not yet saved gets no formula add icon';
        $phr_unsaved = new phrase();
        $t->assert($test_name, $list->formula_add_link($phr_unsaved, $page_url), '');
        $test_name = '... and no value add icon';
        $t->assert($test_name, $list->value_add_link($phr_unsaved, $msg, $page_url), '');
        $test_name = 'the define icon of a user without login is grey';
        $ip_define_html = $list->phrases_related_ex_subtitle($wrd_currency_rel, $msg, null, $ctg_dto, true, $url_arr);
        $t->assert_text_contains($test_name, $ip_define_html, $icon_grey);
        $test_name = 'the define icon of a user without login asks for a login';
        $t->assert_text_contains($test_name, $ip_define_html, $mtr->txt(msg_id::DEFINE_PHRASE_BLOCKED));
        $test_name = 'the define pane of a user without login says why nothing can be defined';
        $t->assert_text_contains($test_name, $ip_define_html, $mtr->txt(msg_id::CHANGE_BLOCKED_FOR_IP_USER));
        $test_name = 'the define pane of a user without login offers no form';
        $t->assert_text_not_contains($test_name, $ip_define_html, url_var::PHRASE_FROM);
        $test_name = 'the edit icon behind the title of a user without login is grey';
        $ip_edit_html = $wrd->edit_icon_link($url_arr);
        $t->assert_text_contains($test_name, $ip_edit_html, $icon_grey);
        $test_name = '... and asks for a login';
        $t->assert_text_contains($test_name, $ip_edit_html, $mtr->txt(msg_id::CHANGE_LOGIN_REQUIRED));
        $test_name = 'the add button of a user without login is grey and asks for a login';
        $ip_add_btn = $wrd->btn_add($url_arr);
        $t->assert_text_contains($test_name, $ip_add_btn, styles::STYLE_GREY);
        $t->assert_text_contains($test_name, $ip_add_btn, $mtr->txt(msg_id::CHANGE_LOGIN_REQUIRED));
        $ui_sys->usr = $usr_known;
        $test_name = 'the edit icon of a known user is not grey and asks for nothing';
        $known_edit_html = $wrd->edit_icon_link($url_arr);
        $t->assert_text_not_contains($test_name, $known_edit_html, styles::STYLE_GREY);
        $t->assert_text_not_contains($test_name, $known_edit_html, $mtr->txt(msg_id::CHANGE_LOGIN_REQUIRED));
        $test_name = 'the formula link icon of a known user is not grey';
        $t->assert_text_not_contains($test_name, $list->formulas($wrd, $msg, $dto), $icon_grey);
        $test_name = 'the formula add icon of a known user is not grey';
        $t->assert_text_not_contains($test_name, $sub_html, $icon_grey);

        // a selector that offers only one selection list ends with the more entry, so that the
        // user knows that a formula outside of it needs the add form
        $more_html = '<option value="0" disabled>' . $mtr->txt(msg_id::PLEASE_SELECT_SHORT) . '</option>';
        $test_name = 'a formula selector that is not cut has no more entry';
        $t->assert_text_not_contains($test_name, $frm_html, $more_html);
        $test_name = 'a cut formula selector ends with the more entry';
        $sel = $dto->formula_list()->selector_ui(views::FORMULA_LINK_ADD, 0, url_var::FORMULA);
        $sel->more_text = $mtr->txt(msg_id::PLEASE_SELECT_SHORT);
        $t->assert_text_contains($test_name, $sel->display(), $more_html);
        // negative: a page without formulas offers no formula to select
        $test_name = 'a formula selector without formulas has no option';
        $dto_no_frm = new data_object();
        $sel_empty = $dto_no_frm->formula_list()->selector_ui(views::FORMULA_LINK_ADD, 0, url_var::FORMULA);
        $t->assert($test_name, $sel_empty->lst, []);

        $t->subheader($ts . 'related sorted by impact');
        $stock_html = $list->phrases_related($msg, $wrd_company_rel);
        $test_name = 'the stock with the highest market capitalisation is first';
        $t->assert_text_order($test_name, $stock_html, triple_names::COMPANY_ABB, triple_names::COMPANY_ZURICH);
        $test_name = 'the stock with the lowest market capitalisation is last';
        $t->assert_text_order($test_name, $stock_html, triple_names::COMPANY_ZURICH, triple_names::COMPANY_VESTAS);

        $t->subheader($ts . 'ranking by impact');
        $test_name = 'the ranking lists the stock with the highest market capitalisation first';
        $rank = new ui_rank();
        $rank_html = $rank->ranking_list($msg, $wrd_company_rel);
        $t->assert_text_order($test_name, $rank_html, triple_names::COMPANY_ABB, triple_names::COMPANY_VESTAS);
        // negative: a word without related phrases has nothing to rank
        $test_name = 'a word without related phrases ranks nothing';
        $t->assert($test_name, $rank->ranking_list($msg, $wrd_zh), '');
        $test_name = 'the ranking names the impact as its criterion';
        $t->assert($test_name, $rank->ranking_parameters(), $mtr->txt(msg_id::RANKING_BY_IMPACT));

        $t->subheader($ts . 'related values sorted by impact');
        $val_html = $list->values_by_word($wrd_zh, $msg, $dto);
        $test_name = 'the value of the phrase with the highest impact is shown first';
        $t->assert_text_order($test_name, $val_html, triple_names::COMPANY_ZURICH, triple_names::CITY_ZH_NAME);
        $test_name = 'a word without related values shows an empty value list';
        $t->assert($test_name, $list->values_by_word($wrd, $msg, $dto), '');

        // a word loaded with its related values carries them through the api to the
        // default word page, so the value list is shown without a separate cache
        $test_name = 'the related values of a word are shown from the word api';
        $wrd_zh_be = $t_wrd->word_zh();
        $wrd_zh_be->values_related = $t_val->value_list_zh_impact();
        $wrd_zh_rel = new word($wrd_zh_be->api_json(
            [api_types::INCL_RELATED, api_types::INCL_PHRASES, api_types::TEST_MODE]));
        $t->assert_text_order($test_name, $list->values_by_word($wrd_zh_rel, $msg),
            triple_names::COMPANY_ZURICH, triple_names::CITY_ZH_NAME);

        // the similar words of a word are the other words linked to the same parent via the 'is a' verb
        // e.g. "Swiss franc" is a "currency" and the other currencies are "Euro" and "US Dollar" (USD)
        $test_name = 'word->similar for ' . triple_names::SWISS_FRANC;
        $similar = $t_trp->swiss_franc_ui()->similar($msg, $t_phr->list_currency_ui());
        $names = $similar->names();
        sort($names);
        $result = implode(',', $names);
        $target = word_names::EURO . ',' . triple_names::US_DOLLAR_NAME;
        $t->assert($test_name, $result, $target);

        // the entered data is checked before the confirm view is shown: a word with a name can be
        // confirmed, but an empty name reports an orange warning that the user must fix first
        $test_name = 'word->input_valid for a word with a name';
        $t->assert_true($test_name, $wrd->input_valid($msg));

        $test_name = 'word->input_valid for a word with an empty name';
        $wrd_empty = new word($t_wrd->word()->api_json());
        $wrd_empty->set_name('');
        $msg = new user_message();
        $t->assert_false($test_name, $wrd_empty->input_valid($msg));

        $test_name = 'word->input_valid reports the empty name';
        $t->assert_true($test_name, $msg->has_msg_id(msg_id::NAME_EMPTY));

        $test_name = 'word->input_valid allows an empty name when the word is deleted';
        $t->assert_true($test_name, $wrd_empty->input_valid($msg, url_var::CRUD_DELETE));

        $test_name = 'a used word cannot be deleted';
        $wrd_empty->load_by_id_with_related($wrd_empty->id(), $msg);
        $t->assert_false($test_name, $wrd_empty->input_valid($msg, url_var::CRUD_DELETE));

        $test_name = 'word->input_valid allows an empty name when the word is excluded';
        $wrd_excluded = new word($t_wrd->word()->api_json());
        $wrd_excluded->set_name('');
        $wrd_excluded->excluded = true;
        $t->assert_true($test_name, $wrd_excluded->input_valid($msg));

        // the phrase type may only be changed by a user that is allowed to set the type: a permitted
        // user can confirm the change, a not permitted user (e.g. ip only) gets an orange warning
        $t_usr = new test_users($t);
        $type_changed = [
            url_var::PHRASE_TYPE => '2',
            url_var::PRE . url_var::PHRASE_TYPE => '1'
        ];

        $test_name = 'word->input_valid allows a phrase type change for a permitted user';
        $usr_ok = new user_message(new user_ui($t_usr->user_sys_test()->api_json()));
        $t->assert_true($test_name, $wrd->input_valid($usr_ok, '', $type_changed));

        $test_name = 'word->input_valid blocks a phrase type change for a not permitted user';
        $usr_no = new user_message(new user_ui($t_usr->user_ip()->api_json()));
        $t->assert_false($test_name, $wrd->input_valid($usr_no, '', $type_changed));

        $test_name = 'word->input_valid reports the missing phrase type permission';
        $t->assert_true($test_name, $usr_no->has_msg_id(msg_id::TYPE_CHANGE_NOT_ALLOWED));

        $test_name = 'word->input_valid allows an unchanged phrase type for a not permitted user';
        $type_same = [
            url_var::PHRASE_TYPE => '1',
            url_var::PRE . url_var::PHRASE_TYPE => '1'
        ];
        $usr_no_2 = new user_message(new user_ui($t_usr->user_ip()->api_json()));
        $t->assert_true($test_name, $wrd->input_valid($usr_no_2, '', $type_same));


        $t->subheader($ts . 'confirm change preview');

        // the confirm change preview shows the changes of the admin-only fields (the cached
        // impact and usage numbers, see fields::LOG_ADMIN_ONLY) only to users with admin,
        // developer or system rights, like the change log (change_log_list::filter_admin_fields)
        global $ui_sys;
        $preview = new ui_preview();
        $wrd_chg = new word($t_wrd->word()->api_json());
        $chg_url = [
            url_var::DESCRIPTION => word_names::TEST_CHANGE_COM,
            url_var::PRE . url_var::DESCRIPTION => '',
            url_var::IMPACT => '5',
            url_var::PRE . url_var::IMPACT => ''
        ];
        $impact_lbl = $mtr->text_db_field(fields::FLD_IMPACT);
        // remember the session user so the changed global can be restored after the checks
        $usr_keep = $ui_sys->usr ?? null;

        $test_name = 'an admin sees the impact change in the confirm preview';
        $ui_sys->usr = new user_ui($t->usr_admin->api_json());
        $t->assert_text_contains($test_name, $preview->popup_changes($msg, $chg_url, $wrd_chg), $impact_lbl);

        $test_name = 'a developer sees the impact change in the confirm preview';
        $ui_sys->usr = new user_ui($t->usr_dev->api_json());
        $t->assert_text_contains($test_name, $preview->popup_changes($msg, $chg_url, $wrd_chg), $impact_lbl);

        $test_name = 'a normal user does not see the impact change in the confirm preview';
        $ui_sys->usr = new user_ui($t->usr_normal->api_json());
        $chg_html = $preview->popup_changes($msg, $chg_url, $wrd_chg);
        $t->assert_text_not_contains($test_name, $chg_html, $impact_lbl);

        $test_name = '... but still sees the description change';
        $t->assert_text_contains($test_name, $chg_html, word_names::TEST_CHANGE_COM);

        $test_name = '... and the impact value is still carried forward as a hidden input';
        $t->assert_text_contains($test_name, $chg_html, 'name="' . url_var::IMPACT . '"');

        // restore the session user for the following tests
        if ($usr_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_keep;
        }

        // below the changes the impact of the pending change is shown in the impact unit
        // ('happy time points' unless another unit is set); the impact number cannot be
        // calculated yet, so 'unknown' is shown with an update link to retry the calculation
        $test_name = 'the impact line shows the unit and the unknown impact with an update link';
        $impact_html = $preview->popup_impact($chg_url);
        $t->assert_text_contains($test_name, $impact_html,
            $mtr->txt(msg_id::POPUP_IMPACT) . ' ' . $mtr->txt(msg_id::POPUP_IMPACT_UNIT_FALLBACK));
        $t->assert_text_contains($test_name, $impact_html, $mtr->txt(msg_id::POPUP_IMPACT_UNKNOWN));
        $t->assert_text_contains($test_name, $impact_html, '>' . $mtr->txt(msg_id::POPUP_IMPACT_UPDATE) . '</a>');

        $test_name = 'without a change no impact line is shown';
        $t->assert($test_name, $preview->popup_impact([]), '');


        // the simple add form writes the word without the confirm view and shows it after the write
        $t->subheader($ts . 'simple add');
        $test_name = 'the simple add form has the name field';
        $simple_form = new system_form();
        $simple_html = $simple_form->form_word_add_simple();
        $t->assert_text_contains($test_name, $simple_html, 'name="' . url_var::NAME . '"');
        $test_name = '... writes via the word add mask';
        $add_mask = $html->form_hidden(url_var::MASK, (string)views::WORD_ADD_DETAIL_ID);
        $t->assert_text_contains($test_name, $simple_html, $add_mask);
        $test_name = '... without the confirm view';
        $confirmed = $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRMED);
        $t->assert_text_contains($test_name, $simple_html, $confirmed);
        $test_name = '... shows the new word with its default view';
        $back_mask = $html->form_hidden(url_var::BACK . url_var::MASK, (string)views::WORD_ID);
        $t->assert_text_contains($test_name, $simple_html, $back_mask);
        $test_name = '... and the add button is a save submit';
        $t->assert_text_contains($test_name, $simple_html, 'name="' . url_var::POST_SUBMIT . '"');
        // negative: a new word has no id yet, so the simple add form never posts one
        $test_name = 'the simple add form does not post an id';
        $t->assert_text_not_contains($test_name, $simple_form->form_word_add_simple(), 'name="' . url_var::ID . '"');

        // the add word button of a search fills the add view with the suggestions of wikipedia and conceptnet
        $t->subheader($ts . 'add word suggestions');
        $is_a_id = $cfg->vrb->id(verbs::IS);
        $city_row = [url_var::ACTION => url_var::CRUD_CREATE, url_var::VERB => $is_a_id, url_var::PHRASE_TO => word_names::CITY];
        $test_name = 'a triple row is read back from its url';
        $trp_rows = [1 => $city_row];
        $trp_url = url_var::ref_row_url_array($trp_rows, [], url_var::TRIPLE_ROW);
        $t->assert($test_name, url_var::triple_rows($trp_url), $trp_rows);
        $test_name = '... but never as a reference row';
        $t->assert($test_name, url_var::ref_rows($trp_url), []);
        // negative: a triple cannot exist without its to phrase
        $test_name = 'an add row without to phrase is no triple row';
        $no_to = [1 => [url_var::ACTION => url_var::CRUD_CREATE, url_var::VERB => $is_a_id]];
        $t->assert($test_name, url_var::triple_rows(url_var::ref_row_url_array($no_to, [], url_var::TRIPLE_ROW)), []);
        $test_name = 'the written triple row is removed, but a reference row with the same number is kept';
        $ref_row_url = url_var::ref_row_url_array([1 => [url_var::ACTION => url_var::CRUD_CREATE]]);
        $both_url = array_merge($trp_url, $ref_row_url);
        $t->assert($test_name, url_var::without_ref_row($both_url, 1, url_var::TRIPLE_ROW), $ref_row_url);
        $t_ref = new test_refs($t);
        $add_url = [url_var::MASK => views::WORD_ADD_DETAIL_ID, url_var::NAME => word_names::CITY,
            url_var::STEP => url_var::STEP_CONFIRM];
        $sug_wrd = new word();
        $sug_wrd->set_description(word_names::MATH_COM);
        $sug_wrd->ref_lst = $t_ref->ref_list_math_wikipedia_ui();
        $sug_wrd->suggested_parents = [word_names::CITY];
        $sug_step = 'get data from wikipedia ' . word_names::CITY;
        $sug_wrd->suggest_steps = [$sug_step];
        $sug_msg = new user_message();
        $sug_url = $sug_wrd->url_with_suggestions($add_url, $sug_msg);
        $test_name = 'the suggestions open the add view and not the confirm page';
        $t->assert_false($test_name, array_key_exists(url_var::STEP, $sug_url));
        $test_name = '... with the description of wikipedia';
        $t->assert($test_name, $sug_url[url_var::DESCRIPTION] ?? '', word_names::MATH_COM);
        $test_name = '... with a reference row of each suggested reference';
        $t->assert($test_name, count(url_var::ref_rows($sug_url)), $sug_wrd->ref_lst->count());
        $test_name = '... and an "is a" triple row of each suggested parent';
        $t->assert($test_name, url_var::triple_rows($sug_url), $trp_rows);
        // the steps are shown only below the loading text while the data is collected
        $test_name = '... without the steps of the collection and without an info that a suggestion is missing';
        $t->assert($test_name, $sug_msg->get_last_info_html(), '');
        // negative: a description that the user has entered already is never replaced
        $test_name = 'the suggestions never replace an entered description';
        $own_url = array_merge($add_url, [url_var::DESCRIPTION => word_names::TEST_ADD_COM]);
        $own_sug_url = $sug_wrd->url_with_suggestions($own_url, new user_message());
        $t->assert($test_name, $own_sug_url[url_var::DESCRIPTION] ?? '', word_names::TEST_ADD_COM);
        // negative: without suggestions the add view gets only the name and the user is told why
        $test_name = 'without suggestions the add view has no reference and no triple row';
        $none_msg = new user_message();
        $none_url = new word()->url_with_suggestions($add_url, $none_msg);
        $t->assert($test_name, url_var::ref_rows($none_url) + url_var::triple_rows($none_url), []);
        $test_name = '... and tells the user that the backend has sent no suggestions';
        $no_answer = $lib->msg_var_text([[msg_id::SUGGEST_NO_ANSWER, [msg_id::VAR_NAME => word_names::CITY]]], $mtr);
        $t->assert($test_name, $none_msg->get_last_info_html(), $html->esc($no_answer));
        // negative: an answer with steps but without results names what has not been found
        $test_name = 'an answer without a description and a group tells what has not been found, but not the steps';
        $found_none = new word();
        $found_none->suggest_steps = [$sug_step];
        $found_msg = new user_message();
        $found_none->url_with_suggestions($add_url, $found_msg);
        $no_wiki = $lib->msg_var_text([[msg_id::SUGGEST_WIKIPEDIA_MISSING, [msg_id::VAR_NAME => word_names::CITY]]], $mtr);
        $no_parent = $lib->msg_var_text([[msg_id::SUGGEST_PARENTS_MISSING, [msg_id::VAR_NAME => word_names::CITY]]], $mtr);
        $found_lines = implode('<' . html_base::BR . '>', [$html->esc($no_wiki), $html->esc($no_parent)]);
        $t->assert($test_name, $found_msg->get_last_info_html(), $found_lines);
        $test_name = '... but the add of the word is still possible';
        $t->assert_true($test_name, $none_msg->is_ok());

        // the add view shows the suggestions as editable rows, so that the user can change or remove them
        $row_form = new system_form();
        $add_wrd = new word();
        $test_name = 'the add view shows the suggested triple as an editable row';
        $trp_html = $row_form->form_triple_rows($add_wrd, views::WORD_ADD_DETAIL, null, $sug_url);
        $trp_posted = $t->posted_vars($trp_html);
        $t->assert($test_name, array_column(url_var::triple_rows($trp_posted), url_var::PHRASE_TO), [word_names::CITY]);
        $test_name = '... with the suggested verb';
        $t->assert($test_name, (int)(url_var::triple_rows($trp_posted)[1][url_var::VERB] ?? 0), $is_a_id);
        $test_name = '... where every html id of the rows is unique, because each field is shown in each row';
        preg_match_all('/ id="([^"]+)"/', $trp_html, $id_matches);
        $t->assert($test_name, count(array_unique($id_matches[1])), count($id_matches[1]));
        $test_name = '... and a cleared to phrase removes the suggested triple';
        $trp_cleared = $trp_posted;
        $trp_cleared[url_var::TRIPLE_ROW . url_var::PHRASE_TO . 1] = '';
        $t->assert($test_name, url_var::triple_rows($trp_cleared), []);
        $test_name = '... and the filled empty row adds an own triple';
        $trp_own = $trp_posted;
        $trp_own[url_var::TRIPLE_ROW . url_var::PHRASE_TO . 2] = word_names::TEST_ADD;
        $own_to = array_column(url_var::triple_rows($trp_own), url_var::PHRASE_TO);
        $t->assert($test_name, $own_to, [word_names::CITY, word_names::TEST_ADD]);
        $test_name = '... and the add button shows the filled empty row again with a new empty row';
        $trp_more = $t->posted_vars($row_form->form_triple_rows($add_wrd, views::WORD_ADD_DETAIL, null, $trp_own));
        $more_to = array_column(url_var::triple_rows($trp_more), url_var::PHRASE_TO);
        $new_to_var = url_var::TRIPLE_ROW . url_var::PHRASE_TO . 3;
        $t->assert($test_name, [$more_to, $trp_more[$new_to_var] ?? null], [[word_names::CITY, word_names::TEST_ADD], '']);
        $test_name = '... where only the empty row has the add button';
        $add_btn = html_base::VALUE . '="' . url_var::REFRESH_ROWS . '"';
        $t->assert($test_name, substr_count($trp_html, $add_btn), 1);
        $test_name = '... and only the suggested triple has an include box, which is checked by default';
        $box_attr = html_base::TYPE . '="' . html_base::INPUT_CHECKBOX . '"';
        $box_checked = ' checked';
        $t->assert($test_name, [substr_count($trp_html, $box_attr), substr_count($trp_html, $box_checked)], [1, 1]);
        // the browser posts no value for a cleared box, so the hidden delete action before it stays
        $test_name = '... and its cleared include box excludes the suggested triple';
        $trp_removed = $t->posted_vars(preg_replace('/' . $box_checked . '/', '', $trp_html, 1));
        $t->assert($test_name, url_var::triple_rows($trp_removed), []);
        $test_name = '... also from the add view that is shown again';
        $trp_again = $t->posted_vars($row_form->form_triple_rows($add_wrd, views::WORD_ADD_DETAIL, null, $trp_removed));
        $t->assert($test_name, url_var::triple_rows($trp_again), []);
        // negative: only the add of a word writes the triple rows (see frontend::action_crud)
        $test_name = 'an object that is not a word gets no triple rows';
        $sug_ref = $sug_wrd->ref_lst->lst()[0];
        $t->assert($test_name, $row_form->form_triple_rows($sug_ref, views::WORD_ADD_DETAIL, null, $sug_url), '');
        $test_name = 'the add view shows each suggested reference as an editable row';
        $ref_html = $row_form->form_ref_rows($add_wrd, views::WORD_ADD_DETAIL, $msg, null, $sug_url, true);
        $ref_posted = $t->posted_vars($ref_html);
        $sug_keys = array_column(url_var::ref_rows($sug_url), url_var::EXTERNAL_KEY);
        $t->assert($test_name, array_column(url_var::ref_rows($ref_posted), url_var::EXTERNAL_KEY), $sug_keys);
        $test_name = '... and a cleared external key removes the suggested reference';
        $ref_cleared = $ref_posted;
        $ref_cleared[url_var::REF_ROW . url_var::EXTERNAL_KEY . 1] = '';
        $t->assert($test_name, count(url_var::ref_rows($ref_cleared)), count($sug_keys) - 1);
        $test_name = '... without the description and the source, which only the hidden rows of the suggestion post';
        $first_fields = [url_var::REF_ROW . url_var::DESCRIPTION . 1, url_var::REF_ROW . url_var::SOURCE . 1];
        $t->assert($test_name, array_intersect_key($ref_posted, array_flip($first_fields)), []);
        $test_name = '... where only the empty row has the add button';
        $t->assert($test_name, substr_count($ref_html, $add_btn), 1);
        $test_name = '... and each suggested reference a checked include box';
        $ref_boxes = [substr_count($ref_html, $box_attr), substr_count($ref_html, $box_checked)];
        $t->assert($test_name, $ref_boxes, [count($sug_keys), count($sug_keys)]);
        $test_name = '... whose cleared box excludes the suggested reference with its hidden description';
        $ref_first_cleared = $t->posted_vars(preg_replace('/' . $box_checked . '/', '', $ref_html, 1));
        $ref_removed = array_merge($sug_url, $ref_first_cleared);
        $t->assert($test_name, count(url_var::ref_rows($ref_removed)), count($sug_keys) - 1);
        $test_name = '... also from the add view that is shown again';
        $ref_again_html = $row_form->form_ref_rows($add_wrd, views::WORD_ADD_DETAIL, $msg, null, $ref_removed, true);
        $t->assert($test_name, count(url_var::ref_rows($t->posted_vars($ref_again_html))), count($sug_keys) - 1);
        // negative: the delete of a stored reference has its id and is still a change of the edit view
        $test_name = 'the delete of a stored reference is still a reference row';
        $stored_del = url_var::ref_row_url_array([1 => [url_var::ACTION => url_var::CRUD_DELETE, url_var::REF => 1]]);
        $t->assert($test_name, count(url_var::ref_rows($stored_del)), 1);
        $msg->reset();

        $t->subheader($ts . 'url mapper');

        // an id-identified url carries only the changed fields (e.g. the my tab undo link), so
        // the mapper must keep the already known name - a partial url must never overwrite
        // fields it does not carry - and only clear it for a url without an id
        $test_name = 'a partial url with an id keeps the object name';
        $wrd_map = new word($t_wrd->word()->api_json());
        $map_msg = new user_message();
        $wrd_map->url_mapper([
            url_var::ID => (string)$wrd_map->id(),
            url_var::DESCRIPTION => 'partial url description'
        ], $map_msg);
        $t->assert($test_name, $wrd_map->name(), word_names::MATH);

        $test_name = '... and takes the description of the partial url';
        $t->assert($test_name, $wrd_map->get_description() ?? '', 'partial url description');

        $test_name = 'a list in the url e.g. k[]=x keeps the object name';
        $wrd_map->url_mapper([
            url_var::ID => word_names::MATH_ID,
            url_var::NAME => [word_names::TEST_ADD],
            url_var::DESCRIPTION => [word_names::TEST_ADD],
            url_var::PLURAL => [word_names::TEST_ADD_PLURAL]
        ], $map_msg);
        $t->assert($test_name, $wrd_map->name(), word_names::MATH);
        $test_name = '... and the description';
        $t->assert($test_name, $wrd_map->get_description() ?? '', 'partial url description');
        $test_name = '... and is no plural';
        $t->assert_true($test_name, $wrd_map->plural === null);

        $test_name = 'a url without an id and without a name clears the name';
        $wrd_map->url_mapper([url_var::DESCRIPTION => 'partial url description'], $map_msg);
        $t->assert($test_name, $wrd_map->name(), '');


        $t->subheader($ts . 'api mapper');

        // the plural is the own field of the word mapper, so the api json of the filled word sets it
        $test_name = 'the api mapper sets the plural of the word';
        $wrd_map = new word();
        $wrd_map->api_mapper(json_decode($t_wrd->word_filled()->api_json([api_types::TEST_MODE]), true), $msg);
        $t->assert($test_name, $wrd_map->plural, word_names::MATH_PLURAL);
        $msg->reset();

        // the id is mandatory, so an api json without the id is reported
        $test_name = 'the api mapper reports a word without the id';
        $wrd_map = new word();
        $t->assert_false($test_name, $wrd_map->api_mapper([json_fields::NAME => word_names::MATH], $msg));
        $msg->reset();


        $t->subheader($ts . 'view tab box');

        // the 'my' tab shows the fields the session user has overwritten in user_words as a
        // your / field / instead table (the user value, the translated field name and the
        // standard value) and is only shown if the user is logged in and the api has
        // delivered overwrites for the requesting user
        $wrd_json = json_decode($t_wrd->word()->api_json(), true);
        $wrd_json[json_fields::USER_OVERWRITES] = [
            [
                json_fields::FIELD => word_fields::FLD_PLURAL,
                json_fields::USR_VALUE => word_names::TEST_ADD_PLURAL,
                json_fields::STD_VALUE => word_names::MATH_PLURAL,
            ],
            [
                json_fields::FIELD => fields::FLD_IMPACT,
                json_fields::USR_VALUE => '5',
                json_fields::STD_VALUE => '3',
            ],
            // a null and a zero view id both resolve to 'not set', so this row must be skipped
            [
                json_fields::FIELD => fields::FLD_VIEW,
                json_fields::USR_VALUE => '0',
                json_fields::STD_VALUE => '',
            ],
        ];
        $wrd_json[json_fields::OTHER_OVERWRITES] = [
            [
                json_fields::FIELD => word_fields::FLD_PLURAL,
                json_fields::USER_NAME => users::SYSTEM_TEST_PARTNER_NAME,
                json_fields::USR_VALUE => word_names::TEST_ADD_PLURAL . '2',
                json_fields::STD_VALUE => word_names::MATH_PLURAL,
            ],
        ];
        $wrd_tab = new word(json_encode($wrd_json));
        $my_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_MY)) . '"';
        $usr_tab_keep = $ui_sys->usr ?? null;

        // the user comes from the factory and not from $t->usr_normal, because the my tab is only
        // shown to a user with an id and $t->usr_normal is the id-less user_filled dummy as long as
        // the users have not been loaded from the database (see docs/llm/testing.md)
        $test_name = 'the user with overwrites sees the my tab';
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        // the current page url with another entry that the undo link must keep and a stale
        // value of the field to undo that the undo link must replace by the standard value
        $tab_url = [
            url_var::DESCRIPTION => 'undo context',
            url_var::PLURAL => 'stale plural',
        ];
        $tab_html = $list->view_tab_box($wrd_tab, $msg, true, $tab_url);
        $t->assert_text_contains($test_name, $tab_html, $my_tab_ref);

        $test_name = '... with the your and instead columns';
        $t->assert_text_contains($test_name, $tab_html, $mtr->txt(msg_id::MY_TBL_YOUR));
        $t->assert_text_contains($test_name, $tab_html, $mtr->txt(msg_id::MY_TBL_INSTEAD));

        $test_name = '... the user value and the standard value of the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, word_names::TEST_ADD_PLURAL);
        $t->assert_text_contains($test_name, $tab_html, word_names::MATH_PLURAL);

        // the undo icon links to the confirm page of the word edit view that sets the plural
        // back to the standard value, with the user value as the '8'-prefixed opening value;
        // the values are url-encoded in the link (http_build_query), so e.g. a space is a '+'
        $test_name = '... and an undo link to the confirm page for the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, icons::UNDO);
        $t->assert_text_contains($test_name, $tab_html, url_var::PLURAL . '=' . urlencode(word_names::MATH_PLURAL));
        $t->assert_text_contains($test_name, $tab_html, url_var::PRE . url_var::PLURAL . '=' . urlencode(word_names::TEST_ADD_PLURAL));
        $t->assert_text_contains($test_name, $tab_html, url_var::STEP . '=' . url_var::STEP_CONFIRM);

        $test_name = '... the undo link keeps the other entries of the current url';
        $t->assert_text_contains($test_name, $tab_html, url_var::DESCRIPTION . '=' . urlencode('undo context'));

        $test_name = '... but never the current url entry of the field to undo';
        $t->assert_text_not_contains($test_name, $tab_html, urlencode('stale plural'));

        $test_name = '... but without the admin-only impact overwrite for a normal user';
        $t->assert_text_not_contains($test_name, $tab_html, $mtr->text_db_field(fields::FLD_IMPACT));

        $test_name = '... and without the row where both values resolve to the same text';
        $t->assert_text_not_contains($test_name, $tab_html, $mtr->text_db_field(fields::FLD_VIEW));

        // the 'others' tab lists the shared overwrites of the other users with the
        // overwriting user name and the value of that user
        $test_name = 'the others tab shows the overwrite of the other user';
        $others_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_OTHERS)) . '"';
        $t->assert_text_contains($test_name, $tab_html, $others_tab_ref);
        $t->assert_text_contains($test_name, $tab_html, users::SYSTEM_TEST_PARTNER_NAME);
        $t->assert_text_contains($test_name, $tab_html, word_names::TEST_ADD_PLURAL . '2');

        // the apply icon links to the confirm page that sets the plural to the other user's value
        $test_name = '... and an apply link to the confirm page for the other user value';
        $t->assert_text_contains($test_name, $tab_html, icons::APPLY);
        $t->assert_text_contains($test_name, $tab_html,
            url_var::PLURAL . '=' . urlencode(word_names::TEST_ADD_PLURAL . '2'));

        $test_name = 'an admin also sees the admin-only impact overwrite';
        $ui_sys->usr = new user_ui($t->usr_admin->api_json());
        $t->assert_text_contains($test_name, $list->view_tab_box($wrd_tab, $msg, true), $mtr->text_db_field(fields::FLD_IMPACT));

        $test_name = 'without overwrites no my and no others tab is shown';
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $wrd_plain = new word($t_wrd->word()->api_json());
        $plain_html = $list->view_tab_box($wrd_plain, $msg, true);
        $t->assert_text_not_contains($test_name, $plain_html, $my_tab_ref);
        $t->assert_text_not_contains($test_name, $plain_html, $others_tab_ref);

        $test_name = 'without a logged in user no my and no others tab is shown';
        unset($ui_sys->usr);
        $anon_html = $list->view_tab_box($wrd_tab, $msg, true);
        $t->assert_text_not_contains($test_name, $anon_html, $my_tab_ref);
        $t->assert_text_not_contains($test_name, $anon_html, $others_tab_ref);

        // restore the session user for the following tests
        if ($usr_tab_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_tab_keep;
        }

    }

}