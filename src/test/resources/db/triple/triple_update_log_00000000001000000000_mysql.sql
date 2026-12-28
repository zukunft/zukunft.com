DROP PROCEDURE IF EXISTS triple_update_log_00000000001000000000;
CREATE PROCEDURE triple_update_log_00000000001000000000
    (_user_id          bigint,
     _change_action_id smallint,
     _field_id_plural  smallint,
     _plural_old       text,
     _plural           text,
     _triple_id        bigint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id, old_value,  new_value, row_id)
         SELECT          _user_id,_change_action_id,_field_id_plural,_plural_old,_plural,   _triple_id ;

    UPDATE triples
       SET plural = _plural
     WHERE triple_id = _triple_id;

END;

PREPARE triple_update_log_00000000001000000000_call FROM
    'SELECT triple_update_log_00000000001000000000 (?,?,?,?,?,?)';

SELECT triple_update_log_00000000001000000000
       (3,
        2,
        920,
        null,
        'mathematical constants',
        1);