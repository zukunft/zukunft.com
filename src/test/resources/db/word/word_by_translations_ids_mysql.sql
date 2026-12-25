PREPARE word_by_translations_ids FROM
   'SELECT     word_id,
               word_name,
               user_id,
               language_id,
               description,
               plural
          FROM user_words
         WHERE word_id IN (?)
           AND language_id <> 1';
