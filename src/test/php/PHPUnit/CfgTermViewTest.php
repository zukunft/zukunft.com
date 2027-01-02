<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgTermViewTest extends TestCase
{
    // a style code id that view_styles.csv does not have
    private const string UNKNOWN_STYLE = 'not-a-style';
    // a link type id that view_link_types.csv does not have
    private const int UNKNOWN_TYPE_ID = 999;

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgViewFixture::system_with_types();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_set_term(): void
    {
        $test_name = 'the term of the link gives the name of the linked term';
        $usr = new user();
        $trm_msk = new term_view($usr);
        $trm_msk->set_term($this->city_term($usr, word_names::CITY_ID));
        $trm_name = $trm_msk->to_value();
        $this->assertSame(word_names::CITY, $trm_name, $test_name);

        $test_name = 'a term without id leaves the term id of the link zero';
        $usr = new user();
        $trm_msk = new term_view($usr);
        $trm_msk->set_term($this->city_term($usr, 0));
        $trm_id = $trm_msk->to_id();
        $this->assertSame(0, $trm_id, $test_name);

        $test_name = 'a link without term has no term name';
        $trm_msk = new term_view(new user());
        $trm_name = $trm_msk->to_value();
        $this->assertNull($trm_name, $test_name);
    }

    public function test_set_view(): void
    {
        $test_name = 'the view of the link gives its id';
        $usr = new user();
        $msk = new view($usr);
        $msk->set(views::START_ID, views::START_NAME);
        $trm_msk = new term_view($usr);
        $trm_msk->set_view($msk);
        $msk_id = $trm_msk->from_id();
        $this->assertSame(views::START_ID, $msk_id, $test_name);

        $test_name = 'a view without id leaves the view id of the link zero';
        $usr = new user();
        $msk = new view($usr);
        $msk->set_name(views::START_NAME);
        $trm_msk = new term_view($usr);
        $trm_msk->set_view($msk);
        $msk_id = $trm_msk->from_id();
        $this->assertSame(0, $msk_id, $test_name);
    }

    public function test_style(): void
    {
        $test_name = 'the style set by its id returns the id';
        $trm_msk = new term_view(new user());
        $trm_msk->set_style_by_id(view_styles::COL_SM_4_ID);
        $sty_id = $trm_msk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'the style id null removes the style';
        $trm_msk = new term_view(new user());
        $trm_msk->set_style_by_id(view_styles::COL_SM_4_ID);
        $trm_msk->set_style_by_id(null);
        $sty_id = $trm_msk->get_style_id();
        $this->assertNull($sty_id, $test_name);

        $test_name = 'the style set by its code id returns the id of the style';
        $usr = new user();
        $msg = new user_message($usr);
        $trm_msk = new term_view($usr);
        $trm_msk->set_style(view_styles::COL_SM_4, $msg);
        $sty_id = $trm_msk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'an unknown style code id is reported and removes the style';
        $usr = new user();
        $msg = new user_message($usr);
        $trm_msk = new term_view($usr);
        $trm_msk->set_style_by_id(view_styles::COL_SM_4_ID);
        $trm_msk->set_style(self::UNKNOWN_STYLE, $msg);
        $sty_id = $trm_msk->get_style_id();
        $msg_txt = $msg->text();
        $this->assertNull($sty_id, $test_name);
        $this->assertStringContainsString(self::UNKNOWN_STYLE, $msg_txt, $test_name);
    }

    public function test_predicate(): void
    {
        $test_name = 'the link type of a new link is the default link type';
        $trm_msk = new term_view(new user());
        $lnk_typ_name = $trm_msk->predicate_name();
        $this->assertSame(view_link_types::MAIN_WORD_NAME, $lnk_typ_name, $test_name);

        $test_name = 'a link without link type has no link type name';
        $trm_msk = new term_view(new user());
        $trm_msk->set_predicate_id(null);
        $lnk_typ_name = $trm_msk->predicate_name();
        $this->assertSame('', $lnk_typ_name, $test_name);

        $test_name = 'the link type code id of a link to the selected word';
        $trm_msk = new term_view(new user());
        $trm_msk->set_predicate(view_link_types::SELECTED_WORD);
        $lnk_code_id = $trm_msk->get_predicate_code_id();
        $this->assertSame(view_link_types::SELECTED_WORD, $lnk_code_id, $test_name);

        $test_name = 'an unknown link type id is named instead of the code id';
        $trm_msk = new term_view(new user());
        $trm_msk->set_predicate_id(self::UNKNOWN_TYPE_ID);
        $lnk_code_id = $trm_msk->get_predicate_code_id();
        $id_txt = strval(self::UNKNOWN_TYPE_ID);
        $this->assertStringContainsString($id_txt, $lnk_code_id, $test_name);
    }

    /**
     * @param user $usr the user of the word
     * @param int $id the database id of the word, zero for a word that is not yet saved
     * @return term the word city as a term
     */
    private function city_term(user $usr, int $id): term
    {
        $wrd = new word($usr);
        $wrd->set($id, word_names::CITY);
        return $wrd->term();
    }

}
