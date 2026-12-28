PREPARE formula_link_list_by_ids FROM
   'SELECT     s.formula_link_id,
               u.formula_link_id AS user_formula_link_id,
               s.user_id,
               s.formula_id,
               s.phrase_id,
               l.phrase_type_id AS phrase_type_id1,
               IF(u.description          IS NULL, s.description,          u.description)          AS description,
               IF(u.formula_link_type_id IS NULL, s.formula_link_type_id, u.formula_link_type_id) AS formula_link_type_id,
               IF(u.order_nbr            IS NULL, s.order_nbr,            u.order_nbr)            AS order_nbr,
               IF(u.excluded             IS NULL, s.excluded,             u.excluded)             AS excluded,
               IF(u.share_type_id        IS NULL, s.share_type_id,        u.share_type_id)        AS share_type_id,
               IF(u.protect_id           IS NULL, s.protect_id,           u.protect_id)           AS protect_id,
               IF(ul.phrase_name         IS NULL, l.phrase_name,          ul.phrase_name)         AS phrase_name1,
               IF(ul.description         IS NULL, l.description,          ul.description)         AS description1,
               IF(ul.`usage`             IS NULL, l.`usage`,              ul.`usage`)             AS usage1,
               IF(ul.impact              IS NULL, l.impact,               ul.impact)              AS impact1,
               IF(ul.excluded            IS NULL, l.excluded,             ul.excluded)            AS excluded1,
               IF(ul.share_type_id       IS NULL, l.share_type_id,        ul.share_type_id)       AS share_type_id1,
               IF(ul.protect_id          IS NULL, l.protect_id,           ul.protect_id)          AS protect_id1,
               IF(ul2.formula_name       IS NULL, l2.formula_name,        ul2.formula_name)       AS formula_name2
          FROM formula_links s
     LEFT JOIN user_formula_links u ON s.formula_link_id = u.formula_link_id
                                   AND u.user_id = ?
                                   AND u.language_id = 1
     LEFT JOIN phrases l            ON s.phrase_id       = l.phrase_id
     LEFT JOIN user_phrases ul      ON l.phrase_id       = ul.phrase_id
                                   AND ul.user_id = ?
     LEFT JOIN formulas l2          ON s.formula_id      = l2.formula_id
     LEFT JOIN user_formulas ul2    ON l2.formula_id     = ul2.formula_id
                                   AND ul2.user_id = ?
                                   AND ul2.language_id = 1
         WHERE s.formula_link_id IN (?)';