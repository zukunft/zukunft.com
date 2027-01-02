CREATE OR REPLACE FUNCTION triple_update_log_000100000000000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _triple_id            bigint,
     _language_id          smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_triple_id,_language_id ;

    UPDATE user_triples
       SET description = _description
     WHERE triple_id = _triple_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE triple_update_log_000100000000000000_lan_user_call
        (bigint, smallint, smallint, text, text, bigint, smallint) AS
SELECT triple_update_log_000100000000000000_lan_user
        ($1,$2,$3,$4,$5,$6,$7);

SELECT triple_update_log_000100000000000000_lan_user
       (3::bigint,
        2::smallint,
        178::smallint,
        null::text,
        'A mathematical constant that never changes e.g. Pi de'::text,
        1::bigint,
        3::smallint);