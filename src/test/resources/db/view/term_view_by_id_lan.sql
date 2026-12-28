PREPARE term_view_by_id_lan (bigint, bigint, bigint) AS
    SELECT     s.term_view_id,
               u.term_view_id AS user_term_view_id,
               s.user_id,
               s.term_id,
               s.view_link_type_id,
               s.view_id,
               CASE WHEN (lu.description IS NULL) THEN CASE WHEN (lo.description IS NULL) THEN CASE WHEN (u.description IS NULL) THEN s.description ELSE u.description END ELSE lo.description END ELSE lu.description END AS description,
               CASE WHEN (u.order_nbr     IS     NULL) THEN s.order_nbr     ELSE u.order_nbr     END AS order_nbr,
               CASE WHEN (u.view_style_id IS     NULL) THEN s.view_style_id ELSE u.view_style_id END AS view_style_id,
               CASE WHEN (u.excluded      IS     NULL) THEN s.excluded      ELSE u.excluded      END AS excluded,
               CASE WHEN (u.share_type_id IS     NULL) THEN s.share_type_id ELSE u.share_type_id END AS share_type_id,
               CASE WHEN (u.protect_id    IS     NULL) THEN s.protect_id    ELSE u.protect_id    END AS protect_id
          FROM term_views s
     LEFT JOIN user_term_views u  ON s.term_view_id = u.term_view_id
                                 AND u.user_id = $1
                                 AND u.language_id = 1
     LEFT JOIN user_term_views lu ON s.term_view_id = lu.term_view_id
                                 AND lu.user_id = $1
                                 AND lu.language_id = $2
     LEFT JOIN user_term_views lo ON s.term_view_id = lo.term_view_id
                                 AND lo.user_id = s.user_id
                                 AND lo.language_id = $2
         WHERE s.term_view_id = $3;