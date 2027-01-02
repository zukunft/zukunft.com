DROP PROCEDURE IF EXISTS view_delete_log;
CREATE PROCEDURE view_delete_log
    (_user_id                 bigint,
     _change_action_id        smallint,
     _field_id_view_name      smallint,
     _view_name               text,
     _view_id                 bigint,
     _field_id_view_name_user smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         old_value,         row_id)
         SELECT          _user_id,_change_action_id,_field_id_view_name,     _view_name,        _view_id ;

    DELETE
      FROM user_views
     WHERE view_id = _view_id
       AND excluded = 1;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,        old_value, row_id, language_id)
         SELECT          _user_id,_change_action_id,_field_id_view_name_user,view_name, view_id,language_id FROM user_views WHERE view_id = _view_id AND language_id <> 1 ;

    DELETE
      FROM user_views
     WHERE view_id = _view_id
       AND language_id <> 1;

    DELETE
      FROM views
     WHERE view_id = _view_id;

END;

PREPARE view_delete_log_call FROM
    'SELECT view_delete_log (?,?,?,?,?,?)';

SELECT view_delete_log
       (3,
        3,
        699,
        'Historic',
        179,
        721);