DROP PROCEDURE IF EXISTS ref_update_log_00000002000_lan_user;
CREATE PROCEDURE ref_update_log_00000002000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _ref_id               bigint,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id, language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_ref_id,_language_id ;

    UPDATE user_refs
       SET description = _description
     WHERE ref_id = _ref_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE ref_update_log_00000002000_lan_user_call FROM
    'SELECT ref_update_log_00000002000_lan_user (?,?,?,?,?,?,?)';

SELECT ref_update_log_00000002000_lan_user
       (3,
        2,
        242,
        'pi - ratio of the circumference of a circle to its diameter de',
        'pi - ratio of the circumference of a circle to its diameter de 2',
        29,
        3);