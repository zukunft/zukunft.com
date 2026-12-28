CREATE OR REPLACE FUNCTION result_main_p4_update_log_8000000
    (_req_user_id      bigint,
     _change_action_id smallint,
     _field_id_user_id smallint,
     _user_name_old    text,
     _user_id_old      bigint,
     _user_name        text,
     _user_id          bigint,
     _group_id         text,
     _formula_id       smallint,
     _phrase_id_1      smallint,
     _phrase_id_2      smallint,
     _phrase_id_3      smallint,
     _phrase_id_4      smallint,
     _phrase_id_5      smallint,
     _phrase_id_6      smallint,
     _phrase_id_7      smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes_norm ( user_id,     change_action_id, change_field_id,  old_value,     new_value, old_id,      new_id,  row_id)
         SELECT               _req_user_id,_change_action_id,_field_id_user_id,_user_name_old,_user_name,_user_id_old,_user_id,_group_id ;

    UPDATE results_main
       SET user_id = _user_id
     WHERE formula_id = _formula_id
       AND phrase_id_1 = _phrase_id_1
       AND phrase_id_2 = _phrase_id_2
       AND phrase_id_3 = _phrase_id_3
       AND phrase_id_4 = _phrase_id_4
       AND phrase_id_5 = _phrase_id_5
       AND phrase_id_6 = _phrase_id_6
       AND phrase_id_7 = _phrase_id_7;

END
$$ LANGUAGE plpgsql;

PREPARE result_main_p4_update_log_8000000_call
        (bigint, smallint, smallint, text, bigint, text, bigint, text, smallint, smallint, smallint, smallint, smallint, smallint, smallint, smallint) AS
SELECT result_main_p4_update_log_8000000
        ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13,$14,$15,$16);

SELECT result_main_p4_update_log_8000000
       (2::bigint,
        1::smallint,
        922::smallint,
        'zukunft.com system test'::text,
        3::bigint,
        'zukunft.com system test partner'::text,
        4::bigint,
        '06+1V+2L+2b+'::text,
        0::smallint,
        136::smallint,
        225::smallint,
        279::smallint,
        295::smallint,
        0::smallint,
        0::smallint,
        0::smallint);