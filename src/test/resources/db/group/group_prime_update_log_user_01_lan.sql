CREATE OR REPLACE FUNCTION group_prime_update_log_user_01_lan
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_description smallint,
     _description          text,
     _group_id             bigint,
     _language_id          smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,   language_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,_group_id,_language_id ;

    UPDATE user_groups_prime
       SET description = _description
     WHERE group_id = _group_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE group_prime_update_log_user_01_lan_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT group_prime_update_log_user_01_lan
        ($1,$2,$3,$4,$5,$6);

SELECT group_prime_update_log_user_01_lan
       (3::bigint,
        1::smallint,
        255::smallint,
        'Symbol for the ratio of the circumference of a circle to its diameter de'::text,
        5::bigint,
        3::smallint);
