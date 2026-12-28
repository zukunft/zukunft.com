PREPARE formula_by_translations (bigint) AS
    SELECT     formula_id,
               formula_name,
               user_id,
               language_id,
               description
          FROM user_formulas
         WHERE formula_id = $1
           AND language_id <> 1;