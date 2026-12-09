DROP PROCEDURE IF EXISTS component_insert_log_1110000000000000000000_lan_user;
CREATE PROCEDURE component_insert_log_1110000000000000000000_lan_user
    (_user_id                 bigint,
     _change_action_id        smallint,
     _field_id_component_name smallint,
     _component_name          text,
     _component_id            bigint,
     _language_id             smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         new_value,      row_id,       language_id)
         SELECT          _user_id,_change_action_id,_field_id_component_name,_component_name,_component_id,_language_id ;
    INSERT INTO user_components ( component_id, user_id, component_name, language_id)
         SELECT                  _component_id,_user_id,_component_name,_language_id ;

END;

PREPARE component_insert_log_1110000000000000000000_lan_user_call FROM
    'SELECT component_insert_log_1110000000000000000000_lan_user (?,?,?,?,?,?)';

SELECT component_insert_log_1110000000000000000000_lan_user
       (3,
        1,
        804,
        'System Test View Component de',
        1,
        3);