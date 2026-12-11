PREPARE word_by_usr_cfg (bigint, bigint) AS
    SELECT     word_id,
               word_name,
               plural,
               description,
               phrase_type_id,
               view_id,
               usage,
               impact,
               excluded,
               share_type_id,
               protect_id
          FROM user_words
         WHERE word_id = $1
           AND user_id = $2
           AND language_id = 1;