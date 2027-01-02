DROP PROCEDURE IF EXISTS component_update_log_0001000000000000000000_lan_user;
CREATE PROCEDURE component_update_log_0001000000000000000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _component_id         bigint,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id,       language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_component_id,_language_id ;

    UPDATE user_components
       SET description = _description
     WHERE component_id = _component_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE component_update_log_0001000000000000000000_lan_user_call FROM
    'SELECT component_update_log_0001000000000000000000_lan_user (?,?,?,?,?,?,?)';

SELECT component_update_log_0001000000000000000000_lan_user
       (3,
        2,
        805,
        null,
        'System Test View Component description de',
        1,
        3);