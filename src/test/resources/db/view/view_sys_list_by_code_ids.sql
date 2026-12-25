PREPARE view_sys_list_by_code_ids AS
    SELECT     view_id,
               code_id
          FROM views
         WHERE code_id IS NOT NULL
      ORDER BY view_id;
