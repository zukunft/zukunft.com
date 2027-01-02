DROP PROCEDURE IF EXISTS triple_update_log_000100000000000000_lan_user;
CREATE PROCEDURE triple_update_log_000100000000000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _triple_id            bigint,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_triple_id,_language_id ;

    UPDATE user_triples
       SET description = _description
     WHERE triple_id = _triple_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE triple_update_log_000100000000000000_lan_user_call FROM
    'SELECT triple_update_log_000100000000000000_lan_user (?,?,?,?,?,?,?)';

SELECT triple_update_log_000100000000000000_lan_user
       (3,
        2,
        178,
        null,
        'A mathematical constant that never changes e.g. Pi de',
        1,
        3);