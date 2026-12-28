DROP PROCEDURE IF EXISTS component_link_delete_log;
CREATE PROCEDURE component_link_delete_log
    (_user_id           bigint,
     _change_action_id  smallint,
     _change_table_id   smallint,
     _old_text_from     text,
     _old_text_link     text,
     _old_text_to       text,
     _old_from_id       bigint,
     _old_link_id       smallint,
     _old_to_id         bigint,
     _component_link_id bigint)
BEGIN

    INSERT INTO change_links ( user_id, change_action_id, change_table_id, old_text_from, old_text_link, old_text_to, old_from_id, old_link_id, old_to_id, row_id)
         SELECT               _user_id,_change_action_id,_change_table_id,_old_text_from,_old_text_link,_old_text_to,_old_from_id,_old_link_id,_old_to_id,_component_link_id ;

    DELETE
      FROM user_component_links
     WHERE component_link_id = _component_link_id
       AND excluded = 1;

    DELETE
      FROM component_links
     WHERE component_link_id = _component_link_id;

END;

PREPARE component_link_delete_log_call FROM
    'SELECT component_link_delete_log (?,?,?,?,?,?,?,?,?,?)';

SELECT component_link_delete_log
       (3,
        3,
        110,
        'Start view',
        'always',
        'Word',
        1,
        1,
        1,
        1);