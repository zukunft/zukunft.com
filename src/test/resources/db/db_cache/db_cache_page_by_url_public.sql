PREPARE db_cache_page_by_url_public (text) AS
    SELECT     db_cache_page_id,
               url,
               html_page,
               user_id,
               last_update
          FROM db_cache_pages_public
         WHERE url = $1;
