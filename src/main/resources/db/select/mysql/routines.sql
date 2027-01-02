/* get the function names from the database*/
SELECT
    routines.routine_name
  FROM
    information_schema.routines
 WHERE
    routines.routine_schema = DATABASE()
ORDER BY
    routines.routine_name;