PREPARE result_big_update_outdated (smallint, text) AS
    UPDATE results_big
       SET outdated = $1
     WHERE group_id = $2;
