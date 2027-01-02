DROP PROCEDURE IF EXISTS source_insert_log_0111001010000;
CREATE PROCEDURE source_insert_log_0111001010000
    (_source_name             text,
     _user_id                 bigint,
     _change_action_id        smallint,
     _field_id_source_name    smallint,
     _field_id_user_id        smallint,
     _field_id_description    smallint,
     _description             text,
     _field_id_source_type_id smallint,
     _source_type_id          smallint,
     _field_id_url            smallint,
     _url                     text)
BEGIN

    INSERT INTO sources ( source_name)
         SELECT          _source_name ;

    SELECT LAST_INSERT_ID() INTO @new_source_id;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         new_value,      row_id)
         SELECT          _user_id,_change_action_id,_field_id_source_name,   _source_name,   @new_source_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         new_value,      row_id)
         SELECT          _user_id,_change_action_id,_field_id_user_id,       _user_id,       @new_source_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         new_value,      row_id)
         SELECT          _user_id,_change_action_id,_field_id_description,   _description,   @new_source_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         new_value,      row_id)
         SELECT          _user_id,_change_action_id,_field_id_source_type_id,_source_type_id,@new_source_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         new_value,      row_id)
         SELECT          _user_id,_change_action_id,_field_id_url,           _url,           @new_source_id ;

    UPDATE sources
       SET user_id        = _user_id,
           description    = _description,
           source_type_id = _source_type_id,
           `url`          = _url
     WHERE sources.source_id = @new_source_id;

    SELECT @new_source_id;

END;

PREPARE source_insert_log_0111001010000_call FROM
    'CALL source_insert_log_0111001010000 (?,?,?,?,?,?,?,?,?,?,?)';

CALL source_insert_log_0111001010000
       ('Federal Statistical Office',
        3,
        1,
        195,
        194,
        196,
        'The Federal Statistical Office is a Federal agency of the Swiss Confederation. It is the statistics office of Switzerland.',
        197,
        3,
        199,
        'https://www.bfs.admin.ch/bfs/en/home.html');