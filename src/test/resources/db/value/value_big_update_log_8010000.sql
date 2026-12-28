CREATE OR REPLACE FUNCTION value_big_update_log_8010000
    (_req_user_id      bigint,
     _change_action_id smallint,
     _field_id_user_id smallint,
     _user_name_old    text,
     _user_id_old      bigint,
     _user_name        text,
     _user_id          bigint,
     _group_id         text) RETURNS void AS
$$
BEGIN

    INSERT INTO changes_big ( user_id,     change_action_id, change_field_id,  old_value,     new_value, old_id,      new_id,  row_id)
         SELECT              _req_user_id,_change_action_id,_field_id_user_id,_user_name_old,_user_name,_user_id_old,_user_id,_group_id ;

    UPDATE values_big
       SET user_id     = _user_id,
           last_update = Now()
     WHERE group_id = _group_id;

END
$$ LANGUAGE plpgsql;

PREPARE value_big_update_log_8010000_call
        (bigint, smallint, smallint, text, bigint, text, bigint, text) AS
SELECT value_big_update_log_8010000
        ($1,$2,$3,$4,$5,$6,$7,$8);

SELECT value_big_update_log_8010000
       (2::bigint,
        1::smallint,
        286::smallint,
        'zukunft.com system test'::text,
        3::bigint,
        'zukunft.com system test partner'::text,
        4::bigint,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+uraWl+'::text);