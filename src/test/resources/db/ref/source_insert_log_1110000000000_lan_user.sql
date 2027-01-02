CREATE OR REPLACE FUNCTION source_insert_log_1110000000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_source_name smallint,
     _source_name          text,
     _source_id            bigint,
     _language_id          smallint) RETURNS bigint AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_source_name,_source_name,_source_id,_language_id ;
    INSERT INTO user_sources ( source_id, user_id, source_name, language_id)
         SELECT               _source_id,_user_id,_source_name,_language_id ;

END
$$ LANGUAGE plpgsql;

PREPARE source_insert_log_1110000000000_lan_user_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT source_insert_log_1110000000000_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT source_insert_log_1110000000000_lan_user
       (3::bigint,
        1::smallint,
        208::smallint,
        'System Test Source de'::text,
        1::bigint,
        3::smallint);