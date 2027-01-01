PREPARE value_geo_by_grp (bigint, text) AS
    SELECT     s.group_id,
               u.group_id AS user_group_id,
               s.user_id,
               CASE WHEN (u.geo_value <> ''  IS NOT TRUE) THEN s.geo_value     ELSE u.geo_value     END AS geo_value,
               CASE WHEN (u.source_id        IS     NULL) THEN s.source_id     ELSE u.source_id     END AS source_id,
               CASE WHEN (u.last_update      IS     NULL) THEN s.last_update   ELSE u.last_update   END AS last_update,
               CASE WHEN (u.excluded         IS     NULL) THEN s.excluded      ELSE u.excluded      END AS excluded,
               CASE WHEN (u.share_type_id    IS     NULL) THEN s.share_type_id ELSE u.share_type_id END AS share_type_id,
               CASE WHEN (u.protect_id       IS     NULL) THEN s.protect_id    ELSE u.protect_id    END AS protect_id,
               u.user_id AS change_user_id
          FROM values_geo s
     LEFT JOIN user_values_geo u ON s.group_id = u.group_id
                                AND u.user_id = $1
         WHERE s.group_id = $2;