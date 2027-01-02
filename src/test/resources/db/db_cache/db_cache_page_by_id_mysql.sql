PREPARE db_cache_page_by_id FROM
   'SELECT     db_cache_page_id,
               `url`,
               html_page,
               user_id,
               last_update
          FROM db_cache_pages
         WHERE db_cache_page_id = ?';