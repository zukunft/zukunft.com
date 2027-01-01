<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\fig_ids;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgFigIdsTest extends TestCase
{
    // the id of the figure of the value of Pi as the text that set_by_txt reads
    private const string PI_ID_TXT = word_names::PI_ID . '';
    // the id of the figure of a result of Zurich as text, which is negative, because it is a result
    private const string ZH_RES_ID_TXT = -word_names::ZH_ID . '';
    // the figure ids of the value of Pi and the result of Zurich as one text
    private const string IDS_TXT = self::PI_ID_TXT . library::SEPARATOR . self::ZH_RES_ID_TXT;

    public function test_set_by_txt(): void
    {
        $test_name = 'the figure ids are read from the comma separated text';
        $ids = $this->no_ids();
        $ids->set_by_txt(self::IDS_TXT);
        $id_lst = $ids->lst;
        // equals, not same, because whether the ids stay text is open (see the suspected bugs of the dev-log)
        $this->assertEquals([word_names::PI_ID, -word_names::ZH_ID], $id_lst, $test_name);

        $test_name = 'the ids that have been set before are replaced';
        $ids = $this->no_ids();
        $ids->set_by_txt(self::IDS_TXT);
        $ids->set_by_txt(self::PI_ID_TXT);
        $id_lst = $ids->lst;
        $this->assertEquals([word_names::PI_ID], $id_lst, $test_name);
    }

    /**
     * @return fig_ids a figure id list without ids
     */
    private function no_ids(): fig_ids
    {
        return new fig_ids([]);
    }

}
