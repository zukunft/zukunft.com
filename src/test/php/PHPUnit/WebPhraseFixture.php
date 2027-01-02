<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\types\phrase_type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\verbs as verb_types;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;

/**
 * the frontend words, triples, verbs and the request cache with the phrase types for the db-free web tests of the
 * phrases, which cannot use the factories of src/test/php/create, because they need the test environment
 */
final class WebPhraseFixture
{
    // the ids of the phrase types in the type cache of this fixture, because phrase_types has no id const for them
    public const int PERCENT_TYPE_ID = 31;
    public const int INFO_TYPE_ID = 33;
    public const int VALUE_QUALITY_TYPE_ID = 34;
    public const int CHEMICAL_FORMULA_TYPE_ID = 35;
    public const int MATH_CONST_TYPE_ID = 36;

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @param int|null $type_id the id of the phrase type in the type cache of this fixture, null for no type
     * @return phrase the word as a phrase, as the api sends it
     */
    public static function word_phrase(int $id, string $name, ?int $type_id = null): phrase
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $wrd->set_type_id($type_id);
        return $wrd->phrase();
    }

    /**
     * @param int $id the database id of the triple, which the phrase turns negative
     * @param string $name the name of the triple
     * @param phrase|null $from the from side, null for a triple known only by its id and name
     * @param verb|null $vrb the verb, null for a triple known only by its id and name
     * @param phrase|null $to the to side, null for a triple known only by its id and name
     * @param int|null $type_id the id of the phrase type in the type cache of this fixture, null for no type
     * @return triple the triple, as the api sends it
     */
    public static function named_triple(
        int     $id,
        string  $name,
        ?phrase $from = null,
        ?verb   $vrb = null,
        ?phrase $to = null,
        ?int    $type_id = null
    ): triple
    {
        $trp = new triple();
        $trp->set_id($id);
        $trp->set_name($name);
        if ($from != null) {
            $trp->set_from($from);
        }
        if ($vrb != null) {
            $trp->set_verb($vrb);
        }
        if ($to != null) {
            $trp->set_to($to);
        }
        $trp->set_type_id($type_id);
        return $trp;
    }

    /**
     * @param int $id the database id of the verb e.g. verbs::IS_ID
     * @param string $code_id the code id of the verb e.g. verbs::IS
     * @param string $name the name of the verb e.g. verbs::IS_NAME
     * @return verb the verb, as the api sends it
     */
    public static function named_verb(int $id, string $code_id, string $name): verb
    {
        $vrb = new verb();
        $vrb->set_id($id);
        $vrb->set_name($name);
        $vrb->set_code_id($code_id);
        return $vrb;
    }

    /**
     * @return data_object the request cache with the phrase types and the verbs of this fixture, but without phrases
     */
    public static function request_cache(): data_object
    {
        $dto = new data_object();
        $dto->typ_lst_cache = self::phrase_type_cache();
        return $dto;
    }

    /**
     * @return type_lists the type cache with the phrase types that the type checks of a phrase ask for and the verbs
     *                    that the symbol lookup and the verb cache ask for
     */
    public static function phrase_type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the type checks read
        $typ_lst = new type_lists();
        $typ_lst->phr_typ = new phrase_type_list();
        $typ_lst->phr_typ->set_from_json_array([
            self::type_json(phrase_types::NORMAL_ID, phrase_types::NORMAL, phrase_types::NORMAL_NAME),
            self::type_json(phrase_types::MEASURE_ID, phrase_types::MEASURE, phrase_types::MEASURE_NAME),
            self::type_json(phrase_types::SCALING_ID, phrase_types::SCALING, phrase_types::SCALING_NAME),
            self::type_json(self::PERCENT_TYPE_ID, phrase_types::PERCENT, phrase_types::PERCENT_NAME),
            self::type_json(self::INFO_TYPE_ID, phrase_types::INFO, phrase_types::INFO_NAME),
            self::type_json(self::VALUE_QUALITY_TYPE_ID, phrase_types::VALUE_QUALITY, phrase_types::VALUE_QUALITY_NAME),
            self::type_json(
                self::CHEMICAL_FORMULA_TYPE_ID, phrase_types::CHEMICAL_FORMULA, phrase_types::CHEMICAL_FORMULA_NAME),
            self::type_json(self::MATH_CONST_TYPE_ID, phrase_types::MATH_CONST, phrase_types::MATH_CONST_NAME),
        ], $msg);
        $typ_lst->vrb = new verb_types();
        $typ_lst->vrb->set_from_json_array([
            self::type_json(verbs::IS_ID, verbs::IS, verbs::IS_NAME),
            self::type_json(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME),
        ], $msg, verb::class);
        return $typ_lst;
    }

    /**
     * @param int $id the database id of the type or verb
     * @param string $code_id the code id of the type or verb
     * @param string $name the name of the type or verb
     * @return array the api json of one entry of a type list
     */
    private static function type_json(int $id, string $code_id, string $name): array
    {
        return [json_fields::ID => $id, json_fields::CODE_ID => $code_id, json_fields::NAME => $name];
    }
}
