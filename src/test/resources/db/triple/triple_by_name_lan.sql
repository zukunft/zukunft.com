PREPARE triple_by_name_lan (bigint, bigint, text) AS
    SELECT     s.triple_id,
               u.triple_id AS user_triple_id,
               s.user_id,
               s.from_phrase_id,
               s.verb_id,
               s.to_phrase_id,
               s.code_id,
               s.usage,
               s.triple_condition_id,
               CASE WHEN (lu.triple_name <> '' IS NOT TRUE) THEN CASE WHEN (lo.triple_name <> '' IS NOT TRUE) THEN CASE WHEN (u.triple_name <> '' IS NOT TRUE) THEN s.triple_name ELSE u.triple_name END ELSE lo.triple_name END ELSE lu.triple_name END AS triple_name,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS triple_name_translated,
               CASE WHEN (lu.name_given <> '' IS NOT TRUE) THEN CASE WHEN (lo.name_given <> '' IS NOT TRUE) THEN CASE WHEN (u.name_given <> '' IS NOT TRUE) THEN s.name_given ELSE u.name_given END ELSE lo.name_given END ELSE lu.name_given END AS name_given,
               CASE WHEN (lu.name_generated <> '' IS NOT TRUE) THEN CASE WHEN (lo.name_generated <> '' IS NOT TRUE) THEN CASE WHEN (u.name_generated <> '' IS NOT TRUE) THEN s.name_generated ELSE u.name_generated END ELSE lo.name_generated END ELSE lu.name_generated END AS name_generated,
               CASE WHEN (lu.plural <> '' IS NOT TRUE) THEN CASE WHEN (lo.plural <> '' IS NOT TRUE) THEN CASE WHEN (u.plural <> '' IS NOT TRUE) THEN s.plural ELSE u.plural END ELSE lo.plural END ELSE lu.plural END AS plural,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (u.weight         IS     NULL) THEN s.weight         ELSE u.weight         END AS weight,
               CASE WHEN (u.phrase_type_id IS     NULL) THEN s.phrase_type_id ELSE u.phrase_type_id END AS phrase_type_id,
               CASE WHEN (u.view_id        IS     NULL) THEN s.view_id        ELSE u.view_id        END AS view_id,
               CASE WHEN (u.impact         IS     NULL) THEN s.impact         ELSE u.impact         END AS impact,
               CASE WHEN (u.excluded       IS     NULL) THEN s.excluded       ELSE u.excluded       END AS excluded,
               CASE WHEN (u.share_type_id  IS     NULL) THEN s.share_type_id  ELSE u.share_type_id  END AS share_type_id,
               CASE WHEN (u.protect_id     IS     NULL) THEN s.protect_id     ELSE u.protect_id     END AS protect_id
          FROM triples s
     LEFT JOIN user_triples u   ON s.triple_id  = u.triple_id
                               AND u.user_id = $1
                               AND u.language_id = 1
     LEFT JOIN user_triples lu  ON s.triple_id  = lu.triple_id
                               AND lu.user_id = $1
                               AND lu.language_id = $2
     LEFT JOIN user_triples lo  ON s.triple_id  = lo.triple_id
                               AND lo.user_id = s.user_id
                               AND lo.language_id = $2 WHERE ((lu.triple_name = $3 OR (lu.triple_name IS NULL
                               AND lo.triple_name = $3)) OR ((u.triple_name = $3 OR (s.triple_name = $3
                               AND u.triple_name IS NULL)) IS TRUE
                               AND NOT EXISTS (SELECT ns.triple_id FROM triples ns
     LEFT JOIN user_triples nu  ON ns.triple_id = nu.triple_id
                               AND nu.user_id = $1
                               AND nu.language_id = 1
     LEFT JOIN user_triples nlu ON ns.triple_id = nlu.triple_id
                               AND nlu.user_id = $1
                               AND nlu.language_id = $2
     LEFT JOIN user_triples nlo ON ns.triple_id = nlo.triple_id
                               AND nlo.user_id = ns.user_id
                               AND nlo.language_id = $2
         WHERE (nlu.triple_name = COALESCE(u.triple_name, s.triple_name) OR (nlu.triple_name IS NULL
           AND nlo.triple_name = COALESCE(u.triple_name, s.triple_name)))
           AND COALESCE(nu.excluded, ns.excluded, 0) = 0)));