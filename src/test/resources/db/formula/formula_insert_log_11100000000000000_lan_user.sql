CREATE OR REPLACE FUNCTION formula_insert_log_11100000000000000_lan_user
    (_user_id               bigint,
     _change_action_id      smallint,
     _field_id_formula_name smallint,
     _formula_name          text,
     _formula_id            bigint,
     _language_id           smallint) RETURNS bigint AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       new_value,    row_id,     language_id)
         SELECT          _user_id,_change_action_id,_field_id_formula_name,_formula_name,_formula_id,_language_id ;
    INSERT INTO user_formulas ( formula_id, user_id, formula_name, language_id)
         SELECT                _formula_id,_user_id,_formula_name,_language_id ;

END
$$ LANGUAGE plpgsql;

PREPARE formula_insert_log_11100000000000000_lan_user_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT formula_insert_log_11100000000000000_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT formula_insert_log_11100000000000000_lan_user
       (3::bigint,
        1::smallint,
        647::smallint,
        'scale minute to sec de'::text,
        1::bigint,
        3::smallint);