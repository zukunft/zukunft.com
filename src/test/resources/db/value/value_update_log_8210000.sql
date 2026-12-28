CREATE OR REPLACE FUNCTION value_update_log_8210000
    (_req_user_id            bigint,
     _change_action_id       smallint,
     _field_id_numeric_value smallint,
     _numeric_value_old      numeric,
     _numeric_value          numeric,
     _group_id               text,
     _field_id_user_id       smallint,
     _user_name_old          text,
     _user_id_old            bigint,
     _user_name              text,
     _user_id                bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO change_values_norm ( user_id,     change_action_id, change_field_id,        old_value,         new_value,     group_id)
         SELECT                     _req_user_id,_change_action_id,_field_id_numeric_value,_numeric_value_old,_numeric_value,_group_id ;
    INSERT INTO changes_norm ( user_id,     change_action_id, change_field_id,  old_value,     new_value, old_id,      new_id,  row_id)
         SELECT               _req_user_id,_change_action_id,_field_id_user_id,_user_name_old,_user_name,_user_id_old,_user_id,_group_id ;

    UPDATE values
       SET user_id       = _user_id,
           numeric_value = _numeric_value,
           last_update   = Now()
     WHERE group_id = _group_id;

END
$$ LANGUAGE plpgsql;

PREPARE value_update_log_8210000_call
        (bigint, smallint, smallint, numeric, numeric, text, smallint, text, bigint, text, bigint) AS
SELECT value_update_log_8210000
        ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11);

SELECT value_update_log_8210000
       (2::bigint,
        1::smallint,
        283::smallint,
        3.1415926535898::numeric,
        123.456::numeric,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+'::text,
        286::smallint,
        'zukunft.com system test'::text,
        3::bigint,
        'zukunft.com system test partner'::text,
        4::bigint);