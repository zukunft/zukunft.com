DROP PROCEDURE IF EXISTS group_big_update_log_080;
CREATE PROCEDURE group_big_update_log_080
    (_req_user_id      bigint,
     _change_action_id smallint,
     _field_id_user_id smallint,
     _user_name_old    text,
     _user_id_old      bigint,
     _user_name        text,
     _user_id          bigint,
     _group_id         text)
BEGIN

    INSERT INTO changes_big ( user_id,     change_action_id, change_field_id,  old_value,     new_value, old_id,      new_id,  row_id)
         SELECT              _req_user_id,_change_action_id,_field_id_user_id,_user_name_old,_user_name,_user_id_old,_user_id,_group_id ;

    UPDATE groups_big
       SET user_id = _user_id
     WHERE group_id = _group_id;

END;

PREPARE group_big_update_log_080_call FROM
    'SELECT group_big_update_log_080 (?,?,?,?,?,?,?,?)';

SELECT group_big_update_log_080
       (2,
        1,
        249,
        'zukunft.com system test',
        3,
        'zukunft.com system test partner',
        4,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+uraWl+');
