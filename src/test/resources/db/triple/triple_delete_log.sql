CREATE OR REPLACE FUNCTION triple_delete_log
    (_user_id                   bigint,
     _change_action_id          smallint,
     _field_id_triple_name      smallint,
     _triple_name               text,
     _triple_id                 bigint,
     _field_id_triple_name_user smallint) RETURNS void AS
$$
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

END
$$ LANGUAGE plpgsql;

PREPARE triple_delete_log_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT triple_delete_log
        ($1,$2,$3,$4,$5,$6);

SELECT triple_delete_log
       (3::bigint,
        3::smallint,
        156::smallint,
        'mathematical constant'::text,
        1::bigint,
        175::smallint);