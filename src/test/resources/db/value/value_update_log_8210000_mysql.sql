DROP PROCEDURE IF EXISTS value_update_log_8210000;
CREATE PROCEDURE value_update_log_8210000
    (_req_user_id            bigint,
     _change_action_id       smallint,
     _field_id_numeric_value smallint,
     _numeric_value_old      numeric,
     _numeric_value          numeric,
     _group_id               text,
     _field_id_user_id       smallint,
     _user_name_old          text,
     _user_id_old            bigint,
     _user_name              text,
     _user_id                bigint)
BEGIN

    INSERT INTO change_values_norm ( user_id,     change_action_id, change_field_id,        old_value,         new_value,     group_id)
         SELECT                     _req_user_id,_change_action_id,_field_id_numeric_value,_numeric_value_old,_numeric_value,_group_id ;
    INSERT INTO changes_norm ( user_id,     change_action_id, change_field_id,  old_value,     new_value, old_id,      new_id,  row_id)
         SELECT               _req_user_id,_change_action_id,_field_id_user_id,_user_name_old,_user_name,_user_id_old,_user_id,_group_id ;

    UPDATE `values`
       SET user_id       = _user_id,
           numeric_value = _numeric_value,
           last_update   = Now()
     WHERE group_id = _group_id;

END;

PREPARE value_update_log_8210000_call FROM
    'SELECT value_update_log_8210000 (?,?,?,?,?,?,?,?,?,?,?)';

SELECT value_update_log_8210000
       (2,
        1,
        283,
        3.1415926535898,
        123.456,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+',
        286,
        'zukunft.com system test',
        3,
        'zukunft.com system test partner',
        4);