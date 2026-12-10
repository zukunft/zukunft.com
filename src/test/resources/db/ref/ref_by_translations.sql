PREPARE ref_by_translations (bigint) AS
    SELECT     ref_id,
               user_id,
               language_id,
               description
          FROM user_refs
         WHERE ref_id = $1
           AND language_id <> 1;