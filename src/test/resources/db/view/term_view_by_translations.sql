PREPARE term_view_by_translations (bigint) AS
    SELECT     term_view_id,
               user_id,
               language_id,
               description
          FROM user_term_views
         WHERE term_view_id = $1
           AND language_id <> 1;