PREPARE group_by_translated_names FROM
   'SELECT     group_id,
               group_name
          FROM `groups`
         WHERE group_name IN (?)
UNION
    SELECT     group_id,
               group_name
          FROM user_groups
         WHERE group_name IN (?)
UNION
    SELECT     group_id,
               group_name
          FROM groups_prime
         WHERE group_name IN (?)
UNION
    SELECT     group_id,
               group_name
          FROM user_groups_prime
         WHERE group_name IN (?)
UNION
    SELECT     group_id,
               group_name
          FROM groups_big
         WHERE group_name IN (?)
UNION
    SELECT     group_id,
               group_name
          FROM user_groups_big
         WHERE group_name IN (?)';
