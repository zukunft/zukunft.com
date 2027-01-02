<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\element\element;

final class WebElementTest extends TestCase
{

    public function test_link(): void
    {
        $test_name = 'the link of a verb element is the name of the verb';
        $elm = new element();
        $elm->obj = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $elm_lnk = $elm->link();
        $this->assertSame(verbs::IS_NAME, $elm_lnk, $test_name);

        $test_name = 'an element without a term has no link';
        $elm = new element();
        $elm_lnk = $elm->link();
        $this->assertSame('', $elm_lnk, $test_name);

        $test_name = 'an element of a verb without an id has no link';
        $elm = new element();
        $elm->obj = WebPhraseFixture::named_verb(0, verbs::IS, verbs::IS_NAME);
        $elm_lnk = $elm->link();
        $this->assertSame('', $elm_lnk, $test_name);
    }
}
