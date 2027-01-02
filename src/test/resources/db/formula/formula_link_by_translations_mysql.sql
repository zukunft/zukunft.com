PREPARE formula_link_by_translations FROM
   'SELECT     formula_link_id,
               user_id,
               language_id,
               description
          FROM user_formula_links
         WHERE formula_link_id = ?
           AND language_id <> 1';