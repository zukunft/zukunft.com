PREPARE formula_link_by_id_lan FROM
   'SELECT     s.formula_link_id,
               u.formula_link_id AS user_formula_link_id,
               s.user_id,
               s.formula_id,
               s.phrase_id,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(u.formula_link_type_id IS NULL, s.formula_link_type_id, u.formula_link_type_id) AS formula_link_type_id,
               IF(u.order_nbr            IS NULL, s.order_nbr,            u.order_nbr)            AS order_nbr,
               IF(u.excluded             IS NULL, s.excluded,             u.excluded)             AS excluded,
               IF(u.share_type_id        IS NULL, s.share_type_id,        u.share_type_id)        AS share_type_id,
               IF(u.protect_id           IS NULL, s.protect_id,           u.protect_id)           AS protect_id
          FROM formula_links s
     LEFT JOIN user_formula_links u  ON s.formula_link_id = u.formula_link_id
                                    AND u.user_id = ?
                                    AND u.language_id = 1
     LEFT JOIN user_formula_links lu ON s.formula_link_id = lu.formula_link_id
                                    AND lu.user_id = ?
                                    AND lu.language_id = ?
     LEFT JOIN user_formula_links lo ON s.formula_link_id = lo.formula_link_id
                                    AND lo.user_id = s.user_id
                                    AND lo.language_id = ?
         WHERE s.formula_link_id = ?';