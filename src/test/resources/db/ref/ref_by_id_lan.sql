PREPARE ref_by_id_lan (bigint, bigint, bigint) AS
    SELECT     s.ref_id,
               u.ref_id AS user_ref_id,
               s.user_id,
               s.phrase_id,
               s.ref_type_id,
               s.impact,
               s.last_update,
               CASE WHEN (lu.external_key <> '' IS NOT TRUE) THEN CASE WHEN (lo.external_key <> '' IS NOT TRUE) THEN CASE WHEN (u.external_key <> '' IS NOT TRUE) THEN s.external_key ELSE u.external_key END ELSE lo.external_key END ELSE lu.external_key END AS external_key,
               CASE WHEN (lu.url <> '' IS NOT TRUE) THEN CASE WHEN (lo.url <> '' IS NOT TRUE) THEN CASE WHEN (u.url <> '' IS NOT TRUE) THEN s.url ELSE u.url END ELSE lo.url END ELSE lu.url END AS url,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (u.source_id     IS     NULL) THEN s.source_id     ELSE u.source_id     END AS source_id,
               CASE WHEN (u.excluded      IS     NULL) THEN s.excluded      ELSE u.excluded      END AS excluded,
               CASE WHEN (u.share_type_id IS     NULL) THEN s.share_type_id ELSE u.share_type_id END AS share_type_id,
               CASE WHEN (u.protect_id    IS     NULL) THEN s.protect_id    ELSE u.protect_id    END AS protect_id
          FROM refs s
     LEFT JOIN user_refs u  ON s.ref_id = u.ref_id
                           AND u.user_id = $1
                           AND u.language_id = 1
     LEFT JOIN user_refs lu ON s.ref_id = lu.ref_id
                           AND lu.user_id = $1
                           AND lu.language_id = $2
     LEFT JOIN user_refs lo ON s.ref_id = lo.ref_id
                           AND lo.user_id = s.user_id
                           AND lo.language_id = $2
         WHERE s.ref_id = $3;