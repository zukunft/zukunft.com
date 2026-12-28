DROP PROCEDURE IF EXISTS word_update_log_0000000010000_lan_user;
CREATE PROCEDURE word_update_log_0000000010000_lan_user
    (_user_id          bigint,
     _change_action_id smallint,
     _field_id_plural  smallint,
     _plural_old       text,
     _plural           text,
     _word_id          bigint,
     _language_id      smallint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id, old_value,  new_value, row_id,  language_id)
         SELECT          _user_id,_change_action_id,_field_id_plural,_plural_old,_plural,   _word_id,_language_id ;

    UPDATE user_words
       SET plural = _plural
     WHERE word_id = _word_id
       AND user_id = _user_id
       AND language_id = _language_id;

END;

PREPARE word_update_log_0000000010000_lan_user_call FROM
    'SELECT word_update_log_0000000010000_lan_user (?,?,?,?,?,?,?)';

SELECT word_update_log_0000000010000_lan_user
       (3,
        2,
        128,
        null,
        'mathematics des',
        1,
        3);