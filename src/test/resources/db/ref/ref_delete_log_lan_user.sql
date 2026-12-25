CREATE OR REPLACE FUNCTION ref_delete_log_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _language_id          smallint,
     _ref_id               bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,   row_id, language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_ref_id,_language_id ;

    DELETE
      FROM user_refs
     WHERE ref_id = _ref_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE ref_delete_log_lan_user_call
        (bigint, smallint, smallint, text, smallint, bigint) AS
SELECT ref_delete_log_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT ref_delete_log_lan_user
       (3::bigint,
        3::smallint,
        242::smallint,
        'pi - ratio of the circumference of a circle to its diameter de'::text,
        3::smallint,
        29::bigint);