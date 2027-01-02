DROP PROCEDURE IF EXISTS term_view_insert_log_111000000_lan_user;
CREATE PROCEDURE term_view_insert_log_111000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _term_view_id         bigint,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,       language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_term_view_id,_language_id ;
    INSERT INTO user_term_views ( term_view_id, user_id, description, language_id)
         SELECT                  _term_view_id,_user_id,_description,_language_id ;

END;

PREPARE term_view_insert_log_111000000_lan_user_call FROM
    'SELECT term_view_insert_log_111000000_lan_user (?,?,?,?,?,?)';

SELECT term_view_insert_log_111000000_lan_user
       (3,
        1,
        772,
        'System Test description for a view term link de',
        0,
        3);