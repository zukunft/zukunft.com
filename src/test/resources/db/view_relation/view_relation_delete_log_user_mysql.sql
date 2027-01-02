DROP PROCEDURE IF EXISTS view_relation_delete_log_user;
CREATE PROCEDURE view_relation_delete_log_user
    (_user_id          bigint,
     _change_action_id smallint,
     _change_table_id  smallint,
     _old_text_from    text,
     _old_text_link    text,
     _old_text_to      text,
     _old_from_id      bigint,
     _old_link_id      smallint,
     _old_to_id        bigint,
     _view_relation_id bigint)
BEGIN

    INSERT INTO change_links ( user_id, change_action_id, change_table_id, old_text_from, old_text_link, old_text_to, old_from_id, old_link_id, old_to_id, row_id)
         SELECT               _user_id,_change_action_id,_change_table_id,_old_text_from,_old_text_link,_old_text_to,_old_from_id,_old_link_id,_old_to_id,_view_relation_id ;

    DELETE
      FROM user_view_relations
     WHERE view_relation_id = _view_relation_id
       AND user_id = _user_id
       AND language_id = 1;

END;

PREPARE view_relation_delete_log_user_call FROM
    'SELECT view_relation_delete_log_user (?,?,?,?,?,?,?,?,?,?)';

SELECT view_relation_delete_log_user
       (3,
        3,
        101,
        'word_edit',
        'add components',
        'word_usage',
        48,
        1,
        116,
        1);