PREPARE component_by_name_lan (bigint, bigint, text) AS
    SELECT     s.component_id,
               u.component_id AS user_component_id,
               s.user_id,
               s.code_id,
               s.usage,
               s.ui_msg_code_id,
               s.ui_msg_code_id_vars,
               s.ui_msg_code_id_exception,
               s.ui_msg_value_exception,
               CASE WHEN (lu.component_name <> '' IS NOT TRUE) THEN CASE WHEN (lo.component_name <> '' IS NOT TRUE) THEN CASE WHEN (u.component_name <> '' IS NOT TRUE) THEN s.component_name ELSE u.component_name END ELSE lo.component_name END ELSE lu.component_name END AS component_name,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS component_name_translated,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (u.component_type_id      IS     NULL) THEN s.component_type_id      ELSE u.component_type_id      END AS component_type_id,
               CASE WHEN (u.view_style_id          IS     NULL) THEN s.view_style_id          ELSE u.view_style_id          END AS view_style_id,
               CASE WHEN (u.word_id_row            IS     NULL) THEN s.word_id_row            ELSE u.word_id_row            END AS word_id_row,
               CASE WHEN (u.link_type_id           IS     NULL) THEN s.link_type_id           ELSE u.link_type_id           END AS link_type_id,
               CASE WHEN (u.formula_id             IS     NULL) THEN s.formula_id             ELSE u.formula_id             END AS formula_id,
               CASE WHEN (u.linked_component_id    IS     NULL) THEN s.linked_component_id    ELSE u.linked_component_id    END AS linked_component_id,
               CASE WHEN (u.component_link_type_id IS     NULL) THEN s.component_link_type_id ELSE u.component_link_type_id END AS component_link_type_id,
               CASE WHEN (u.word_id_col            IS     NULL) THEN s.word_id_col            ELSE u.word_id_col            END AS word_id_col,
               CASE WHEN (u.word_id_col2           IS     NULL) THEN s.word_id_col2           ELSE u.word_id_col2           END AS word_id_col2,
               CASE WHEN (u.excluded               IS     NULL) THEN s.excluded               ELSE u.excluded               END AS excluded,
               CASE WHEN (u.share_type_id          IS     NULL) THEN s.share_type_id          ELSE u.share_type_id          END AS share_type_id,
               CASE WHEN (u.protect_id             IS     NULL) THEN s.protect_id             ELSE u.protect_id             END AS protect_id
          FROM components s
     LEFT JOIN user_components u   ON s.component_id  = u.component_id
                                  AND u.user_id = $1
                                  AND u.language_id = 1
     LEFT JOIN user_components lu  ON s.component_id  = lu.component_id
                                  AND lu.user_id = $1
                                  AND lu.language_id = $2
     LEFT JOIN user_components lo  ON s.component_id  = lo.component_id
                                  AND lo.user_id = s.user_id
                                  AND lo.language_id = $2 WHERE ((lu.component_name = $3 OR (lu.component_name IS NULL
                                  AND lo.component_name = $3)) OR ((u.component_name = $3 OR (s.component_name = $3
                                  AND u.component_name IS NULL)) IS TRUE
                                  AND NOT EXISTS (SELECT ns.component_id FROM components ns
     LEFT JOIN user_components nu  ON ns.component_id = nu.component_id
                                  AND nu.user_id = $1
                                  AND nu.language_id = 1
     LEFT JOIN user_components nlu ON ns.component_id = nlu.component_id
                                  AND nlu.user_id = $1
                                  AND nlu.language_id = $2
     LEFT JOIN user_components nlo ON ns.component_id = nlo.component_id
                                  AND nlo.user_id = ns.user_id
                                  AND nlo.language_id = $2
         WHERE (nlu.component_name = COALESCE(u.component_name, s.component_name) OR (nlu.component_name IS NULL
           AND nlo.component_name = COALESCE(u.component_name, s.component_name)))
           AND COALESCE(nu.excluded, ns.excluded, 0) = 0)));