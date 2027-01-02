DROP PROCEDURE IF EXISTS group_big_delete_log_user;
CREATE PROCEDURE group_big_delete_log_user
    (_user_id             bigint,
     _change_action_id    smallint,
     _field_id_group_name smallint,
     _group_name          text,
     _group_id            text)
BEGIN

    INSERT INTO changes_big ( user_id, change_action_id, change_field_id,     old_value,  row_id)
         SELECT              _user_id,_change_action_id,_field_id_group_name,_group_name,_group_id ;

    DELETE
      FROM user_groups_big
     WHERE group_id = _group_id
       AND user_id = _user_id
       AND language_id = 1;

END;

PREPARE group_big_delete_log_user_call FROM
    'SELECT group_big_delete_log_user (?,?,?,?,?)';

SELECT group_big_delete_log_user
       (3,
        3,
        254,
        'π',
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+uraWl+');