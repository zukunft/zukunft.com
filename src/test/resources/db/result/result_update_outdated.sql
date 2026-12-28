PREPARE result_update_outdated (smallint, text) AS
    UPDATE results
       SET outdated = $1
     WHERE group_id = $2;
