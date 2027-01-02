DROP PROCEDURE IF EXISTS triple_delete_log_lan_user;
CREATE PROCEDURE triple_delete_log_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_triple_name smallint,
     _triple_name          text,
     _language_id          smallint,
     _triple_id            bigint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_triple_name,_triple_name,_triple_id,_language_id ;

    DELETE
      FROM user_triples
     WHERE triple_id = _triple_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE triple_delete_log_lan_user_call FROM
    'SELECT triple_delete_log_lan_user (?,?,?,?,?,?)';

SELECT triple_delete_log_lan_user
       (3,
        3,
        175,
        'mathematical constant de',
        3,
        1);