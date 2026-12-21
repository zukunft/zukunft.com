DROP PROCEDURE IF EXISTS triple_insert_log_111000101000000000_lan_user;
CREATE PROCEDURE triple_insert_log_111000101000000000_lan_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_triple_name smallint,
     _triple_name          text,
     _triple_id            bigint,
     _field_id_name_given  smallint,
     _name_given           text,
     _field_id_plural      smallint,
     _plural               text,
     _language_id          smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_triple_name,_triple_name,_triple_id,_language_id ;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_name_given, _name_given, _triple_id,_language_id ;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,   row_id,    language_id)
         SELECT          _user_id,_change_action_id,_field_id_plural,     _plural,     _triple_id,_language_id ;
    INSERT INTO user_triples ( triple_id, user_id, triple_name, name_given, plural, language_id)
         SELECT               _triple_id,_user_id,_triple_name,_name_given,_plural,_language_id ;

END;

PREPARE triple_insert_log_111000101000000000_lan_user_call FROM
    'SELECT triple_insert_log_111000101000000000_lan_user (?,?,?,?,?,?,?,?,?,?)';

SELECT triple_insert_log_111000101000000000_lan_user
       (3,
        1,
        175,
        'mathematical constant de',
        1,
        176,
        'mathematical constant de',
        921,
        'mathematical constants de',
        3);