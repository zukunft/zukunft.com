DROP PROCEDURE IF EXISTS view_update_log_00010000000_lan_user;
CREATE PROCEDURE view_update_log_00010000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description_old      text,
     _description          text,
     _view_id              bigint,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       new_value,   row_id,  language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description_old,_description,_view_id,_language_id ;

    UPDATE user_views
       SET description = _description
     WHERE view_id = _view_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE view_update_log_00010000000_lan_user_call FROM
    'SELECT view_update_log_00010000000_lan_user (?,?,?,?,?,?,?)';

SELECT view_update_log_00010000000_lan_user
       (3,
        2,
        722,
        null,
        'System Test View Description de',
        1,
        3);