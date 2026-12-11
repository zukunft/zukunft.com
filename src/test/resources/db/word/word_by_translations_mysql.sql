PREPARE word_by_translations FROM
   'SELECT     word_id,
               word_name,
               user_id,
               language_id,
               description,
               plural
          FROM user_words
         WHERE word_id = ?
           AND language_id <> 1';