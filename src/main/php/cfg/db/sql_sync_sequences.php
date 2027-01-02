<?php

/*

    model/db/sql_sync_sequences.php - check and fix the sql sequences in all database dialects
    -------------------------------

    This file is part of zukunft.com - calc with words

    zukunft.com is free software: you can redistribute it and/or modify it
    under the terms of the GNU General Public License as
    published by the Free Software Foundation, either version 3 of
    the License, or (at your option) any later version.
    zukunft.com is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with zukunft.com. If not, see <http://www.gnu.org/licenses/agpl.html>.

    To contact the authors write to:
    gbi46 in GitHub and Timon Zielonka <timon@zukunft.com>

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\db;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_USER . 'user_message.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Exception;

class sql_sync_sequences
{

    private function sync_postgres($result, sql_db $db_con): user_message
    {
        global $debug;
        global $sys;
        $log_txt = $sys->log_txt;

        $msg = new user_message(); // the message IS the return value, so the caller merges it
        while ($row = pg_fetch_assoc($result)) {
            $sequence = $row['sequence_name'];
            $table = $row['table_name'];
            $column = $row['column_name'];
            if ($debug > 0) {
                $log_txt->echo_log("Checking sequence '$sequence' for table '$table' column '$column'...");
            }

            // Get max value of the column
            $col_id = pg_escape_identifier($db_con->postgres_link, $column);
            $tbl_id = pg_escape_identifier($db_con->postgres_link, $table);
            $seq_id = pg_escape_identifier($db_con->postgres_link, $sequence);
            $max_query = "SELECT MAX(" . $col_id . ") AS max_val FROM " . $tbl_id;
            $max_result = pg_query($db_con->postgres_link, $max_query);

            // Get current sequence value
            $curr_seq_query = "SELECT last_value FROM " . $seq_id;
            $curr_seq_result = pg_query($db_con->postgres_link, $curr_seq_query);

            if ($max_result !== false and $curr_seq_result !== false) {
                $max_row = pg_fetch_assoc($max_result);
                $max_val = $max_row['max_val'] ?? 0;
                $curr_seq_row = pg_fetch_assoc($curr_seq_result);
                $curr_val = $curr_seq_row['last_value'] ?? 0;

                // Compare and update if needed
                if ($max_val > $curr_val) {
                    $set_val_sql = "SELECT setval(" . pg_escape_literal($db_con->postgres_link, $sequence) . ", " . (int)$max_val . ")";
                    pg_query($db_con->postgres_link, $set_val_sql);
                    $log_txt->echo_log("Sequence '$sequence' updated to $max_val");
                } else {
                    if ($debug > 0) {
                        $log_txt->echo_log("Sequence '$sequence' is already up to date ($curr_val >= $max_val)");
                    }
                }
            }
        }
        return $msg;
    }

    private function sync_mysql($result, sql_db $db_con): user_message
    {
        global $debug;
        global $sys;
        $log_txt = $sys->log_txt;

        $msg = new user_message(); // the message IS the return value, so the caller merges it
        while ($row = mysqli_fetch_assoc($result)) {
            $table = $row['TABLE_NAME'];
            $column = $row['COLUMN_NAME'];

            if ($debug > 0) {
                $log_txt->echo_log("Checking AUTO_INCREMENT for table '$table' column '$column'...");
            }

            // Get max value
            $tbl_id = '`' . str_replace('`', '``', $table) . '`';
            $col_id = '`' . str_replace('`', '``', $column) . '`';
            $max_sql = "SELECT MAX(" . $col_id . ") AS max_val FROM " . $tbl_id;
            $max_result = mysqli_query($db_con->mysql, $max_sql);
            $max_row = ($max_result !== false) ? mysqli_fetch_assoc($max_result) : null;
            $max_val = (int)($max_row['max_val'] ?? 0);

            // Get current AUTO_INCREMENT value (WHERE Name = avoids LIKE '_' wildcard matching)
            $status_sql = "SHOW TABLE STATUS WHERE Name = '" . mysqli_real_escape_string($db_con->mysql, $table) . "'";
            $status_result = mysqli_query($db_con->mysql, $status_sql);
            $status_row = ($status_result !== false) ? mysqli_fetch_assoc($status_result) : null;
            $auto_increment = (int)($status_row['Auto_increment'] ?? 0);

            // Compare and update
            $next_ai = $max_val + 1;
            if ($next_ai > $auto_increment) {
                $set_ai_sql = "ALTER TABLE " . $tbl_id . " AUTO_INCREMENT = " . $next_ai;
                mysqli_query($db_con->mysql, $set_ai_sql);
                $log_txt->echo_log("→ Updated AUTO_INCREMENT for '$table' to " . $next_ai);
            } else {
                if ($debug > 0) {
                    $log_txt->echo_log("→ AUTO_INCREMENT for '$table' is already up to date ($auto_increment >= $next_ai)");
                }
            }
        }
        return $msg;
    }

    public function sync(sql_db $db_con): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        switch ($db_con->db_type) {
            case sql_db::POSTGRES:
                $sql = "
                    SELECT t.relname AS table_name,
                        a.attname AS column_name,
                        s.relname AS sequence_name
                    FROM pg_class t
                    JOIN pg_attribute a ON t.oid = a.attrelid
                    JOIN pg_depend d ON d.refobjid = t.oid AND d.refobjsubid = a.attnum
                    JOIN pg_class s ON s.oid = d.objid
                    JOIN pg_namespace n ON n.oid = t.relnamespace
                    WHERE d.deptype = 'a'
                    AND s.relkind = 'S'
                    AND n.nspname = current_schema();
                ";

                $result = false;
                try {
                    $result = pg_query($db_con->postgres_link, $sql);
                } catch (Exception $e) {
                    $db_con->log_db_exception('sequence reset', $e, $sql);
                }
                if ($result !== false) {
                    $msg->merge($this->sync_postgres($result, $db_con));
                }
                break;
            case sql_db::MYSQL:
                $sql = "
                    SELECT TABLE_NAME, COLUMN_NAME
                    FROM INFORMATION_SCHEMA.COLUMNS
                    WHERE TABLE_SCHEMA = '" . mysqli_real_escape_string($db_con->mysql, SQL_DB_NAME_MYSQL) . "'
                    AND EXTRA = 'auto_increment';
                ";
                $result = mysqli_query($db_con->mysql, $sql);
                if ($result !== false) {
                    $msg->merge($this->sync_mysql($result, $db_con));
                }
        }
        return $msg;
    }

}
