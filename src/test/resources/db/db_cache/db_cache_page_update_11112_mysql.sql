PREPARE db_cache_page_update_11112 FROM
    'UPDATE db_cache_pages
        SET db_cache_page_id = ?,
            `url`            = ?,
            html_page        = ?,
            user_id          = ?,
            last_update      = ?
      WHERE db_cache_page_id = ?';