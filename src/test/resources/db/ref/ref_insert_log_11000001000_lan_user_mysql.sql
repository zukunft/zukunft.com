DROP PROCEDURE IF EXISTS ref_insert_log_11000001000_lan_user;
CREATE PROCEDURE ref_insert_log_11000001000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _ref_id               bigint,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id, language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_ref_id,_language_id ;
    INSERT INTO user_refs ( ref_id, user_id, description, language_id)
         SELECT            _ref_id,_user_id,_description,_language_id ;

END;

PREPARE ref_insert_log_11000001000_lan_user_call FROM
    'SELECT ref_insert_log_11000001000_lan_user (?,?,?,?,?,?)';

SELECT ref_insert_log_11000001000_lan_user
       (3,
        1,
        242,
        'pi - ratio of the circumference of a circle to its diameter de',
        29,
        3);