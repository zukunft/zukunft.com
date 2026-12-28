PREPARE result_big_update_outdated_user FROM
    'UPDATE user_results_big
        SET outdated = ?
      WHERE group_id = ?';
