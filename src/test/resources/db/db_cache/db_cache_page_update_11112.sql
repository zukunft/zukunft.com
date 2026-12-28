PREPARE db_cache_page_update_11112 (bigint, text, text, bigint, timestamp, bigint) AS
    UPDATE db_cache_pages
       SET db_cache_page_id = $1,
           url              = $2,
           html_page        = $3,
           user_id          = $4,
           last_update      = $5
     WHERE db_cache_page_id = $6;