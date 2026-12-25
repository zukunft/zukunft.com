CREATE OR REPLACE FUNCTION term_view_delete_log_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _language_id          smallint,
     _term_view_id         bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,   row_id,       language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_term_view_id,_language_id ;

    DELETE
      FROM user_term_views
     WHERE term_view_id = _term_view_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE term_view_delete_log_lan_user_call
        (bigint, smallint, smallint, text, smallint, bigint) AS
SELECT term_view_delete_log_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT term_view_delete_log_lan_user
       (3::bigint,
        3::smallint,
        772::smallint,
        'System Test description for a view term link de'::text,
        3::smallint,
        0::bigint);