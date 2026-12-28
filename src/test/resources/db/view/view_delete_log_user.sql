CREATE OR REPLACE FUNCTION view_delete_log_user
    (_user_id            bigint,
     _change_action_id   smallint,
     _field_id_view_name smallint,
     _view_name          text,
     _view_id            bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,    old_value, row_id)
         SELECT          _user_id,_change_action_id,_field_id_view_name,_view_name,_view_id ;

    DELETE
      FROM user_views
     WHERE view_id = _view_id
       AND user_id = _user_id
       AND language_id = 1;

END
$$ LANGUAGE plpgsql;

PREPARE view_delete_log_user_call
        (bigint, smallint, smallint, text, bigint) AS
SELECT view_delete_log_user
        ($1,$2,$3,$4,$5);

SELECT view_delete_log_user
       (3::bigint,
        3::smallint,
        721::smallint,
        'Start view'::text,
        1::bigint);