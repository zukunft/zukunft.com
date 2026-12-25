DROP PROCEDURE IF EXISTS result_prime_p1_update_log_8000000;
CREATE PROCEDURE result_prime_p1_update_log_8000000
    (_req_user_id      bigint,
     _change_action_id smallint,
     _field_id_user_id smallint,
     _user_name_old    text,
     _user_id_old      bigint,
     _user_name        text,
     _user_id          bigint,
     _group_id         bigint,
     _formula_id       smallint,
     _phrase_id_1      smallint,
     _phrase_id_2      smallint,
     _phrase_id_3      smallint,
     _phrase_id_4      smallint)
BEGIN

    INSERT INTO changes ( user_id,     change_action_id, change_field_id,  old_value,     new_value, old_id,      new_id,  row_id)
         SELECT          _req_user_id,_change_action_id,_field_id_user_id,_user_name_old,_user_name,_user_id_old,_user_id,_group_id ;

    UPDATE results_prime
       SET user_id = _user_id
     WHERE formula_id = _formula_id
       AND phrase_id_1 = _phrase_id_1
       AND phrase_id_2 = _phrase_id_2
       AND phrase_id_3 = _phrase_id_3
       AND phrase_id_4 = _phrase_id_4;

END;

PREPARE result_prime_p1_update_log_8000000_call FROM
    'SELECT result_prime_p1_update_log_8000000 (?,?,?,?,?,?,?,?,?,?,?,?,?)';

SELECT result_prime_p1_update_log_8000000
       (2,
        1,
        922,
        'zukunft.com system test',
        3,
        'zukunft.com system test partner',
        4,
        5,
        0,
        5,
        0,
        0,
        0);