PREPARE result_prime_p1_update_outdated FROM
    'UPDATE results_prime
        SET outdated = ?
      WHERE formula_id = ?
        AND phrase_id_1 = ?
        AND phrase_id_2 = ?
        AND phrase_id_3 = ?
        AND phrase_id_4 = ?';
