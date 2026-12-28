DROP PROCEDURE IF EXISTS triple_insert_log_11442004000000000100_user;
CREATE PROCEDURE triple_insert_log_11442004000000000100_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _change_table_id      smallint,
     _old_text_from        text,
     _old_text_link        text,
     _old_text_to          text,
     _new_text_from        text,
     _new_text_link        text,
     _new_text_to          text,
     _old_from_id          bigint,
     _old_link_id          smallint,
     _old_to_id            bigint,
     _new_from_id          bigint,
     _new_link_id          smallint,
     _new_to_id            bigint,
     _field_id_triple_name smallint,
     _triple_name_old      text,
     _triple_name          text,
     _triple_id            bigint,
     _field_id_excluded    smallint,
     _excluded             smallint)
BEGIN

    INSERT INTO change_links ( user_id, change_action_id, change_table_id, old_text_from, old_text_link, old_text_to, new_text_from, new_text_link, new_text_to, old_from_id, old_link_id, old_to_id, new_from_id, new_link_id, new_to_id, row_id)
         SELECT               _user_id,_change_action_id,_change_table_id,_old_text_from,_old_text_link,_old_text_to,_new_text_from,_new_text_link,_new_text_to,_old_from_id,_old_link_id,_old_to_id,_new_from_id,_new_link_id,_new_to_id,_triple_id ;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,       row_id)
         SELECT          _user_id,_change_action_id,_field_id_triple_name,_triple_name_old,_triple_id ;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,      new_value,       row_id)
         SELECT          _user_id,_change_action_id,_field_id_excluded,   _excluded,       _triple_id ;
    INSERT INTO user_triples ( triple_id, user_id, triple_name, excluded)
         SELECT               _triple_id,_user_id,_triple_name,_excluded ;

END;

PREPARE triple_insert_log_11442004000000000100_user_call FROM
    'SELECT triple_insert_log_11442004000000000100_user (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';

SELECT triple_insert_log_11442004000000000100_user
       (3,
        1,
        30,
        'constant',
        'is part of',
        'mathematics',
        null,
        null,
        null,
        2,
        3,
        1,
        null,
        null,
        null,
        175,
        'mathematical constant',
        null,
        1,
        185,
        1);