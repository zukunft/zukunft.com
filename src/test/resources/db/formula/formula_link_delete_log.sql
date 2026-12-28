CREATE OR REPLACE FUNCTION formula_link_delete_log
    (_user_id                   bigint,
     _change_action_id          smallint,
     _change_table_id           smallint,
     _old_text_from             text,
     _old_text_link             text,
     _old_text_to               text,
     _old_from_id               bigint,
     _old_link_id               smallint,
     _old_to_id                 bigint,
     _formula_link_id           bigint,
     _field_id_description_user smallint) RETURNS void AS
$$
BEGIN

    INSERT INTO change_links ( user_id, change_action_id, change_table_id, old_text_from, old_text_link, old_text_to, old_from_id, old_link_id, old_to_id, row_id)
         SELECT               _user_id,_change_action_id,_change_table_id,_old_text_from,_old_text_link,_old_text_to,_old_from_id,_old_link_id,_old_to_id,_formula_link_id ;

    DELETE
      FROM user_formula_links
     WHERE formula_link_id = _formula_link_id
       AND excluded = 1;
    INSERT INTO changes ( user_id, change_action_id, change_field_id,          old_value,  row_id,         language_id)
         SELECT          _user_id,_change_action_id,_field_id_description_user,description,formula_link_id,language_id FROM user_formula_links WHERE formula_link_id = _formula_link_id AND language_id <> 1 ;

    DELETE
      FROM user_formula_links
     WHERE formula_link_id = _formula_link_id
       AND language_id <> 1;

    DELETE
      FROM formula_links
     WHERE formula_link_id = _formula_link_id;

END
$$ LANGUAGE plpgsql;

PREPARE formula_link_delete_log_call
        (bigint, smallint, smallint, text, text, text, bigint, smallint, bigint, bigint, smallint) AS
SELECT formula_link_delete_log
        ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11);

SELECT formula_link_delete_log
       (3::bigint,
        3::smallint,
        92::smallint,
        'scale minute to sec'::text,
        'time period based'::text,
        'minute'::text,
        1::bigint,
        2::smallint,
        101::bigint,
        1::bigint,
        683::smallint);