PREPARE value_big_changer_ex_owner_user (text, bigint, bigint) AS
    SELECT     group_id,
               user_id
          FROM user_values_big
         WHERE group_id = $1
           AND user_id <> $2
           AND ( excluded <> $3
            OR   excluded IS NULL );