<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_base;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\types\ref_type;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class UiBaseTest extends TestCase
{
    // the separator of the phrase names of a group or a value
    private const string NAME_SEPARATOR = ', ';
    // a user-settable name with html and the same name as it is shown, escaped against stored xss
    private const string NAME_HTML = '<b>' . verbs::IS_NAME . '</b>';
    private const string NAME_ESCAPED = '&lt;b&gt;' . verbs::IS_NAME . '&lt;/b&gt;';

    public function test_verb_name(): void
    {
        $test_name = 'the name of the verb is shown';
        $base = new ui_base();
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $vrb_name = $base->verb_name($vrb);
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'the html of a verb name is escaped';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, self::NAME_HTML);
        $vrb_name = $base->verb_name($vrb);
        $this->assertSame(self::NAME_ESCAPED, $vrb_name, $test_name);

        $test_name = 'a verb without name shows no name';
        $vrb_empty = new verb();
        $vrb_name = $base->verb_name($vrb_empty);
        $this->assertSame('', $vrb_name, $test_name);
    }

    public function test_value_name(): void
    {
        $test_name = 'a value is named by its phrases';
        $base = new ui_base();
        $val = new value();
        $val->grp->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $val->grp->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH));
        $val_name = $base->value_name($val);
        $this->assertSame(word_names::PI . self::NAME_SEPARATOR . word_names::ZH, $val_name, $test_name);

        $test_name = 'a value without phrases has no name';
        $val = new value();
        $val_name = $base->value_name($val);
        $this->assertSame('', $val_name, $test_name);
    }

    public function test_group_name(): void
    {
        $test_name = 'a group without own name is named by its phrases';
        $base = new ui_base();
        $grp = new group();
        $grp->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $grp->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH));
        $grp_name = $base->group_name($grp);
        $this->assertSame(word_names::PI . self::NAME_SEPARATOR . word_names::ZH, $grp_name, $test_name);

        $test_name = 'a group without own name and without phrases has no name';
        $grp = new group();
        $grp_name = $base->group_name($grp);
        $this->assertSame('', $grp_name, $test_name);
    }

    public function test_reference_name(): void
    {
        $test_name = 'the name of the reference type is shown';
        $base = new ui_base();
        $ref_typ = new ref_type(ref_types::WIKIDATA_ID, ref_types::WIKIDATA, ref_types::WIKIDATA_NAME);
        $ref_name = $base->reference_name($ref_typ);
        $this->assertSame(ref_types::WIKIDATA_NAME, $ref_name, $test_name);

        $test_name = 'without a reference no name is shown';
        $ref_name = $base->reference_name();
        $this->assertSame('', $ref_name, $test_name);
    }

    public function test_language_name(): void
    {
        $test_name = 'the name of the language is shown';
        $base = new ui_base();
        $lan = new language(languages::DEFAULT_ID, languages::DEFAULT, languages::DEFAULT_NAME);
        $lan_name = $base->language_name($lan);
        $this->assertSame(languages::DEFAULT_NAME, $lan_name, $test_name);

        $test_name = 'without a language no name is shown';
        $lan_name = $base->language_name();
        $this->assertSame('', $lan_name, $test_name);
    }

    public function test_phrase_name(): void
    {
        $test_name = 'the name of the phrase is shown';
        $base = new ui_base();
        $phr = WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI);
        $phr_name = $base->phrase_name($phr);
        $this->assertSame(word_names::PI, $phr_name, $test_name);

        $test_name = 'a phrase without name shows no name';
        $phr = new phrase();
        $phr_name = $base->phrase_name($phr);
        $this->assertSame('', $phr_name, $test_name);
    }

    public function test_source_name(): void
    {
        $test_name = 'the name of the source is shown';
        $base = new ui_base();
        $src = new source();
        $src->set_name(sources::SIB);
        $src_name = $base->source_name($src);
        $this->assertSame(sources::SIB, $src_name, $test_name);

        $test_name = 'without a source no name is shown';
        $src_name = $base->source_name();
        $this->assertSame('', $src_name, $test_name);
    }

    public function test_triple_name(): void
    {
        $test_name = 'the name of the triple is shown';
        $base = new ui_base();
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $trp_name = $base->triple_name($trp);
        $this->assertSame(triple_names::CITY_ZH, $trp_name, $test_name);

        $test_name = 'the html of a triple name is escaped';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, self::NAME_HTML);
        $trp_name = $base->triple_name($trp);
        $this->assertSame(self::NAME_ESCAPED, $trp_name, $test_name);
    }
}
