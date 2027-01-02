<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_lists;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the backend system cache, users and sandbox objects for the db-free tests of the sandbox base classes, which cannot
 * use the factories of src/test/php/create, because they need the test environment
 */
final class CfgSandboxFixture
{

    // the types of the csv files are read once, because the tests only read them and each read takes about 0.1 s
    private static ?type_lists $typ_lst = null;

    /**
     * set the global system cache with the types of the csv files of the unit tests, which the caller restores
     * @return void
     */
    public static function set_system_cache(): void
    {
        global $sys;
        // global before the load, because e.g. the change fields read the change tables of the global cache
        $sys = new system_object(self::class);
        // a log entry would open the database, so it is only counted in errors and log_dropped, which a test can read
        $sys->log_writing = true;
        if (self::$typ_lst == null) {
            $sys->typ_lst->load_dummy();
            self::$typ_lst = $sys->typ_lst;
        }
        $sys->typ_lst = self::$typ_lst;
    }

    /**
     * needs the global system cache of system_cache() for the profile
     * @return user the system test user with the email profile like the normal test user of the unit tests
     */
    public static function user(): user
    {
        global $sys;
        $usr = new user();
        $usr->set(users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::EMAIL);
        return $usr;
    }

    /**
     * needs the global system cache of system_cache() for the profile
     * @return user the developer, whose profile may set the message ids of a component
     */
    public static function user_dev(): user
    {
        global $sys;
        $usr = new user();
        $usr->set(users::DEV_ID, users::DEV_NAME, users::DEV_EMAIL);
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::DEV);
        return $usr;
    }

    /**
     * needs the global system cache of system_cache() for the profile
     * @return user a user of whom only the ip is known, who may neither set a type nor a message id
     */
    public static function user_ip_only(): user
    {
        global $sys;
        $usr = new user();
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::IP_ONLY);
        return $usr;
    }

    /**
     * @param user $usr the user who has created the word
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return word the word as the backend holds it
     */
    public static function word(user $usr, int $id, string $name): word
    {
        $wrd = new word($usr);
        $wrd->set($id, $name);
        return $wrd;
    }

    /**
     * @param user $usr the user who has created the triple
     * @return triple "mathematical constant" based on "constant" (from) "is part of" (verb) "mathematics" (to)
     */
    public static function triple(user $usr): triple
    {
        $trp = new triple($usr);
        $trp->set(triple_names::MATH_CONST_ID, triple_names::MATH_CONST);
        $trp->set_from(self::word($usr, word_names::CONST_ID, word_names::CONST_NAME)->phrase());
        $trp->set_verb(new verb(verbs::PART_ID, verbs::PART_NAME, verbs::PART));
        $trp->set_to(self::word($usr, words::MATH_ID, words::MATH)->phrase());
        return $trp;
    }

    /**
     * @param user $usr the user who has created the views and the relation
     * @return view_relation the relation from the word view (parent) to the table view (child)
     */
    public static function view_relation(user $usr): view_relation
    {
        $mrl = new view_relation($usr);
        $mrl->set_fob(self::view($usr, views::WORD_ID, views::WORD_NAME));
        $mrl->set_tob(self::view($usr, views::TABLE_ID, views::TABLE_NAME));
        return $mrl;
    }

    /**
     * @param user $usr the user who has created the view
     * @param int $id the database id of the view
     * @param string $name the name of the view
     * @return view the view as the backend holds it
     */
    public static function view(user $usr, int $id, string $name): view
    {
        $msk = new view($usr);
        $msk->set($id, $name);
        return $msk;
    }

    /**
     * @param user $usr the user who has created the group
     * @param array $ids the phrase ids of the group e.g. up to four prime ids for the 64-bit key
     * @return group the group with the id of the given phrase ids
     */
    public static function group(user $usr, array $ids): group
    {
        $grp = new group($usr);
        $grp->set_id(new group_id()->get_id_by_ids($ids));
        return $grp;
    }

}
