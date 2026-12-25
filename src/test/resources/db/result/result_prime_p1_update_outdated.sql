PREPARE result_prime_p1_update_outdated
    (smallint, smallint, smallint, smallint, smallint, smallint) AS
    UPDATE results_prime
       SET outdated = $1
     WHERE formula_id = $2
       AND phrase_id_1 = $3
       AND phrase_id_2 = $4
       AND phrase_id_3 = $5
       AND phrase_id_4 = $6;
