PREPARE view_by_median_user (bigint, bigint) AS
    SELECT     view_id,
               view_name,
               user_id
          FROM user_views
         WHERE view_id = $1
           AND ( excluded <> $2
            OR   excluded IS NULL )
           AND language_id = 1;