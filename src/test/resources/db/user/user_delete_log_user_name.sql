CREATE OR REPLACE FUNCTION user_delete_log_user_name
    (_req_user_id        bigint,
     _change_action_id   smallint,
     _field_id_user_name smallint,
     _user_name          text,
     _user_id            bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id,     change_action_id, change_field_id,    old_value, row_id)
         SELECT          _req_user_id,_change_action_id,_field_id_user_name,_user_name,_user_id ;

    DELETE
      FROM users
     WHERE user_id = _user_id;

END
$$ LANGUAGE plpgsql;

PREPARE user_delete_log_user_name_call
        (bigint, smallint, smallint, text, bigint) AS
SELECT user_delete_log_user_name
        ($1,$2,$3,$4,$5);

SELECT user_delete_log_user_name
       (1::bigint,
        3::smallint,
        53::smallint,
        'zukunft.com system test'::text,
        3::bigint);