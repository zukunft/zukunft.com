CREATE OR REPLACE FUNCTION formula_delete_log
    (_user_id                    bigint,
     _change_action_id           smallint,
     _field_id_formula_name      smallint,
     _formula_name               text,
     _formula_id                 bigint,
     _field_id_formula_name_user smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,            old_value,               row_id)
         SELECT          _user_id,_change_action_id,_field_id_formula_name,     _formula_name,           _formula_id ;

    DELETE
      FROM user_formulas
     WHERE formula_id = _formula_id
       AND excluded = 1;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,           old_value,    row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_formula_name_user,formula_name, formula_id,language_id FROM user_formulas WHERE formula_id = _formula_id AND language_id <> 1 ;

    DELETE
      FROM user_formulas
     WHERE formula_id = _formula_id
       AND language_id <> 1;

    DELETE
      FROM formulas
     WHERE formula_id = _formula_id;

END
$$ LANGUAGE plpgsql;

PREPARE formula_delete_log_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT formula_delete_log
        ($1,$2,$3,$4,$5,$6);

SELECT formula_delete_log
       (3::bigint,
        3::smallint,
        631::smallint,
        'scale hour to sec'::text,
        2::bigint,
        647::smallint);