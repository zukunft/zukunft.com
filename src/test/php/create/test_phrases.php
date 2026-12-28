<?php

/*

    test/create/test_phrases.php - create the test phrase objects
    ----------------------------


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
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message as backend_user_message;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class test_phrases
{

    // the text behind the name of each phrase of list_global_problems_renamed_ui, like the api names the phrases in the
    // language of the page
    const string RENAMED_SUFFIX = ' [de]';

    /*
     * init
     */

    // use the global test environment
    private test_cleanup $env;

    function __construct(test_cleanup $env) {
        $this->env = $env;
    }


    /*
     * unit
     */

    function phrase(): phrase
    {
        $t_wrd = new test_words($this->env);
        return $t_wrd->word()->phrase();
    }

    function phrase_filled(): phrase
    {
        $t_trp = new test_triples($this->env);
        return $t_trp->triple_filled()->phrase();
    }

    function phrase_pi(): phrase
    {
        $t_trp = new test_triples($this->env);
        return $t_trp->triple_pi()->phrase();
    }

    /**
     * @return phrase of the "Pi (math)" triple that carries the pi number value in the seeded database
     */
    function phrase_pi_math(): phrase
    {
        $t_trp = new test_triples($this->env);
        return $t_trp->triple_pi_name()->phrase();
    }

    /**
     * @return phrase of the word year because on most case the phrase is used instead of the word
     */
    function year(): phrase
    {
        $t_wrd = new test_words($this->env);
        return $t_wrd->word_year()->phrase();
    }

    /**
     * @return phrase of the word canton because on most case the phrase is used instead of the word
     */
    function canton(): phrase
    {
        $t_wrd = new test_words($this->env);
        return $t_wrd->word_canton()->phrase();
    }

    /**
     * @return phrase of the word city
     */
    function city(): phrase
    {
        $t_wrd = new test_words($this->env);
        return $t_wrd->word_city()->phrase();
    }

    function phrase_zh_city(): phrase
    {
        $t_trp = new test_triples($this->env);
        return $t_trp->zh_city()->phrase();
    }

    /**
     * @return phrase_list without any phrase e.g. the phrases of names that the database does not have
     */
    function list_empty(): phrase_list
    {
        return new phrase_list($this->env->usr1);
    }

    function phrase_list(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word()->phrase());
        $lst->add($t_wrd->word_const()->phrase());
        $lst->add($t_wrd->word_pi()->phrase());
        $lst->add($t_trp->triple()->phrase());
        $lst->add($t_trp->triple_pi()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the standard phrase list for frontend unit testing
     */
    function phrase_list_ui(): phrase_list_ui
    {
        return $this->ui_list($this->phrase_list());
    }

    /**
     * @return phrase_list with the word one to force a value to be scaled to one
     */
    function phrase_list_one(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_one()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the web mass units kg and tonne, which a number format converts into each other
     */
    function phrase_list_mass_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->kg()->phrase());
        $lst->add($t_wrd->tonne()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list as it is returned from the phrase list api, so at the moment without triple links
     */
    function phrase_list_api(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word()->phrase());
        $lst->add($t_wrd->word_const()->phrase());
        $lst->add($t_wrd->word_pi()->phrase());
        $lst->add($t_trp->triple_api()->phrase());
        $lst->add($t_trp->triple_pi_api()->phrase());
        return $lst;
    }

    function phrase_list_prime(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word()->phrase());
        $lst->add($t_wrd->word_const()->phrase());
        $lst->add($t_trp->triple()->phrase());
        $lst->add($t_trp->triple_pi()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list like phrase_list_prime but with the "Pi (math)" triple
     *                     that carries the pi number value in the seeded database
     */
    function phrase_list_prime_db(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word()->phrase());
        $lst->add($t_wrd->word_const()->phrase());
        $lst->add($t_trp->triple()->phrase());
        $lst->add($t_trp->triple_pi_name()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with one word and one triple
     */
    function phrase_list_small(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_pi()->phrase());
        $lst->add($t_trp->triple()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with more than 10 phrases
     */
    function phrase_list_long(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word()->phrase());
        $lst->add($t_wrd->word_const()->phrase());
        $lst->add($t_wrd->word_pi_symbol()->phrase());
        $lst->add($t_trp->triple_euler_number()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        $lst->add($t_wrd->word_one()->phrase());
        $lst->add($t_wrd->word_mio()->phrase());
        $lst->add($t_wrd->word_percent()->phrase());
        $lst->add($t_trp->triple()->phrase());
        $lst->add($t_trp->triple_pi()->phrase());
        $lst->add($t_trp->zh_canton()->phrase());
        $lst->add($t_trp->triple_bern()->phrase());
        $lst->add($t_trp->triple_ge()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the long phrase list for frontend unit testing
     */
    function phrase_list_long_ui(): phrase_list_ui
    {
        return $this->ui_list($this->phrase_list_long());
    }



    function phrase_list_pi_name(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->triple_pi()->phrase());
        return $lst;
    }

    function phrase_list_pi(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_pi_symbol()->phrase());
        return $lst;
    }

    function phrase_list_e(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->triple_e()->phrase());
        return $lst;
    }

    function si_unit_transition_cs_133(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->transition_cs_133()->phrase());
        $lst->add($t_wrd->hz()->phrase());
        $lst->add($t_trp->definition_year_1967()->phrase());
        return $lst;
    }

    function si_unit_speed_of_light(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->speed_of_light()->phrase());
        $lst->add($t_trp->meter_per_second()->phrase());
        $lst->add($t_trp->definition_year_1983()->phrase());
        return $lst;
    }

    function phrase_list_const(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_const()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with some math const e.g. to test loading a list of values by phrase list
     */
    function phrase_list_math_const(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->triple_pi()->phrase());
        $lst->add($t_trp->triple_e()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with the math const triples that carry the number values
     *                     in the seeded database e.g. pi is keyed by the "Pi (math)" triple
     */
    function phrase_list_math_const_db(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->triple_pi_name()->phrase());
        $lst->add($t_trp->triple_e_name()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with the cities for unit testing
     */
    function phrase_list_cities(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->zh_city()->phrase());
        $lst->add($t_trp->triple_bern()->phrase());
        $lst->add($t_trp->triple_ge()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with the Zurich inhabitants and 2020 for unit testing the result id
     */
    function zh_inhabitants_2020(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->zh_city()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2020()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with the Zurich inhabitants and 2020 for unit testing the result id
     */
    function zh_ge_inhabitants_2020(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->zh_city()->phrase());
        $lst->add($t_trp->triple_ge()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2020()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with simple year phrases
     */
    function years(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->year_1967()->phrase());
        $lst->add($t_trp->year_1983()->phrase());
        $lst->add($t_trp->year_2019()->phrase());
        $lst->add($t_trp->year_2020()->phrase());
        $lst->add($t_trp->year_2021()->phrase());
        $lst->add($t_trp->year_2022()->phrase());
        $lst->add($t_trp->year_2023()->phrase());
        $lst->add($t_trp->year_2024()->phrase());
        $lst->add($t_trp->year_2025()->phrase());
        $lst->add($t_trp->year_2026()->phrase());
        $lst->add($t_trp->year_2027()->phrase());
        $lst->add($t_trp->year_2028()->phrase());
        $lst->add($t_trp->year_2029()->phrase());
        $lst->add($t_trp->year_2030()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with all phrases used for unit testing
     */
    function phrase_list_all(): phrase_list
    {
        $lst = new phrase_list($this->env->usr1);
        $lst->merge($this->phrase_list());
        $lst->merge($this->phrase_list_math_const());
        $lst->merge($this->phrase_list_cities());
        return $lst;
    }

    function phrase_list_start_view(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word()->phrase());
        $lst->add($t_wrd->word_const()->phrase());
        $lst->add($t_trp->triple()->phrase());
        $lst->add($t_trp->triple_pi()->phrase());
        $lst->add($t_trp->global_problem()->phrase());
        $lst->add($t_trp->global_warming()->phrase());
        $lst->add($t_trp->global_warming_problem()->phrase());
        $lst->add($t_trp->global_warming_potential()->phrase());
        $lst->add($t_trp->populism_problem()->phrase());
        $lst->add($t_trp->potential_health_problem()->phrase());
        $lst->add($t_trp->poverty_problem()->phrase());
        $lst->add($t_trp->potential_education_problem()->phrase());
        $lst->add($t_trp->happy_time_points()->phrase());
        $lst->add($t_wrd->word_trillion()->phrase());
        $lst->add($t_wrd->word_billion()->phrase());
        $lst->add($t_wrd->word_usd()->phrase());
        $lst->add($t_wrd->word_htp()->phrase());
        return $lst;
    }

    function phrase_list_start_view_ui(): phrase_list_ui
    {
        return new phrase_list_ui($this->phrase_list_start_view()->api_json([api_types::INCL_PHRASES]));
    }

    /**
     * @return phrase_list with 16 entries to test the normal group id creation
     * 1    /+
     * 11    9-
     * 12    A+
     * 37    Z-
     * 38    a+
     * 64    /.-
     * 376    3s+
     * 2367    Yz-
     * 13108    1Ao+
     * 82124    I1A-
     * 505294    /vLC+
     * 2815273    8jId-
     * 17192845    //ZSB+
     */
    function phrase_list_13(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $wrd = $t_wrd->word();
        $wrd->id = 1;
        $wrd->set_name('word1');
        $lst->add($wrd->phrase());
        $trp = $t_trp->triple();
        $trp->id = 11;
        $trp->set_name('triple1');
        $lst->add($trp->phrase());
        $wrd = $t_wrd->word();
        $wrd->id = 12;
        $wrd->set_name('word2');
        $lst->add($wrd->phrase());
        $trp = $t_trp->triple();
        $trp->id = 37;
        $trp->set_name('triple2');
        $lst->add($trp->phrase());
        $wrd = $t_wrd->word();
        $wrd->id = 38;
        $wrd->set_name('word3');
        $lst->add($wrd->phrase());
        $trp = $t_trp->triple();
        $trp->id = 64;
        $trp->set_name('triple3');
        $lst->add($trp->phrase());
        $wrd = $t_wrd->word();
        $wrd->id = 376;
        $wrd->set_name('word4');
        $lst->add($wrd->phrase());
        $trp = $t_trp->triple();
        $trp->id = 2367;
        $trp->set_name('triple4');
        $lst->add($trp->phrase());
        $wrd = $t_wrd->word();
        $wrd->id = 13108;
        $wrd->set_name('word5');
        $lst->add($wrd->phrase());
        $trp = $t_trp->triple();
        $trp->id = 82124;
        $trp->set_name('triple5');
        $lst->add($trp->phrase());
        $wrd = $t_wrd->word();
        $wrd->id = 505294;
        $wrd->set_name('word6');
        $lst->add($wrd->phrase());
        $trp = $t_trp->triple();
        $trp->id = 2815273;
        $trp->set_name('triple6');
        $lst->add($trp->phrase());
        $wrd = $t_wrd->word();
        $wrd->id = 17192845;
        $wrd->set_name('word7');
        $lst->add($wrd->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with 16 entries to test the normal group id creation
     * 1    /+
     * 11    9-
     * 12    A+
     * 37    Z-
     * 38    a+
     * 64    /.-
     * 376    3s+
     * 2367    Yz-
     * 13108    1Ao+
     * 82124    I1A-
     * 505294    /vLC+
     * 2815273    8jId-
     * 17192845    //ZSB+
     * 106841477    4LYK3-
     */
    function phrase_list_14(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->phrase_list_13();
        $trp = $t_trp->triple();
        $trp->id = 106841477;
        $trp->set_name('triple7');
        $lst->add($trp->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with 16 entries to test the normal group id creation
     * 1    /+
     * 11    9-
     * 12    A+
     * 37    Z-
     * 38    a+
     * 64    /.-
     * 376    3s+
     * 2367    Yz-
     * 13108    1Ao+
     * 82124    I1A-
     * 505294    /vLC+
     * 2815273    8jId-
     * 17192845    //ZSB+
     * 106841477    4LYK3-
     */
    function phrase_list_14b(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->phrase_list_13();
        $trp = $t_trp->triple();
        $trp->id = 3516593476;
        $trp->set_name('triple8');
        $lst->add($trp->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with 16 entries to test the normal group id creation
     * 1    /+
     * 11    9-
     * 12    A+
     * 37    Z-
     * 38    a+
     * 64    /.-
     * 376    3s+
     * 2367    Yz-
     * 13108    1Ao+
     * 82124    I1A-
     * 505294    /vLC+
     * 2815273    8jId-
     * 17192845    //ZSB+
     * 106841477    4LYK3-
     * 628779863    ZSahL+
     * 3516593476    1FajJ2-
     */
    function phrase_list_16(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->phrase_list_13();
        $trp = $t_trp->triple();
        $trp->id = 106841477;
        $trp->set_name('triple7');
        $lst->add($trp->phrase());
        $wrd = $t_wrd->word();
        $wrd->id = 628779863;
        $wrd->set_name('word8');
        $lst->add($wrd->phrase());
        $trp = $t_trp->triple();
        $trp->id = 3516593476;
        $trp->set_name('triple8');
        $lst->add($trp->phrase());
        return $lst;
    }

    function phrase_list_17_plus(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = $this->phrase_list_16();
        $wrd = $t_wrd->word();
        $wrd->id = 987654321;
        $wrd->set_name('word17');
        $lst->add($wrd->phrase());
        return $lst;
    }

    /**
     * @return phrase_list to get all inhabitant related to the canton Zurich
     */
    function canton_zh_phrase_list(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_canton()->phrase());
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list to get all inhabitant related to the canton Zurich
     */
    function ch_inhabitant_phrase_list(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_ch()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for having a second entry in the phrase group list
     */
    function phrase_list_zh_2019(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list use today's inhabitants of the coty of zurich for group tests
     */
    function phrase_list_zh_city(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->zh_city()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for testing the max number of prime phrases
     */
    function phrase_list_zh_city_2019(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = $this->phrase_list_zh_city();
        $lst->add($t_wrd->word_2019()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for having a second entry in the phrase group list
     */
    function phrase_list_zh_city_2020(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = $this->phrase_list_zh_city();
        $lst->add($t_wrd->word_2020()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for testing the max number of prime phrases
     */
    function phrase_list_zh_city_pct(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = $this->phrase_list_zh_city_2019();
        $lst->add($t_wrd->word_percent()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for testing the max number of prime phrases
     */
    /**
     * @return phrase_list the frontend cache for the value of the canton inhabitants shown
     *         with the scaling symbol "mio": the described words and the triple that links
     *         the symbol "mio" to the word "million", whose description is the symbol tooltip
     */
    function list_canton_mio_cache(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_mio_symbol()->phrase());
        $lst->add($t_wrd->word_million()->phrase());
        $lst->add($t_trp->mio_symbol()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the frontend cache of the canton inhabitants value
     */
    function list_canton_mio_cache_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_canton_mio_cache());
    }

    /**
     * @return phrase_list the request cache that knows the symbol of the factor, so that a number
     *                     with a factor phrase can be shown as e.g. "123.46 x"
     */
    function list_factor_symbol_cache(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_factor_symbol()->phrase());
        $lst->add($t_wrd->word_factor()->phrase());
        $lst->add($t_trp->factor_symbol()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the request cache that knows the symbol of percent, so that a number
     *                     with a percent phrase can be shown as e.g. "1.23 %"
     */
    function list_percent_symbol_cache(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_percent_symbol()->phrase());
        $lst->add($t_wrd->word_percent()->phrase());
        $lst->add($t_trp->percent_symbol()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the frontend request cache that knows the symbol of percent
     */
    function list_percent_symbol_cache_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_percent_symbol_cache());
    }

    /**
     * @return phrase_list the request cache that knows the symbol "share" of the percent unit share (ratio)
     */
    function list_share_symbol_cache(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_share()->phrase());
        $lst->add($t_trp->share_ratio()->phrase());
        $lst->add($t_trp->share_symbol()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the frontend request cache that knows the symbol of the share unit
     */
    function list_share_symbol_cache_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_share_symbol_cache());
    }

    /**
     * @return phrase_list_ui the frontend request cache that knows the symbol of the factor
     */
    function list_factor_symbol_cache_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_factor_symbol_cache());
    }

    /**
     * the request cache that knows the symbols of the scaling "million" and of the unit "EUR",
     * so that a number can be shown as e.g. "165'070'664 mio €": "m" and "mio" stand for million
     * and "EUR" is itself a symbol of "Euro", which has the second symbol "€"
     *
     * @return phrase_list the symbol triples of million and Euro with their phrases
     */
    function list_unit_symbol_cache(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        // the description of Euro is the tooltip of its symbol
        $euro = $t_wrd->euro();
        $euro->description = word_names::EURO_COM;
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_million()->phrase());
        $lst->add($t_wrd->word_mio_symbol()->phrase());
        $lst->add($t_wrd->word_m_symbol()->phrase());
        $lst->add($t_trp->mio_symbol()->phrase());
        $lst->add($t_trp->m_symbol()->phrase());
        $lst->add($euro->phrase());
        $lst->add($t_wrd->word_eur()->phrase());
        $lst->add($t_wrd->word_euro_sign()->phrase());
        $lst->add($t_trp->eur_symbol()->phrase());
        $lst->add($t_trp->euro_sign_symbol()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the frontend request cache that knows the symbols of million and Euro
     */
    function list_unit_symbol_cache_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_unit_symbol_cache());
    }

    /**
     * @return phrase_list the quotients {{kWh per kWp} per year}, {CHF per MWh} and {CHF per kilowatt hour}, the
     *                     product {kilowatt times hour} and their parts, but no symbol triple
     */
    function list_unit_parts_cache(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_kwh()->phrase());
        $lst->add($t_wrd->word_kwp()->phrase());
        $lst->add($t_wrd->word_year()->phrase());
        $lst->add($t_wrd->word_chf()->phrase());
        $lst->add($t_wrd->word_mwh()->phrase());
        $lst->add($t_wrd->word_kilowatt()->phrase());
        $lst->add($t_wrd->word_hour()->phrase());
        $lst->add($t_trp->kwh_per_kwp()->phrase());
        $lst->add($t_trp->kwh_per_kwp_year()->phrase());
        $lst->add($t_trp->chf_per_mwh()->phrase());
        $lst->add($t_trp->kilowatt_hour()->phrase());
        $lst->add($t_trp->chf_per_kilowatt_hour()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the request cache of the derived unit symbols, which knows only the symbol "a" of year
     */
    function list_unit_part_symbol_cache_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->list_unit_parts_cache();
        $lst->add($t_wrd->word_year_symbol()->phrase());
        $lst->add($t_trp->year_symbol()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @param bool $related true for the second meaning "year (duration unit)" of the symbol "a", which qualifies year,
     *                      false for the unrelated second meaning kilowatt
     * @return phrase_list_ui the request cache of the derived unit symbols, in which "a" has a second meaning
     */
    function list_unit_part_ambiguous_symbol_cache_ui(bool $related): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->list_unit_parts_cache();
        $lst->add($t_wrd->word_year_symbol()->phrase());
        $lst->add($t_trp->year_symbol()->phrase());
        if ($related) {
            $lst->add($t_wrd->word_duration_unit()->phrase());
            $lst->add($t_trp->year_duration_unit()->phrase());
            $lst->add($t_trp->year_duration_unit_symbol()->phrase());
        } else {
            $lst->add($t_trp->kilowatt_a_symbol()->phrase());
        }
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the request cache that knows the own symbols "kWh/kWp·a" and "kWh" of a quotient and of
     *                        a product, but not the symbol "a" of year
     */
    function list_unit_own_symbol_cache_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->list_unit_parts_cache();
        $lst->add($t_wrd->word_kwh_per_kwp_year_symbol()->phrase());
        $lst->add($t_trp->kwh_per_kwp_year_symbol()->phrase());
        $lst->add($t_trp->kwh_symbol()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list the unit, percent and scaling words of the system phrases with the hidden scaling
     *                     word "one" and the word "mathematics" without a type to test which phrase is a unit
     */
    function list_units_cache(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_kwh()->phrase());
        $lst->add($t_wrd->word_percent()->phrase());
        $lst->add($t_wrd->word_million()->phrase());
        $lst->add($t_wrd->word_one()->phrase());
        $lst->add($t_wrd->word_math()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the frontend cache of the unit, percent and scaling words
     */
    function list_units_cache_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_units_cache());
    }

    /**
     * @return phrase_list_ui the frontend cache of the unit, percent and scaling words with the chemical formula "CO2"
     */
    function list_chemical_formula_cache_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $lst = $this->list_units_cache();
        $lst->add($t_wrd->word_co2()->phrase());
        return $this->ui_list($lst);
    }

    function phrase_list_zh_mio(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        $lst->add($t_wrd->word_mio()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for testing the max number of prime phrases
     */
    /**
     * @return phrase_list of the canton inhabitants but with the scaling symbol "mio"
     *         instead of the word "million"
     */
    function phrase_list_canton_mio_symbol(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_canton()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        $lst->add($t_wrd->word_mio_symbol()->phrase());
        return $lst;
    }

    function phrase_list_canton_mio(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_canton()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        $lst->add($t_wrd->word_mio()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for testing the max number of prime phrases
     */
    function phrase_list_canton_pct(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_canton()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        $lst->add($t_wrd->word_percent()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for testing the max number of prime phrases
     */
    function ch_inhabitants_in_mio_2019(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_ch()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        $lst->add($t_wrd->word_mio()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list as ch_inhabitants_in_mio_2019 but with "million" missing the scaling type
     *                     to test the scaling type check
     */
    function ch_inhabitants_in_mio_2019_unscaled(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_ch()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        $lst->add($t_wrd->word_mio_unscaled()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with the target phrases to scale a value to single inhabitants
     */
    function inhabitant_one_phrase_list(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_one()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list as inhabitant_one_phrase_list but with "one" missing the scaling type
     *                     to test the scaling type check
     */
    function inhabitant_one_unscaled_phrase_list(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_one_unscaled()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for testing the max number of prime phrases
     */
    function phrase_list_zh_mio_2020(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2020()->phrase());
        $lst->add($t_wrd->word_mio()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the phrases relevant for testing the increase formula
     */
    function phrase_list_increase(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_percent()->phrase());
        $lst->add($t_wrd->word_this()->phrase());
        $lst->add($t_wrd->word_prior()->phrase());
        $lst->add($t_wrd->word_ch()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2020()->phrase());
        $lst->add($t_wrd->word_mio()->phrase());
        return $lst;
    }

    /**
     * the frontend list with the phrase the "increase" formula is assigned to,
     * used to show the assigned-phrase subtitle on the formula page title
     * @return phrase_list_ui with the "year" phrase
     */
    function list_increase_assigned_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_year()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list with the phrases to select the launch date of this pod in the config
     */
    function phrase_list_pod_launch(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zukunft_com()->phrase());
        $lst->add($t_trp->triple_sys_config()->phrase());
        $lst->add($t_wrd->word_pod()->phrase());
        $lst->add($t_wrd->word_launch()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list with the phrases to select the url of this pod in the config
     */
    function phrase_list_pod_url(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zukunft_com()->phrase());
        $lst->add($t_trp->triple_sys_config()->phrase());
        $lst->add($t_wrd->word_pod()->phrase());
        $lst->add($t_wrd->word_url()->phrase());
        return $lst;
    }

    /**
     * the config phrases have no database id, so they are added by name,
     * because add() adds only the first phrase of a list of phrases without id
     * @return phrase_list with the phrases to select the database change permission of an ip user in the config
     */
    function phrase_list_ip_user_change(): phrase_list
    {
        // the complete phrase set, because the permission is read by its exact path
        return $this->list_cache_switch(config_numbers::IP_USER_CHANGE_NAMES);
    }

    /**
     * @param array $names the phrase names of a database cache switch e.g. a config_numbers::CACHE_ALLOWED_NAMES row
     * @return phrase_list with the phrases to select a database cache switch in the config
     */
    function list_cache_switch(array $names): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $lst = new phrase_list($this->env->usr1);
        $msg = new backend_user_message(); // a test builder is an entry point; the config keys are unique
        $id = test_words::CONFIG_KEY_ID_OFFSET;
        foreach ($names as $name) {
            $lst->add_by_name_direct($t_wrd->word_config_key($name, $id)->phrase(), $msg);
            $id++;
        }
        return $lst;
    }

    /**
     * @return phrase_list with the phrases to select the geolocation of this pod development in the config
     */
    function phrase_list_pod_point(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zukunft_com()->phrase());
        $lst->add($t_trp->triple_sys_config()->phrase());
        $lst->add($t_wrd->word_pod()->phrase());
        $lst->add($t_wrd->word_point()->phrase());
        return $lst;
    }

    /**
     * a list of city and canton related phrases
     * e.g. to test the subtitle for the city zurich
     *
     * @return phrase_list with symbol triples
     */
    function list_zh(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_city()->phrase());
        $lst->add($t_trp->zh_city()->phrase());
        $lst->add($t_wrd->word_canton()->phrase());
        $lst->add($t_trp->zh_canton()->phrase());
        $lst->add($t_wrd->word_company()->phrase());
        $lst->add($t_trp->company_zurich()->phrase());
        return $lst;
    }

    /**
     * a list of city and canton related phrases
     * e.g. to test the subtitle for the city zurich in a different order
     *
     * @return phrase_list with symbol triples
     */
    function list_zh_impact(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_zh();
        $lst_imp = new phrase_list($this->env->usr1);
        $lst_imp->add($t_trp->zh_city_low_impact()->phrase());
        $lst_imp->add($t_trp->zh_canton_low_impact()->phrase());
        $lst_imp->add($t_trp->company_zurich_high_impact()->phrase());
        $lst_imp->fill_by_id($lst);
        return $lst_imp;
    }

    /**
     * a frontend list of all test phrases e.g. to check if the selections are fine
     *
     * @return phrase_list_ui with all phrases used for testing
     */
    function list_ui(): phrase_list_ui
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the merge reports into
        $lst = $this->list_symbols_ui();
        $lst->merge($this->list_zh_ui(), $msg);
        return $lst;
    }

    /**
     * a list of symbol triples to test the selection of the relevant symbols
     *
     * @return phrase_list_ui with symbol triples
     */
    function list_symbols_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->symbol_chf()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * the phrases related to the word "Swiss franc" as loaded with the word from the backend
     * e.g. to test the related phrases shown on the default word page
     *
     * @return phrase_list_ui with the symbol and the category triple of the Swiss franc
     */
    function list_swiss_franc_related_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->symbol_chf()->phrase());
        $lst->add($t_trp->swiss_franc_currency()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * the phrases related to the word "US dollar" as loaded with the word from the backend
     * e.g. to test the alias and symbol lines shown on the default word page
     *
     * @return phrase_list_ui with the alias, symbol, prefix and category triples of the US dollar
     */
    function list_us_dollar_related_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->alias_dollar()->phrase());
        $lst->add($t_trp->alias_u_s_dollar()->phrase());
        $lst->add($t_trp->symbol_usd()->phrase());
        $lst->add($t_trp->in_usd()->phrase());
        $lst->add($t_trp->usd_currency()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * the phrases related to the word "Euro" as loaded with the word from the backend
     * (the euro equivalent of list_us_dollar_related_ui)
     *
     * @return phrase_list_ui with the alias, symbol, "in EUR" and category triples of the euro
     */
    function list_euro_related_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->euro_sign_alias()->phrase());
        $lst->add($t_trp->eur_symbol()->phrase());
        $lst->add($t_trp->in_eur()->phrase());
        $lst->add($t_trp->euro_currency()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * the phrases related to the word "company" as loaded with the word from the backend
     * in a not sorted order e.g. to test that the related stocks are shown
     * sorted by the market capitalisation on the default word page
     *
     * @return phrase_list_ui with the stock triples of the company word
     */
    function list_company_related_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->vestas_company()->phrase());
        $lst->add($t_trp->company_zurich_market_cap()->phrase());
        $lst->add($t_trp->abb_company()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * the frontend list of city and canton related phrases
     * e.g. to test the subtitle for the city zurich
     *
     * @return phrase_list_ui with symbol triples
     */
    function list_zh_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_zh());
    }

    /**
     * @return phrase_list the "global problem" context of solution_prio.json: the problem
     *         phrases with their link to "global problem" and the table column definitions,
     *         e.g. to test the start page table of the global issues
     */
    function list_global_problems(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->global_problem()->phrase());
        // the problems of solution_prio.json in the order of the start page ranking
        $lst->add($t_trp->global_warming()->phrase());
        $lst->add($t_wrd->word_populism()->phrase());
        $lst->add($t_wrd->word_poverty()->phrase());
        $lst->add($t_wrd->word_health()->phrase());
        $lst->add($t_wrd->word_education()->phrase());
        $lst->add($t_trp->wealth_concentration()->phrase());
        $lst->add($t_wrd->word_disinformation()->phrase());
        $lst->add($t_trp->market_power()->phrase());
        $lst->add($t_trp->biased_information()->phrase());
        $lst->add($t_trp->black_box_ai()->phrase());
        $lst->add($t_trp->citizen_participation()->phrase());
        $lst->add($t_trp->gdp_mismeasurement()->phrase());
        $lst->add($t_trp->proprietary_software()->phrase());
        // the triples that link a problem to "global problem", so that the table finds the
        // values of a problem although "global problem" is in no value group
        $lst->add($t_trp->global_warming_problem()->phrase());
        $lst->add($t_trp->populism_problem()->phrase());
        $lst->add($t_trp->poverty_problem()->phrase());
        $lst->add($t_trp->potential_health_problem()->phrase());
        $lst->add($t_trp->potential_education_problem()->phrase());
        $lst->add($t_trp->column_problem()->phrase());
        $lst->add($t_trp->column_cost()->phrase());
        $lst->add($t_trp->column_gain()->phrase());
        $lst->add($t_trp->column_loss()->phrase());
        // the values carry the triples "potential loss" and "potential gain" like in solution_prio.json
        $lst->add($t_trp->column_potential_loss()->phrase());
        $lst->add($t_trp->column_potential_gain()->phrase());
        // the main column chain and the explaining columns that put the columns in the order
        // problem, loss, cost, reason, loss of the reason, solution, gain; the cost column is
        // ordered although no value of this table carries the phrase "cost"
        $lst->add($t_trp->column_reason_after_problem()->phrase());
        $lst->add($t_trp->column_solution_after_reason()->phrase());
        $lst->add($t_trp->column_loss_explains_problem()->phrase());
        $lst->add($t_trp->column_cost_explains_problem()->phrase());
        $lst->add($t_trp->column_gain_explains_solution()->phrase());
        $lst->add($t_trp->column_potential_loss_explains_problem()->phrase());
        $lst->add($t_trp->column_potential_gain_explains_solution()->phrase());
        // the reason column and the column with the loss of the reason, the two main columns
        // between the problem group and the solution, with the triple that links a reason to "reason"
        $lst->add($t_trp->column_reason()->phrase());
        $lst->add($t_trp->potential_loss_of_reason()->phrase());
        $lst->add($t_trp->column_potential_loss_of_reason()->phrase());
        $lst->add($t_trp->column_loss_of_reason_explains_reason()->phrase());
        $lst->add($t_trp->climate_gas_emissions_reason()->phrase());
        // the solution column names the solution of the problem row instead of a value, so it
        // needs the column definition and the triples that link a solution to "solution"
        $lst->add($t_trp->column_solution()->phrase());
        $lst->add($t_trp->reduce_emissions_solution()->phrase());
        $lst->add($t_trp->avoid_wrong_decisions_solution()->phrase());
        $lst->add($t_trp->research_solution()->phrase());
        $lst->add($t_trp->taxes_solution()->phrase());
        $lst->add($t_trp->spending_solution()->phrase());
        // the solutions of the assumed rows, so that every row of the ranking names its solution
        $lst->add($t_trp->basic_income_solution()->phrase());
        $lst->add($t_trp->platform_regulation_solution()->phrase());
        $lst->add($t_trp->market_share_tax_solution()->phrase());
        $lst->add($t_trp->delphi_method_solution()->phrase());
        $lst->add($t_trp->public_ai_solution()->phrase());
        $lst->add($t_trp->fluid_democracy_solution()->phrase());
        $lst->add($t_trp->gross_domestic_usage_solution()->phrase());
        $lst->add($t_trp->free_software_solution()->phrase());
        // the default charts of the ranking like phrase_list::load_chart_definitions loads them:
        // the chart types with the code id that selects the chart type, the tiers, the
        // chart triples with the plotted columns and their assignment to the default tier
        $lst->add($t_trp->range_bars()->phrase());
        $lst->add($t_trp->scatter_plot()->phrase());
        $lst->add($t_trp->chart_type_default()->phrase());
        $lst->add($t_trp->chart_type_alternative()->phrase());
        $lst->add($t_trp->range_bars_of_loss()->phrase());
        $lst->add($t_trp->gain_and_effort()->phrase());
        $lst->add($t_trp->scatter_of_gain_and_effort()->phrase());
        $lst->add($t_trp->chart_range_bars_of_loss()->phrase());
        $lst->add($t_trp->chart_scatter_of_gain_and_effort()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the table editor example: "populism solution" with the link up to
     *         "global problem", the major and the minor column tier of "column (system)" and one
     *         column of each tier that is related to "populism solution" and one that is not
     */
    function list_column_tiers_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->populism_solution()->phrase());
        $lst->add($t_trp->populism_problem()->phrase());
        $lst->add($t_trp->global_problem()->phrase());
        $lst->add($t_trp->column_system()->phrase());
        $lst->add($t_trp->column_tier_major()->phrase());
        $lst->add($t_trp->column_tier_minor()->phrase());
        $lst->add($t_trp->column_problem()->phrase());
        $lst->add($t_trp->column_solution()->phrase());
        $lst->add($t_trp->column_cost()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the "global problem" context for frontend unit testing
     */
    function list_global_problems_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_global_problems());
    }

    /**
     * @return phrase_list_ui the global problems as the api sends them for a page in another language: each phrase with
     *         another name, but with the same id and code id, while the numbers keep the names of the default language
     */
    function list_global_problems_renamed_ui(): phrase_list_ui
    {
        $json = json_decode($this->list_global_problems()->api_json([api_types::INCL_PHRASES]), true);
        return new phrase_list_ui(json_encode($this->renamed_json($json)));
    }

    /**
     * @param array $json a part of the api json of a phrase list
     * @return array the part with RENAMED_SUFFIX behind each name except the names of the verbs, which the api sends in
     *               the default language for every page
     */
    private function renamed_json(array $json): array
    {
        foreach ($json as $key => $value) {
            if (is_array($value) and $key !== json_fields::VERB) {
                $json[$key] = $this->renamed_json($value);
            } elseif ($key === json_fields::NAME and is_string($value) and $value != '') {
                $json[$key] = $value . self::RENAMED_SUFFIX;
            }
        }
        return $json;
    }

    /**
     * @return phrase_list_ui the global problems with the potential loss that the add view asks for and the potential
     *         gain that it offers for a new global problem (editor_views.json)
     */
    function list_global_problems_add_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        $lst->add($t_trp->global_problem_loss()->phrase());
        $lst->add($t_trp->global_problem_gain()->phrase());
        $lst->add($t_trp->add_mandatory()->phrase());
        $lst->add($t_trp->add_suggested()->phrase());
        $lst->add($t_trp->global_problem_loss_mandatory()->phrase());
        $lst->add($t_trp->global_problem_gain_suggested()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the start page definitions with every problem of solution_prio.json
     *         linked to "global problem", so that a longer list of the ranking shows more rows,
     *         and with the minor and the marginal columns, so that each column selection shows
     *         its own columns, and with the leverage plot, the chart of the major columns only
     */
    function list_global_problems_all_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        $links = array_merge($t_trp->other_problem_links(), $t_trp->column_minor_and_marginal_definitions());
        foreach ($links as $trp) {
            $lst->add($trp->phrase());
        }
        // the major chart like phrase_list::load_chart_definitions loads it
        $lst->add($t_trp->leverage_plot()->phrase());
        $lst->add($t_trp->chart_type_major()->phrase());
        $lst->add($t_trp->gain_and_loss()->phrase());
        $lst->add($t_trp->leverage_of_gain_and_loss()->phrase());
        $lst->add($t_trp->chart_leverage_of_gain_and_loss()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the global problems with the minor and the marginal columns, so that the default scatter
     *         plot finds its initial effort column, but without the major chart, which would replace the default charts
     */
    function list_global_problems_columns_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        foreach ($t_trp->column_minor_and_marginal_definitions() as $trp) {
            $lst->add($trp->phrase());
        }
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the global problems with a second reason of global warming, but
     *         without the triple "global warming reason", so that no table of the reasons is known
     */
    function list_global_problems_two_reasons_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_global_problems_two_reasons());
    }

    /**
     * @return phrase_list_ui the global problems with two reasons of global warming, each linked to
     *         "global warming reason" like problem_global_warming_reasons.json, whose table page lists them
     */
    function list_global_warming_reasons_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems_two_reasons();
        $lst->add($t_trp->global_warming_reason()->phrase());
        $lst->add($t_trp->climate_gas_emissions_global_warming_reason()->phrase());
        $lst->add($t_trp->heat_mortality_global_warming_reason()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @param int $msk_id the id of the default view of the phrase that refines global warming, 0 if it has none
     * @param bool $with_gain true to add the gain calculator, which refines "global warming" and "potential gain"
     * @return phrase_list_ui the global problems with "global climate change cost 2026" that refines
     *         only "global warming", so that the cost calculator explains every number of the row of
     *         global warming that no other calculator explains better
     */
    function list_global_warming_calculator_ui(
        int  $msk_id = views::CALCULATOR_ID,
        bool $with_gain = false
    ): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        $lst->add($t_trp->global_warming_cost_calculator($msk_id)->phrase());
        if ($with_gain) {
            $this->add_gain_calculator($lst);
        }
        return $this->ui_list($lst);
    }

    /**
     * @param bool $with_gain true to add the gain calculator, which refines "global warming" and "potential gain"
     * @return phrase_list_ui the global problems with "global climate change cost 2026" that refines
     *         "global warming" and "potential loss" like climate_change_costs.json, so that the cost
     *         calculator explains only the loss of global warming
     */
    function list_global_warming_loss_calculator_ui(bool $with_gain = false): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        $lst->add($t_trp->global_warming_cost_calculator()->phrase());
        $lst->add($t_trp->global_warming_cost_calculator_loss()->phrase());
        if ($with_gain) {
            $this->add_gain_calculator($lst);
        }
        return $this->ui_list($lst);
    }

    /**
     * @param phrase_list $lst the list that gets the links of the gain calculator of global warming,
     *                         which refines "global warming" and "potential gain"
     * @return void
     */
    private function add_gain_calculator(phrase_list $lst): void
    {
        $t_trp = new test_triples($this->env);
        $lst->add($t_trp->cbam_gain_calculator_problem()->phrase());
        $lst->add($t_trp->cbam_gain_calculator_gain()->phrase());
    }

    /**
     * @return phrase_list_ui the global problems with "global warming reason" linked only to the
     *         reason that the row of global warming shows already, like proprietary software in
     *         problem_main_reasons.json, which has one reason and no list of its reasons
     */
    function list_global_warming_one_reason_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        $lst->add($t_trp->global_warming_reason()->phrase());
        $lst->add($t_trp->climate_gas_emissions_global_warming_reason()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the global problems with two solutions of global warming linked to
     *         "global warming solution" like problem_global_warming_reasons.json, although only one
     *         of them has a value in the row of global warming
     */
    function list_global_warming_solutions_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_global_warming_solutions());
    }

    /**
     * @return phrase_list_ui the two solutions of global warming with the heat mortality as a second
     *         reason, so that the solutions page can name the reason of each solution
     */
    function list_global_warming_solutions_with_reasons_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_warming_solutions();
        $lst->add($t_trp->heat_mortality_reason()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list the global problems with two solutions linked to "global warming solution"
     */
    private function list_global_warming_solutions(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_warming_one_solution();
        $lst->add($t_trp->climate_adaptation_solution()->phrase());
        $lst->add($t_trp->climate_adaptation_global_warming_solution()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the global problems with "global warming solution" linked only to the
     *         solution that the row of global warming shows already
     */
    function list_global_warming_one_solution_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_global_warming_one_solution());
    }

    /**
     * @return phrase_list the global problems with the reduction of the emissions as the only global warming solution
     */
    private function list_global_warming_one_solution(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        $lst->add($t_trp->global_warming_solution()->phrase());
        $lst->add($t_trp->reduce_emissions_global_warming_solution()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list the global problems with the heat mortality as a second reason
     */
    private function list_global_problems_two_reasons(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        $lst->add($t_trp->heat_mortality_reason()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the global problems with "global warming potential", which gives
     *         "global warming" the parent "potential" beside "global problem", so that a sort
     *         by the names including the parents can be told apart from a sort by the names
     */
    function list_global_problems_second_parent_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_global_problems();
        $lst->add($t_trp->global_warming_potential()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @param string|null $plural the plural of the page phrase in the language of the page or null without plural
     * @return phrase_list_ui the page phrase of the global issues table, which is the context
     *         that every row of that table is assumed to be about
     */
    function list_global_problem_context_ui(?string $plural = null): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $trp = $t_trp->global_problem();
        $trp->plural = $plural;
        $lst->add($trp->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the global problems with the default sort order of solution_prio.json
     *         like phrase_list::load_sort_definitions loads it: the condition word with the code
     *         id, the tiers, the order triple and its assignment to the default tier
     */
    function list_global_problems_sorted_ui(): phrase_list_ui
    {
        $lst = $this->list_global_problems();
        $this->add_sort_definitions($lst);
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the default sort order of solution_prio.json alone, e.g. for the cache
     *         of a page whose other phrases come from another fixture
     */
    function list_sort_definitions_ui(): phrase_list_ui
    {
        $lst = new phrase_list($this->env->usr1);
        $this->add_sort_definitions($lst);
        return $this->ui_list($lst);
    }

    /**
     * add the default sort order of solution_prio.json like phrase_list::load_sort_definitions loads it
     *
     * @param phrase_list $lst the list that gets the condition word, the tier, the order and its assignment
     * @return void
     */
    private function add_sort_definitions(phrase_list $lst): void
    {
        $t_trp = new test_triples($this->env);
        $lst->add($t_trp->numeric_descending()->phrase());
        $lst->add($t_trp->sort_order_default()->phrase());
        $lst->add($t_trp->numeric_desc_of_loss()->phrase());
        $lst->add($t_trp->sort_numeric_desc_of_loss()->phrase());
    }

    /**
     * @return phrase_list_ui the order of the loss assigned to the default tier, but with a
     *         condition word without the code id, so that no condition can be selected
     */
    function list_sort_without_condition_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $trp = $t_trp->numeric_desc_of_loss();
        $cond_wrd = $trp->get_from()->obj();
        $cond_wrd->set_code_id_db(null);
        $order = $t_trp->sort_numeric_desc_of_loss();
        $order->set_from($trp->phrase());
        $lst = new phrase_list($this->env->usr1);
        $lst->add($order->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the chart assignments of the ranking as the api delivers them: only
     *         the assignments, with the chart triple, its chart type word and the plotted
     *         columns nested in each
     */
    function list_chart_assignments_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->chart_range_bars_of_loss()->phrase());
        $lst->add($t_trp->chart_scatter_of_gain_and_effort()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the range bars chart assigned to the default tier, but with a chart
     *         type word without the code id, so that no chart type can be selected
     */
    function list_chart_without_type_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $trp = $t_trp->range_bars_of_loss();
        $type_wrd = $trp->get_from()->obj();
        $type_wrd->set_code_id_db(null);
        $chart = $t_trp->chart_range_bars_of_loss();
        $chart->set_from($trp->phrase());
        $lst = new phrase_list($this->env->usr1);
        $lst->add($chart->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the chart assignments of the ranking like list_chart_assignments_ui, but with the name of
     *         the default chart tier in German as the api sends it for a page in German, so that only the code id
     *         names the tier
     */
    function list_chart_assignments_de_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        foreach ([$t_trp->chart_range_bars_of_loss(), $t_trp->chart_scatter_of_gain_and_effort()] as $chart) {
            $chart->get_to()->obj()->set_name(triple_names::SYSTEM_CHART_TYPE_DEFAULT_DE);
            $lst->add($chart->phrase());
        }
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the chart assignments of the ranking like list_chart_assignments_ui, but with a default
     *         chart tier without its code id and with the name in German, e.g. a triple that a user has named like the
     *         tier in German, which is no tier
     */
    function list_chart_assignments_de_without_code_id_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        foreach ([$t_trp->chart_range_bars_of_loss(), $t_trp->chart_scatter_of_gain_and_effort()] as $chart) {
            $chart->get_to()->obj()->set_name(triple_names::SYSTEM_CHART_TYPE_DEFAULT_DE);
            $chart->get_to()->obj()->set_code_id_db(null);
            $lst->add($chart->phrase());
        }
        return $this->ui_list($lst);
    }

    /**
     * the table column definitions of solution_prio.json without any order triple, so that a
     * test can add exactly the main column and explaining column triples it wants to check
     *
     * @return phrase_list with the "problem", "solution", "cost", "gain" and "loss" columns
     */
    private function list_column_definitions(): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->column_problem()->phrase());
        $lst->add($t_trp->column_solution()->phrase());
        $lst->add($t_trp->column_cost()->phrase());
        $lst->add($t_trp->column_gain()->phrase());
        $lst->add($t_trp->column_loss()->phrase());
        return $lst;
    }

    /**
     * the explaining column triples of list_column_definitions, added solution first so that
     * only the main column chain can decide which main column is shown left
     *
     * @param phrase_list $lst the column definitions to add the explaining triples to
     * @return phrase_list the given list with "gain", "loss" and "cost" linked to their column
     */
    private function add_explaining_columns(phrase_list $lst): phrase_list
    {
        $t_trp = new test_triples($this->env);
        $lst->add($t_trp->column_gain_explains_solution()->phrase());
        $lst->add($t_trp->column_loss_explains_problem()->phrase());
        $lst->add($t_trp->column_cost_explains_problem()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the column definitions with the complete order: the "solution"
     *         column is the next main column after the "problem" column and every column
     *         explains one of the two, so the order is problem, loss, cost, solution, gain
     */
    function list_columns_ordered_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_column_definitions();
        $lst->add($t_trp->column_solution_after_problem()->phrase());
        return $this->ui_list($this->add_explaining_columns($lst));
    }

    /**
     * @return phrase_list_ui the column definitions with the explaining columns but without the
     *         main column chain, so that the main columns keep the order of their triples
     */
    function list_columns_unchained_ui(): phrase_list_ui
    {
        $lst = $this->list_column_definitions();
        return $this->ui_list($this->add_explaining_columns($lst));
    }

    /**
     * @return phrase_list_ui the ordered column definitions plus the reverse main column link,
     *         so that the main column chain is circular and cannot be walked
     */
    function list_columns_circular_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_column_definitions();
        $lst->add($t_trp->column_solution_after_problem()->phrase());
        $lst->add($t_trp->column_problem_after_solution()->phrase());
        return $this->ui_list($this->add_explaining_columns($lst));
    }

    /**
     * @return phrase_list_ui the column definitions with the main column chain, but with no
     *         triple that tells which main column the "cost" column explains
     */
    function list_columns_partly_explained_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = $this->list_column_definitions();
        $lst->add($t_trp->column_solution_after_problem()->phrase());
        $lst->add($t_trp->column_gain_explains_solution()->phrase());
        $lst->add($t_trp->column_loss_explains_problem()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the "loss" column definition alone, so that a value with "potential"
     *         and "loss" lands in the "loss" column
     */
    function list_columns_loss_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->column_loss()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the "loss" column definition alone, but with the name of its tier in German as the api
     *         sends it for a page in German, so that only the code id names the tier
     */
    function list_columns_loss_de_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $trp = $t_trp->column_loss();
        $trp->get_to()->obj()->set_name(triple_names::SYSTEM_COLUMN_MAJOR_DE);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($trp->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the "loss" column definition alone, but with a tier without its code id like the phrase
     *         data answer sends it, which names the sides of a triple only
     */
    function list_columns_loss_tier_without_code_id_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $trp = $t_trp->column_loss();
        $trp->get_to()->obj()->set_code_id_db(null);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($trp->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the "loss" column definition alone, but with a tier without its code id and with the name
     *         in German, e.g. a triple that a user has named like a tier in German, which is no tier
     */
    function list_columns_loss_de_without_code_id_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $trp = $t_trp->column_loss();
        $trp->get_to()->obj()->set_name(triple_names::SYSTEM_COLUMN_MAJOR_DE);
        $trp->get_to()->obj()->set_code_id_db(null);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($trp->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the "loss" and the "potential loss" column definitions, so that the
     *         more specific "potential loss" column takes the values with "potential" and "loss"
     */
    function list_columns_potential_loss_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->column_loss()->phrase());
        $lst->add($t_trp->column_potential_loss()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the "potential gain" column defined per unit like in solution_prio.json:
     *         in EUR as a major and in HTP as a minor column, without a definition for any unit
     */
    function list_columns_gain_units_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->column_potential_gain_in_eur()->phrase());
        $lst->add($t_trp->column_potential_gain_in_htp()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the "potential gain" column defined for any unit only, so that the
     *         unit of the most values fills the column
     */
    function list_columns_potential_gain_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_trp->column_potential_gain()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * a list of currencies and their common parent "currency" linked via the "is a" verb
     * e.g. to test word::similar where the similar words of "Swiss franc" are "Euro" and "US Dollar"
     *
     * @return phrase_list with the currency words and the "is a currency" triples
     */
    function list_currency(): phrase_list
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->currency()->phrase());
        $lst->add($t_trp->swiss_franc()->phrase());
        $lst->add($t_trp->swiss_franc_currency()->phrase());
        $lst->add($t_wrd->euro()->phrase());
        $lst->add($t_trp->euro_currency()->phrase());
        $lst->add($t_trp->us_dollar()->phrase());
        $lst->add($t_trp->usd_currency()->phrase());
        return $lst;
    }

    /**
     * @return phrase_list_ui the frontend list of currency related phrases for the word::similar test
     */
    function list_currency_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_currency());
    }

    /**
     * a currency related list with a single child (only "Euro is a currency") so that the
     * "children of word" component shows the single-child case "Euro is a currency"
     * @return phrase_list_ui with the currency word and the one "Euro is a currency" triple
     */
    function list_single_currency_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->currency()->phrase());
        $lst->add($t_wrd->euro()->phrase());
        $lst->add($t_trp->euro_currency()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * the frontend list of city and canton related phrases
     * e.g. to test the subtitle for the city zurich in a different order
     *
     * @return phrase_list_ui with symbol triples
     */
    function list_zh_impact_ui(): phrase_list_ui
    {
        return $this->ui_list($this->list_zh_impact());
    }

    function ui_phrase_list(): phrase_list_ui
    {
        return $this->ui_list($this->phrase_list());
    }


    /*
     * convert
     */

    /**
     * convert a backend phrase list to a frontend list
     *
     * @param phrase_list $lst tbe backend list to convert
     * @return phrase_list_ui the converted frontend list
     */
    /**
     * @return phrase_list_ui the field types of process_catch_fields.json with the inhabitants as a
     *         number field and the city as a phrase selector of the page Zurich, which uses Bern
     */
    function list_input_fields_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_city()->phrase());
        $lst->add($t_wrd->word_bern()->phrase());
        $lst->add($t_trp->field_number_with_limits()->phrase());
        $lst->add($t_trp->field_phrase_selector_type()->phrase());
        $lst->add($t_trp->field_inhabitants()->phrase());
        $lst->add($t_trp->field_city()->phrase());
        $lst->add($t_trp->zh_uses_bern()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * the phrases of the input fields with the year 2019 as the field value phrase of the inhabitants
     * @return phrase_list_ui the input field phrases with the field value phrase triples
     */
    function list_input_field_value_phrases_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        $lst->add($t_wrd->word_zh()->phrase());
        $lst->add($t_wrd->word_inhabitant()->phrase());
        $lst->add($t_wrd->word_2019()->phrase());
        $lst->add($t_wrd->word_2020()->phrase());
        $lst->add($t_trp->field_number_with_limits()->phrase());
        $lst->add($t_trp->field_inhabitants()->phrase());
        $lst->add($t_trp->field_value_phrases()->phrase());
        $lst->add($t_trp->inhabitants_input_year()->phrase());
        $lst->add($t_trp->inhabitants_field_value_phrase()->phrase());
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the request cache of the calculator reader test with the page phrase
     *         Zurich (city), which is built from Zurich, the phrases of the calculator and Bern (city)
     */
    function list_calculator_ui(): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        foreach ([$t_wrd->word_zh(), $t_wrd->word_city(), $t_wrd->word_canton(), $t_wrd->word_bern(),
                     $t_wrd->word_inhabitant(), $t_wrd->word_2019(), $t_wrd->word_2020(),
                     $t_trp->zh_city(), $t_trp->triple_bern(), ...$t_trp->calculator_zh()] as $obj) {
            $lst->add($obj->phrase());
        }
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the request cache of the calculator input test: the reader test with
     *         the inhabitants as a number field and the canton as a phrase selector
     */
    function list_calculator_input_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui([]);
    }

    /**
     * @return phrase_list_ui the request cache of the button test: the calculator input test with a download button
     */
    function list_calculator_button_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_button());
    }

    /**
     * @return phrase_list_ui the request cache of the unit place test: the calculator input test with the unit settings
     *         of a row, its row group and the page
     */
    function list_calculator_unit_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_unit());
    }

    /**
     * @return phrase_list_ui the request cache of the check table test: the calculator input test with the check group
     */
    function list_calculator_check_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_check());
    }

    /**
     * @return phrase_list_ui the request cache of the warning test: the calculator input test with a warning of the inhabitants
     */
    function list_calculator_warning_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_warning());
    }

    /**
     * @return phrase_list_ui the request cache of the field type test: the calculator input test
     *         with a read only, a checkbox and a repeated field
     */
    function list_calculator_fields_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_fields());
    }

    /**
     * @return phrase_list_ui the request cache of the field type test with an own tag of the read only field
     */
    function list_calculator_read_only_tag_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_read_only_tag());
    }

    /**
     * @return phrase_list_ui the request cache of the test with two instances of a repeated field and the imports
     */
    function list_calculator_instances_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_instances());
    }

    /**
     * @return phrase_list_ui the request cache of the calculation result test: the calculator
     *         input test with the result column, the signed row group and the detail table
     */
    function list_calculator_result_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_result());
    }

    /**
     * @return phrase_list_ui the request cache of the calculation result test with a colour and a hint of the detail table
     */
    function list_calculator_detail_style_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_detail_style());
    }

    /**
     * @return phrase_list_ui the request cache of the calculation result test with the sign flag on a row
     */
    function list_calculator_signed_row_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_signed_row());
    }

    /**
     * @return phrase_list_ui the request cache of the number note test: the calculation result test
     *         with a note behind the unit of the number of the row inhabitants
     */
    function list_calculator_number_note_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        return $this->calculator_input_ui([...$t_trp->calculator_zh_result(), ...$t_trp->calculator_zh_number_note()]);
    }

    /**
     * @return phrase_list_ui the request cache of the test of a page for a decision: the calculation result test with test_triples::calculator_zh_decision
     */
    function list_calculator_decision_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        return $this->calculator_input_ui([...$t_trp->calculator_zh_result(), ...$t_trp->calculator_zh_decision()]);
    }

    /**
     * @return phrase_list_ui the request cache of the simple page test: the decision test with test_triples::calculator_zh_simple
     */
    function list_calculator_simple_ui(): phrase_list_ui
    {
        $t_trp = new test_triples($this->env);
        return $this->calculator_input_ui([...$t_trp->calculator_zh_result(),
            ...$t_trp->calculator_zh_decision(), ...$t_trp->calculator_zh_simple()]);
    }

    /**
     * @return phrase_list_ui the request cache of the table editor test: the calculator input test with the own table of Zurich (city)
     */
    function list_table_definition_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->table_definition_zh());
    }

    /**
     * @param array $columns the own columns as triples in their order e.g. potential gain in HTP
     * @return phrase_list_ui the related phrases of a table of Zurich (city) with own columns that name their unit
     */
    function list_table_definition_units_ui(array $columns): phrase_list_ui
    {
        $lst = new phrase_list($this->env->usr1);
        foreach (new test_triples($this->env)->table_definition_units($columns) as $trp) {
            $lst->add($trp->phrase());
        }
        return $this->ui_list($lst);
    }

    /**
     * @return phrase_list_ui the request cache of the proposed keyword test: the calculator input
     *         test with a triple from the inputs to a keyword that the page does not show yet
     */
    function list_calculator_proposed_ui(): phrase_list_ui
    {
        return $this->calculator_input_ui(new test_triples($this->env)->calculator_zh_proposed());
    }

    /**
     * @param array $extra the triples that a test adds to the calculator input test
     * @return phrase_list_ui the request cache of the calculator input test with the given triples
     */
    private function calculator_input_ui(array $extra): phrase_list_ui
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $lst = new phrase_list($this->env->usr1);
        foreach ([$t_wrd->word_zh(), $t_wrd->word_city(), $t_wrd->word_canton(), $t_wrd->word_bern(),
                     $t_wrd->word_inhabitant(), $t_wrd->word_2019(), $t_wrd->word_2020(),
                     $t_trp->zh_city(), $t_trp->triple_bern(), ...$t_trp->calculator_zh(),
                     $t_trp->field_number_with_limits(), $t_trp->field_phrase_selector_type(),
                     $t_trp->field_inhabitants(), ...$t_trp->calculator_zh_input(), ...$extra] as $obj) {
            $lst->add($obj->phrase());
        }
        return $this->ui_list($lst);
    }

    private function ui_list(phrase_list $lst): phrase_list_ui
    {
        return new phrase_list_ui($lst->api_json([api_types::INCL_PHRASES]));
    }

}