CREATE OR REPLACE FUNCTION formula_update_log_00010000000000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _formula_id           bigint,
     _language_id          smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id,     language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_formula_id,_language_id ;

    UPDATE user_formulas
       SET description = _description
     WHERE formula_id = _formula_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE formula_update_log_00010000000000000_lan_user_call
        (bigint, smallint, smallint, text, text, bigint, smallint) AS
SELECT formula_update_log_00010000000000000_lan_user
        ($1,$2,$3,$4,$5,$6,$7);

SELECT formula_update_log_00010000000000000_lan_user
       (3::bigint,
        2::smallint,
        651::smallint,
        null::text,
        'to convert times in minutes to seconds and the other way round de'::text,
        1::bigint,
        3::smallint);