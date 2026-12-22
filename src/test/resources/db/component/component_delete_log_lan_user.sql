CREATE OR REPLACE FUNCTION component_delete_log_lan_user
    (_user_id                 bigint,
     _change_action_id        smallint,
     _field_id_component_name smallint,
     _component_name          text,
     _language_id             smallint,
     _component_id            bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         old_value,      row_id,       language_id)
         SELECT          _user_id,_change_action_id,_field_id_component_name,_component_name,_component_id,_language_id ;

    DELETE
      FROM user_components
     WHERE component_id = _component_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE component_delete_log_lan_user_call
        (bigint, smallint, smallint, text, smallint, bigint) AS
SELECT component_delete_log_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT component_delete_log_lan_user
       (3::bigint,
        3::smallint,
        804::smallint,
        'System Test View Component de'::text,
        3::smallint,
        1::bigint);