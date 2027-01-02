PREPARE group_prime_update_user_10 FROM
    'UPDATE user_groups_prime
        SET group_name = ?
      WHERE group_id = ?
        AND user_id = ?
        AND language_id = 1';