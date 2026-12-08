PREPARE triple_list_by_ids_lan (bigint, bigint, bigint[]) AS
    SELECT     s.triple_id,
               u.triple_id AS user_triple_id,
               s.user_id,
               s.from_phrase_id,
               s.verb_id,
               s.to_phrase_id,
               s.code_id,
               s.usage,
               s.triple_condition_id,
               l.phrase_type_id AS phrase_type_id1,
               l2.phrase_type_id AS phrase_type_id2,
               CASE WHEN (lu.triple_name <> '' IS NOT TRUE) THEN CASE WHEN (lo.triple_name <> '' IS NOT TRUE) THEN CASE WHEN (u.triple_name <> '' IS NOT TRUE) THEN s.triple_name ELSE u.triple_name END ELSE lo.triple_name END ELSE lu.triple_name END AS triple_name,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS triple_name_translated,
               CASE WHEN (lu.name_given <> '' IS NOT TRUE) THEN CASE WHEN (lo.name_given <> '' IS NOT TRUE) THEN CASE WHEN (u.name_given <> '' IS NOT TRUE) THEN s.name_given ELSE u.name_given END ELSE lo.name_given END ELSE lu.name_given END AS name_given,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS name_given_translated,
               CASE WHEN (lu.name_generated <> '' IS NOT TRUE) THEN CASE WHEN (lo.name_generated <> '' IS NOT TRUE) THEN CASE WHEN (u.name_generated <> '' IS NOT TRUE) THEN s.name_generated ELSE u.name_generated END ELSE lo.name_generated END ELSE lu.name_generated END AS name_generated,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS name_generated_translated,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (lu.language_id IS NULL) THEN CASE WHEN (lo.language_id IS NULL) THEN 0 ELSE 1 END ELSE 1 END AS description_translated,
               CASE WHEN (u.weight               IS     NULL) THEN s.weight         ELSE u.weight          END AS weight,
               CASE WHEN (u.phrase_type_id       IS     NULL) THEN s.phrase_type_id ELSE u.phrase_type_id  END AS phrase_type_id,
               CASE WHEN (u.view_id              IS     NULL) THEN s.view_id        ELSE u.view_id         END AS view_id,
               CASE WHEN (u.impact               IS     NULL) THEN s.impact         ELSE u.impact          END AS impact,
               CASE WHEN (u.excluded             IS     NULL) THEN s.excluded       ELSE u.excluded        END AS excluded,
               CASE WHEN (u.share_type_id        IS     NULL) THEN s.share_type_id  ELSE u.share_type_id   END AS share_type_id,
               CASE WHEN (u.protect_id           IS     NULL) THEN s.protect_id     ELSE u.protect_id      END AS protect_id,
               CASE WHEN (ul.phrase_name  <> ''  IS NOT TRUE) THEN l.phrase_name    ELSE ul.phrase_name    END AS phrase_name1,
               CASE WHEN (ul.description         IS     NULL) THEN l.description    ELSE ul.description    END AS description1,
               CASE WHEN (ul.usage               IS     NULL) THEN l.usage          ELSE ul.usage          END AS usage1,
               CASE WHEN (ul.impact              IS     NULL) THEN l.impact         ELSE ul.impact         END AS impact1,
               CASE WHEN (ul.excluded            IS     NULL) THEN l.excluded       ELSE ul.excluded       END AS excluded1,
               CASE WHEN (ul.share_type_id       IS     NULL) THEN l.share_type_id  ELSE ul.share_type_id  END AS share_type_id1,
               CASE WHEN (ul.protect_id          IS     NULL) THEN l.protect_id     ELSE ul.protect_id     END AS protect_id1,
               CASE WHEN (ul2.phrase_name <> ''  IS NOT TRUE) THEN l2.phrase_name   ELSE ul2.phrase_name   END AS phrase_name2,
               CASE WHEN (ul2.description        IS     NULL) THEN l2.description   ELSE ul2.description   END AS description2,
               CASE WHEN (ul2.usage              IS     NULL) THEN l2.usage         ELSE ul2.usage         END AS usage2,
               CASE WHEN (ul2.impact             IS     NULL) THEN l2.impact        ELSE ul2.impact        END AS impact2,
               CASE WHEN (ul2.excluded           IS     NULL) THEN l2.excluded      ELSE ul2.excluded      END AS excluded2,
               CASE WHEN (ul2.share_type_id      IS     NULL) THEN l2.share_type_id ELSE ul2.share_type_id END AS share_type_id2,
               CASE WHEN (ul2.protect_id         IS     NULL) THEN l2.protect_id    ELSE ul2.protect_id    END AS protect_id2
          FROM triples s
     LEFT JOIN user_triples u   ON s.triple_id      = u.triple_id
                               AND u.user_id = $1
                               AND u.language_id = 1
     LEFT JOIN user_triples lu  ON s.triple_id      = lu.triple_id
                               AND lu.user_id = $1
                               AND lu.language_id = $2
     LEFT JOIN user_triples lo  ON s.triple_id      = lo.triple_id
                               AND lo.user_id = s.user_id
                               AND lo.language_id = $2
     LEFT JOIN phrases l        ON s.from_phrase_id = l.phrase_id
     LEFT JOIN user_phrases ul  ON l.phrase_id      = ul.phrase_id
                               AND ul.user_id = $1
     LEFT JOIN phrases l2       ON s.to_phrase_id   = l2.phrase_id
     LEFT JOIN user_phrases ul2 ON l2.phrase_id     = ul2.phrase_id
                               AND ul2.user_id = $1
         WHERE s.triple_id = ANY ($3)
      ORDER BY s.verb_id,
               triple_name,
               s.triple_id;