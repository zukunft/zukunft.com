PREPARE result_insert_1100000_user (text, bigint, numeric, smallint) AS
    INSERT INTO user_results (group_id, user_id, numeric_value, last_update, outdated)
         VALUES              ($1, $2, $3, Now(), $4)
      RETURNING group_id;