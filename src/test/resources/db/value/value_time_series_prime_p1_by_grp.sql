PREPARE value_time_series_prime_p1_by_grp (bigint, bigint, bigint, bigint, bigint) AS
    SELECT     s.phrase_id_1,
               s.phrase_id_2,
               s.phrase_id_3,
               s.phrase_id_4,
               s.user_id,
               s.value_time_series_id,
               CASE WHEN (u.source_id     IS     NULL) THEN s.source_id     ELSE u.source_id     END AS source_id,
               CASE WHEN (u.excluded      IS     NULL) THEN s.excluded      ELSE u.excluded      END AS excluded,
               CASE WHEN (u.share_type_id IS     NULL) THEN s.share_type_id ELSE u.share_type_id END AS share_type_id,
               CASE WHEN (u.protect_id    IS     NULL) THEN s.protect_id    ELSE u.protect_id    END AS protect_id
          FROM values_time_series_prime s
     LEFT JOIN user_values_time_series_prime u ON s.phrase_id_1 = u.phrase_id_1
                                              AND s.phrase_id_2 = u.phrase_id_2
                                              AND s.phrase_id_3 = u.phrase_id_3
                                              AND s.phrase_id_4 = u.phrase_id_4
                                              AND u.user_id = $1
         WHERE s.phrase_id_1 = $2
           AND s.phrase_id_2 = $3
           AND s.phrase_id_3 = $4
           AND s.phrase_id_4 = $5;