<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_relation;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the read only fields of the system pages, e.g. the weight of a triple, which a user sees but does not change
 */
final class WebSystemFormShowTest extends TestCase
{
    // a name with html, which a page must show as text
    private const string NAME_HTML = '<b>' . word_names::MATH . '</b>';
    // the big name of the word mathematics
    private const string NAME_BIG = '<' . html_base::H3 . '>' . word_names::MATH . '</' . html_base::H3 . '>';
    // a label with its separator, which is all that a field without value shows
    private const string URL_LABEL = msg_id::FORM_FIELD_URL->value . def::FALLBACK_LABEL_SEPARATOR;
    private const string FORMULA_NAME_LABEL =
        msg_id::FORM_FIELD_NAME_IN_FORMULAS->value . def::FALLBACK_LABEL_SEPARATOR;
    private const string WEIGHT_LABEL = msg_id::FORM_FIELD_WEIGHT->value . def::FALLBACK_LABEL_SEPARATOR;
    // the weight of a triple and the text that shows it
    private const float WEIGHT = 0.5;
    private const string WEIGHT_TEXT = '0.5';
    // the link to the page of the condition formula of a triple and the label of a triple without condition
    private const string CONDITION_LINK = url_var::ID . url_var::EQ . formula_names::SCALE_TO_SEC_ID . '">'
        . formula_names::SCALE_TO_SEC . '</' . html_base::A . '>';
    private const string CONDITION_LABEL =
        msg_id::FORM_FIELD_CONDITION_FORMULA->value . def::FALLBACK_LABEL_SEPARATOR;
    // the link to the page of the phrase that a formula is assigned to and the subtitle that lists these phrases
    private const string MINUTE_LINK = url_var::ID . url_var::EQ . word_names::MINUTE_ID . '">'
        . word_names::MINUTE . '</' . html_base::A . '>';
    private const string SUBTITLE_CLASS = html_base::CLASS_HTML . '="' . styles::SUBTITLE . '"';

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_label_with_html(): void
    {
        $test_name = 'the html behind the label is shown as html';
        $sfm = new system_form();
        $text = $sfm->label_with_html(self::NAME_HTML, msg_id::FORM_FIELD_URL);
        $this->assertStringContainsString(self::NAME_HTML, $text, $test_name);

        $test_name = 'a field without html shows only its label';
        $text = $sfm->label_with_html('', msg_id::FORM_FIELD_URL);
        $this->assertSame(self::URL_LABEL, $text, $test_name);
    }

    public function test_show_name_big(): void
    {
        $test_name = 'the name of the word is shown big';
        $msg = new user_message();
        $wrd = $this->math_word(word_names::MATH);
        $sfm = new system_form();
        $text = $sfm->show_name_big($wrd, $msg);
        $this->assertSame(self::NAME_BIG, $text, $test_name);

        $test_name = 'a name with html is shown as text';
        $wrd = $this->math_word(self::NAME_HTML);
        $text = $sfm->show_name_big($wrd, $msg);
        $this->assertStringNotContainsString(self::NAME_HTML, $text, $test_name);
    }

    public function test_show_name_in_formulas(): void
    {
        $test_name = 'the verb page shows the name of the verb in formulas';
        $msg = new user_message();
        $vrb = new verb();
        $vrb->api_mapper([
            json_fields::ID => verbs::MEASURE_ID,
            json_fields::NAME => verbs::MEASURE_NAME,
            json_fields::NAME_IN_FORMULA => verbs::MEASURE_NAME_FORMULA,
        ], $msg);
        $sfm = new system_form();
        $text = $sfm->show_name_in_formulas($vrb);
        $this->assertStringContainsString(verbs::MEASURE_NAME_FORMULA, $text, $test_name);

        $test_name = 'a verb without formula name shows only the label';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $text = $sfm->show_name_in_formulas($vrb);
        $this->assertSame(self::FORMULA_NAME_LABEL, $text, $test_name);
    }

    public function test_show_weight(): void
    {
        $test_name = 'the triple page shows the weight of the triple';
        $trp = WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI);
        $trp->weight = self::WEIGHT;
        $sfm = new system_form();
        $text = $sfm->show_weight($trp);
        $this->assertStringContainsString(self::WEIGHT_TEXT, $text, $test_name);

        $test_name = 'a triple without weight shows only the label';
        $trp = WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI);
        $text = $sfm->show_weight($trp);
        $this->assertSame(self::WEIGHT_LABEL, $text, $test_name);
    }

    public function test_show_condition_formula(): void
    {
        $test_name = 'the triple page links the condition formula of the triple';
        $trp = WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI);
        $trp->condition = $this->scale_formula();
        $sfm = new system_form();
        $text = $sfm->show_condition_formula($trp);
        $this->assertStringContainsString(self::CONDITION_LINK, $text, $test_name);

        $test_name = 'a triple without condition shows only the label';
        $trp = WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI);
        $text = $sfm->show_condition_formula($trp);
        $this->assertSame(self::CONDITION_LABEL, $text, $test_name);
    }

    public function test_title_formula(): void
    {
        $test_name = 'the formula title links the phrases that the formula is assigned to';
        $msg = new user_message();
        $frm = $this->scale_formula();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MINUTE_ID, word_names::MINUTE), $msg);
        $frm->phr_lst = $phr_lst;
        $sfm = new system_form();
        $text = $sfm->title_formula($frm, $msg);
        $this->assertStringContainsString(self::MINUTE_LINK, $text, $test_name);

        $test_name = 'the title of a formula without assigned phrases has no subtitle';
        $frm = $this->scale_formula();
        $text = $sfm->title_formula($frm, $msg);
        $this->assertStringNotContainsString(self::SUBTITLE_CLASS, $text, $test_name);
    }

    public function test_show_parent_view(): void
    {
        $test_name = 'the view relation page shows the name of the parent view';
        $mrl = new view_relation();
        $mrl->set_parent_view($this->word_view());
        $sfm = new system_form();
        $text = $sfm->show_parent_view($mrl);
        $this->assertSame(views::WORD_NAME, $text, $test_name);

        $test_name = 'a view relation without parent view shows no name';
        $text = $sfm->show_parent_view(new view_relation());
        $this->assertSame('', $text, $test_name);
    }

    public function test_show_child_view(): void
    {
        $test_name = 'the view relation page shows the name of the child view';
        $mrl = new view_relation();
        $mrl->set_child_view($this->word_view());
        $sfm = new system_form();
        $text = $sfm->show_child_view($mrl);
        $this->assertSame(views::WORD_NAME, $text, $test_name);

        $test_name = 'a view relation without child view shows no name';
        $text = $sfm->show_child_view(new view_relation());
        $this->assertSame('', $text, $test_name);
    }

    /**
     * @param string $name the name of the word, e.g. one with html to check the escaping
     * @return word the word with the id of mathematics and the given name
     */
    private function math_word(string $name): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::MATH_ID);
        $wrd->set_name($name);
        return $wrd;
    }

    /**
     * @return formula the formula that scales minutes to seconds with its id and name
     */
    private function scale_formula(): formula
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        return $frm;
    }

    /**
     * @return view the system view of a word with its id and name
     */
    private function word_view(): view
    {
        $msk = new view();
        $msk->set_id(views::WORD_ID);
        $msk->set_name(views::WORD_NAME);
        return $msk;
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
