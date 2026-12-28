PREPARE view_relation_by_translations FROM
   'SELECT     view_relation_id,
               user_id,
               language_id,
               description
          FROM user_view_relations
         WHERE view_relation_id = ?
           AND language_id <> 1';