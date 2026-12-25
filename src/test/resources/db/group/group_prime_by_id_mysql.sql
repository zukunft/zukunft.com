PREPARE group_prime_by_id FROM
   'SELECT     s.group_id,
               u.group_id AS user_group_id,
               s.user_id,
               IF(u.group_name  IS NULL, s.group_name,  u.group_name)  AS group_name,
               IF(u.description IS NULL, s.description, u.description) AS description
          FROM groups_prime s
     LEFT JOIN user_groups_prime u ON s.group_id = u.group_id
                                  AND u.user_id = ?
                                  AND u.language_id = 1
         WHERE s.group_id = ?';