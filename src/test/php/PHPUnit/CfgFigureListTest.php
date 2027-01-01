<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgFigureListTest extends TestCase
{
    // the ids of the figures of the values of Pi and the city, which are the ids of their single word groups
    private const string PI_CITY_IDS_TXT = word_names::PI_ID . library::SEPARATOR . word_names::CITY_ID;

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_ids_txt(): void
    {
        $test_name = 'the ids of the figures are shown as one text';
        $msg = new user_message($this->usr);
        $fig_lst = new figure_list($this->usr);
        $fig_lst->add($this->word_value(word_names::PI_ID, word_names::PI)->figure(), $msg);
        $fig_lst->add($this->word_value(word_names::CITY_ID, word_names::CITY)->figure(), $msg);
        $ids_txt = $fig_lst->ids_txt();
        $this->assertSame(self::PI_CITY_IDS_TXT, $ids_txt, $test_name);

        $test_name = 'a list without figures has an empty id text';
        $fig_lst = new figure_list($this->usr);
        $ids_txt = $fig_lst->ids_txt();
        $this->assertSame('', $ids_txt, $test_name);
    }

    public function test_filter_readable_by(): void
    {
        $test_name = 'the figure of a public value is readable by another user';
        $msg = new user_message($this->usr);
        $other = $this->partner_user();
        $fig_lst = new figure_list($this->usr);
        $fig_lst->add($this->word_value(word_names::PI_ID, word_names::PI)->figure(), $msg);
        $fig_lst->filter_readable_by($other, $msg);
        $fig_cnt = $fig_lst->count();
        $this->assertSame(1, $fig_cnt, $test_name);

        $test_name = 'the figure of a private value is not readable by another user';
        global $sys;
        $val = $this->word_value(word_names::CITY_ID, word_names::CITY);
        $val->set_owner_id($this->usr->id());
        $val->set_share_id($sys->typ_lst->shr_typ->id(share_types::PRIVATE));
        $fig_lst = new figure_list($this->usr);
        $fig_lst->add($val->figure(), $msg);
        $fig_lst->filter_readable_by($other, $msg);
        $fig_cnt = $fig_lst->count();
        $this->assertSame(0, $fig_cnt, $test_name);
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return value the number pi for the given word, so that the figure id is the id of the word
     */
    private function word_value(int $id, string $name): value
    {
        $wrd = CfgFormulaFixture::word($this->usr, $id, $name);
        $val = new value($this->usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($this->usr, [$wrd]));
        $val->set_number(values::PI);
        return $val;
    }

    /**
     * @return user the test partner without profile, so neither an admin nor a system user
     */
    private function partner_user(): user
    {
        $usr = new user();
        $usr->set(users::SYSTEM_TEST_PARTNER_ID, users::SYSTEM_TEST_PARTNER_NAME);
        return $usr;
    }

}
