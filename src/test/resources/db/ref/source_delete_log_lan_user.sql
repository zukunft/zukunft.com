CREATE OR REPLACE FUNCTION source_delete_log_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_source_name smallint,
     _source_name          text,
     _language_id          smallint,
     _source_id            bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_source_name,_source_name,_source_id,_language_id ;

    DELETE
      FROM user_sources
     WHERE source_id = _source_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE source_delete_log_lan_user_call
        (bigint, smallint, smallint, text, smallint, bigint) AS
SELECT source_delete_log_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT source_delete_log_lan_user
       (3::bigint,
        3::smallint,
        208::smallint,
        'System Test Source de'::text,
        3::smallint,
        1::bigint);