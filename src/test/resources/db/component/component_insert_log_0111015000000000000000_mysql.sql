DROP PROCEDURE IF EXISTS component_insert_log_0111015000000000000000;
CREATE PROCEDURE component_insert_log_0111015000000000000000
    (_component_name             text,
     _user_id                    bigint,
     _change_action_id           smallint,
     _field_id_component_name    smallint,
     _field_id_user_id           smallint,
     _field_id_description       smallint,
     _description                text,
     _field_id_code_id           smallint,
     _code_id                    text,
     _field_id_component_type_id smallint,
     _type_name                  text,
     _component_type_id          smallint)
BEGIN

    INSERT INTO components ( component_name)
         SELECT             _component_name ;

    SELECT LAST_INSERT_ID() INTO @new_component_id;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,            new_value,                         row_id)
         SELECT          _user_id,_change_action_id,_field_id_component_name,   _component_name,                   @new_component_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,            new_value,                         row_id)
         SELECT          _user_id,_change_action_id,_field_id_user_id,          _user_id,                          @new_component_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,            new_value,                         row_id)
         SELECT          _user_id,_change_action_id,_field_id_description,      _description,                      @new_component_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,            new_value,                         row_id)
         SELECT          _user_id,_change_action_id,_field_id_code_id,          _code_id,                          @new_component_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,            new_value,      new_id,            row_id)
         SELECT          _user_id,_change_action_id,_field_id_component_type_id,_type_name,     _component_type_id,@new_component_id ;

    UPDATE components
       SET user_id           = _user_id,
           description       = _description,
           code_id           = _code_id,
           component_type_id = _component_type_id
     WHERE components.component_id = @new_component_id;

    SELECT @new_component_id;

END;

PREPARE component_insert_log_0111015000000000000000_call FROM
    'CALL component_insert_log_0111015000000000000000 (?,?,?,?,?,?,?,?,?,?,?,?)';

CALL component_insert_log_0111015000000000000000
       ('form title',
        3,
        1,
        782,
        781,
        783,
        'show the language specific title of a add, change or delete form',
        794,
        'form_title',
        784,
        'system form title',
        2);