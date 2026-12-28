DROP PROCEDURE IF EXISTS word_delete_log_lan_req_user;
CREATE PROCEDURE word_delete_log_lan_req_user
    (_req_user_id        bigint,
     _user_id            bigint,
     _change_action_id   smallint,
     _field_id_word_name smallint,
     _word_name          text,
     _language_id        smallint,
     _word_id            bigint)
BEGIN

    INSERT INTO changes ( user_id,     change_action_id, change_field_id,    old_value, row_id,  language_id)
         SELECT          _req_user_id,_change_action_id,_field_id_word_name,_word_name,_word_id,_language_id ;

    DELETE
      FROM user_words
     WHERE word_id = _word_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE word_delete_log_lan_req_user_call FROM
    'SELECT word_delete_log_lan_req_user (?,?,?,?,?,?,?)';

SELECT word_delete_log_lan_req_user
       (2,
        3,
        3,
        127,
        'mathematics de',
        3,
        1);