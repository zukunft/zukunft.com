DROP PROCEDURE IF EXISTS user_insert_log_1100000050000010000000;
CREATE PROCEDURE user_insert_log_1100000050000010000000
    (_user_name                text,
     _user_id                  bigint,
     _change_action_id         smallint,
     _field_id_user_name       smallint,
     _field_id_ip_address      smallint,
     _ip_address               text,
     _field_id_user_profile_id smallint,
     _user_profile_name        text,
     _user_profile_id          smallint,
     _field_id_created         smallint,
     _created                  timestamp)
BEGIN

    INSERT INTO users ( user_name)
         SELECT        _user_name ;

    SELECT LAST_INSERT_ID() INTO @new_user_id;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,          new_value,                          row_id)
         SELECT          _user_id,_change_action_id,_field_id_user_name,      _user_name,                         @new_user_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,          new_value,                          row_id)
         SELECT          _user_id,_change_action_id,_field_id_ip_address,     _ip_address,                        @new_user_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,          new_value,         new_id,          row_id)
         SELECT          _user_id,_change_action_id,_field_id_user_profile_id,_user_profile_name,_user_profile_id,@new_user_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,          new_value,                          row_id)
         SELECT          _user_id,_change_action_id,_field_id_created,        _created,                           @new_user_id ;

    UPDATE users
       SET ip_address      = _ip_address,
           user_profile_id = _user_profile_id,
           created         = _created
     WHERE users.user_id = @new_user_id;

    SELECT @new_user_id;

END;

PREPARE user_insert_log_1100000050000010000000_call FROM
    'CALL user_insert_log_1100000050000010000000 (?,?,?,?,?,?,?,?,?,?,?)';

CALL user_insert_log_1100000050000010000000
       ('258.257.256.255',
        2,
        1,
        53,
        54,
        '258.257.256.255',
        58,
        'ip only',
        1,
        82,
        2026-02-02 17:59:59);