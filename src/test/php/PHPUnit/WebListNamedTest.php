<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\word\word_list;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the functions of the frontend named list base class, called on a word list, which does not overwrite them
 */
final class WebListNamedTest extends TestCase
{
    // the row id of the hidden scaling type in db_code_links/phrase_types.csv, which has no const
    private const int HIDDEN_SCALING_TYPE_ID = 7;
    // the names of pi and Zurich in the order of the list and the name of pi as the body of its link
    private const array NAMES_PI_ZH = [word_names::PI, word_names::ZH];
    private const string LINE_PI_ZH = word_names::PI . ', ' . word_names::ZH;
    private const string PI_LINK_BODY = '>' . word_names::PI . '</' . html_base::A . '>';

    private mixed $ui_sys_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->ui_sys_keep = $ui_sys ?? null;
        // the hidden check reads the phrase types from the request cache
        $ui_sys = $this->type_cache();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->ui_sys_keep;
    }

    public function test_name_link(): void
    {
        $test_name = 'the names of the words are linked in one line';
        $msg = new user_message();
        $wrd_lst = $this->pi_and_zurich();
        $lnk_html = $wrd_lst->name_link($msg);
        $lnk_txt = strip_tags($lnk_html);
        $this->assertStringContainsString(self::PI_LINK_BODY, $lnk_html, $test_name);
        $this->assertSame(self::LINE_PI_ZH, $lnk_txt, $test_name);

        $test_name = 'a list without words links no name';
        $wrd_lst = new word_list();
        $lnk_html = $wrd_lst->name_link($msg);
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_names_linked(): void
    {
        $test_name = 'each visible word of the list is linked';
        $msg = new user_message();
        $wrd_lst = $this->pi_and_zurich();
        $lnk_lst = $wrd_lst->names_linked($msg);
        $lnk_txt = array_map('strip_tags', $lnk_lst);
        $this->assertSame(self::NAMES_PI_ZH, $lnk_txt, $test_name);

        $test_name = 'a hidden word is not linked';
        $wrd_lst = $this->only_one();
        $lnk_lst = $wrd_lst->names_linked($msg);
        $this->assertSame([], $lnk_lst, $test_name);
    }

    /**
     * @return data_object the request cache of WebPhraseFixture with the hidden scaling type
     */
    private function type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose types the hidden checks of the asserts read
        $dto = WebPhraseFixture::request_cache();
        $dto->typ_lst_cache->phr_typ->set_from_json_array([
            WebSmallFixture::type_json(
                self::HIDDEN_SCALING_TYPE_ID, phrase_types::SCALING_HIDDEN, phrase_types::SCALING_HIDDEN_NAME),
        ], $msg);
        return $dto;
    }

    /**
     * @return word_list the words pi and Zurich, which are both shown
     */
    private function pi_and_zurich(): word_list
    {
        $msg = new user_message(); // not reported: a fixture, whose words the asserts read
        $wrd_lst = new word_list();
        $wrd_lst->add($this->word(word_names::PI_ID, word_names::PI), $msg);
        $wrd_lst->add($this->word(word_names::ZH_ID, word_names::ZH), $msg);
        return $wrd_lst;
    }

    /**
     * @return word_list only the scaling word one, which is hidden
     */
    private function only_one(): word_list
    {
        $msg = new user_message(); // not reported: a fixture, whose word the asserts read
        $wrd_lst = new word_list();
        $wrd_lst->add($this->word(word_names::ONE_ID, word_names::ONE, self::HIDDEN_SCALING_TYPE_ID), $msg);
        return $wrd_lst;
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @param int|null $type_id the id of the phrase type in the type cache of this test, null for a normal word
     * @return word the word as the api sends it
     */
    private function word(int $id, string $name, ?int $type_id = null): word
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $wrd->set_type_id($type_id);
        return $wrd;
    }
}
