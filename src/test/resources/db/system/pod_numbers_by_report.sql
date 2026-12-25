PREPARE pod_numbers_by_report (timestamp, bigint, bigint, bigint, timestamp, bigint, timestamp, timestamp, bigint, bigint, bigint, bigint, bigint, timestamp, bigint, timestamp, bigint, timestamp, timestamp) AS
    SELECT (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_time >= $1
               AND sys_log_level_id >= $2) AS status_new_errors,
           (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_level_id >= $3
               AND sys_log_status_id <> $4) AS status_open_errors,
           (SELECT COUNT(*)
              FROM jobs
             WHERE end_time >= $5
               AND job_status_id = $6) AS status_failed_jobs,
           (SELECT COUNT(*)
              FROM jobs
             WHERE end_time IS NULL
               AND request_time < $7) AS status_delayed_jobs,
           (SELECT COUNT(*)
              FROM jobs
             WHERE end_time IS NULL) AS status_waiting_jobs,
           (SELECT COUNT(*)
              FROM (SELECT user_id
                      FROM user_log
                     WHERE session_end >= $8
                  GROUP BY user_id
                    HAVING SUM(requests) >= $9
                        OR SUM(updated) >= $10
                        OR SUM(request_time) >= $11
                        OR SUM(update_time) >= $12) AS l) AS status_critical_users,
           (SELECT COUNT(*)
              FROM system_times
             WHERE system_time_type_id = $13
               AND start_time >= $14
               AND milliseconds >= $15) AS status_slow_requests,
           (SELECT COUNT(*)
              FROM sys_log
             WHERE sys_log_time >= $16
               AND sys_log_function_id = $17) AS admin_title_login_fails,
           (SELECT SUM(requests)
              FROM user_log
             WHERE session_end >= $18) AS admin_head_requests,
           (SELECT SUM(updated)
              FROM user_log
             WHERE session_end >= $19) AS admin_head_updates,
           (SELECT pg_database_size(current_database())) AS status_database_size;
