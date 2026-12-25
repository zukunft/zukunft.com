PREPARE result_by_frm_grp_lst (bigint, bigint[]) AS
    SELECT     group_id,
               formula_id,
               user_id,
               source_group_id,
               numeric_value,
               last_update,
               outdated
          FROM results
         WHERE formula_id = $1
           AND group_id = ANY ($2);