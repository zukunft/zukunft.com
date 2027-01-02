PREPARE ref_by_translations FROM
   'SELECT     ref_id,
               user_id,
               language_id,
               description
          FROM user_refs
         WHERE ref_id = ?
           AND language_id <> 1';