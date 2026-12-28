CREATE OR REPLACE FUNCTION value_time_update_log_8210000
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
     _user_id             bigint) RETURNS void AS
$$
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

END
$$ LANGUAGE plpgsql;

PREPARE value_time_update_log_8210000_call
        (bigint, smallint, smallint, timestamp, timestamp, text, smallint, text, bigint, text, bigint) AS
SELECT value_time_update_log_8210000
        ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11);

SELECT value_time_update_log_8210000
       (2::bigint,
        1::smallint,
        413::smallint,
        '2025-06-07T12:30:00+00:00'::timestamp,
        '2025-06-08T12:30:00+00:00'::timestamp,
        '14-2M+2R+2a+'::text,
        416::smallint,
        'zukunft.com system test'::text,
        3::bigint,
        'zukunft.com system test partner'::text,
        4::bigint);