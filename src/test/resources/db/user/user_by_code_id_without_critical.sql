PREPARE user_by_code_id_without_critical (text) AS
    SELECT     user_id,
               user_name,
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
         WHERE code_id = $1
           AND code_id IS NOT NULL;
