/* the sql procedures of the program, which a setup drops with the tables, so that it creates them again like on a new
   pod; the name is also the target of the drop, because a procedure name is unique in its database */
SELECT
    routine_name AS function_name,
    routine_name AS drop_target
  FROM
    information_schema.routines
 WHERE
    routine_schema = DATABASE()
   AND routine_type = 'PROCEDURE'
ORDER BY
    routine_name;
