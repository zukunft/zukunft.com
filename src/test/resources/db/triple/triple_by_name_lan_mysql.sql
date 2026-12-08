PREPARE triple_by_name_lan FROM
   'SELECT     s.triple_id,
               u.triple_id AS user_triple_id,
               s.user_id,
               s.from_phrase_id,
               s.verb_id,
               s.to_phrase_id,
               s.code_id,
               s.`usage`,
               s.triple_condition_id,
               IF(lu.triple_name IS NULL, IF(lo.triple_name IS NULL, IF(u.triple_name IS NULL, s.triple_name, u.triple_name), lo.triple_name), lu.triple_name) AS triple_name,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS triple_name_translated,
               IF(lu.name_given IS NULL, IF(lo.name_given IS NULL, IF(u.name_given IS NULL, s.name_given, u.name_given), lo.name_given), lu.name_given) AS name_given,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS name_given_translated,
               IF(lu.name_generated IS NULL, IF(lo.name_generated IS NULL, IF(u.name_generated IS NULL, s.name_generated, u.name_generated), lo.name_generated), lu.name_generated) AS name_generated,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS name_generated_translated,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS description_translated,
               IF(u.weight         IS NULL, s.weight,         u.weight)         AS weight,
               IF(u.phrase_type_id IS NULL, s.phrase_type_id, u.phrase_type_id) AS phrase_type_id,
               IF(u.view_id        IS NULL, s.view_id,        u.view_id)        AS view_id,
               IF(u.impact         IS NULL, s.impact,         u.impact)         AS impact,
               IF(u.excluded       IS NULL, s.excluded,       u.excluded)       AS excluded,
               IF(u.share_type_id  IS NULL, s.share_type_id,  u.share_type_id)  AS share_type_id,
               IF(u.protect_id     IS NULL, s.protect_id,     u.protect_id)     AS protect_id
          FROM triples s
     LEFT JOIN user_triples u  ON s.triple_id = u.triple_id
                              AND u.user_id = ?
                              AND u.language_id = 1
     LEFT JOIN user_triples lu ON s.triple_id = lu.triple_id
                              AND lu.user_id = ?
                              AND lu.language_id = ?
     LEFT JOIN user_triples lo ON s.triple_id = lo.triple_id
                              AND lo.user_id = s.user_id
                              AND lo.language_id = ?
         WHERE (lu.triple_name = ? OR (lu.triple_name IS NULL
           AND (lo.triple_name = ? OR (lo.triple_name IS NULL
           AND (u.triple_name = ? OR (s.triple_name = ?
           AND u.triple_name IS NULL))))))';