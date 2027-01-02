PREPARE pod_numbers_by_critical FROM
   'SELECT (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_time >= ?
               AND sys_log_level_id >= ?) AS status_fatal_errors,
           (SELECT COUNT(*)
              FROM (SELECT user_id
                      FROM user_log
                     WHERE session_end >= ?
                  GROUP BY user_id
                    HAVING SUM(requests) >= ?
                        OR SUM(updated) >= ?
                        OR SUM(request_time) >= ?
                        OR SUM(update_time) >= ?) AS l) AS status_critical_users,
           (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_time >= ?
               AND sys_log_function_id = ?) AS admin_title_login_fails';
