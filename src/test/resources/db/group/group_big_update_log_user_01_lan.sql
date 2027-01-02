CREATE OR REPLACE FUNCTION group_big_update_log_user_01_lan
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _group_id             text,
     _language_id          smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes_big ( user_id, change_action_id, change_field_id,      new_value,   row_id,   language_id)
         SELECT              _user_id,_change_action_id,_field_id_description,_description,_group_id,_language_id ;

    UPDATE user_groups_big
       SET description = _description
     WHERE group_id = _group_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE group_big_update_log_user_01_lan_call
        (bigint, smallint, smallint, text, text, smallint) AS
SELECT group_big_update_log_user_01_lan
        ($1,$2,$3,$4,$5,$6);

SELECT group_big_update_log_user_01_lan
       (3::bigint,
        1::smallint,
        255::smallint,
        'Symbol for the ratio of the circumference of a circle to its diameter de'::text,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+uraWl+'::text,
        3::smallint);