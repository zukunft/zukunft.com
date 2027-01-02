DROP PROCEDURE IF EXISTS word_insert_log_1110000000000_lan_user;
CREATE PROCEDURE word_insert_log_1110000000000_lan_user
    (_user_id            bigint,
     _change_action_id   smallint,
     _field_id_word_name smallint,
     _word_name          text,
     _word_id            bigint,
     _language_id        smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,    new_value, row_id,  language_id)
         SELECT          _user_id,_change_action_id,_field_id_word_name,_word_name,_word_id,_language_id ;
    INSERT INTO user_words ( word_id, user_id, word_name, language_id)
         SELECT             _word_id,_user_id,_word_name,_language_id ;

END;

PREPARE word_insert_log_1110000000000_lan_user_call FROM
    'SELECT word_insert_log_1110000000000_lan_user (?,?,?,?,?,?)';

SELECT word_insert_log_1110000000000_lan_user
       (3,
        1,
        127,
        'mathematics de',
        1,
        3);