PREPARE word_by_translations_ids (bigint[]) AS
    SELECT     word_id,
               word_name,
               user_id,
               language_id,
               description,
               plural
          FROM user_words
         WHERE word_id = ANY ($1)
           AND language_id <> 1;
