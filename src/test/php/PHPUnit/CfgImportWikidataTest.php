<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\import\import_wikidata;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

final class CfgImportWikidataTest extends TestCase
{
    // a wikidata id that has no answer file in the folder of the offline unit tests
    private const string ID_WITHOUT_ANSWER = refs::HEALTH_WIKIDATA_KEY;

    public function test_entity_id(): void
    {
        $test_name = 'the id of the entity is read from the wikidata json';
        $imp = new import_wikidata();
        $ent_id = $imp->entity_id($this->entity_json_zurich());
        $this->assertSame(refs::ZURICH_CITY_WIKIDATA_KEY, $ent_id, $test_name);

        $test_name = 'a text that is no json has no entity id';
        $imp = new import_wikidata();
        $ent_id = $imp->entity_id('');
        $this->assertSame('', $ent_id, $test_name);
    }

    public function test_property_ids(): void
    {
        $test_name = 'the properties of the claims of the entity are found';
        $imp = new import_wikidata();
        $prp_ids = $imp->property_ids($this->entity_json_zurich());
        $this->assertSame([refs::POPULATION_WIKIDATA_PROPERTY_KEY], $prp_ids, $test_name);

        $test_name = 'a json without entity has no properties';
        $imp = new import_wikidata();
        $prp_ids = $imp->property_ids(json_encode([]));
        $this->assertSame([], $prp_ids, $test_name);
    }

    public function test_property_json(): void
    {
        $test_name = 'the property json names the property as its entity';
        $imp = new import_wikidata();
        $prp_json = import_wikidata::property_json(refs::POPULATION_WIKIDATA_PROPERTY_KEY);
        $ent_id = $imp->entity_id($prp_json);
        $this->assertSame(refs::POPULATION_WIKIDATA_PROPERTY_KEY, $ent_id, $test_name);

        $test_name = 'the property json has no claims of its own';
        $imp = new import_wikidata();
        $prp_json = import_wikidata::property_json(refs::POPULATION_WIKIDATA_PROPERTY_KEY);
        $prp_ids = $imp->property_ids($prp_json);
        $this->assertSame([], $prp_ids, $test_name);
    }

    public function test_for_page(): void
    {
        $test_name = 'a page waits for wikidata only as long as for wikipedia';
        $imp = new import_wikidata();
        $imp->for_page();
        $timeout = $imp->timeout();
        $this->assertSame(import_wikidata::READ_TIMEOUT, $timeout, $test_name);

        $test_name = 'a page never repeats a failed request';
        $imp = new import_wikidata();
        $imp->for_page();
        $is_retried = $imp->is_retried();
        $this->assertFalse($is_retried, $test_name);
    }

    public function test_get_entity_json(): void
    {
        $test_name = 'the entity json of an offline test is read from its answer file';
        $msg = new user_message();
        $imp = new import_wikidata(test_paths::IMPORT_WIKIDATA_UNIT);
        $ent_json = $imp->get_entity_json(refs::ZURICH_CITY_WIKIDATA_KEY, $msg);
        $ent_id = $imp->entity_id($ent_json);
        $this->assertSame(refs::ZURICH_CITY_WIKIDATA_KEY, $ent_id, $test_name);

        $test_name = 'an entity without answer file is empty and reported';
        $imp = new import_wikidata(test_paths::IMPORT_WIKIDATA_UNIT);
        $ent_json = $imp->get_entity_json(self::ID_WITHOUT_ANSWER, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame('', $ent_json, $test_name);
        $this->assertSame(msg_id::WIKIDATA_FIXTURE_MISSING, $err_id, $test_name);
    }

    public function test_instance_of_names(): void
    {
        $test_name = 'an item without answer file has no group names and is reported';
        $msg = new user_message();
        $imp = new import_wikidata(test_paths::IMPORT_WIKIDATA_UNIT);
        $names = $imp->instance_of_names(self::ID_WITHOUT_ANSWER, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame([], $names, $test_name);
        $this->assertSame(msg_id::WIKIDATA_FIXTURE_MISSING, $err_id, $test_name);
    }

    /**
     * @return string the wikidata json of the city of Zurich with only the population claim
     */
    private function entity_json_zurich(): string
    {
        $claims = [refs::POPULATION_WIKIDATA_PROPERTY_KEY => []];
        $entity = [import_wikidata::WD_ID => refs::ZURICH_CITY_WIKIDATA_KEY, import_wikidata::WD_CLAIMS => $claims];
        return json_encode([import_wikidata::WD_ENTITIES => [refs::ZURICH_CITY_WIKIDATA_KEY => $entity]]);
    }

}
