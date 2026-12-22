PREPARE word_by_translated_names (text[]) AS
    SELECT     word_id,
               word_name
          FROM words
         WHERE word_name = ANY ($1)
UNION
    SELECT     word_id,
               word_name
          FROM user_words
         WHERE word_name = ANY ($1);
