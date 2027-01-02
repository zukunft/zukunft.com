<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebGroupTest extends TestCase
{
    // between the phrase names, which phrase_names uses as its default
    private const string NAME_SEP = ', ';

    private mixed $ui_sys_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->ui_sys_keep = $ui_sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->ui_sys_keep;
    }

    public function test_set_dirty(): void
    {
        $test_name = 'after set_dirty the phrases of the group are indexed by their new id';
        $phr = WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI);
        $grp = new group();
        $grp->add($phr);
        // the first phrase list of the group builds the id index, which the change of the id below does not change
        $grp->phr_lst();
        $phr->set_id(word_names::ZH_ID);
        $grp->set_dirty();
        $phr_lst = $grp->phr_lst();
        $ids = $phr_lst->ids();
        $this->assertSame([word_names::ZH_ID], $ids, $test_name);

        $test_name = 'after set_dirty a group without phrases has no phrase ids';
        $grp = new group();
        $grp->set_dirty();
        $phr_lst = $grp->phr_lst();
        $ids = $phr_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_phrase_name_tip(): void
    {
        $test_name = 'the phrases shown in the header are not named again';
        $msg = new user_message();
        $grp = new group();
        $grp->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $grp->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH));
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        $tip_html = $grp->phrase_name_tip($phr_lst);
        $this->assertStringContainsString(word_names::PI, $tip_html, $test_name);
        $this->assertStringNotContainsString(word_names::ZH, $tip_html, $test_name);

        $test_name = 'a group whose phrases are all shown in the header has no tooltip names';
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI), $msg);
        $tip_html = $grp->phrase_name_tip($phr_lst);
        $this->assertSame('', $tip_html, $test_name);
    }

    public function test_has_percent(): void
    {
        $test_name = 'a group with a phrase of the type percent has a percent';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $grp = new group();
        $grp->add(WebPhraseFixture::word_phrase(words::PCT_ID, words::PCT, WebPhraseFixture::PERCENT_TYPE_ID));
        $has_pct = $grp->has_percent($msg);
        $this->assertTrue($has_pct, $test_name);

        $test_name = 'a group without a percent phrase has no percent';
        $grp = new group();
        $grp->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH));
        $has_pct = $grp->has_percent($msg);
        $this->assertFalse($has_pct, $test_name);
    }

    public function test_is_id_set(): void
    {
        $test_name = 'a group with an id has its id set';
        $grp = new group();
        $grp->set_id(groups::CH_2019_MIO);
        $is_set = $grp->is_id_set();
        $this->assertTrue($is_set, $test_name);

        $test_name = 'a new group has no id set';
        $grp = new group();
        $is_set = $grp->is_id_set();
        $this->assertFalse($is_set, $test_name);
    }

    public function test_phrase_names(): void
    {
        $test_name = 'the phrase names of a group are the names of its phrases';
        $grp = new group();
        $grp->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $grp->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH));
        $phr_names = $grp->phrase_names();
        $this->assertSame(word_names::PI . self::NAME_SEP . word_names::ZH, $phr_names, $test_name);

        $test_name = 'the phrases shown in the header are not named';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        $phr_names = $grp->phrase_names($phr_lst);
        $this->assertSame(word_names::PI, $phr_names, $test_name);

        $test_name = 'a group without phrases has no phrase names';
        $grp = new group();
        $phr_names = $grp->phrase_names();
        $this->assertSame('', $phr_names, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the name tip of a group names its phrases';
        $grp = new group();
        $grp->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $grp->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH));
        $tip_html = $grp->name_tip();
        $this->assertStringContainsString(word_names::ZH, $tip_html, $test_name);

        $test_name = 'the name tip of a group does not name the phrases of the header again';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        $tip_html = $grp->name_tip($phr_lst);
        $this->assertStringNotContainsString(word_names::ZH, $tip_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the id of an add url is already the id of the group';
        $msg = new user_message();
        $grp = new group();
        $grp->url_mapper([url_var::ACTION => url_var::CRUD_CREATE, url_var::ID => groups::CH_2019_MIO], $msg);
        $grp_id = $grp->id();
        $this->assertSame(groups::CH_2019_MIO, $grp_id, $test_name);

        $test_name = 'a url with only the name removes the id of the group';
        $grp->url_mapper([url_var::NAME => groups::TN_READ], $msg);
        $grp_id = $grp->id();
        $this->assertSame(0, $grp_id, $test_name);
    }
}
