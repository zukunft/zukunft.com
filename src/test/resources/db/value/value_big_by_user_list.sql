PREPARE value_big_by_user_list (text, bigint) AS
    SELECT     s.group_id,
               l.user_id,
               l.user_name
          FROM user_values_big s
     LEFT JOIN users l ON s.user_id = l.user_id
         WHERE s.group_id = $1 AND ( s.excluded <> $2 OR s.excluded IS NULL );