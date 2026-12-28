PREPARE formula_user_sandbox (bigint) AS
    SELECT     formula_id,
               formula_name,
               user_id,
               formula_text,
               resolved_text,
               latex,
               description,
               formula_type_id,
               all_values_needed,
               last_update,
               view_id,
               usage,
               impact,
               excluded,
               share_type_id,
               protect_id
          FROM user_formulas
         WHERE formula_id = $1
           AND language_id = 1;