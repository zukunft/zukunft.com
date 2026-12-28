DROP PROCEDURE IF EXISTS triple_update_log_000000001000000000_user;
CREATE PROCEDURE triple_update_log_000000001000000000_user
    (_user_id          bigint,
     _change_action_id smallint,
     _field_id_plural  smallint,
     _plural_old       text,
     _plural           text,
     _triple_id        bigint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id, old_value,  new_value, row_id)
         SELECT          _user_id,_change_action_id,_field_id_plural,_plural_old,_plural,   _triple_id ;

    UPDATE user_triples
       SET plural = _plural
     WHERE triple_id = _triple_id
       AND user_id = _user_id
       AND language_id = 1;

END;

PREPARE triple_update_log_000000001000000000_user_call FROM
    'SELECT triple_update_log_000000001000000000_user (?,?,?,?,?,?)';

SELECT triple_update_log_000000001000000000_user
       (3,
        2,
        921,
        null,
        'mathematical constants',
        1);