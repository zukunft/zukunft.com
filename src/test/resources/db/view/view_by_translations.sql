PREPARE view_by_translations (bigint) AS
    SELECT     view_id,
               view_name,
               user_id,
               language_id,
               description
          FROM user_views
         WHERE view_id = $1
           AND language_id <> 1;