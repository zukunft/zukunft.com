PREPARE result_update_outdated FROM
    'UPDATE results
        SET outdated = ?
      WHERE group_id = ?';
