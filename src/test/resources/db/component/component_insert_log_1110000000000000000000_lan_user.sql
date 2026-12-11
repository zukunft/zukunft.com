CREATE OR REPLACE FUNCTION component_insert_log_1110000000000000000000_lan_user
    (_user_id                 bigint,
     _change_action_id        smallint,
     _field_id_component_name smallint,
     _component_name          text,
     _component_id            bigint,
     _language_id             smallint) RETURNS bigint AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         new_value,      row_id,       language_id)
         SELECT          _user_id,_change_action_id,_field_id_component_name,_component_name,_component_id,_language_id ;
    INSERT INTO user_components ( component_id, user_id, component_name, language_id)
         SELECT                  _component_id,_user_id,_component_name,_language_id ;

END
$$ LANGUAGE plpgsql;

PREPARE component_insert_log_1110000000000000000000_lan_user_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT component_insert_log_1110000000000000000000_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT component_insert_log_1110000000000000000000_lan_user
       (3::bigint,
        1::smallint,
        804::smallint,
        'System Test View Component de'::text,
        1::bigint,
        3::smallint);