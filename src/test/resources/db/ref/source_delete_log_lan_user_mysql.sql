DROP PROCEDURE IF EXISTS source_delete_log_lan_user;
CREATE PROCEDURE source_delete_log_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_source_name smallint,
     _source_name          text,
     _language_id          smallint,
     _source_id            bigint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_source_name,_source_name,_source_id,_language_id ;

    DELETE
      FROM user_sources
     WHERE source_id = _source_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE source_delete_log_lan_user_call FROM
    'SELECT source_delete_log_lan_user (?,?,?,?,?,?)';

SELECT source_delete_log_lan_user
       (3,
        3,
        208,
        'System Test Source de',
        3,
        1);