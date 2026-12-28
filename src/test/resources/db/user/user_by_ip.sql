PREPARE user_by_ip (text) AS
    SELECT     user_id,
               user_name,
               ip_address,
               email,
               password,
               activation_key,
               activation_timeout,
               last_login,
               last_logoff,
               user_profile_id,
               code_id,
               user_type_id,
               right_level,
               user_status_id,
               excluded,
               created,
               description,
               first_name,
               last_name,
               term_id,
               view_id,
               source_id,
               verb_id,
               uses_sandbox
          FROM users
         WHERE ip_address = $1
      ORDER BY user_id;