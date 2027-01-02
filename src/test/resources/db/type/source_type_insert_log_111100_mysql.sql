DROP PROCEDURE IF EXISTS source_type_insert_log_111100;
CREATE PROCEDURE source_type_insert_log_111100
    (_type_name            text,
     _user_id              bigint,
     _change_action_id     smallint,
     _field_id_type_name   smallint,
     _field_id_code_id     smallint,
     _code_id              text,
     _field_id_description smallint,
     _description          text)
BEGIN

    INSERT INTO source_types ( type_name)
         SELECT               _type_name ;

    SELECT LAST_INSERT_ID() INTO @new_source_type_id;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id)
         SELECT          _user_id,_change_action_id,_field_id_type_name,  _type_name,  @new_source_type_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id)
         SELECT          _user_id,_change_action_id,_field_id_code_id,    _code_id,    @new_source_type_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id)
         SELECT          _user_id,_change_action_id,_field_id_description,_description,@new_source_type_id ;

    UPDATE source_types
       SET code_id     = _code_id,
           description = _description
     WHERE source_types.source_type_id = @new_source_type_id;

    SELECT @new_source_type_id;

END;

PREPARE source_type_insert_log_111100_call FROM
    'CALL source_type_insert_log_111100 (?,?,?,?,?,?,?,?)';

CALL source_type_insert_log_111100
       ('XBRL',
        3,
        1,
        190,
        191,
        'xbrl',
        192,
        'eXtensible Business Reporting Language is a freely available global framework for exchanging business information');