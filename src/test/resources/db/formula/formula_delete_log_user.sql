CREATE OR REPLACE FUNCTION formula_delete_log_user
    (_user_id               bigint,
     _change_action_id      smallint,
     _field_id_formula_name smallint,
     _formula_name          text,
     _formula_id            bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       old_value,    row_id)
         SELECT          _user_id,_change_action_id,_field_id_formula_name,_formula_name,_formula_id ;

    DELETE
      FROM user_formulas
     WHERE formula_id = _formula_id
       AND user_id = _user_id
       AND language_id = 1;

END
$$ LANGUAGE plpgsql;

PREPARE formula_delete_log_user_call
        (bigint, smallint, smallint, text, bigint) AS
SELECT formula_delete_log_user
        ($1,$2,$3,$4,$5);

SELECT formula_delete_log_user
       (3::bigint,
        3::smallint,
        647::smallint,
        '"one" = "millions" * 1000000'::text,
        1::bigint);