PREPARE value_text_norm_by_ids_2 (bigint[]) AS
    SELECT     group_id,
               text_value,
               source_id,
               last_update,
               excluded,
               share_type_id,
               protect_id,
               user_id
          FROM values_text
         WHERE group_id = ANY ($1);