CREATE OR REPLACE FUNCTION ip_range_delete_log
    (_user_id               bigint,
     _change_action_id      smallint,
     _field_id_ip_range_key smallint,
     _ip_range_key          text,
     _ip_range_id           bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       old_value,    row_id)
         SELECT          _user_id,_change_action_id,_field_id_ip_range_key,_ip_range_key,_ip_range_id ;

    DELETE
      FROM ip_ranges
     WHERE ip_range_id = _ip_range_id;

END
$$ LANGUAGE plpgsql;

PREPARE ip_range_delete_log_call
        (bigint, smallint, smallint, text, bigint) AS
SELECT ip_range_delete_log
        ($1,$2,$3,$4,$5);

SELECT ip_range_delete_log
       (1::bigint,
        3::smallint,
        849::smallint,
        'from 66.249.64.95 to 66.249.64.95'::text,
        0::bigint);