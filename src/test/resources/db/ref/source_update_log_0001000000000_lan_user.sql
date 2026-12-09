CREATE OR REPLACE FUNCTION source_update_log_0001000000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _source_id            bigint,
     _language_id          smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_source_id,_language_id ;

    UPDATE user_sources
       SET description = _description
     WHERE source_id = _source_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE source_update_log_0001000000000_lan_user_call
        (bigint, smallint, smallint, text, text, bigint, smallint) AS
SELECT source_update_log_0001000000000_lan_user
        ($1,$2,$3,$4,$5,$6,$7);

SELECT source_update_log_0001000000000_lan_user
       (3::bigint,
        2::smallint,
        209::smallint,
        null::text,
        'System Test Source Description de'::text,
        1::bigint,
        3::smallint);