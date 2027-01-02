PREPARE pod_numbers_by_report FROM
   'SELECT (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_time >= ?
               AND sys_log_level_id >= ?) AS status_new_errors,
           (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_level_id >= ?
               AND sys_log_status_id <> ?) AS status_open_errors,
           (SELECT COUNT(*)
              FROM jobs
             WHERE end_time >= ?
               AND job_status_id = ?) AS status_failed_jobs,
           (SELECT COUNT(*)
              FROM jobs
             WHERE end_time IS NULL
               AND request_time < ?) AS status_delayed_jobs,
           (SELECT COUNT(*)
              FROM jobs
             WHERE end_time IS NULL) AS status_waiting_jobs,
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
              FROM system_times
             WHERE system_time_type_id = ?
               AND start_time >= ?
               AND milliseconds >= ?) AS status_slow_requests,
           (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_time >= ?
               AND sys_log_function_id = ?) AS admin_title_login_fails,
           (SELECT SUM(requests)
              FROM user_log
             WHERE session_end >= ?) AS admin_head_requests,
           (SELECT SUM(updated)
              FROM user_log
             WHERE session_end >= ?) AS admin_head_updates,
           (SELECT SUM(data_length + index_length)
              FROM information_schema.tables
             WHERE table_schema = DATABASE()) AS status_database_size';
