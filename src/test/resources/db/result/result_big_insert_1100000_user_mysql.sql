PREPARE result_big_insert_1100000_user FROM
    'INSERT INTO user_results_big (group_id, user_id, numeric_value, last_update, outdated)
          VALUES                  (?, ?, ?, Now(), ?)';