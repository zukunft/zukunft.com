<?php

/*

  test_units.php - UNIT TESTing for zukunft.com
  --------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SERVICE . 'config.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::MODEL_ELEMENT . 'element.php';
include_once paths::MODEL_ELEMENT . 'element_db.php';
include_once paths::MODEL_FORMULA . 'formula_db.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id_user.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_db.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VERB . 'verb_db.php';
include_once paths::MODEL_VIEW . 'view_db.php';
include_once paths::MODEL_WORD . 'triple_db.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'word_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'triple_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_list;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id_user;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_db;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_db;
use Zukunft\ZukunftCom\main\php\web\component\component_link as component_link_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object as db_object_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_components;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_groups;
use Zukunft\ZukunftCom\test\php\create\test_mappers;
use Zukunft\ZukunftCom\test\php\create\test_refs;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;

class sandbox_tests
{
    function run(test_cleanup $t): void
    {

        global $sys;

        // init
        $t_wrd = new test_words($t);
        $t_vrb = new test_verbs($t);
        $t_trp = new test_triples($t);
        $t_msk = new test_views($t);
        $t_cmp = new test_components($t);
        $t_val = new test_values($t);
        $t_frm = new test_formulas($t);
        $t_grp = new test_groups($t);
        $t_ref = new test_refs($t);
        $lib = new library();

        // start the test section (ts)
        $ts = 'unit sandbox ';
        $t->header($ts);

        $t->subheader($ts . 'name list');
        $test_name = 'names match cached names';
        $wrd_lst = $t_wrd->word_list();
        // call the names function with a high limit to force the usage of the slow loop
        $name_list = implode('.', $wrd_lst->names(false, 100));
        $name_list_cache = implode('.', array_keys($wrd_lst->name_pos_lst()));
        $t->assert($test_name, $name_list_cache, $name_list);
        $test_name = 'names match not cached names including excluded';
        $name_list_ex = implode('.', array_keys($wrd_lst->name_pos_lst_all()));
        $wrd_ex = $t_wrd->word_education();
        $wrd_ex->exclude();
        $wrd_lst->add_by_key($wrd_ex);
        $name_list_ex_cache = implode('.', array_keys($wrd_lst->name_pos_lst_all()));
        // TODO Prio 2 activate and add the handling of excluded named objects
        //$t->assert_not($test_name, $name_list_ex_cache, $name_list);
        $test_name = 'cached names match cached names including excluded';
        //$t->assert($test_name, $name_list_ex_cache, $name_list_ex);


        $t->subheader($ts . 'link');
        $test_name = 'name with key separator can be used';
        $wrd = $t_wrd->word();
        $to = $t_wrd->word();
        $vrb = $t_vrb->verb();
        $wrd->set_name($wrd->name() . sandbox_link::KEY_SEP . $vrb->name());
        $trp = new triple($t->usr1);
        $trp->set_from($wrd->phrase());
        $trp->set_verb($vrb);
        $trp->set_to($to->phrase());
        $key_vrb = $trp->get_key();
        $wrd->set_name($t_wrd->word()->name());
        $to->set_name($vrb->name() . sandbox_link::KEY_SEP . $to->name());
        $key_to = $trp->get_key();
        $t->assert_not($test_name, $key_vrb, $key_to);
        // TODO Prio 2 activate this test based on changing the verb
        //      which implies that the changing of the verb name is updating the cache
        //      so a requirement is that the cache update trigger is implemented
        /*
        $wrd = $t_wrd->word();
        $to = $t_wrd->word();
        $vrb = $t_vrb->verb();
        $vrb->set_name($vrb->name() . sandbox_link::KEY_SEP . $wrd->name());
        $trp = new triple($t->usr1);
        $trp->set_from($wrd->phrase());
        $trp->set_verb($vrb);
        $trp->set_to($to->phrase());
        $key_vrb = $trp->key();
        $vrb->set_name($t_vrb->verb()->name());
        $to->set_name($to->name() . sandbox_link::KEY_SEP . $to->name());
        $key_to = $trp->key();
        $t->assert_not($test_name, $key_vrb, $key_to);
        */


        $t->subheader($ts . 'link list');
        $lst = new component_link_list($t->usr1);
        $test_name = 'add link is fine';
        $result = $lst->add_link($t_cmp->component_link());
        $t->assert_true($test_name, $result);
        $test_name = 'adding link twice is rejected';
        $result = $lst->add_link($t_cmp->component_link());
        $t->assert_false($test_name, $result);
        $lst = new component_link_list($t->usr1);
        $test_name = 'add component is fine';
        $result = $lst->add(1, $t_msk->view(), $t_cmp->component(), 1);
        $t->assert_true($test_name, $result);
        $test_name = 'add component at the same position is rejected';
        $result = $lst->add(1, $t_msk->view(), $t_cmp->component(), 1);
        $t->assert_false($test_name, $result);
        $test_name = 'add component at a different position is fine';
        $result = $lst->add(2, $t_msk->view(), $t_cmp->component(), 2);
        $t->assert_true($test_name, $result);
        $test_name = 'add same component at different position without db id is fine';
        $result = $lst->add(0, $t_msk->view(), $t_cmp->component(), 3);
        $t->assert_true($test_name, $result);
        $test_name = 'add same component at different position with same db id is rejected';
        $result = $lst->add(1, $t_msk->view(), $t_cmp->component(), 3);
        $t->assert_false($test_name, $result);

        // an import links the components before their ids are known, so two of them are told
        // apart by the name and only a real repetition is rejected
        $test_name = 'add a component without a db id';
        $lst = new component_link_list($t->usr1);
        $result = $lst->add(0, $t_msk->view(), $t_cmp->by_name(components::TEST_VALUES_NAME), 1);
        $t->assert_true($test_name, $result);
        $test_name = 'add another component without a db id at the same position';
        $result = $lst->add(0, $t_msk->view(), $t_cmp->by_name(components::TEST_RESULTS_NAME), 1);
        $t->assert_true($test_name, $result);
        $test_name = 'add the same component without a db id again is rejected';
        $result = $lst->add(0, $t_msk->view(), $t_cmp->by_name(components::TEST_VALUES_NAME), 1);
        $t->assert_false($test_name, $result);

        // the sandbox base classes are only reached through a concrete child, so each block maps
        // the api json of a factory object and checks the field that the base class maps
        $t->subheader($ts . 'api mapper');
        $msg = new user_message($t->usr1);
        $msg_ui = new user_message_ui();

        // backend sandbox: the share type is mapped and a leftover of an earlier mapping is reset
        $test_name = 'the sandbox part of the mapper sets the share type';
        $wrd = $t_wrd->word_filled();
        $wrd_json = $wrd->api_json_array([api_types::TEST_MODE], $msg);
        $wrd_map = new word($t->usr1);
        $wrd_map->api_mapper($wrd_json, $msg);
        $t->assert($test_name, $wrd_map->share_id(), $wrd->share_id());
        $msg->reset();
        $test_name = '... and resets a share type left over from an earlier mapping';
        $wrd_map->api_mapper($t_wrd->word()->api_json_array([], $msg), $msg);
        $t->assert_null($test_name, $wrd_map->share_id());
        $msg->reset();

        // backend sandbox_named: the name is mapped, and an empty description is taken, because a user
        // sends it to clear the description; a json without description means "not changed"
        $test_name = 'the named part of the mapper sets the name';
        $wrd_map->api_mapper($wrd_json, $msg);
        $t->assert($test_name, $wrd_map->name(), word_names::MATH);
        $msg->reset();
        $test_name = '... and an empty description, which clears the description';
        $wrd_map->api_mapper([json_fields::ID => word_names::MATH_ID, json_fields::DESCRIPTION => ''], $msg);
        $t->assert($test_name, $wrd_map->get_description() ?? 'null', '');
        $msg->reset();
        // negative: without the description field the description is not set
        $test_name = '... but a json without description sets no description';
        $wrd_map->api_mapper([json_fields::ID => word_names::MATH_ID, json_fields::NAME => word_names::MATH], $msg);
        $t->assert_null($test_name, $wrd_map->get_description());
        $msg->reset();
        // the frontend word sends the empty description of a cleared form field, but no unknown description
        $test_name = 'the frontend word sends an empty description to clear it';
        $wrd_clr_ui = new word_ui();
        $wrd_clr_ui->set_description('');
        $t->assert($test_name, $wrd_clr_ui->api_array([], $msg_ui)[json_fields::DESCRIPTION] ?? 'missing', '');
        $test_name = '... but no description if it is not known';
        $wrd_clr_ui->set_description(null);
        $t->assert_false($test_name, array_key_exists(json_fields::DESCRIPTION, $wrd_clr_ui->api_array([], $msg_ui)));
        // the same for the other objects whose edit view has a description field; the triple with a verb,
        // because the api array of a triple without verb reports a data error
        $t_map = new test_mappers($t);
        $dsc_lst = [
            $t_map->class_to_ui_object(source::class),
            $t_map->class_to_ui_object(formula::class),
            $t_map->class_to_ui_object(component::class),
            $t_map->class_to_ui_object(view::class),
            $t_map->class_to_ui_object(ref::class),
            test_triples::triple_add_ui(),
        ];
        foreach ($dsc_lst as $dsc_ui) {
            $test_name = 'the frontend ' . $lib->class_to_name($dsc_ui::class) . ' sends an empty description to clear it';
            $dsc_ui->description = '';
            $t->assert($test_name, $dsc_ui->api_array([], $msg_ui)[json_fields::DESCRIPTION] ?? 'null', '');
            // negative: an unknown description is never sent as an empty one, so it never clears the description
            $test_name = '... but no unknown description';
            $dsc_ui->description = null;
            $t->assert_null($test_name, $dsc_ui->api_array([], $msg_ui)[json_fields::DESCRIPTION] ?? null);
        }
        // the triple (see the sandbox_link_named mapper below) and the ref have an own backend mapper and
        // delta, which treat the description like the word
        $test_name = 'the ref mapper takes an empty description, which clears the description';
        $ref_map = new ref($t->usr1);
        $ref_map->api_mapper([json_fields::ID => refs::PI_ID, json_fields::DESCRIPTION => ''], $msg);
        $t->assert($test_name, $ref_map->get_description() ?? 'null', '');
        $msg->reset();
        foreach ([new triple($t->usr1), new ref($t->usr1)] as $dsc_std) {
            $class_name = $lib->class_to_name($dsc_std::class);
            $dsc_usr = clone $dsc_std;
            $dsc_usr->set_description('');
            // negative: an empty form field is no user change of an object without description
            $test_name = 'an empty description is no user change of a ' . $class_name . ' without description';
            $t->assert_null($test_name, $dsc_usr->delta($dsc_std, $dsc_usr->clone_reset(true))->get_description());
            $test_name = '... but clears the standard description of a ' . $class_name . ' for the user';
            $dsc_std->set_description(word_names::TEST_ADD_COM);
            $dsc_chg = $dsc_usr->delta($dsc_std, $dsc_usr->clone_reset(true));
            $t->assert($test_name, $dsc_chg->get_description() ?? 'null', '');
        }

        // backend sandbox_typed: the type is mapped and a json without type leaves it empty
        $test_name = 'the typed part of the mapper sets the type';
        $wrd_map->api_mapper($wrd_json, $msg);
        $t->assert($test_name, $wrd_map->type_id($msg), $wrd->type_id($msg));
        $msg->reset();
        $test_name = '... and a json without type leaves the type empty';
        $wrd_map->api_mapper([json_fields::ID => word_names::MATH_ID, json_fields::NAME => word_names::MATH], $msg);
        $t->assert_null($test_name, $wrd_map->type_id($msg));
        $msg->reset();

        // backend sandbox_code_id: the code id is only set for a requesting user with the privilege
        $test_name = 'the code id part of the mapper sets the code id';
        $wrd_map->api_mapper($wrd_json, new user_message($t->usr_dev));
        $t->assert($test_name, $wrd_map->get_code_id(), word_names::MATH);
        $test_name = '... but not for a message without a requesting user';
        $msg_no_usr = new user_message();
        $wrd_map->api_mapper($wrd_json, $msg_no_usr);
        $t->assert_null($test_name, $wrd_map->get_code_id());

        // backend sandbox_link: the predicate is mapped and a json without it leaves it empty
        $test_name = 'the link part of the mapper sets the predicate';
        $lnk = $t_cmp->component_link_filled_included();
        $lnk_new = new component_link($t->usr1);
        $lnk_new->api_mapper($lnk->api_json_array([api_types::LINK_DETAILS], $msg), $msg);
        $t->assert($test_name, $lnk_new->predicate_id(), $lnk->predicate_id());
        $msg->reset();
        $test_name = '... and a json without predicate leaves the predicate empty';
        $lnk_new->api_mapper([json_fields::ID => $lnk->id()], $msg);
        $t->assert_null($test_name, $lnk_new->predicate_id());
        $msg->reset();

        // backend sandbox_link_named: the name of the link is mapped, and an empty description is taken like
        // for a word, because a user sends it to clear the description
        $test_name = 'the named link part of the mapper sets the name';
        $trp = $t_trp->triple();
        $trp_map = new triple($t->usr1);
        $trp_map->api_mapper($trp->api_json_array([], $msg), $msg);
        $t->assert($test_name, $trp_map->name(), triple_names::MATH_CONST);
        $msg->reset();
        $test_name = '... and an empty description of the link, which clears the description';
        $trp_map->api_mapper([json_fields::ID => triple_names::MATH_CONST_ID, json_fields::DESCRIPTION => ''], $msg);
        $t->assert($test_name, $trp_map->get_description() ?? 'null', '');
        $msg->reset();
        // negative: without the description field the description of the link is not set
        $test_name = '... but a json without description sets no description of the link';
        $trp_none = new triple($t->usr1);
        $trp_none->api_mapper([json_fields::ID => triple_names::MATH_CONST_ID], $msg);
        $t->assert_null($test_name, $trp_none->get_description());
        $msg->reset();

        // backend sandbox_multi: the share type of a value is mapped and a leftover is reset
        $test_name = 'the multi part of the mapper sets the share type of a value';
        $val = $t_val->value_shared($t_val->value_pi_math());
        $val_api = new value($t->usr1);
        $val_api->api_mapper($val->api_json_array([api_types::INCL_PHRASES], $msg), $msg);
        $t->assert($test_name, $val_api->share_id(), $val->share_id());
        $msg->reset();
        $test_name = '... and resets a share type of a value left over from an earlier mapping';
        $val_api->api_mapper($t_val->value_pi_math()->api_json_array([api_types::INCL_PHRASES], $msg), $msg);
        $t->assert_null($test_name, $val_api->share_id());
        $msg->reset();

        // frontend db_object: the id is mandatory
        $test_name = 'the frontend db object part of the mapper sets the id';
        $wrd_ui = new word_ui();
        $wrd_ui->api_mapper($wrd_json, $msg_ui);
        $t->assert($test_name, $wrd_ui->id(), word_names::MATH_ID);
        $msg_ui->reset();
        $test_name = '... and a json without the id is refused';
        $wrd_no_id_json = $wrd_json;
        unset($wrd_no_id_json[json_fields::ID]);
        $t->assert_false($test_name, $wrd_ui->api_mapper($wrd_no_id_json, $msg_ui));
        $msg_ui->reset();

        // frontend sandbox: the excluded flag is mapped and a json without it includes the object
        $test_name = 'the frontend sandbox part of the mapper sets the excluded flag';
        $wrd_ui->api_mapper($wrd_json, $msg_ui);
        $t->assert_true($test_name, $wrd_ui->is_excluded());
        $msg_ui->reset();
        $test_name = '... and a json without the flag includes the object again';
        $wrd_ui->api_mapper($t_wrd->word()->api_json_array([], $msg), $msg_ui);
        $t->assert_false($test_name, $wrd_ui->is_excluded());
        $msg_ui->reset();

        // frontend sandbox_named: the name is mandatory
        $test_name = 'the frontend named part of the mapper sets the name';
        $wrd_ui->api_mapper($wrd_json, $msg_ui);
        $t->assert($test_name, $wrd_ui->name(), word_names::MATH);
        $msg_ui->reset();
        $test_name = '... and a json without the name is refused';
        $t->assert_false($test_name, $wrd_ui->api_mapper([json_fields::ID => word_names::MATH_ID], $msg_ui));
        $msg_ui->reset();

        // frontend sandbox_typed: the type is mapped and a json without type leaves it empty
        $test_name = 'the frontend typed part of the mapper sets the type';
        $wrd_ui->api_mapper($wrd_json, $msg_ui);
        $t->assert($test_name, $wrd_ui->type_id($msg_ui), $wrd->type_id($msg));
        $msg_ui->reset();
        $test_name = '... and a json without type leaves the frontend type empty';
        $wrd_ui->api_mapper([json_fields::ID => word_names::MATH_ID, json_fields::NAME => word_names::MATH], $msg_ui);
        $t->assert_null($test_name, $wrd_ui->type_id($msg_ui));
        $msg_ui->reset();

        // frontend sandbox_code_id: the code id is mapped and a json without it leaves it empty
        $test_name = 'the frontend code id part of the mapper sets the code id';
        $wrd_ui->api_mapper($wrd_json, $msg_ui);
        $t->assert($test_name, $wrd_ui->code_id, word_names::MATH);
        $msg_ui->reset();
        $test_name = '... and a json without code id leaves the frontend code id empty';
        $wrd_ui->api_mapper([json_fields::ID => word_names::MATH_ID, json_fields::NAME => word_names::MATH], $msg_ui);
        $t->assert_null($test_name, $wrd_ui->code_id);
        $msg_ui->reset();

        // frontend sandbox_link: the predicate is mapped, so that it is sent back to the backend
        $test_name = 'the frontend link part of the mapper sets the predicate';
        $lnk_ui = new component_link_ui();
        $lnk_ui->api_mapper($lnk->api_json_array([api_types::LINK_DETAILS], $msg), $msg_ui);
        $t->assert($test_name, $lnk_ui->api_array([], $msg_ui)[json_fields::PREDICATE_ID], $lnk->predicate_id());
        $msg_ui->reset();
        $test_name = '... and a json without predicate sends no predicate back';
        $lnk_ui = new component_link_ui();
        $lnk_ui->api_mapper([json_fields::ID => $lnk->id()], $msg_ui);
        $lnk_arr = $lnk_ui->api_array([], $msg_ui);
        $t->assert_key_not_exists($test_name, json_fields::PREDICATE_ID, $lnk_arr);
        $msg_ui->reset();

        // the sandbox base classes are only reached through a concrete child, so each block creates
        // the api json of a factory object and checks the field that the base class adds
        $t->subheader($ts . 'api json array');

        // sandbox: the id of the object
        $test_name = 'the sandbox id';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::ID], word_names::MATH_ID);
        $msg->reset();

        // negative: an object without db id sends the id zero
        $test_name = 'the sandbox id of a word without id';
        $wrd = $t_wrd->word_name_only();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::ID], 0);
        $msg->reset();

        // sandbox: the share type is sent if set
        $test_name = 'the sandbox share type';
        $wrd = $t_wrd->word_filled();
        $vars = $wrd->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::SHARE], $sys->typ_lst->shr_typ->id(share_types::GROUP));
        $msg->reset();

        // negative: no share type is sent if not set
        $test_name = 'no sandbox share type';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::SHARE, $vars);
        $msg->reset();

        // sandbox: the protection type is sent if set
        $test_name = 'the sandbox protection type';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::PROTECTION], $sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        $msg->reset();

        // negative: no protection type is sent if not set
        $test_name = 'no sandbox protection type';
        $wrd = $t_wrd->word_name_only();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PROTECTION, $vars);
        $msg->reset();

        // sandbox: the excluded flag is sent for an excluded object
        $test_name = 'the sandbox excluded flag';
        $wrd = $t_wrd->word_filled();
        $vars = $wrd->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_true($test_name, $vars[json_fields::EXCLUDED]);
        $msg->reset();

        // negative: no excluded flag for an included object
        $test_name = 'no sandbox excluded flag';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::EXCLUDED, $vars);
        $msg->reset();

        // sandbox_named: the name
        $test_name = 'the named name';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::NAME], word_names::MATH);
        $msg->reset();

        // negative: an object without name sends no name
        $test_name = 'the named name of a word without name';
        $wrd = $t_wrd->word_incomplete();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::NAME]);
        $msg->reset();

        // sandbox_named: the description
        $test_name = 'the named description';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::DESCRIPTION], word_names::MATH_COM);
        $msg->reset();

        // negative: an object without description sends no description
        $test_name = 'the named description of a word without description';
        $wrd = $t_wrd->word_name_only();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::DESCRIPTION]);
        $msg->reset();

        // sandbox_named: the usage is sent if set
        $test_name = 'the named usage';
        $wrd = $t_wrd->word_filled();
        $vars = $wrd->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::USAGE], test_const::DUMMY_USAGE_WORD);
        $msg->reset();

        // negative: no usage is sent if not set
        $test_name = 'no named usage';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::USAGE, $vars);
        $msg->reset();

        // sandbox_typed: the type
        $test_name = 'the typed type';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::TYPE], $sys->typ_lst->phr_typ->id(phrase_types::NORMAL));
        $msg->reset();

        // negative: an object without type sends no type
        $test_name = 'the typed type of a word without type';
        $wrd = $t_wrd->word_name_only();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::TYPE]);
        $msg->reset();

        // sandbox_code_id: the code id is sent if set
        $test_name = 'the code id';
        $wrd = $t_wrd->word_filled();
        $vars = $wrd->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::CODE_ID], word_names::MATH);
        $msg->reset();

        // negative: no code id is sent if not set
        $test_name = 'no code id';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::CODE_ID, $vars);
        $msg->reset();

        // sandbox_link: a predicate that is not the default of the link class is sent
        $test_name = 'the link predicate';
        $lnk = $t_frm->formula_link();
        $vars = $lnk->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::PREDICATE_ID], $sys->typ_lst->frm_lnk_typ->id(formula_link_types::TIME_PERIOD));
        $msg->reset();

        // negative: the default predicate of the link class is not sent
        $test_name = 'no default link predicate';
        $lnk = $t_frm->formula_link();
        $lnk->set_predicate_id($sys->typ_lst->frm_lnk_typ->id(formula_link_types::DEFAULT));
        $vars = $lnk->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PREDICATE_ID, $vars);
        $msg->reset();

        // negative: the predicate of a triple is the verb, so it is not sent as predicate
        $test_name = 'no link predicate of a triple';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PREDICATE_ID, $vars);
        $msg->reset();

        // sandbox_link_named: the name of an excluded link is sent if the excluded objects are requested
        $test_name = 'the named link name of an excluded link';
        $trp = $t_trp->triple_filled();
        $vars = $trp->api_json_array([api_types::WITH_EXCLUDED], $msg);
        $t->assert($test_name, $vars[json_fields::NAME], triple_names::MATH_CONST);
        $msg->reset();

        // negative: without the request the name of an excluded link is not sent
        $test_name = 'no named link name of an excluded link';
        $trp = $t_trp->triple_filled();
        $vars = $trp->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_not($test_name, $vars[json_fields::NAME], triple_names::MATH_CONST);
        $msg->reset();

        // sandbox_link_named: the description
        $test_name = 'the named link description';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::DESCRIPTION], triple_names::MATH_CONST_COM);
        $msg->reset();

        // negative: a link without description sends no description
        $test_name = 'the named link description of a triple without description';
        $trp = $t_trp->triple_name_only();
        $vars = $trp->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::DESCRIPTION]);
        $msg->reset();

        // sandbox_link_named: the type
        $test_name = 'the named link type';
        $trp = $t_trp->triple();
        $vars = $trp->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::TYPE], $sys->typ_lst->phr_typ->id(phrase_types::MATH_CONST));
        $msg->reset();

        // negative: a link without type sends no type
        $test_name = 'the named link type of a triple without type';
        $trp = $t_trp->triple_name_only();
        $vars = $trp->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::TYPE]);
        $msg->reset();

        // sandbox_multi: a share type that is not public is sent
        $test_name = 'the multi share type';
        $val = $t_val->value_shared($t_val->value_pi());
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::SHARE], $sys->typ_lst->shr_typ->id(share_types::GROUP));
        $msg->reset();

        // negative: the public default share type is not sent
        $test_name = 'no public multi share type';
        $val = $t_val->value_pi();
        $val->set_share_id($sys->typ_lst->shr_typ->id(share_types::PUBLIC));
        $vars = $val->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::SHARE, $vars);
        $msg->reset();

        // sandbox_multi: a protection type that is not the default is sent
        $test_name = 'the multi protection type';
        $val = $t_val->value_protected($msg);
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::PROTECTION], $sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        $msg->reset();

        // negative: the default no protection type is not sent
        $test_name = 'no default multi protection type';
        $val = $t_val->value_pi();
        $val->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::NO_PROTECT));
        $vars = $val->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PROTECTION, $vars);
        $msg->reset();

        // sandbox_value: the id of a value is the group id
        $test_name = 'the value id';
        $val = $t_val->value_pi();
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::ID], $t_grp->group_pi_symbol()->id());
        $msg->reset();

        // negative: a value without group id sends an empty id
        $test_name = 'the value id of a value without group id';
        $val = $t_val->value_incomplete($msg);
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::ID], '');
        $msg->reset();

        // sandbox_value: the description of the group is sent if set
        $test_name = 'the value description';
        $val = $t_val->text_value();
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::DESCRIPTION], groups::TD_TEXT_VALUE);
        $msg->reset();

        // negative: no description is sent if not set
        $test_name = 'no value description';
        $val = $t_val->value_pi();
        $vars = $val->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $vars);
        $msg->reset();

        // sandbox_value: the phrases are sent if requested
        $test_name = 'the value phrases';
        $val = $t_val->value_pi();
        $vars = $val->api_json_array([api_types::INCL_PHRASES], $msg);
        $t->assert($test_name, $vars[json_fields::PHRASES][0][json_fields::NAME], word_names::PI_SYMBOL);
        $msg->reset();

        // negative: no phrases are sent if not requested
        $test_name = 'no value phrases';
        $val = $t_val->value_pi();
        $vars = $val->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PHRASES, $vars);
        $msg->reset();


        // the sandbox base classes are only reached through a concrete child, so each block creates
        // the export json of a factory object without db load and checks the field that the base class adds
        $t->subheader($ts . 'export');

        // sandbox: the share type is exported if set
        $test_name = 'export the sandbox share type';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::SHARE], share_types::GROUP);
        $msg->reset();

        // negative: no share type is exported if not set
        $test_name = 'export no sandbox share type';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::SHARE, $exp);
        $msg->reset();

        // sandbox: the protection type is exported if set
        $test_name = 'export the sandbox protection type';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::PROTECTION], protection_types::ADMIN);
        $msg->reset();

        // negative: no protection type is exported if not set
        $test_name = 'export no sandbox protection type';
        $wrd = $t_wrd->word_name_only();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::PROTECTION, $exp);
        $msg->reset();

        // sandbox: the excluded flag is exported for an excluded object
        $test_name = 'export the sandbox excluded flag';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_true($test_name, $exp[json_fields::EXCLUDED]);
        $msg->reset();

        // negative: no excluded flag for an included object
        $test_name = 'export no sandbox excluded flag';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::EXCLUDED, $exp);
        $msg->reset();

        // sandbox_named: the name
        $test_name = 'export the named name';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NAME], word_names::MATH);
        $msg->reset();

        // negative: an object without name exports no name
        $test_name = 'export the named name of a word without name';
        $wrd = $t_wrd->word_incomplete();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_null($test_name, $exp[json_fields::NAME]);
        $msg->reset();

        // sandbox_named: the description is exported if set
        $test_name = 'export the named description';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::DESCRIPTION], word_names::MATH_COM);
        $msg->reset();

        // negative: no description is exported if not set
        $test_name = 'export no named description';
        $wrd = $t_wrd->word_name_only();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $exp);
        $msg->reset();

        // sandbox_named: the usage is exported if set
        $test_name = 'export the named usage';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::USAGE], test_const::DUMMY_USAGE_WORD);
        $msg->reset();

        // negative: no usage is exported if not set
        $test_name = 'export no named usage';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::USAGE, $exp);
        $msg->reset();

        // sandbox_typed: the type code id is exported if set
        $test_name = 'export the typed type code id';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TYPE_CODE_ID], phrase_types::NORMAL);
        $msg->reset();

        // negative: no type code id is exported if no type is set
        $test_name = 'export no typed type code id';
        $wrd = $t_wrd->word_name_only();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TYPE_CODE_ID, $exp);
        $msg->reset();

        // sandbox_typed: the type name is exported if set (and not removed by the child as default)
        $test_name = 'export the typed type name';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TYPE_NAME], phrase_types::SCALING_NAME);
        $msg->reset();

        // negative: no type name is exported if no type is set
        $test_name = 'export no typed type name';
        $wrd = $t_wrd->word_name_only();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TYPE_NAME, $exp);
        $msg->reset();

        // sandbox_code_id: the code id is exported if set
        $test_name = 'export the code id';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::CODE_ID], word_names::MATH);
        $msg->reset();

        // negative: no code id is exported if not set
        $test_name = 'export no code id';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::CODE_ID, $exp);
        $msg->reset();

        // sandbox_link: the predicate is exported by its code id if set
        $test_name = 'export the link predicate';
        $lnk = $t_frm->formula_link();
        $exp = $lnk->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::PREDICATE], formula_link_types::TIME_PERIOD);
        $msg->reset();

        // negative: no predicate is exported if not set
        $test_name = 'export no link predicate';
        $lnk = $t_frm->formula_link();
        $lnk->set_predicate_id(null);
        $exp = $lnk->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::PREDICATE, $exp);
        $msg->reset();

        // sandbox_multi: a share type that is not public is exported
        $test_name = 'export the multi share type';
        $val = $t_val->value_shared($t_val->value_pi());
        $exp = $val->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::SHARE], share_types::GROUP);
        $msg->reset();

        // negative: the public default share type is not exported
        $test_name = 'export no public multi share type';
        $val = $t_val->value_pi();
        $val->set_share_id($sys->typ_lst->shr_typ->id(share_types::PUBLIC));
        $exp = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::SHARE, $exp);
        $msg->reset();

        // sandbox_multi: a protection type that is not the default is exported
        $test_name = 'export the multi protection type';
        $val = $t_val->value_protected($msg);
        $exp = $val->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::PROTECTION], protection_types::ADMIN);
        $msg->reset();

        // negative: the default no protection type is not exported
        $test_name = 'export no default multi protection type';
        $val = $t_val->value_pi();
        $val->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::NO_PROTECT));
        $exp = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::PROTECTION, $exp);
        $msg->reset();

        // sandbox_value: the phrases of the value group are exported as words
        $test_name = 'export the value words';
        $val = $t_val->value_pi();
        $exp = $val->export_json($msg, [], false);
        $words = $exp[json_fields::WORDS];
        $t->assert($test_name, $words[0], word_names::PI_SYMBOL);
        $msg->reset();

        // negative: a value without phrases exports no words
        $test_name = 'export no value words';
        $val = $t_val->value_pi();
        $val->set_grp($t_grp->group_without_key());
        $exp = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::WORDS, $exp);
        $msg->reset();

        // sandbox_list: each object of the list is exported
        $test_name = 'export the list entries';
        $lst = $t_ref->ref_list_math();
        $exp = $lst->export_json($msg, [], false);
        $first = $exp[0];
        $t->assert($test_name, $first[json_fields::NAME], refs::PI_KEY);
        $msg->reset();

        // negative: an empty list exports no entry
        $test_name = 'export an empty list';
        $lst = $t_ref->list_empty();
        $exp = $lst->export_json($msg, [], false);
        $t->assert($test_name, $exp, []);
        $msg->reset();

        // the sandbox base classes are only reached through a concrete child, so each block checks
        // the part of the debug id that the base class writes
        $t->subheader($ts . 'debug id');

        // sandbox named: the debug id shows the name
        $test_name = 'the debug id of a named object';
        $wrd = $t_wrd->word();
        $dsp = $wrd->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::MATH);

        // negative: an object without name shows no name
        $test_name = 'the debug id of an object without name';
        $wrd = $t_wrd->word_incomplete();
        $dsp = $wrd->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, word_names::MATH);

        // sandbox link: the debug id shows the from object
        $test_name = 'the debug id of a link';
        $lnk = $t_frm->formula_link();
        $dsp = $lnk->dsp_id();
        $t->assert_text_contains($test_name, $dsp, formula_names::SCALE_TO_SEC);

        // negative: a link without from object shows no from name
        $test_name = 'the debug id of a link without from object';
        $lnk = $t_frm->formula_link();
        $lnk->set_fob(null);
        $dsp = $lnk->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, formula_names::SCALE_TO_SEC);

        // sandbox value: the debug id shows the group name
        $test_name = 'the debug id of a value';
        $val = $t_val->value_pi();
        $dsp = $val->dsp_id();
        $t->assert_text_contains($test_name, $dsp, groups::TN_READ);

        // negative: a value without group shows no group name
        $test_name = 'the debug id of a value without group';
        $val = $t_val->value_pi();
        $val->set_grp($t_grp->group_without_key());
        $dsp = $val->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, groups::TN_READ);

        // sandbox list: the debug id shows the names of the list
        $test_name = 'the debug id of a list';
        $wrd_lst = $t_wrd->word_list();
        $dsp = $wrd_lst->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::MATH);

        // negative: an empty list has no debug text
        $test_name = 'the debug id of an empty list';
        $lst = $t_ref->list_empty();
        $dsp = $lst->dsp_id();
        $t->assert_empty($test_name, $dsp);

        // TODO Prio 2 review the tests below e.g. by using the test section ($ts) and $test_name like above
        $t->subheader($ts . 'functions that does not need a database connection');

        $test_name = 'a missing selector overwrite is reported to the user via the message object';
        $dbo_ui = new db_object_ui();
        $result = $dbo_ui->verb_selector('test_form', $msg_ui, null);
        $target = 'verb_selector function is not overwritten by ' . db_object_ui::class;
        $t->assert($test_name, $result, $target);

        // the shared helper behind the dummy parent functions above; only the warning level is
        // tested, because the error level would raise the error count, which can stop the test run (ERROR_LIMIT)
        $test_name = 'the missing overwrite helper names the function and the class';
        $miss_txt = log_missing_overwrite_warning('test_fnc', word::class);
        $target = 'test_fnc function is not overwritten by ' . word::class;
        $t->assert($test_name, $miss_txt, $target);

        $test_name = 'the missing overwrite text has no unresolved message variable left';
        $t->assert_text_not_contains($test_name, $miss_txt, msg_id::VAR_START);

        // the user id of a sandbox row is its owner, which can differ from the user who sees the object
        $test_name = 'a sandbox row of another owner is mapped without a warning that the user ids do not match';
        $own_row = [
            word_fields::FLD_ID => word_names::MATH_ID,
            word_fields::FLD_NAME => word_names::MATH,
            user_db::FLD_ID => $t->usr2->id()];
        $wrd = new word($t->usr1);
        $msg->log_test_only = true;
        $msg->log_test_txt = '';
        $wrd->row_mapper_sandbox($own_row, $msg);
        $msg->log_test_only = false;
        $t->assert($test_name, $msg->log_test_txt, '');
        $test_name = '... with the owner of the row';
        $t->assert($test_name, $wrd->owner_id(), $t->usr2->id());
        $test_name = '... but still for the user who sees it';
        $t->assert($test_name, $wrd->get_user_id(), $t->usr1->id());
        $msg->reset();
        // negative: e.g. the row of an element names the user of the object, so another user is still reported
        $test_name = 'the row of another user of an element is reported';
        $elm_row = [element_db::FLD_ID => 1, user_db::FLD_ID => $t->usr2->id()];
        $elm = new element($t->usr1);
        $msg->log_test_only = true;
        $msg->log_test_txt = '';
        $elm->row_mapper_sandbox($elm_row, $msg);
        $msg->log_test_only = false;
        $t->assert_text_contains($test_name, $msg->log_test_txt, db_object_seq_id_user::USER_ID_MISMATCH);
        $msg->log_test_txt = '';
        $msg->reset();

        // test if two sources are supposed to be the same
        $src1 = new source($t->usr1);
        $src1->set(sources::SIB_ID, sources::IPCC_AR6_SYNTHESIS);
        $src2 = new source($t->usr1);
        $src2->set(sources::WIKIDATA_ID, sources::IPCC_AR6_SYNTHESIS);
        $result = $src1->is_same($src2);
        $t->assert("two sources are not the same if the id does not match", $result, false);

        // ... and they are of course also similar
        $result = $src1->is_similar($src2);
        $t->assert("... but they are similar", $result, true);

        // ... but could be the same
        $src1->id = 0;
        $result = $src1->is_same($src2);
        $t->assert("two sources are supposed to be the same if the id id empty", $result, true);

        // TODO Prio 2 review test (start with test_name="" and move the creation to the test object creation)
        // a source can have the same name as a word
        $wrd1 = new word($t->usr1);
        $wrd1->id = 1;
        $wrd1->set_name(sources::IPCC_AR6_SYNTHESIS);
        $src2 = new source($t->usr1);
        $src2->id = 2;
        $src2->set_name(sources::IPCC_AR6_SYNTHESIS);
        $result = $wrd1->is_same($src2);
        $t->assert("a source is not the same as a word even if they have the same name", $result, false);

        // but a formula should not have the same name as a word
        $wrd = new word($t->usr1);
        $wrd->set_name(word_names::MIO);
        $wrd->type_id = $sys->typ_lst->phr_typ->id(phrase_types::FORMULA_LINK);
        $frm = new formula($t->usr1);
        $frm->set_name(word_names::MIO);
        $result = $wrd->is_similar($frm);
        $t->assert("a formula should not have the same name as a word", $result, true);

        // ... but they are not the same
        $result = $wrd->is_same($frm);
        $t->assert("... but they are not the same", $result, false);

        $test_name = 'a triple with the same link is similar even if it has a different name';
        $trp1 = $t_trp->triple();
        $trp2 = clone $trp1;
        $trp2->id = 0;
        $trp2->set_name(triple_names::SYSTEM_TEST_ADD);
        $t->assert($test_name, $trp1->is_similar($trp2), true);

        $test_name = '... but a triple with the same link and a different name is not the same';
        $t->assert($test_name, $trp1->is_same($trp2), false);

        // a word with the name 'millions' is similar to a formulas named 'millions', but not the same, so

        $t->subheader($ts . 'sql base functions');

        // an empty description of a user clears the standard description, but a form with an empty field
        // never writes a description change of an object without description (pending.md "word")
        $fld_lst = new sql_par_field_list();
        $test_name = 'a cleared description is written compared with the standard description';
        $t->assert_true($test_name, $fld_lst->description_changed('', word_names::TEST_ADD_COM));
        $test_name = '... and into a user row that shows the standard description';
        $t->assert_true($test_name, $fld_lst->description_changed('', null, true));
        $test_name = '... and null brings the standard description back for the user';
        $t->assert_true($test_name, $fld_lst->description_changed(null, '', true));
        // negative: compared with the standard row an empty field is no change of no description
        $test_name = 'an empty field is no change of an object without description';
        $t->assert_false($test_name, $fld_lst->description_changed('', null));
        $test_name = '... and an unchanged empty description of a user row is not written again';
        $t->assert_false($test_name, $fld_lst->description_changed('', '', true));

        // test sf (Sql Formatting) function
        $db_con = new sql_db();

        // ... postgres version
        $db_con->db_type = sql_db::POSTGRES;
        $text = "'4'";
        $target = "'''4'''";
        $result = $db_con->sf($text);
        $t->assert(", sf: " . $text, $result, $target);

        $target = "4";
        $result = $db_con->sf($text, sql_db::FLD_FORMAT_VAL);
        $t->assert(", sf: " . $text, $result, $target);

        $text = "2021";
        $target = "'2021'";
        $result = $db_con->sf($text, sql_db::FLD_FORMAT_TEXT);
        $t->assert(", sf: " . $text, $result, $target);

        $text = "four";
        $target = "'four'";
        $result = $db_con->sf($text);
        $t->assert(", sf: " . $text, $result, $target);

        $text = "'four'";
        $target = "'''four'''";
        $result = $db_con->sf($text);
        $t->assert(", sf: " . $text, $result, $target);

        $text = " ";
        $target = "NULL";
        $result = $db_con->sf($text);
        $t->assert(", sf: " . $text, $result, $target);

        // ... MySQL version
        $db_con->db_type = sql_db::MYSQL;
        $text = "'4'";
        $target = "'\'4\''";
        $result = $db_con->sf($text);
        $t->assert(", sf: " . $text, $result, $target);

        $target = "4";
        $result = $db_con->sf($text, sql_db::FLD_FORMAT_VAL);
        $t->assert(", sf: " . $text, $result, $target);

        $text = "2021";
        $target = "'2021'";
        $result = $db_con->sf($text, sql_db::FLD_FORMAT_TEXT);
        $t->assert(", sf: " . $text, $result, $target);

        $text = "four";
        $target = "'four'";
        $result = $db_con->sf($text);
        $t->assert(", sf: " . $text, $result, $target);

        $text = "'four'";
        $target = "'\'four\''";
        $result = $db_con->sf($text);
        $t->assert(", sf: " . $text, $result, $target);

        $text = " ";
        $target = "NULL";
        $result = $db_con->sf($text);
        $t->assert(", sf: " . $text, $result, $target);

        $t->subheader($ts . 'version control');

        $this->prg_version_is_newer_test($t);


        // start the test section (ts)
        $ts = 'unit database connector ';
        $t->header($ts);

        $db_con = new sql_db();
        // a directly created connection skips the entry point that sets the requesting user in
        // production, so set it here; set_class takes its default query user from the connection
        // (sql_db::usr_req), so user-scoped SQL is built for usr1 (id 3) unless a test overrides it
        // with an explicit set_usr
        $db_con->usr_req = $t->usr1;
        // the expected statements of the legacy sql builder, which the developer's run with
        // AUTO_UPDATE_TEST_FILES rewrites by assert_sql_and_update
        $t->resource_path = 'db/sql_creator/';

        /*
         * General tests (one by one for each database)
         */

        // test a simple SQL user select query for Postgres by name
        $test_name = 'Postgres select max';
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_class(user::class);
        $db_con->set_name('formula_link_norm_by_id');
        $db_con->set_usr(users::SYSTEM_ID);
        $db_con->set_where_std(null, 'Test User');
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('formula_link_norm_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // ... same for MySQL
        $test_name = 'MySQL select max';
        $db_con->db_type = sql_db::MYSQL;
        $db_con->set_class(user::class);
        $db_con->set_name('formula_link_norm_by_id_mysql');
        $db_con->set_usr(users::SYSTEM_ID);
        $db_con->set_where_std(null, 'Test User');
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('formula_link_norm_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test a simple SQL max select creation for Postgres without where
        $test_name = 'Postgres select max';
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_class(value::class);
        $db_con->set_fields(array('MAX(group_id) AS max_id'));
        $created_sql = $db_con->select_by_set_id(false);
        $t->assert_sql_and_update('value_max', sql_db::POSTGRES, $created_sql, $test_name);

        // ... same for MySQL
        $test_name = 'MySQL select max';
        $db_con->db_type = sql_db::MYSQL;
        $db_con->set_class(value::class);
        $db_con->set_fields(array('MAX(group_id) AS max_id'));
        $created_sql = $db_con->select_by_set_id(false);
        $t->assert_sql_and_update('value_max', sql_db::MYSQL, $created_sql, $test_name);

        // test a simple SQL select creation for Postgres without the standard id and name identification
        $sc = new sql_creator();
        $sc->set_db_type(sql_db::POSTGRES);
        $sc->set_class(config::class);
        $sc->set_name('query_test');
        $sc->set_fields(array('value'));
        $sc->add_where(fields::FLD_CODE_ID, config::VERSION_DB);
        $created_sql = $sc->sql();
        $test_name = 'non id Postgres select';
        $t->assert_sql_and_update('query_test', sql_db::POSTGRES, $created_sql, $test_name);
        $created_par = implode(',', $sc->get_par());
        $expected_par = "version_database";
        $t->assert('non id Postgres parameter', $lib->trim($created_par), $lib->trim($expected_par));

        // ... same for MySQL
        $sc->db_type = sql_db::MYSQL;
        $sc->set_class(config::class);
        $sc->set_name('query_test');
        $sc->set_fields(array('value'));
        $sc->add_where(fields::FLD_CODE_ID, config::VERSION_DB);
        $created_sql = $sc->sql();
        $test_name = 'non id MySQL select';
        $t->assert_sql_and_update('query_test', sql_db::MYSQL, $created_sql, $test_name);
        $created_par = implode(',', $sc->get_par());
        $expected_par = "version_database";
        $t->assert('non id MySQL parameter', $lib->trim($created_par), $lib->trim($expected_par));

        // test a simple SQL select creation for Postgres with the standard id and name identification
        $test_name = 'Postgres select based on id';
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_class(source_type::class);
        $db_con->set_name('source_type_by_id');
        $db_con->set_where_std(2);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('source_type_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // ... same for MySQL
        $test_name = 'MySQL select based on id';
        $db_con->db_type = sql_db::MYSQL;
        $db_con->set_class(source_type::class);
        $db_con->set_name('source_type_by_id');
        $db_con->set_where_std(2);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('source_type_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test a simple SQL select of the user defined word for Postgres by the id
        $test_name = 'Postgres user word select based on id';
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_class(word::class, true);
        $db_con->set_usr(1);
        $db_con->set_fields(array(word_fields::FLD_PLURAL, fields::FLD_DESCRIPTION, phrase::FLD_TYPE, fields::FLD_VIEW));
        $db_con->set_where_std(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('word_usr_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // ... same for MySQL
        $test_name = 'MySQL user word select based on id';
        $db_con->db_type = sql_db::MYSQL;
        $db_con->set_class(word::class, true);
        $db_con->set_usr(1);
        $db_con->set_fields(array('plural', fields::FLD_DESCRIPTION, 'phrase_type_id', 'view_id'));
        $db_con->set_where_std(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('word_usr_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test a very simple SQL select of the user defined word for Postgres by the id
        $test_name = 'Postgres user word id select based on id';
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_class(word::class, true);
        $db_con->set_usr(1);
        $db_con->set_where_std(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('word_usr_id_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // ... same for MySQL
        $test_name = 'MySQL user word id select based on id';
        $db_con->db_type = sql_db::MYSQL;
        $db_con->set_class(word::class, true);
        $db_con->set_usr(1);
        $db_con->set_where_std(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('word_usr_id_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test a simple SQL select the formulas linked to a phrase
        $test_name = 'Postgres formulas linked to a phrase select based on phrase id';
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_class(formula_link::class);
        $db_con->set_link_fields(formula_fields::FLD_ID, phrase::FLD_ID);
        $db_con->set_where_link_no_fld(0, 0, 1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('formula_link_by_phrase', sql_db::POSTGRES, $created_sql, $test_name);

        // ... same for MySQL
        $test_name = 'MySQL formulas linked to a phrase select based on phrase id';
        $db_con->db_type = sql_db::MYSQL;
        $db_con->set_class(formula_link::class);
        $db_con->set_link_fields(formula_fields::FLD_ID, phrase::FLD_ID);
        $db_con->set_where_link_no_fld(0, 0, 1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('formula_link_by_phrase', sql_db::MYSQL, $created_sql, $test_name);

        // test a list of links SQL select creation for Postgres selected by a linked object
        /*
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_type(sql_db::TBL_TRIPLE);
        $db_con->set_join_fields(array(fields::FLD_CODE_ID, 'name_plural','name_reverse','name_plural_reverse','formula_name',fields::FLD_DESCRIPTION), sql_db::TBL_VERB);
        $db_con->set_where(2);
        $created_sql = $db_con->select();
        $expected_sql = "SELECT l.verb_id,
                         l.code_id,
                         l.verb_name,
                         l.name_plural,
                         l.name_reverse,
                         l.name_plural_reverse,
                         l.formula_name,
                         l.description
                    FROM triples s
               LEFT JOIN verbs ON s.verb_id = l.verb_id
                         ".$sql_where."
                GROUP BY v.verb_id
                ORDER BY v.verb_id;";
        $t->assert('Postgres select based on id', $lib->trim($created_sql), $lib->trim($expected_sql));
        */

        /*
         * Start of the concrete database object test fpr Postgres
         */

        // test a SQL select creation of user sandbox data for Postgres
        $db_con->db_type = sql_db::POSTGRES;

        // ... same but select by the link ids
        $test_name = 'Postgres component_link load_standard select by link ids';
        $db_con->set_class(component_link::class);
        $db_con->set_link_fields(view_fields::FLD_ID, component::FLD_ID);
        $db_con->set_fields(array(component_link::FLD_ORDER_NBR, component_link::FLD_POS_TYPE, fields::FLD_EXCLUDED));
        $db_con->set_where_link_no_fld(0, 2, 3);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('component_link_std_by_link_ids', sql_db::POSTGRES, $created_sql, $test_name);

        // test the component_link load SQL creation
        $test_name = 'Postgres component_link load select by id';
        $db_con->set_class(component_link::class);
        $db_con->set_link_fields(view_fields::FLD_ID, component::FLD_ID);
        $db_con->set_usr_num_fields(array(component_link::FLD_ORDER_NBR, component_link::FLD_POS_TYPE, fields::FLD_EXCLUDED));
        $db_con->set_where_link_no_fld(1, 2, 3);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('component_link_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // test the formula_link load_standard SQL creation
        $test_name = 'Postgres formula_link load_standard select by id';
        $db_con->set_class(formula_link::class);
        $db_con->set_link_fields(formula_fields::FLD_ID, phrase::FLD_ID);
        $db_con->set_fields(array(formula_link_type::FLD_ID, fields::FLD_EXCLUDED));
        $db_con->set_where_link_no_fld(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('formula_link_std_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // test the formula_link load SQL creation
        $test_name = 'Postgres formula_link load select by id';
        $db_con->set_class(formula_link::class);
        $db_con->set_link_fields(formula_fields::FLD_ID, phrase::FLD_ID);
        $db_con->set_usr_num_fields(array(formula_link_type::FLD_ID, fields::FLD_EXCLUDED));
        $db_con->set_where_link_no_fld(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('formula_link_usr_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // test the component load_standard SQL creation
        $test_name = 'Postgres component load_standard select by id';
        $db_con->set_class(component::class);
        $db_con->set_fields(array(fields::FLD_DESCRIPTION, 'component_type_id', 'word_id_row', 'link_type_id', formula_fields::FLD_ID, 'word_id_col', 'word_id_col2', fields::FLD_EXCLUDED));
        $db_con->set_where_std(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('component_std_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // test the component load SQL creation
        $test_name = 'Postgres component load select by id';
        $db_con->set_class(component::class);
        $db_con->set_usr_fields(array(fields::FLD_DESCRIPTION));
        $db_con->set_usr_num_fields(array('component_type_id', 'word_id_row', 'link_type_id', formula_fields::FLD_ID, 'word_id_col', 'word_id_col2', fields::FLD_EXCLUDED));
        $db_con->set_where_std(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('component_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // test the triple load_standard SQL creation
        $test_name = 'Postgres triple load_standard select by id';
        $db_con->set_class(triple::class);
        $db_con->set_link_fields(triple_fields::FLD_FROM, triple_fields::FLD_TO, verb_db::FLD_ID);
        $db_con->set_fields(array(triple_fields::FLD_NAME_GIVEN, fields::FLD_DESCRIPTION, fields::FLD_EXCLUDED));
        $db_con->set_where_text('triple_id = 1');
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('triple_std_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // test the triple load SQL creation
        $test_name = 'Postgres triple load select by id';
        $db_con->set_class(triple::class);
        $db_con->set_link_fields(triple_fields::FLD_FROM, triple_fields::FLD_TO, verb_db::FLD_ID);
        $db_con->set_fields(array('phrase_type_id'));
        $db_con->set_usr_fields(array(triple_fields::FLD_NAME_GIVEN, fields::FLD_DESCRIPTION));
        $db_con->set_usr_num_fields(array(fields::FLD_EXCLUDED));
        $db_con->set_where_text('s.triple_id = 1');
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('triple_by_id', sql_db::POSTGRES, $created_sql, $test_name);

        // test the verb_list load SQL creation
        $db_con->set_class(triple::class);
        $db_con->set_usr_fields(array(triple_fields::FLD_NAME_GIVEN, fields::FLD_DESCRIPTION));
        $db_con->set_usr_num_fields(array(fields::FLD_EXCLUDED));
        $db_con->set_join_fields(
            array(fields::FLD_CODE_ID, 'verb_name', 'name_plural', 'name_reverse', 'name_plural_reverse', 'formula_name', fields::FLD_DESCRIPTION),
            verb::class);
        $db_con->set_fields(array(verb_db::FLD_ID));
        $db_con->set_where_text('s.to_phrase_id = 2');
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'Postgres verb_list load';
        $t->assert_sql_and_update('triple_verb_join', sql_db::POSTGRES, $created_sql, $test_name);

        /*
         * Start of the corresponding MySQL tests
         */

        // ... and search by id for MySQL
        $test_name = 'MySQL user sandbox select';
        $db_con->db_type = sql_db::MYSQL;
        $db_con->set_class(source::class);
        $db_con->set_fields(array(fields::FLD_CODE_ID));
        $db_con->set_usr_fields(array(fields::FLD_URL, fields::FLD_DESCRIPTION));
        $db_con->set_usr_num_fields(array('source_type_id'));
        $db_con->set_where_std(1, '');
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('source_usr_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // ... same for search by name
        $db_con->set_class(source::class);
        $db_con->set_fields(array(fields::FLD_CODE_ID));
        $db_con->set_usr_fields(array(fields::FLD_URL, fields::FLD_DESCRIPTION));
        $db_con->set_usr_num_fields(array('source_type_id'));
        $db_con->set_where_std(0, 'wikidata');
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL user sandbox select by name';
        $t->assert_sql_and_update('source_usr_by_name', sql_db::MYSQL, $created_sql, $test_name);

        // ... same for search by code_id
        $db_con->set_class(source::class);
        $db_con->set_fields(array(fields::FLD_CODE_ID));
        $db_con->set_usr_fields(array(fields::FLD_URL, fields::FLD_DESCRIPTION));
        $db_con->set_usr_num_fields(array('source_type_id'));
        $db_con->set_where_std(0, '', 'wikidata');
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL user sandbox select by code_id';
        $t->assert_sql_and_update('source_usr_by_code_id', sql_db::MYSQL, $created_sql, $test_name);

        // ... same for all users by id
        $test_name = 'MySQL all user select by id';
        $db_con->set_class(source::class);
        $db_con->set_fields(array(fields::FLD_CODE_ID, fields::FLD_URL, fields::FLD_DESCRIPTION, 'source_type_id'));
        $db_con->set_where_std(1, '');
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('source_all_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // ... similar with joined fields
        $db_con->set_class(formula::class);
        $db_con->set_fields(array(
            user_db::FLD_ID,
            formula_fields::FLD_FORMULA_TEXT,
            formula_fields::FLD_FORMULA_USER_TEXT,
            fields::FLD_DESCRIPTION,
            formula_fields::FLD_TYPE,
            formula_fields::FLD_ALL_NEEDED,
            fields::FLD_LAST_UPDATE,
            fields::FLD_EXCLUDED));
        $db_con->set_join_fields(array(fields::FLD_CODE_ID), 'formula_type');
        $db_con->set_where_std(1, '');
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL all user join select by id';
        $t->assert_sql_and_update('formula_join_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // ... same for user sandbox data
        $db_con->set_class(formula::class);
        $db_con->set_usr_fields(array(
            formula_fields::FLD_FORMULA_TEXT,
            formula_fields::FLD_FORMULA_USER_TEXT,
            fields::FLD_DESCRIPTION));
        $db_con->set_usr_num_fields(array(
            formula_fields::FLD_TYPE,
            formula_fields::FLD_ALL_NEEDED,
            fields::FLD_LAST_UPDATE,
            fields::FLD_EXCLUDED));
        $db_con->set_where_std(1, '');
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL all user join select by id';
        $t->assert_sql_and_update('formula_usr_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // ... same for a link table
        $db_con->set_class(triple::class);
        $db_con->set_fields(array(triple_fields::FLD_FROM, triple_fields::FLD_TO, verb_db::FLD_ID, 'phrase_type_id'));
        $db_con->set_usr_fields(array(triple_fields::FLD_NAME_GIVEN, fields::FLD_DESCRIPTION, fields::FLD_EXCLUDED));
        $db_con->set_where_text('s.triple_id = 1');
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL user sandbox link select by where text';
        $t->assert_sql_and_update('triple_usr_by_text', sql_db::MYSQL, $created_sql, $test_name);

        // test the component_link load_standard SQL creation
        $test_name = 'MySQL component_link load_standard select by id';
        $db_con->set_class(component_link::class);
        $db_con->set_link_fields(view_fields::FLD_ID, component::FLD_ID);
        $db_con->set_fields(array('order_nbr', 'position_type_id', fields::FLD_EXCLUDED));
        $db_con->set_where_link_no_fld(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('component_link_std_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test the component_link load SQL creation
        $db_con->set_class(component_link::class);
        $db_con->set_link_fields(view_fields::FLD_ID, component::FLD_ID);
        $db_con->set_usr_num_fields(array('order_nbr', 'position_type_id', fields::FLD_EXCLUDED));
        $db_con->set_where_link_no_fld(1, 2, 3);
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL component_link load select by id';
        $t->assert_sql_and_update('component_link_usr_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test the formula_link load_standard SQL creation
        $test_name = 'MySQL formula_link load_standard select by id';
        $db_con->set_class(formula_link::class);
        $db_con->set_link_fields(formula_fields::FLD_ID, phrase::FLD_ID);
        $db_con->set_fields(array(formula_link_type::FLD_ID, fields::FLD_EXCLUDED));
        $db_con->set_where_link_no_fld(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('formula_link_std_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test the formula_link load SQL creation
        $db_con->set_class(formula_link::class);
        $db_con->set_link_fields(formula_fields::FLD_ID, phrase::FLD_ID);
        $db_con->set_usr_num_fields(array(formula_link_type::FLD_ID, fields::FLD_EXCLUDED));
        $db_con->set_where_link_no_fld(1);
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL formula_link load select by id';
        $t->assert_sql_and_update('formula_link_usr_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test the component load_standard SQL creation
        $test_name = 'MySQL component load_standard select by id';
        $db_con->set_class(component::class);
        $db_con->set_fields(array(fields::FLD_DESCRIPTION, 'component_type_id', 'word_id_row', 'link_type_id', formula_fields::FLD_ID, 'word_id_col', 'word_id_col2', fields::FLD_EXCLUDED));
        $db_con->set_where_std(1);
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('component_std_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test the component load SQL creation
        $db_con->set_class(component::class);
        $db_con->set_usr_fields(array(fields::FLD_DESCRIPTION));
        $db_con->set_usr_num_fields(array('component_type_id', 'word_id_row', 'link_type_id', formula_fields::FLD_ID, 'word_id_col', 'word_id_col2', fields::FLD_EXCLUDED));
        $db_con->set_where_std(1);
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL component load select by id';
        $t->assert_sql_and_update('component_usr_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test the triple load_standard SQL creation
        $test_name = 'MySQL triple load_standard select by id';
        $db_con->set_class(triple::class);
        $db_con->set_link_fields(triple_fields::FLD_FROM, triple_fields::FLD_TO, verb_db::FLD_ID);
        $db_con->set_fields(array(triple_fields::FLD_NAME_GIVEN, fields::FLD_DESCRIPTION, 'phrase_type_id', fields::FLD_EXCLUDED));
        $db_con->set_where_text('triple_id = 1');
        $created_sql = $db_con->select_by_set_id();
        $t->assert_sql_and_update('triple_std_by_id', sql_db::MYSQL, $created_sql, $test_name);

        // test the triple load SQL creation
        $db_con->set_class(triple::class);
        $db_con->set_link_fields(triple_fields::FLD_FROM, triple_fields::FLD_TO, verb_db::FLD_ID);
        $db_con->set_usr_fields(array(triple_fields::FLD_NAME_GIVEN, fields::FLD_DESCRIPTION));
        $db_con->set_fields(array('phrase_type_id'));
        $db_con->set_usr_num_fields(array(fields::FLD_EXCLUDED));
        $db_con->set_where_text('triple_id = 1');
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'MySQL triple load select by id';
        $t->assert_sql_and_update('triple_usr_by_id', sql_db::MYSQL, $created_sql, $test_name);

        /*
         * Build sample queries in the Postgres format to use the database syntax check of the IDE
         */

        // the formula list load query
        $db_con->db_type = sql_db::POSTGRES;
        $sql_from = 'formula_links l, formulas f';
        $sql_where = sql_db::LNK_TBL . '.phrase_id = 1 AND l.formula_id = f.formula_id';
        $created_sql = "SELECT 
                       f.formula_id,
                       f.formula_name,
                       " . $db_con->get_usr_field(formula_fields::FLD_FORMULA_TEXT, 'f', 'u') . ",
                       " . $db_con->get_usr_field(formula_fields::FLD_FORMULA_USER_TEXT, 'f', 'u') . ",
                       " . $db_con->get_usr_field(fields::FLD_DESCRIPTION, 'f', 'u') . ",
                       " . $db_con->get_usr_field(formula_fields::FLD_TYPE, 'f', 'u', sql_db::FLD_FORMAT_VAL) . ",
                       " . $db_con->get_usr_field(fields::FLD_CODE_ID, 't', 'c') . ",
                       " . $db_con->get_usr_field(formula_fields::FLD_ALL_NEEDED, 'f', 'u', sql_db::FLD_FORMAT_VAL) . ",
                       " . $db_con->get_usr_field(fields::FLD_LAST_UPDATE, 'f', 'u', sql_db::FLD_FORMAT_VAL) . ",
                       " . $db_con->get_usr_field(fields::FLD_EXCLUDED, 'f', 'u', sql_db::FLD_FORMAT_VAL) . "
                  FROM " . $sql_from . " 
             LEFT JOIN user_formulas u ON u.formula_id = f.formula_id 
                                      AND u.user_id = 3 
             LEFT JOIN formula_types t ON f.formula_type_id = t.formula_type_id
             LEFT JOIN formula_types c ON u.formula_type_id = c.formula_type_id
                 WHERE " . $sql_where . "
              GROUP BY f.formula_id;";
        $test_name = 'formula list load query';
        $t->assert_sql_and_update('formula_list_load', sql_db::POSTGRES, $created_sql, $test_name);

        // the phrase load word query
        $db_con->db_type = sql_db::POSTGRES;
        $created_sql = 'SELECT w.word_id AS id, 
                    ' . $db_con->get_usr_field("word_name", "w", "u") . ',
                    ' . $db_con->get_usr_field("excluded", "w", "u", sql_db::FLD_FORMAT_BOOL) . '
                      FROM words w   
                 LEFT JOIN user_words u ON u.word_id = w.word_id
                                       AND u.user_id = 3
                  GROUP BY w.word_id, w.word_name ;';
        $test_name = 'phrase load word query';
        $t->assert_sql_and_update('phrase_word_query', sql_db::POSTGRES, $created_sql, $test_name);

        // the phrase load word link query
        $db_con->db_type = sql_db::POSTGRES;
        $created_sql = 'SELECT l.triple_id * -1 AS id,
                    ' . $db_con->get_usr_field("name", "l", "u") . ',
                    ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                      FROM triples l
                 LEFT JOIN user_triples u ON u.triple_id = l.triple_id 
                                            AND u.user_id = 3
                  GROUP BY l.triple_id, l.name ;';
        $test_name = 'phrase load word link query';
        $t->assert_sql_and_update('phrase_word_link_query', sql_db::POSTGRES, $created_sql, $test_name);

        // the phrase load word link query by type
        $db_con->db_type = sql_db::POSTGRES;
        $sql_where_exclude = '(excluded <> 1 OR excluded is NULL)';
        $created_sql = 'SELECT from_phrase_id FROM (
                        SELECT DISTINCT
                               l.from_phrase_id,    
                    ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                          FROM triples l
                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id 
                                                AND u.user_id = 3
                         WHERE l.to_phrase_id = 2 
                           AND l.verb_id = 2 ) AS a 
                         WHERE ' . $sql_where_exclude . ';';
        $test_name = 'phrase load word link query by type';
        $t->assert_sql_and_update('phrase_word_link_by_type', sql_db::POSTGRES, $created_sql, $test_name);

        // the view component link query by type (used in word_display->assign_dsp_ids)
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_class(component_link::class);
        //$db_con->set_join_fields(array('position_type'), 'position_type');
        $db_con->set_fields(array(view_fields::FLD_ID, component::FLD_ID));
        $db_con->set_usr_num_fields(array('order_nbr', 'position_type_id', fields::FLD_EXCLUDED));
        $db_con->set_where_text('s.component_id = 1');
        $created_sql = $db_con->select_by_set_id();
        $test_name = 'phrase load word link query by type';
        $t->assert_sql_and_update('view_component_link_by_type', sql_db::POSTGRES, $created_sql, $test_name);

        // the view component link max order number query (used in word_display->next_nbr)
        $db_con->db_type = sql_db::POSTGRES;
        $sql_avoid_code_check_prefix = "SELECT";
        $created_sql = $sql_avoid_code_check_prefix . " max(m.order_nbr) AS max_order_nbr
                FROM ( SELECT 
                              " . $db_con->get_usr_field("order_nbr", "l", "u", sql_db::FLD_FORMAT_VAL) . " 
                          FROM component_links l 
                    LEFT JOIN user_component_links u ON u.component_link_id = l.component_link_id 
                                                      AND u.user_id = 3 
                        WHERE l.view_id = 1 ) AS m;";
        $test_name = 'phrase load word link query by type';
        $t->assert_sql_and_update('view_component_link_max_order', sql_db::POSTGRES, $created_sql, $test_name);

        // the phrase load word link query by phrase
        $db_con->db_type = sql_db::POSTGRES;
        $sql_field_names = 'id, name, excluded';
        $sql_where_exclude = '(excluded <> 1 OR excluded is NULL)';
        $sql_wrd_all = 'SELECT from_phrase_id AS id FROM (
                        SELECT DISTINCT
                               l.from_phrase_id,    
                    ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                          FROM triples l
                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id 
                                                AND u.user_id = 3
                         WHERE l.to_phrase_id = 1 
                           AND l.verb_id = 2 ) AS a 
                         WHERE ' . $sql_where_exclude . '  ';
        $sql_wrd_other = 'SELECT from_phrase_id FROM (
                          SELECT DISTINCT
                                 l.from_phrase_id,    
                    ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                            FROM triples l
                       LEFT JOIN user_triples u ON u.triple_id = l.triple_id 
                                                  AND u.user_id = 3
                           WHERE l.to_phrase_id <> 1 
                             AND l.verb_id = 2
                             AND l.from_phrase_id IN ( ' . $sql_wrd_all . ' )  
                        GROUP BY l.from_phrase_id ) AS o 
                           WHERE ' . $sql_where_exclude . ' ';
        $created_sql = 'SELECT ' . $sql_field_names . ' FROM (
                      SELECT DISTINCT
                             w.word_id AS id, 
                             ' . $db_con->get_usr_field("word_name", "w", "u", sql_db::FLD_FORMAT_TEXT, "name") . ',
                             ' . $db_con->get_usr_field("excluded", "w", "u", sql_db::FLD_FORMAT_BOOL) . '
                        FROM ( ' . $sql_wrd_all . ' ) a, words w
                   LEFT JOIN user_words u ON u.word_id = w.word_id 
                                         AND u.user_id = 3
                       WHERE w.word_id NOT IN ( ' . $sql_wrd_other . ')                                        
                         AND w.word_id = a.id    
                    GROUP BY name ) AS w 
                       WHERE ' . $sql_where_exclude . ';';
        $test_name = 'phrase load word link query by type';
        $t->assert_sql_and_update('phrase_word_link_by_phrase', sql_db::POSTGRES, $created_sql, $test_name);

        // the time word selector query by type (used in word_display->dsp_time_selector)
        // $sql_avoid_code_check_prefix is used to avoid SQL code checks by the IDE on the query building process,
        // which is not needed because the check is done on the expected file and the $created_sql is compared with the checked
        $db_con->db_type = sql_db::POSTGRES;
        $sql_from = "triples l, words w";
        $sql_where_and = "AND w.word_id = l.from_phrase_id 
                        AND l.verb_id = 2             
                        AND l.to_phrase_id = 14 ";
        $sql_avoid_code_check_prefix = "SELECT";
        $created_sql = $sql_avoid_code_check_prefix . " id, name 
              FROM ( SELECT w.word_id AS id, 
                            " . $db_con->get_usr_field("word_name", "w", "u", sql_db::FLD_FORMAT_TEXT, "name") . ",    
                            " . $db_con->get_usr_field("excluded", "w", "u", sql_db::FLD_FORMAT_BOOL) . "
                       FROM " . $sql_from . "   
                  LEFT JOIN user_words u ON u.word_id = w.word_id 
                                        AND u.user_id = 3 
                      WHERE w.phrase_type_id = 2
                        " . $sql_where_and . "            
                   GROUP BY name) AS s
            WHERE (excluded <> 1 OR excluded is NULL)                                    
          ORDER BY name;";
        $test_name = 'time word selector query by type';
        $t->assert_sql_and_update('time_word_selector', sql_db::POSTGRES, $created_sql, $test_name);

        // the verb selector query (used in word_display->selector_link)
        $db_con->db_type = sql_db::POSTGRES;
        $sql_name = "CASE WHEN (name_reverse  <> '' IS NOT TRUE AND name_reverse <> verb_name) THEN CONCAT(verb_name, ' (', name_reverse, ')') ELSE verb_name END AS name";
        $sql_avoid_code_check_prefix = "SELECT";
        $created_sql = $sql_avoid_code_check_prefix . " * FROM (
            SELECT verb_id AS id, 
                   " . $sql_name . ",
                   words
              FROM verbs 
      UNION SELECT verb_id * -1 AS id, 
                   CONCAT(name_reverse, ' (', verb_name, ')') AS name,
                   words
              FROM verbs 
             WHERE name_reverse <> '' 
               AND name_reverse <> verb_name) AS links
          ORDER BY words DESC, name;";
        $test_name = 'verb selector query';
        $t->assert_sql_and_update('verb_selector', sql_db::POSTGRES, $created_sql, $test_name);

        // the word link list load query (used in triple_list->load)
        $db_con->db_type = sql_db::POSTGRES;
        $sql_where = sql_db::LNK_TBL . '.to_phrase_id   = 3';
        $sql_type = 'AND l.verb_id = 2';
        $sql_wrd1_fields = '';
        $sql_wrd1_from = '';
        $sql_wrd1 = '';
        $sql_wrd2_fields = "t2.word_id AS word_id2,
                t2.user_id AS user_id2,
                 CASE WHEN (u2.word_name <> '' IS NOT TRUE) THEN t2.word_name ELSE u2.word_name END AS word_name,
                 CASE WHEN (u2.plural <> '' IS NOT TRUE) THEN t2.plural ELSE u2.plural END AS plural,
                 CASE WHEN (u2.description <> '' IS NOT TRUE) THEN t2.description ELSE u2.description END AS description,
                 CASE WHEN (u2.phrase_type_id IS NULL) THEN t2.phrase_type_id ELSE u2.phrase_type_id END AS phrase_type_id,
                 CASE WHEN (u2.excluded IS NULL) THEN t2.excluded ELSE u2.excluded END AS excluded,
                  t2.values AS values2";
        $sql_wrd2_from = ' words t2 LEFT JOIN user_words u2 ON u2.word_id = t2.word_id 
                                                       AND u2.user_id = 1 ';
        $sql_wrd2 = sql_db::LNK_TBL . '.from_phrase_id = t2.word_id';
        $created_sql = "SELECT l.triple_id,
                       l.from_phrase_id,
                       l.verb_id,
                       l.to_phrase_id,
                       l.description,
                       l.name,
                       v.verb_id,
                       v.code_id,
                       v.verb_name,
                       v.name_plural,
                       v.name_reverse,
                       v.name_plural_reverse,
                       v.formula_name,
                       v.description,
                       " . $db_con->get_usr_field(fields::FLD_EXCLUDED, 'l', 'ul', sql_db::FLD_FORMAT_VAL) . ",
                       " . $sql_wrd1_fields . "
                       " . $sql_wrd2_fields . "
                  FROM triples l
             LEFT JOIN user_triples ul ON ul.triple_id = l.triple_id 
                                        AND ul.user_id = 1,
                       verbs v, 
                       " . $sql_wrd1_from . "
                       " . $sql_wrd2_from . "
                 WHERE l.verb_id = v.verb_id 
                       " . $sql_wrd1 . "
                   AND " . $sql_wrd2 . " 
                   AND " . $sql_where . "
                       " . $sql_type . " 
              GROUP BY t2.word_id, l.verb_id
              ORDER BY l.verb_id, word_name;";
        $test_name = 'word link list load query';
        $t->assert_sql_and_update('word_link_list_load', sql_db::POSTGRES, $created_sql, $test_name);

        // the phrase load word link query by ...
        // TODO Prio 3 check if and how GROUP BY t2.word_id, l.verb_id can / should be added
        $db_con->db_type = sql_db::POSTGRES;
        $sql_where = sql_db::LNK_TBL . '.to_phrase_id   = 3';
        $sql_type = 'AND l.verb_id = 2';
        $sql_wrd1_fields = '';
        $sql_wrd1_from = '';
        $sql_wrd1 = '';
        $sql_wrd2_fields = "t2.word_id AS word_id2,
                t2.user_id AS user_id2,
                 CASE WHEN (u2.word_name <> '' IS NOT TRUE) THEN t2.word_name ELSE u2.word_name END AS word_name,
                 CASE WHEN (u2.plural <> '' IS NOT TRUE) THEN t2.plural ELSE u2.plural END AS plural,
                 CASE WHEN (u2.description <> '' IS NOT TRUE) THEN t2.description ELSE u2.description END AS description,
                 CASE WHEN (u2.phrase_type_id IS NULL) THEN t2.phrase_type_id ELSE u2.phrase_type_id END AS phrase_type_id,
                 CASE WHEN (u2.excluded IS NULL) THEN t2.excluded ELSE u2.excluded END AS excluded,
                  t2.values AS values2";
        $sql_wrd2_from = ' words t2 LEFT JOIN user_words u2 ON u2.word_id = t2.word_id 
                                                       AND u2.user_id = 1 ';
        $sql_wrd2 = sql_db::LNK_TBL . '.from_phrase_id = t2.word_id';
        $created_sql = "SELECT l.triple_id,
                       l.from_phrase_id,
                       l.verb_id,
                       l.to_phrase_id,
                       l.description,
                       l.name,
                       v.verb_id,
                       v.code_id,
                       v.verb_name,
                       v.name_plural,
                       v.name_reverse,
                       v.name_plural_reverse,
                       v.formula_name,
                       v.description,
                       " . $db_con->get_usr_field(fields::FLD_EXCLUDED, 'l', 'ul', sql_db::FLD_FORMAT_VAL) . ",
                       " . $sql_wrd1_fields . "
                       " . $sql_wrd2_fields . "
                  FROM triples l
             LEFT JOIN user_triples ul ON ul.triple_id = l.triple_id 
                                        AND ul.user_id = 1,
                       verbs v, 
                       " . $sql_wrd1_from . "
                       " . $sql_wrd2_from . "
                 WHERE l.verb_id = v.verb_id 
                       " . $sql_wrd1 . "
                   AND " . $sql_wrd2 . " 
                   AND " . $sql_where . "
                       " . $sql_type . " 
              ORDER BY l.verb_id, word_name;";
        $test_name = 'phrase load word link query by ...';
        $t->assert_sql_and_update('word_link_list_no_group', sql_db::POSTGRES, $created_sql, $test_name);

        // the general phrase list query (as created in phrase->sql_list)
        $db_con->db_type = sql_db::POSTGRES;
        $sql_words = 'SELECT DISTINCT w.word_id AS id, 
                                  ' . $db_con->get_usr_field("word_name", "w", "u", sql_db::FLD_FORMAT_TEXT, "phrase_name") . ',
                                  ' . $db_con->get_usr_field("excluded", "w", "u", sql_db::FLD_FORMAT_BOOL) . '
                             FROM words w   
                        LEFT JOIN user_words u ON u.word_id = w.word_id 
                                              AND u.user_id = 3 ';
        $sql_triples = 'SELECT DISTINCT l.triple_id * -1 AS id, 
                                    ' . $db_con->get_usr_field("name", "l", "u", sql_db::FLD_FORMAT_TEXT, "phrase_name") . ',
                                    ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                               FROM triples l
                          LEFT JOIN user_triples u ON u.triple_id = l.triple_id 
                                                     AND u.user_id = 3 ';
        $sql_avoid_code_check_prefix = "SELECT";
        $created_sql = $sql_avoid_code_check_prefix . " DISTINCT id, phrase_name
              FROM ( " . $sql_words . " UNION " . $sql_triples . " ) AS p
             WHERE excluded = 0
          ORDER BY p.phrase_name;";
        $test_name = 'general phrase list query';
        $t->assert_sql_and_update('phrase_list_general', sql_db::POSTGRES, $created_sql, $test_name);

        // the general phrase list query by type (as created in phrase->sql_list)
        $db_con->db_type = sql_db::POSTGRES;
        $sql_where_exclude = 'excluded = 0';
        $sql_field_names = 'id, phrase_name, excluded';
        $sql_wrd_all = 'SELECT from_phrase_id AS id FROM (
                                        SELECT DISTINCT
                                               l.from_phrase_id,    
                                               ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                                          FROM triples l
                                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id 
                                                                AND u.user_id = 3
                                         WHERE l.to_phrase_id = 2
                                           AND l.verb_id = 2 ) AS a 
                                         WHERE ' . $sql_where_exclude . ' ';
        $sql_wrd_other = 'SELECT from_phrase_id FROM (
                                        SELECT DISTINCT
                                               l.from_phrase_id,    
                                               ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                                          FROM triples l
                                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id 
                                                                AND u.user_id = 3
                                         WHERE l.to_phrase_id <> 2
                                           AND l.verb_id = 2
                                           AND l.from_phrase_id IN (' . $sql_wrd_all . ') ) AS o 
                                         WHERE ' . $sql_where_exclude . ' ';
        $sql_words = 'SELECT DISTINCT ' . $sql_field_names . ' FROM (
                      SELECT DISTINCT
                             w.word_id AS id, 
                             ' . $db_con->get_usr_field("word_name", "w", "u", sql_db::FLD_FORMAT_TEXT, "phrase_name") . ',
                             ' . $db_con->get_usr_field("excluded", "w", "u", sql_db::FLD_FORMAT_BOOL) . '
                        FROM ( ' . $sql_wrd_all . ' ) a, words w
                   LEFT JOIN user_words u ON u.word_id = w.word_id 
                                         AND u.user_id = 3
                       WHERE w.word_id NOT IN ( ' . $sql_wrd_other . ' )                                        
                         AND w.word_id = a.id ) AS w 
                       WHERE ' . $sql_where_exclude . ' ';
        $sql_triples = 'SELECT DISTINCT ' . $sql_field_names . ' FROM (
                        SELECT DISTINCT
                               l.triple_id * -1 AS id, 
                               ' . $db_con->get_usr_field("name", "l", "u", sql_db::FLD_FORMAT_TEXT, "phrase_name") . ',
                               ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                          FROM triples l
                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id 
                                                AND u.user_id = 3
                         WHERE l.from_phrase_id IN ( ' . $sql_wrd_other . ')                                        
                           AND l.verb_id = 2
                           AND l.to_phrase_id = 2 ) AS t 
                         WHERE ' . $sql_where_exclude . ' ';
        $sql_avoid_code_check_prefix = "SELECT";
        $created_sql = $sql_avoid_code_check_prefix . " DISTINCT id, phrase_name
              FROM ( " . $sql_words . " UNION " . $sql_triples . " ) AS p
             WHERE excluded = 0
          ORDER BY p.phrase_name;";
        $test_name = 'general phrase list query by type';
        $t->assert_sql_and_update('phrase_list_general_by_type', sql_db::POSTGRES, $created_sql, $test_name);


        $t->subheader($ts . 'user sandbox sql creation');

        // init
        $t->name = '_sandbox->';
        $t->resource_path = 'db/sandbox/';

        // the word changer query (used in _sandbox->changer_sql)
        $wrd = new word($t->usr1);
        $wrd->id = 1;
        $sc = $db_con->sql_creator();
        $sc->db_type = sql_db::POSTGRES;
        $qp = $wrd->load_sql_changer($sc);
        $t->assert_qp($qp, $sc->db_type);

        // ... and for MySQL
        $sc->db_type = sql_db::MYSQL;
        $qp = $wrd->load_sql_changer($sc);
        $t->assert_qp($qp, $sc->db_type);

        // ... and the word changer ex owner query (used in _sandbox->changer_sql)
        $wrd->set_owner_id(2);
        $sc->db_type = sql_db::POSTGRES;
        $qp = $wrd->load_sql_changer($sc);
        $t->assert_qp($qp, $sc->db_type);

        // ... and for MySQL
        $sc->db_type = sql_db::MYSQL;
        $qp = $wrd->load_sql_changer($sc);
        $t->assert_qp($qp, $sc->db_type);

        // the owner is the user of the standard row, so a change of the owner is a change of the user
        $test_name = 'the standard row of a word with another owner is updated';
        $wrd = $t_wrd->word();
        $wrd_owned = clone $wrd;
        $wrd_owned->set_user($t->usr2);
        $msg_adm = new user_message($t->usr_admin);
        foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
            $sc->reset($db_type);
            $qp = $wrd_owned->sql_update_standard($sc, $wrd, $msg_adm);
            if ($t->assert_true($test_name, $qp != null)) {
                $t->assert_qp($qp, $sc->db_type);
            }
        }
        $test_name = 'the log of the new owner names the admin who has requested the change';
        $log_usr_id = $qp?->par[0] ?? null;
        $t->assert($test_name, $log_usr_id, $t->usr_admin->id());
        // negative: a normal change is still logged with the user of the changed object
        $test_name = '... but the log of another change has no separate requesting user';
        $wrd_chg = clone $wrd;
        $wrd_chg->set_description(word_names::PI_COM);
        $sc->reset(sql_db::POSTGRES);
        $qp = $wrd_chg->sql_update_standard($sc, $wrd, $msg_adm);
        $qp_sql = $qp?->sql ?? '';
        $t->assert_text_contains($test_name, $qp_sql, sql::PAR_PREFIX . user_db::FLD_ID);
        $t->assert_text_not_contains($test_name, $qp_sql, sql::FLD_LOG_REQ_USER);
        // negative: the audit trail is never written without the requesting user
        $test_name = 'without a requesting user the owner is not changed';
        $msg_no_usr = new user_message(); // without user to check the refusal
        $qp = $wrd_owned->sql_update_standard($sc, $wrd, $msg_no_usr);
        $qp_sql = $qp?->sql;
        $t->assert_null($test_name, $qp_sql);
        $test_name = '... which is reported to the user';
        $is_ok = $msg_no_usr->is_ok();
        $t->assert_false($test_name, $is_ok);
        $test_name = 'the standard row of an unchanged word is not updated';
        $qp = $wrd->sql_update_standard($sc, clone $wrd, $msg);
        $qp_sql = $qp?->sql;
        $t->assert_null($test_name, $qp_sql);
        $msg->reset();
    }

    /**
     * unit_test for prg_version_is_newer
     */
    function prg_version_is_newer_test(test_cleanup $t): void
    {
        $lib = new library();
        $result = $lib->dsp_bool($lib->prg_version_is_newer('0.0.1'));
        $target = 'false';
        $t->assert('prg_version 0.0.1 is newer than ' . def::PRG_VERSION, $result, $target);
        $result = $lib->dsp_bool($lib->prg_version_is_newer(def::PRG_VERSION));
        $target = 'false';
        $t->assert('prg_version ' . def::PRG_VERSION . ' is newer than ' . def::PRG_VERSION, $result, $target);
        $result = $lib->dsp_bool($lib->prg_version_is_newer(def::NEXT_VERSION));
        $target = 'true';
        $t->assert('prg_version ' . def::NEXT_VERSION . ' is newer than ' . def::PRG_VERSION, $result, $target);
        $result = $lib->dsp_bool($lib->prg_version_is_newer('0.1.0', '0.0.9'));
        $target = 'true';
        $t->assert('prg_version 0.1.0 is newer than 0.0.9', $result, $target);
        $result = $lib->dsp_bool($lib->prg_version_is_newer('0.2.3', '1.1.1'));
        $target = 'false';
        $t->assert('prg_version 0.2.3 is newer than 1.1.1', $result, $target);
        // a missing build number is the same as a build number of zero
        $result = $lib->dsp_bool($lib->prg_version_is_newer('0.0.3.0', '0.0.3'));
        $target = 'false';
        $t->assert('prg_version 0.0.3.0 is newer than 0.0.3', $result, $target);
        $result = $lib->dsp_bool($lib->prg_version_is_newer('0.0.3', '0.0.3.0'));
        $target = 'false';
        $t->assert('prg_version 0.0.3 is newer than 0.0.3.0', $result, $target);
        $result = $lib->dsp_bool($lib->prg_version_is_newer('0.0.3.1', '0.0.3'));
        $target = 'true';
        $t->assert('prg_version 0.0.3.1 is newer than 0.0.3', $result, $target);
        $result = $lib->dsp_bool($lib->prg_version_is_newer('0.0.3', '0.0.3.1'));
        $target = 'false';
        $t->assert('prg_version 0.0.3 is newer than 0.0.3.1', $result, $target);
    }
}