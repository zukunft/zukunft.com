PREPARE value_time_by_grp FROM
   'SELECT     s.group_id,
               u.group_id AS user_group_id,
               s.user_id,
               IF(u.time_value    IS NULL, s.time_value,    u.time_value)    AS time_value,
               IF(u.source_id     IS NULL, s.source_id,     u.source_id)     AS source_id,
               IF(u.last_update   IS NULL, s.last_update,   u.last_update)   AS last_update,
               IF(u.excluded      IS NULL, s.excluded,      u.excluded)      AS excluded,
               IF(u.share_type_id IS NULL, s.share_type_id, u.share_type_id) AS share_type_id,
               IF(u.protect_id    IS NULL, s.protect_id,    u.protect_id)    AS protect_id,
               u.user_id AS change_user_id
          FROM values_time s
     LEFT JOIN user_values_time u ON s.group_id = u.group_id
                                 AND u.user_id = ?
         WHERE s.group_id = ?';