PREPARE view_by_name_lan FROM
   'SELECT     s.view_id,
               u.view_id AS user_view_id,
               s.user_id,
               s.code_id,
               s.`usage`,
               IF(lu.view_name IS NULL, IF(lo.view_name IS NULL, IF(u.view_name IS NULL, s.view_name, u.view_name), lo.view_name), lu.view_name) AS view_name,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS view_name_translated,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS description_translated,
               IF(u.view_type_id  IS NULL, s.view_type_id,  u.view_type_id)  AS view_type_id,
               IF(u.view_style_id IS NULL, s.view_style_id, u.view_style_id) AS view_style_id,
               IF(u.excluded      IS NULL, s.excluded,      u.excluded)      AS excluded,
               IF(u.share_type_id IS NULL, s.share_type_id, u.share_type_id) AS share_type_id,
               IF(u.protect_id    IS NULL, s.protect_id,    u.protect_id)    AS protect_id
          FROM views s
     LEFT JOIN user_views u  ON s.view_id = u.view_id
                            AND u.user_id = ?
                            AND u.language_id = 1
     LEFT JOIN user_views lu ON s.view_id = lu.view_id
                            AND lu.user_id = ?
                            AND lu.language_id = ?
     LEFT JOIN user_views lo ON s.view_id = lo.view_id
                            AND lo.user_id = s.user_id
                            AND lo.language_id = ?
         WHERE (lu.view_name = ? OR (lu.view_name IS NULL
           AND (lo.view_name = ? OR (lo.view_name IS NULL
           AND (u.view_name = ? OR (s.view_name = ?
           AND u.view_name IS NULL))))))';