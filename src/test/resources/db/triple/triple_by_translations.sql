PREPARE triple_by_translations (bigint) AS
    SELECT     triple_id,
               user_id,
               language_id,
               triple_name,
               description,
               plural
          FROM user_triples
         WHERE triple_id = $1
           AND language_id <> 1;