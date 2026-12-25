PREPARE source_by_name_lan (bigint, bigint, text) AS
    SELECT     s.source_id,
               u.source_id AS user_source_id,
               s.user_id,
               s.source_name,
               s.code_id,
               s.usage,
               CASE WHEN (lu.source_name <> '' IS NOT TRUE) THEN CASE WHEN (lo.source_name <> '' IS NOT TRUE) THEN CASE WHEN (u.source_name <> '' IS NOT TRUE) THEN s.source_name ELSE u.source_name END ELSE lo.source_name END ELSE lu.source_name END AS source_name,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS source_name_translated,
               CASE WHEN (lu.url <> '' IS NOT TRUE) THEN CASE WHEN (lo.url <> '' IS NOT TRUE) THEN CASE WHEN (u.url <> '' IS NOT TRUE) THEN s.url ELSE u.url END ELSE lo.url END ELSE lu.url END AS url,
               CASE WHEN (lu.doi <> '' IS NOT TRUE) THEN CASE WHEN (lo.doi <> '' IS NOT TRUE) THEN CASE WHEN (u.doi <> '' IS NOT TRUE) THEN s.doi ELSE u.doi END ELSE lo.doi END ELSE lu.doi END AS doi,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (u.source_type_id IS     NULL) THEN s.source_type_id ELSE u.source_type_id END AS source_type_id,
               CASE WHEN (u.view_id        IS     NULL) THEN s.view_id        ELSE u.view_id        END AS view_id,
               CASE WHEN (u.excluded       IS     NULL) THEN s.excluded       ELSE u.excluded       END AS excluded,
               CASE WHEN (u.share_type_id  IS     NULL) THEN s.share_type_id  ELSE u.share_type_id  END AS share_type_id,
               CASE WHEN (u.protect_id     IS     NULL) THEN s.protect_id     ELSE u.protect_id     END AS protect_id
          FROM sources s
     LEFT JOIN user_sources u   ON s.source_id  = u.source_id
                               AND u.user_id = $1
                               AND u.language_id = 1
     LEFT JOIN user_sources lu  ON s.source_id  = lu.source_id
                               AND lu.user_id = $1
                               AND lu.language_id = $2
     LEFT JOIN user_sources lo  ON s.source_id  = lo.source_id
                               AND lo.user_id = s.user_id
                               AND lo.language_id = $2 WHERE ((lu.source_name = $3 OR (lu.source_name IS NULL
                               AND lo.source_name = $3)) OR ((u.source_name = $3 OR (s.source_name = $3
                               AND u.source_name IS NULL)) IS TRUE
                               AND NOT EXISTS (SELECT ns.source_id FROM sources ns
     LEFT JOIN user_sources nu  ON ns.source_id = nu.source_id
                               AND nu.user_id = $1
                               AND nu.language_id = 1
     LEFT JOIN user_sources nlu ON ns.source_id = nlu.source_id
                               AND nlu.user_id = $1
                               AND nlu.language_id = $2
     LEFT JOIN user_sources nlo ON ns.source_id = nlo.source_id
                               AND nlo.user_id = ns.user_id
                               AND nlo.language_id = $2
         WHERE (nlu.source_name = COALESCE(u.source_name, s.source_name) OR (nlu.source_name IS NULL
           AND nlo.source_name = COALESCE(u.source_name, s.source_name)))
           AND COALESCE(nu.excluded, ns.excluded, 0) = 0)));