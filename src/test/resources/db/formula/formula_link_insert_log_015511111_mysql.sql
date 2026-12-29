DROP PROCEDURE IF EXISTS formula_link_insert_log_015511111;
CREATE PROCEDURE formula_link_insert_log_015511111
    (_formula_id             bigint,
     _formula_link_type_id   smallint,
     _phrase_id              bigint,
     _user_id                bigint,
     _change_action_id       smallint,
     _change_table_id        smallint,
     _new_text_from          text,
     _new_text_link          text,
     _new_text_to            text,
     _field_id_user_id       smallint,
     _field_id_order_nbr     smallint,
     _order_nbr              bigint,
     _field_id_description   smallint,
     _description            text,
     _field_id_excluded      smallint,
     _excluded               smallint,
     _field_id_share_type_id smallint,
     _share_type_id          smallint,
     _field_id_protect_id    smallint,
     _protect_id             smallint)
BEGIN

    INSERT INTO formula_links ( formula_id, formula_link_type_id, phrase_id)
         SELECT                _formula_id,_formula_link_type_id,_phrase_id ;

    SELECT LAST_INSERT_ID() INTO @new_formula_link_id;

    INSERT INTO change_links ( user_id, change_action_id, change_table_id, new_text_from, new_text_link, new_text_to, new_from_id, new_link_id,          new_to_id, row_id)
         SELECT               _user_id,_change_action_id,_change_table_id,_new_text_from,_new_text_link,_new_text_to,_formula_id, _formula_link_type_id,_phrase_id,@new_formula_link_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,        new_value,     row_id)
         SELECT          _user_id,_change_action_id,_field_id_user_id,      _user_id,      @new_formula_link_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,        new_value,     row_id)
         SELECT          _user_id,_change_action_id,_field_id_order_nbr,    _order_nbr,    @new_formula_link_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,        new_value,     row_id)
         SELECT          _user_id,_change_action_id,_field_id_description,  _description,  @new_formula_link_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,        new_value,     row_id)
         SELECT          _user_id,_change_action_id,_field_id_excluded,     _excluded,     @new_formula_link_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,        new_value,     row_id)
         SELECT          _user_id,_change_action_id,_field_id_share_type_id,_share_type_id,@new_formula_link_id ;

    INSERT INTO changes ( user_id, change_action_id, change_field_id,        new_value,     row_id)
         SELECT          _user_id,_change_action_id,_field_id_protect_id,   _protect_id,   @new_formula_link_id ;

    UPDATE formula_links
       SET user_id       = _user_id,
           order_nbr     = _order_nbr,
           description   = _description,
           excluded      = _excluded,
           share_type_id = _share_type_id,
           protect_id    = _protect_id
     WHERE formula_links.formula_link_id = @new_formula_link_id;

    SELECT @new_formula_link_id;

END;

PREPARE formula_link_insert_log_015511111_call FROM
    'CALL formula_link_insert_log_015511111 (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';

CALL formula_link_insert_log_015511111
       (1,
        2,
        101,
        3,
        1,
        92,
        null,
        null,
        null,
        669,
        671,
        2,
        672,
        'System Test description for a formula link',
        675,
        1,
        676,
        3,
        677,
        2);