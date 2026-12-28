CREATE OR REPLACE FUNCTION component_delete_log
    (_user_id                      bigint,
     _change_action_id             smallint,
     _field_id_component_name      smallint,
     _component_name               text,
     _component_id                 bigint,
     _field_id_component_name_user smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,              old_value,                   row_id)
         SELECT          _user_id,_change_action_id,_field_id_component_name,     _component_name,             _component_id ;

    DELETE
      FROM user_components
     WHERE component_id = _component_id
       AND excluded = 1;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,             old_value,      row_id,      language_id)
         SELECT          _user_id,_change_action_id,_field_id_component_name_user,component_name, component_id,language_id FROM user_components WHERE component_id = _component_id AND language_id <> 1 ;

    DELETE
      FROM user_components
     WHERE component_id = _component_id
       AND language_id <> 1;

    DELETE
      FROM components
     WHERE component_id = _component_id;

END
$$ LANGUAGE plpgsql;

PREPARE component_delete_log_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT component_delete_log
        ($1,$2,$3,$4,$5,$6);

SELECT component_delete_log
       (3::bigint,
        3::smallint,
        782::smallint,
        'system form field name'::text,
        254::bigint,
        804::smallint);