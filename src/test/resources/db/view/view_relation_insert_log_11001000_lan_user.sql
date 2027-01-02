CREATE OR REPLACE FUNCTION view_relation_insert_log_11001000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _view_relation_id     bigint,
     _language_id          smallint) RETURNS bigint AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,           language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_view_relation_id,_language_id ;
    INSERT INTO user_view_relations ( view_relation_id, user_id, description, language_id)
         SELECT                      _view_relation_id,_user_id,_description,_language_id ;

END
$$ LANGUAGE plpgsql;

PREPARE view_relation_insert_log_11001000_lan_user_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT view_relation_insert_log_11001000_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT view_relation_insert_log_11001000_lan_user
       (3::bigint,
        1::smallint,
        746::smallint,
        'System Test View Description de'::text,
        1::bigint,
        3::smallint);