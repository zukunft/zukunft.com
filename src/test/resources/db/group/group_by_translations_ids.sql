PREPARE group_by_translations_ids (text[]) AS
    SELECT     group_id,
               group_name,
               user_id,
               language_id,
               description
          FROM user_groups
         WHERE group_id = ANY ($1)
           AND language_id <> 1;
