DROP PROCEDURE IF EXISTS value_prime_p1_delete_log_user;
CREATE PROCEDURE value_prime_p1_delete_log_user
    (_user_id                bigint,
     _change_action_id       smallint,
     _field_id_numeric_value smallint,
     _numeric_value          numeric,
     _group_id               bigint,
     _phrase_id_1            smallint,
     _phrase_id_2            smallint,
     _phrase_id_3            smallint,
     _phrase_id_4            smallint,
     _source_id              bigint)
BEGIN

    INSERT INTO change_values_prime ( user_id, change_action_id, change_field_id,        old_value,     group_id)
         SELECT                      _user_id,_change_action_id,_field_id_numeric_value,_numeric_value,_group_id ;

    DELETE
      FROM user_values_prime
     WHERE phrase_id_1 = _phrase_id_1
       AND phrase_id_2 = _phrase_id_2
       AND phrase_id_3 = _phrase_id_3
       AND phrase_id_4 = _phrase_id_4
       AND user_id = _user_id
       AND source_id <=> _source_id;

END;

PREPARE value_prime_p1_delete_log_user_call FROM
    'SELECT value_prime_p1_delete_log_user (?,?,?,?,?,?,?,?,?,?)';

SELECT value_prime_p1_delete_log_user
       (3,
        3,
        295,
        3.1415926535898,
        5,
        5,
        0,
        0,
        0,
        null);