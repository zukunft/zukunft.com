PREPARE pod_numbers_by_critical (timestamp, bigint, timestamp, bigint, bigint, bigint, bigint, timestamp, bigint) AS
    SELECT (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_time >= $1
               AND sys_log_level_id >= $2) AS status_fatal_errors,
           (SELECT COUNT(*)
              FROM (SELECT user_id
                      FROM user_log
                     WHERE session_end >= $3
                  GROUP BY user_id
                    HAVING SUM(requests) >= $4
                        OR SUM(updated) >= $5
                        OR SUM(request_time) >= $6
                        OR SUM(update_time) >= $7) AS l) AS status_critical_users,
           (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_time >= $8
               AND sys_log_function_id = $9) AS admin_title_login_fails;
