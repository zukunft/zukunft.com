PREPARE ref_by_id_lan FROM
   'SELECT     s.ref_id,
               u.ref_id AS user_ref_id,
               s.user_id,
               s.phrase_id,
               s.ref_type_id,
               s.impact,
               s.last_update,
               IF(lu.external_key IS NULL, IF(lo.external_key IS NULL, IF(u.external_key IS NULL, s.external_key, u.external_key), lo.external_key), lu.external_key) AS external_key,
               IF(lu.`url` IS NULL, IF(lo.`url` IS NULL, IF(u.`url` IS NULL, s.`url`, u.`url`), lo.`url`), lu.`url`) AS `url`,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(u.source_id     IS NULL, s.source_id,     u.source_id)     AS source_id,
               IF(u.excluded      IS NULL, s.excluded,      u.excluded)      AS excluded,
               IF(u.share_type_id IS NULL, s.share_type_id, u.share_type_id) AS share_type_id,
               IF(u.protect_id    IS NULL, s.protect_id,    u.protect_id)    AS protect_id
          FROM refs s
     LEFT JOIN user_refs u  ON s.ref_id = u.ref_id
                           AND u.user_id = ?
                           AND u.language_id = 1
     LEFT JOIN user_refs lu ON s.ref_id = lu.ref_id
                           AND lu.user_id = ?
                           AND lu.language_id = ?
     LEFT JOIN user_refs lo ON s.ref_id = lo.ref_id
                           AND lo.user_id = s.user_id
                           AND lo.language_id = ?
         WHERE s.ref_id = ?';