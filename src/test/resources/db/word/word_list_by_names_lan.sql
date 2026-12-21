PREPARE word_list_by_names_lan (bigint, bigint, text[]) AS
    SELECT     s.word_id,
               u.word_id AS user_word_id,
               s.user_id,
               s.code_id,
               s.usage,
               CASE WHEN (lu.word_name <> '' IS NOT TRUE) THEN CASE WHEN (lo.word_name <> '' IS NOT TRUE) THEN CASE WHEN (u.word_name <> '' IS NOT TRUE) THEN s.word_name ELSE u.word_name END ELSE lo.word_name END ELSE lu.word_name END AS word_name,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS word_name_translated,
               CASE WHEN (lu.plural <> '' IS NOT TRUE) THEN CASE WHEN (lo.plural <> '' IS NOT TRUE) THEN CASE WHEN (u.plural <> '' IS NOT TRUE) THEN s.plural ELSE u.plural END ELSE lo.plural END ELSE lu.plural END AS plural,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (u.phrase_type_id IS     NULL) THEN s.phrase_type_id ELSE u.phrase_type_id END AS phrase_type_id,
               CASE WHEN (u.view_id        IS     NULL) THEN s.view_id        ELSE u.view_id        END AS view_id,
               CASE WHEN (u.impact         IS     NULL) THEN s.impact         ELSE u.impact         END AS impact,
               CASE WHEN (u.excluded       IS     NULL) THEN s.excluded       ELSE u.excluded       END AS excluded,
               CASE WHEN (u.share_type_id  IS     NULL) THEN s.share_type_id  ELSE u.share_type_id  END AS share_type_id,
               CASE WHEN (u.protect_id     IS     NULL) THEN s.protect_id     ELSE u.protect_id     END AS protect_id
          FROM words s
     LEFT JOIN user_words u   ON s.word_id  = u.word_id
                             AND u.user_id = $1
                             AND u.language_id = 1
     LEFT JOIN user_words lu  ON s.word_id  = lu.word_id
                             AND lu.user_id = $1
                             AND lu.language_id = $2
     LEFT JOIN user_words lo  ON s.word_id  = lo.word_id
                             AND lo.user_id = s.user_id
                             AND lo.language_id = $2 WHERE ((lu.word_name = ANY ($3) OR (lu.word_name IS NULL
                             AND lo.word_name = ANY ($3))) OR ((u.word_name = ANY ($3) OR (s.word_name = ANY ($3)
                             AND u.word_name IS NULL)) IS TRUE
                             AND NOT EXISTS (SELECT ns.word_id FROM words ns
     LEFT JOIN user_words nu  ON ns.word_id = nu.word_id
                             AND nu.user_id = $1
                             AND nu.language_id = 1
     LEFT JOIN user_words nlu ON ns.word_id = nlu.word_id
                             AND nlu.user_id = $1
                             AND nlu.language_id = $2
     LEFT JOIN user_words nlo ON ns.word_id = nlo.word_id
                             AND nlo.user_id = ns.user_id
                             AND nlo.language_id = $2
         WHERE (nlu.word_name = COALESCE(u.word_name, s.word_name) OR (nlu.word_name IS NULL
           AND nlo.word_name = COALESCE(u.word_name, s.word_name)))
           AND COALESCE(nu.excluded, ns.excluded, 0) = 0)))
      ORDER BY s.usage   DESC,
               word_name;