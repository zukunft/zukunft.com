PREPARE result_update_outdated_user FROM
    'UPDATE user_results
        SET outdated = ?
      WHERE group_id = ?';
