PREPARE result_big_update_outdated_user (smallint, text) AS
    UPDATE user_results_big
       SET outdated = $1
     WHERE group_id = $2;
