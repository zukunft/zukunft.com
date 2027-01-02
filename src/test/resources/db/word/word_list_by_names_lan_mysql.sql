PREPARE word_list_by_names_lan FROM
   'SELECT     s.word_id,
               u.word_id AS user_word_id,
               s.user_id,
               s.code_id,
               s.`usage`,
               IF(lu.word_name IS NULL, IF(lo.word_name IS NULL, IF(u.word_name IS NULL, s.word_name, u.word_name), lo.word_name), lu.word_name) AS word_name,
               IF(lu.language_id IS NULL, IF(lo.language_id IS NULL, 0, 1), 1) AS word_name_translated,
               IF(lu.plural IS NULL, IF(lo.plural IS NULL, IF(u.plural IS NULL, s.plural, u.plural), lo.plural), lu.plural) AS plural,
               IF(lu.description IS NULL, IF(lo.description IS NULL, IF(u.description IS NULL, s.description, u.description), lo.description), lu.description) AS description,
               IF(u.phrase_type_id IS NULL, s.phrase_type_id, u.phrase_type_id) AS phrase_type_id,
               IF(u.view_id        IS NULL, s.view_id,        u.view_id)        AS view_id,
               IF(u.impact         IS NULL, s.impact,         u.impact)         AS impact,
               IF(u.excluded       IS NULL, s.excluded,       u.excluded)       AS excluded,
               IF(u.share_type_id  IS NULL, s.share_type_id,  u.share_type_id)  AS share_type_id,
               IF(u.protect_id     IS NULL, s.protect_id,     u.protect_id)     AS protect_id
          FROM words s
     LEFT JOIN user_words u   ON s.word_id  = u.word_id
                             AND u.user_id = ?
                             AND u.language_id = 1
     LEFT JOIN user_words lu  ON s.word_id  = lu.word_id
                             AND lu.user_id = ?
                             AND lu.language_id = ?
     LEFT JOIN user_words lo  ON s.word_id  = lo.word_id
                             AND lo.user_id = s.user_id
                             AND lo.language_id = ? WHERE ((lu.word_name IN (?) OR (lu.word_name IS NULL
                             AND lo.word_name IN (?))) OR ((u.word_name IN (?) OR (s.word_name IN (?)
                             AND u.word_name IS NULL)) IS TRUE
                             AND NOT EXISTS (SELECT ns.word_id FROM words ns
     LEFT JOIN user_words nu  ON ns.word_id = nu.word_id
                             AND nu.user_id = ?
                             AND nu.language_id = 1
     LEFT JOIN user_words nlu ON ns.word_id = nlu.word_id
                             AND nlu.user_id = ?
                             AND nlu.language_id = ?
     LEFT JOIN user_words nlo ON ns.word_id = nlo.word_id
                             AND nlo.user_id = ns.user_id
                             AND nlo.language_id = ?
         WHERE (nlu.word_name = COALESCE(u.word_name, s.word_name) OR (nlu.word_name IS NULL
           AND nlo.word_name = COALESCE(u.word_name, s.word_name)))
           AND COALESCE(nu.excluded, ns.excluded, 0) = 0)))
      ORDER BY s.`usage` DESC,
               word_name';