DROP PROCEDURE IF EXISTS source_delete_log_excluded_user;
CREATE PROCEDURE source_delete_log_excluded_user
    (_user_id              bigint,
     _change_action_id     smallint,
     _field_id_source_name smallint,
     _source_name          text,
     _source_id            bigint)
BEGIN

    INSERT INTO changes ( user_id, change_action_id, change_field_id,      old_value,   row_id)
         SELECT          _user_id,_change_action_id,_field_id_source_name,_source_name,_source_id ;

    DELETE
      FROM user_sources
     WHERE source_id = _source_id
       AND user_id = _user_id
       AND language_id = 1
       AND excluded = 1;

END;

PREPARE source_delete_log_excluded_user_call FROM
    'SELECT source_delete_log_excluded_user (?,?,?,?,?)';

SELECT source_delete_log_excluded_user
       (3,
        3,
        208,
        'The International System of Units',
        1);