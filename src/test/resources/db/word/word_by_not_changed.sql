PREPARE word_by_not_changed (bigint) AS
    SELECT     user_id
          FROM user_words
         WHERE word_id = $1
           AND (excluded <> 1 OR excluded is NULL)
           AND language_id = 1;