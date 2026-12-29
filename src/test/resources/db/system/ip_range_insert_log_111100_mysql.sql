DROP PROCEDURE IF EXISTS ip_range_insert_log_111100;
CREATE PROCEDURE ip_range_insert_log_111100
    (_ip_range_key          text,
     _user_id               bigint,
     _change_action_id      smallint,
     _field_id_ip_range_key smallint,
     _field_id_ip_from      smallint,
     _ip_from               text,
     _field_id_ip_to        smallint,
     _ip_to                 text)
BEGIN

    INSERT INTO ip_ranges ( ip_range_key)
         SELECT            _ip_range_key ;

    SELECT LAST_INSERT_ID() INTO @new_ip_range_id;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       new_value,    row_id)
         SELECT          _user_id,_change_action_id,_field_id_ip_range_key,_ip_range_key,@new_ip_range_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       new_value,    row_id)
         SELECT          _user_id,_change_action_id,_field_id_ip_from,     _ip_from,     @new_ip_range_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,       new_value,    row_id)
         SELECT          _user_id,_change_action_id,_field_id_ip_to,       _ip_to,       @new_ip_range_id ;

    UPDATE ip_ranges
       SET ip_from = _ip_from,
           ip_to   = _ip_to
     WHERE ip_ranges.ip_range_id = @new_ip_range_id;

    SELECT @new_ip_range_id;

END;

PREPARE ip_range_insert_log_111100_call FROM
    'CALL ip_range_insert_log_111100 (?,?,?,?,?,?,?,?)';

CALL ip_range_insert_log_111100
       ('66.249.64.95-66.249.64.95',
        3,
        1,
        849,
        850,
        '66.249.64.95',
        851,
        '66.249.64.95');