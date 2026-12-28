CREATE OR REPLACE FUNCTION view_delete_log
    (_user_id                 bigint,
     _change_action_id        smallint,
     _field_id_view_name      smallint,
     _view_name               text,
     _view_id                 bigint,
     _field_id_view_name_user smallint) RETURNS void AS
$$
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

END
$$ LANGUAGE plpgsql;

PREPARE view_delete_log_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT view_delete_log
        ($1,$2,$3,$4,$5,$6);

SELECT view_delete_log
       (3::bigint,
        3::smallint,
        699::smallint,
        'Historic'::text,
        179::bigint,
        721::smallint);