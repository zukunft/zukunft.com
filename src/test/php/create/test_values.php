<?php

/*

    test/create/test_values.php - create the test value objects
    ---------------------------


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

namespace Zukunft\ZukunftCom\test\php\create;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_geo.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_VALUE . 'value_text.php';
include_once paths::MODEL_VALUE . 'value_time.php';
include_once paths::MODEL_VALUE . 'value_time_series.php';
include_once paths::MODEL_VALUE . 'value_ts_data.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED_CONST . 'groups.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'values.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_HELPER . 'Config.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once paths::SHARED . 'url_var.php';
include_once html_paths::HELPER . 'config.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value.php';
include_once html_paths::VALUE . 'value_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::UTILS . 'test_cleanup.php';
include_once test_paths::UTILS . 'test_lib.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\cfg\value\value_ts_data;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\config as config_ui;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\value\value as value_ui;
use Zukunft\ZukunftCom\main\php\web\value\value_list as value_list_ui;
use Zukunft\ZukunftCom\test\php\utils\test_lib;
use DateTime;

class test_values extends test_objects
{

    // a potential loss of poverty in trillion EUR that usr1 enters via the calculator, bigger than every loss of the
    // ranking, so that poverty moves to the first row of the table of usr1
    const float POVERTY_LOSS_CHANGED = 40;

    /*
     * cleanup
     */

    /**
     * delete any remaining test words for a clean test start
     */
    function cleanup(string $ts): void
    {
        // the test values are numbers, so the numeric value class is used, because the table
        // name is derived from the class and the base class has no table (value_bases_main)
        parent::cleanup_objects($ts, values::TEST_VALUES, new value($this->env->usr1));
    }


    /*
     * unit
     */

    function value(user_message $msg): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    /**
     * the standard test value with the description of its group, which is the description of the value
     * @return value the test value with the group description groups::TN_READ_COM
     */
    function value_with_description(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_filled();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    /**
     * @return value the test value whose description also has a German translation e.g. as imported
     */
    function value_translated(): value
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->description = groups::TN_READ_COM . ' ' . languages::TRANSLATE;
        $val = $this->value_with_description();
        $val->grp()->trl_lst = new translation_list();
        $val->grp()->trl_lst->add($trl);
        return $val;
    }

    /**
     * the standard test value but with a non-default (admin) protection so that the
     * frontend value title shows the protection in its subtitle, mirroring the word
     * @return value the test value with admin protection set
     */
    function value_protected(user_message $msg): value
    {
        global $sys;
        $val = $this->value($msg);
        $val->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $val;
    }

    /**
     * @return value_ui the standard test value with the source and the time of the last update
     *                  as the api sends them for a page request, so that the source link and
     *                  the last update line of the value default page can be tested
     */
    function value_page_ui(user_message $msg): value_ui
    {
        $t_src = new test_sources($this->env);
        $val = $this->value($msg);
        $val->set_source($t_src->source_reserved());
        $val->set_last_update(new DateTime(test_const::DUMMY_DATETIME));
        return new value_ui($val->api_json([api_types::INCL_RELATED, api_types::TEST_MODE], $msg));
    }

    /**
     * @param user_message $msg with the requesting user, because only the owner gets the name of the not public source
     * @return value_ui the standard test value with the source that test_sources::source_list_ui
     *                  offers, so that the source selector of the value form can preselect it
     *                  (the page value uses the reserved source, which is not in that list)
     */
    function value_form_ui(user_message $msg): value_ui
    {
        $t_src = new test_sources($this->env);
        $val = $this->value($msg);
        $src = $t_src->source_filled_included();
        $src->set_owner_id($this->env->usr1->id());
        $val->set_source($src);
        return new value_ui($val->api_json([api_types::INCL_RELATED, api_types::TEST_MODE], $msg, $msg->usr));
    }

    /**
     * @return value_ui the pi value as the api sends it for a page request, with the other
     *                  mathematical constants as the similar values and with the results that
     *                  use it, so that the similar values and the results column of the value
     *                  default page can be tested; pi is not part of its own similar values,
     *                  like value::load_values_similar removes it
     */
    function value_page_related_ui(user_message $msg): value_ui
    {
        $t_res = new test_results($this->env);
        $val = $this->value_pi();
        $similar = $this->value_list_math();
        $similar->remove($val);
        $val->values_similar = $similar;
        $val->results_related = $t_res->result_list();
        return new value_ui($val->api_json([api_types::INCL_RELATED, api_types::TEST_MODE], $msg));
    }

    /**
     * @return value_ui the standard test value as sent for its page with one result whose formula is known,
     *                  so that the value detail page can name the formulas that use the value
     */
    function value_page_formula_ui(user_message $msg): value_ui
    {
        $t_res = new test_results($this->env);
        $val = $this->value_pi();
        $res_lst = new result_list($this->env->usr1);
        $res_lst->add($t_res->result_main_max());
        $val->results_related = $res_lst;
        return new value_ui($val->api_json([api_types::INCL_RELATED, api_types::TEST_MODE], $msg));
    }

    /**
     * @return value_ui the standard test value whose source is known by its id only, which is the
     *                  state of a value built from a url (see value::set_source_id), used to test
     *                  that the value page names such a source from the frontend cache
     */
    function value_source_by_id_ui(user_message $msg): value_ui
    {
        $val_ui = new value_ui($this->value($msg)->api_json([api_types::INCL_PHRASES], $msg));
        $val_ui->set_source_id(sources::BFS_ID);
        return $val_ui;
    }

    function value_incomplete(user_message $msg): value
    {
        $t_grp = new test_groups($this->env);
        $val = $this->value($msg);
        $val->set_grp($t_grp->group_incomplete());
        return $val;
    }

    function value_pi(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_pi_symbol();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    /**
     * @return value the pi number value as keyed in the seeded database by the "Pi (math)" triple
     */
    function value_pi_math(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_pi_math();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    function value_e(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_e();
        return new value($this->env->usr1, round(values::E, 13), $grp);
    }

    function time_value(): value_time
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_pod_launch();
        return new value_time($this->env->usr1, new DateTime(values::TIME), $grp);
    }

    function text_value(): value_text
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_pod_url();
        return new value_text($this->env->usr1, values::TEXT, $grp);
    }

    function text_value_prime(): value_text
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_prime_4();
        return new value_text($this->env->usr1, values::TEXT, $grp);
    }

    function geo_value(): value_geo
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_pod_point();
        return new value_geo($this->env->usr1, values::GEO, $grp);
    }

    /**
     * @return value test that the number zero is written to the database
     */
    function value_zero(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group();
        return new value($this->env->usr1, values::SAMPLE_ZERO, $grp);
    }

    /**
     * @return value with more than one prime phrase
     */
    function value_prime_3(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_prime_3();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    /**
     * @return value of the four phrases of Zurich, inhabitants, 2019 and million, which is no prime value,
     *         because none of its phrase ids is at most group_id::FIRST_SLOT_MAX
     */
    function value_prime_max(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_prime_max();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    /**
     * @return value with the maximal number of prime phrases, saved in the prime table of four phrases
     */
    function value_prime_4(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_prime_4();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    /**
     * @return value with the share type set
     */
    function value_shared(value $val): value
    {
        global $sys;
        $val_upd = clone $val;
        $val_upd->set_share_id($sys->typ_lst->shr_typ->id(share_types::GROUP));
        return $val_upd;
    }

    function value_add(phrase $phr): value
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $lst = new phrase_list($this->env->usr1);
        $lst->add($phr);
        $grp = $lst->get_grp_id($msg, false);
        return new value($this->env->usr1, values::SAMPLE_FLOAT, $grp);
    }

    /**
     * @return value with a factor phrase, so that the number is shown as e.g. "123.46 x" with the
     *               factor as the symbol behind it instead of naming it (see phrase_types::FACTOR)
     */
    function value_factor(): value
    {
        $t_wrd = new test_words($this->env);
        return $this->value_for_phrases([
            $t_wrd->word()->phrase(),
            $t_wrd->word_factor()->phrase()]);
    }

    /**
     * @return value in million EUR, so that the number is expected to be shown as e.g.
     *               "123.46 mio €" with the symbols of the scaling and of the unit behind it
     */
    function value_mio_eur(): value
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        return $this->value_for_phrases([
            $t_wrd->word()->phrase(),
            $t_wrd->word_assumed()->phrase(),
            $t_trp->variance_high()->phrase(),
            $t_wrd->word_million()->phrase(),
            $t_wrd->word_eur()->phrase()]);
    }

    /**
     * @return value in the percent unit share (ratio), which a field shows with its symbol "share"
     */
    function value_share(): value
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        return $this->value_for_phrases([
            $t_wrd->word()->phrase(),
            $t_trp->share_ratio()->phrase()]);
    }

    /**
     * @param phrase[] $phrases the phrases that should build the group of the value
     * @param float $number the number assigned to the value (a sample number by default)
     * @return value with the given number assigned to the group of the given phrases
     */
    function value_for_phrases(array $phrases, float $number = values::SAMPLE_FLOAT): value
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $lst = new phrase_list($this->env->usr1);
        foreach ($phrases as $phr) {
            $lst->add($phr);
        }
        $grp = $lst->get_grp_id($msg, false);
        return new value($this->env->usr1, $number, $grp);
    }

    /**
     * the url of the empty add value form, mirroring test_words::word_new_url, so that the value
     * workflow tests open the add value views from a factory object (see docs/llm/testing.md)
     *
     * @return array the url var keyed array of a value that has no phrase and no number yet
     */
    static function value_new_url(): array
    {
        return [url_var::ID => 0];
    }

    /**
     * the system configuration with only the permission that decides
     * if a user without login (an ip user) can change data in the database
     * the yaml true of config.yaml is imported as one and the yaml false as zero
     *
     * @param bool $permitted true if an ip user is allowed to change data in the database
     * @return config_numbers the pod configuration with the ip user database change permission set
     */
    function config_ip_user_change(bool $permitted): config_numbers
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $grp = $t_phr->phrase_list_ip_user_change()->get_grp_id($msg, false);
        $val = new value($this->env->usr1, (float)$permitted, $grp);
        $cfg = new config_numbers($this->env->usr1);
        // the config phrases have no database id, so the group id of the value is empty
        // and add() would skip the value, because it adds only objects with an id
        $cfg->set_lst([$val]);
        return $cfg;
    }

    /**
     * @param array $names the phrase names of the database cache switch e.g. a config_numbers::CACHE_ALLOWED_NAMES row
     * @param bool $allowed true if the cache switch should permit the cache usage
     * @return config_numbers a pod configuration with the given database cache switch
     */
    function config_cache_switch(array $names, bool $allowed): config_numbers
    {
        $cfg = new config_numbers($this->env->usr1);
        // the config phrases have no database id, so the group id of the value is empty
        // and add() would skip the value, because it adds only objects with an id
        $cfg->set_lst([$this->config_switch_value($names, $allowed)]);
        return $cfg;
    }

    /**
     * @param array $names the complete phrase set of the config switch e.g. a config_numbers::CACHE_ALLOWED_NAMES row
     * @param bool $allowed true if the switch is on
     * @return value the config value of the switch with its phrases e.g. to check who can change it
     */
    function config_switch_value(array $names, bool $allowed): value
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $grp = $t_phr->list_cache_switch($names)->get_grp_id($msg, false);
        return new value($this->env->usr1, (float)$allowed, $grp);
    }

    /**
     * the values that the import of the part of the start page of config.yaml creates, the last one first, because the
     * database gives them in any order
     *
     * @param array $startup the part "startup" of config.yaml
     * @return array the text values with their phrases, where each phrase name has the same id in every value
     */
    function startup_values(array $startup): array
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_wrd = new test_words($this->env);
        $entries = $this->startup_entries($startup, triples::CONFIG_STARTUP_PATH);
        $key_names = array_unique(array_merge(...array_column($entries, 0)));
        $key_ids = array_flip(array_values($key_names));
        $result = [];
        foreach (array_reverse($entries) as [$names, $text]) {
            $phr_lst = new phrase_list($this->env->usr1);
            foreach ($names as $name) {
                $id = test_words::CONFIG_KEY_ID_OFFSET + $key_ids[$name];
                $phr_lst->add_by_name_direct($t_wrd->word_config_key($name, $id)->phrase(), $msg);
            }
            $grp = $phr_lst->get_grp_id($msg, false);
            $result[] = new value_text($this->env->usr1, $text, $grp);
        }
        return $result;
    }

    /**
     * @param array $part a part of config.yaml
     * @param array $path the config.yaml keys above the part
     * @return array the key path and the text of each value of the part, without the empty texts, which are not imported
     */
    private function startup_entries(array $part, array $path): array
    {
        $result = [];
        unset($part[words::TOOLTIP_COMMENT]);
        foreach ($part as $key => $entry) {
            if ($key == words::SYS_CONF_VALUE) {
                $result[] = [$path, $entry];
            } elseif (is_array($entry)) {
                $result = array_merge($result, $this->startup_entries($entry, [...$path, $key]));
            } elseif ($entry != '') {
                $result[] = [[...$path, $key], $entry];
            }
        }
        return $result;
    }

    /**
     * a pod configuration with several switches set to false, e.g. to switch off the symbols and
     * the aliases of a value selection at once (mirrors config_cache_switch for one switch)
     *
     * @param array $names_lst the phrase name lists of the switches, each leaf first
     * @return config_numbers the pod configuration with every given switch set to false
     */
    function config_switches_off(array $names_lst): config_numbers
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $val_lst = [];
        foreach ($names_lst as $names) {
            $grp = $t_phr->list_cache_switch($names)->get_grp_id($msg, false);
            $val_lst[] = new value($this->env->usr1, (float)false, $grp);
        }
        $cfg = new config_numbers($this->env->usr1);
        // the config phrases have no database id, so the group id of the value is empty
        // and add() would skip the value, because it adds only objects with an id
        $cfg->set_lst($val_lst);
        return $cfg;
    }

    /**
     * @return config_numbers a pod configuration without any config value
     */
    function config_empty(): config_numbers
    {
        return new config_numbers($this->env->usr1);
    }

    /**
     * a value list to test the "most relevant" value list component: two year groups (2022 newest and
     * 2021, each shared by two values), a phrase group (three values sharing the phrase "ABB") and one
     * ungrouped value; see value_list::list_most_relevant and docs/llm/pending_next_launch.md
     * @return value_list with time-grouped, phrase-grouped and ungrouped values
     */
    function value_list_most_relevant(): value_list
    {
        $t_wrd = new test_words($this->env);
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $zh = $t_wrd->word_zh()->phrase();
        $bern = $t_wrd->word_bern()->phrase();
        $abb = $t_wrd->word_abb()->phrase();
        $vestas = $t_wrd->word_vestas()->phrase();
        $pi = $t_wrd->word_pi()->phrase();
        $y2021 = $t_wrd->word_2021()->phrase();
        $y2022 = $t_wrd->word_2022()->phrase();

        $lst = new value_list($this->env->usr1);
        // time group 2022 (newest, shown first): two values share the year 2022
        $lst->add($this->value_for_phrases([$inhab, $zh, $y2022], 434008));
        $lst->add($this->value_for_phrases([$inhab, $bern, $y2022], 134591));
        // time group 2021: two values share the year 2021
        $lst->add($this->value_for_phrases([$inhab, $zh, $y2021], 421878));
        $lst->add($this->value_for_phrases([$inhab, $bern, $y2021], 133883));
        // phrase group "ABB": three values share the phrase ABB (no time)
        $lst->add($this->value_for_phrases([$abb, $zh], 12.3));
        $lst->add($this->value_for_phrases([$abb, $bern], 4.5));
        $lst->add($this->value_for_phrases([$abb, $vestas], 6.7));
        // one ungrouped value shown below by impact
        $lst->add($this->value_for_phrases([$pi], 3.1415));
        return $lst;
    }

    /**
     * @return value_list_ui the frontend "most relevant" test value list
     */
    function value_list_most_relevant_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_most_relevant(), [api_types::INCL_PHRASES]);
    }

    /**
     * a value list that groups into many small time groups: two values per year over seven years,
     * so that no single group reaches the value list limit but the page total does
     * e.g. to test that the total number of shown values is limited however the values are grouped
     *
     * @return value_list with more values in many small groups than the value list limit
     */
    function value_list_many_year_groups(): value_list
    {
        $t_wrd = new test_words($this->env);
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $zh = $t_wrd->word_zh()->phrase();
        $bern = $t_wrd->word_bern()->phrase();
        $years = [
            $t_wrd->word_2019(), $t_wrd->word_2020(), $t_wrd->word_2021(), $t_wrd->word_2022(),
            $t_wrd->word_2023(), $t_wrd->word_2024(), $t_wrd->word_2025()
        ];

        $lst = new value_list($this->env->usr1);
        $number = 400000;
        foreach ($years as $yr) {
            $lst->add($this->value_for_phrases([$inhab, $zh, $yr->phrase()], $number));
            $number++;
            $lst->add($this->value_for_phrases([$inhab, $bern, $yr->phrase()], $number));
            $number++;
        }
        return $lst;
    }

    /**
     * @return value_list_ui the frontend value list with many small year groups
     */
    function value_list_many_year_groups_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_many_year_groups(), [api_types::INCL_PHRASES]);
    }

    /**
     * a value list where all values share one phrase, so that they form a single group with more
     * members than the configured value list limit e.g. to test that a group is shortened
     * each value has its own year, so that the values are grouped by the shared phrase
     * and not by the time word
     *
     * @return value_list with more values in one group than the value list limit
     */
    function value_list_large_group(): value_list
    {
        $t_wrd = new test_words($this->env);
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $zh = $t_wrd->word_zh()->phrase();
        $years = [
            $t_wrd->word_2019(), $t_wrd->word_2020(), $t_wrd->word_2021(), $t_wrd->word_2022(),
            $t_wrd->word_2023(), $t_wrd->word_2024(), $t_wrd->word_2025(), $t_wrd->word_2026()
        ];

        $lst = new value_list($this->env->usr1);
        $number = 400000;
        foreach ($years as $yr) {
            $lst->add($this->value_for_phrases([$inhab, $zh, $yr->phrase()], $number));
            $number++;
        }
        return $lst;
    }

    /**
     * @return value_list_ui the frontend value list with one group above the value list limit
     */
    function value_list_large_group_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_large_group(), [api_types::INCL_PHRASES]);
    }

    /**
     * @return value with the maximal number of prime phrase
     */
    function value_main(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_main_max();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    function value_16(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_16();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }

    function value_16_filled(): value
    {
        global $sys;
        $t_src = new test_sources($this->env);
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_16();
        $val = new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
        $val->set_source($t_src->source_reserved());
        $val->exclude();
        $val->set_share_id($sys->typ_lst->shr_typ->id(share_types::GROUP));
        $val->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::USER));
        return $val;
    }

    function value_17_plus(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_17_plus();
        return new value($this->env->usr1, round(values::PI_LONG, 13), $grp);
    }


    /*
     * si units
     */

    function transition_cs_133(): value
    {
        $t_grp = new test_groups($this->env);
        $t_src = new test_sources($this->env);
        $grp = $t_grp->transition_cs_133();
        $val = new value($this->env->usr1, round(values::TRANSITION_OF_CS, 13), $grp);
        $val->set_source($t_src->source_reserved());
        return $val;
    }

    function light_speed(): value
    {
        $t_grp = new test_groups($this->env);
        $t_src = new test_sources($this->env);
        $grp = $t_grp->group_speed_of_light();
        $val = new value($this->env->usr1, round(values::SPEED_OF_LIGHT, 13), $grp);
        $val->set_source($t_src->source_reserved());
        return $val;
    }

    function light_speed_with_two_units(): value
    {
        $t_grp = new test_groups($this->env);
        $t_src = new test_sources($this->env);
        $grp = $t_grp->group_speed_of_light_with_two_units();
        $val = new value($this->env->usr1, round(values::SPEED_OF_LIGHT, 13), $grp);
        $val->set_source($t_src->source_reserved());
        return $val;
    }

    /**
     * @return value with the inhabitants of the city of zurich
     */
    function people_zh(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_zh_2019();
        return new value($this->env->usr1, values::CITY_ZH_INHABITANTS_2019, $grp);
    }

    /**
     * @return value the inhabitants of the canton Zurich scaled with the symbol word "mio",
     *               so that the symbol tooltip of the related word "million" can be tested
     */
    function people_zh_canton_mio_symbol(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_canton_mio_symbol();
        return new value($this->env->usr1, values::CANTON_ZH_INHABITANTS_2020_IN_MIO, $grp);
    }

    function people_zh_canton_mio_symbol_ui(): value_ui
    {
        $tl = new test_lib();
        return $tl->ui_value($this->people_zh_canton_mio_symbol());
    }

    /**
     * @return value with the inhabitants of the canton of zurich
     */
    function people_zh_canton_mio(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_canton();
        return new value($this->env->usr1, values::CANTON_ZH_INHABITANTS_2020_IN_MIO, $grp);
    }

    /**
     * @return value_ui the empty value that the value add view starts with, e.g. to test the phrase preset
     */
    function value_add_ui(): value_ui
    {
        return new value_ui();
    }

    function people_zh_canton_mio_ui(): value_ui
    {
        $tl = new test_lib();
        return $tl->ui_value($this->people_zh_canton_mio());
    }

    /**
     * @return value with the inhabitants of Switzerland
     */
    function value_ch(): value
    {
        $t_grp = new test_groups($this->env);
        $grp = $t_grp->group_ch();
        return new value($this->env->usr1, values::CH_INHABITANTS_2019_IN_MIO, $grp);
    }

    /**
     * @return value_ui the inhabitants of Switzerland for frontend unit testing e.g. as a value
     *                  of the request cache that a calculator page does not use
     */
    function value_ch_ui(): value_ui
    {
        $tl = new test_lib();
        return $tl->ui_value($this->value_ch());
    }

    /**
     * @return value with the inhabitants of Switzerland
     *               but with "million" missing the scaling type to test the scaling type check
     */
    function value_ch_unscaled(): value
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $grp = $t_phr->ch_inhabitants_in_mio_2019_unscaled()->get_grp_id($msg, false);
        return new value($this->env->usr1, values::CH_INHABITANTS_2019_IN_MIO, $grp);
    }

    /**
     * @return value_list with only a few values for first basic tests
     */
    function value_list_short(user_message $msg): value_list
    {
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value($msg));
        $lst->add($this->people_zh());
        return $lst;
    }

    /**
     * @return value_list with the standard test values
     */
    function value_list(user_message $msg): value_list
    {
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value($msg));
        $lst->add($this->people_zh());
        return $lst;
    }

    /**
     * @return value_list with all values for selection and paging tests
     */
    function value_list_all(user_message $msg): value_list
    {
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value($msg));
        $lst->add($this->people_zh());
        $lst->add($this->people_zh_canton_mio());
        $lst->add($this->value_ch());
        $lst->add($this->value_pi());
        $lst->add($this->value_e());
        $lst->add($this->transition_cs_133());
        $lst->add($this->light_speed());
        return $lst;
    }

    // TODO Prio 1 easy: move all test object creation to this class
    function value_list_math(): value_list
    {
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_pi());
        $lst->add($this->value_e());
        return $lst;
    }

    /**
     * @return value_list with only the pi value e.g. to test that a single value is not exported as a list
     */
    function list_pi(): value_list
    {
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_pi());
        return $lst;
    }

    /**
     * @return value_list with the test values for the word zurich
     */
    function value_list_zh(): value_list
    {
        $val_lst = new value_list($this->env->usr1);
        $val_lst->add($this->people_zh());
        $val_lst->add($this->people_zh_canton_mio());
        $val_lst->add($this->value_ch());
        return $val_lst;
    }

    // TODO Prio 1 easy: rename a _dsp functions and object to _ui
    function value_list_ui(user_message $msg): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list($msg), [api_types::INCL_PHRASES]);
    }

    function value_list_zh_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_zh(), [api_types::INCL_PHRASES]);
    }

    /**
     * the inhabitants of the city of Zurich as a measured value with the phrases of the result of
     * test_results::result_list_zh_city_ui, so that both have the same phrase group and id
     *
     * @param float $number the measured number, which may differ from the result on purpose
     * @return value_list_ui the frontend list with the one value
     */
    function value_list_zh_city_ui(float $number): value_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([
            $t_trp->zh_city()->phrase(),
            $t_wrd->word_inhabitant()->phrase()
        ], $number));
        return new test_lib()->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the potential loss and the potential gain of every global problem of solution_prio.json,
     * so that the start page table of the global issues can be tested with the data that the
     * import creates: per problem the loss in trillion EUR and the gain of its solution in
     * billion HTP, the eight problems whose numbers are an estimate marked with "assumed"
     *
     * @return value_list the cost and gain values of the global problems as defined in
     *         solution_prio.json, e.g. to test the start page table of the global issues
     */
    function value_list_solution_prio(): value_list
    {
        return $this->value_list_of_rows($this->solution_prio_rows());
    }

    /**
     * the ranking values without the first problem, so that a test can show that row from the
     * results instead (see test_results::result_list_solution_prio_first_row)
     *
     * @return value_list the cost and gain values of every global problem but the first
     */
    function value_list_solution_prio_other_rows(): value_list
    {
        return $this->value_list_of_rows(array_slice($this->solution_prio_rows(), 1));
    }

    /**
     * the values of the start page whose first problem is shown from its results like in the
     * database (see test_results::result_list_solution_prio_first_row_calc_ui): the other ranking
     * rows and the two inputs of the formula "annual damage in money" of the first problem, the
     * world GDP and the annual share of it that global warming costs: 105 * 30 % = 31.5
     *
     * @return value_list_ui the frontend values of the start page with the inputs of the first loss
     */
    function value_list_solution_prio_page_ui(): value_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio_other_rows();
        $lst->add($this->value_for_phrases([
            $t_wrd->word_world()->phrase(),
            $t_wrd->word_gdp()->phrase(),
            $t_wrd->word_trillion()->phrase(),
            $t_wrd->word_eur()->phrase()
        ], 105));
        $lst->add($this->value_for_phrases([
            $t_trp->global_warming()->phrase(),
            $t_wrd->word_percent()->phrase(),
            $t_wrd->word_gdp()->phrase(),
            $t_wrd->word_annual()->phrase()
        ], 0.3));
        $tl = new test_lib();
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the frontend ranking values without the first problem
     */
    function value_list_solution_prio_other_rows_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio_other_rows(), [api_types::INCL_PHRASES]);
    }

    /**
     * per problem the phrase, the loss, the solution phrase, the gain and whether the two
     * numbers are estimated, in the order of the start page ranking
     *
     * shared with test_results, which builds the first row as results instead of values
     *
     * @return array one entry per row of the start page ranking
     */
    function solution_prio_rows(): array
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        return [
            [$t_trp->global_warming()->phrase(), 31.5, $t_trp->reduce_emissions()->phrase(), 35.2, false],
            [$t_wrd->word_populism()->phrase(), 23.8, $t_trp->avoid_wrong_decisions()->phrase(), 34.1, false],
            [$t_wrd->word_poverty()->phrase(), 20.4, $t_wrd->word_research()->phrase(), 34.1, false],
            [$t_wrd->word_health()->phrase(), 13.6, $t_wrd->word_taxes()->phrase(), 8.8, false],
            [$t_wrd->word_education()->phrase(), 9.4, $t_wrd->word_spending()->phrase(), 14.3, false],
            [$t_trp->wealth_concentration()->phrase(), 11.2, $t_trp->basic_income()->phrase(), 16, true],
            [$t_wrd->word_disinformation()->phrase(), 8, $t_trp->platform_regulation()->phrase(), 12, true],
            [$t_trp->market_power()->phrase(), 7.3, $t_trp->market_share_tax()->phrase(), 6, true],
            [$t_trp->biased_information()->phrase(), 6.5, $t_trp->delphi_method()->phrase(), 9, true],
            [$t_trp->black_box_ai()->phrase(), 4.5, $t_trp->public_ai()->phrase(), 7, true],
            [$t_trp->citizen_participation()->phrase(), 3.2, $t_trp->fluid_democracy()->phrase(), 5.5, true],
            [$t_trp->gdp_mismeasurement()->phrase(), 2.5, $t_trp->gross_domestic_usage()->phrase(), 4, true],
            [$t_trp->proprietary_software()->phrase(), 1.8, $t_trp->free_software()->phrase(), 3, true],
        ];
    }

    /**
     * the loss and the gain of each given ranking row as a value
     *
     * @param array $rows the rows of solution_prio_rows that should be built
     * @return value_list the cost and gain values of the given rows
     */
    private function value_list_of_rows(array $rows): value_list
    {
        $lst = new value_list($this->env->usr1);
        foreach ($rows as [$problem, $loss_nbr, $solution, $gain_nbr, $is_assumed]) {
            $lst->add($this->value_for_phrases(
                $this->solution_prio_loss_phrases($problem, $is_assumed), $loss_nbr));
            $lst->add($this->value_for_phrases(
                $this->solution_prio_gain_phrases($problem, $solution, $is_assumed), $gain_nbr));
        }
        return $lst;
    }

    /**
     * the phrases of the potential loss of a ranking row, shared with test_results
     *
     * @param phrase $problem the problem of the row
     * @param bool $is_assumed true if the number is an estimate and not taken from a source
     * @return array the phrases of the potential loss in trillion EUR
     */
    function solution_prio_loss_phrases(phrase $problem, bool $is_assumed): array
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $phrases = [
            $problem,
            $t_trp->potential_loss()->phrase(),
            $t_wrd->word_trillion()->phrase(),
            $t_wrd->word_eur()->phrase()
        ];
        if ($is_assumed) {
            $phrases[] = $t_wrd->word_assumed()->phrase();
        }
        return $phrases;
    }

    /**
     * the phrases of the potential gain of a ranking row, shared with test_results
     *
     * @param phrase $problem the problem of the row
     * @param phrase $solution the solution of the row
     * @param bool $is_assumed true if the number is an estimate and not taken from a source
     * @return array the phrases of the potential gain in billion HTP
     */
    function solution_prio_gain_phrases(phrase $problem, phrase $solution, bool $is_assumed): array
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $phrases = [
            $problem,
            $solution,
            $t_trp->potential_gain()->phrase(),
            $t_wrd->word_billion()->phrase(),
            $t_wrd->word_htp()->phrase()
        ];
        if ($is_assumed) {
            $phrases[] = $t_wrd->word_assumed()->phrase();
        }
        return $phrases;
    }

    /**
     * @return value_list_ui the solution_prio cost and gain values for frontend unit testing
     */
    function value_list_solution_prio_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio(), [api_types::INCL_PHRASES]);
    }

    /**
     * the ranking values as the api sends them to usr1 after usr1 has changed the potential loss of poverty via the
     * calculator; every other user still gets value_list_solution_prio_ui
     *
     * @return value_list_ui the frontend ranking values with the loss of poverty of usr1
     */
    function value_list_solution_prio_changed_loss_ui(): value_list_ui
    {
        $poverty_id = new test_words($this->env)->word_poverty()->phrase()->id();
        $rows = [];
        foreach ($this->solution_prio_rows() as [$problem, $loss_nbr, $solution, $gain_nbr, $is_assumed]) {
            if ($problem->id() == $poverty_id) {
                $loss_nbr = self::POVERTY_LOSS_CHANGED;
            }
            $rows[] = [$problem, $loss_nbr, $solution, $gain_nbr, $is_assumed];
        }
        return new test_lib()->list_to_ui($this->value_list_of_rows($rows), [api_types::INCL_PHRASES]);
    }

    /**
     * @return phrase_list_ui the phrases of the ranking values and the sides of their triples as api/phraseList sends
     *         them by their ids for a page in another language (value_list::load_lan_phrases): each with
     *         test_phrases::RENAMED_SUFFIX behind its name, but with the same id
     */
    function phrase_list_solution_prio_renamed_ui(): phrase_list_ui
    {
        // the phrases of a value list of their own, so that no other test object gets the renamed names
        $lst = $this->value_list_solution_prio_ui()->phrase_list_with_sides();
        foreach ($lst->lst() as $phr) {
            $phr->set_name($phr->name() . test_phrases::RENAMED_SUFFIX);
        }
        return $lst;
    }

    /**
     * the ranking values with the loss of the last problem in billion EUR instead of 1.8 trillion EUR, so that the
     * loss column mixes two scalings of one measure
     *
     * @return value_list_ui the frontend ranking values with one loss of another scaling
     */
    function value_list_solution_prio_mixed_scaling_ui(): value_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $tl = new test_lib();
        $lst = $this->value_list_of_rows(array_slice($this->solution_prio_rows(), 0, -1));
        $lst->add($this->value_for_phrases([
            $t_trp->proprietary_software()->phrase(),
            $t_trp->potential_loss()->phrase(),
            $t_wrd->word_billion()->phrase(),
            $t_wrd->word_eur()->phrase(),
            $t_wrd->word_assumed()->phrase()
        ], 1800));
        $lst->add($this->value_for_phrases($this->solution_prio_gain_phrases(
            $t_trp->proprietary_software()->phrase(), $t_trp->free_software()->phrase(), true), 3));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the ranking values plus the loss that the reason of the first problem causes, with the
     * phrases of solution_prio.json: the problem, the word "reason", the reason and the
     * potential loss, so that the column of the loss of the reason can be tested
     *
     * @return value_list the ranking values plus the potential loss of the climate gas emissions
     */
    function value_list_solution_prio_reason(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio();
        $lst->add($this->value_for_phrases([
            $t_trp->global_warming()->phrase(),
            $t_wrd->word_reason()->phrase(),
            $t_trp->climate_gas_emissions()->phrase(),
            $t_trp->potential_loss()->phrase(),
            $t_wrd->word_trillion()->phrase(),
            $t_wrd->word_eur()->phrase()
        ], 31.5));
        return $lst;
    }

    /**
     * @return value_list_ui the frontend ranking values plus the loss of the reason for unit testing
     */
    function value_list_solution_prio_reason_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio_reason(), [api_types::INCL_PHRASES]);
    }

    /**
     * the ranking values plus the losses of two reasons of global warming, so that the reason
     * cell names more than one reason and the reasons page has more than one row
     *
     * @return value_list the ranking values plus the loss of the climate gas emissions and of the heat mortality
     */
    function value_list_solution_prio_reasons(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio_reason();
        $lst->add($this->value_for_phrases([
            $t_trp->global_warming()->phrase(),
            $t_wrd->word_reason()->phrase(),
            $t_trp->heat_mortality()->phrase(),
            $t_trp->potential_loss()->phrase(),
            $t_wrd->word_trillion()->phrase(),
            $t_wrd->word_eur()->phrase()
        ], 0.222));
        return $lst;
    }

    /**
     * the ranking values with two reasons of global warming plus the gain of a solution of the
     * heat mortality, which is bigger than the gain of the solution of global warming, so that a
     * start page that took it into the row would show this solution instead
     *
     * @return value_list the ranking values plus the losses of two reasons and the gain of the solution of one
     */
    function value_list_solution_prio_reason_solution(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio_reasons();
        $lst->add($this->value_for_phrases([
            $t_trp->global_warming()->phrase(),
            $t_wrd->word_reason()->phrase(),
            $t_trp->heat_mortality()->phrase(),
            $t_wrd->word_research()->phrase(),
            $t_trp->potential_gain()->phrase(),
            $t_wrd->word_billion()->phrase(),
            $t_wrd->word_htp()->phrase()
        ], 50));
        return $lst;
    }

    /**
     * @return value_list_ui the frontend ranking values plus the gain of the solution of a reason for unit testing
     */
    function value_list_solution_prio_reason_solution_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio_reason_solution(), [api_types::INCL_PHRASES]);
    }

    /**
     * the ranking values with two reasons of global warming plus the gain of a solution of each
     * reason, so that the reduction of the emissions has a gain for the whole problem and a
     * smaller one for the climate gas emissions, which the solutions page must not show side by side
     *
     * @return value_list the ranking values plus the losses of two reasons and the gain of the solution of each
     */
    function value_list_global_warming_solutions(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio_reasons();
        $reason_solutions = [
            [$t_trp->climate_gas_emissions(), $t_trp->reduce_emissions(), 30],
            [$t_trp->heat_mortality(), $t_trp->climate_adaptation(), 13.31]
        ];
        foreach ($reason_solutions as [$reason, $solution, $gain]) {
            $lst->add($this->value_for_phrases([
                $t_trp->global_warming()->phrase(),
                $t_wrd->word_reason()->phrase(),
                $reason->phrase(),
                $solution->phrase(),
                $t_trp->potential_gain()->phrase(),
                $t_wrd->word_billion()->phrase(),
                $t_wrd->word_htp()->phrase()
            ], $gain));
        }
        return $lst;
    }

    /**
     * @return value_list_ui the frontend values of the solutions of global warming for unit testing
     */
    function value_list_global_warming_solutions_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_global_warming_solutions(), [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the frontend ranking values plus the losses of two reasons for unit testing
     */
    function value_list_solution_prio_reasons_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio_reasons(), [api_types::INCL_PHRASES]);
    }

    /**
     * the ranking values with a second solution of global warming, whose gain is smaller than the
     * gain of the first solution, so that the solution cell of that row names more than one
     *
     * @return value_list the ranking values plus the gain of a second solution of global warming
     */
    function value_list_solution_prio_two_solutions(): value_list
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio();
        $lst->add($this->value_for_phrases($this->solution_prio_gain_phrases(
            $t_trp->global_warming()->phrase(), $t_trp->basic_income()->phrase(), false), 5));
        return $lst;
    }

    /**
     * the ranking values with a second solution of global warming whose gain is bigger than the
     * gain of the first solution, so that the cell shows the second solution
     *
     * @return value_list the ranking values plus a bigger gain of a second solution of global warming
     */
    function value_list_solution_prio_bigger_second_solution(): value_list
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio();
        $lst->add($this->value_for_phrases($this->solution_prio_gain_phrases(
            $t_trp->global_warming()->phrase(), $t_trp->basic_income()->phrase(), false), 50));
        return $lst;
    }

    /**
     * @return value_list_ui the frontend ranking values with a bigger second solution of global warming for unit testing
     */
    function value_list_solution_prio_bigger_second_solution_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio_bigger_second_solution(), [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the frontend ranking values with two solutions of global warming for unit testing
     */
    function value_list_solution_prio_two_solutions_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio_two_solutions(), [api_types::INCL_PHRASES]);
    }

    /**
     * the ranking values with the loss of the reason, the variance of the loss of the first problem
     * and per problem a number in each minor and marginal column, so that every selection of the
     * start page sub menus shows its own columns: the main tier the reason columns, the minor
     * tier the loss in percent of the GDP and of the HTP, the initial effort and the loss
     * reduction, the full table the reward ratio, and the variance selection the bounds
     *
     * @return value_list the ranking values plus the numbers of every column tier and the variance bounds
     */
    function value_list_start_page(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio_reason();
        $loss_phr = $this->solution_prio_loss_phrases($t_trp->global_warming()->phrase(), false);
        $lst->add($this->value_for_phrases(array_merge($loss_phr, [$t_trp->variance_low()->phrase()]), 25));
        $lst->add($this->value_for_phrases(array_merge($loss_phr, [$t_trp->variance_high()->phrase()]), 40));
        $pct = $t_wrd->word_percent()->phrase();
        $loss = $t_trp->potential_loss()->phrase();
        foreach ($this->solution_prio_rows() as [$problem, $loss_nbr, , $gain_nbr, $is_assumed]) {
            // test numbers derived from the row, so that each column has a distinct number per
            // problem; a share is stored as the decimal ratio (docs/llm/json_structure.md)
            $reduction = round($gain_nbr / 100, 3);
            $effort = round($gain_nbr * 10);
            $rows = [
                [[$problem, $loss, $pct, $t_wrd->word_gdp()->phrase()], round($loss_nbr / 105, 3)],
                [[$problem, $loss, $t_trp->percent_htp()->phrase()], round($loss_nbr / 210, 3)],
                [[$problem, $t_trp->loss_reduction()->phrase(), $pct], $reduction],
                [[$problem, $t_trp->initial_effort()->phrase(), $t_trp->person_year()->phrase()], $effort],
                [[$problem, $t_trp->reward_ratio()->phrase(), $t_wrd->word_trillion()->phrase(),
                    $t_wrd->word_eur()->phrase()], round($loss_nbr * $reduction / $effort, 4)],
            ];
            foreach ($rows as [$phrases, $number]) {
                if ($is_assumed) {
                    $phrases[] = $t_wrd->word_assumed()->phrase();
                }
                $lst->add($this->value_for_phrases($phrases, $number));
            }
        }
        return $lst;
    }

    /**
     * @return value_list_ui the frontend ranking values of the start page selections for unit testing
     */
    function value_list_start_page_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_start_page(), [api_types::INCL_PHRASES]);
    }

    /**
     * the potential loss of every problem of the start page ranking without the gain, so that
     * every value carries the triple "potential loss" as a whole
     *
     * @return value_list the loss values of the ranking
     */
    function value_list_solution_prio_losses(): value_list
    {
        $lst = new value_list($this->env->usr1);
        foreach ($this->solution_prio_rows() as [$problem, $loss_nbr, , , $is_assumed]) {
            $lst->add($this->value_for_phrases(
                $this->solution_prio_loss_phrases($problem, $is_assumed), $loss_nbr));
        }
        return $lst;
    }

    /**
     * @return value_list_ui the loss values of the ranking for frontend unit testing
     */
    function value_list_solution_prio_losses_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio_losses(), [api_types::INCL_PHRASES]);
    }

    /**
     * the ranking values of the start page plus a measured figure of a problem that fits no
     * column of the ranking, e.g. the global temperature of a year, which the start page leaves
     * to the page of the problem instead of adding a row for it
     *
     * @return value_list the ranking values plus one measured value of the first problem
     */
    function value_list_solution_prio_measured(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio();
        $lst->add($this->value_for_phrases(
            [$t_trp->global_warming()->phrase(), $t_wrd->word_2024()->phrase()]));
        return $lst;
    }

    /**
     * @return value_list_ui the frontend ranking values plus the measured figure for unit testing
     */
    function value_list_solution_prio_measured_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_solution_prio_measured(), [api_types::INCL_PHRASES]);
    }

    /**
     * the ranking values of the start page plus a number of a problem whose only column is the
     * "cost" column, which is a main column, so that the simple table of the major columns
     * would show the row of that number without any number
     *
     * @return value_list the ranking values plus one number in a main column
     */
    function value_list_solution_prio_main_column(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->value_list_solution_prio();
        $lst->add($this->value_for_phrases([
            $t_trp->global_warming()->phrase(),
            $t_wrd->word_cost()->phrase(),
            $t_wrd->word_2024()->phrase()
        ]));
        return $lst;
    }

    /**
     * @return value_list_ui the frontend ranking values plus the main column number
     */
    function value_list_solution_prio_main_column_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui(
            $this->value_list_solution_prio_main_column(), [api_types::INCL_PHRASES]);
    }

    /**
     * the potential loss of global warming with the bounds of its variance and its
     * confidence and the potential gain of its solution without bounds, with the numbers of
     * solution_prio.json, so that the variance display of a value table can be tested: the bounds
     * are tagged "low" and "high", the confidence "confidence" and the loss is an estimate, so
     * it carries "assumed"
     *
     * @return value_list the centre, low and high potential loss, its confidence and the gain
     */
    function value_list_variance(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $problem = $t_trp->global_warming()->phrase();
        $potential = $t_wrd->word_potential()->phrase();
        $loss_phr = [$problem, $potential, $t_wrd->word_loss()->phrase(),
            $t_wrd->word_trillion()->phrase(), $t_wrd->word_eur()->phrase(),
            $t_wrd->word_assumed()->phrase()];
        $low_phr = array_merge($loss_phr, [$t_trp->variance_low()->phrase()]);
        $high_phr = array_merge($loss_phr, [$t_trp->variance_high()->phrase()]);
        // the confidence is a share, so it names no unit of the loss but the percent format
        $conf_phr = [$problem, $potential, $t_wrd->word_loss()->phrase(),
            $t_wrd->word_confidence()->phrase(), $t_wrd->word_percent()->phrase(),
            $t_wrd->word_assumed()->phrase()];
        $gain_phr = [$problem, $potential, $t_wrd->word_gain()->phrase(),
            $t_wrd->word_billion()->phrase(), $t_wrd->word_htp()->phrase()];
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases($loss_phr, 2.2));
        $lst->add($this->value_for_phrases($low_phr, 0.88));
        $lst->add($this->value_for_phrases($high_phr, 5.5));
        $lst->add($this->value_for_phrases($conf_phr, 0.2));
        $lst->add($this->value_for_phrases($gain_phr, 35.2));
        return $lst;
    }

    /**
     * one value per defined column of a table, so that a table with more defined columns than
     * fit on the widest screen can be tested: every defined column is shown and the tiers hide
     * them per screen size instead of a fixed number of columns
     *
     * @return value_list one value for each of the "problem", "solution", "cost", "gain" and
     *         "loss" columns, all about global warming
     */
    function value_list_defined_columns(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $problem = $t_trp->global_warming()->phrase();
        $col_phr_lst = [
            $t_wrd->word_problem()->phrase(),
            $t_wrd->solution()->phrase(),
            $t_wrd->word_cost()->phrase(),
            $t_wrd->word_gain()->phrase(),
            $t_wrd->word_loss()->phrase(),
        ];
        $lst = new value_list($this->env->usr1);
        $number = 1;
        foreach ($col_phr_lst as $col_phr) {
            $lst->add($this->value_for_phrases([$problem, $col_phr], $number));
            $number++;
        }
        return $lst;
    }

    /**
     * @return value_list_ui one value per defined column for frontend unit testing
     */
    function value_list_defined_columns_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_defined_columns(), [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the potential loss with its variance for frontend unit testing
     */
    function value_list_variance_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_variance(), [api_types::INCL_PHRASES]);
    }

    /**
     * the low and high potential loss of value_list_variance without their centre value, so that
     * a list can be tested that has bounds without a centre to show them behind
     *
     * @return value_list_ui the two bounds of the potential loss for frontend unit testing
     */
    function value_list_bounds_only_ui(): value_list_ui
    {
        $tl = new test_lib();
        $lst = new value_list($this->env->usr1);
        foreach ($this->value_list_variance()->lst() as $val) {
            if ($this->is_variance_bound($val)) {
                $lst->add($val);
            }
        }
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @param value $val the value to check
     * @return bool true if the value is tagged as the low or high bound of a variance
     */
    private function is_variance_bound(value $val): bool
    {
        return array_intersect($val->grp()->phrase_list()->names(), triples::VARIANCE_BOUNDS) != [];
    }

    /**
     * the potential loss of global warming in two units, with the numbers of solution_prio.json and values.json:
     * the absolute loss in trillion EUR and the loss as a share of the global happy time points,
     * so that a table with one column per unit can be tested
     *
     * @return value_list the potential loss in trillion EUR and in percent HTP
     */
    function value_list_two_units(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $problem = $t_trp->global_warming()->phrase();
        $potential = $t_wrd->word_potential()->phrase();
        $loss = $t_wrd->word_loss()->phrase();
        $eur_phr = [$problem, $potential, $loss, $t_wrd->word_trillion()->phrase(),
            $t_wrd->word_eur()->phrase(), $t_wrd->word_assumed()->phrase()];
        $htp_phr = [$problem, $potential, $loss, $t_trp->percent_htp()->phrase()];
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases($eur_phr, 2.2));
        $lst->add($this->value_for_phrases($htp_phr, -0.37));
        return $lst;
    }

    /**
     * @return value_list_ui the potential loss in two units for frontend unit testing
     */
    function value_list_two_units_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_two_units(), [api_types::INCL_PHRASES]);
    }

    /**
     * the potential loss like on the start page: in trillion EUR for two problems and in HTP only
     * for global warming but with the biggest number, so that the unit of most values must lead
     *
     * @return value_list the potential loss in trillion EUR of two problems and in HTP of one
     */
    function value_list_unit_majority(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $potential = $t_wrd->word_potential()->phrase();
        $loss = $t_wrd->word_loss()->phrase();
        $trillion = $t_wrd->word_trillion()->phrase();
        $eur = $t_wrd->word_eur()->phrase();
        $gw = $t_trp->global_warming()->phrase();
        $populism = $t_wrd->word_populism()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$gw, $potential, $loss, $t_wrd->word_htp()->phrase()], 31.5));
        $lst->add($this->value_for_phrases([$gw, $potential, $loss, $trillion, $eur], 2.2));
        $lst->add($this->value_for_phrases([$populism, $potential, $loss, $trillion, $eur], 4));
        return $lst;
    }

    /**
     * @return value_list_ui the potential loss mostly in trillion EUR for frontend unit testing
     */
    function value_list_unit_majority_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_unit_majority(), [api_types::INCL_PHRASES]);
    }

    /**
     * the potential gain like on the start page: in billion HTP for two problems and in trillion
     * EUR only for global warming, so that only a unit definition can let the EUR column lead
     *
     * @return value_list the potential gain in billion HTP of two problems and in trillion EUR of one
     */
    function value_list_gain_units(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $gain = $t_trp->potential_gain()->phrase();
        $gw = $t_trp->global_warming()->phrase();
        $billion = $t_wrd->word_billion()->phrase();
        $htp = $t_wrd->word_htp()->phrase();
        $trillion = $t_wrd->word_trillion()->phrase();
        $eur = $t_wrd->word_eur()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$gw, $gain, $billion, $htp], 320.01));
        $lst->add($this->value_for_phrases([$gw, $gain, $trillion, $eur], 1.6));
        $lst->add($this->value_for_phrases([$t_wrd->word_populism()->phrase(), $gain, $billion, $htp], 26.4));
        return $lst;
    }

    /**
     * @return value_list_ui the potential gain mostly in billion HTP for frontend unit testing
     */
    function value_list_gain_units_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_gain_units(), [api_types::INCL_PHRASES]);
    }

    /**
     * the loss of two problems in a unit that is a triple typed "measure unit" (gram per kWh), so
     * that the table header is expected to show the triple behind the "in" like a unit word
     *
     * @return value_list the loss of global warming and of populism in gram per kWh
     */
    function value_list_unit_triple(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $loss = $t_wrd->word_loss()->phrase();
        $unit = $t_trp->gram_per_kwh()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_trp->global_warming()->phrase(), $loss, $unit], 86));
        $lst->add($this->value_for_phrases([$t_wrd->word_populism()->phrase(), $loss, $unit], 42));
        return $lst;
    }

    /**
     * @return value_list_ui the loss in a triple unit for frontend unit testing
     */
    function value_list_unit_triple_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_unit_triple(), [api_types::INCL_PHRASES]);
    }

    /**
     * the loss of two problems as a share of the GDP, where "GDP" names what is measured and
     * not the unit (typed "measure non unit"), so that the table header is expected to name it
     * behind the unit and no row or column is expected for it
     *
     * @return value_list the loss of global warming and of populism in percent of the GDP
     */
    function value_list_measure_non_unit(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $loss = $t_wrd->word_loss()->phrase();
        $pct = $t_wrd->word_percent()->phrase();
        $gdp = $t_wrd->word_gdp()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_trp->global_warming()->phrase(), $loss, $pct, $gdp], 0.32));
        $lst->add($this->value_for_phrases([$t_wrd->word_populism()->phrase(), $loss, $pct, $gdp], 0.24));
        return $lst;
    }

    /**
     * @return value_list_ui the loss as a share of the GDP for frontend unit testing
     */
    function value_list_measure_non_unit_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_measure_non_unit(), [api_types::INCL_PHRASES]);
    }

    /**
     * the potential loss of the solution of global warming and the confidence of that loss, which
     * names the problem but not the solution, like the "initial effort" of solution_prio.json
     *
     * a confidence value can name less than the value it qualifies, so a match by the equal
     * subject is not enough: the confidence would keep its own share unit, which opens a second
     * column of the same phrase that shows no number at all (see split_by_unit)
     *
     * @return value_list the potential loss in trillion EUR and its confidence in percent
     */
    function value_list_confidence_wider(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $problem = $t_trp->global_warming()->phrase();
        $potential = $t_wrd->word_potential()->phrase();
        $loss = $t_wrd->word_loss()->phrase();
        $loss_phr = [$problem, $t_trp->reduce_emissions()->phrase(), $potential, $loss,
            $t_wrd->word_trillion()->phrase(), $t_wrd->word_eur()->phrase()];
        // the confidence of the loss is stated for the problem, so it names no solution
        $conf_phr = [$problem, $potential, $loss,
            $t_wrd->word_confidence()->phrase(), $t_wrd->word_percent()->phrase()];
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases($loss_phr, 2.2));
        $lst->add($this->value_for_phrases($conf_phr, 0.2));
        return $lst;
    }

    /**
     * @return value_list_ui the loss with a wider confidence for frontend unit testing
     */
    function value_list_confidence_wider_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_confidence_wider(), [api_types::INCL_PHRASES]);
    }

    /**
     * the potential loss of the solution of global warming and two confidence values of the loss
     * that qualify no value, because each names a place that the loss does not name
     *
     * @return value_list_ui the loss and two confidence values without a qualified value
     */
    function value_list_confidence_unmatched_ui(): value_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $problem = $t_trp->global_warming()->phrase();
        $potential = $t_wrd->word_potential()->phrase();
        $loss = $t_wrd->word_loss()->phrase();
        $conf = $t_wrd->word_confidence()->phrase();
        $percent = $t_wrd->word_percent()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$problem, $t_trp->reduce_emissions()->phrase(), $potential, $loss,
            $t_wrd->word_trillion()->phrase(), $t_wrd->word_eur()->phrase()], 2.2));
        $lst->add($this->value_for_phrases([$problem, $t_wrd->word_zh()->phrase(), $potential, $loss, $conf, $percent], 0.2));
        $lst->add($this->value_for_phrases([$problem, $t_wrd->word_ch()->phrase(), $potential, $loss, $conf, $percent], 0.3));
        return new test_lib()->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * two values related to the word Zurich but assigned to phrases of a different impact
     * so that the sort by impact and the display on the default word page can be tested
     * @return value_list with values related to Zurich of a low and a high impact
     */
    function value_list_zh_impact(): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $zh = $t_wrd->word_zh()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$zh, $t_trp->zh_city_low_impact()->phrase()]));
        $lst->add($this->value_for_phrases([$zh, $t_trp->company_zurich_high_impact()->phrase()]));
        return $lst;
    }

    function value_list_zh_impact_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_zh_impact(), [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the result panel width that the page Zurich (city) sets
     */
    function value_list_result_width_ui(): value_list_ui
    {
        $t_trp = new test_triples($this->env);
        $kw = new triple($this->env->usr1);
        $kw->set(triple_names::CALC_RESULT_WIDTH_ID, triples::CALCULATOR_RESULT_WIDTH);
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_trp->zh_city()->phrase(), $kw->phrase()], triple_names::CALC_RESULT_WIDTH));
        return new test_lib()->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the assumption test (test_results::result_zh_scaled_ui): the value of the page
     * Zurich and the two values that the result uses without Zurich, the inhabitants without a
     * source, so assumed, and Bern with a source, so measured
     *
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_assumptions_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $t_src = new test_sources($this->env);
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_wrd->word_zh()->phrase(), $t_trp->zh_city_low_impact()->phrase()]));
        $lst->add($this->value_for_phrases([$t_wrd->word_inhabitant()->phrase()], values::SAMPLE_INT));
        $bern = $this->value_for_phrases([$t_wrd->word_bern()->phrase()], values::SAMPLE_FLOAT);
        $bern->set_source($t_src->source_reserved());
        $lst->add($bern);
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the list function test (formula_calc::list_values): two values of the inhabitants of
     * the context of result_zh_sum_ui, which differ by a phrase each, the same fact with a confidence and another value
     * without the context
     *
     * @param bool $with_qualified true to add the second value with one more phrase, like the expected count of a split agreement
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_list_function_ui(bool $with_qualified = false): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $ctx = [
            $t_wrd->word_zh()->phrase(),
            $t_trp->zh_city_low_impact()->phrase(),
            $t_trp->company_zurich_high_impact()->phrase()
        ];
        $inh = $t_wrd->word_inhabitant()->phrase();
        $kwh = $t_wrd->word_kwh()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([...$ctx, $inh, $t_wrd->word_2019()->phrase()], 10));
        $lst->add($this->value_for_phrases([...$ctx, $inh, $kwh], 20));
        $lst->add($this->value_for_phrases([...$ctx, $inh, $t_wrd->word_confidence()->phrase()], 30));
        $lst->add($this->value_for_phrases([$inh], 40));
        if ($with_qualified) {
            $lst->add($this->value_for_phrases([...$ctx, $inh, $kwh, $t_wrd->word_2020()->phrase()], 50));
        }
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the operand choice test (formula_calc::value_of): two values of the operand city of Zurich
     * within the context of result_zh_sum_ui, of which only the second has the phrase Zurich of the result, like
     * the target share of a child and the one of the whole portfolio, and a value with the phrase inhabitants of
     * the result, which is outside the context
     *
     * @param bool $incl_result_phrase true to add the value in the context with the phrase Zurich of the result
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_operand_choice_ui(bool $incl_result_phrase): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $zh = $t_wrd->word_zh()->phrase();
        $city = $t_trp->zh_city_low_impact()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_trp->company_zurich_high_impact()->phrase(), $city], 10));
        if ($incl_result_phrase) {
            $lst->add($this->value_for_phrases([$zh, $city], 20));
        }
        $lst->add($this->value_for_phrases([$zh, $t_wrd->word_inhabitant()->phrase(), $city], 30));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the confidence test (ui_list::assumption_tag): an assumedvalue in kWh with its
     * confidence in percent, and an assumed value of another phrase without a confidence
     *
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_unit_confidence_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $inh = $t_wrd->word_inhabitant()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$inh, $t_wrd->word_kwh()->phrase()], values::SAMPLE_INT));
        $lst->add($this->value_for_phrases([$inh, $t_wrd->word_confidence()->phrase(), $t_wrd->word_percent()->phrase()]));
        $lst->add($this->value_for_phrases([$t_wrd->word_bern()->phrase()], values::SAMPLE_INT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the detail table test: the inhabitants of the canton of Bern, which do not name the page Zurich
     *
     * @param bool $with_year true to add a second value that also has the phrases of the cell
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_bern_canton_ui(bool $with_year): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $phr_lst = [$t_wrd->word_bern()->phrase(), $t_wrd->word_inhabitant()->phrase(), $t_wrd->word_canton()->phrase()];
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases($phr_lst, values::SAMPLE_INT));
        if ($with_year) {
            $lst->add($this->value_for_phrases([...$phr_lst, $t_wrd->word_2019()->phrase()], values::SAMPLE_FLOAT));
        }
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the input field test (test_phrases::list_input_fields_ui): the inhabitants of
     * Zurich as the number of the page, the limit and the step of the inhabitants field, and the
     * values of the city with the cities that the city selector offers
     *
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_input_fields_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $city = $t_wrd->word_city()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_wrd->word_zh()->phrase(), $inhab], values::CITY_ZH_INHABITANTS_2019));
        $lst->add($this->value_for_phrases([$inhab, $t_trp->field_limit_down()->phrase()], 0));
        $lst->add($this->value_for_phrases([$inhab, $t_trp->field_step()->phrase()], 100));
        // the percent of the selector values is a unit and never an option of the selector
        $pct = $t_wrd->word_percent()->phrase();
        $lst->add($this->value_for_phrases([$city, $t_wrd->word_bern()->phrase(), $pct], 1));
        $lst->add($this->value_for_phrases([$city, $t_wrd->word_zh()->phrase(), $pct], 2));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the calculator input test (test_phrases::list_calculator_input_ui): the
     * inhabitants of Zurich with the limit and the step of the inhabitants field, and the number
     * of the option 2020 of the canton selector
     *
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_calculator_input_ui(): value_list_ui
    {
        return $this->calculator_values_ui(false);
    }

    /**
     * @return value_list_ui the values of the calculator input test with the highest number of the inhabitants field, so
     *                       that the simple page shows it as a slider
     */
    function value_list_calculator_slider_ui(): value_list_ui
    {
        $lst = $this->calculator_values(false);
        $lst->add($this->value_for_phrases([new test_words($this->env)->word_inhabitant()->phrase(),
            new test_triples($this->env)->field_limit_up()->phrase()], values::CITY_ZH_INHABITANTS_2019 * 2));
        return new test_lib()->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui two different numbers of the option 2020 that rank the same, which are numbers of other phrases
     */
    function value_list_calculator_option_tie_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $opt = $t_wrd->word_2020()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$opt, $t_wrd->word_bern()->phrase()], values::SAMPLE_INT));
        $lst->add($this->value_for_phrases([$opt, $t_wrd->word_ge()->phrase()], values::SAMPLE_FLOAT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @param float|null $calculated the number with the same phrases as the expected number, null for none
     * @param bool $has_expected false for an expected value without a number
     * @return value_list_ui the expected number and the calculated number of the check table test
     */
    function value_list_calculator_check_ui(?float $calculated, bool $has_expected = true): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $inh = $t_wrd->word_inhabitant()->phrase();
        $lst = new value_list($this->env->usr1);
        $exp = $this->value_for_phrases([$inh, $t_wrd->word_expected()->phrase()]);
        if (!$has_expected) {
            $exp->set_number(null);
        }
        $lst->add($exp);
        if ($calculated !== null) {
            $lst->add($this->value_for_phrases([$inh], $calculated));
        }
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @param float $num the number of the warning phrase, above zero to show the warning
     * @return value_list_ui the number of the page and the phrase of the warning test (test_triples::calculator_zh_warning)
     */
    function value_list_calculator_warning_ui(float $num): value_list_ui
    {
        $tl = new test_lib();
        $inh = new test_words($this->env)->word_inhabitant()->phrase();
        $page = new test_triples($this->env)->zh_city()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$page, $inh], $num));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the values of the calculator input test and a number of the page, Bern and 2020, the
     *         value phrase of the canton (canton side result), which makes Bern an instance of the repeated canton of
     *         the page (calculator::is_instance)
     */
    function value_list_calculator_instance_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $page = new test_triples($this->env)->zh_city()->phrase();
        $lst = $this->calculator_values(false);
        $lst->add($this->value_for_phrases([$page, $t_wrd->word_bern()->phrase(), $t_wrd->word_2020()->phrase()], values::SAMPLE_INT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @param float $num the number of the verdict, below minus 10 for the first state, above 10 for the second and else the third
     * @return value_list_ui the number and the threshold of the verdict and the ends of its meter from -100 to 100 (test_triples::calculator_zh_decision)
     */
    function value_list_calculator_verdict_ui(float $num): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $page = $t_trp->zh_city()->phrase();
        $trp_by_name = [];
        foreach ($t_trp->calculator_zh_decision() as $trp) {
            $trp_by_name[$trp->name()] = $trp;
        }
        $scale = $trp_by_name[triple_names::CALC_VERDICT_SCALE]->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$page, $t_wrd->word_inhabitant()->phrase()], $num));
        $lst->add($this->value_for_phrases([$page, $t_wrd->word_2019()->phrase()], 10));
        $lst->add($this->value_for_phrases([$scale, $t_trp->field_limit_down()->phrase()], -100));
        $lst->add($this->value_for_phrases([$scale, $trp_by_name[triples::FIELD_LIMIT_UP]->phrase()], 100));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @param bool $with_row true to add the decimals of the row of the inhabitants
     * @return value_list_ui the decimals of the cell item of Bern, of the column 2019 and with $with_row of the row of the
     *                       inhabitants of the decision page, like the vs. price column of the ABB share decision
     */
    function value_list_calculator_cell_decimals_ui(bool $with_row): value_list_ui
    {
        $tl = new test_lib();
        $trp_by_name = [];
        foreach ([...new test_triples($this->env)->calculator_zh_result(), ...new test_triples($this->env)->calculator_zh_decision()] as $trp) {
            $trp_by_name[$trp->name()] = $trp;
        }
        $dec = $trp_by_name[triples::CALCULATOR_DECIMALS]->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$trp_by_name['Zurich row Bern cell inhabitants']->phrase(), $dec], 3));
        $lst->add($this->value_for_phrases([$trp_by_name['Zurich column 2019']->phrase(), $dec], 2));
        if ($with_row) {
            $lst->add($this->value_for_phrases([new test_words($this->env)->word_inhabitant()->phrase(), $dec], 1));
        }
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the inhabitants of the preset 2019 of the decision page, which the preset link of the
     *                       server page sends in the url, like [bull case, EPS 2027 estimate] of the ABB share decision
     */
    function value_list_calculator_preset_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_wrd->word_2019()->phrase(), $t_wrd->word_inhabitant()->phrase()], values::SAMPLE_INT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the values of the calculator tests with the inhabitants of the preset 2019, so that a scenario
     *                       shows the page with the number of the preset, like each preset of the NPP vote in the editor pdf,
     *                       and the own number of the field with its field value phrase 2019 and the page phrase Zurich,
     *                       which differs from the number of the preset
     */
    function value_list_calculator_scenario_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $y2019 = $t_wrd->word_2019()->phrase();
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $lst = $this->calculator_values(false);
        $lst->add($this->value_for_phrases([$t_wrd->word_zh()->phrase(), $inhab, $y2019], values::CITY_ZH_INHABITANTS_2019));
        $lst->add($this->value_for_phrases([$y2019, $inhab], values::SAMPLE_INT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @param bool $tie true if both values have one phrase more than the preset and the field, so that none has the fewest
     * @return value_list_ui the inhabitants of the preset 2019 and another number of them for the canton, like the
     *                       construction cost of the ETH low scenario of the NPP vote next to the value of its source
     */
    function value_list_calculator_preset_two_ui(bool $tie = false): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $preset = [$t_wrd->word_2019()->phrase(), $t_wrd->word_inhabitant()->phrase()];
        $first = $preset;
        if ($tie) {
            $first[] = $t_wrd->word_percent()->phrase();
        }
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases($first, values::SAMPLE_INT));
        $lst->add($this->value_for_phrases([...$preset, $t_wrd->word_canton()->phrase()], 70));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @param float $share the share e.g. 0.004 for a change that rounds to zero percent
     * @return value_list_ui the share of the inhabitants of the page in percent, which a text and a sensitivity cell
     *                       show in percent, like the upside of the ABB share decision
     */
    function value_list_calculator_percent_ui(float $share = values::SAMPLE_PCT): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $page = new test_triples($this->env)->zh_city()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$page, $t_wrd->word_inhabitant()->phrase(), $t_wrd->word_percent()->phrase()], $share));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui a number of the inhabitants without the page phrase, like the value of a study that a field
     *                       would show, e.g. the capital cost of the BAK base case next to the result of the NPP vote page
     */
    function value_list_calculator_study_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_wrd->word_canton()->phrase(), $t_wrd->word_inhabitant()->phrase()], 70));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_list_ui the number of the option 2020 of the phrase selector canton (test_triples::calculator_zh_input)
     */
    function value_list_calculator_option_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_wrd->word_canton()->phrase(), $t_wrd->word_2020()->phrase()], values::SAMPLE_INT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the config of a pod that switches the javascript of the calculator pages off, which config.yaml allows by default
     *
     * @return value_list the config values, which the frontend config reads from their api message
     */
    function value_list_calculator_javascript_off(): value_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_trp->config_use_javascript()->phrase(),
            $t_trp->config_for_calculator()->phrase()], 0));
        return $lst;
    }

    /**
     * the config of a user with the view that a link opens for a phrase with a simple calculator
     * (config.yaml user > default > frontend > for calculator > view name)
     *
     * @param string $msk_name the name of the view e.g. views::CALCULATOR_NAME for the full page
     * @return value_list the config values, which the frontend config reads from their api message
     */
    function value_list_config_calculator_view(string $msk_name): value_list
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $path = [words::USER, words::DEFAULT, words::FRONTEND, triples::FOR_CALCULATOR, triples::VIEW_NAME];
        $lst = new value_list($this->env->usr1);
        // set directly like value_list_config_digits, because add() skips a value without a group name
        $lst->set_lst([
            new value_text($this->env->usr1, $msk_name, $t_phr->list_cache_switch($path)->get_grp_id($msg, false)),
        ]);
        return $lst;
    }

    /**
     * the config of a pod that overwrites the digits of the default and of the precise tier
     * (config.yaml number format > digits) by one more digit than the fallback; both have the
     * path of a user default value, so the path of the precise tier contains the default key too
     *
     * @return value_list the config values, which the frontend config reads from their api message
     */
    function value_list_config_digits(): value_list
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $path = [words::DEFAULT, triples::NUMBER_FORMAT, words::DIGITS];
        $lst = new value_list($this->env->usr1);
        // the precise tier first, so that a first match would read it also for the default tier;
        // set directly like config_cache_switch, because add() skips a value without a group name
        $lst->set_lst([
            new value($this->env->usr1, shared_config::PRECISE_DIGITS + 1,
                $t_phr->list_cache_switch([...$path, words::PRECISE])->get_grp_id($msg, false)),
            new value($this->env->usr1, shared_config::DEFAULT_DIGITS + 1,
                $t_phr->list_cache_switch($path)->get_grp_id($msg, false)),
        ]);
        return $lst;
    }

    /**
     * @return value_list the config of a pod that rounds a split of shares to one decimal more than the shared config
     *                    const (config.yaml number format > high round)
     */
    function value_list_config_high_round(): value_list
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $path = [words::DEFAULT, triples::NUMBER_FORMAT, triples::HIGH_ROUND];
        $lst = new value_list($this->env->usr1);
        // set directly like config_cache_switch, because add() skips a value without a group name
        $lst->set_lst([
            new value($this->env->usr1, shared_config::DEFAULT_HIGH_ROUND + 1,
                $t_phr->list_cache_switch($path)->get_grp_id($msg, false)),
        ]);
        return $lst;
    }

    /**
     * the config of a pod that sets one text e.g. the font or a colour of the pages
     * (config.yaml user > default > frontend > layout > font)
     *
     * @param array $keys the config.yaml keys below user > default > frontend > layout e.g. [words::FONT]
     * @param string $text the text of the config value e.g. "Segoe UI", sans-serif
     * @return value_list the config values, which the frontend config reads from their api message
     */
    function value_list_config_text(array $keys, string $text): value_list
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $path = [words::USER, words::DEFAULT, words::FRONTEND, words::LAYOUT, ...$keys];
        $lst = new value_list($this->env->usr1);
        // set directly like value_list_config_digits, because add() skips a value without a group name
        $lst->set_lst([
            new value_text($this->env->usr1, $text, $t_phr->list_cache_switch($path)->get_grp_id($msg, false)),
        ]);
        return $lst;
    }

    /**
     * the config of a pod with the explanation of the start view below its title
     * (config.yaml startup > pinned views > problems > description, see ui_list::START_INTRO_NAMES)
     *
     * @param string $text the description of the pinned start view e.g. "This is a priority list ..."
     * @return value_list the config value, which the frontend config reads from its api message
     */
    function value_list_config_start_intro(string $text): value_list
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $path = [words::STARTUP, triples::PINNED_VIEWS, triples::PINNED_START_VIEW, words::DESCRIPTION];
        $lst = new value_list($this->env->usr1);
        // set directly like value_list_config_text, because add() skips a value without a group name
        $lst->set_lst([
            new value_text($this->env->usr1, $text, $t_phr->list_cache_switch($path)->get_grp_id($msg, false)),
        ]);
        return $lst;
    }

    /**
     * the config of a pod with the explanation of the start view in German below the code id of the language and in
     * the default language (config.yaml startup > pinned views > problems > de > description, see
     * ui_list::start_intro_text); the German text comes first, so that the text of the view itself is not found by
     * the order
     *
     * @param string $text the description of the pinned start view itself, '' for a config without it
     * @param string $text_de the description of the pinned start view below the code id of German
     * @return value_list the config values, which the frontend config reads from their api message
     */
    function value_list_config_start_intro_de(string $text, string $text_de): value_list
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $path = [words::STARTUP, triples::PINNED_VIEWS, triples::PINNED_START_VIEW, words::DESCRIPTION];
        // the code id of the language last, because the config keys get their ids by their position in the path
        $path_de = [...$path, languages::TRANSLATE];
        $val_lst = [new value_text($this->env->usr1, $text_de, $t_phr->list_cache_switch($path_de)->get_grp_id($msg, false))];
        if ($text != '') {
            $val_lst[] = new value_text($this->env->usr1, $text, $t_phr->list_cache_switch($path)->get_grp_id($msg, false));
        }
        $lst = new value_list($this->env->usr1);
        // set directly like value_list_config_start_intro, because add() skips a value without a group name
        $lst->set_lst($val_lst);
        return $lst;
    }

    /**
     * @param string $text the description of the pinned start view itself, '' for a config without it
     * @param string $text_de the description of the pinned start view below the code id of German
     * @return config_ui the frontend config with the explanation of the start view (see value_list_config_start_intro_de)
     */
    function config_start_intro_de_ui(string $text, string $text_de): config_ui
    {
        $lst = $this->value_list_config_start_intro_de($text, $text_de);
        return new config_ui($lst->api_json([api_types::INCL_PHRASES]));
    }

    /**
     * the config of a pod that sets one number e.g. the dark or light mode of the pages
     * (config.yaml user > default > frontend > layout > colour mode)
     *
     * @param array $keys the config.yaml keys below user > default > frontend > layout e.g. [triples::COLOUR_MODE]
     * @param float $number the number of the config value e.g. def::MODE_DARK
     * @return value_list the config values, which the frontend config reads from their api message
     */
    function value_list_config_number(array $keys, float $number): value_list
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $path = [words::USER, words::DEFAULT, words::FRONTEND, words::LAYOUT, ...$keys];
        $lst = new value_list($this->env->usr1);
        // set directly like value_list_config_digits, because add() skips a value without a group name
        $lst->set_lst([
            new value($this->env->usr1, $number, $t_phr->list_cache_switch($path)->get_grp_id($msg, false)),
        ]);
        return $lst;
    }

    /**
     * the values of the calculator input test and the inhabitants of a city, which fit the field
     * inhabitants of the page Zurich (city) as well as the inhabitants of Zurich, because city and
     * Zurich are both parts of the page triple, so that the field has to pick one of two values
     * that rank the same
     *
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_calculator_input_tie_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $lst = $this->calculator_values(false);
        $lst->add($this->value_for_phrases([$t_wrd->word_city()->phrase(), $t_wrd->word_inhabitant()->phrase()], values::SAMPLE_INT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the calculator input test and the inhabitants of Bern with a bigger number,
     * which the preferred order of numbers would pick, but Bern is no part of the page triple
     * Zurich (city), like the lifetime of a new NPP on the page of a PV installation
     *
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_calculator_input_foreign_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $lst = $this->calculator_values(false);
        $lst->add($this->value_for_phrases([$t_wrd->word_bern()->phrase(), $t_wrd->word_inhabitant()->phrase()], values::SAMPLE_BIG));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * the values of the calculation result test: the values of the calculator input test and
     * the inhabitants of the canton of Zurich in 2019 as the number of the row inhabitants with
     * the filter canton in the column 2019
     *
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_calculator_result_ui(): value_list_ui
    {
        return $this->calculator_values_ui(true);
    }

    /**
     * the inhabitants of Zurich in 2019 and in 2020, so that the phrases Zurich and inhabitants
     * select two numbers with the same number of other phrases and a calculator cell of only
     * these two phrases is ambiguous
     *
     * @return value_list_ui the frontend values for unit testing
     */
    function value_list_calculator_ambiguous_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $zh = $t_wrd->word_zh()->phrase();
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$zh, $inhab, $t_wrd->word_2019()->phrase()], values::SAMPLE_INT));
        $lst->add($this->value_for_phrases([$zh, $inhab, $t_wrd->word_2020()->phrase()], values::SAMPLE_FLOAT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @param bool $with_result true to add the number of the result table
     * @return value_list_ui the values of the calculator tests
     */
    private function calculator_values_ui(bool $with_result): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->calculator_values($with_result), [api_types::INCL_PHRASES]);
    }

    /**
     * @param bool $with_result true to add the number of the result table
     * @return value_list the values of the calculator tests
     */
    private function calculator_values(bool $with_result): value_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $zh = $t_wrd->word_zh()->phrase();
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$zh, $inhab], values::CITY_ZH_INHABITANTS_2019));
        $lst->add($this->value_for_phrases([$inhab, $t_trp->field_limit_down()->phrase()], 0));
        $lst->add($this->value_for_phrases([$inhab, $t_trp->field_step()->phrase()], 100));
        $lst->add($this->value_for_phrases([$t_wrd->word_canton()->phrase(), $t_wrd->word_2020()->phrase()], values::SAMPLE_FLOAT));
        if ($with_result) {
            $lst->add($this->value_for_phrases([$zh, $inhab, $t_wrd->word_canton()->phrase(),
                $t_wrd->word_2019()->phrase()], values::SAMPLE_INT));
        }
        return $lst;
    }

    /**
     * the inhabitants of Zurich in 2019 and 2020 with the same number of phrases, so that only the
     * field value phrase 2019 decides which value the inhabitants field shows
     * @param bool $year_2020_first true to add the 2020 value first, so that the test shows the
     *                              choice does not depend on the order of the values
     * @return value_list_ui the ui value list of the inhabitants of Zurich in two years
     */
    function value_list_input_field_value_phrases_ui(bool $year_2020_first): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $zh = $t_wrd->word_zh()->phrase();
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $val_2019 = $this->value_for_phrases([$zh, $inhab, $t_wrd->word_2019()->phrase()], values::CITY_ZH_INHABITANTS_2019);
        $val_2020 = $this->value_for_phrases([$zh, $inhab, $t_wrd->word_2020()->phrase()], values::SAMPLE_INT);
        $lst = new value_list($this->env->usr1);
        if ($year_2020_first) {
            $lst->add($val_2020);
            $lst->add($val_2019);
        } else {
            $lst->add($val_2019);
            $lst->add($val_2020);
        }
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * two values with the same (zero) impact and the same number but assigned to phrases with a
     * different name ("Zurich" and "city"), so that the deterministic tie break by the group name
     * can be tested independent of the volatile phrase group id (see value_list::sort_by_impact)
     * @return value_list_ui the ui value list with the two number-tie values
     */
    function value_list_number_tie_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_wrd->word_zh()->phrase()], values::SAMPLE_FLOAT));
        $lst->add($this->value_for_phrases([$t_wrd->word_city()->phrase()], values::SAMPLE_FLOAT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    /**
     * two values in kWh and a smaller value in gram with the same impact, so that a sort that
     * compares the numbers of different units would put the gram value last
     *
     * @return value_list_ui the values with two units for unit testing
     */
    function value_list_sort_units_ui(): value_list_ui
    {
        $tl = new test_lib();
        $t_wrd = new test_words($this->env);
        $kwh = $t_wrd->word_kwh()->phrase();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->value_for_phrases([$t_wrd->word_zh()->phrase(), $kwh], values::SAMPLE_FLOAT));
        $lst->add($this->value_for_phrases([$t_wrd->word_city()->phrase(), $t_wrd->word_gram()->phrase()], 1));
        $lst->add($this->value_for_phrases([$t_wrd->word_canton()->phrase(), $kwh], values::SAMPLE_INT));
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    function value_list_math_ui(): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_math(), [api_types::INCL_PHRASES]);
    }

    /**
     * two values that name the reserved test source and one value without a source, so that the
     * value list of the source default view can be tested for both the included and the excluded case
     * @return value_list_ui the ui value list with the values of the reserved test source
     */
    function list_by_source_ui(): value_list_ui
    {
        $tl = new test_lib();
        $lst = new value_list($this->env->usr1);
        $lst->add($this->transition_cs_133());
        $lst->add($this->light_speed());
        $lst->add($this->people_zh());
        return $tl->list_to_ui($lst, [api_types::INCL_PHRASES]);
    }

    function list_all_ui(user_message $msg): value_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->value_list_all($msg), [api_types::INCL_PHRASES]);
    }

    /**
     * @return value_time_series e.g. to test the table and index creation
     */
    function value_time_series(): value_time_series
    {
        $t_grp = new test_groups($this->env);
        $vts = new value_time_series($this->env->usr1);
        $vts->set_grp($t_grp->group_16());
        return $vts;
    }

    /**
     * @return value_ts_data for testing e.g. to test matrix calculations
     */
    function value_ts_data(): value_ts_data
    {
        $ts = new value_ts_data();
        $ts->value = round(values::PI_LONG, 13);
        return $ts;
    }

}