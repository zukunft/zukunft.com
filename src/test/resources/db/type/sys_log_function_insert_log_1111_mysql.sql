DROP PROCEDURE IF EXISTS sys_log_function_insert_log_1111;
CREATE PROCEDURE sys_log_function_insert_log_1111
    (_sys_log_function_name          text,
     _user_id                        bigint,
     _change_action_id               smallint,
     _field_id_sys_log_function_name smallint,
     _field_id_code_id               smallint,
     _code_id                        text,
     _field_id_description           smallint,
     _description                    text)
BEGIN

    INSERT INTO sys_log_functions ( sys_log_function_name)
         SELECT                    _sys_log_function_name ;

    SELECT LAST_INSERT_ID() INTO @new_sys_log_function_id;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,                new_value,             row_id)
         SELECT          _user_id,_change_action_id,_field_id_sys_log_function_name,_sys_log_function_name,@new_sys_log_function_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,                new_value,             row_id)
         SELECT          _user_id,_change_action_id,_field_id_code_id,              _code_id,              @new_sys_log_function_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,                new_value,             row_id)
         SELECT          _user_id,_change_action_id,_field_id_description,          _description,          @new_sys_log_function_id ;

    UPDATE sys_log_functions
       SET code_id     = _code_id,
           description = _description
     WHERE sys_log_functions.sys_log_function_id = @new_sys_log_function_id;

    SELECT @new_sys_log_function_id;

END;

PREPARE sys_log_function_insert_log_1111_call FROM
    'CALL sys_log_function_insert_log_1111 (?,?,?,?,?,?,?,?)';

CALL sys_log_function_insert_log_1111
       ('Import system configuration',
        3,
        1,
        16,
        17,
        'import_base_config',
        18,
        'Import the default system and user configuration');