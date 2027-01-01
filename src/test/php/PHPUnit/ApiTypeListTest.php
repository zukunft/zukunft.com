<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

final class ApiTypeListTest extends TestCase
{

    public function test_from_url_array(): void
    {
        $test_name = 'an empty url array includes nothing';
        $empty = api_type_list::from_url_array([]);
        $this->assertFalse($empty->incl_related(), $test_name);
        $this->assertFalse($empty->incl_used(), $test_name);
        $this->assertFalse($empty->use_header(), $test_name);

        $test_name = 'the base types are used without url vars';
        $with_base = api_type_list::from_url_array([], [api_types::HEADER]);
        $this->assertTrue($with_base->use_header(), $test_name);
        $this->assertFalse($with_base->incl_related(), $test_name);
        $this->assertFalse($with_base->incl_used(), $test_name);

        $test_name = 'the url vars add related and used to the base types';
        $both = api_type_list::from_url_array(
            [url_var::INCL_RELATED => url_var::TRUE, url_var::INCL_USED => url_var::TRUE],
            [api_types::HEADER]
        );
        $this->assertTrue($both->use_header(), $test_name);
        $this->assertTrue($both->incl_related(), $test_name);
        $this->assertTrue($both->incl_used(), $test_name);

        $test_name = 'falsy url vars include nothing';
        $falsy = api_type_list::from_url_array(
            [url_var::INCL_RELATED => url_var::FALSE, url_var::INCL_USED => '']
        );
        $this->assertFalse($falsy->incl_related(), $test_name);
        $this->assertFalse($falsy->incl_used(), $test_name);
    }

    public function test_add_deduplicates_and_remove_reports_result(): void
    {
        $test_name = 'a type added twice is listed once';
        $lst = new api_type_list();
        $lst->add(api_types::INCL_PHRASES);
        $lst->add(api_types::INCL_PHRASES);
        $lst->add(api_types::INCL_COMPONENTS);
        $this->assertSame([api_types::INCL_PHRASES, api_types::INCL_COMPONENTS], $lst->lst, $test_name);
        $this->assertTrue($lst->include_phrases(), $test_name);
        $this->assertTrue($lst->include_components(), $test_name);
        $this->assertFalse($lst->link_details(), $test_name);

        $test_name = 'removing a listed type returns true';
        $this->assertTrue($lst->remove(api_types::INCL_PHRASES), $test_name);

        $test_name = 'removing a type that is not listed returns false';
        $this->assertFalse($lst->remove(api_types::INCL_PHRASES), $test_name);

        $test_name = 'a removed type is no longer included';
        $this->assertFalse($lst->include_phrases(), $test_name);
        $this->assertTrue($lst->include_components(), $test_name);
    }

    public function test_boolean_getters_and_values_related(): void
    {
        $test_name = 'the getters of the listed types are true';
        $lst = new api_type_list([
            api_types::LINK_DETAILS,
            api_types::PHRASE_NAMES,
            api_types::INCL_TERMS,
            api_types::INCL_VIEWS,
            api_types::INCL_SOURCES,
            api_types::WITH_EXCLUDED,
            api_types::WITH_EXCLUDED_ID,
            api_types::LOAD_PER_PHRASE,
            api_types::PHRASES_ONCE,
        ]);
        $this->assertTrue($lst->link_details(), $test_name);
        $this->assertTrue($lst->phrase_names(), $test_name);
        $this->assertTrue($lst->include_terms(), $test_name);
        $this->assertTrue($lst->include_views(), $test_name);
        $this->assertTrue($lst->include_sources(), $test_name);
        $this->assertTrue($lst->with_excluded(), $test_name);
        $this->assertTrue($lst->with_excluded_id(), $test_name);
        $this->assertTrue($lst->load_per_phrase(), $test_name);
        $this->assertTrue($lst->phrases_once(), $test_name);

        $test_name = 'the getter of a type that is not listed is false';
        $this->assertFalse($lst->test_mode(), $test_name);

        $test_name = 'the values related list includes phrases and sources without test mode';
        $related = $lst->values_related();
        $this->assertTrue($related->include_phrases(), $test_name);
        $this->assertTrue($related->include_sources(), $test_name);
        $this->assertFalse($related->test_mode(), $test_name);

        $test_name = 'the values related list keeps the test mode';
        $lst->add(api_types::TEST_MODE);
        $related_test = $lst->values_related();
        $this->assertTrue($related_test->include_phrases(), $test_name);
        $this->assertTrue($related_test->include_sources(), $test_name);
        $this->assertTrue($related_test->test_mode(), $test_name);
    }

    public function test_set_positive_and_negative(): void
    {
        $test_name = 'the set types are included';
        $lst = new api_type_list();
        $lst->set([api_types::INCL_PHRASES, api_types::INCL_SOURCES]);
        $this->assertTrue($lst->include_phrases(), $test_name);
        $this->assertTrue($lst->include_sources(), $test_name);

        $test_name = 'a set removes the types that have been listed before';
        $lst->set([api_types::INCL_SOURCES]);
        $this->assertFalse($lst->include_phrases(), $test_name);
        $this->assertTrue($lst->include_sources(), $test_name);

        $test_name = 'an empty set includes nothing';
        $lst->set([]);
        $this->assertSame([], $lst->lst, $test_name);
        $this->assertFalse($lst->include_sources(), $test_name);
    }

    public function test_getters_of_similar_types_differ(): void
    {
        $test_name = 'the terms do not include the views';
        $lst = new api_type_list([api_types::INCL_TERMS]);
        $this->assertTrue($lst->include_terms(), $test_name);
        $this->assertFalse($lst->include_views(), $test_name);

        $test_name = 'the views do not include the terms';
        $lst = new api_type_list([api_types::INCL_VIEWS]);
        $this->assertTrue($lst->include_views(), $test_name);
        $this->assertFalse($lst->include_terms(), $test_name);

        $test_name = 'the phrase names do not name each phrase once';
        $lst = new api_type_list([api_types::PHRASE_NAMES]);
        $this->assertTrue($lst->phrase_names(), $test_name);
        $this->assertFalse($lst->phrases_once(), $test_name);

        $test_name = 'the phrases named once do not include the phrase names';
        $lst = new api_type_list([api_types::PHRASES_ONCE]);
        $this->assertTrue($lst->phrases_once(), $test_name);
        $this->assertFalse($lst->phrase_names(), $test_name);

        $test_name = 'the excluded objects do not include only their ids';
        $lst = new api_type_list([api_types::WITH_EXCLUDED]);
        $this->assertTrue($lst->with_excluded(), $test_name);
        $this->assertFalse($lst->with_excluded_id(), $test_name);

        $test_name = 'the ids of the excluded objects do not include the excluded objects';
        $lst = new api_type_list([api_types::WITH_EXCLUDED_ID]);
        $this->assertTrue($lst->with_excluded_id(), $test_name);
        $this->assertFalse($lst->with_excluded(), $test_name);
    }

}
