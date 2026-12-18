PREPARE group_prime_by_id_lan (bigint, bigint, bigint) AS
    SELECT     s.group_id,
               u.group_id AS user_group_id,
               s.user_id,
               CASE WHEN (lu.group_name <> '' IS NOT TRUE) THEN CASE WHEN (lo.group_name <> '' IS NOT TRUE) THEN CASE WHEN (u.group_name <> '' IS NOT TRUE) THEN s.group_name ELSE u.group_name END ELSE lo.group_name END ELSE lu.group_name END AS group_name,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS group_name_translated,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description
          FROM groups_prime s
     LEFT JOIN user_groups_prime u  ON s.group_id = u.group_id
                                   AND u.user_id = $1
                                   AND u.language_id = 1
     LEFT JOIN user_groups_prime lu ON s.group_id = lu.group_id
                                   AND lu.user_id = $1
                                   AND lu.language_id = $2
     LEFT JOIN user_groups_prime lo ON s.group_id = lo.group_id
                                   AND lo.user_id = s.user_id
                                   AND lo.language_id = $2
         WHERE s.group_id = $3;
