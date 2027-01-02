DROP PROCEDURE IF EXISTS formula_delete_log_lan_user;
CREATE PROCEDURE formula_delete_log_lan_user
    (_user_id               bigint,
     _change_action_id      smallint,
     _field_id_formula_name smallint,
     _formula_name          text,
     _language_id           smallint,
     _formula_id            bigint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       old_value,    row_id,     language_id)
         SELECT          _user_id,_change_action_id,_field_id_formula_name,_formula_name,_formula_id,_language_id ;

    DELETE
      FROM user_formulas
     WHERE formula_id = _formula_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE formula_delete_log_lan_user_call FROM
    'SELECT formula_delete_log_lan_user (?,?,?,?,?,?)';

SELECT formula_delete_log_lan_user
       (3,
        3,
        647,
        'scale minute to sec de',
        3,
        1);