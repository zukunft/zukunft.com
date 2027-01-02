CREATE OR REPLACE FUNCTION word_insert_log_1110000000000_lan_req_user
    (_req_user_id        bigint,
     _change_action_id   smallint,
     _field_id_word_name smallint,
     _word_name          text,
     _word_id            bigint,
     _user_id            bigint,
     _language_id        smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id,     change_action_id, change_field_id,    new_value, row_id,  language_id)
         SELECT          _req_user_id,_change_action_id,_field_id_word_name,_word_name,_word_id,_language_id ;
    INSERT INTO user_words ( word_id, user_id, word_name, language_id)
         SELECT             _word_id,_user_id,_word_name,_language_id ;

END
$$ LANGUAGE plpgsql;

PREPARE word_insert_log_1110000000000_lan_req_user_call
        (bigint, smallint, smallint, text, bigint, bigint, smallint) AS
SELECT word_insert_log_1110000000000_lan_req_user
        ($1,$2,$3,$4,$5,$6,$7);

SELECT word_insert_log_1110000000000_lan_req_user
       (2::bigint,
        1::smallint,
        127::smallint,
        'mathematics de'::text,
        1::bigint,
        4::bigint,
        3::smallint);