PREPARE formula_update_00200000000100000_user FROM
    'UPDATE user_formulas
        SET formula_name = ?,
            last_update  = Now()
      WHERE formula_id = ?
        AND user_id = ?
        AND language_id = 1';