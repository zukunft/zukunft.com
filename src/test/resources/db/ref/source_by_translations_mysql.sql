PREPARE source_by_translations FROM
   'SELECT     source_id,
               source_name,
               user_id,
               language_id,
               description
          FROM user_sources
         WHERE source_id = ?
           AND language_id <> 1';