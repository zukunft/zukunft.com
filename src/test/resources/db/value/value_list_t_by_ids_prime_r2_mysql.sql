PREPARE value_list_t_by_ids_prime_r2 FROM
   'SELECT     s.phrase_id_1,
               s.phrase_id_2,
               s.phrase_id_3,
               s.phrase_id_4,
               s.user_id,
               IF(u.text_value    IS NULL, s.text_value,    u.text_value)    AS text_value,
               IF(u.source_id     IS NULL, s.source_id,     u.source_id)     AS source_id,
               IF(u.last_update   IS NULL, s.last_update,   u.last_update)   AS last_update,
               IF(u.excluded      IS NULL, s.excluded,      u.excluded)      AS excluded,
               IF(u.share_type_id IS NULL, s.share_type_id, u.share_type_id) AS share_type_id,
               IF(u.protect_id    IS NULL, s.protect_id,    u.protect_id)    AS protect_id,
               u.user_id AS change_user_id
          FROM values_text_prime s
     LEFT JOIN user_values_text_prime u ON s.phrase_id_1 = u.phrase_id_1
                                       AND s.phrase_id_2 = u.phrase_id_2
                                       AND s.phrase_id_3 = u.phrase_id_3
                                       AND s.phrase_id_4 = u.phrase_id_4
                                       AND u.user_id = ?
         WHERE s.phrase_id_1 = ?
           AND s.phrase_id_2 = ?
           AND s.phrase_id_3 = ?
           AND s.phrase_id_4 = ?

  UNION SELECT s.phrase_id_1,
               s.phrase_id_2,
               s.phrase_id_3,
               s.phrase_id_4,
               s.user_id,
               IF(u.text_value    IS NULL, s.text_value,    u.text_value)    AS text_value,
               IF(u.source_id     IS NULL, s.source_id,     u.source_id)     AS source_id,
               IF(u.last_update   IS NULL, s.last_update,   u.last_update)   AS last_update,
               IF(u.excluded      IS NULL, s.excluded,      u.excluded)      AS excluded,
               IF(u.share_type_id IS NULL, s.share_type_id, u.share_type_id) AS share_type_id,
               IF(u.protect_id    IS NULL, s.protect_id,    u.protect_id)    AS protect_id,
               u.user_id AS change_user_id
          FROM values_text_prime s
     LEFT JOIN user_values_text_prime u ON s.phrase_id_1 = u.phrase_id_1
                                       AND s.phrase_id_2 = u.phrase_id_2
                                       AND s.phrase_id_3 = u.phrase_id_3
                                       AND s.phrase_id_4 = u.phrase_id_4
                                       AND u.user_id = ?
         WHERE s.phrase_id_1 = ?
           AND s.phrase_id_2 = ?
           AND s.phrase_id_3 = ?
           AND s.phrase_id_4 = ?';