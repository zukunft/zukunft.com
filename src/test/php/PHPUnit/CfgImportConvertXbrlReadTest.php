<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\import\import_convert_xbrl;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the read of the XBRL instance document out of the zipped and the unpacked ABB fileset of the test resources
 */
final class CfgImportConvertXbrlReadTest extends TestCase
{
    // the root tag of an XBRL instance document
    private const string XBRL_TAG = '<xbrl';
    // a file name that is not part of the fileset
    private const string FILE_MISSING = 'abb-missing.xml';
    // a file name with a folder part, which would leave the fileset folder
    private const string FILE_OUTSIDE = '../abb-20131231.xml';

    public function test_read_instance_xml(): void
    {
        $test_name = 'the instance document is read out of the zipped fileset';
        $conv_xbrl = new import_convert_xbrl;
        $file_name = $conv_xbrl->instance_file_name(word_names::YEAR_2013);
        $xml = $conv_xbrl->read_instance_xml(test_files::IMPORT_XBRL_ABB_2013_ZIP, $file_name);
        $this->assertStringContainsString(self::XBRL_TAG, $xml, $test_name);

        $test_name = 'a file that is not part of the zipped fileset is empty';
        $xml = $conv_xbrl->read_instance_xml(test_files::IMPORT_XBRL_ABB_2013_ZIP, self::FILE_MISSING);
        $this->assertSame('', $xml, $test_name);
    }

    public function test_read_instance_xml_from_folder(): void
    {
        $test_name = 'the instance document is read out of the unpacked fileset';
        $conv_xbrl = new import_convert_xbrl;
        $file_name = $conv_xbrl->instance_file_name(word_names::YEAR_2013);
        $xml = $conv_xbrl->read_instance_xml_from_folder(test_files::IMPORT_XBRL_ABB_2013_DIR, $file_name);
        $this->assertStringContainsString(self::XBRL_TAG, $xml, $test_name);

        $test_name = 'a file name with a folder part is not read';
        $xml = $conv_xbrl->read_instance_xml_from_folder(test_files::IMPORT_XBRL_ABB_2013_DIR, self::FILE_OUTSIDE);
        $this->assertSame('', $xml, $test_name);
    }

}
