DROP PROCEDURE IF EXISTS group_delete_log_user_lan_req;
CREATE PROCEDURE group_delete_log_user_lan_req
    (_req_user_id         bigint,
     _user_id             bigint,
     _change_action_id    smallint,
     _field_id_group_name smallint,
     _group_name          text,
     _language_id         smallint,
     _group_id            text)
BEGIN

    INSERT INTO changes_norm ( user_id,     change_action_id, change_field_id,     old_value,  row_id,   language_id)
         SELECT               _req_user_id,_change_action_id,_field_id_group_name,_group_name,_group_id,_language_id ;

    DELETE
      FROM user_groups
     WHERE group_id = _group_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE group_delete_log_user_lan_req_call FROM
    'SELECT group_delete_log_user_lan_req (?,?,?,?,?,?,?)';

SELECT group_delete_log_user_lan_req
       (2,
        3,
        3,
        254,
        'π (unit symbol) de',
        3,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+');