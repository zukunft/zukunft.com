CREATE OR REPLACE FUNCTION formula_link_insert_log_1101000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _formula_link_id      bigint,
     _language_id          smallint) RETURNS bigint AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,          language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_formula_link_id,_language_id ;
    INSERT INTO user_formula_links ( formula_link_id, user_id, description, language_id)
         SELECT                     _formula_link_id,_user_id,_description,_language_id ;

END
$$ LANGUAGE plpgsql;

PREPARE formula_link_insert_log_1101000_lan_user_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT formula_link_insert_log_1101000_lan_user
        ($1,$2,$3,$4,$5,$6);

SELECT formula_link_insert_log_1101000_lan_user
       (3::bigint,
        1::smallint,
        683::smallint,
        'System Test description for a formula link de'::text,
        1::bigint,
        3::smallint);