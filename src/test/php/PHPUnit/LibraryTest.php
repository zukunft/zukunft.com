<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\library;

final class LibraryTest extends TestCase
{

    // the folder below the system temp folder that the dir_remove tests create and remove, so no other folder is hit
    private const string TMP_DIR_NAME = 'zukunft_phpunit_dir_remove_';
    // the subfolder, the file and the link that the dir_remove tests create in the temp folder
    private const string SUB_DIR_NAME = 'sub';
    private const string FILE_NAME = 'file.txt';
    private const string LINK_NAME = 'link';
    // the content of the file, because an empty file is a special case of the file system
    private const string FILE_TEXT = 'dir_remove test';

    protected function tearDown(): void
    {
        // a failed test leaves no temp folder behind
        new library()->dir_remove($this->tmp_dir());
    }

    public function test_dir_remove(): void
    {
        $test_name = 'a folder with a subfolder and a file is removed';
        $lib = new library();
        $dir = $this->tmp_dir();
        $sub = $dir . DIRECTORY_SEPARATOR . self::SUB_DIR_NAME;
        mkdir($dir);
        mkdir($sub);
        file_put_contents($sub . DIRECTORY_SEPARATOR . self::FILE_NAME, self::FILE_TEXT);
        $removed = $lib->dir_remove($dir);
        $this->assertTrue($removed, $test_name);
        $this->assertDirectoryDoesNotExist($dir, $test_name);

        // a link is never followed, so that the files of another folder are never removed
        $test_name = 'a link to a folder is removed without the files of the folder';
        mkdir($dir);
        mkdir($sub);
        $file = $sub . DIRECTORY_SEPARATOR . self::FILE_NAME;
        file_put_contents($file, self::FILE_TEXT);
        $lnk = $dir . DIRECTORY_SEPARATOR . self::LINK_NAME;
        symlink($sub, $lnk);
        $removed = $lib->dir_remove($lnk);
        $this->assertTrue($removed, $test_name);
        $this->assertFileExists($file, $test_name);
        $is_lnk = is_link($lnk);
        $this->assertFalse($is_lnk, $test_name);
    }

    public function test_explain_missing(): void
    {
        $test_name = 'the message about different types names the type of the target and of the result';
        $lib = new library();
        $msg = $lib->explain_missing([], self::FILE_TEXT);
        $this->assertStringContainsString(gettype(self::FILE_TEXT) . ' and ' . gettype([]), $msg, $test_name);

        $test_name = '... but the same text has no message';
        $msg = $lib->explain_missing(self::FILE_TEXT, self::FILE_TEXT);
        $this->assertSame('', $msg, $test_name);
    }

    public function test_csv_clear_col(): void
    {
        $test_name = 'the last ip of a login is cleared, but not the fixed ip of the local admin';
        $lib = new library();
        $csv = ["user_id,user_name,ip_address\n", "2,local admin,localhost\n", "10,admin,::1\n", "11,julian,\n"];
        $result = $lib->csv_clear_col($csv, 'ip_address', 'localhost');
        $target = ["user_id,user_name,ip_address\n", "2,local admin,localhost\n", "10,admin,\n", "11,julian,\n"];
        $this->assertSame($target, $result, $test_name);

        $test_name = '... and without a value to keep all values are cleared';
        $result = $lib->csv_clear_col($csv, 'ip_address');
        $target = ["user_id,user_name,ip_address\n", "2,local admin,\n", "10,admin,\n", "11,julian,\n"];
        $this->assertSame($target, $result, $test_name);
    }

    /**
     * @return string the temp folder of the dir_remove tests, per process, so that two parallel test runs never meet
     */
    private function tmp_dir(): string
    {
        return sys_get_temp_dir() . DIRECTORY_SEPARATOR . self::TMP_DIR_NAME . getmypid();
    }

}
