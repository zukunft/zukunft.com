CREATE OR REPLACE FUNCTION group_insert_log_user_10_lan_req
    (_req_user_id         bigint,
     _change_action_id    smallint,
     _field_id_group_name smallint,
     _group_name          text,
     _group_id            text,
     _user_id             bigint,
     _language_id         smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes_norm ( user_id,     change_action_id, change_field_id,     new_value,  row_id,   language_id)
         SELECT               _req_user_id,_change_action_id,_field_id_group_name,_group_name,_group_id,_language_id ;
    INSERT INTO user_groups ( group_id, user_id, group_name, language_id)
         SELECT              _group_id,_user_id,_group_name,_language_id ;

END
$$ LANGUAGE plpgsql;

PREPARE group_insert_log_user_10_lan_req_call
        (bigint, smallint, smallint, text, text, bigint, smallint) AS
SELECT group_insert_log_user_10_lan_req
        ($1,$2,$3,$4,$5,$6,$7);

SELECT group_insert_log_user_10_lan_req
       (2::bigint,
        1::smallint,
        254::smallint,
        'π (unit symbol) de'::text,
        '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+'::text,
        4::bigint,
        3::smallint);