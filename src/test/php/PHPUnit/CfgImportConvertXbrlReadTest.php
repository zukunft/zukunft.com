<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\import\import_convert_xbrl;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the read of the XBRL instance document out of the zipped ABB fileset of the test resources and out of the folder
 * into which the test unpacks it
 */
final class CfgImportConvertXbrlReadTest extends TestCase
{
    // the root tag of an XBRL instance document
    private const string XBRL_TAG = '<xbrl';
    // a file name that is not part of the fileset
    private const string FILE_MISSING = 'abb-missing.xml';
    // the start of a file name with a folder part, which could leave the fileset folder
    private const string PARENT_FOLDER = '..' . DIRECTORY_SEPARATOR;

    // the folder of the fileset that a test has unpacked, which tearDown removes also after a failed assert
    private string $unpacked = '';

    protected function tearDown(): void
    {
        if ($this->unpacked != '') {
            $lib = new library();
            $lib->dir_remove($this->unpacked);
            $this->unpacked = '';
        }
        parent::tearDown();
    }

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
        // unpacked by the test, because git has only the zip of the fileset (.gitignore), so the fileset folder of the
        // test resources lacks the instance document in a new checkout e.g. of the ci; unpacked to the temp folder
        // like in import_tests, because the web user of an install cannot write to the test resources
        $this->unpacked = $conv_xbrl->unzip(test_files::IMPORT_XBRL_ABB_2013_ZIP, sys_get_temp_dir());
        $file_name = $conv_xbrl->instance_file_name(word_names::YEAR_2013);
        $xml = $conv_xbrl->read_instance_xml_from_folder($this->unpacked, $file_name);
        $this->assertStringContainsString(self::XBRL_TAG, $xml, $test_name);

        // the path leads back to the same instance document, so only the check of the folder part makes it empty
        $test_name = 'a file name with a folder part is not read';
        $outside = self::PARENT_FOLDER . basename($this->unpacked) . DIRECTORY_SEPARATOR . $file_name;
        $xml = $conv_xbrl->read_instance_xml_from_folder($this->unpacked, $outside);
        $this->assertSame('', $xml, $test_name);
    }

}
