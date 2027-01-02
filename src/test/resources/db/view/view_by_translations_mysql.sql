PREPARE view_by_translations FROM
   'SELECT     view_id,
               view_name,
               user_id,
               language_id,
               description
          FROM user_views
         WHERE view_id = ?
           AND language_id <> 1';