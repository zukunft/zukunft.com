DROP PROCEDURE IF EXISTS triple_update_log_002240000000000100_user;
CREATE PROCEDURE triple_update_log_002240000000000100_user
    (_user_id                 bigint,
     _change_action_id        smallint,
     _field_id_triple_name    smallint,
     _triple_name_old         text,
     _triple_name             text,
     _triple_id               bigint,
     _field_id_description    smallint,
     _description_old         text,
     _description             text,
     _field_id_phrase_type_id smallint,
     _phrase_type_name_old    text,
     _phrase_type_id_old      smallint,
     _phrase_type_name        text,
     _phrase_type_id          smallint,
     _field_id_excluded       smallint,
     _excluded_old            smallint,
     _excluded                smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         old_value,            new_value,                                            row_id)
         SELECT          _user_id,_change_action_id,_field_id_triple_name,   _triple_name_old,     _triple_name,                                         _triple_id ;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,         old_value,            new_value,                                            row_id)
         SELECT          _user_id,_change_action_id,_field_id_description,   _description_old,     _description,                                         _triple_id ;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,         old_value,            new_value,        old_id,             new_id,         row_id)
         SELECT          _user_id,_change_action_id,_field_id_phrase_type_id,_phrase_type_name_old,_phrase_type_name,_phrase_type_id_old,_phrase_type_id,_triple_id ;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,         old_value,            new_value,                                            row_id)
         SELECT          _user_id,_change_action_id,_field_id_excluded,      _excluded_old,        _excluded,                                            _triple_id ;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,         old_value,                                                                  row_id)
         SELECT          _user_id,_change_action_id,_field_id_triple_name,   _triple_name_old,                                                           _triple_id ;

    UPDATE user_triples
       SET triple_name    = _triple_name,
           description    = _description,
           phrase_type_id = _phrase_type_id,
           excluded       = _excluded
     WHERE triple_id = _triple_id
       AND user_id = _user_id
       AND language_id = 1;

END;

PREPARE triple_update_log_002240000000000100_user_call FROM
    'SELECT triple_update_log_002240000000000100_user (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';

SELECT triple_update_log_002240000000000100_user
       (3,
        2,
        175,
        'mathematical constant',
        null,
        1,
        178,
        'A mathematical constant that never changes e.g. Pi',
        '',
        181,
        'math constant',
        20,
        null,
        null,
        185,
        null,
        1);