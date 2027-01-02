DROP PROCEDURE IF EXISTS formula_insert_log_11100000000000000_lan_user;
CREATE PROCEDURE formula_insert_log_11100000000000000_lan_user
    (_user_id               bigint,
     _change_action_id      smallint,
     _field_id_formula_name smallint,
     _formula_name          text,
     _formula_id            bigint,
     _language_id           smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       new_value,    row_id,     language_id)
         SELECT          _user_id,_change_action_id,_field_id_formula_name,_formula_name,_formula_id,_language_id ;
    INSERT INTO user_formulas ( formula_id, user_id, formula_name, language_id)
         SELECT                _formula_id,_user_id,_formula_name,_language_id ;

END;

PREPARE formula_insert_log_11100000000000000_lan_user_call FROM
    'SELECT formula_insert_log_11100000000000000_lan_user (?,?,?,?,?,?)';

SELECT formula_insert_log_11100000000000000_lan_user
       (3,
        1,
        647,
        'scale minute to sec de',
        1,
        3);