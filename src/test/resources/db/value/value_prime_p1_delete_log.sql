CREATE OR REPLACE FUNCTION value_prime_p1_delete_log
    (_user_id                bigint,
     _change_action_id       smallint,
     _field_id_numeric_value smallint,
     _numeric_value          numeric,
     _group_id               bigint,
     _phrase_id_1            smallint,
     _phrase_id_2            smallint,
     _phrase_id_3            smallint,
     _phrase_id_4            smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO change_values_prime ( user_id, change_action_id, change_field_id,        old_value,     group_id)
         SELECT                      _user_id,_change_action_id,_field_id_numeric_value,_numeric_value,_group_id ;

    DELETE
      FROM values_prime
     WHERE phrase_id_1 = _phrase_id_1
       AND phrase_id_2 = _phrase_id_2
       AND phrase_id_3 = _phrase_id_3
       AND phrase_id_4 = _phrase_id_4;

END
$$ LANGUAGE plpgsql;

PREPARE value_prime_p1_delete_log_call
        (bigint, smallint, smallint, numeric, bigint, smallint, smallint, smallint, smallint) AS
SELECT value_prime_p1_delete_log
        ($1,$2,$3,$4,$5,$6,$7,$8,$9);

SELECT value_prime_p1_delete_log
       (3::bigint,
        3::smallint,
        283::smallint,
        3.1415926535898::numeric,
        5::bigint,
        5::smallint,
        0::smallint,
        0::smallint,
        0::smallint);