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
        $empty = api_type_list::from_url_array([]);
        $this->assertFalse($empty->incl_related());
        $this->assertFalse($empty->incl_used());
        $this->assertFalse($empty->use_header());

        $with_base = api_type_list::from_url_array([], [api_types::HEADER]);
        $this->assertTrue($with_base->use_header());
        $this->assertFalse($with_base->incl_related());
        $this->assertFalse($with_base->incl_used());

        $both = api_type_list::from_url_array(
            [url_var::INCL_RELATED => '1', url_var::INCL_USED => '1'],
            [api_types::HEADER]
        );
        $this->assertTrue($both->use_header());
        $this->assertTrue($both->incl_related());
        $this->assertTrue($both->incl_used());

        $falsy = api_type_list::from_url_array(
            [url_var::INCL_RELATED => '0', url_var::INCL_USED => '']
        );
        $this->assertFalse($falsy->incl_related());
        $this->assertFalse($falsy->incl_used());
    }

    public function test_add_deduplicates_and_remove_reports_result(): void
    {
        $lst = new api_type_list();
        $lst->add(api_types::INCL_PHRASES);
        $lst->add(api_types::INCL_PHRASES);
        $lst->add(api_types::INCL_COMPONENTS);

        $this->assertSame([api_types::INCL_PHRASES, api_types::INCL_COMPONENTS], $lst->lst);
        $this->assertTrue($lst->include_phrases());
        $this->assertTrue($lst->include_components());
        $this->assertFalse($lst->link_details());

        $this->assertTrue($lst->remove(api_types::INCL_PHRASES));
        $this->assertFalse($lst->remove(api_types::INCL_PHRASES));
        $this->assertFalse($lst->include_phrases());
        $this->assertTrue($lst->include_components());
    }

    public function test_boolean_getters_and_values_related(): void
    {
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

        $this->assertTrue($lst->link_details());
        $this->assertTrue($lst->phrase_names());
        $this->assertTrue($lst->include_terms());
        $this->assertTrue($lst->include_views());
        $this->assertTrue($lst->include_sources());
        $this->assertTrue($lst->with_excluded());
        $this->assertTrue($lst->with_excluded_id());
        $this->assertTrue($lst->load_per_phrase());
        $this->assertTrue($lst->phrases_once());
        $this->assertFalse($lst->test_mode());

        $related = $lst->values_related();
        $this->assertTrue($related->include_phrases());
        $this->assertTrue($related->include_sources());
        $this->assertFalse($related->test_mode());

        $lst->add(api_types::TEST_MODE);
        $related_test = $lst->values_related();
        $this->assertTrue($related_test->include_phrases());
        $this->assertTrue($related_test->include_sources());
        $this->assertTrue($related_test->test_mode());
    }

}
