DROP PROCEDURE IF EXISTS source_update_log_0001000000000_lan_user;
CREATE PROCEDURE source_update_log_0001000000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _source_id            bigint,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_source_id,_language_id ;

    UPDATE user_sources
       SET description = _description
     WHERE source_id = _source_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE source_update_log_0001000000000_lan_user_call FROM
    'SELECT source_update_log_0001000000000_lan_user (?,?,?,?,?,?,?)';

SELECT source_update_log_0001000000000_lan_user
       (3,
        2,
        209,
        null,
        'System Test Source Description de',
        1,
        3);