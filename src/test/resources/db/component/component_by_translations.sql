PREPARE component_by_translations (bigint) AS
    SELECT     component_id,
               component_name,
               user_id,
               language_id,
               description
          FROM user_components
         WHERE component_id = $1
           AND language_id <> 1;