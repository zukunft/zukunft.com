<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the backend system cache, words and triples for the db-free tests of the backend phrases, which cannot use the
 * factories of src/test/php/create, because they need the test environment
 */
final class CfgPhraseFixture
{
    // the seed id of the word year, which has no id const (see src/test/resources/unit/word/list.csv)
    public const int YEAR_ID = 106;

    /**
     * @return system_object the system cache with the phrase types and the verbs of the unit tests
     */
    public static function system_cache(): system_object
    {
        $sys = new system_object(self::class);
        // a log entry would open the database, so it is only counted in log_dropped, which a test can read
        $sys->log_writing = true;
        $sys->typ_lst->phr_typ->load_dummy();
        $sys->typ_lst->vrb->load_dummy();
        return $sys;
    }

    /**
     * needs the global system cache of system_cache() for the type
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @param string $type_code_id the code id of the phrase type e.g. phrase_types::TIME or '' for a word without type
     * @return word the word as the backend holds it
     */
    public static function typed_word(int $id, string $name, string $type_code_id = ''): word
    {
        global $sys;
        $wrd = new word(new user());
        $wrd->set($id, $name);
        if ($type_code_id != '') {
            $wrd->type_id = $sys->typ_lst->phr_typ->id($type_code_id);
        }
        return $wrd;
    }

    /**
     * needs the global system cache of system_cache() for the type
     * @param string $name the name given by the user or '' for a triple named by its generated name
     * @param string $type_code_id the code id of the phrase type e.g. phrase_types::TIME, '' for a triple without type
     * @return triple "Zurich (city)" based on "Zurich" (from) "is a" (verb) "city" (to)
     */
    public static function linked_triple(string $name = '', string $type_code_id = ''): triple
    {
        global $sys;
        $wrd_zh = self::typed_word(word_names::ZH_ID, word_names::ZH);
        $wrd_city = self::typed_word(word_names::CITY_ID, word_names::CITY);
        $trp = new triple(new user());
        $trp->set(triple_names::CITY_ZH_ID, $name);
        $trp->set_from($wrd_zh->phrase());
        $trp->set_verb_id(verbs::IS_ID);
        $trp->set_to($wrd_city->phrase());
        if ($type_code_id != '') {
            $trp->type_id = $sys->typ_lst->phr_typ->id($type_code_id);
        }
        return $trp;
    }

}
