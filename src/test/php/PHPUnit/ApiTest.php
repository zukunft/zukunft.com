<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\url_var;

final class ApiTest extends TestCase
{
    // the api url of the component links, whose route names the class in camel case
    private const string URL_COMPONENT_LINK = THIS_URL . url_var::API_PATH . 'componentLink';
    // the separator of the words of a class name, which an api route does not use
    private const string CLASS_NAME_SEP = '_';

    public function test_class_to_url(): void
    {
        $test_name = 'the api url of a class names the class in camel case';
        $url = new api()->class_to_url(component_link::class);
        $this->assertSame(self::URL_COMPONENT_LINK, $url, $test_name);

        $test_name = 'the api url of a class has no separator of the class name';
        $url = new api()->class_to_url(component_link::class);
        $this->assertStringNotContainsString(self::CLASS_NAME_SEP, $url, $test_name);
    }

}
