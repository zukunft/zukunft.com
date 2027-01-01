<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\user_profile;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

/**
 * the frontend users and the profiles of the type cache for the db-free web tests, which cannot use
 * the factories of src/test/php/create, because they need the test environment
 */
final class WebUserFixture
{
    // the name of the admin profile in user_profiles.csv, which the navbar shows next to the username
    public const string PROFILE_ADMIN_NAME = 'admin';

    /**
     * @return type_lists the type cache with the ip only and the admin profile of user_profiles.csv
     */
    public static function type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose profiles the asserts of the rights check
        $usr_prf = new user_profile();
        $usr_prf->set_from_json_array([
            [
                json_fields::ID => user_profiles::NORMAL_ID,
                json_fields::CODE_ID => user_profiles::NORMAL,
                json_fields::NAME => user_profiles::NORMAL_NAME,
            ],
            [
                json_fields::ID => user_profiles::ADMIN_ID,
                json_fields::CODE_ID => user_profiles::ADMIN,
                json_fields::NAME => self::PROFILE_ADMIN_NAME,
            ],
        ], $msg);
        $typ_lst = new type_lists();
        $typ_lst->usr_pro = $usr_prf;
        return $typ_lst;
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return user the frontend admin user, whose rights come from the admin profile
     */
    public static function admin(user_message $msg): user
    {
        return self::user_of_profile(users::SYSTEM_ADMIN_ID, users::SYSTEM_ADMIN_NAME, user_profiles::ADMIN_ID, $msg);
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return user a frontend user with the ip only profile, which has no admin rights
     */
    public static function ip_only(user_message $msg): user
    {
        return self::user_of_profile(users::TEST_USER_ID, users::TEST_USER_NAME, user_profiles::NORMAL_ID, $msg);
    }

    /**
     * @param int $id the database id of the user
     * @param string $name the name of the user
     * @param int $profile_id the id of the profile in the type cache, which decides the rights
     * @param user_message $msg to collect the problems of the api mapping
     * @return user the frontend user as the api sends it
     */
    private static function user_of_profile(int $id, string $name, int $profile_id, user_message $msg): user
    {
        $usr = new user();
        $usr->api_mapper([
            json_fields::ID => $id,
            json_fields::NAME => $name,
            json_fields::PROFILE_ID => $profile_id,
        ], $msg);
        return $usr;
    }
}
