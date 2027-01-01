<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;

/**
 * the backend system cache, words and lists for the db-free tests of the backend lists, which cannot use the
 * factories of src/test/php/create, because they need the test environment
 */
final class CfgListFixture
{

    /**
     * @return system_object the system cache with the phrase types, verbs and languages of the unit tests
     */
    public static function type_cache(): system_object
    {
        $sys = new system_object(self::class);
        // a log entry would open the database, so it is only counted in log_dropped, which a test can read
        $sys->log_writing = true;
        $sys->typ_lst->phr_typ->load_dummy();
        $sys->typ_lst->vrb->load_dummy();
        $sys->typ_lst->lan->load_dummy();
        return $sys;
    }

    /**
     * needs the global system cache of type_cache() for the type
     * @param user $usr the user of the list, because a list adds only the objects of its own user without a warning
     * @param int $id the database id of the word or 0 for a word that is not yet saved
     * @param string $name the name of the word
     * @param string $type_code_id the code id of the phrase type e.g. phrase_types::TIME or '' for a word without type
     * @return word the word as the backend holds it
     */
    public static function list_word(user $usr, int $id, string $name, string $type_code_id = ''): word
    {
        global $sys;
        $wrd = new word($usr);
        $wrd->set($id, $name);
        if ($type_code_id != '') {
            $wrd->type_id = $sys->typ_lst->phr_typ->id($type_code_id);
        }
        return $wrd;
    }

    /**
     * needs the global system cache of type_cache() for the type
     * @param user $usr the user of the list
     * @param int $id the database id of the word
     * @param string $name the name of the word e.g. word_names::YEAR_2020
     * @return word the word with the time type
     */
    public static function time_word(user $usr, int $id, string $name): word
    {
        return self::list_word($usr, $id, $name, phrase_types::TIME);
    }

    /**
     * a word without id is added by its name, because a list adds an object without id only by the name
     * @param user $usr the user of the list and the words
     * @param word ...$words the words of the list in this order
     * @return word_list the words as one list
     */
    public static function words_of(user $usr, word ...$words): word_list
    {
        $wrd_lst = new word_list($usr);
        foreach ($words as $wrd) {
            if ($wrd->id() == 0) {
                $wrd_lst->add_by_key($wrd);
            } else {
                $wrd_lst->add($wrd);
            }
        }
        return $wrd_lst;
    }

    /**
     * a word without id is added by its name, because a list adds an object without id only by the name
     * @param user $usr the user of the list and the words
     * @param word ...$words the words of the list in this order
     * @return phrase_list the words as one phrase list
     */
    public static function phrases_of(user $usr, word ...$words): phrase_list
    {
        $phr_lst = new phrase_list($usr);
        foreach ($words as $wrd) {
            if ($wrd->id() == 0) {
                $phr_lst->add_by_key($wrd->phrase());
            } else {
                $phr_lst->add($wrd->phrase());
            }
        }
        return $phr_lst;
    }

}
