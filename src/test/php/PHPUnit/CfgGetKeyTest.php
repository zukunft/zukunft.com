<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\component_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * get_key of the link and of the component link
 * the negative block of the link, a separator in a name, is in unit/sandbox_tests
 */
final class CfgGetKeyTest extends TestCase
{
    // the key of "mathematical constant": the names of the from phrase, the verb and the to phrase
    private const string KEY_MATH_CONST = word_names::CONST_NAME . sandbox_link::KEY_SEP
        . verbs::PART_NAME . sandbox_link::KEY_SEP . words::MATH;
    // the key of the word component at the first position of the word view
    private const string KEY_WORD_CMP = views::WORD_NAME . sandbox_link::KEY_SEP
        . component_link_types::ALWAYS_NAME . sandbox_link::KEY_SEP
        . components::WORD_NAME . sandbox_link::KEY_SEP . component_link::START_ORDER_NBR;

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_get_key_sandbox_link(): void
    {
        $test_name = 'the key of a triple are the names of the from phrase, the verb and the to phrase';
        $trp = CfgSandboxFixture::triple($this->usr);
        $key = $trp->get_key();
        $this->assertSame(self::KEY_MATH_CONST, $key, $test_name);
    }

    public function test_get_key_component_link(): void
    {
        $test_name = 'the key of a component link ends with its position';
        $lnk = $this->word_component_link(component_link::START_ORDER_NBR);
        $key = $lnk->get_key();
        $this->assertSame(self::KEY_WORD_CMP, $key, $test_name);

        $test_name = 'the same component at another position has another key';
        $lnk = $this->word_component_link(component_link::START_ORDER_NBR + 1);
        $key = $lnk->get_key();
        $this->assertNotSame(self::KEY_WORD_CMP, $key, $test_name);
    }

    /**
     * @param int $pos the position of the component in the view
     * @return component_link the link of the word component to the word view that always shows it
     */
    private function word_component_link(int $pos): component_link
    {
        $cmp = new component($this->usr);
        $cmp->set(components::WORD_ID, components::WORD_NAME);
        $lnk = new component_link($this->usr);
        $lnk->set_view(CfgSandboxFixture::view($this->usr, views::WORD_ID, views::WORD_NAME));
        $lnk->set_component($cmp);
        $lnk->set_predicate_id(component_link_types::ALWAYS_ID);
        $lnk->set_pos($pos);
        return $lnk;
    }

}
