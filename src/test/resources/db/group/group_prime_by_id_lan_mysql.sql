PREPARE group_prime_by_id_lan FROM
   'SELECT     s.group_id,
               u.group_id AS user_group_id,
               s.user_id,
               IF(lu.group_name IS NULL, IF(lo.group_name IS NULL, IF(u.group_name IS NULL, s.group_name, u.group_name), lo.group_name), lu.group_name) AS group_name,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS group_name_translated,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description
          FROM groups_prime s
     LEFT JOIN user_groups_prime u  ON s.group_id = u.group_id
                                   AND u.user_id = ?
                                   AND u.language_id = 1
     LEFT JOIN user_groups_prime lu ON s.group_id = lu.group_id
                                   AND lu.user_id = ?
                                   AND lu.language_id = ?
     LEFT JOIN user_groups_prime lo ON s.group_id = lo.group_id
                                   AND lo.user_id = s.user_id
                                   AND lo.language_id = ?
         WHERE s.group_id = ?';
