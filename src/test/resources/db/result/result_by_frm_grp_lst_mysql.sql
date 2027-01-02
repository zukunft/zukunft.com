PREPARE result_by_frm_grp_lst FROM
   'SELECT     group_id,
               formula_id,
               user_id,
               source_group_id,
               numeric_value,
               last_update,
               outdated
          FROM results
         WHERE formula_id = ?
           AND group_id IN (?)';