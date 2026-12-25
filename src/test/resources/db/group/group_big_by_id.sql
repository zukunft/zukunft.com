PREPARE group_big_by_id (bigint, text) AS
    SELECT     s.group_id,
               u.group_id AS user_group_id,
               s.user_id,
               CASE WHEN (u.group_name <> ''  IS NOT TRUE) THEN s.group_name  ELSE u.group_name  END AS group_name,
               CASE WHEN (u.description       IS     NULL) THEN s.description ELSE u.description END AS description
          FROM groups_big s
     LEFT JOIN user_groups_big u ON s.group_id = u.group_id
                                AND u.user_id = $1
                                AND u.language_id = 1
         WHERE s.group_id = $2;