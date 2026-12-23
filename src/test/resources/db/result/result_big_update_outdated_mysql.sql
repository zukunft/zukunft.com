PREPARE result_big_update_outdated FROM
    'UPDATE results_big
        SET outdated = ?
      WHERE group_id = ?';
