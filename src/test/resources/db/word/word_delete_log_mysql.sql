DROP PROCEDURE IF EXISTS word_delete_log;
CREATE PROCEDURE word_delete_log
    (_user_id                 bigint,
     _change_action_id        smallint,
     _field_id_word_name      smallint,
     _word_name               text,
     _word_id                 bigint,
     _field_id_word_name_user smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,         old_value,         row_id)
         SELECT          _user_id,_change_action_id,_field_id_word_name,     _word_name,        _word_id ;

    DELETE
      FROM user_words
     WHERE word_id = _word_id
       AND excluded = 1;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,        old_value, row_id, language_id)
         SELECT          _user_id,_change_action_id,_field_id_word_name_user,word_name, word_id,language_id FROM user_words WHERE word_id = _word_id AND language_id <> 1 ;

    DELETE
      FROM user_words
     WHERE word_id = _word_id
       AND language_id <> 1;

    DELETE
      FROM words
     WHERE word_id = _word_id;

END;

PREPARE word_delete_log_call FROM
    'SELECT word_delete_log (?,?,?,?,?,?)';

SELECT word_delete_log
       (3,
        3,
        112,
        'mathematics',
        1,
        127);