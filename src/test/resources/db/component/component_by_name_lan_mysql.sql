PREPARE component_by_name_lan FROM
   'SELECT     s.component_id,
               u.component_id AS user_component_id,
               s.user_id,
               s.code_id,
               s.`usage`,
               s.ui_msg_code_id,
               s.ui_msg_code_id_vars,
               s.ui_msg_code_id_exception,
               s.ui_msg_value_exception,
               IF(lu.component_name IS NULL, IF(lo.component_name IS NULL, IF(u.component_name IS NULL, s.component_name, u.component_name), lo.component_name), lu.component_name) AS component_name,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS component_name_translated,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(u.component_type_id      IS NULL, s.component_type_id,      u.component_type_id)      AS component_type_id,
               IF(u.view_style_id          IS NULL, s.view_style_id,          u.view_style_id)          AS view_style_id,
               IF(u.word_id_row            IS NULL, s.word_id_row,            u.word_id_row)            AS word_id_row,
               IF(u.link_type_id           IS NULL, s.link_type_id,           u.link_type_id)           AS link_type_id,
               IF(u.formula_id             IS NULL, s.formula_id,             u.formula_id)             AS formula_id,
               IF(u.linked_component_id    IS NULL, s.linked_component_id,    u.linked_component_id)    AS linked_component_id,
               IF(u.component_link_type_id IS NULL, s.component_link_type_id, u.component_link_type_id) AS component_link_type_id,
               IF(u.word_id_col            IS NULL, s.word_id_col,            u.word_id_col)            AS word_id_col,
               IF(u.word_id_col2           IS NULL, s.word_id_col2,           u.word_id_col2)           AS word_id_col2,
               IF(u.excluded               IS NULL, s.excluded,               u.excluded)               AS excluded,
               IF(u.share_type_id          IS NULL, s.share_type_id,          u.share_type_id)          AS share_type_id,
               IF(u.protect_id             IS NULL, s.protect_id,             u.protect_id)             AS protect_id
          FROM components s
     LEFT JOIN user_components u   ON s.component_id  = u.component_id
                                  AND u.user_id = ?
                                  AND u.language_id = 1
     LEFT JOIN user_components lu  ON s.component_id  = lu.component_id
                                  AND lu.user_id = ?
                                  AND lu.language_id = ?
     LEFT JOIN user_components lo  ON s.component_id  = lo.component_id
                                  AND lo.user_id = s.user_id
                                  AND lo.language_id = ? WHERE ((lu.component_name = ? OR (lu.component_name IS NULL
                                  AND lo.component_name = ?)) OR ((u.component_name = ? OR (s.component_name = ?
                                  AND u.component_name IS NULL)) IS TRUE
                                  AND NOT EXISTS (SELECT ns.component_id FROM components ns
     LEFT JOIN user_components nu  ON ns.component_id = nu.component_id
                                  AND nu.user_id = ?
                                  AND nu.language_id = 1
     LEFT JOIN user_components nlu ON ns.component_id = nlu.component_id
                                  AND nlu.user_id = ?
                                  AND nlu.language_id = ?
     LEFT JOIN user_components nlo ON ns.component_id = nlo.component_id
                                  AND nlo.user_id = ns.user_id
                                  AND nlo.language_id = ?
         WHERE (nlu.component_name = COALESCE(u.component_name, s.component_name) OR (nlu.component_name IS NULL
           AND nlo.component_name = COALESCE(u.component_name, s.component_name)))
           AND COALESCE(nu.excluded, ns.excluded, 0) = 0)))';