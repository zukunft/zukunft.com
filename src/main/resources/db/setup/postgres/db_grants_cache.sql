/* the rights of the cache user of the pod, executed after db_grants.sql if the user has a password in the .env
   (sql_db::grant_app_user): it reads the cached pages without login and what is needed to find and to refuse them */
/* a security barrier, because else a function of the user in the where condition could read the pages of the others */
CREATE OR REPLACE VIEW public.db_cache_pages_public WITH (security_barrier) AS
    SELECT db_cache_page_id, url, html_page, user_id, last_update FROM public.db_cache_pages WHERE user_id = 0;
GRANT USAGE ON SCHEMA public TO {cache_user};
GRANT SELECT ON db_cache_pages_public, ip_ranges TO {cache_user};
GRANT SELECT (view_id, code_id) ON views TO {cache_user};
