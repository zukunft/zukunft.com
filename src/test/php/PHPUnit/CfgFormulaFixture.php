<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;

/**
 * the backend formulas, terms and the system cache for the db-free tests of the formulas, values and results,
 * which cannot use the factories of src/test/php/create, because they need the test environment
 */
final class CfgFormulaFixture
{

    /**
     * set the global system cache, because the dummy change fields read the change tables from it while loading
     * @return system_object the system cache with the dummy types of the resource csv files
     */
    public static function system_cache(): system_object
    {
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->load_dummy();
        // a log entry would open the database, so it is only counted in log_dropped and errors, which a test can read
        $sys->log_writing = true;
        return $sys;
    }

    /**
     * @return user the system test user, whose profile may set the type of a formula; needs the system cache in $sys
     */
    public static function test_user(): user
    {
        global $sys;
        $usr = new user();
        $usr->set(users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME);
        $usr->set_profile_id($sys->typ_lst->usr_pro->id(user_profiles::TEST));
        return $usr;
    }

    /**
     * @param user_message $msg with the requesting user, who becomes the owner of the formula
     * @param int $id the database id of the formula
     * @param string $name the name of the formula
     * @param string $type_code_id the code id of the formula type e.g. formula_type::THIS
     * @return formula the formula with the given type, but without an expression
     */
    public static function typed_formula(user_message $msg, int $id, string $name, string $type_code_id): formula
    {
        $frm = new formula($msg->usr);
        $frm->set($id, $name);
        $frm->set_type($type_code_id, $msg);
        return $frm;
    }

    /**
     * @param user $usr the owner of the word
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return word the word with only the id and the name
     */
    public static function word(user $usr, int $id, string $name): word
    {
        $wrd = new word($usr);
        $wrd->set($id, $name);
        return $wrd;
    }

    /**
     * @param user $usr the owner of the triple
     * @param int $id the database id of the triple, which the phrase turns negative
     * @param string $name the name of the triple
     * @return triple the triple with only the id and the name
     */
    public static function triple(user $usr, int $id, string $name): triple
    {
        $trp = new triple($usr);
        $trp->set($id, $name);
        return $trp;
    }

    /**
     * @param user $usr the owner of the list
     * @param array $sbx_lst the words and triples of the list
     * @return phrase_list the phrases of the given words and triples
     */
    public static function phrase_list(user $usr, array $sbx_lst): phrase_list
    {
        $phr_lst = new phrase_list($usr);
        foreach ($sbx_lst as $sbx) {
            $phr_lst->add($sbx->phrase());
        }
        return $phr_lst;
    }

    /**
     * @param user $usr the owner of the list
     * @param array $sbx_lst the words, triples and formulas that an expression may use
     * @return term_list the terms of the given objects, so that an expression finds them without database
     */
    public static function term_list(user $usr, array $sbx_lst): term_list
    {
        $trm_lst = new term_list($usr);
        foreach ($sbx_lst as $sbx) {
            $trm_lst->add($sbx->term());
        }
        return $trm_lst;
    }

}
