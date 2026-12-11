PREPARE group_prime_update_user_10 (text, bigint, bigint) AS
    UPDATE user_groups_prime
       SET group_name = $1
     WHERE group_id = $2
       AND user_id = $3
       AND language_id = 1;