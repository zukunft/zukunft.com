DROP PROCEDURE IF EXISTS word_insert_log_0110000000000;
CREATE PROCEDURE word_insert_log_0110000000000
    (_word_name          text,
     _user_id            bigint,
     _change_action_id   smallint,
     _field_id_word_name smallint,
     _field_id_user_id   smallint)
BEGIN

    INSERT INTO words ( word_name)
         SELECT        _word_name ;

    SELECT LAST_INSERT_ID() INTO @new_word_id;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,    new_value, row_id)
         SELECT          _user_id,_change_action_id,_field_id_word_name,_word_name,@new_word_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,    new_value, row_id)
         SELECT          _user_id,_change_action_id,_field_id_user_id,  _user_id,  @new_word_id ;

    UPDATE words
       SET user_id = _user_id
     WHERE words.word_id = @new_word_id;

    SELECT @new_word_id;

END;

PREPARE word_insert_log_0110000000000_call FROM
    'CALL word_insert_log_0110000000000 (?,?,?,?,?)';

CALL word_insert_log_0110000000000
       ('System Test Word',
        3,
        1,
        112,
        111);