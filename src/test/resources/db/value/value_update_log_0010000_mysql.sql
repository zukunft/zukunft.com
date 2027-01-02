DROP PROCEDURE IF EXISTS value_update_log_0010000;
CREATE PROCEDURE value_update_log_0010000
    (_group_id text)
BEGIN

    UPDATE `values`
       SET last_update = Now()
     WHERE group_id = _group_id;

END;

PREPARE value_update_log_0010000_call FROM
    'SELECT value_update_log_0010000 (?)';

SELECT value_update_log_0010000
       ('07+1V+1X+23+25+2L+2U+');