CREATE OR REPLACE FUNCTION value_prime_p3_update_log_8010000
    (_req_user_id      bigint,
     _change_action_id smallint,
     _field_id_user_id smallint,
     _user_name_old    text,
     _user_id_old      bigint,
     _user_name        text,
     _user_id          bigint,
     _group_id         bigint,
     _phrase_id_1      smallint,
     _phrase_id_2      smallint,
     _phrase_id_3      smallint,
     _phrase_id_4      smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id,     change_action_id, change_field_id,  old_value,     new_value, old_id,      new_id,  row_id)
         SELECT          _req_user_id,_change_action_id,_field_id_user_id,_user_name_old,_user_name,_user_id_old,_user_id,_group_id ;

    UPDATE values_prime
       SET user_id     = _user_id,
           last_update = Now()
     WHERE phrase_id_1 = _phrase_id_1
       AND phrase_id_2 = _phrase_id_2
       AND phrase_id_3 = _phrase_id_3
       AND phrase_id_4 = _phrase_id_4;

END
$$ LANGUAGE plpgsql;

PREPARE value_prime_p3_update_log_8010000_call
        (bigint, smallint, smallint, text, bigint, text, bigint, bigint, smallint, smallint, smallint, smallint) AS
SELECT value_prime_p3_update_log_8010000
        ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12);

SELECT value_prime_p3_update_log_8010000
       (2::bigint,
        1::smallint,
        286::smallint,
        'zukunft.com system test'::text,
        3::bigint,
        'zukunft.com system test partner'::text,
        4::bigint,
        1267033637000::bigint,
        295::smallint,
        279::smallint,
        136::smallint,
        0::smallint);