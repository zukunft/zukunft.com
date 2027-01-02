<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the functions of the frontend named list base class, called on a phrase list, which does not overwrite them
 */
final class WebSandboxListNamedTest extends TestCase
{
    // the name Zurich as the body of its tooltip span
    private const string ZH_TIP_BODY = '>' . word_names::ZH . '<';
    // the name Zurich as the body of its link
    private const string ZH_LINK_BODY = '>' . word_names::ZH . '</' . html_base::A . '>';

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
        // a translator that shows the message id, so that the tail of a shortened list depends on no language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_name_tip(): void
    {
        $test_name = 'the names of the list are shown with their tooltips';
        $msg = new user_message();
        $phr_lst = $this->pi_and_zurich($msg);
        $tip_html = $phr_lst->name_tip();
        $this->assertStringContainsString(self::ZH_TIP_BODY, $tip_html, $test_name);

        $test_name = 'a name after the limit is not shown';
        $tip_html = $phr_lst->name_tip(1);
        $this->assertStringNotContainsString(self::ZH_TIP_BODY, $tip_html, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the names of the list are linked to their page';
        $msg = new user_message();
        $phr_lst = $this->pi_and_zurich($msg);
        $lnk_html = $phr_lst->name_link();
        $this->assertStringContainsString(self::ZH_LINK_BODY, $lnk_html, $test_name);

        $test_name = 'a name after the limit of the list sorted by name is not linked';
        $lnk_html = $phr_lst->name_link([], 1);
        $this->assertStringNotContainsString(self::ZH_LINK_BODY, $lnk_html, $test_name);
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the words pi and Zurich as phrases
     */
    private function pi_and_zurich(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        return $phr_lst;
    }
}
