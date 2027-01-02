<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;

final class ListBaseTest extends TestCase
{
    // the separator of the names in the plain name text of a list
    private const string NAME_SEPARATOR = ', ';
    // a part of an api answer that is not an object, e.g. an error text of the backend
    private const string API_PART_TEXT = 'backend not reachable';

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_api_mapper_list(): void
    {
        $test_name = 'each object of the api answer is added to the list';
        $src_lst = new source_list();
        $src = new source();
        $msg = $src_lst->api_mapper_list($this->sources_json(), $src);
        $ids = $src_lst->id_lst();
        $is_ok = $msg->is_ok();
        $this->assertSame([sources::SIB_ID, sources::WIKIDATA_ID], $ids, $test_name);
        $this->assertTrue($is_ok, $test_name);

        $test_name = 'a part of the api answer that is no object is logged and not added';
        global $sys;
        // the warning is logged, which needs the db consts of env.php, so a busy log writer drops it
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $src_lst = new source_list();
        $src_lst->api_mapper_list([self::API_PART_TEXT], $src);
        $cnt = $src_lst->count();
        $dropped = $sys->log_dropped;
        $this->assertSame(0, $cnt, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_name_text(): void
    {
        $test_name = 'the names of the list are joined in the order of the list';
        $src_lst = new source_list();
        $src = new source();
        $src_lst->api_mapper_list($this->sources_json(), $src);
        $names = $src_lst->name_text();
        $this->assertSame(sources::SIB . self::NAME_SEPARATOR . sources::WIKIDATA, $names, $test_name);

        $test_name = 'a list without objects has no names';
        $src_lst = new source_list();
        $names = $src_lst->name_text();
        $this->assertSame('', $names, $test_name);
    }

    /**
     * @return array the api answer with two sources
     */
    private function sources_json(): array
    {
        return [
            [json_fields::ID => sources::SIB_ID, json_fields::NAME => sources::SIB],
            [json_fields::ID => sources::WIKIDATA_ID, json_fields::NAME => sources::WIKIDATA],
        ];
    }
}
