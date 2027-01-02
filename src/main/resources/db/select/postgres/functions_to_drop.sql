/* the sql functions of the program, which a setup drops with the tables, so that it creates them again like on a new
   pod; by the signature, because a name may be used with other parameters, and without those of an extension */
SELECT
    p.proname AS function_name,
    p.oid::regprocedure AS drop_target
  FROM
    pg_proc p
  JOIN
    pg_namespace n ON n.oid = p.pronamespace
 WHERE
    n.nspname = 'public'
   AND p.prokind = 'f'
   AND NOT EXISTS (SELECT 1 FROM pg_depend d WHERE d.objid = p.oid AND d.deptype = 'e')
ORDER BY
    p.proname;
