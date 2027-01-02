PREPARE formula_by_name_lan (bigint, bigint, text) AS
    SELECT     s.formula_id,
               u.formula_id AS user_formula_id,
               s.user_id,
               CASE WHEN (lu.formula_name <> '' IS NOT TRUE) THEN CASE WHEN (lo.formula_name <> '' IS NOT TRUE) THEN CASE WHEN (u.formula_name <> '' IS NOT TRUE) THEN s.formula_name ELSE u.formula_name END ELSE lo.formula_name END ELSE lu.formula_name END AS formula_name,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS formula_name_translated,
               CASE WHEN (lu.formula_text <> '' IS NOT TRUE) THEN CASE WHEN (lo.formula_text <> '' IS NOT TRUE) THEN CASE WHEN (u.formula_text <> '' IS NOT TRUE) THEN s.formula_text ELSE u.formula_text END ELSE lo.formula_text END ELSE lu.formula_text END AS formula_text,
               CASE WHEN (lu.resolved_text <> '' IS NOT TRUE) THEN CASE WHEN (lo.resolved_text <> '' IS NOT TRUE) THEN CASE WHEN (u.resolved_text <> '' IS NOT TRUE) THEN s.resolved_text ELSE u.resolved_text END ELSE lo.resolved_text END ELSE lu.resolved_text END AS resolved_text,
               CASE WHEN (lu.latex <> '' IS NOT TRUE) THEN CASE WHEN (lo.latex <> '' IS NOT TRUE) THEN CASE WHEN (u.latex <> '' IS NOT TRUE) THEN s.latex ELSE u.latex END ELSE lo.latex END ELSE lu.latex END AS latex,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (u.formula_type_id   IS     NULL) THEN s.formula_type_id   ELSE u.formula_type_id   END AS formula_type_id,
               CASE WHEN (u.all_values_needed IS     NULL) THEN s.all_values_needed ELSE u.all_values_needed END AS all_values_needed,
               CASE WHEN (u.last_update       IS     NULL) THEN s.last_update       ELSE u.last_update       END AS last_update,
               CASE WHEN (u.view_id           IS     NULL) THEN s.view_id           ELSE u.view_id           END AS view_id,
               CASE WHEN (u.usage             IS     NULL) THEN s.usage             ELSE u.usage             END AS usage,
               CASE WHEN (u.impact            IS     NULL) THEN s.impact            ELSE u.impact            END AS impact,
               CASE WHEN (u.excluded          IS     NULL) THEN s.excluded          ELSE u.excluded          END AS excluded,
               CASE WHEN (u.share_type_id     IS     NULL) THEN s.share_type_id     ELSE u.share_type_id     END AS share_type_id,
               CASE WHEN (u.protect_id        IS     NULL) THEN s.protect_id        ELSE u.protect_id        END AS protect_id
          FROM formulas s
     LEFT JOIN user_formulas u   ON s.formula_id  = u.formula_id
                                AND u.user_id = $1
                                AND u.language_id = 1
     LEFT JOIN user_formulas lu  ON s.formula_id  = lu.formula_id
                                AND lu.user_id = $1
                                AND lu.language_id = $2
     LEFT JOIN user_formulas lo  ON s.formula_id  = lo.formula_id
                                AND lo.user_id = s.user_id
                                AND lo.language_id = $2 WHERE ((lu.formula_name = $3 OR (lu.formula_name IS NULL
                                AND lo.formula_name = $3)) OR ((u.formula_name = $3 OR (s.formula_name = $3
                                AND u.formula_name IS NULL)) IS TRUE
                                AND NOT EXISTS (SELECT ns.formula_id FROM formulas ns
     LEFT JOIN user_formulas nu  ON ns.formula_id = nu.formula_id
                                AND nu.user_id = $1
                                AND nu.language_id = 1
     LEFT JOIN user_formulas nlu ON ns.formula_id = nlu.formula_id
                                AND nlu.user_id = $1
                                AND nlu.language_id = $2
     LEFT JOIN user_formulas nlo ON ns.formula_id = nlo.formula_id
                                AND nlo.user_id = ns.user_id
                                AND nlo.language_id = $2
         WHERE (nlu.formula_name = COALESCE(u.formula_name, s.formula_name) OR (nlu.formula_name IS NULL
           AND nlo.formula_name = COALESCE(u.formula_name, s.formula_name)))
           AND COALESCE(nu.excluded, ns.excluded, 0) = 0)));