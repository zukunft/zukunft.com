PREPARE sys_log_by_open_text FROM
   'SELECT     sys_log_id
          FROM sys_log
         WHERE sys_log_text = ?
           AND ( sys_log_status_id NOT IN (3,4)
            OR   sys_log_status_id IS NULL )';