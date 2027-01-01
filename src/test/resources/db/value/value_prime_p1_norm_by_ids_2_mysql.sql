PREPARE value_prime_p1_norm_by_ids_2 FROM
   'SELECT     phrase_id_1,
               phrase_id_2,
               phrase_id_3,
               phrase_id_4,
               numeric_value,
               source_id,
               last_update,
               excluded,
               share_type_id,
               protect_id,
               user_id
          FROM values_prime
         WHERE phrase_id_1 = ?
           AND phrase_id_2 = ?
           AND phrase_id_3 = ?
           AND phrase_id_4 = ?

  UNION SELECT phrase_id_1,
               phrase_id_2,
               phrase_id_3,
               phrase_id_4,
               numeric_value,
               source_id,
               last_update,
               excluded,
               share_type_id,
               protect_id,
               user_id
          FROM values_prime
         WHERE phrase_id_1 = ?
           AND phrase_id_2 = ?
           AND phrase_id_3 = ?
           AND phrase_id_4 = ?';