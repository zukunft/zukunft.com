CREATE OR REPLACE FUNCTION group_big_delete_log_user_lan
    (_user_id             bigint,
     _change_action_id    smallint,
     _field_id_group_name smallint,
     _group_name          text,
     _language_id         smallint,
     _group_id            text) RETURNS void AS
$$
BEGIN

    INSERT INTO changes_big ( user_id, change_action_id, change_field_id,     old_value,  row_id,   language_id)
         SELECT              _user_id,_change_action_id,_field_id_group_name,_group_name,_group_id,_language_id ;

    DELETE
      FROM user_groups_big
     WHERE group_id = _group_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE group_big_delete_log_user_lan_call
        (bigint, smallint, smallint, text, smallint, text) AS
SELECT group_big_delete_log_user_lan
        ($1,$2,$3,$4,$5,$6);

SELECT group_big_delete_log_user_lan
       (3::bigint,
        3::smallint,
        254::smallint,
        'π (unit symbol) de'::text,
        3::smallint,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+uraWl+'::text);