PREPARE formula_by_name_lan FROM
   'SELECT     s.formula_id,
               u.formula_id AS user_formula_id,
               s.user_id,
               IF(lu.formula_name IS NULL, IF(lo.formula_name IS NULL, IF(u.formula_name IS NULL, s.formula_name, u.formula_name), lo.formula_name), lu.formula_name) AS formula_name,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS formula_name_translated,
               IF(lu.formula_text IS NULL, IF(lo.formula_text IS NULL, IF(u.formula_text IS NULL, s.formula_text, u.formula_text), lo.formula_text), lu.formula_text) AS formula_text,
               IF(lu.resolved_text IS NULL, IF(lo.resolved_text IS NULL, IF(u.resolved_text IS NULL, s.resolved_text, u.resolved_text), lo.resolved_text), lu.resolved_text) AS resolved_text,
               IF(lu.latex IS NULL, IF(lo.latex IS NULL, IF(u.latex IS NULL, s.latex, u.latex), lo.latex), lu.latex) AS latex,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(u.formula_type_id   IS NULL, s.formula_type_id,   u.formula_type_id)   AS formula_type_id,
               IF(u.all_values_needed IS NULL, s.all_values_needed, u.all_values_needed) AS all_values_needed,
               IF(u.last_update       IS NULL, s.last_update,       u.last_update)       AS last_update,
               IF(u.view_id           IS NULL, s.view_id,           u.view_id)           AS view_id,
               IF(u.`usage`           IS NULL, s.`usage`,           u.`usage`)           AS `usage`,
               IF(u.impact            IS NULL, s.impact,            u.impact)            AS impact,
               IF(u.excluded          IS NULL, s.excluded,          u.excluded)          AS excluded,
               IF(u.share_type_id     IS NULL, s.share_type_id,     u.share_type_id)     AS share_type_id,
               IF(u.protect_id        IS NULL, s.protect_id,        u.protect_id)        AS protect_id
          FROM formulas s
     LEFT JOIN user_formulas u   ON s.formula_id  = u.formula_id
                                AND u.user_id = ?
                                AND u.language_id = 1
     LEFT JOIN user_formulas lu  ON s.formula_id  = lu.formula_id
                                AND lu.user_id = ?
                                AND lu.language_id = ?
     LEFT JOIN user_formulas lo  ON s.formula_id  = lo.formula_id
                                AND lo.user_id = s.user_id
                                AND lo.language_id = ? WHERE ((lu.formula_name = ? OR (lu.formula_name IS NULL
                                AND lo.formula_name = ?)) OR ((u.formula_name = ? OR (s.formula_name = ?
                                AND u.formula_name IS NULL)) IS TRUE
                                AND NOT EXISTS (SELECT ns.formula_id FROM formulas ns
     LEFT JOIN user_formulas nu  ON ns.formula_id = nu.formula_id
                                AND nu.user_id = ?
                                AND nu.language_id = 1
     LEFT JOIN user_formulas nlu ON ns.formula_id = nlu.formula_id
                                AND nlu.user_id = ?
                                AND nlu.language_id = ?
     LEFT JOIN user_formulas nlo ON ns.formula_id = nlo.formula_id
                                AND nlo.user_id = ns.user_id
                                AND nlo.language_id = ?
         WHERE (nlu.formula_name = COALESCE(u.formula_name, s.formula_name) OR (nlu.formula_name IS NULL
           AND nlo.formula_name = COALESCE(u.formula_name, s.formula_name)))
           AND COALESCE(nu.excluded, ns.excluded, 0) = 0)))';