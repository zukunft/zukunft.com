DROP PROCEDURE IF EXISTS formula_delete_log;
CREATE PROCEDURE formula_delete_log
    (_user_id                    bigint,
     _change_action_id           smallint,
     _field_id_formula_name      smallint,
     _formula_name               text,
     _formula_id                 bigint,
     _field_id_formula_name_user smallint)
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

END;

PREPARE formula_delete_log_call FROM
    'SELECT formula_delete_log (?,?,?,?,?,?)';

SELECT formula_delete_log
       (3,
        3,
        631,
        'scale hour to sec',
        2,
        647);