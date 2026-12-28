CREATE OR REPLACE FUNCTION word_delete_log_lan_req_user
    (_req_user_id        bigint,
     _user_id            bigint,
     _change_action_id   smallint,
     _field_id_word_name smallint,
     _word_name          text,
     _language_id        smallint,
     _word_id            bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id,     change_action_id, change_field_id,    old_value, row_id,  language_id)
         SELECT          _req_user_id,_change_action_id,_field_id_word_name,_word_name,_word_id,_language_id ;

    DELETE
      FROM user_words
     WHERE word_id = _word_id
       AND user_id = _user_id
       AND language_id = _language_id;

END
$$ LANGUAGE plpgsql;

PREPARE word_delete_log_lan_req_user_call
        (bigint, bigint, smallint, smallint, text, smallint, bigint) AS
SELECT word_delete_log_lan_req_user
        ($1,$2,$3,$4,$5,$6,$7);

SELECT word_delete_log_lan_req_user
       (2::bigint,
        3::bigint,
        3::smallint,
        127::smallint,
        'mathematics de'::text,
        3::smallint,
        1::bigint);