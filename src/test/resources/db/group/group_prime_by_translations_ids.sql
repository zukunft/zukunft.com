PREPARE group_prime_by_translations_ids (bigint[]) AS
    SELECT     group_id,
               group_name,
               user_id,
               language_id,
               description
          FROM user_groups_prime
         WHERE group_id = ANY ($1)
           AND language_id <> 1;
