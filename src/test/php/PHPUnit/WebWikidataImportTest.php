<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\wikidata_import;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebWikidataImportTest extends TestCase
{
    // the field of the wikidata id and the name of the submit of a form that writes
    private const string KEY_FIELD = html_base::NAME . '="' . url_var::EXTERNAL_KEY . '"';
    private const string SUBMIT_FIELD = html_base::NAME . '="' . url_var::POST_SUBMIT . '"';

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_key_form(): void
    {
        $test_name = 'the admin enters the wikidata id of the entity to import';
        $this->set_id_translator();
        $imp = new wikidata_import();
        $form_html = $imp->key_form();
        $this->assertStringContainsString(self::KEY_FIELD, $form_html, $test_name);

        $test_name = 'the form only opens the preview, so it has no submit that writes';
        $form_html = $imp->key_form();
        $this->assertStringNotContainsString(self::SUBMIT_FIELD, $form_html, $test_name);
    }

    public function test_confirmed_import(): void
    {
        $test_name = 'a confirm without requesting user imports nothing and says why';
        $msg = new user_message();
        $imp = new wikidata_import();
        $imp->confirmed_import([url_var::EXTERNAL_KEY => refs::ZURICH_CITY_WIKIDATA_KEY], $msg);
        $has_msg = $msg->has_msg_id(msg_id::USER_MISSING);
        $this->assertTrue($has_msg, $test_name);
    }

    /**
     * a translator that shows the message id, so that no label depends on a language
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }
}
