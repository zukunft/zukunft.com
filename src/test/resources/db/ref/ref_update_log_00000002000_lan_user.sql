CREATE OR REPLACE FUNCTION ref_update_log_00000002000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _ref_id               bigint,
     _language_id          smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id, language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_ref_id,_language_id ;

    UPDATE user_refs
       SET description = _description
     WHERE ref_id = _ref_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE ref_update_log_00000002000_lan_user_call
        (bigint, smallint, smallint, text, text, bigint, smallint) AS
SELECT ref_update_log_00000002000_lan_user
        ($1,$2,$3,$4,$5,$6,$7);

SELECT ref_update_log_00000002000_lan_user
       (3::bigint,
        2::smallint,
        242::smallint,
        'pi - ratio of the circumference of a circle to its diameter de'::text,
        'pi - ratio of the circumference of a circle to its diameter de 2'::text,
        29::bigint,
        3::smallint);