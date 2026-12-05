CREATE OR REPLACE FUNCTION value_update_log_0010000
    (_group_id text) RETURNS void AS
$$
BEGIN

    UPDATE values
       SET last_update = Now()
     WHERE group_id = _group_id;

END
$$ LANGUAGE plpgsql;

PREPARE value_update_log_0010000_call
        (text) AS
SELECT value_update_log_0010000
        ($1);

SELECT value_update_log_0010000
       ('07+1V+1X+23+25+2L+2U+'::text);