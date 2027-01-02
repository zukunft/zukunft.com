PREPARE word_by_user_list (bigint, bigint) AS
    SELECT     s.word_id,
               s.word_name,
               l.user_id,
               l.user_name
          FROM user_words s
     LEFT JOIN users l ON s.user_id = l.user_id
         WHERE s.word_id = $1
           AND ( s.excluded <> $2
            OR   s.excluded IS NULL )
           AND s.language_id = 1;