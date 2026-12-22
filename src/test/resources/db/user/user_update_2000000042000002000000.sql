PREPARE user_update_2000000042000002000000 (text, text, text, text, bigint) AS
    UPDATE users
       SET user_name       = $1,
           user_profile_id = $2,
           code_id         = $3,
           description     = $4
     WHERE user_id = $5;