<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebRefListTest extends TestCase
{
    // the id of the wikipedia reference type of ref_types.csv, for which ref_types has only the code id
    private const int REF_TYPE_WIKIPEDIA_ID = 1;
    // the impacts of the references, of which the reference of pi is the most relevant one
    private const float IMPACT_HIGH = 3.0;
    private const float IMPACT_LOW = 1.0;

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_get_by_phrase(): void
    {
        $test_name = 'the references of a phrase are selected';
        $msg = new user_message();
        $ref_lst = $this->ref_list();
        $phr = $this->phrase(word_names::MATH_ID, word_names::MATH);
        $sel_lst = $ref_lst->get_by_phrase($phr, $msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([refs::MATH_WIKIPEDIA_ID, refs::MATH_ID], $ids, $test_name);

        $test_name = 'a phrase without reference selects none';
        $phr = $this->phrase(word_names::E_SYMBOL_ID, word_names::E_SYMBOL);
        $sel_lst = $ref_lst->get_by_phrase($phr, $msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'no phrase selects no reference';
        $sel_lst = $ref_lst->get_by_phrase(null, $msg);
        $ids = $sel_lst->id_lst();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_get_by_type_id(): void
    {
        $test_name = 'the reference of a type is found';
        $ref_lst = $this->ref_list();
        $ref = $ref_lst->get_by_type_id(self::REF_TYPE_WIKIPEDIA_ID);
        $key = $ref?->external_key();
        $this->assertSame(refs::MATH_WIKIPEDIA_KEY, $key, $test_name);

        $test_name = 'no reference is found in a list without a reference of the type';
        $ref_lst = new ref_list();
        $ref = $ref_lst->get_by_type_id(self::REF_TYPE_WIKIPEDIA_ID);
        $this->assertNull($ref, $test_name);
    }

    public function test_sort_by_impact_and_type(): void
    {
        $test_name = 'the highest impact is first and the same impact is sorted by the name of the type';
        $this->set_ref_types();
        $ref_lst = $this->ref_list();
        $ref_lst->sort_by_impact_and_type();
        $ids = $ref_lst->id_lst();
        $this->assertSame([refs::PI_ID, refs::MATH_ID, refs::MATH_WIKIPEDIA_ID], $ids, $test_name);

        $test_name = 'the same impact and type is sorted by the external key';
        $msg = new user_message();
        $ref_lst = new ref_list();
        $phr_mth = $this->phrase(word_names::MATH_ID, word_names::MATH);
        $phr_pi = $this->phrase(word_names::PI_ID, word_names::PI);
        $ref_lst->add($this->ref(refs::MATH_ID, $phr_mth, ref_types::WIKIDATA_ID, refs::MATH_KEY), $msg);
        $ref_lst->add($this->ref(refs::PI_ID, $phr_pi, ref_types::WIKIDATA_ID, refs::PI_KEY), $msg);
        $ref_lst->sort_by_impact_and_type();
        $ids = $ref_lst->id_lst();
        $this->assertSame([refs::PI_ID, refs::MATH_ID], $ids, $test_name);

        $test_name = 'a list without references stays empty';
        $ref_lst = new ref_list();
        $ref_lst->sort_by_impact_and_type();
        $ids = $ref_lst->id_lst();
        $this->assertSame([], $ids, $test_name);
    }

    /**
     * @return ref_list the wikipedia and the wikidata reference of mathematics and the more relevant reference of pi
     */
    private function ref_list(): ref_list
    {
        $msg = new user_message();
        $ref_lst = new ref_list();
        $phr_mth = $this->phrase(word_names::MATH_ID, word_names::MATH);
        $phr_pi = $this->phrase(word_names::PI_ID, word_names::PI);
        $wp_ref = $this->ref(refs::MATH_WIKIPEDIA_ID, $phr_mth, self::REF_TYPE_WIKIPEDIA_ID, refs::MATH_WIKIPEDIA_KEY);
        $ref_lst->add($wp_ref, $msg);
        $ref_lst->add($this->ref(refs::MATH_ID, $phr_mth, ref_types::WIKIDATA_ID, refs::MATH_KEY), $msg);
        $pi_ref = $this->ref(refs::PI_ID, $phr_pi, ref_types::WIKIDATA_ID, refs::PI_KEY);
        $pi_ref->impact = self::IMPACT_HIGH;
        $ref_lst->add($pi_ref, $msg);
        return $ref_lst;
    }

    /**
     * @param int $id the id of the reference
     * @param phrase $phr the phrase of the reference
     * @param int $type_id the id of the reference type
     * @param string $key the id of the phrase in the external system
     * @return ref the reference with the low impact
     */
    private function ref(int $id, phrase $phr, int $type_id, string $key): ref
    {
        $ref = new ref();
        $ref->set_id($id);
        $ref->set_phrase($phr);
        $ref->set_predicate_id($type_id);
        $ref->set_external_key($key);
        $ref->impact = self::IMPACT_LOW;
        return $ref;
    }

    /**
     * @param int $id the phrase id
     * @param string $name the name of the phrase
     * @return phrase the phrase with the id and the name
     */
    private function phrase(int $id, string $name): phrase
    {
        $phr = new phrase();
        $phr->set_id($id);
        $phr->set_name($name);
        return $phr;
    }

    /**
     * the reference types of the frontend cache, because the order of the same impact uses their names
     */
    private function set_ref_types(): void
    {
        global $ui_sys;
        $msg = new user_message();
        $typ_lst = new type_list();
        $typ_lst->set_from_json_array([
            [
                json_fields::ID => self::REF_TYPE_WIKIPEDIA_ID,
                json_fields::CODE_ID => ref_types::WIKIPEDIA,
                json_fields::NAME => ref_types::WIKIPEDIA,
            ],
            [
                json_fields::ID => ref_types::WIKIDATA_ID,
                json_fields::CODE_ID => ref_types::WIKIDATA,
                json_fields::NAME => ref_types::WIKIDATA_NAME,
            ],
        ], $msg);
        $ui_sys = (object)['typ_lst_cache' => (object)['ref_typ' => $typ_lst]];
    }
}
