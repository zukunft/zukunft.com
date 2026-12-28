CREATE OR REPLACE FUNCTION word_delete_log
    (_user_id                 bigint,
     _change_action_id        smallint,
     _field_id_word_name      smallint,
     _word_name               text,
     _word_id                 bigint,
     _field_id_word_name_user smallint) RETURNS void AS
$$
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

END
$$ LANGUAGE plpgsql;

PREPARE word_delete_log_call
        (bigint, smallint, smallint, text, bigint, smallint) AS
SELECT word_delete_log
        ($1,$2,$3,$4,$5,$6);

SELECT word_delete_log
       (3::bigint,
        3::smallint,
        112::smallint,
        'mathematics'::text,
        1::bigint,
        127::smallint);