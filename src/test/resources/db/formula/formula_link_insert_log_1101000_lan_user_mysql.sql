DROP PROCEDURE IF EXISTS formula_link_insert_log_1101000_lan_user;
CREATE PROCEDURE formula_link_insert_log_1101000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _formula_link_id      bigint,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,          language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_formula_link_id,_language_id ;
    INSERT INTO user_formula_links ( formula_link_id, user_id, description, language_id)
         SELECT                     _formula_link_id,_user_id,_description,_language_id ;

END;

PREPARE formula_link_insert_log_1101000_lan_user_call FROM
    'SELECT formula_link_insert_log_1101000_lan_user (?,?,?,?,?,?)';

SELECT formula_link_insert_log_1101000_lan_user
       (3,
        1,
        683,
        'System Test description for a formula link de',
        1,
        3);