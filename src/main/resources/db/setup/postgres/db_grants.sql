/* the rights of the user of the pod on the tables of the setup user, executed at the end of each setup and upgrade
   (sql_db::grant_app_user): it reads and changes rows, but never drops, truncates or changes a table */
GRANT USAGE ON SCHEMA public TO {app_user};
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO {app_user};
GRANT USAGE, SELECT, UPDATE ON ALL SEQUENCES IN SCHEMA public TO {app_user};
/* the program creates its sql functions on the first use, so they need a schema that is found before public */
CREATE SCHEMA IF NOT EXISTS {app_user};
GRANT USAGE, CREATE ON SCHEMA {app_user} TO {app_user};
ALTER DATABASE {db_name} SET search_path TO "$user", public;
/* created again by db_grants_admin.sql if the pod has an admin user */
DROP TRIGGER IF EXISTS users_profile_check ON public.users;
