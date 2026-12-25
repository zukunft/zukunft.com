PREPARE user_by_ip_ids (text) AS
    SELECT user_ids_by_ip($1) AS user_id;
