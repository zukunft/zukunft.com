PREPARE value_big_norm_by_ids_2 (bigint[]) AS
    SELECT     group_id,
               numeric_value,
               source_id,
               last_update,
               excluded,
               share_type_id,
               protect_id,
               user_id
          FROM values_big
         WHERE group_id = ANY ($1);