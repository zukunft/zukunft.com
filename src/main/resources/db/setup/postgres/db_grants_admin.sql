/* the rights of the admin user of the pod, executed after db_grants.sql if the user has a password in the .env
   (sql_db::grant_app_user): it also changes the configuration, the types and the profile of an admin */
GRANT USAGE ON SCHEMA public TO {admin_user};
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO {admin_user};
GRANT USAGE, SELECT, UPDATE ON ALL SEQUENCES IN SCHEMA public TO {admin_user};
CREATE SCHEMA IF NOT EXISTS {admin_user};
GRANT USAGE, CREATE ON SCHEMA {admin_user} TO {admin_user};
/* not sys_log_functions, change_tables and change_fields, because each request may add a row */
REVOKE INSERT, UPDATE, DELETE ON config, ip_ranges, sys_log_levels, sys_log_statuum, job_statuum, job_types,
    change_actions, element_types, formula_link_types, formula_types, languages, language_forms, protection_types,
    ref_types, share_types, source_types, system_time_types, user_official_types, user_profiles, user_types,
    user_statuum, position_types, component_link_types, component_types, view_link_types, view_types, view_styles,
    view_relation_types, phrase_types, db_cache_statuum, db_cache_types FROM {app_user};
/* a signup and a login also write a profile, so only the profiles admin and system are refused */
CREATE OR REPLACE FUNCTION public.users_profile_check() RETURNS trigger
    LANGUAGE plpgsql SET search_path = public, pg_temp
    AS $$ BEGIN
        IF (TG_OP = 'INSERT' OR NEW.user_profile_id IS DISTINCT FROM OLD.user_profile_id)
            AND EXISTS (SELECT 1 FROM public.user_profiles p
                         WHERE p.user_profile_id = NEW.user_profile_id AND p.code_id IN ('admin', 'system'))
            AND session_user <> {admin_name}
            AND session_user <> (SELECT pg_get_userbyid(c.relowner) FROM pg_class c WHERE c.oid = TG_RELID)
        THEN
            RAISE EXCEPTION 'the database user % may not set the user profile %', session_user, NEW.user_profile_id
                USING ERRCODE = 'insufficient_privilege';
        END IF;
        RETURN NEW;
    END $$;
CREATE TRIGGER users_profile_check BEFORE INSERT OR UPDATE OF user_profile_id ON public.users
    FOR EACH ROW EXECUTE FUNCTION public.users_profile_check();
