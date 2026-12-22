DROP PROCEDURE IF EXISTS formula_delete_log_user;
CREATE PROCEDURE formula_delete_log_user
    (_user_id               bigint,
     _change_action_id      smallint,
     _field_id_formula_name smallint,
     _formula_name          text,
     _formula_id            bigint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       old_value,    row_id)
         SELECT          _user_id,_change_action_id,_field_id_formula_name,_formula_name,_formula_id ;

    DELETE
      FROM user_formulas
     WHERE formula_id = _formula_id
       AND user_id = _user_id
       AND language_id = 1;

END;

PREPARE formula_delete_log_user_call FROM
    'SELECT formula_delete_log_user (?,?,?,?,?)';

SELECT formula_delete_log_user
       (3,
        3,
        647,
        '"one" = "millions" * 1000000',
        1);