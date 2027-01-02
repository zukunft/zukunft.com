CREATE OR REPLACE FUNCTION source_delete_log
    (_user_id                   bigint,
     _change_action_id          smallint,
     _field_id_source_name      smallint,
     _source_name               text,
     _source_id                 bigint,
     _field_id_source_name_user smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,           old_value,             row_id)
         SELECT          _user_id,_change_action_id,_field_id_source_name,     _source_name,          _source_id ;

    DELETE
      FROM user_sources
     WHERE source_id = _source_id
       AND excluded = 1;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,          old_value,   row_id,   language_id)
         SELECT          _user_id,_change_action_id,_field_id_source_name_user,source_name, source_id,language_id FROM user_sources WHERE source_id = _source_id AND language_id <> 1 ;

    DELETE
      FROM user_sources
     WHERE source_id = _source_id
       AND language_id <> 1;

    DELETE
      FROM sources
     WHERE source_id = _source_id;

END
$$ LANGUAGE plpgsql;

PREPARE source_delete_log_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT source_delete_log
        ($1,$2,$3,$4,$5,$6);

SELECT source_delete_log
       (3::bigint,
        3::smallint,
        195::smallint,
        'Federal Statistical Office'::text,
        10::bigint,
        208::smallint);