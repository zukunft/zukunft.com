PREPARE view_relation_by_id_lan FROM
   'SELECT     s.view_relation_id,
               u.view_relation_id AS user_view_relation_id,
               s.user_id,
               s.parent_view_id,
               s.view_relation_type_id,
               s.child_view_id,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(u.start_pos     IS NULL, s.start_pos,     u.start_pos)     AS start_pos,
               IF(u.excluded      IS NULL, s.excluded,      u.excluded)      AS excluded,
               IF(u.share_type_id IS NULL, s.share_type_id, u.share_type_id) AS share_type_id,
               IF(u.protect_id    IS NULL, s.protect_id,    u.protect_id)    AS protect_id
          FROM view_relations s
     LEFT JOIN user_view_relations u  ON s.view_relation_id = u.view_relation_id
                                     AND u.user_id = ?
                                     AND u.language_id = 1
     LEFT JOIN user_view_relations lu ON s.view_relation_id = lu.view_relation_id
                                     AND lu.user_id = ?
                                     AND lu.language_id = ?
     LEFT JOIN user_view_relations lo ON s.view_relation_id = lo.view_relation_id
                                     AND lo.user_id = s.user_id
                                     AND lo.language_id = ?
         WHERE s.view_relation_id = ?';