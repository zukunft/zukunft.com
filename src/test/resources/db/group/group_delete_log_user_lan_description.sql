CREATE OR REPLACE FUNCTION group_delete_log_user_lan_description
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _language_id          smallint,
     _group_id             text) RETURNS void AS
$$
BEGIN

    INSERT INTO changes_norm ( user_id, change_action_id, change_field_id,      old_value,   row_id,   language_id)
         SELECT               _user_id,_change_action_id,_field_id_description,_description,_group_id,_language_id ;

    DELETE
      FROM user_groups
     WHERE group_id = _group_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE group_delete_log_user_lan_description_call
        (bigint, smallint, smallint, text, smallint, text) AS
SELECT group_delete_log_user_lan_description
        ($1,$2,$3,$4,$5,$6);

SELECT group_delete_log_user_lan_description
       (3::bigint,
        3::smallint,
        255::smallint,
        'Symbol for the ratio of the circumference of a circle to its diameter de'::text,
        3::smallint,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+'::text);