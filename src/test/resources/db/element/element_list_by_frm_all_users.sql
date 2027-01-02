PREPARE element_list_by_frm_all_users (bigint) AS
    SELECT element_id,
           formula_id,
           user_id,
           element_type_id,
           ref_id
      FROM elements
     WHERE formula_id = $1;