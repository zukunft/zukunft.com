<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;

final class CfgDbCachePageTest extends TestCase
{
    // the anti csrf token of the session that reads the cached page, no real token
    private const string TOKEN = 'bbbb2222';
    // the hidden token field of a cached page as stored and as served to the reading session
    private const string FIELD_STORED = 'value="' . db_cache_page::SESSION_TOKEN_PLACEHOLDER . '"';
    private const string FIELD_SERVED = 'value="' . self::TOKEN . '"';
    // a part of a cached page without token
    private const string FIELD_WITHOUT_TOKEN = 'value=""';

    public function test_restore_session_token(): void
    {
        $test_name = 'the token of the reading session is filled into the cached page';
        $html = db_cache_page::restore_session_token(self::FIELD_STORED, self::TOKEN);
        $this->assertSame(self::FIELD_SERVED, $html, $test_name);

        $test_name = 'a cached page without token placeholder is served unchanged';
        $html = db_cache_page::restore_session_token(self::FIELD_WITHOUT_TOKEN, self::TOKEN);
        $this->assertSame(self::FIELD_WITHOUT_TOKEN, $html, $test_name);
    }

}
