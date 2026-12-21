PREPARE group_big_by_translations_ids FROM
   'SELECT     group_id,
               group_name,
               user_id,
               language_id,
               description
          FROM user_groups_big
         WHERE group_id IN (?)
           AND language_id <> 1';
