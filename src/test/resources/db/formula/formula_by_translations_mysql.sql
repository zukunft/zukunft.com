PREPARE formula_by_translations FROM
   'SELECT     formula_id,
               formula_name,
               user_id,
               language_id,
               description
          FROM user_formulas
         WHERE formula_id = ?
           AND language_id <> 1';