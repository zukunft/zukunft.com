DROP PROCEDURE IF EXISTS term_view_delete_log_lan_user;
CREATE PROCEDURE term_view_delete_log_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _language_id          smallint,
     _term_view_id         bigint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,   row_id,       language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_term_view_id,_language_id ;

    DELETE
      FROM user_term_views
     WHERE term_view_id = _term_view_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE term_view_delete_log_lan_user_call FROM
    'SELECT term_view_delete_log_lan_user (?,?,?,?,?,?)';

SELECT term_view_delete_log_lan_user
       (3,
        3,
        772,
        'System Test description for a view term link de',
        3,
        0);