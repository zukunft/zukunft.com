PREPARE triple_list_by_ids_lan FROM
   'SELECT     s.triple_id,
               u.triple_id AS user_triple_id,
               s.user_id,
               s.from_phrase_id,
               s.verb_id,
               s.to_phrase_id,
               s.code_id,
               s.`usage`,
               s.triple_condition_id,
               l.phrase_type_id AS phrase_type_id1,
               l2.phrase_type_id AS phrase_type_id2,
               IF(lu.triple_name IS NULL, IF(lo.triple_name IS NULL, IF(u.triple_name IS NULL, s.triple_name, u.triple_name), lo.triple_name), lu.triple_name) AS triple_name,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS triple_name_translated,
               IF(lu.name_given IS NULL, IF(lo.name_given IS NULL, IF(u.name_given IS NULL, s.name_given, u.name_given), lo.name_given), lu.name_given) AS name_given,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS name_given_translated,
               IF(lu.name_generated IS NULL, IF(lo.name_generated IS NULL, IF(u.name_generated IS NULL, s.name_generated, u.name_generated), lo.name_generated), lu.name_generated) AS name_generated,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS name_generated_translated,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS description_translated,
               IF(u.weight          IS NULL, s.weight,         u.weight)          AS weight,
               IF(u.phrase_type_id  IS NULL, s.phrase_type_id, u.phrase_type_id)  AS phrase_type_id,
               IF(u.view_id         IS NULL, s.view_id,        u.view_id)         AS view_id,
               IF(u.impact          IS NULL, s.impact,         u.impact)          AS impact,
               IF(u.excluded        IS NULL, s.excluded,       u.excluded)        AS excluded,
               IF(u.share_type_id   IS NULL, s.share_type_id,  u.share_type_id)   AS share_type_id,
               IF(u.protect_id      IS NULL, s.protect_id,     u.protect_id)      AS protect_id,
               IF(ul.phrase_name    IS NULL, l.phrase_name,    ul.phrase_name)    AS phrase_name1,
               IF(ul.description    IS NULL, l.description,    ul.description)    AS description1,
               IF(ul.`usage`        IS NULL, l.`usage`,        ul.`usage`)        AS usage1,
               IF(ul.impact         IS NULL, l.impact,         ul.impact)         AS impact1,
               IF(ul.excluded       IS NULL, l.excluded,       ul.excluded)       AS excluded1,
               IF(ul.share_type_id  IS NULL, l.share_type_id,  ul.share_type_id)  AS share_type_id1,
               IF(ul.protect_id     IS NULL, l.protect_id,     ul.protect_id)     AS protect_id1,
               IF(ul2.phrase_name   IS NULL, l2.phrase_name,   ul2.phrase_name)   AS phrase_name2,
               IF(ul2.description   IS NULL, l2.description,   ul2.description)   AS description2,
               IF(ul2.`usage`       IS NULL, l2.`usage`,       ul2.`usage`)       AS usage2,
               IF(ul2.impact        IS NULL, l2.impact,        ul2.impact)        AS impact2,
               IF(ul2.excluded      IS NULL, l2.excluded,      ul2.excluded)      AS excluded2,
               IF(ul2.share_type_id IS NULL, l2.share_type_id, ul2.share_type_id) AS share_type_id2,
               IF(ul2.protect_id    IS NULL, l2.protect_id,    ul2.protect_id)    AS protect_id2
          FROM triples s
     LEFT JOIN user_triples u   ON s.triple_id      = u.triple_id
                               AND u.user_id = ?
                               AND u.language_id = 1
     LEFT JOIN user_triples lu  ON s.triple_id      = lu.triple_id
                               AND lu.user_id = ?
                               AND lu.language_id = ?
     LEFT JOIN user_triples lo  ON s.triple_id      = lo.triple_id
                               AND lo.user_id = s.user_id
                               AND lo.language_id = ?
     LEFT JOIN phrases l        ON s.from_phrase_id = l.phrase_id
     LEFT JOIN user_phrases ul  ON l.phrase_id      = ul.phrase_id
                               AND ul.user_id = ?
     LEFT JOIN phrases l2       ON s.to_phrase_id   = l2.phrase_id
     LEFT JOIN user_phrases ul2 ON l2.phrase_id     = ul2.phrase_id
                               AND ul2.user_id = ?
         WHERE s.triple_id IN (?)
      ORDER BY s.verb_id,
               triple_name,
               s.triple_id';