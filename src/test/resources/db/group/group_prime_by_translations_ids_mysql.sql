PREPARE group_prime_by_translations_ids FROM
   'SELECT     group_id,
               group_name,
               user_id,
               language_id,
               description
          FROM user_groups_prime
         WHERE group_id IN (?)
           AND language_id <> 1';
