PREPARE result_update_outdated_user (smallint, text) AS
    UPDATE user_results
       SET outdated = $1
     WHERE group_id = $2;
