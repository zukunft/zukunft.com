PREPARE source_by_usr_cfg (bigint, bigint) AS
    SELECT     source_id,
               source_name,
               description,
               url,
               doi,
               source_type_id,
               view_id,
               usage,
               excluded
          FROM user_sources
         WHERE source_id = $1
           AND user_id = $2
           AND language_id = 1;