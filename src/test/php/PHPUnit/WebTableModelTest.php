<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\value\table_model;
use Zukunft\ZukunftCom\test\php\const\triple_names;

/**
 * a translated row label is the link list of the translated phrases
 */
final class WebTableModelTest extends TestCase
{
    // the label of the row of the major column as the table has created it
    private const string ROW_LABEL = 'major column row';
    private const array ROW_LABELS = [triple_names::SYSTEM_COLUMN_MAJOR => self::ROW_LABEL];

    public function test_shown_labels(): void
    {
        $test_name = 'the row label of a page in German shows the German name';
        $model = new table_model();
        $phr = $this->major_column(triple_names::SYSTEM_COLUMN_MAJOR);
        $model->lan_phr = [$phr->id() => $this->major_column(triple_names::SYSTEM_COLUMN_MAJOR_DE)];
        $labels = $model->shown_labels(self::ROW_LABELS, [triple_names::SYSTEM_COLUMN_MAJOR => [$phr]]);
        $label = $labels[triple_names::SYSTEM_COLUMN_MAJOR];
        $this->assertStringContainsString(triple_names::SYSTEM_COLUMN_MAJOR_DE, $label, $test_name);

        $test_name = 'the default language keeps the row labels';
        $model = new table_model();
        $labels = $model->shown_labels(self::ROW_LABELS, [triple_names::SYSTEM_COLUMN_MAJOR => [$phr]]);
        $label = $labels[triple_names::SYSTEM_COLUMN_MAJOR];
        $this->assertSame(self::ROW_LABEL, $label, $test_name);
    }

    /**
     * @param string $name the name of the major column tier in the language of the page
     * @return phrase the major column tier as the phrase of a number
     */
    private function major_column(string $name): phrase
    {
        return WebPhraseFixture::named_triple(triple_names::SYSTEM_COLUMN_MAJOR_ID, $name)->phrase();
    }
}
