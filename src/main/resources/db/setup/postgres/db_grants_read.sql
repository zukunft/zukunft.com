/* the rights of the read user of the pod, executed after db_grants.sql if the user has a password in the .env
   (sql_db::grant_app_user): it reads all but the sessions and the critical fields of the users */
GRANT USAGE ON SCHEMA public TO {read_user};
GRANT SELECT ON ALL TABLES IN SCHEMA public TO {read_user};
REVOKE SELECT ON sessions, users FROM {read_user};
GRANT SELECT (user_id, user_name, description, code_id, user_profile_id, user_type_id, excluded, right_level,
    email_status, mobile_status, first_name, last_name, name_triple_id, geo_triple_id, geo_status_id, official_id_type,
    official_id_status, term_id, view_id, source_id, verb_id, user_status_id, uses_sandbox, created, last_login,
    last_logoff) ON users TO {read_user};
/* with the rights of the owner, so that the user of a request is found by the ip without the right to read the ips */
CREATE OR REPLACE FUNCTION public.user_ids_by_ip(par_ip text) RETURNS SETOF bigint
    LANGUAGE sql STABLE SECURITY DEFINER SET search_path = public, pg_temp
    AS $$ SELECT user_id FROM public.users WHERE ip_address = par_ip ORDER BY user_id $$;
REVOKE ALL ON FUNCTION public.user_ids_by_ip(text) FROM PUBLIC;
GRANT EXECUTE ON FUNCTION public.user_ids_by_ip(text) TO {read_user};
