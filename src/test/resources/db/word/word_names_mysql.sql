PREPARE word_names FROM
   'SELECT     s.word_id,
               u.word_id AS user_word_id,
               s.user_id,
               IF(u.word_name IS NULL, s.word_name, u.word_name) AS word_name
          FROM words s
     LEFT JOIN user_words u ON s.word_id = u.word_id
                           AND u.user_id = ?
                           AND u.language_id = 1
         WHERE s.phrase_type_id <> 21
      ORDER BY s.word_name
         LIMIT ?
        OFFSET ?';