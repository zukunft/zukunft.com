<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;

/**
 * a connection without database that returns the given rows and remembers the writes
 */
final class CfgDbFixture extends sql_db
{
    // the names of the sql statements that write
    public array $writes = [];

    /**
     * @param array $rows the answer of each read in the order of the reads, where the last one is repeated:
     *                    false for a failed read and [] for no row
     */
    function __construct(private array $rows)
    {
        parent::__construct();
    }

    // the database users are not defined without the env file
    function use_role(string $role): void
    {
    }

    function get1(sql_par $qp, user_message $msg, string $debug_txt = ''): array|false|null
    {
        $row = $this->rows[0];
        if (count($this->rows) > 1) {
            array_shift($this->rows);
        }
        return $row;
    }

    function get(sql_par $qp, user_message $msg, string $debug_txt = ''): array|false
    {
        return $this->get1($qp, $msg);
    }

    function update(sql_par $qp, string $description, user_message $msg): bool
    {
        $this->writes[] = $qp->name;
        return true;
    }

    function insert(
        sql_par      $qp,
        string       $description,
        user_message $msg,
        sql_message  $sql_msg = new sql_message(),
        bool         $usr_tbl = false,
        bool         $is_val = false
    ): bool
    {
        $this->writes[] = $qp->name;
        return true;
    }

}
