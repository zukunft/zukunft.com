CREATE OR REPLACE FUNCTION term_view_update_log_000005000_user
    (_user_id                bigint,
     _change_action_id       smallint,
     _field_id_view_style_id smallint,
     _view_style_name_old    text,
     _view_style_id_old      smallint,
     _view_style_name        text,
     _view_style_id          smallint,
     _term_view_id           bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,        old_value,           new_value,       old_id,            new_id,        row_id)
         SELECT          _user_id,_change_action_id,_field_id_view_style_id,_view_style_name_old,_view_style_name,_view_style_id_old,_view_style_id,_term_view_id ;

    UPDATE user_term_views
       SET view_style_id = _view_style_id
     WHERE term_view_id = _term_view_id
       AND user_id = _user_id
       AND language_id = 1;

END
$$ LANGUAGE plpgsql;

PREPARE term_view_update_log_000005000_user_call
        (bigint, smallint, smallint, text, smallint, text, smallint, bigint) AS
SELECT term_view_update_log_000005000_user
        ($1,$2,$3,$4,$5,$6,$7,$8);

SELECT term_view_update_log_000005000_user
       (3::bigint,
        2::smallint,
        771::smallint,
        null::text,
        null::smallint,
        '2/3 width'::text,
        2::smallint,
        0::bigint);