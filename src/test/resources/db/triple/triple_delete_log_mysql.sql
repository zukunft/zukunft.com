DROP PROCEDURE IF EXISTS triple_delete_log;
CREATE PROCEDURE triple_delete_log
    (_user_id                   bigint,
     _change_action_id          smallint,
     _field_id_triple_name      smallint,
     _triple_name               text,
     _triple_id                 bigint,
     _field_id_triple_name_user smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,           old_value,             row_id)
         SELECT          _user_id,_change_action_id,_field_id_triple_name,     _triple_name,          _triple_id ;

    DELETE
      FROM user_triples
     WHERE triple_id = _triple_id
       AND excluded = 1;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,          old_value,   row_id,   language_id)
         SELECT          _user_id,_change_action_id,_field_id_triple_name_user,triple_name, triple_id,language_id FROM user_triples WHERE triple_id = _triple_id AND language_id <> 1 ;

    DELETE
      FROM user_triples
     WHERE triple_id = _triple_id
       AND language_id <> 1;

    DELETE
      FROM triples
     WHERE triple_id = _triple_id;

END;

PREPARE triple_delete_log_call FROM
    'SELECT triple_delete_log (?,?,?,?,?,?)';

SELECT triple_delete_log
       (3,
        3,
        156,
        'mathematical constant',
        1,
        175);