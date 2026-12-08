DROP PROCEDURE IF EXISTS view_insert_log_11100000000_lan_user;
CREATE PROCEDURE view_insert_log_11100000000_lan_user
    (_user_id            bigint,
     _change_action_id   smallint,
     _field_id_view_name smallint,
     _view_name          text,
     _view_id            bigint,
     _language_id        smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,    new_value, row_id,  language_id)
         SELECT          _user_id,_change_action_id,_field_id_view_name,_view_name,_view_id,_language_id ;
    INSERT INTO user_views ( view_id, user_id, view_name, language_id)
         SELECT             _view_id,_user_id,_view_name,_language_id ;

END;

PREPARE view_insert_log_11100000000_lan_user_call FROM
    'SELECT view_insert_log_11100000000_lan_user (?,?,?,?,?,?)';

SELECT view_insert_log_11100000000_lan_user
       (3,
        1,
        721,
        'Start view de',
        1,
        3);