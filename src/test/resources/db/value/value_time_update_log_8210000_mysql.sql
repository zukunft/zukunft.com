DROP PROCEDURE IF EXISTS value_time_update_log_8210000;
CREATE PROCEDURE value_time_update_log_8210000
    (_req_user_id         bigint,
     _change_action_id    smallint,
     _field_id_time_value smallint,
     _time_value_old      timestamp,
     _time_value          timestamp,
     _group_id            text,
     _field_id_user_id    smallint,
     _user_name_old       text,
     _user_id_old         bigint,
     _user_name           text,
     _user_id             bigint)
BEGIN

    INSERT INTO change_values_time_norm ( user_id,     change_action_id, change_field_id,     old_value,      new_value,  group_id)
         SELECT                          _req_user_id,_change_action_id,_field_id_time_value,_time_value_old,_time_value,_group_id ;
    INSERT INTO changes_norm ( user_id,     change_action_id, change_field_id,  old_value,     new_value, old_id,      new_id,  row_id)
         SELECT               _req_user_id,_change_action_id,_field_id_user_id,_user_name_old,_user_name,_user_id_old,_user_id,_group_id ;

    UPDATE values_time
       SET user_id     = _user_id,
           time_value  = _time_value,
           last_update = Now()
     WHERE group_id = _group_id;

END;

PREPARE value_time_update_log_8210000_call FROM
    'SELECT value_time_update_log_8210000 (?,?,?,?,?,?,?,?,?,?,?)';

SELECT value_time_update_log_8210000
       (2,
        1,
        413,
        '2025-06-07T12:30:00+00:00',
        '2025-06-08T12:30:00+00:00',
        '14-2M+2R+2a+',
        416,
        'zukunft.com system test',
        3,
        'zukunft.com system test partner',
        4);