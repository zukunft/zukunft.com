PREPARE source_by_translations (bigint) AS
    SELECT     source_id,
               source_name,
               user_id,
               language_id,
               description
          FROM user_sources
         WHERE source_id = $1
           AND language_id <> 1;