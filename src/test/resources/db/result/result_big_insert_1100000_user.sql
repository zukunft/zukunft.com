PREPARE result_big_insert_1100000_user (text, bigint, numeric, smallint) AS
    INSERT INTO user_results_big (group_id, user_id, numeric_value, last_update, outdated)
         VALUES                  ($1, $2, $3, Now(), $4)
      RETURNING group_id;