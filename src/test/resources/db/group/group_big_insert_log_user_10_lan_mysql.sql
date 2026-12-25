DROP PROCEDURE IF EXISTS group_big_insert_log_user_10_lan;
CREATE PROCEDURE group_big_insert_log_user_10_lan
    (_user_id             bigint,
     _change_action_id    smallint,
     _field_id_group_name smallint,
     _group_name          text,
     _group_id            text,
     _language_id         smallint)
BEGIN

    INSERT INTO changes_big ( user_id, change_action_id, change_field_id,     new_value,  row_id,   language_id)
         SELECT              _user_id,_change_action_id,_field_id_group_name,_group_name,_group_id,_language_id ;
    INSERT INTO user_groups_big ( group_id, user_id, group_name, language_id)
         SELECT                  _group_id,_user_id,_group_name,_language_id ;

END;

PREPARE group_big_insert_log_user_10_lan_call FROM
    'SELECT group_big_insert_log_user_10_lan (?,?,?,?,?,?)';

SELECT group_big_insert_log_user_10_lan
       (3,
        1,
        254,
        'π (unit symbol) de',
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+uraWl+',
        3);