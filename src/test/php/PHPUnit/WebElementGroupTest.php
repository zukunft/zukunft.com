<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\web\element\element;
use Zukunft\ZukunftCom\main\php\web\element\element_group;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebElementGroupTest extends TestCase
{
    // the reference of the word Zurich and of the word Pi in a formula expression
    private const string ZH_SYMBOL = chars::WORD_START . word_names::ZH_ID . chars::WORD_END;
    private const string PI_SYMBOL = chars::WORD_START . word_names::PI_ID . chars::WORD_END;
    // between the symbols of the elements, which build_symbol joins with this literal
    private const string SYMBOL_SEP = ' ';

    public function test_build_symbol(): void
    {
        $test_name = 'the symbol of an element group joins the symbols of its elements';
        $msg = new user_message();
        $elm_grp = new element_group();
        $elm_grp->add($this->element(word_names::ZH_ID, self::ZH_SYMBOL), $msg);
        $elm_grp->add($this->element(word_names::PI_ID, self::PI_SYMBOL), $msg);
        $symbol = $elm_grp->build_symbol();
        $this->assertSame(self::ZH_SYMBOL . self::SYMBOL_SEP . self::PI_SYMBOL, $symbol, $test_name);

        $test_name = 'an element group whose elements have no symbol has no symbol';
        $msg = new user_message();
        $elm_grp = new element_group();
        $elm_grp->add($this->element(word_names::ZH_ID, null), $msg);
        $symbol = $elm_grp->build_symbol();
        $this->assertSame('', $symbol, $test_name);
    }

    /**
     * @param int $id the database id of the element
     * @param string|null $symbol the reference of the element in the formula expression, null for none
     * @return element the formula element with its symbol
     */
    private function element(int $id, ?string $symbol): element
    {
        $elm = new element();
        $elm->set_id($id);
        $elm->symbol = $symbol;
        return $elm;
    }
}
