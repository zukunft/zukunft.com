PREPARE component_by_translations FROM
   'SELECT     component_id,
               component_name,
               user_id,
               language_id,
               description
          FROM user_components
         WHERE component_id = ?
           AND language_id <> 1';