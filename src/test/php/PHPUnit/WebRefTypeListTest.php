<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\web\types\ref_type;
use Zukunft\ZukunftCom\main\php\web\types\ref_type_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebRefTypeListTest extends TestCase
{
    public function test_url(): void
    {
        $test_name = 'the url of a reference type is the base url of its pages';
        $typ_lst = $this->with_wikidata(new ref_type_list());
        $url = $typ_lst->url(ref_types::WIKIDATA_ID);
        $this->assertSame(ref_types::WIKIDATA_ITEM_URL, $url, $test_name);

        $test_name = 'a reference without type has no url';
        $url = $typ_lst->url(null);
        $this->assertSame('', $url, $test_name);
    }

    /**
     * @param ref_type_list $typ_lst an empty list of reference types
     * @return ref_type_list the given list with only wikidata and the url of its item pages
     */
    private function with_wikidata(ref_type_list $typ_lst): ref_type_list
    {
        $msg = new user_message(); // not reported: a fixture, whose url the asserts of the url read
        $typ_lst->set_from_json_array([
            [
                json_fields::ID => ref_types::WIKIDATA_ID,
                json_fields::CODE_ID => ref_types::WIKIDATA,
                json_fields::NAME => ref_types::WIKIDATA_NAME,
                json_fields::DESCRIPTION => ref_types::WIKIDATA_COM,
                json_fields::URL => ref_types::WIKIDATA_ITEM_URL,
            ],
        ], $msg, ref_type::class);
        return $typ_lst;
    }
}
