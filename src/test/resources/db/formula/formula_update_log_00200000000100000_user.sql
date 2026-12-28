CREATE OR REPLACE FUNCTION formula_update_log_00200000000100000_user
    (_user_id               bigint,
     _change_action_id      smallint,
     _field_id_formula_name smallint,
     _formula_name_old      text,
     _formula_name          text,
     _formula_id            bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       old_value,        new_value,    row_id)
         SELECT          _user_id,_change_action_id,_field_id_formula_name,_formula_name_old,_formula_name,_formula_id ;

    UPDATE user_formulas
       SET formula_name = _formula_name,
           last_update  = Now()
     WHERE formula_id = _formula_id
       AND user_id = _user_id
       AND language_id = 1;

END
$$ LANGUAGE plpgsql;

PREPARE formula_update_log_00200000000100000_user_call
        (bigint, smallint, smallint, text, text, bigint) AS
SELECT formula_update_log_00200000000100000_user
        ($1,$2,$3,$4,$5,$6);

SELECT formula_update_log_00200000000100000_user
       (3::bigint,
        2::smallint,
        647::smallint,
        '"one" = "millions" * 1000000'::text,
        'System Test Formula Renamed'::text,
        1::bigint);