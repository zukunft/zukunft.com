CREATE OR REPLACE FUNCTION triple_update_log_000000001000000000_user
    (_user_id          bigint,
     _change_action_id smallint,
     _field_id_plural  smallint,
     _plural_old       text,
     _plural           text,
     _triple_id        bigint) RETURNS void AS
$$
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id, old_value,  new_value, row_id)
         SELECT          _user_id,_change_action_id,_field_id_plural,_plural_old,_plural,   _triple_id ;

    UPDATE user_triples
       SET plural = _plural
     WHERE triple_id = _triple_id
       AND user_id = _user_id
       AND language_id = 1;

END
$$ LANGUAGE plpgsql;

PREPARE triple_update_log_000000001000000000_user_call
        (bigint, smallint, smallint, text, text, bigint) AS
SELECT triple_update_log_000000001000000000_user
        ($1,$2,$3,$4,$5,$6);

SELECT triple_update_log_000000001000000000_user
       (3::bigint,
        2::smallint,
        921::smallint,
        null::text,
        'mathematical constants'::text,
        1::bigint);