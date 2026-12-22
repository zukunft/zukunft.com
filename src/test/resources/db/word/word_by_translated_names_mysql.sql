PREPARE word_by_translated_names FROM
   'SELECT     word_id,
               word_name
          FROM words
         WHERE word_name IN (?)
UNION
    SELECT     word_id,
               word_name
          FROM user_words
         WHERE word_name IN (?)';
