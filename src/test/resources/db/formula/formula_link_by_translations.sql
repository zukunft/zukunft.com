PREPARE formula_link_by_translations (bigint) AS
    SELECT     formula_link_id,
               user_id,
               language_id,
               description
          FROM user_formula_links
         WHERE formula_link_id = $1
           AND language_id <> 1;