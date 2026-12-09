PREPARE source_by_id_lan FROM
   'SELECT     s.source_id,
               u.source_id AS user_source_id,
               s.user_id,
               s.source_name,
               s.code_id,
               s.`usage`,
               IF(lu.source_name IS NULL, IF(lo.source_name IS NULL, IF(u.source_name IS NULL, s.source_name, u.source_name), lo.source_name), lu.source_name) AS source_name,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS source_name_translated,
               IF(lu.`url` IS NULL, IF(lo.`url` IS NULL, IF(u.`url` IS NULL, s.`url`, u.`url`), lo.`url`), lu.`url`) AS `url`,
               IF(lu.doi IS NULL, IF(lo.doi IS NULL, IF(u.doi IS NULL, s.doi, u.doi), lo.doi), lu.doi) AS doi,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(u.source_type_id IS NULL, s.source_type_id, u.source_type_id) AS source_type_id,
               IF(u.view_id        IS NULL, s.view_id,        u.view_id)        AS view_id,
               IF(u.excluded       IS NULL, s.excluded,       u.excluded)       AS excluded,
               IF(u.share_type_id  IS NULL, s.share_type_id,  u.share_type_id)  AS share_type_id,
               IF(u.protect_id     IS NULL, s.protect_id,     u.protect_id)     AS protect_id
          FROM sources s
     LEFT JOIN user_sources u  ON s.source_id = u.source_id
                              AND u.user_id = ?
                              AND u.language_id = 1
     LEFT JOIN user_sources lu ON s.source_id = lu.source_id
                              AND lu.user_id = ?
                              AND lu.language_id = ?
     LEFT JOIN user_sources lo ON s.source_id = lo.source_id
                              AND lo.user_id = s.user_id
                              AND lo.language_id = ?
         WHERE s.source_id = ?';