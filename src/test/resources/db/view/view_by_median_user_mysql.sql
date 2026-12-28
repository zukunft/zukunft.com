PREPARE view_by_median_user FROM
   'SELECT     view_id,
               view_name,
               user_id
          FROM user_views
         WHERE view_id = ?
           AND ( excluded <> ?
            OR   excluded IS NULL )
           AND language_id = 1';