PREPARE view_update_00220000000_user (text, text, bigint, bigint) AS
    UPDATE user_views
       SET view_name   = $1,
           description = $2
     WHERE view_id = $3
       AND user_id = $4
       AND language_id = 1;