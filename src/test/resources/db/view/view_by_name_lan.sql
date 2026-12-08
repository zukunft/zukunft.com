PREPARE view_by_name_lan (bigint, bigint, text) AS
    SELECT     s.view_id,
               u.view_id AS user_view_id,
               s.user_id,
               s.code_id,
               s.usage,
               CASE WHEN (lu.view_name <> '' IS NOT TRUE) THEN CASE WHEN (lo.view_name <> '' IS NOT TRUE) THEN CASE WHEN (u.view_name <> '' IS NOT TRUE) THEN s.view_name ELSE u.view_name END ELSE lo.view_name END ELSE lu.view_name END AS view_name,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS view_name_translated,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS description_translated,
               CASE WHEN (u.view_type_id  IS     NULL) THEN s.view_type_id  ELSE u.view_type_id  END AS view_type_id,
               CASE WHEN (u.view_style_id IS     NULL) THEN s.view_style_id ELSE u.view_style_id END AS view_style_id,
               CASE WHEN (u.excluded      IS     NULL) THEN s.excluded      ELSE u.excluded      END AS excluded,
               CASE WHEN (u.share_type_id IS     NULL) THEN s.share_type_id ELSE u.share_type_id END AS share_type_id,
               CASE WHEN (u.protect_id    IS     NULL) THEN s.protect_id    ELSE u.protect_id    END AS protect_id
          FROM views s
     LEFT JOIN user_views u  ON s.view_id = u.view_id
                            AND u.user_id = $1
                            AND u.language_id = 1
     LEFT JOIN user_views lu ON s.view_id = lu.view_id
                            AND lu.user_id = $1
                            AND lu.language_id = $2
     LEFT JOIN user_views lo ON s.view_id = lo.view_id
                            AND lo.user_id = s.user_id
                            AND lo.language_id = $2
         WHERE (lu.view_name = $3 OR (lu.view_name IS NULL
           AND (lo.view_name = $3 OR (lo.view_name IS NULL
           AND (u.view_name = $3 OR (s.view_name = $3
           AND u.view_name IS NULL))))));