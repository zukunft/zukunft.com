PREPARE word_names_like (bigint, text, bigint, bigint) AS
    SELECT     s.word_id,
               u.word_id AS user_word_id,
               s.user_id,
               CASE WHEN (u.word_name <> ''  IS NOT TRUE) THEN s.word_name ELSE u.word_name END AS word_name
          FROM words s
     LEFT JOIN user_words u ON s.word_id = u.word_id
                           AND u.user_id = $1
                           AND u.language_id = 1
         WHERE s.word_name ilike $2
           AND s.phrase_type_id <> 21
      ORDER BY s.word_name
         LIMIT $3
        OFFSET $4;